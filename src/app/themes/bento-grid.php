<?php
/** 前台主题：方格矩阵 —— 数据由 index.php 注入，请勿直接访问本文件。 */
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
  --bg:#f5f6f8; --ink:#161a24; --sub:#8a90a2; --card:#fff; --accent:#ff6b35;
  --header-h:72px; --bar-h:50px;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;min-height:100vh;background:var(--bg);color:var(--ink);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;-webkit-font-smoothing:antialiased;overflow-x:auto}
a{color:inherit;text-decoration:none}

/* 顶栏 */
.topbar{position:sticky;top:0;z-index:60;height:var(--header-h);display:flex;align-items:center;justify-content:space-between;gap:18px;padding:0 clamp(16px,4vw,48px);background:rgba(255,255,255,.84);backdrop-filter:blur(20px);border-bottom:1px solid rgba(20,24,36,.06)}
.brand{display:flex;align-items:center;gap:10px;flex:none}
.logo{width:38px;height:38px;border-radius:12px;display:grid;place-items:center;background:var(--ink);color:#fff;font-weight:800;font-size:18px}
.brand-txt{font-size:17px;font-weight:800;letter-spacing:-.03em}
.brand-txt small{display:block;font-size:10px;color:var(--sub);letter-spacing:.12em;font-weight:600;margin-top:-3px}
.search{position:relative;width:min(380px,42vw);flex:none}
.search svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:17px;height:17px;stroke:#a3a9b8;pointer-events:none}
.search input{width:100%;height:44px;padding:0 16px 0 42px;border-radius:14px;border:1px solid #e6e8ee;background:#f4f5f8;color:var(--ink);font:inherit;font-size:14px;outline:none;transition:.2s}
.search input::placeholder{color:#a3a9b8}
.search input:focus{background:#fff;border-color:#ffb694;box-shadow:0 0 0 4px rgba(255,107,53,.1)}
.avatar{flex:none;width:38px;height:38px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(135deg,#ffb35c,#ff6b35);color:#fff;font-weight:800;font-size:13px;box-shadow:0 6px 16px -6px #ff6b35}

/* 快捷条 */
.quick{position:sticky;top:var(--header-h);z-index:50;height:var(--bar-h);display:flex;align-items:center;gap:8px;padding:0 clamp(16px,4vw,48px);overflow-x:auto;scrollbar-width:none;background:rgba(255,255,255,.72);backdrop-filter:blur(16px);border-bottom:1px solid rgba(20,24,36,.05)}
.quick::-webkit-scrollbar{display:none}
.quick a{flex:none;padding:7px 16px;border-radius:999px;background:#fff;border:1px solid #e8eaf0;color:#777f92;font-size:13px;font-weight:600;white-space:nowrap;transition:.2s}
.quick a:hover,.quick a.active{background:var(--ink);border-color:var(--ink);color:#fff}

/* 欢迎横幅 */
.hero-banner{max-width:1240px;margin:0 auto;padding:30px clamp(16px,4vw,48px) 4px;display:flex;align-items:flex-end;justify-content:space-between;gap:20px}
.eyebrow{font-size:11px;font-weight:800;letter-spacing:.18em;color:var(--accent)}
.hero-banner h1{margin:6px 0 4px;font-size:clamp(26px,4vw,38px);font-weight:850;letter-spacing:-.045em}
.hero-banner p{margin:0;color:var(--sub);font-size:14px}
.hero-shape{width:120px;height:70px;flex:none;position:relative}
.hero-shape i{position:absolute;border-radius:16px;transform:rotate(-12deg)}
.hero-shape i:nth-child(1){inset:8px 40px 12px 0;background:linear-gradient(135deg,#ffcf9e,#ff8a4c)}
.hero-shape i:nth-child(2){inset:0 0 20px 46px;background:linear-gradient(135deg,#9db8ff,#6d7ff5);opacity:.9}
.hero-shape i:nth-child(3){inset:34px 12px 0 24px;background:linear-gradient(135deg,#a8f0d8,#4fd1a5);opacity:.85}

/* 内容 Bento 网格 */
.wrap{max-width:1240px;margin:0 auto;padding:22px clamp(16px,4vw,48px) 60px}
.section{margin-bottom:34px;scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 16px)}
.sec-head{position:sticky;top:calc(var(--header-h) + var(--bar-h));z-index:30;display:flex;align-items:baseline;gap:11px;padding:10px 0 12px;margin-bottom:4px;background:linear-gradient(180deg,var(--bg) 80%,rgba(245,246,248,0))}
.sec-head h2{margin:0;font-size:20px;font-weight:850;letter-spacing:-.035em}
.sec-head .num{font-size:12px;font-weight:700;color:#b0b6c4}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(184px,1fr));grid-auto-rows:88px;grid-auto-flow:dense;gap:12px}
.card{position:relative;display:flex;align-items:center;gap:11px;padding:14px;border-radius:20px;background:var(--card);border:1px solid rgba(20,24,36,.045);box-shadow:0 4px 16px rgba(20,24,36,.045);overflow:hidden;transition:transform .24s cubic-bezier(.2,.8,.2,1),box-shadow .24s}
.card:hover{transform:translateY(-4px) scale(1.012);box-shadow:0 16px 36px rgba(20,24,36,.12)}
.card.wide{grid-column:span 2}
.card.hero{grid-column:span 2;grid-row:span 2;align-items:flex-start;flex-direction:column;justify-content:flex-end;padding:20px;background:linear-gradient(145deg,#1d2333,#0f1320);color:#fff;border:0;box-shadow:0 18px 40px -14px rgba(20,24,36,.5)}
.card.hero::before{content:"";position:absolute;width:220px;height:220px;border-radius:50%;right:-80px;top:-90px;background:radial-gradient(circle,rgba(255,139,76,.5),transparent 68%)}
.card.hero::after{content:"";position:absolute;width:180px;height:180px;border-radius:50%;left:-70px;bottom:-100px;background:radial-gradient(circle,rgba(109,127,245,.5),transparent 68%)}
.ico{position:relative;width:44px;height:44px;flex:none;border-radius:14px;display:grid;place-items:center;color:#fff;font-size:14px;font-weight:800;background:linear-gradient(135deg,var(--c1),var(--c2));box-shadow:0 8px 18px -8px var(--c1)}
.bd{position:relative;min-width:0;flex:1}
.nm{display:block;font-size:14px;font-weight:750;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ds{display:block;margin-top:3px;font-size:12px;color:var(--sub);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.hero-ico{position:relative;z-index:1;width:56px;height:56px;border-radius:17px;display:grid;place-items:center;font-size:18px;font-weight:800;background:linear-gradient(135deg,var(--c1),var(--c2));box-shadow:0 10px 26px -8px var(--c1)}
.hero-bd{position:relative;z-index:1}
.hero-tag{font-size:10px;font-weight:800;letter-spacing:.16em;color:#ffb080}
.hero-bd h3{margin:4px 0;font-size:21px;font-weight:800;letter-spacing:-.03em}
.hero-bd p{margin:0;font-size:12px;color:#aab3cb;max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.go{position:absolute;right:18px;bottom:18px;z-index:1;width:30px;height:30px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.13);color:#fff;font-size:14px}
.empty{text-align:center;padding:70px 20px;color:var(--sub)}
.empty div{font-size:42px;margin-bottom:10px}
.empty p{font-size:17px;color:var(--ink);margin:0 0 4px;font-weight:800}
.foot{text-align:center;padding:0 16px 34px;color:#adb3c1;font-size:12px}
.foot a{color:#a0a7b8}.foot a:hover{color:var(--accent)}
.backtop{position:fixed;right:18px;bottom:20px;z-index:70;width:44px;height:44px;border-radius:15px;border:0;background:var(--ink);color:#fff;font-size:18px;cursor:pointer;box-shadow:0 12px 28px rgba(20,24,36,.25)}
.scheme-tag{position:fixed;top:14px;right:16px;z-index:90;padding:6px 12px;border-radius:9px;background:rgba(255,255,255,.9);backdrop-filter:blur(8px);color:var(--accent);font:800 10px ui-monospace,Consolas,monospace;letter-spacing:.12em;pointer-events:none;box-shadow:0 4px 14px rgba(20,24,36,.08)}
@media(max-width:900px){.grid{grid-template-columns:repeat(auto-fill,minmax(160px,1fr))}.hero-banner{padding-top:22px}}
@media(max-width:640px){
  :root{--header-h:106px;--bar-h:48px}
  .topbar{height:var(--header-h);flex-direction:column;align-items:stretch;justify-content:center;gap:9px;padding:9px 14px}
  .brand{justify-content:space-between}.brand-txt{font-size:15px}.avatar{display:none}
  .search{width:100%}
  .quick{top:var(--header-h);padding:0 14px}
  .hero-banner{padding:18px 14px 0}.hero-shape{display:none}.hero-banner h1{font-size:24px}
  .wrap{padding:16px 12px 40px}
  .section{scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 14px)}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr));grid-auto-rows:auto;gap:9px}
  .card,.card.wide{min-height:72px;padding:11px;border-radius:16px}
  .card.hero{grid-column:span 2;grid-row:span 1;min-height:150px;padding:16px;border-radius:18px}
  .ico{width:38px;height:38px;border-radius:12px;font-size:12px}
  .nm{font-size:13px}.ds{font-size:11px}
  .sec-head h2{font-size:17px}
  .scheme-tag{display:none}
}
@media(max-width:350px){.grid{grid-template-columns:1fr}.card.hero{grid-column:span 1}}
@media(prefers-reduced-motion:reduce){*{transition:none!important}html{scroll-behavior:auto}}

/* 后台保存的站点图标；加载失败时自动回退首字母占位 */
.ico,.hero-ico{position:relative;overflow:hidden}
.ico img,.hero-ico img{position:absolute;left:0;top:0;width:100%;height:100%;object-fit:contain;padding:4px;border-radius:inherit;z-index:3;background:rgba(255,255,255,.92)}
</style>
</head>
<body id="top">

<header class="topbar">
  <a class="brand" href="#top"><span class="logo">N</span><span class="brand-txt"><?php echo e($siteName); ?><small>CURATED LINKS</small></span></a>
  <div class="search">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    <input id="q" type="search" placeholder="搜索站点..." autocomplete="off" aria-label="搜索">
  </div>
  <div class="avatar">ME</div>
</header>

<nav class="quick" id="quick" aria-label="快捷导航"></nav>
<div class="hero-banner">
  <div><span class="eyebrow">YOUR DIGITAL DESK</span><h1>常用站点，一触即达</h1><p>把散落各处的灵感与工具，收进一个整齐的方格。</p></div>
  <div class="hero-shape"><i></i><i></i><i></i></div>
</div>
<main class="wrap" id="main"></main>
<footer class="foot"><?php echo e($siteName); ?> &nbsp;·&nbsp; <a href="<?php echo url('admin/index.php'); ?>">管理后台</a></footer>
<button class="backtop" id="backtop" aria-label="回到顶部" hidden>↑</button>

<script>
var CATS = <?php echo json_encode($themeCats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
var SITES = <?php echo json_encode($themeSites, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function iconHTML(s){return s.img?'<img src="'+esc(s.img)+'" alt="" loading="lazy" decoding="async" onerror="this.remove()">':esc(s.icon)}
function match(s,q){return !q||(s.name+' '+s.desc+' '+s.url).toLowerCase().indexOf(q)>-1}
function hero(s){return '<a class="card hero" href="'+esc(s.url)+'" target="' + (s.blank ? '_blank' : '_self') + '" rel="noopener" style="--c1:'+s.c1+';--c2:'+s.c2+'" data-search="'+esc((s.name+' '+s.desc+' '+s.url).toLowerCase())+'"><span class="hero-ico">'+iconHTML(s)+'</span><span class="hero-bd"><span class="hero-tag">★ FEATURED</span><h3>'+esc(s.name)+'</h3><p>'+esc(s.desc)+'</p></span><span class="go">↗</span></a>'}
function card(s,i){return '<a class="card '+(i===0?'wide':'')+'" href="'+esc(s.url)+'" target="' + (s.blank ? '_blank' : '_self') + '" rel="noopener" style="--c1:'+s.c1+';--c2:'+s.c2+'" data-search="'+esc((s.name+' '+s.desc+' '+s.url).toLowerCase())+'"><span class="ico">'+iconHTML(s)+'</span><span class="bd"><span class="nm">'+esc(s.name)+'</span><span class="ds">'+esc(s.desc)+'</span></span></a>'}
function section(id,title,list,cls){var cards=cls==='pin'?list.map(function(s,i){return i===0?hero(s):card(s,0)}).join(''):list.map(card).join('');return '<section class="section '+(cls||'')+'" id="'+id+'"><div class="sec-head"><h2>'+esc(title)+'</h2><span class="num">'+list.length+' 个站点</span></div><div class="grid">'+cards+'</div></section>'}
function render(){
 var q=(document.getElementById('q').value||'').trim().toLowerCase(),html='',quick='',total=0;
 var pins=SITES.filter(function(s){return s.pin&&match(s,q)});
 if(pins.length){html+=section('pin','★ 常用',pins,'pin');quick+='<a href="#pin">★ 常用</a>';total+=pins.length}
 CATS.forEach(function(c){
   var list=SITES.filter(function(s){return !s.pin&&s.cat===c.id&&match(s,q)});
   if(!list.length)return;
   html+=section('cat-'+c.id,c.name,list);quick+='<a href="#cat-'+c.id+'">'+esc(c.name)+'</a>';total+=list.length
 });
 if(!total)html='<div class="empty"><div>( ｡•́︿•̀｡ )</div><p>未找到相关站点</p><span>换个关键词试试吧</span></div>';
 document.getElementById('main').innerHTML=html;
 document.getElementById('quick').innerHTML=quick;
 highlight()
}
function highlight(){
 var off=document.documentElement.clientWidth<=640?168:144,id='';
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
