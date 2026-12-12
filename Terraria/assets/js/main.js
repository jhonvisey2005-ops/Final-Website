/* Terraria Encyclopedia - animations
   Scroll reveal, pop-up detail modal, scroll progress bar, back-to-top,
   hero parallax and count-up numbers. Respects "reduce motion" settings. */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- 1. Scroll reveal ---------- */
    function setupReveal() {
        var groups = [
            ['.section-title', 'reveal-left'],
            ['.game-card', 'reveal-pop'],
            ['.paper-panel', 'reveal-up'],
            ['.stat', 'reveal-pop'],
            ['.map-art', 'reveal-up'],
            ['.search-box', 'reveal-up'],
            ['.empty-state', 'reveal-pop'],
            ['.site-footer', 'reveal-up']
        ];

        var targets = [];
        groups.forEach(function (g) {
            document.querySelectorAll(g[0]).forEach(function (el) {
                el.classList.add('reveal', g[1]);
                targets.push(el);
            });
        });

        if (reduceMotion || !('IntersectionObserver' in window)) {
            targets.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            var batch = 0;
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) { return; }
                // stagger elements that appear at the same time
                entry.target.style.setProperty('--delay', (batch * 90) + 'ms');
                entry.target.classList.add('is-visible');
                batch++;
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        targets.forEach(function (el) { observer.observe(el); });
    }

    /* ---------- 2. Scroll progress bar + back-to-top ---------- */
    function setupScrollUi() {
        var bar = document.createElement('div');
        bar.className = 'scroll-progress';
        document.body.appendChild(bar);

        var topBtn = document.createElement('button');
        topBtn.type = 'button';
        topBtn.className = 'back-to-top';
        topBtn.setAttribute('aria-label', 'Back to top');
        topBtn.textContent = '▲';
        topBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
        document.body.appendChild(topBtn);

        var hero = document.querySelector('.hero-panel');
        var ticking = false;

        function update() {
            var max = document.documentElement.scrollHeight - window.innerHeight;
            var y = window.scrollY;
            bar.style.transform = 'scaleX(' + (max > 0 ? y / max : 0) + ')';
            topBtn.classList.toggle('show', y > 400);

            if (hero && !reduceMotion && y < 900) {
                hero.style.setProperty('--py', (y * 0.25) + 'px');
            }
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        }, { passive: true });

        update();
    }

    /* ---------- 3. Pop-up modal for "Read details" ---------- */
    function setupModal() {
        var cards = document.querySelectorAll('.game-card details');
        if (!cards.length) { return; }

        var overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        overlay.innerHTML =
            '<div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modalTitle">' +
            '<button type="button" class="modal-close" aria-label="Close">✕</button>' +
            '<img class="modal-img" alt="">' +
            '<div class="modal-content">' +
            '<span class="tag modal-tag"></span>' +
            '<h3 id="modalTitle" class="modal-title"></h3>' +
            '<p class="modal-desc"></p>' +
            '<p class="modal-detail"></p>' +
            '</div></div>';
        document.body.appendChild(overlay);

        var box = overlay.querySelector('.modal-box');
        var img = overlay.querySelector('.modal-img');
        var lastFocus = null;
        var closeTimer = null;

        function open(card) {
            clearTimeout(closeTimer);
            var cardImg = card.querySelector('img');
            var tag = card.querySelector('.tag');
            var title = card.querySelector('h3');
            var paras = card.querySelectorAll('.card-body > p');
            var detail = card.querySelector('details p');

            if (cardImg) {
                img.src = cardImg.src;
                img.alt = cardImg.alt;
                img.style.display = '';
            } else {
                img.style.display = 'none';
            }
            overlay.querySelector('.modal-tag').textContent = tag ? tag.textContent.trim() : '';
            overlay.querySelector('.modal-title').textContent = title ? title.textContent.trim() : '';
            overlay.querySelector('.modal-desc').textContent = paras[0] ? paras[0].textContent.trim() : '';
            overlay.querySelector('.modal-detail').textContent = detail ? detail.textContent.trim() : '';

            lastFocus = document.activeElement;
            overlay.classList.remove('closing');
            overlay.classList.add('open');
            document.body.classList.add('modal-open');
            overlay.querySelector('.modal-close').focus();
        }

        function close() {
            if (!overlay.classList.contains('open')) { return; }
            overlay.classList.add('closing');
            closeTimer = setTimeout(function () {
                overlay.classList.remove('open', 'closing');
                document.body.classList.remove('modal-open');
                if (lastFocus) { lastFocus.focus(); }
            }, reduceMotion ? 0 : 220);
        }

        cards.forEach(function (details) {
            var summary = details.querySelector('summary');
            var card = details.closest('.game-card');
            if (!summary || !card) { return; }
            summary.addEventListener('click', function (e) {
                e.preventDefault();       // keep <details> closed, show popup instead
                open(card);
            });
        });

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay || e.target.classList.contains('modal-close')) { close(); }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { close(); }
        });
    }

    /* ---------- 4. Count-up numbers ("12 entries") ---------- */
    function setupCountUp() {
        document.querySelectorAll('.tag').forEach(function (el) {
            var m = el.textContent.trim().match(/^(\d+)\s+entries$/);
            if (!m || reduceMotion) { return; }
            var target = parseInt(m[1], 10);
            var start = null;
            function step(ts) {
                if (start === null) { start = ts; }
                var p = Math.min((ts - start) / 900, 1);
                var eased = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.round(target * eased) + ' entries';
                if (p < 1) { window.requestAnimationFrame(step); }
            }
            el.textContent = '0 entries';
            window.requestAnimationFrame(step);
        });
    }

    /* ---------- 5. Ripple "pop" on buttons ---------- */
    function setupButtonPop() {
        document.querySelectorAll('.pixel-btn, .btn, .search-box button').forEach(function (btn) {
            btn.addEventListener('click', function () {
                btn.classList.remove('btn-pop');
                void btn.offsetWidth;   // restart animation
                btn.classList.add('btn-pop');
            });
        });
    }

    function init() {
        setupReveal();
        setupScrollUi();
        setupModal();
        setupCountUp();
        setupButtonPop();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
