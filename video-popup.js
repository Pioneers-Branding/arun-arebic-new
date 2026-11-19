/*
 * Welcome-video popup — shown on every page 15 seconds after load.
 * Included from each page's <head> with: <script src="video-popup.js" defer></script>
 */
(function () {
  'use strict';
  if (window.__drVideoPopup) return; // guard against double inclusion
  window.__drVideoPopup = true;

  var CONFIG = {
    delayMs: 15000,
    videoSrc: 'uploads/videos/arabic-intro.mp4',
    posterSrc: 'uploads/videos/arabic-intro-poster.jpg',
    title: 'مرحباً بكم في الهند',
    subtitle: 'رسالة ترحيب خاصة للمرضى القادمين من الدول العربية',
    ctaText: 'احجز استشارتك',
    ctaHref: 'index.php#appointment',
    // Set to true to show the popup only once per browser session
    // instead of on every page.
    oncePerSession: false
  };

  var STORAGE_KEY = 'drVideoPopupSeen';

  function alreadySeen() {
    if (!CONFIG.oncePerSession) return false;
    try { return sessionStorage.getItem(STORAGE_KEY) === '1'; } catch (e) { return false; }
  }
  function markSeen() {
    try { sessionStorage.setItem(STORAGE_KEY, '1'); } catch (e) { /* storage blocked */ }
  }

  var CSS = '' +
    '.drvp-overlay{position:fixed;inset:0;z-index:2147483000;display:flex;align-items:center;justify-content:center;padding:20px;background:rgba(5,15,28,.78);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);opacity:0;transition:opacity .3s ease;}' +
    '.drvp-overlay.drvp-open{opacity:1;}' +
    '.drvp-card{position:relative;width:100%;max-width:860px;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 30px 80px -20px rgba(0,0,0,.6);transform:translateY(16px) scale(.97);transition:transform .35s cubic-bezier(.2,.8,.2,1);direction:rtl;}' +
    '.drvp-open .drvp-card{transform:none;}' +
    '.drvp-media{position:relative;background:#000;aspect-ratio:16/9;}' +
    '.drvp-media video{display:block;width:100%;height:100%;object-fit:contain;background:#000;outline:none;}' +
    '.drvp-close{position:absolute;top:12px;left:12px;z-index:3;width:40px;height:40px;border-radius:50%;border:1px solid rgba(255,255,255,.3);background:rgba(12,35,64,.7);color:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;padding:0;transition:background .2s;}' +
    '.drvp-close:hover,.drvp-close:focus-visible{background:rgba(12,35,64,.95);}' +
    '.drvp-close:focus-visible,.drvp-unmute:focus-visible,.drvp-cta:focus-visible{outline:3px solid #9fd2ff;outline-offset:2px;}' +
    '.drvp-unmute{position:absolute;top:12px;right:12px;z-index:3;display:none;align-items:center;gap:8px;padding:9px 18px;border-radius:999px;border:1px solid rgba(255,255,255,.3);background:rgba(12,35,64,.85);color:#fff;font-family:Cairo,Tajawal,system-ui,sans-serif;font-weight:700;font-size:14px;cursor:pointer;white-space:nowrap;}' +
    '.drvp-unmute.drvp-show{display:inline-flex;}' +
    '.drvp-bar{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:16px 20px;}' +
    '.drvp-text{min-width:0;}' +
    '.drvp-title{margin:0;font-family:Cairo,Tajawal,system-ui,sans-serif;font-weight:900;font-size:19px;line-height:1.4;color:#0c2340;}' +
    '.drvp-sub{margin:2px 0 0;font-family:Tajawal,system-ui,sans-serif;font-size:14px;line-height:1.5;color:#5a6b80;}' +
    '.drvp-cta{flex-shrink:0;display:inline-block;padding:11px 22px;border-radius:10px;background:linear-gradient(180deg,#1466b8,#0e4d8c);color:#fff;font-family:Cairo,Tajawal,system-ui,sans-serif;font-weight:800;font-size:14.5px;text-decoration:none;white-space:nowrap;box-shadow:0 10px 22px -10px rgba(20,102,184,.65);}' +
    '.drvp-cta:hover{filter:brightness(1.08);}' +
    '@media (max-width:600px){' +
      '.drvp-overlay{padding:16px;}' +
      '.drvp-card{border-radius:14px;}' +
      '.drvp-bar{flex-direction:column;align-items:stretch;text-align:center;gap:12px;padding:14px 16px;}' +
      '.drvp-title{font-size:17px;}' +
      '.drvp-sub{font-size:13px;}' +
      '.drvp-cta{text-align:center;}' +
      '.drvp-close{top:8px;left:8px;width:36px;height:36px;}' +
      '.drvp-unmute{top:8px;right:8px;font-size:13px;padding:7px 12px;}' +
    '}' +
    '@media (prefers-reduced-motion:reduce){.drvp-overlay,.drvp-card{transition:none;}}';

  var ICON_CLOSE = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';
  var ICON_SOUND = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4V5z"/><path d="M15.5 8.5a5 5 0 0 1 0 7M19 5a10 10 0 0 1 0 14"/></svg>';

  var overlay, video, unmuteBtn, closeBtn, lastFocus, prevOverflow;

  function build() {
    if (!document.getElementById('drvp-style')) {
      var style = document.createElement('style');
      style.id = 'drvp-style';
      style.textContent = CSS;
      document.head.appendChild(style);
    }

    overlay = document.createElement('div');
    overlay.className = 'drvp-overlay';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', 'drvp-title');
    overlay.innerHTML =
      '<div class="drvp-card">' +
        '<div class="drvp-media">' +
          '<button type="button" class="drvp-close" aria-label="إغلاق" title="إغلاق">' + ICON_CLOSE + '</button>' +
          '<video playsinline controls preload="none" poster="' + CONFIG.posterSrc + '"></video>' +
          '<button type="button" class="drvp-unmute">' + ICON_SOUND + '<span>تشغيل الصوت</span></button>' +
        '</div>' +
        '<div class="drvp-bar">' +
          '<div class="drvp-text">' +
            '<h2 class="drvp-title" id="drvp-title">' + CONFIG.title + '</h2>' +
            '<p class="drvp-sub">' + CONFIG.subtitle + '</p>' +
          '</div>' +
          '<a class="drvp-cta" href="' + CONFIG.ctaHref + '">' + CONFIG.ctaText + '</a>' +
        '</div>' +
      '</div>';

    video = overlay.querySelector('video');
    closeBtn = overlay.querySelector('.drvp-close');
    unmuteBtn = overlay.querySelector('.drvp-unmute');

    closeBtn.addEventListener('click', close);
    overlay.querySelector('.drvp-cta').addEventListener('click', close);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
    unmuteBtn.addEventListener('click', function () {
      video.muted = false;
      unmuteBtn.classList.remove('drvp-show');
      video.play().catch(function () {});
    });
    video.addEventListener('volumechange', function () {
      if (!video.muted) unmuteBtn.classList.remove('drvp-show');
    });
    document.addEventListener('keydown', onKeydown);

    document.body.appendChild(overlay);
  }

  function onKeydown(e) {
    if (!overlay || !overlay.classList.contains('drvp-open')) return;
    if (e.key === 'Escape') { close(); return; }
    if (e.key === 'Tab') {
      // keep focus inside the dialog
      var items = overlay.querySelectorAll('button:not([style*="display: none"]), video, a[href]');
      var focusable = Array.prototype.filter.call(items, function (el) { return el.offsetParent !== null; });
      if (!focusable.length) return;
      var first = focusable[0], last = focusable[focusable.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  }

  function startPlayback() {
    video.muted = false;
    var p = video.play();
    if (!p || !p.catch) return;
    p.catch(function () {
      // Browser blocked autoplay with sound — play muted and offer an unmute button.
      video.muted = true;
      unmuteBtn.classList.add('drvp-show');
      video.play().catch(function () { unmuteBtn.classList.remove('drvp-show'); });
    });
  }

  function open() {
    if (!overlay) build();
    if (!video.getAttribute('src')) video.src = CONFIG.videoSrc; // load only when shown
    lastFocus = document.activeElement;
    prevOverflow = document.documentElement.style.overflow;
    document.documentElement.style.overflow = 'hidden';
    overlay.style.display = 'flex';
    // next frame so the fade-in transition runs
    requestAnimationFrame(function () {
      overlay.classList.add('drvp-open');
      closeBtn.focus({ preventScroll: true });
    });
    startPlayback();
    markSeen();
  }

  function close() {
    if (!overlay) return;
    video.pause();
    overlay.classList.remove('drvp-open');
    document.documentElement.style.overflow = prevOverflow || '';
    setTimeout(function () { overlay.style.display = 'none'; }, 300);
    if (lastFocus && lastFocus.focus) { try { lastFocus.focus({ preventScroll: true }); } catch (e) {} }
  }

  // Don't interrupt the visitor if the tab is hidden, another lightbox is open,
  // or they are already watching a video on the page — try again shortly.
  function isBusy() {
    if (document.hidden) return true;
    if (document.querySelector('.lightbox.active')) return true;
    var vids = document.querySelectorAll('video');
    for (var i = 0; i < vids.length; i++) {
      if (vids[i] !== video && !vids[i].paused && !vids[i].ended) return true;
    }
    return false;
  }

  function tryOpen() {
    if (isBusy()) { setTimeout(tryOpen, 3000); return; }
    open();
  }

  function schedule() {
    if (alreadySeen()) return;
    setTimeout(tryOpen, CONFIG.delayMs);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', schedule);
  } else {
    schedule();
  }
})();
