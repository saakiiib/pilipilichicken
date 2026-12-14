(function () {
    'use strict';

    function initReveal(scope) {
        var els = (scope || document).querySelectorAll('.reveal:not(.in-view)');
        if (!('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('in-view'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add('in-view');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        els.forEach(function (el) { io.observe(el); });
    }

    function initHeroSlider() {
        var heroGrid = document.querySelector('.hero-grid');
        if (!heroGrid) return;
        var textSlides = heroGrid.querySelectorAll(':scope > div:first-child .hero-slide');
        var visualSlides = document.querySelectorAll('.visual-slide');
        var slides = textSlides.length ? textSlides : visualSlides;
        var dotsWrap = document.querySelector('.hero-dots-nav');
        if (!slides.length) return;
        var idx = 0, timer = null;

        function show(i) {
            idx = (i + slides.length) % slides.length;
            slides.forEach(function (s, n) { s.classList.toggle('active', n === idx); });
            visualSlides.forEach(function (s, n) { s.classList.toggle('active', n === idx); });
            if (dotsWrap) {
                dotsWrap.querySelectorAll('button').forEach(function (b, n) { b.classList.toggle('active', n === idx); });
            }
        }
        if (dotsWrap && !dotsWrap.children.length) {
            slides.forEach(function (_, n) {
                var b = document.createElement('button');
                b.type = 'button';
                b.setAttribute('aria-label', 'Slide ' + (n + 1));
                b.addEventListener('click', function () { show(n); restart(); });
                dotsWrap.appendChild(b);
            });
        }
        function restart() {
            if (timer) clearInterval(timer);
            if (slides.length > 1) timer = setInterval(function () { show(idx + 1); }, 5200);
        }
        show(0); restart();
    }

    function initMobileNav() {
        var btn = document.querySelector('.nav-toggle');
        var nav = document.querySelector('.main-nav');
        if (!btn || !nav) return;
        if (!btn.dataset.bound) {
            btn.dataset.bound = '1';
            btn.addEventListener('click', function () {
                var open = nav.classList.toggle('open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                btn.innerHTML = open ? '✕' : '☰';
            });
        }
        nav.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                nav.classList.remove('open');
                btn.innerHTML = '☰';
            });
        });
    }

    function initGallery() {
        var wrap = document.querySelector('[data-gallery]');
        if (!wrap) return;
        var chips = document.querySelectorAll('.gallery-filter');
        var items = wrap.querySelectorAll('.gallery-item');
        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                chips.forEach(function (c) { c.classList.remove('active'); });
                chip.classList.add('active');
                var f = chip.getAttribute('data-filter');
                items.forEach(function (it) {
                    var show = !f || f === 'all' || it.getAttribute('data-category') === f;
                    it.style.display = show ? '' : 'none';
                });
            });
        });
        var lb = document.querySelector('.lightbox');
        if (lb && !lb.dataset.bound) {
            lb.dataset.bound = '1';
            var img = lb.querySelector('img');
            var cap = lb.querySelector('.lb-cap');
            items.forEach(function (it) {
                it.addEventListener('click', function () {
                    var src = it.getAttribute('data-full') || it.querySelector('img').src;
                    img.src = src;
                    cap.textContent = it.querySelector('.g-cap') ? it.querySelector('.g-cap').textContent.trim() : '';
                    lb.classList.add('open');
                    document.body.style.overflow = 'hidden';
                });
            });
            function close() { lb.classList.remove('open'); document.body.style.overflow = ''; }
            var lbClose = lb.querySelector('.lb-close');
            if (lbClose) lbClose.addEventListener('click', close);
            lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
        }
    }

    function initCounters() {
        var els = document.querySelectorAll('[data-count]');
        if (!els.length || !('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.textContent = el.getAttribute('data-count'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                io.unobserve(e.target);
                var target = parseInt(e.target.getAttribute('data-count'), 10) || 0;
                var start = null;
                function step(ts) {
                    if (!start) start = ts;
                    var p = Math.min((ts - start) / 1100, 1);
                    e.target.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        }, { threshold: 0.4 });
        els.forEach(function (el) { io.observe(el); });
    }

    function initTodayHours() {
        var rows = document.querySelectorAll('.hours-table tr[data-day]');
        if (!rows.length) return;
        var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        var today = days[new Date().getDay()];
        rows.forEach(function (r) {
            if (r.getAttribute('data-day') === today) r.classList.add('today');
        });
    }

    function initAll() {
        initReveal(document);
        initHeroSlider();
        initMobileNav();
        initGallery();
        initCounters();
        initTodayHours();
    }

    document.addEventListener('DOMContentLoaded', initAll);
    document.addEventListener('spa:loaded', initAll);
})();
