<?php
/** 前台主题：赛博终端 —— 数据由 index.php 注入，请勿直接访问本文件。 */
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
  --bg:#040b09; --panel:#0a1b17; --line:rgba(45,212,168,.22); --neon:#2dd4a8;
  --neon2:#5eead4; --text:#d5f5e8; --sub:#6f9d8c; --header-h:72px; --bar-h:50px;
  --mono:ui-monospace,SFMono-Regular,Consolas,"Liberation Mono","Courier New",monospace;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;min-height:100vh;background:var(--bg);color:var(--text);font-family:var(--mono),"Microsoft YaHei",sans-serif;font-size:14px;-webkit-font-smoothing:antialiased;overflow-x:auto}
a{color:inherit;text-decoration:none}

/* CRT 背景层 */
.crt{position:fixed;inset:0;z-index:-1;pointer-events:none}
.crt .lines{position:absolute;inset:0;background:repeating-linear-gradient(0deg,rgba(45,212,168,.035) 0 1px,transparent 1px 4px)}
.crt .mesh{position:absolute;inset:0;background-image:linear-gradient(rgba(45,212,168,.055) 1px,transparent 1px),linear-gradient(90deg,rgba(45,212,168,.055) 1px,transparent 1px);background-size:40px 40px;-webkit-mask-image:radial-gradient(ellipse at 50% 30%,#000,transparent 75%);mask-image:radial-gradient(ellipse at 50% 30%,#000,transparent 75%)}
.crt .sweep{position:absolute;left:0;right:0;height:140px;background:linear-gradient(180deg,transparent,rgba(45,212,168,.05),transparent);animation:sweep 9s linear infinite}
.crt .vig{position:absolute;inset:0;background:radial-gradient(ellipse at center,transparent 45%,rgba(0,0,0,.55))}
@keyframes sweep{from{top:-140px}to{top:100%}}

/* 顶栏 */
.topbar{position:sticky;top:0;z-index:60;height:var(--header-h);display:flex;align-items:center;justify-content:space-between;gap:18px;padding:0 clamp(16px,4vw,48px);background:rgba(4,11,9,.88);backdrop-filter:blur(12px);border-bottom:1px solid var(--line)}
.topbar::after{content:"";position:absolute;left:-30%;bottom:-2px;width:30%;height:2px;background:var(--neon);box-shadow:0 0 14px var(--neon);animation:scanx 7s linear infinite}
@keyframes scanx{to{left:100%}}
.brand{display:flex;align-items:center;gap:10px;flex:none}
.logo{width:36px;height:36px;display:grid;place-items:center;border:1px solid var(--neon);color:var(--neon);font-weight:800;font-size:17px;position:relative;box-shadow:0 0 16px rgba(45,212,168,.18),inset 0 0 12px rgba(45,212,168,.08)}
.logo::before,.logo::after{content:"";position:absolute;width:6px;height:6px;border:1px solid var(--neon)}
.logo::before{top:-3px;left:-3px;border-right:0;border-bottom:0}
.logo::after{bottom:-3px;right:-3px;border-left:0;border-top:0}
.brand-txt b{font-size:14px;letter-spacing:.1em;color:#e4fff3}
.brand-txt small{display:block;font-size:9px;letter-spacing:.18em;color:var(--sub)}
.clock{flex:none;text-align:right;font-size:10px;letter-spacing:.08em;color:var(--sub);line-height:1.5}
.clock b{display:block;color:var(--neon2);font-size:12px;font-weight:600}
.search{position:relative;width:min(390px,42vw);flex:none}
.search .caret{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--neon);font-weight:700}
.search input{width:100%;height:40px;padding:0 12px 0 30px;border:1px solid var(--line);border-radius:0;background:rgba(10,28,23,.7);color:var(--neon2);font:inherit;font-size:13px;outline:none;transition:.2s;caret-color:var(--neon)}
.search input::placeholder{color:#5b8a79}
.search input:focus{border-color:var(--neon);box-shadow:0 0 0 1px rgba(45,212,168,.25),0 0 20px rgba(45,212,168,.12);background:rgba(10,34,28,.85)}

/* 快捷条 */
.quick{position:sticky;top:var(--header-h);z-index:50;height:var(--bar-h);display:flex;align-items:center;gap:7px;padding:0 clamp(16px,4vw,48px);overflow-x:auto;scrollbar-width:none;background:rgba(4,11,9,.8);backdrop-filter:blur(10px);border-bottom:1px solid rgba(45,212,168,.12)}
.quick::-webkit-scrollbar{display:none}
.quick a{flex:none;padding:6px 13px;border:1px solid var(--line);color:var(--sub);font-size:12px;white-space:nowrap;transition:.18s;position:relative}
.quick a:hover,.quick a.active{color:#04120d;background:var(--neon);border-color:var(--neon);box-shadow:0 0 16px rgba(45,212,168,.35);font-weight:700}

/* 内容 */
.wrap{max-width:1240px;margin:0 auto;padding:26px clamp(16px,4vw,48px) 56px}
.section{margin-bottom:32px;scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 16px)}
.sec-head{position:sticky;top:calc(var(--header-h) + var(--bar-h));z-index:30;display:flex;align-items:center;gap:9px;padding:9px 0 11px;margin-bottom:4px;background:linear-gradient(180deg,var(--bg) 78%,rgba(4,11,9,0))}
.sec-head .prompt{color:var(--neon);font-weight:700}
.sec-head h2{margin:0;font-size:13px;font-weight:700;letter-spacing:.08em;color:#d8f7ea}
.sec-head .meta{font-size:10px;color:var(--sub);letter-spacing:.06em}
.sec-head .line{flex:1;height:1px;background:repeating-linear-gradient(90deg,rgba(45,212,168,.28) 0 5px,transparent 5px 9px)}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(228px,1fr));gap:12px}
.card{position:relative;display:flex;align-items:center;gap:11px;padding:14px;border:1px solid var(--line);background:linear-gradient(135deg,rgba(12,34,28,.78),rgba(6,18,15,.82));transition:border-color .2s,background .2s,transform .2s,box-shadow .2s}
.card::before{content:"";position:absolute;top:-1px;left:-1px;width:11px;height:11px;border-top:2px solid var(--neon);border-left:2px solid var(--neon);opacity:.65}
.card::after{content:"";position:absolute;bottom:-1px;right:-1px;width:11px;height:11px;border-bottom:2px solid var(--neon);border-right:2px solid var(--neon);opacity:.65}
.card .scan{position:absolute;left:0;right:0;top:-70%;height:55%;background:linear-gradient(180deg,transparent,rgba(94,234,212,.09),transparent);transition:top .55s;pointer-events:none}
.card:hover{border-color:rgba(45,212,168,.75);background:rgba(12,42,34,.85);transform:translateY(-3px);box-shadow:0 10px 28px rgba(0,0,0,.35),0 0 22px rgba(45,212,168,.1)}
.card:hover .scan{top:120%}
.ico{position:relative;width:42px;height:42px;flex:none;display:grid;place-items:center;border:1px solid rgba(45,212,168,.35);background:linear-gradient(135deg,var(--c1),var(--c2));color:#fff;font-size:13px;font-weight:800;box-shadow:inset 0 0 14px rgba(0,0,0,.25)}
.card-bd{position:relative;min-width:0;flex:1}
.nm{display:block;font-size:13px;font-weight:700;color:#e5fff4;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ds{display:block;margin-top:3px;font-size:11px;color:var(--sub);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.idx{position:absolute;top:5px;right:7px;font-size:9px;color:rgba(94,234,212,.38)}
.pin .card{border-color:rgba(94,234,212,.4);background:linear-gradient(135deg,rgba(16,52,42,.8),rgba(6,22,18,.85))}
.empty{text-align:center;padding:70px 20px;color:var(--sub)}
.empty div{font-size:36px;color:var(--neon);margin-bottom:10px}
.empty p{font-size:16px;color:#d8f7ea;margin:0 0 4px;font-weight:700}
.foot{text-align:center;padding:0 16px 34px;color:#527d6e;font-size:11px;letter-spacing:.06em}
.foot a{color:#6f9d8c}.foot a:hover{color:var(--neon)}
.backtop{position:fixed;right:18px;bottom:20px;z-index:70;width:40px;height:40px;border:1px solid var(--neon);background:rgba(6,22,18,.9);color:var(--neon);font:inherit;font-size:17px;cursor:pointer;box-shadow:0 0 18px rgba(45,212,168,.18)}
.scheme-tag{position:fixed;top:14px;right:16px;z-index:90;padding:5px 10px;border:1px solid var(--line);background:rgba(4,11,9,.86);color:var(--neon);font:700 10px var(--mono);letter-spacing:.1em;pointer-events:none}
@media(max-width:640px){
  :root{--header-h:106px;--bar-h:46px}
  .topbar{height:var(--header-h);flex-direction:column;align-items:stretch;justify-content:center;gap:8px;padding:9px 14px}
  .brand{justify-content:space-between}.clock{display:none}.search{width:100%}
  .quick{top:var(--header-h);padding:0 14px}
  .wrap{padding:16px 12px 40px}
  .section{scroll-margin-top:calc(var(--header-h) + var(--bar-h) + 14px)}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
  .card{padding:11px;gap:9px;min-height:64px}
  .ico{width:36px;height:36px;font-size:12px}
  .nm{font-size:12px}.ds{font-size:10px}.idx{display:none}
  .sec-head h2{font-size:12px}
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
<div class="crt"><div class="mesh"></div><div class="lines"></div><div class="sweep"></div><div class="vig"></div></div>

<header class="topbar">
  <a class="brand" href="#top"><span class="logo">N</span><span class="brand-txt"><b><?php echo e($siteName); ?></b><small>SECURE TERMINAL // V1.0</small></span></a>
  <div class="search"><span class="caret">&gt;</span><input id="q" type="search" placeholder="输入检索指令..." autocomplete="off" aria-label="搜索"></div>
  <div class="clock"><b id="clock">--:--:--</b>CONNECTION: SECURE</div>
</header>

<nav class="quick" id="quick" aria-label="快捷导航"></nav>
<main class="wrap" id="main"></main>
<footer class="foot">// END OF TRANSMISSION &nbsp;·&nbsp; <a href="<?php echo url('admin/index.php'); ?>">ADMIN_CONSOLE</a></footer>
<button class="backtop" id="backtop" aria-label="回到顶部" hidden>↑</button>

<script>
var CATS = <?php echo json_encode($themeCats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
var SITES = <?php echo json_encode($themeSites, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function iconHTML(s){return s.img?'<img src="'+esc(s.img)+'" alt="" loading="lazy" decoding="async" onerror="this.remove()">':esc(s.icon)}
function match(s,q){return !q||(s.name+' '+s.desc+' '+s.url).toLowerCase().indexOf(q)>-1}
function card(s,i){return '<a class="card" href="'+esc(s.url)+'" target="' + (s.blank ? '_blank' : '_self') + '" rel="noopener" data-search="'+esc((s.name+' '+s.desc+' '+s.url).toLowerCase())+'">'+
 '<span class="scan"></span><span class="idx">'+String(i+1).padStart(2,'0')+'</span>'+
 '<span class="ico" style="--c1:'+s.c1+';--c2:'+s.c2+'">'+iconHTML(s)+'</span><span class="card-bd"><span class="nm">'+esc(s.name)+'</span><span class="ds">'+esc(s.desc)+'</span></span></a>'}
function section(id,title,list,cls){return '<section class="section '+(cls||'')+'" id="'+id+'"><div class="sec-head"><span class="prompt">&gt;</span><h2>'+esc(title)+'</h2><span class="meta">['+String(list.length).padStart(2,'0')+' ITEMS]</span><span class="line"></span></div><div class="grid">'+list.map(card).join('')+'</div></section>'}
function render(){
 var q=(document.getElementById('q').value||'').trim().toLowerCase(),html='',quick='',total=0;
 var pins=SITES.filter(function(s){return s.pin&&match(s,q)});
 if(pins.length){html+=section('pin','PINNED / 常用',pins,'pin');quick+='<a href="#pin">&gt; 常用</a>';total+=pins.length}
 CATS.forEach(function(c){
   var list=SITES.filter(function(s){return !s.pin&&s.cat===c.id&&match(s,q)});
   if(!list.length)return;
   html+=section('cat-'+c.id,c.name,list);quick+='<a href="#cat-'+c.id+'">'+esc(c.name)+'</a>';total+=list.length
 });
 if(!total)html='<div class="empty"><div>⌕</div><p>NO MATCH FOUND</p><span>未找到相关站点</span></div>';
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
function tick(){document.getElementById('clock').textContent=new Date().toLocaleTimeString('zh-CN',{hour12:false})}
setInterval(tick,1000);tick();
document.getElementById('q').addEventListener('input',render);
document.getElementById('backtop').addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'})});
window.addEventListener('scroll',highlight,{passive:true});
render();
</script>
</body>
</html>
