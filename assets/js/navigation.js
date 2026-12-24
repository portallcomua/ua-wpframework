(function(){'use strict';
var btn=document.querySelector('.menu-toggle'),nav=document.querySelector('.main-navigation');
function closeMenu(){if(!btn||!nav)return;btn.setAttribute('aria-expanded','false');nav.classList.remove('is-open');document.body.classList.remove('uawpf-menu-open');}
if(btn&&nav){btn.addEventListener('click',function(){var open=btn.getAttribute('aria-expanded')==='true';btn.setAttribute('aria-expanded',String(!open));nav.classList.toggle('is-open',!open);document.body.classList.toggle('uawpf-menu-open',!open);});var overlay=document.querySelector('.uawpf-menu-overlay');if(overlay)overlay.addEventListener('click',closeMenu);document.addEventListener('keydown',function(e){if(e.key==='Escape')closeMenu();});}
var top=document.querySelector('.uawpf-back-top');if(top){top.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'});});window.addEventListener('scroll',function(){top.classList.toggle('is-visible',window.scrollY>400);},{passive:true});}
document.querySelectorAll('[data-uaf-slider]').forEach(function(slider){var slides=Array.prototype.slice.call(slider.querySelectorAll('.uaf-hero-slide'));var dots=Array.prototype.slice.call(slider.querySelectorAll('.uaf-hero-dot'));var prev=slider.querySelector('.uaf-hero-prev');var next=slider.querySelector('.uaf-hero-next');if(slides.length<2)return;var current=0,timer=null,reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
function show(index){current=(index+slides.length)%slides.length;slides.forEach(function(slide,i){var active=i===current;slide.classList.toggle('is-active',active);slide.setAttribute('aria-hidden',active?'false':'true');});dots.forEach(function(dot,i){var active=i===current;dot.classList.toggle('is-active',active);dot.setAttribute('aria-current',active?'true':'false');});}
function stop(){if(timer){window.clearInterval(timer);timer=null;}}
function start(){stop();if(!reduce&&!document.hidden)timer=window.setInterval(function(){show(current+1);},6500);}
if(prev)prev.addEventListener('click',function(){show(current-1);start();});
if(next)next.addEventListener('click',function(){show(current+1);start();});
dots.forEach(function(dot){dot.addEventListener('click',function(){show(parseInt(dot.getAttribute('data-slide-to'),10)||0);start();});});
slider.addEventListener('mouseenter',stop);slider.addEventListener('mouseleave',start);slider.addEventListener('focusin',stop);slider.addEventListener('focusout',function(e){if(!slider.contains(e.relatedTarget))start();});document.addEventListener('visibilitychange',function(){if(document.hidden)stop();else start();});show(0);start();
});
})();