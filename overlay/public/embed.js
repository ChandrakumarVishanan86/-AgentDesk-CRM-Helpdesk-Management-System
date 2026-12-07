/* AgentDesk chat bubble. Add to any website:
   <script src="https://YOUR-SITE/embed.js" data-agent="your-slug" data-color="#2446F5" async></script> */
(function () {
  'use strict';

  var s = document.currentScript;
  if (!s) return;
  var slug = s.getAttribute('data-agent');
  if (!slug) return;

  var origin = new URL(s.src, window.location.href).origin;
  var color = /^#[0-9a-fA-F]{6}$/.test(s.getAttribute('data-color') || '') ? s.getAttribute('data-color') : '#2446F5';

  var btn = document.createElement('button');
  btn.type = 'button';
  btn.setAttribute('aria-label', 'Open chat');
  btn.setAttribute('aria-expanded', 'false');
  btn.style.cssText = 'position:fixed;right:20px;bottom:20px;z-index:2147483000;width:58px;height:58px;border-radius:50%;border:0;cursor:pointer;color:#fff;background:' + color + ';box-shadow:0 6px 20px rgba(14,42,38,.35);display:grid;place-items:center;padding:0';
  btn.innerHTML = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>';

  var frame = document.createElement('iframe');
  frame.title = 'Chat';
  frame.setAttribute('loading', 'lazy');
  frame.style.cssText = 'position:fixed;right:20px;bottom:90px;z-index:2147483000;width:380px;max-width:calc(100vw - 24px);height:600px;max-height:calc(100vh - 110px);border:1.5px solid #0e2a26;border-radius:18px;background:#fff;box-shadow:0 12px 40px rgba(14,42,38,.35);display:none';

  var loaded = false;
  btn.addEventListener('click', function () {
    var open = frame.style.display === 'none';
    if (open && !loaded) {
      frame.src = origin + '/a/' + encodeURIComponent(slug) + '?embed=1';
      loaded = true;
    }
    frame.style.display = open ? 'block' : 'none';
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.setAttribute('aria-label', open ? 'Close chat' : 'Open chat');
  });

  document.body.appendChild(frame);
  document.body.appendChild(btn);
})();
