/**
 * Developer Brijesh — Zero-Dependency Vanilla JS AI Portfolio Assistant
 * Automatically syncs with live portfolio DOM content on every query.
 */
(function () {
  'use strict';

  var MAX_CONTEXT_CHARS = 24000;
  var MAX_HISTORY_TURNS = 12;

  var root = document.getElementById('db-ai-root');
  if (!root) {
    return;
  }

  var endpoint = root.getAttribute('data-endpoint') || '/api/portfolio-chat';
  var fab = document.getElementById('db-ai-fab');
  var panel = document.getElementById('db-ai-panel');
  var closeBtn = document.getElementById('db-ai-close');
  var clearBtn = document.getElementById('db-ai-clear');
  var messagesEl = document.getElementById('db-ai-messages');
  var chipsEl = document.getElementById('db-ai-chips');
  var form = document.getElementById('db-ai-form');
  var input = document.getElementById('db-ai-input');
  var sendBtn = document.getElementById('db-ai-send');

  if (!fab || !panel || !messagesEl || !form || !input || !sendBtn) {
    return;
  }

  var isOpen = false;
  var isLoading = false;
  var history = [];

  /**
   * Extract live portfolio text from the current DOM, excluding chatbot UI,
   * scripts, styles, noscript, and decorative SVG elements.
   */
  function extractPortfolioContext() {
    if (!document.body) {
      return '';
    }

    // Capture structured JSON data if embedded on the page (e.g., exact project URLs)
    var structuredExtras = '';
    var terminalDataEl = document.getElementById('portfolio-terminal-data');
    if (terminalDataEl && terminalDataEl.textContent) {
      structuredExtras = terminalDataEl.textContent.trim();
    }

    var clone = document.body.cloneNode(true);

    // Exclude chatbot UI, scripts, styles, noscript, decorative SVGs, and offscreen/bg wrappers
    var excludeSelectors = [
      '#db-ai-root',
      '#db-ai-fab',
      '#db-ai-panel',
      'script',
      'style',
      'noscript',
      'svg',
      '.cinematic-bg-container',
      '.mobile-drawer',
      '.mobile-drawer-backdrop'
    ];

    var toRemove = clone.querySelectorAll(excludeSelectors.join(','));
    for (var i = 0; i < toRemove.length; i++) {
      if (toRemove[i].parentNode) {
        toRemove[i].parentNode.removeChild(toRemove[i]);
      }
    }

    var rawText = (clone.textContent || '').replace(/\s+/g, ' ').trim();

    if (structuredExtras && rawText.length < MAX_CONTEXT_CHARS - 500) {
      var remaining = MAX_CONTEXT_CHARS - rawText.length - 30;
      if (remaining > 200) {
        rawText += ' | Structured Data: ' + structuredExtras.slice(0, remaining);
      }
    }

    if (rawText.length > MAX_CONTEXT_CHARS) {
      rawText = rawText.slice(0, MAX_CONTEXT_CHARS);
    }

    return rawText;
  }

  function setOpen(nextState) {
    isOpen = Boolean(nextState);
    panel.classList.toggle('is-open', isOpen);
    panel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    fab.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

    if (isOpen) {
      setTimeout(function () {
        input.focus();
      }, 60);
    }
  }

  function scrollToBottom() {
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  function appendMessage(role, text, isError) {
    var wrapper = document.createElement('div');
    wrapper.className = 'db-ai-msg ' + (role === 'user' ? 'db-ai-msg-user' : 'db-ai-msg-assistant');
    if (isError) {
      wrapper.className += ' db-ai-msg-error';
    }

    var bubble = document.createElement('div');
    bubble.className = 'db-ai-msg-bubble';

    var lines = String(text || '').split(/\r?\n/);
    for (var i = 0; i < lines.length; i++) {
      if (i > 0) {
        bubble.appendChild(document.createElement('br'));
      }
      bubble.appendChild(document.createTextNode(lines[i]));
    }

    wrapper.appendChild(bubble);
    messagesEl.appendChild(wrapper);
    scrollToBottom();
    return wrapper;
  }

  function showTypingIndicator() {
    var wrapper = document.createElement('div');
    wrapper.className = 'db-ai-msg db-ai-msg-assistant';
    wrapper.id = 'db-ai-typing-row';

    var bubble = document.createElement('div');
    bubble.className = 'db-ai-msg-bubble';

    var dots = document.createElement('div');
    dots.className = 'db-ai-typing';
    dots.setAttribute('aria-label', 'Assistant is typing');
    dots.appendChild(document.createElement('span'));
    dots.appendChild(document.createElement('span'));
    dots.appendChild(document.createElement('span'));

    bubble.appendChild(dots);
    wrapper.appendChild(bubble);
    messagesEl.appendChild(wrapper);
    scrollToBottom();
    return wrapper;
  }

  function removeTypingIndicator() {
    var existing = document.getElementById('db-ai-typing-row');
    if (existing && existing.parentNode) {
      existing.parentNode.removeChild(existing);
    }
  }

  function autoResizeInput() {
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 110) + 'px';
  }

  function setBusy(busy) {
    isLoading = busy;
    sendBtn.disabled = busy;
    input.disabled = busy;
  }

  function sendQuery(messageText) {
    var trimmed = String(messageText || '').trim();
    if (!trimmed || isLoading) {
      return;
    }

    if (chipsEl) {
      chipsEl.style.display = 'none';
    }

    appendMessage('user', trimmed, false);
    input.value = '';
    autoResizeInput();
    setBusy(true);
    showTypingIndicator();

    var payload = {
      message: trimmed,
      portfolioContext: extractPortfolioContext(),
      history: history.slice(-MAX_HISTORY_TURNS)
    };

    fetch(endpoint, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    })
      .then(function (response) {
        return response.json().catch(function () {
          return {};
        }).then(function (data) {
          return { ok: response.ok, status: response.status, data: data };
        });
      })
      .then(function (res) {
        removeTypingIndicator();

        if (!res.ok || !res.data || typeof res.data.reply !== 'string') {
          var errMsg = (res.data && res.data.error) ||
            (res.data && res.data.message) ||
            'Unable to reach the AI assistant right now. Please try again.';
          appendMessage('assistant', errMsg, true);
          return;
        }

        var replyText = res.data.reply.trim();
        appendMessage('assistant', replyText, false);

        history.push({ role: 'user', content: trimmed });
        history.push({ role: 'assistant', content: replyText });
        if (history.length > MAX_HISTORY_TURNS) {
          history = history.slice(-MAX_HISTORY_TURNS);
        }
      })
      .catch(function () {
        removeTypingIndicator();
        appendMessage('assistant', 'Network error occurred. Please check your connection and try again.', true);
      })
      .finally(function () {
        setBusy(false);
        if (isOpen) {
          input.focus();
        }
      });
  }

  fab.addEventListener('click', function () {
    setOpen(!isOpen);
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', function () {
      setOpen(false);
      fab.focus();
    });
  }

  if (clearBtn) {
    clearBtn.addEventListener('click', function () {
      if (isLoading) {
        return;
      }
      history = [];
      var msgs = messagesEl.querySelectorAll('.db-ai-msg');
      for (var i = 1; i < msgs.length; i++) {
        if (msgs[i].parentNode) {
          msgs[i].parentNode.removeChild(msgs[i]);
        }
      }
      if (chipsEl) {
        chipsEl.style.display = 'flex';
      }
      input.focus();
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && isOpen) {
      setOpen(false);
      fab.focus();
    }
  });

  if (chipsEl) {
    chipsEl.addEventListener('click', function (e) {
      var target = e.target;
      while (target && target !== chipsEl && !target.classList.contains('db-ai-chip')) {
        target = target.parentNode;
      }
      if (target && target.classList && target.classList.contains('db-ai-chip')) {
        var prompt = target.getAttribute('data-prompt');
        if (prompt) {
          sendQuery(prompt);
        }
      }
    });
  }

  input.addEventListener('input', autoResizeInput);

  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendQuery(input.value);
    }
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    sendQuery(input.value);
  });
})();
