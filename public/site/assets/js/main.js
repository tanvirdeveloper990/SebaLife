
//  ey  kahne  amer  pura homme page  er  javascript
    (() => {
      'use strict';
      const $ = (s, r = document) => r.querySelector(s);
      const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
      const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      // Guarded: the copyright line is admin-editable now and may not always include #year.
      if ($('#year')) $('#year').textContent = new Date().getFullYear();

      /* Header shadow on scroll */
      const header = $('#header');
      const onScroll = () => {
        header.classList.toggle('shadow-md', window.scrollY > 8);
        header.classList.toggle('shadow-seba-navy/5', window.scrollY > 8);
        header.classList.toggle('border-seba-line', window.scrollY > 8);
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });

      /* Desktop dropdowns: hover (CSS) + click / keyboard (JS) */
      const dropdowns = $$('.dd');
      const setOpen = (dd, open) => {
        dd.dataset.open = open ? 'true' : 'false';
        $('.dd-btn', dd).setAttribute('aria-expanded', open);
      };
      const closeAll = except => dropdowns.forEach(d => { if (d !== except) setOpen(d, false); });

      dropdowns.forEach(dd => {
        const btn = $('.dd-btn', dd);
        btn.addEventListener('click', e => {
          e.stopPropagation();
          delete dd.dataset.suppress;
          const open = dd.dataset.open !== 'true';
          closeAll(dd);
          setOpen(dd, open);
        });
        dd.addEventListener('mouseenter', () => { closeAll(dd); btn.setAttribute('aria-expanded', 'true'); });
        dd.addEventListener('mouseleave', () => { setOpen(dd, false); delete dd.dataset.suppress; });
        dd.addEventListener('focusout', e => { if (!dd.contains(e.relatedTarget)) setOpen(dd, false); });
        dd.addEventListener('keydown', e => {
          if (e.key === 'Escape') { setOpen(dd, false); btn.focus(); }
        });
        // After choosing a link, hide the panel even while the pointer is still over it
        $$('a', dd).forEach(a => a.addEventListener('click', () => { setOpen(dd, false); dd.dataset.suppress = 'true'; }));
      });
      document.addEventListener('click', () => closeAll());

      /* Mobile drawer */
      const drawer = $('#drawer'), overlay = $('#overlay');
      const openBtn = $('#menu-open'), closeBtn = $('#menu-close');
      const toggleDrawer = open => {
        drawer.dataset.open = open;
        overlay.dataset.open = open;
        drawer.setAttribute('aria-hidden', !open);
        openBtn.setAttribute('aria-expanded', open);
        document.body.classList.toggle('overflow-hidden', open);
        (open ? closeBtn : openBtn).focus({ preventScroll: true });
      };
      openBtn.addEventListener('click', () => toggleDrawer(true));
      closeBtn.addEventListener('click', () => toggleDrawer(false));
      overlay.addEventListener('click', () => toggleDrawer(false));
      $$('[data-close-drawer]').forEach(a => a.addEventListener('click', () => toggleDrawer(false)));
      document.addEventListener('keydown', e => { if (e.key === 'Escape' && drawer.dataset.open === 'true') toggleDrawer(false); });
      window.matchMedia('(min-width: 1024px)').addEventListener('change', e => {
        if (e.matches && drawer.dataset.open === 'true') toggleDrawer(false);
      });

      /* Drawer accordions */
      $$('.acc-btn', drawer).forEach(btn => {
        btn.addEventListener('click', () => {
          const panel = document.getElementById(btn.getAttribute('aria-controls'));
          const open = btn.getAttribute('aria-expanded') !== 'true';
          btn.setAttribute('aria-expanded', open);
          panel.dataset.open = open;
        });
      });

      /* Mobile header login dropdown */
      const mLoginBtn = $('#m-login-btn'), mLoginMenu = $('#m-login-menu');
      const toggleMLogin = open => {
        mLoginMenu.hidden = !open;
        mLoginBtn.setAttribute('aria-expanded', open);
      };
      mLoginBtn.addEventListener('click', e => { e.stopPropagation(); toggleMLogin(mLoginMenu.hidden); });
      mLoginMenu.addEventListener('click', e => { e.stopPropagation(); if (e.target.closest('a')) toggleMLogin(false); });
      document.addEventListener('click', () => toggleMLogin(false));
      document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !mLoginMenu.hidden) { toggleMLogin(false); mLoginBtn.focus(); }
      });
      window.matchMedia('(min-width: 1024px)').addEventListener('change', e => { if (e.matches) toggleMLogin(false); });

      /* Hero slider — only present on the home page */
      const hero = $('#home');
      if (hero) {
        const slides = $$('.slide'), dots = $$('#dots .dot');
        let index = 0, timer = null;
        const show = i => {
          index = (i + slides.length) % slides.length;
          slides.forEach((s, n) => {
            const active = n === index;
            s.classList.toggle('is-active', active);
            s.setAttribute('aria-hidden', !active);
          });
          dots.forEach((d, n) => d.setAttribute('aria-current', n === index));
        };
        const stop = () => { clearInterval(timer); timer = null; };
        const start = () => { if (!reduceMotion && !timer) timer = setInterval(() => show(index + 1), 6500); };
        if ($('#next')) $('#next').addEventListener('click', () => { show(index + 1); stop(); start(); });
        if ($('#prev')) $('#prev').addEventListener('click', () => { show(index - 1); stop(); start(); });
        dots.forEach((d, n) => d.addEventListener('click', () => { show(n); stop(); start(); }));

        hero.addEventListener('mouseenter', stop);
        hero.addEventListener('mouseleave', start);
        hero.addEventListener('focusin', stop);
        hero.addEventListener('focusout', start);

        let touchX = null;
        hero.addEventListener('touchstart', e => { touchX = e.touches[0].clientX; }, { passive: true });
        hero.addEventListener('touchend', e => {
          if (touchX === null) return;
          const dx = e.changedTouches[0].clientX - touchX;
          if (Math.abs(dx) > 50) { show(index + (dx < 0 ? 1 : -1)); stop(); start(); }
          touchX = null;
        });
        document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
        start();
      }

      /* Typewriter heading ("Who We Are"). Edit the parts array to change the words or colours. */
      const typedEl = $('[data-typed]');
      if (typedEl && !reduceMotion && 'IntersectionObserver' in window) {
        const parts = [
          { text: 'Who ', cls: 'text-seba-navy' },
          { text: 'We Are', cls: 'text-seba-green' }
        ];
        typedEl.textContent = '';
        const nodes = parts.map(p => {
          const span = document.createElement('span');
          span.className = p.cls;
          typedEl.appendChild(span);
          return span;
        });
        const caret = document.createElement('span');
        caret.className = 'type-caret';
        typedEl.appendChild(caret);

        new IntersectionObserver(([entry], obs) => {
          if (!entry.isIntersecting) return;
          obs.disconnect();
          let part = 0, chars = 0;
          const tick = () => {
            if (part >= parts.length) { setTimeout(() => caret.remove(), 1800); return; }
            chars++;
            nodes[part].textContent = parts[part].text.slice(0, chars);
            if (chars >= parts[part].text.length) { part++; chars = 0; }
            setTimeout(tick, 110);
          };
          setTimeout(tick, 250);
        }, { threshold: 0.6 }).observe(typedEl);
      }

      /* Highlight the desktop menu item for the section currently in view */
      const spyOrder = ['home', 'who-we-are', 'services', 'mission', 'membership', 'faq', 'contact'];
      const spyLinks = $$('[data-spy]');
      let spyQueued = false;
      const updateSpy = () => {
        spyQueued = false;
        let current = spyOrder[0];
        spyOrder.forEach(id => {
          const el = document.getElementById(id);
          if (el && el.getBoundingClientRect().top <= 140) current = id;
        });
        spyLinks.forEach(l => l.setAttribute('aria-current', l.dataset.spy.split(' ').includes(current)));
      };
      window.addEventListener('scroll', () => {
        if (!spyQueued) { spyQueued = true; requestAnimationFrame(updateSpy); }
      }, { passive: true });
      updateSpy();

      /* Scroll reveal */
      const revealEls = $$('.reveal');
      if ('IntersectionObserver' in window && !reduceMotion) {
        const io = new IntersectionObserver((entries, obs) => {
          entries.forEach(en => {
            if (en.isIntersecting) {
              const el = en.target;
              el.classList.add('is-visible');
              obs.unobserve(el);
              // Drop the reveal classes afterwards so the element's own hover transforms work again
              setTimeout(() => el.classList.remove('reveal', 'is-visible'), 900 + (parseInt(el.style.getPropertyValue('--d')) || 0));
            }
          });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach(el => io.observe(el));
      } else {
        revealEls.forEach(el => el.classList.add('is-visible'));
      }
    })();
 