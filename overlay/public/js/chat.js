(function () {
  'use strict';

  var root = document.querySelector('.chat');
  if (!root) return;

  var feed = root.querySelector('.chat-feed');
  var form = root.querySelector('.chat-form');
  var input = form.querySelector('textarea');
  var button = form.querySelector('button');
  var sendUrl = root.dataset.send;
  var pollUrl = root.dataset.poll;
  var agentName = root.dataset.agent || 'The agent';

  var cid = null;
  var lastId = 0;
  var busy = false;
  var pollTimer = null;
  var humanNoticeShown = false;

  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;
    return n;
  }

  function scrollDown() {
    feed.scrollTop = feed.scrollHeight;
  }

  // Everything below uses textContent, so customer or agent text can never inject HTML.
  function addMessage(role, body, sources) {
    var wrap = el('div', 'msg msg-' + role);
    if (role === 'human') wrap.appendChild(el('div', 'who', 'Team member'));
    wrap.appendChild(el('div', 'bubble', body));
    if (sources && sources.length) {
      wrap.appendChild(el('div', 'from', 'Based on: ' + sources.join(', ')));
    }
    feed.appendChild(wrap);
    scrollDown();
  }

  function notice(text) {
    feed.appendChild(el('div', 'notice', text));
    scrollDown();
  }

  function setTyping(on) {
    var t = feed.querySelector('.typing');
    if (on && !t) {
      t = el('div', 'typing');
      t.setAttribute('role', 'status');
      t.setAttribute('aria-label', agentName + ' is typing');
      t.appendChild(document.createElement('i'));
      t.appendChild(document.createElement('i'));
      t.appendChild(document.createElement('i'));
      feed.appendChild(t);
      scrollDown();
    } else if (!on && t) {
      t.remove();
    }
  }

  function startPolling() {
    if (pollTimer || !cid) return;
    pollTimer = setInterval(poll, 4000);
  }

  async function poll() {
    if (!cid || document.hidden || busy) return;
    try {
      var res = await fetch(pollUrl + '?cid=' + encodeURIComponent(cid) + '&after=' + lastId, {
        headers: { Accept: 'application/json' }
      });
      if (!res.ok) return;
      var data = await res.json();
      data.messages.forEach(function (m) {
        addMessage(m.role, m.body, m.sources);
        lastId = Math.max(lastId, m.id);
      });
    } catch (e) { /* try again on the next tick */ }
  }

  async function send(text) {
    text = (text || '').trim();
    if (busy || !text) return;
    busy = true;
    button.disabled = true;

    var chips = feed.querySelector('.chips');
    if (chips) chips.remove();

    addMessage('visitor', text);
    input.value = '';
    resize();
    setTyping(true);

    try {
      var res = await fetch(sendUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ message: text, cid: cid })
      });
      setTyping(false);

      if (res.status === 429) {
        notice('You are sending messages quickly. Please wait a minute and try again.');
        return;
      }
      if (!res.ok) {
        notice('That did not go through. Please try again.');
        return;
      }

      var data = await res.json();
      cid = data.cid;
      lastId = Math.max(lastId, data.visitor_id || 0);

      if (data.reply) {
        addMessage('agent', data.reply.body, data.reply.sources);
        lastId = Math.max(lastId, data.reply.id);
      } else if (data.status === 'human' && !humanNoticeShown) {
        humanNoticeShown = true;
        notice('A team member is in this chat and will reply here.');
      }
      startPolling();
    } catch (e) {
      setTyping(false);
      notice('Connection problem. Check your internet and try again.');
    } finally {
      busy = false;
      button.disabled = false;
      input.focus();
    }
  }

  function resize() {
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 112) + 'px';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    send(input.value);
  });

  input.addEventListener('input', resize);
  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      send(input.value);
    }
  });

  feed.addEventListener('click', function (e) {
    var chip = e.target.closest('.chip');
    if (chip) send(chip.dataset.q);
  });
})();
