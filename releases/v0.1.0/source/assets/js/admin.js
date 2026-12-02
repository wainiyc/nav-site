/* 后台交互：删除二次确认 + 自动获取图标 */
(function () {
    'use strict';

    /* 删除等危险操作的二次确认 */
    Array.prototype.forEach.call(document.querySelectorAll('form[data-confirm]'), function (form) {
        form.addEventListener('submit', function (event) {
            var message = form.getAttribute('data-confirm') || '确定执行该操作吗？';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    /* 自动获取图标 */
    var btn = document.getElementById('btnFetchIcon');
    if (!btn) return;

    btn.addEventListener('click', async function () {
        var urlInput = document.getElementById('url');
        var iconInput = document.getElementById('icon');
        var hint = document.getElementById('iconHint');
        var url = urlInput ? urlInput.value.trim() : '';

        if (url === '') {
            hint.textContent = '请先填写站点网址';
            urlInput.focus();
            return;
        }

        var original = btn.textContent;
        btn.disabled = true;
        btn.textContent = '获取中...';
        hint.textContent = '正在抓取图标，最多等待 5 秒...';

        try {
            var data = new FormData();
            data.append('csrf_token', btn.getAttribute('data-csrf') || '');
            data.append('url', url);
            var response = await fetch('fetch_icon.php', {
                method: 'POST',
                body: data,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            var result = await response.json();
            if (result.ok) {
                iconInput.value = result.path;
                hint.textContent = '✓ ' + (result.msg || '图标已获取');
                if (result.path) {
                    var preview = document.createElement('img');
                    preview.src = '../' + result.path;
                    preview.alt = '';
                    preview.style.cssText = 'width:32px;height:32px;object-fit:cover;border-radius:6px;margin-left:8px;vertical-align:middle';
                    var old = hint.querySelector('img');
                    if (old) old.remove();
                    hint.appendChild(preview);
                }
            } else {
                hint.textContent = '✕ ' + (result.msg || '获取失败，可手动填写');
            }
        } catch (err) {
            hint.textContent = '✕ 请求失败：' + err.message + '（可手动填写图标地址）';
        } finally {
            btn.disabled = false;
            btn.textContent = original;
        }
    });
})();
