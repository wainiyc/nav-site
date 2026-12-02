<?php
/** 前台主题：霓虹深空 —— 数据由 index.php 注入，请勿直接访问本文件。 */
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
  --bg:#060916; --line:rgba(125,180,255,.16); --cyan:#4de8ff; --violet:#a06bff;
  --text:#eaf2ff; --muted:#8493bd; --header-h:74px; --bar-h:52px;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;min-height:100vh;background:var(--bg);color:var(--text);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;overflow-x:auto;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}

/* 背景特效 */
.bg-fx{position:fixed;inset:0;z-index:-1;overflow:hidden;pointer-events:none}
.bg-fx .grid{position:absolute;inset:-40%;background-image:linear-gradient(rgba(99,179,255,.07) 1px,transparent 1px),linear-gradient(90deg,rgba(99,179,255,.07) 1px,transparent 1px);background-size:48px 48px;transform:perspective(560px) rotateX(62deg) translateY(12%);-webkit-mask-image:linear-gradient(to bottom,transparent 5%,#000 40%,transparent 88%);mask-image:linear-gradient(to bottom,transparent 5%,#000 40%,transparent 88%)}
.bg-fx .orb{position:absolute;border-radius:50%;filter:blur(85px);opacity:.26;animation:drift 17s ease-in-out infinite alternate}
.orb.a{width:540px;height:540px;background:#2563eb;top:-190px;left:-140px}
.orb.b{width:470px;height:470px;background:#8b5cf6;top:12%;right:-180px;animation-delay:-6s}
.orb.c{width:420px;height:420px;background:#06b6d4;bottom:-190px;left:32%;animation-delay:-11s}
.bg-fx .stars{position:absolute;inset:0;opacity:.5;background-image:radial-gradient(1px 1px at 12% 22%,#fff,transparent),radial-gradient(1px 1px at 78% 14%,#bfe9ff,transparent),radial-gradient(1px 1px at 35% 68%,#fff,transparent),radial-gradient(1px 1px at 88% 76%,#d8c8ff,transparent),radial-gradient(1px 1px at 55% 42%,#fff,transparent),radial-gradient(1px 1px at 8% 88%,#fff,transparent)}
@keyframes drift{to{transform:translate(70px,55px) scale(1.14)}}

/* 顶栏 */
.topbar{position:sticky;top:0;z-index:60;height:var(--header-h);display:flex;align-items:center;justify-content:space-between;gap:20px;padding:0 clamp(16px,4vw,48px);background:rgba(6,9,22,.74);backdrop-filter:blur(18px) saturate(140%);border-bottom:1px solid var(--line)}
.topbar::after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:1px;background:linear-gradient(90deg,transparent,var(--cyan),var(--violet),transparent);opacity:.8}
.brand{display:flex;align-items:center;gap:11px;flex:none}
.logo{width:38px;height:38px;display:grid;place-items:center;border-radius:11px;font-weight:900;font-size:18px;color:#04060f;background:linear-gradient(135deg,var(--cyan),var(--violet));box-shadow:0 0 22px rgba(77,232,255,.38)}
.brand-txt{font-size:17px;font-weight:800;letter-spacing:.16em}
.brand-txt small{display:block;font-size:10px;letter-spacing:.24em;color:var(--muted);font-weight:600;margin-top:-2px}
.status{display:flex;align-items:center;gap:7px;font:600 10px ui-monospace,SFMono-Regular,Consolas,monospace;letter-spacing:.14em;color:#7ce0b4;flex:none}
.status i{width:6px;height:6px;border-radius:50%;background:#34d399;box-shadow:0 0 10px #34d399;animation:blink 1.8s infinite}
@keyframes blink{50%{opacity:.3}}
.search{position:relative;width:min(380px,44vw);flex:none}
.search svg{position:absolute;left:13px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:#7f8fba;pointer-events:none}
.search input{width:100%;height:42px;padding:0 14px 0 40px;border-radius:12px;border:1px solid var(--line);background:rgba(255,255,255,.045);color:var(--text);font-size:14px;outline:none;transition:.22s;-webkit-appearance:none}
.search input::placeholder{color:#7484ae}
.search input:focus{border-color:rgba(77,232,255,.7);background:rgba(255,255,255,.075);box-shadow:0 0 0 3px rgba(77,232,255,.1),0 0 26px rgba(77,232,255,.14)}

/* 快捷条 */
.quick{position:sticky;top:var(--header-h);z-index:50;height:var(--bar-h);display:flex;align-items:center;gap:8px;padding:0 clamp(16px,4vw,48px);overflow-x:auto;scrollbar-width:none;background:rgba(6,9,22,.6);backdrop-filter:blur(14px);border-bottom:1px solid rgba(125,180,255,.09)}
.quick::-webkit-scrollbar{display:none}
.quick a{flex:none;padding:7px 16px;border-radius:999px;border:1px solid var(--line);background:rgba(255,255,255,.025);color:#a9b8dc;font-size:13px;white-space:nowrap;transition:.2s}
.quick a:hover,.quick a.active{color:#fff;border-color:rgba(77,232,255,.65);background:linear-gradient(90deg,rgba(77,232,255,.17),rgba(160,107,255,.17));box-shadow:0 0 18px rgba(77,232,255,.16)}

/* 内容 */
.wrap{max-width:1240px;margin:0 auto;padding:26px clamp(16px,4vw,48px) 56px}
.section{margin-bottom:32px;scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 18px)}
.sec-head{position:sticky;top:calc(var(--header-h) + var(--bar-h));z-index:30;display:flex;align-items:center;gap:11px;padding:10px 0 12px;margin-bottom:4px;background:linear-gradient(180deg,var(--bg) 74%,rgba(6,9,22,0))}
.sec-head .bar{width:3px;height:18px;border-radius:3px;background:linear-gradient(180deg,var(--cyan),var(--violet));box-shadow:0 0 12px var(--cyan)}
.sec-head h2{margin:0;font-size:14px;font-weight:800;letter-spacing:.18em;color:#e2ecff}
.sec-head .num{font:600 10px ui-monospace,Consolas,monospace;color:#7080a9;border:1px solid var(--line);border-radius:5px;padding:1px 6px}
.sec-head .line{flex:1;height:1px;background:linear-gradient(90deg,rgba(125,180,255,.24),transparent)}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(232px,1fr));gap:14px}
.card{position:relative;display:flex;align-items:center;gap:12px;padding:14px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(150deg,rgba(255,255,255,.062),rgba(255,255,255,.018));backdrop-filter:blur(10px);overflow:hidden;transition:transform .22s,border-color .22s,box-shadow .22s}
.card::before{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 25%,rgba(77,232,255,.1) 50%,transparent 75%);transform:translateX(-110%);transition:transform .55s}
.card:hover{transform:translateY(-4px);border-color:rgba(77,232,255,.55);box-shadow:0 16px 34px rgba(0,0,0,.35),0 0 22px rgba(77,232,255,.13)}
.card:hover::before{transform:translateX(110%)}
.ico{position:relative;z-index:1;width:44px;height:44px;flex:none;border-radius:12px;display:grid;place-items:center;font-size:14px;font-weight:800;color:#fff;background:linear-gradient(135deg,var(--c1),var(--c2));box-shadow:0 6px 18px -6px var(--c1),0 0 18px -8px var(--c1)}
.card-bd{position:relative;z-index:1;min-width:0;flex:1}
.nm{display:block;font-size:14px;font-weight:700;color:#f0f5ff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ds{display:block;margin-top:3px;font-size:12px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.card .arrow{position:relative;z-index:1;color:#5b6b98;font-size:15px;opacity:0;transform:translateX(-5px);transition:.2s}
.card:hover .arrow{opacity:1;transform:none;color:var(--cyan)}
.pin .card{border-color:rgba(160,107,255,.26);background:linear-gradient(150deg,rgba(160,107,255,.11),rgba(77,232,255,.03))}
.pin .card:hover{border-color:var(--violet);box-shadow:0 16px 34px rgba(0,0,0,.35),0 0 24px rgba(160,107,255,.2)}
.empty{text-align:center;padding:70px 20px;color:var(--muted)}
.empty div{font-size:38px;color:var(--cyan);margin-bottom:10px}
.empty p{font-size:17px;color:var(--text);margin:0 0 4px;font-weight:700}
.foot{text-align:center;padding:0 16px 34px;color:#5f6e96;font-size:12px;letter-spacing:.06em}
.foot a{color:#7f8fba}.foot a:hover{color:var(--cyan)}
.backtop{position:fixed;right:18px;bottom:20px;z-index:70;width:42px;height:42px;border-radius:12px;border:1px solid rgba(77,232,255,.35);background:rgba(8,14,32,.85);backdrop-filter:blur(8px);color:var(--cyan);font-size:18px;cursor:pointer;box-shadow:0 0 20px rgba(77,232,255,.14)}
.scheme-tag{position:fixed;top:14px;right:16px;z-index:90;padding:5px 11px;border-radius:7px;border:1px solid rgba(77,232,255,.35);background:rgba(6,9,22,.8);color:#9fe9ff;font:600 10px ui-monospace,Consolas,monospace;letter-spacing:.12em;pointer-events:none}
@media(max-width:640px){
  :root{--header-h:108px;--bar-h:46px}
  .topbar{height:var(--header-h);flex-direction:column;align-items:stretch;justify-content:center;gap:9px;padding:9px 14px}
  .brand{justify-content:space-between}.brand-txt{font-size:15px}.status{display:none}
  .search{width:100%}
  .quick{top:var(--header-h);padding:0 14px}
  .wrap{padding:16px 12px 40px}
  .section{scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 14px)}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
  .card{padding:10px;gap:9px;min-height:64px;border-radius:12px}
  .ico{width:36px;height:36px;border-radius:10px;font-size:12px}
  .nm{font-size:13px}.ds{font-size:11px}.card .arrow{display:none}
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
<div class="bg-fx"><div class="grid"></div><div class="orb a"></div><div class="orb b"></div><div class="orb c"></div><div class="stars"></div></div>

<header class="topbar">
  <a class="brand" href="#top"><span class="logo">N</span><span class="brand-txt"><?php echo e($siteName); ?><small>PERSONAL NAVIGATION</small></span></a>
  <div class="search">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    <input id="q" type="search" placeholder="搜索名称、描述或网址..." autocomplete="off" aria-label="搜索">
  </div>
  <div class="status"><i></i>SYS.ONLINE</div>
</header>

<nav class="quick" id="quick" aria-label="快捷导航"></nav>
<main class="wrap" id="main"></main>
<footer class="foot"><?php echo e($siteName); ?> · 个人导航站 &nbsp;·&nbsp; <a href="<?php echo url('admin/index.php'); ?>">管理后台</a></footer>
<button class="backtop" id="backtop" aria-label="回到顶部" hidden>↑</button>

<script>
var CATS = <?php echo json_encode($themeCats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
var SITES = <?php echo json_encode($themeSites, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function iconHTML(s){return s.img?'<img src="'+esc(s.img)+'" alt="" loading="lazy" decoding="async" onerror="this.remove()">':esc(s.icon)}
function match(s,q){return !q||(s.name+' '+s.desc+' '+s.url).toLowerCase().indexOf(q)>-1}
function card(s){return '<a class="card" href="'+esc(s.url)+'" target="' + (s.blank ? '_blank' : '_self') + '" rel="noopener" data-search="'+esc((s.name+' '+s.desc+' '+s.url).toLowerCase())+'">'+
 '<span class="ico" style="--c1:'+s.c1+';--c2:'+s.c2+'">'+iconHTML(s)+'</span><span class="card-bd"><span class="nm">'+esc(s.name)+'</span><span class="ds">'+esc(s.desc)+'</span></span><span class="arrow">↗</span></a>'}
function section(id,title,list,cls){return '<section class="section '+(cls||'')+'" id="'+id+'"><div class="sec-head"><span class="bar"></span><h2>'+esc(title)+'</h2><span class="num">'+String(list.length).padStart(2,'0')+'</span><span class="line"></span></div><div class="grid">'+list.map(card).join('')+'</div></section>'}
function render(){
 var q=(document.getElementById('q').value||'').trim().toLowerCase(),html='',quick='',total=0;
 var pins=SITES.filter(function(s){return s.pin&&match(s,q)});
 if(pins.length){html+=section('pin','★ 常用 / PINNED',pins,'pin');quick+='<a href="#pin">★ 常用</a>';total+=pins.length}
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
 var off=document.documentElement.clientWidth<=640?170:150,id='';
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
