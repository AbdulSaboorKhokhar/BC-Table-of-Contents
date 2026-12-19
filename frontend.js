/* Brooklyn Click Table of Contents v1.0.3 - frontend. No jQuery. */
(function () {
  'use strict';

  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var progressTemplate = (window.bctocI18n && window.bctocI18n.progress) ||
    'You are %1$s%% through — %2$s of %3$s sections done';

  function formatProgress(pct, done, total) {
    return progressTemplate
      .replace('%1$s', String(pct))
      .replace('%2$s', String(done))
      .replace('%3$s', String(total));
  }

  function initContainer(container) {
    var items = Array.prototype.slice.call(container.querySelectorAll('.bctoc-item'));
    if (!items.length) {
      return;
    }
    var offset = parseInt(container.getAttribute('data-bctoc-offset'), 10);
    if (isNaN(offset)) {
      offset = 80;
    }
    var remember = container.getAttribute('data-bctoc-remember') === '1';
    var storageKey = 'bctoc-progress:' + window.location.pathname;

    var targets = items.map(function (item) {
      var link = item.querySelector('a[href^="#"]');
      if (!link) {
        return null;
      }
      var id = link.getAttribute('href').slice(1);
      try {
        id = decodeURIComponent(id);
      } catch (e) { /* keep raw id */ }
      return document.getElementById(id);
    });

    // Done is cumulative: once a section is reached it stays green,
    // even when scrolling back up. Only the Now marker moves.
    var maxReached = -1;
    if (remember) {
      try {
        var saved = parseInt(window.localStorage.getItem(storageKey), 10);
        if (!isNaN(saved) && saved >= 0) {
          maxReached = Math.min(saved, items.length - 1);
        }
      } catch (e) { /* storage unavailable, progress just will not persist */ }
    }

    var progressBar = container.querySelector('.bctoc-progress');
    var progressFill = container.querySelector('.bctoc-progress-fill');
    var progressText = container.querySelector('.bctoc-progress-text');

    function saveProgress() {
      if (!remember) {
        return;
      }
      try {
        window.localStorage.setItem(storageKey, String(maxReached));
      } catch (e) { /* ignore */ }
    }

    function mark(currentIndex) {
      var doneCount = maxReached < 0 ? 0 : maxReached + 1;
      items.forEach(function (item, i) {
        item.classList.toggle('is-done', i <= maxReached);
        item.classList.toggle('is-current', i === currentIndex);
        var link = item.querySelector('a');
        if (link) {
          if (i === currentIndex) {
            link.setAttribute('aria-current', 'true');
          } else {
            link.removeAttribute('aria-current');
          }
        }
      });
      var total = items.length;
      var pct = total ? Math.round((doneCount / total) * 100) : 0;
      if (progressFill) {
        progressFill.style.width = pct + '%';
      }
      if (progressBar) {
        progressBar.setAttribute('aria-valuenow', String(pct));
      }
      if (progressText) {
        progressText.textContent = formatProgress(pct, doneCount, total);
      }
    }

    function currentFromScroll() {
      var line = offset + Math.round(window.innerHeight * 0.15);
      var current = -1;
      targets.forEach(function (target, i) {
        if (target && target.getBoundingClientRect().top <= line) {
          current = i;
        }
      });
      return current;
    }

    function update() {
      var current = currentFromScroll();
      if (current > maxReached) {
        maxReached = current;
        saveProgress();
      }
      mark(current);
    }

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function () {
        update();
      }, { rootMargin: '-' + Math.max(0, offset) + 'px 0px -70% 0px', threshold: 0 });
      targets.forEach(function (target) {
        if (target) {
          observer.observe(target);
        }
      });
    }
    var ticking = false;
    window.addEventListener('scroll', function () {
      if (ticking) {
        return;
      }
      ticking = true;
      window.requestAnimationFrame(function () {
        update();
        ticking = false;
      });
    }, { passive: true });
    window.addEventListener('resize', update);
    window.addEventListener('hashchange', update);

    items.forEach(function (item, index) {
      var link = item.querySelector('a[href^="#"]');
      if (!link) {
        return;
      }
      link.addEventListener('click', function (event) {
        var target = targets[index];
        if (!target) {
          return; // Let the browser try the native jump.
        }
        event.preventDefault();
        if (index > maxReached) {
          maxReached = index;
          saveProgress();
        }
        mark(index);
        var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: Math.max(0, top), behavior: reducedMotion ? 'auto' : 'smooth' });
        if (window.history && window.history.replaceState) {
          try {
            window.history.replaceState(null, '', link.getAttribute('href'));
          } catch (e) { /* ignore */ }
        }
        if (!target.hasAttribute('tabindex')) {
          target.setAttribute('tabindex', '-1');
        }
        window.setTimeout(function () {
          target.focus({ preventScroll: true });
          update();
        }, reducedMotion ? 50 : 650);
      });
    });

    var toggle = container.querySelector('.bctoc-toggle');
    if (toggle) {
      var listId = toggle.getAttribute('aria-controls');
      var list = listId ? document.getElementById(listId) : container.querySelector('.bctoc-list');
      function setExpanded(expanded) {
        toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        if (expanded) {
          list.removeAttribute('hidden');
        } else {
          list.setAttribute('hidden', '');
        }
      }
      toggle.addEventListener('click', function (event) {
        if (!list) {
          return;
        }
        event.stopPropagation();
        setExpanded(toggle.getAttribute('aria-expanded') !== 'true');
      });
      // Clicking the title bar itself also opens/closes, like readers expect.
      var header = container.querySelector('.bctoc-header');
      if (header && list) {
        header.addEventListener('click', function () {
          setExpanded(toggle.getAttribute('aria-expanded') !== 'true');
        });
      }
    }

    // A shared link straight to a section marks everything up to it.
    if (window.location.hash) {
      items.forEach(function (item, i) {
        var link = item.querySelector('a');
        if (link && link.getAttribute('href') === window.location.hash && i > maxReached) {
          maxReached = i;
          saveProgress();
        }
      });
    }
    update();
    window.addEventListener('load', update);
  }

  function initFloating(root) {
    var panel = root.querySelector('.bctoc-floating-panel');
    if (!panel) {
      return;
    }
    var style = root.getAttribute('data-bctoc-floating-style') || 'rail';
    var showAfter = parseInt(root.getAttribute('data-bctoc-show-after'), 10) || 0;
    var circumference = 119.4;
    var ticking = false;
    var panelItems = Array.prototype.slice.call(panel.querySelectorAll('.bctoc-item'));
    var panelLinks = panelItems.map(function (item) { return item.querySelector('a[href^="#"]'); });
    var toggles = Array.prototype.slice.call(root.querySelectorAll('.bctoc-float-list-btn'));

    function setPanelOpen(open) {
      toggles.forEach(function (btn) {
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      if (open) {
        panel.removeAttribute('hidden');
      } else {
        panel.setAttribute('hidden', '');
      }
    }
    function panelOpen() {
      return !panel.hasAttribute('hidden');
    }
    toggles.forEach(function (btn) {
      btn.addEventListener('click', function () {
        setPanelOpen(!panelOpen());
      });
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        setPanelOpen(false);
      }
    });
    panel.addEventListener('click', function (event) {
      if (event.target.closest && event.target.closest('.bctoc-item a')) {
        setPanelOpen(false);
      }
    });

    function jumpTo(index) {
      var link = panelLinks[index];
      if (link) {
        link.click();
      }
      setPanelOpen(false);
      setFanOpen(false);
      window.setTimeout(updateFloating, reducedMotion ? 80 : 700);
    }
    Array.prototype.forEach.call(root.querySelectorAll('[data-bctoc-index]'), function (el) {
      el.addEventListener('click', function (event) {
        event.preventDefault();
        jumpTo(parseInt(el.getAttribute('data-bctoc-index'), 10) || 0);
      });
    });

    function state() {
      var current = -1;
      var done = [];
      panelItems.forEach(function (item, i) {
        if (item.classList.contains('is-current')) {
          current = i;
        }
        if (item.classList.contains('is-done')) {
          done.push(i);
        }
      });
      if (current < 0) {
        current = done.length ? done[done.length - 1] : 0;
      }
      return { current: current, done: done };
    }

    var prevBtn = root.querySelector('.bctoc-dock-prev');
    var nextBtn = root.querySelector('.bctoc-dock-next');
    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        jumpTo(Math.max(0, state().current - 1));
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        jumpTo(Math.min(panelItems.length - 1, state().current + 1));
      });
    }

    function updateFloating() {
      ticking = false;
      var y = window.scrollY || document.documentElement.scrollTop || 0;
      var max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
      var percent = Math.max(0, Math.min(100, Math.round((y / max) * 100)));
      if (y >= showAfter) {
        root.removeAttribute('hidden');
      } else {
        root.setAttribute('hidden', '');
        setPanelOpen(false);
      }
      Array.prototype.forEach.call(root.querySelectorAll('.bctoc-floating-pct, .bctoc-bar-pct'), function (el) {
        el.textContent = percent + '%';
      });
      Array.prototype.forEach.call(root.querySelectorAll('.bctoc-ring-fill'), function (fill) {
        fill.style.strokeDashoffset = String(circumference * (1 - percent / 100));
      });

      var st = state();
      Array.prototype.forEach.call(root.querySelectorAll('[data-bctoc-index]'), function (el) {
        var i = parseInt(el.getAttribute('data-bctoc-index'), 10);
        el.classList.toggle('is-done', st.done.indexOf(i) !== -1);
        el.classList.toggle('is-current', i === st.current);
        if (i === st.current) {
          el.setAttribute('aria-current', 'true');
        } else {
          el.removeAttribute('aria-current');
        }
      });
      var railFill = root.querySelector('.bctoc-rail-fill');
      if (railFill) {
        var railPct = panelItems.length > 1 ? (st.current / (panelItems.length - 1)) * 100 : 100;
        railFill.style.height = railPct + '%';
      }
      var counter = root.querySelector('.bctoc-dock-current');
      if (counter) {
        counter.textContent = String(st.current + 1);
      }
      if (prevBtn) {
        prevBtn.disabled = st.current <= 0;
      }
      if (nextBtn) {
        nextBtn.disabled = st.current >= panelItems.length - 1;
      }
      // Journey Bar: current segment fills by progress through it.
      var segment = root.querySelector('.bctoc-bar-segment.is-current .bctoc-bar-fill');
      if (segment && panelLinks[st.current]) {
        var id = panelLinks[st.current].getAttribute('href').slice(1);
        var target = document.getElementById(id);
        var nextTarget = null;
        if (panelLinks[st.current + 1]) {
          nextTarget = document.getElementById(panelLinks[st.current + 1].getAttribute('href').slice(1));
        }
        var segPct = 55;
        if (target) {
          var start = target.getBoundingClientRect().top + y;
          var end = nextTarget ? nextTarget.getBoundingClientRect().top + y : document.documentElement.scrollHeight;
          if (end > start) {
            segPct = Math.max(8, Math.min(100, ((y + window.innerHeight * 0.25 - start) / (end - start)) * 100));
          }
        }
        segment.style.width = segPct + '%';
      }
    }
    window.addEventListener('scroll', function () {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(updateFloating);
      }
    }, { passive: true });
    window.addEventListener('resize', updateFloating);
    window.addEventListener('load', updateFloating);
    window.addEventListener('hashchange', updateFloating);
    updateFloating();
  }

  function init() {
    var containers = document.querySelectorAll('.bctoc-container');
    Array.prototype.forEach.call(containers, initContainer);
    var floaters = document.querySelectorAll('.bctoc-floating');
    Array.prototype.forEach.call(floaters, initFloating);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
