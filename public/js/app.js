(function () {
    'use strict';

    var navToggle = document.getElementById('nav-toggle');
    var navMenu = document.getElementById('primary-navigation');

    if (navToggle && navMenu) {
        function closeNav() {
            navMenu.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
        }

        navToggle.addEventListener('click', function () {
            var isOpen = navMenu.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && navMenu.classList.contains('is-open')) {
                closeNav();
                navToggle.focus();
            }
        });

        document.addEventListener('click', function (event) {
            if (
                navMenu.classList.contains('is-open') &&
                !navMenu.contains(event.target) &&
                !navToggle.contains(event.target)
            ) {
                closeNav();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 920 && navMenu.classList.contains('is-open')) {
                closeNav();
            }
        });
    }

    // Penghitung karakter untuk uraian kejadian.
    var textareas = document.querySelectorAll('textarea[data-char-count]');
    textareas.forEach(function (textarea) {
        var targetId = textarea.getAttribute('data-char-count');
        var counterEl = targetId ? document.getElementById(targetId) : null;
        if (!counterEl) {
            return;
        }
        var maxLen = textarea.getAttribute('maxlength') || '3000';
        function updateCounter() {
            counterEl.textContent = textarea.value.length + ' / ' + maxLen;
        }
        updateCounter();
        textarea.addEventListener('input', updateCounter);
    });

    // Umpan balik visual saat formulir dikirim dan pencegahan pengiriman ganda.
    var forms = document.querySelectorAll('form[data-submit-label]');
    forms.forEach(function (form) {
        form.addEventListener('submit', function () {
            var submitBtn = form.querySelector('button[type="submit"]');
            if (!submitBtn || submitBtn.disabled) {
                return;
            }
            var label = form.getAttribute('data-submit-label');
            if (label) {
                submitBtn.setAttribute('aria-busy', 'true');
                submitBtn.disabled = true;
                submitBtn.textContent = label;
            }
        });
    });

    // Pastikan kolom isian tidak tertutup papan ketik ponsel saat difokuskan.
    var inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(function (field) {
        field.addEventListener('focus', function () {
            if (window.innerWidth < 920) {
                setTimeout(function () {
                    field.scrollIntoView({ block: 'center', behavior: 'smooth' });
                }, 200);
            }
        });
    });
})();
