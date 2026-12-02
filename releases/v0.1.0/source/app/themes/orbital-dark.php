<?php
/** 前台主题：星轨暗夜 —— 数据由 index.php 注入，请勿直接访问本文件。 */
if (!defined('NAV_ROOT')) { http_response_code(404); exit; }
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?php echo e($siteName); ?> · 个人导航</title>
<style>
:root{
  --bg:#080b14; --panel:rgba(18,25,45,.62); --line:rgba(140,165,225,.14);
  --text:#e8edff; --sub:#818eae; --mint:#5eead4; --violet:#a78bfa;
  --header-h:72px; --bar-h:50px;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;min-height:100vh;background:var(--bg);color:var(--text);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;-webkit-font-smoothing:antialiased;overflow-x:auto}
a{color:inherit;text-decoration:none}

/* 星空背景 */
.cosmos{position:fixed;inset:0;z-index:-1;pointer-events:none;overflow:hidden}
.cosmos .stars{position:absolute;inset:0;opacity:.65;background-image:radial-gradient(1px 1px at 9% 18%,#fff,transparent),radial-gradient(1px 1px at 72% 12%,#b9e8ff,transparent),radial-gradient(2px 2px at 42% 62%,#fff,transparent),radial-gradient(1px 1px at 88% 55%,#d9c9ff,transparent),radial-gradient(1px 1px at 24% 82%,#fff,transparent),radial-gradient(1px 1px at 61% 33%,#fff,transparent),radial-gradient(1px 1px at 95% 88%,#fff,transparent)}
.cosmos .nebula{position:absolute;border-radius:50%;filter:blur(90px);opacity:.2}
.cosmos .n1{width:560px;height:560px;background:#6d5efc;top:-220px;right:-140px}
.cosmos .n2{width:480px;height:480px;background:#0ea5e9;bottom:-220px;left:-120px}

/* 顶栏 */
.topbar{position:sticky;top:0;z-index:60;height:var(--header-h);display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:18px;padding:0 clamp(16px,4vw,48px);background:rgba(8,11,20,.78);backdrop-filter:blur(20px) saturate(140%);border-bottom:1px solid var(--line)}
.brand{display:flex;align-items:center;gap:10px;min-width:0}
.logo{position:relative;width:36px;height:36px;flex:none;border-radius:50%;display:grid;place-items:center;font-weight:800;font-size:15px;color:#08101c;background:linear-gradient(135deg,var(--mint),var(--violet));box-shadow:0 0 20px rgba(94,234,212,.35)}
.logo::after{content:"";position:absolute;inset:-5px;border-radius:50%;border:1px dashed rgba(94,234,212,.4);animation:spin 14s linear infinite}
.brand-txt{font-size:15px;font-weight:750;letter-spacing:.06em;white-space:nowrap}
.brand-txt small{display:block;font-size:9px;letter-spacing:.2em;color:var(--sub);font-weight:600;margin-top:-3px}
.search{position:relative;width:min(400px,38vw)}
.search svg{position:absolute;left:15px;top:50%;transform:translateY(-50%);width:17px;height:17px;stroke:#7f8bb0;pointer-events:none}
.search input{width:100%;height:42px;padding:0 18px 0 42px;border-radius:999px;border:1px solid var(--line);background:rgba(255,255,255,.045);color:var(--text);font:inherit;font-size:13px;outline:none;transition:.24s}
.search input::placeholder{color:#7884a6}
.search input:focus{border-color:rgba(94,234,212,.6);background:rgba(255,255,255,.075);box-shadow:0 0 0 4px rgba(94,234,212,.08),0 0 28px rgba(94,234,212,.12)}
.right{display:flex;align-items:center;justify-content:flex-end;gap:9px;white-space:nowrap}
.pill{padding:7px 13px;border-radius:999px;border:1px solid var(--line);background:rgba(255,255,255,.03);color:#9aa6c6;font-size:11px;letter-spacing:.06em}
.pill b{color:var(--mint);font-weight:700}
@keyframes spin{to{transform:rotate(360deg)}}

/* 轨道横幅 */
.banner{max-width:1240px;margin:0 auto;padding:26px clamp(16px,4vw,48px) 6px;display:flex;align-items:center;justify-content:space-between;gap:24px}
.banner-txt .kicker{font-size:10px;letter-spacing:.24em;color:var(--violet);font-weight:700}
.banner-txt h1{margin:8px 0 6px;font-size:clamp(24px,3.6vw,34px);font-weight:800;letter-spacing:-.03em;background:linear-gradient(100deg,#fff 10%,#a5f3fc 55%,#c4b5fd);-webkit-background-clip:text;background-clip:text;color:transparent}
.banner-txt p{margin:0;color:var(--sub);font-size:13px}
.orbit{position:relative;width:150px;height:150px;flex:none}
.orbit .ring{position:absolute;border:1px solid rgba(167,139,250,.28);border-radius:50%;animation:spin 20s linear infinite}
.orbit .r1{inset:0}
.orbit .r2{inset:20px;border-color:rgba(94,234,212,.3);animation-duration:14s;animation-direction:reverse}
.orbit .r3{inset:40px;border-style:dashed;border-color:rgba(251,191,36,.24);animation-duration:9s}
.orbit .ring::after{content:"";position:absolute;width:7px;height:7px;border-radius:50%;top:-4px;left:calc(50% - 3px);background:var(--violet);box-shadow:0 0 14px var(--violet)}
.orbit .r2::after{background:var(--mint);box-shadow:0 0 14px var(--mint)}
.orbit .r3::after{background:#fbbf24;box-shadow:0 0 14px #fbbf24}
.orbit .core{position:absolute;inset:62px;border-radius:50%;background:radial-gradient(circle,#fff,var(--mint) 45%,transparent 72%);filter:blur(1px);box-shadow:0 0 30px rgba(94,234,212,.5)}

/* 快捷条 */
.quick{position:sticky;top:var(--header-h);z-index:50;height:var(--bar-h);display:flex;align-items:center;gap:8px;padding:0 clamp(16px,4vw,48px);overflow-x:auto;scrollbar-width:none;background:rgba(8,11,20,.62);backdrop-filter:blur(14px);border-bottom:1px solid rgba(140,165,225,.1)}
.quick::-webkit-scrollbar{display:none}
.quick a{flex:none;padding:6px 15px;border-radius:999px;border:1px solid var(--line);color:#929ebd;font-size:12px;white-space:nowrap;transition:.2s}
.quick a:hover,.quick a.active{color:#08101c;background:linear-gradient(120deg,var(--mint),#7dd3fc);border-color:transparent;font-weight:700;box-shadow:0 0 18px rgba(94,234,212,.25)}

/* 内容 */
.wrap{max-width:1240px;margin:0 auto;padding:22px clamp(16px,4vw,48px) 56px}
.section{margin-bottom:34px;scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 16px)}
.sec-head{position:sticky;top:calc(var(--header-h) + var(--bar-h));z-index:30;display:flex;align-items:center;gap:11px;padding:9px 0 12px;margin-bottom:4px;background:linear-gradient(180deg,var(--bg) 78%,rgba(8,11,20,0))}
.sec-head .spark{width:6px;height:6px;border-radius:50%;background:var(--mint);box-shadow:0 0 0 4px rgba(94,234,212,.1),0 0 12px var(--mint)}
.sec-head h2{margin:0;font-size:14px;font-weight:700;letter-spacing:.1em}
.sec-head .num{font-size:10px;color:#6f7c9c;letter-spacing:.1em}
.sec-head .line{flex:1;height:1px;background:linear-gradient(90deg,rgba(167,139,250,.3),transparent)}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:13px}
.card{position:relative;display:flex;align-items:center;gap:12px;padding:15px;border-radius:16px;background:linear-gradient(145deg,rgba(22,30,54,.72),rgba(12,17,32,.78));border:1px solid var(--line);box-shadow:inset 0 1px 0 rgba(255,255,255,.035);transition:transform .24s,box-shadow .24s,background .24s}
.card::before{content:"";position:absolute;inset:0;border-radius:16px;padding:1px;background:linear-gradient(135deg,rgba(94,234,212,.55),transparent 42%,transparent 58%,rgba(167,139,250,.55));-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude;opacity:0;transition:opacity .28s;pointer-events:none}
.card:hover{transform:translateY(-4px);background:linear-gradient(145deg,rgba(28,38,66,.85),rgba(14,20,38,.9));box-shadow:0 16px 38px rgba(0,0,0,.3),0 0 26px rgba(94,234,212,.08)}
.card:hover::before{opacity:1}
.ico{position:relative;width:42px;height:42px;flex:none;border-radius:50%;display:grid;place-items:center;color:#fff;font-size:13px;font-weight:800;background:linear-gradient(135deg,var(--c1),var(--c2));box-shadow:0 0 20px -6px var(--c1)}
.ico::after{content:"";position:absolute;inset:-5px;border-radius:50%;border:1px dashed rgba(94,234,212,.3);animation:spin 16s linear infinite}
.card-bd{min-width:0;flex:1}
.nm{display:block;font-size:14px;font-weight:700;color:#eef2ff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ds{display:block;margin-top:3px;font-size:12px;color:var(--sub);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.go{color:#667393;font-size:15px;opacity:0;transform:translateX(-4px);transition:.2s}
.card:hover .go{opacity:1;transform:none;color:var(--mint)}
.pin .card{background:linear-gradient(145deg,rgba(38,32,68,.75),rgba(16,18,38,.8))}
.empty{text-align:center;padding:70px 20px;color:var(--sub)}
.empty div{font-size:38px;color:var(--violet);margin-bottom:10px}
.empty p{font-size:17px;color:#eef2ff;margin:0 0 4px;font-weight:700}
.foot{text-align:center;padding:0 16px 34px;color:#5f6b8c;font-size:12px}
.foot a{color:#7b87a8}.foot a:hover{color:var(--mint)}
.backtop{position:fixed;right:18px;bottom:20px;z-index:70;width:42px;height:42px;border-radius:50%;border:1px solid rgba(94,234,212,.35);background:rgba(12,18,34,.9);color:var(--mint);font-size:17px;cursor:pointer;box-shadow:0 0 20px rgba(94,234,212,.14)}
.scheme-tag{position:fixed;top:14px;right:16px;z-index:90;padding:5px 11px;border-radius:999px;border:1px solid var(--line);background:rgba(8,11,20,.85);color:var(--mint);font:700 10px ui-monospace,Consolas,monospace;letter-spacing:.12em;pointer-events:none}
@media(max-width:900px){.orbit{width:110px;height:110px}.orbit .core{inset:46px}}
@media(max-width:640px){
  :root{--header-h:106px;--bar-h:46px}
  .topbar{height:var(--header-h);grid-template-columns:1fr;align-content:center;gap:8px;padding:9px 14px}
  .brand{justify-content:space-between}.brand-txt{font-size:14px}.right{display:none}
  .search{width:100%}
  .banner{padding:18px 14px 0}.orbit{display:none}.banner-txt p{font-size:12px}
  .quick{top:var(--header-h);padding:0 14px}
  .wrap{padding:16px 12px 40px}
  .section{scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 14px)}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
  .card{padding:11px;gap:9px;min-height:66px;border-radius:14px}
  .card::before{border-radius:14px}
  .ico{width:36px;height:36px;font-size:12px}
  .nm{font-size:13px}.ds{font-size:11px}.go{display:none}
  .sec-head h2{font-size:13px}
  .scheme-tag{display:none}
}
@media(max-width:350px){.grid{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}html{scroll-behavior:auto}}

/* 后台保存的站点图标；加载失败时自动回退首字母占位 */
.ico,.hero-ico{position:relative;overflow:hidden}
.ico img,.hero-ico img{position:absolute;left:0;top:0;width:100%;height:100%;object-fit:contain;padding:4px;border-radius:inherit;z-index:3;background:rgba(255,255,255,.92)}
</style>
</head>
<body id="top">
<div class="cosmos"><div class="stars"></div><div class="nebula n1"></div><div class="nebula n2"></div></div>

<header class="topbar">
  <a class="brand" href="#top"><span class="logo">N</span><span class="brand-txt"><?php echo e($siteName); ?><small>YOUR DIGITAL UNIVERSE</small></span></a>
  <div class="search">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    <input id="q" type="search" placeholder="在星系中搜索站点..." autocomplete="off" aria-label="搜索">
  </div>
  <div class="right"><span class="pill"><b>●</b> ONLINE</span><span class="pill"><?php echo count($themeSites); ?> SITES</span></div>
</header>

<nav class="quick" id="quick" aria-label="快捷导航"></nav>
<div class="banner">
  <div class="banner-txt"><span class="kicker">EXPLORE / 探索</span><h1>你的数字宇宙</h1><p>常用站点如星轨般井然有序，触手可及。</p></div>
  <div class="orbit"><div class="ring r1"></div><div class="ring r2"></div><div class="ring r3"></div><div class="core"></div></div>
</div>
<main class="wrap" id="main"></main>
<footer class="foot"><?php echo e($siteName); ?> · 个人导航站 &nbsp;·&nbsp; <a href="<?php echo url('admin/index.php'); ?>">管理后台</a></footer>
<button class="backtop" id="backtop" aria-label="回到顶部" hidden>↑</button>

<script>
var CATS = <?php echo json_encode($themeCats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
var SITES = <?php echo json_encode($themeSites, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function iconHTML(s){return s.img?'<img src="'+esc(s.img)+'" alt="" loading="lazy" decoding="async" onerror="this.remove()">':esc(s.icon)}
function match(s,q){return !q||(s.name+' '+s.desc+' '+s.url).toLowerCase().indexOf(q)>-1}
function card(s){return '<a class="card" href="'+esc(s.url)+'" target="' + (s.blank ? '_blank' : '_self') + '" rel="noopener" style="--c1:'+s.c1+';--c2:'+s.c2+'" data-search="'+esc((s.name+' '+s.desc+' '+s.url).toLowerCase())+'"><span class="ico">'+iconHTML(s)+'</span><span class="card-bd"><span class="nm">'+esc(s.name)+'</span><span class="ds">'+esc(s.desc)+'</span></span><span class="go">↗</span></a>'}
function section(id,title,list,cls){return '<section class="section '+(cls||'')+'" id="'+id+'"><div class="sec-head"><span class="spark"></span><h2>'+esc(title)+'</h2><span class="num">'+String(list.length).padStart(2,'0')+' OBJECTS</span><span class="line"></span></div><div class="grid">'+list.map(card).join('')+'</div></section>'}
function render(){
 var q=(document.getElementById('q').value||'').trim().toLowerCase(),html='',quick='',total=0;
 var pins=SITES.filter(function(s){return s.pin&&match(s,q)});
 if(pins.length){html+=section('pin','★ 常用 / PINNED',pins,'pin');quick+='<a href="#pin">★ 常用</a>';total+=pins.length}
 CATS.forEach(function(c){
   var list=SITES.filter(function(s){return !s.pin&&s.cat===c.id&&match(s,q)});
   if(!list.length)return;
   html+=section('cat-'+c.id,c.name,list);quick+='<a href="#cat-'+c.id+'">'+esc(c.name)+'</a>';total+=list.length
 });
 if(!total)html='<div class="empty"><div>✧</div><p>未找到相关星体</p><span>换个关键词试试吧</span></div>';
 document.getElementById('main').innerHTML=html;
 document.getElementById('quick').innerHTML=quick;
 highlight()
}
function highlight(){
 var off=document.documentElement.clientWidth<=640?166:144,id='';
 document.querySelectorAll('.section').forEach(function(s){if(!s.hidden&&s.getBoundingClientRect().top<=off)id=s.id});
 document.querySelectorAll('.quick a').forEach(function(a){a.classList.toggle('active',a.getAttribute('href')==='#'+id)});
 document.getElementById('backtop').hidden=window.pageYOffset<300
}
document.getElementById('q').addEventListener('input',render);
document.getElementById('backtop').addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'})});
window.addEventListener('scroll',highlight,{passive:true});
render();
</script>
</body>
</html>
