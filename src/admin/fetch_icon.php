<?php
/** 后台：自动抓取站点 favicon 并保存到 assets/favicons/ */
define('NAV_BASE', '../');
require dirname(__DIR__) . '/app/bootstrap.php';

if (!NAV_INSTALLED || !$nav_pdo || !admin_logged_in()) {
    json_out(array('ok' => false, 'msg' => '请先登录后台'));
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid()) {
    json_out(array('ok' => false, 'msg' => '请求校验失败，请刷新页面后重试'));
}

$url = trim(post_param('url'));
if ($url === '' || preg_match('#^https?://#i', $url) !== 1 || filter_var($url, FILTER_VALIDATE_URL) === false) {
    json_out(array('ok' => false, 'msg' => '请先填写合法的 http:// 或 https:// 网址'));
}

/* 阻止抓取本地/内网地址，降低 SSRF 风险 */
$host = (string)parse_url($url, PHP_URL_HOST);
if (strtolower($host) === 'localhost' || strtolower($host) === '127.0.0.1') {
    json_out(array('ok' => false, 'msg' => '不允许抓取本机地址，请填写公网网址'));
}
if (filter_var($host, FILTER_VALIDATE_IP)
    && !filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
    json_out(array('ok' => false, 'msg' => '不允许抓取内网地址，请填写公网网址'));
}

$iconDir = NAV_ROOT . '/assets/favicons';
if (!is_dir($iconDir) || !is_writable($iconDir)) {
    json_out(array('ok' => false, 'msg' => 'assets/favicons/ 目录不可写，请设置 755 权限'));
}

/** HTTP GET：cURL 优先，失效时退回 stream；限制体积与超时 */
function nav_http_get($url, $timeout, $maxBytes)
{
    $buffer = '';
    $tooBig = false;
    $code = 0;
    $contentType = '';

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => $timeout,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; NavSite/1.0; +favicon-fetch)',
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_WRITEFUNCTION  => function ($ch, $data) use (&$buffer, $maxBytes, &$tooBig) {
                if (strlen($buffer) + strlen($data) > $maxBytes) {
                    $tooBig = true;
                    return -1;
                }
                $buffer .= $data;
                return strlen($data);
            },
        ));
        curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($tooBig) {
            return array('ok' => false, 'msg' => '响应内容超过体积限制');
        }
        if ($error !== '' && $buffer === '') {
            return array('ok' => false, 'msg' => '请求失败：' . $error);
        }
    } else {
        $context = stream_context_create(array(
            'http' => array('timeout' => $timeout, 'ignore_errors' => true,
                'header' => "User-Agent: Mozilla/5.0 (compatible; NavSite/1.0)\r\n"),
            'ssl'  => array('verify_peer' => true, 'verify_peer_name' => true),
        ));
        $buffer = @file_get_contents($url, false, $context);
        if ($buffer === false) {
            return array('ok' => false, 'msg' => '请求失败，无法读取该网址');
        }
        if (strlen($buffer) > $maxBytes) {
            return array('ok' => false, 'msg' => '响应内容超过体积限制');
        }
        if (isset($http_response_header[0]) && preg_match('/HTTP\/\S+\s+(\d{3})/', $http_response_header[0], $m)) {
            $code = (int)$m[1];
        }
        foreach ($http_response_header as $header) {
            if (stripos($header, 'Content-Type:') === 0) {
                $contentType = trim(substr($header, strlen('Content-Type:')));
            }
        }
    }

    if ($code >= 400) {
        return array('ok' => false, 'msg' => '目标服务器返回 HTTP ' . $code);
    }
    if ($buffer === '') {
        return array('ok' => false, 'msg' => '目标页面返回空内容');
    }
    return array('ok' => true, 'body' => $buffer, 'ctype' => $contentType);
}

/** 把相对 URL 解析成绝对 URL */
function nav_resolve_url($base, $relative)
{
    $relative = trim($relative);
    if ($relative === '') return '';
    if (preg_match('#^https?://#i', $relative)) return $relative;
    if (strpos($relative, '//') === 0) {
        $scheme = parse_url($base, PHP_URL_SCHEME);
        return $scheme . ':' . $relative;
    }
    $parts = parse_url($base);
    $scheme = isset($parts['scheme']) ? $parts['scheme'] : 'http';
    $host = isset($parts['host']) ? $parts['host'] : '';
    $port = isset($parts['port']) ? ':' . $parts['port'] : '';
    if (strpos($relative, '/') === 0) {
        return $scheme . '://' . $host . $port . $relative;
    }
    $path = isset($parts['path']) ? $parts['path'] : '/';
    $dir = preg_replace('#/[^/]*$#', '', $path);
    $segments = explode('/', $dir . '/' . $relative);
    $out = array();
    foreach ($segments as $segment) {
        if ($segment === '' || $segment === '.') continue;
        if ($segment === '..') { array_pop($out); continue; }
        $out[] = $segment;
    }
    return $scheme . '://' . $host . $port . '/' . implode('/', $out);
}

/** 从 HTML 中找 icon 链接，找不到则回退 /favicon.ico */
function nav_find_icon_url($html, $pageUrl)
{
    $candidates = array();
    if (preg_match_all('/<link\b[^>]*>/i', $html, $matches)) {
        foreach ($matches[0] as $tag) {
            $rel = '';
            if (preg_match('/rel\s*=\s*(["\'])(.*?)\1/i', $tag, $m)) {
                $rel = $m[2];
            } elseif (preg_match('/rel\s*=\s*([^\s>]+)/i', $tag, $m)) {
                $rel = $m[1];
            }
            if (stripos($rel, 'icon') === false) continue;

            $href = '';
            if (preg_match('/href\s*=\s*(["\'])(.*?)\1/i', $tag, $m)) {
                $href = $m[2];
            } elseif (preg_match('/href\s*=\s*([^\s>]+)/i', $tag, $m)) {
                $href = $m[1];
            }
            $href = trim($href);
            if ($href === '') continue;

            $score = 1;
            if (stripos($rel, 'apple-touch-icon') !== false) $score = 3;
            elseif (stripos($rel, 'shortcut') !== false) $score = 2;
            $candidates[] = array('url' => nav_resolve_url($pageUrl, $href), 'score' => $score);
        }
    }
    if (!empty($candidates)) {
        usort($candidates, function ($a, $b) { return $b['score'] - $a['score']; });
        return $candidates[0]['url'];
    }
    return nav_resolve_url($pageUrl, '/favicon.ico');
}

/** 根据 Content-Type / 文件头判断扩展名 */
function nav_icon_extension($contentType, $body)
{
    $ct = strtolower((string)$contentType);
    if (strpos($ct, 'png') !== false) return 'png';
    if (strpos($ct, 'jpeg') !== false || strpos($ct, 'jpg') !== false) return 'jpg';
    if (strpos($ct, 'gif') !== false) return 'gif';
    if (strpos($ct, 'svg') !== false) return 'svg';
    if (strpos($ct, 'webp') !== false) return 'webp';
    if (substr($body, 0, 8) === "\x89PNG\r\n\x1a\n") return 'png';
    if (substr($body, 0, 3) === "\xFF\xD8\xFF") return 'jpg';
    if (substr($body, 0, 3) === 'GIF') return 'gif';
    if (strpos($ct, 'ico') !== false || strpos($ct, 'octet-stream') !== false) return 'ico';
    return '';
}

/* 1. 抓页面找图标地址 */
$page = nav_http_get($url, 5, 300000);
if (!$page['ok']) {
    json_out(array('ok' => false, 'msg' => $page['msg']));
}
$iconUrl = nav_find_icon_url($page['body'], $url);
if ($iconUrl === '') {
    json_out(array('ok' => false, 'msg' => '未能从页面中解析出图标地址'));
}

/* 2. 下载图标（上限 100KB） */
$icon = nav_http_get($iconUrl, 5, 102400);
if (!$icon['ok']) {
    json_out(array('ok' => false, 'msg' => '下载图标失败：' . $icon['msg'] . '（可手动填写图标地址）'));
}
$ext = nav_icon_extension($icon['ctype'], $icon['body']);
if ($ext === '') {
    json_out(array('ok' => false, 'msg' => '图标不是支持的图片格式（可手动填写图标地址）'));
}

/* 3. 按 URL 哈希命名并保存 */
$filename = md5($iconUrl) . '.' . $ext;
$target = $iconDir . '/' . $filename;
if (file_put_contents($target, $icon['body'], LOCK_EX) === false) {
    json_out(array('ok' => false, 'msg' => '保存图标失败，请检查 assets/favicons/ 权限'));
}
@chmod($target, 0644);

json_out(array('ok' => true, 'path' => 'assets/favicons/' . $filename, 'msg' => '图标已获取'));
