<?php
/** 前台主题：极光玻璃 —— 数据由 index.php 注入，请勿直接访问本文件。 */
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
  --bg:#eef2fa; --ink:#1c2440; --sub:#7b87a6; --accent:#6d5efc;
  --glass:rgba(255,255,255,.62); --line:rgba(255,255,255,.88);
  --header-h:76px; --bar-h:50px;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;min-height:100vh;background:var(--bg);color:var(--ink);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;-webkit-font-smoothing:antialiased;overflow-x:auto}
a{color:inherit;text-decoration:none}

/* 流动极光背景 */
.aurora{position:fixed;inset:0;z-index:-1;overflow:hidden}
.aurora i{position:absolute;display:block;border-radius:50%;filter:blur(78px);opacity:.5;animation:float 22s ease-in-out infinite alternate}
.a1{width:640px;height:640px;background:linear-gradient(135deg,#c7d2fe,#a5b4fc);top:-250px;left:-150px}
.a2{width:560px;height:560px;background:linear-gradient(135deg,#fbcfe8,#f9a8d4);top:5%;right:-170px;animation-delay:-7s}
.a3{width:500px;height:500px;background:linear-gradient(135deg,#a7f3d0,#6ee7b7);bottom:-210px;left:28%;animation-delay:-13s}
.a4{width:420px;height:420px;background:linear-gradient(135deg:#bae6fd,#7dd3fc);bottom:8%;right:6%;animation-delay:-17s}
@keyframes float{to{transform:translate(65px,50px) scale(1.16)}}

/* 顶栏 */
.topbar{position:sticky;top:0;z-index:60;height:var(--header-h);display:flex;align-items:center;justify-content:space-between;gap:20px;padding:0 clamp(16px,4vw,48px);background:rgba(255,255,255,.62);backdrop-filter:blur(22px) saturate(160%);border-bottom:1px solid rgba(255,255,255,.75);box-shadow:0 4px 24px rgba(40,55,95,.05)}
.brand{display:flex;align-items:center;gap:11px;flex:none}
.logo{width:40px;height:40px;display:grid;place-items:center;border-radius:13px;color:#fff;font-weight:800;font-size:19px;background:linear-gradient(135deg,#7c6cff,#b06cf6);box-shadow:0 8px 20px -6px #7c6cff,inset 0 1px 0 rgba(255,255,255,.5)}
.brand-txt{font-size:17px;font-weight:800;letter-spacing:-.02em}
.brand-txt small{display:block;font-size:10px;letter-spacing:.18em;color:var(--sub);font-weight:600;margin-top:-2px}
.search{position:relative;width:min(390px,44vw);flex:none}
.search svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:17px;height:17px;stroke:#9aa5c0;pointer-events:none}
.search input{width:100%;height:44px;padding:0 16px 0 42px;border-radius:14px;border:1px solid rgba(255,255,255,.9);background:rgba(255,255,255,.7);color:var(--ink);font-size:14px;outline:none;transition:.22s;box-shadow:0 4px 16px rgba(40,55,95,.05);-webkit-appearance:none}
.search input::placeholder{color:#9aa5c0}
.search input:focus{background:#fff;border-color:#cfc9ff;box-shadow:0 0 0 4px rgba(109,94,252,.1),0 8px 24px rgba(109,94,252,.12)}
.badge{display:flex;align-items:center;gap:8px;flex:none;padding:7px 14px;border-radius:999px;background:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.9);font-size:11px;font-weight:700;letter-spacing:.08em;color:#6b78a0}
.badge i{width:7px;height:7px;border-radius:50%;background:#34d399;box-shadow:0 0 8px #34d399}

/* 快捷条 */
.quick{position:sticky;top:var(--header-h);z-index:50;height:var(--bar-h);display:flex;align-items:center;gap:8px;padding:0 clamp(16px,4vw,48px);overflow-x:auto;scrollbar-width:none;background:rgba(255,255,255,.42);backdrop-filter:blur(18px);border-bottom:1px solid rgba(255,255,255,.6)}
.quick::-webkit-scrollbar{display:none}
.quick a{flex:none;padding:7px 17px;border-radius:999px;border:1px solid rgba(255,255,255,.9);background:rgba(255,255,255,.55);color:#6d7899;font-size:13px;font-weight:600;white-space:nowrap;transition:.2s}
.quick a:hover,.quick a.active{color:#fff;border-color:transparent;background:linear-gradient(135deg,#7c6cff,#a06cf6);box-shadow:0 6px 18px -6px #7c6cff}

/* 内容 */
.wrap{max-width:1240px;margin:0 auto;padding:28px clamp(16px,4vw,48px) 60px}
.section{margin-bottom:34px;scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 18px)}
.sec-head{position:sticky;top:calc(var(--header-h) + var(--bar-h));z-index:30;display:flex;align-items:center;gap:10px;padding:10px 0 12px;margin-bottom:6px;background:linear-gradient(180deg,var(--bg) 76%,rgba(238,242,250,0))}
.sec-head .dot{width:8px;height:8px;border-radius:50%;background:linear-gradient(135deg,#7c6cff,#b06cf6);box-shadow:0 0 0 4px rgba(124,108,255,.12)}
.sec-head h2{margin:0;font-size:17px;font-weight:800;letter-spacing:-.01em;color:#26304f}
.sec-head .num{font-size:11px;font-weight:700;color:#9aa5c0;background:rgba(255,255,255,.65);border:1px solid rgba(255,255,255,.9);border-radius:999px;padding:2px 9px}
.sec-head .line{flex:1;height:1px;background:linear-gradient(90deg,rgba(120,135,175,.2),transparent)}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(236px,1fr));gap:14px}
.card{display:flex;align-items:center;gap:13px;padding:15px;border-radius:18px;background:var(--glass);border:1px solid var(--line);box-shadow:0 8px 28px rgba(36,48,90,.07),inset 0 1px 0 rgba(255,255,255,.85);backdrop-filter:blur(20px) saturate(150%);transition:transform .24s cubic-bezier(.2,.8,.2,1),box-shadow .24s,background .24s}
.card:hover{transform:translateY(-4px);background:rgba(255,255,255,.85);box-shadow:0 18px 42px rgba(36,48,90,.14),inset 0 1px 0 #fff}
.ico{position:relative;width:46px;height:46px;flex:none;border-radius:14px;display:grid;place-items:center;overflow:hidden;color:#fff;font-size:14px;font-weight:800;background:linear-gradient(135deg,var(--c1),var(--c2));box-shadow:0 8px 18px -8px var(--c1),inset 0 1px 0 rgba(255,255,255,.45)}
.ico::after{content:"";position:absolute;inset:0;background:linear-gradient(160deg,rgba(255,255,255,.4),transparent 55%)}
.ico span{position:relative;z-index:1}
.card-bd{min-width:0;flex:1}
.nm{display:block;font-size:14px;font-weight:750;color:#26304f;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ds{display:block;margin-top:3px;font-size:12px;color:var(--sub);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.arrow{color:#b3bdd4;font-size:16px;opacity:0;transform:translateX(-5px);transition:.22s}
.card:hover .arrow{opacity:1;transform:none;color:#7c6cff}
.pin .card{background:linear-gradient(135deg,rgba(255,255,255,.78),rgba(238,233,255,.6));border-color:rgba(190,175,255,.75)}
.empty{text-align:center;padding:70px 20px;color:var(--sub)}
.empty div{font-size:40px;margin-bottom:10px;color:#a99bff}
.empty p{font-size:17px;color:#26304f;margin:0 0 4px;font-weight:800}
.foot{text-align:center;padding:0 16px 34px;color:#9aa5c0;font-size:12px}
.foot a{color:#8e98b6}.foot a:hover{color:#7c6cff}
.backtop{position:fixed;right:18px;bottom:20px;z-index:70;width:44px;height:44px;border-radius:14px;border:1px solid rgba(255,255,255,.9);background:rgba(255,255,255,.75);backdrop-filter:blur(10px);color:#7c6cff;font-size:18px;cursor:pointer;box-shadow:0 10px 28px rgba(40,55,95,.14)}
.scheme-tag{position:fixed;top:14px;right:16px;z-index:90;padding:6px 12px;border-radius:9px;background:rgba(255,255,255,.75);backdrop-filter:blur(10px);border:1px solid #fff;color:#7c6cff;font:700 10px ui-monospace,Consolas,monospace;letter-spacing:.12em;pointer-events:none;box-shadow:0 4px 14px rgba(40,55,95,.08)}
@media(max-width:640px){
  :root{--header-h:110px;--bar-h:48px}
  .topbar{height:var(--header-h);flex-direction:column;align-items:stretch;justify-content:center;gap:9px;padding:9px 14px}
  .brand{justify-content:space-between}.brand-txt{font-size:15px}.badge{display:none}
  .search{width:100%}
  .quick{top:var(--header-h);padding:0 14px}
  .wrap{padding:16px 12px 40px}
  .section{scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 14px)}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
  .card{padding:11px;gap:10px;min-height:66px;border-radius:15px}
  .ico{width:38px;height:38px;border-radius:11px;font-size:12px}
  .nm{font-size:13px}.ds{font-size:11px}.arrow{display:none}
  .sec-head h2{font-size:15px}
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
<div class="aurora"><i class="a1"></i><i class="a2"></i><i class="a3"></i><i class="a4"></i></div>

<header class="topbar">
  <a class="brand" href="#top"><span class="logo">N</span><span class="brand-txt"><?php echo e($siteName); ?><small>PERSONAL SPACE</small></span></a>
  <div class="search">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    <input id="q" type="search" placeholder="搜索名称、描述或网址..." autocomplete="off" aria-label="搜索">
  </div>
  <div class="badge"><i></i>ALL SYSTEMS GO</div>
</header>

<nav class="quick" id="quick" aria-label="快捷导航"></nav>
<main class="wrap" id="main"></main>
<footer class="foot"><?php echo e($siteName); ?> · 简洁、轻盈、触手可及 &nbsp;·&nbsp; <a href="<?php echo url('admin/index.php'); ?>">管理后台</a></footer>
<button class="backtop" id="backtop" aria-label="回到顶部" hidden>↑</button>

<script>
var CATS = <?php echo json_encode($themeCats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
var SITES = <?php echo json_encode($themeSites, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function iconHTML(s){return s.img?'<img src="'+esc(s.img)+'" alt="" loading="lazy" decoding="async" onerror="this.remove()">':esc(s.icon)}
function match(s,q){return !q||(s.name+' '+s.desc+' '+s.url).toLowerCase().indexOf(q)>-1}
function card(s){return '<a class="card" href="'+esc(s.url)+'" target="' + (s.blank ? '_blank' : '_self') + '" rel="noopener" data-search="'+esc((s.name+' '+s.desc+' '+s.url).toLowerCase())+'">'+
 '<span class="ico" style="--c1:'+s.c1+';--c2:'+s.c2+'"><span>'+iconHTML(s)+'</span></span><span class="card-bd"><span class="nm">'+esc(s.name)+'</span><span class="ds">'+esc(s.desc)+'</span></span><span class="arrow">↗</span></a>'}
function section(id,title,list,cls){return '<section class="section '+(cls||'')+'" id="'+id+'"><div class="sec-head"><span class="dot"></span><h2>'+esc(title)+'</h2><span class="num">'+list.length+'</span><span class="line"></span></div><div class="grid">'+list.map(card).join('')+'</div></section>'}
function render(){
 var q=(document.getElementById('q').value||'').trim().toLowerCase(),html='',quick='',total=0;
 var pins=SITES.filter(function(s){return s.pin&&match(s,q)});
 if(pins.length){html+=section('pin','★ 常用',pins,'pin');quick+='<a href="#pin">★ 常用</a>';total+=pins.length}
 CATS.forEach(function(c){
   var list=SITES.filter(function(s){return !s.pin&&s.cat===c.id&&match(s,q)});
   if(!list.length)return;
   html+=section('cat-'+c.id,c.name,list);quick+='<a href="#cat-'+c.id+'">'+esc(c.name)+'</a>';total+=list.length
 });
 if(!total)html='<div class="empty"><div>⌕</div><p>未找到相关站点</p><span>换个关键词试试吧</span></div>';
 document.getElementById('main').innerHTML=html;
 document.getElementById('quick').innerHTML=quick;
 highlight()
}
function highlight(){
 var off=document.documentElement.clientWidth<=640?172:148,id='';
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
