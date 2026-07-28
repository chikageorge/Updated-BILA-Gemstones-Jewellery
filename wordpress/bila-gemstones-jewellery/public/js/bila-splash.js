/**
 * BILA Splash Screen – session-aware, accessible, performant.
 * Supports: first-visit-only, every-page, homepage-only display modes.
 * Animation styles: luxury-gold, elegant-fade, cinematic.
 */
(function () {
    'use strict';

    var STORAGE_KEY  = 'bila_splash_seen';
    var SESSION_KEY  = 'bila_splash_shown';
    var RESET_PARAM  = 'bila_reset_splash';

    var splash       = document.getElementById('bila-splash');
    var cfg          = window.bilaConfig || {};
    var duration     = cfg.splashDuration   || 3000;
    var displayMode  = cfg.splashDisplay    || 'first-visit';
    var style        = cfg.splashStyle      || 'luxury-gold';
    var isHomepage   = cfg.isHomepage       || false;

    if (!splash) return;

    // ── Apply animation style class ──────────────────────────────────────────
    if (style === 'elegant-fade') {
        splash.classList.add('bila-style--elegant-fade');
    } else if (style === 'cinematic') {
        splash.classList.add('bila-style--cinematic');
    }

    // ── Reset via URL parameter (admin test) ─────────────────────────────────
    if (window.location.search.indexOf(RESET_PARAM) !== -1) {
        try {
            localStorage.removeItem(STORAGE_KEY);
            sessionStorage.removeItem(SESSION_KEY);
        } catch (e) {}
    }

    // ── Determine whether to show ────────────────────────────────────────────
    function shouldShow() {
        // Homepage-only mode: only show on homepage
        if (displayMode === 'homepage-only' && !isHomepage) {
            return false;
        }

        // Every-page mode: always show (use session to prevent showing on
        // every single navigation action within the same tab)
        if (displayMode === 'every-page') {
            try {
                if (sessionStorage.getItem(SESSION_KEY)) return false;
            } catch (e) {}
            return true;
        }

        // First-visit mode (default): use localStorage; once seen, never again
        // until cleared. Falls back to sessionStorage if localStorage unavailable.
        try {
            if (localStorage.getItem(STORAGE_KEY)) return false;
        } catch (e) {
            // localStorage blocked — fall back to sessionStorage
            try {
                if (sessionStorage.getItem(SESSION_KEY)) return false;
            } catch (e2) {}
        }

        return true;
    }

    if (!shouldShow()) {
        splash.style.display = 'none';
        splash.setAttribute('aria-hidden', 'true');
        return;
    }

    // ── Prevent body scroll while splash is active ───────────────────────────
    document.body.classList.add('bila-splash-active');

    // ── Dismiss handler ──────────────────────────────────────────────────────
    function dismiss() {
        splash.classList.add('bila-splash--hidden');
        document.body.classList.remove('bila-splash-active');

        // Record as seen
        try {
            if (displayMode === 'first-visit' || displayMode === 'homepage-only') {
                localStorage.setItem(STORAGE_KEY, '1');
            } else {
                sessionStorage.setItem(SESSION_KEY, '1');
            }
        } catch (e) {
            try { sessionStorage.setItem(SESSION_KEY, '1'); } catch (e2) {}
        }

        // Remove from DOM after transition
        setTimeout(function () {
            splash.setAttribute('aria-hidden', 'true');
            splash.style.display = 'none';
        }, 1100);
    }

    // ── Safe failsafe (always accessible even if JS errors) ──────────────────
    var failsafe = setTimeout(dismiss, Math.max(duration + 3000, 8000));

    // ── Click / keyboard to dismiss ──────────────────────────────────────────
    splash.addEventListener('click', function () {
        clearTimeout(failsafe);
        dismiss();
    });

    splash.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ' || e.key === 'Escape') {
            e.preventDefault();
            clearTimeout(failsafe);
            dismiss();
        }
    });

    // ── Auto-dismiss after configured duration ───────────────────────────────
    var autoTimer = setTimeout(function () {
        clearTimeout(failsafe);
        dismiss();
    }, duration);

    // ── Accessibility ─────────────────────────────────────────────────────────
    splash.setAttribute('role', 'dialog');
    splash.setAttribute('aria-modal', 'true');
    splash.setAttribute('aria-label', 'BILA Gemstones & Jewellery — Welcome');
    splash.setAttribute('tabindex', '0');

    // Delay focus to not interrupt screen-reader announcements
    setTimeout(function () {
        try { splash.focus(); } catch (e) {}
    }, 100);

})();
