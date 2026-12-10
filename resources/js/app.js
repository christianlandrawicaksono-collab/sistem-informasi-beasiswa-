import './bootstrap';
import { animate, inView, scroll, stagger, press } from 'framer-motion/dom';

const SCOLA_EASE = [0.22, 1, 0.36, 1];
const WIPE_EASE = [0.76, 0, 0.24, 1];
const TRANSITION_STORAGE_KEY = 'scola_page_transition';
const THEME_STORAGE_KEY = 'scola_theme';

function setupThemeToggle(prefersReducedMotion) {
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
    if (toggleButtons.length === 0) return;

    const syncButtons = (isDark) => {
        toggleButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('aria-label', isDark ? 'Ubah ke mode terang' : 'Ubah ke mode gelap');
            const sunIcon = btn.querySelector('[data-theme-icon="sun"]');
            const moonIcon = btn.querySelector('[data-theme-icon="moon"]');
            if (sunIcon) sunIcon.classList.toggle('hidden', !isDark);
            if (moonIcon) moonIcon.classList.toggle('hidden', isDark);
        });
    };

    syncButtons(document.documentElement.classList.contains('dark'));

    toggleButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const root = document.documentElement;
            const nextDark = !root.classList.contains('dark');

            if (!prefersReducedMotion) {
                root.classList.add('scola-theme-switching');
                setTimeout(() => root.classList.remove('scola-theme-switching'), 260);
            }

            root.classList.toggle('dark', nextDark);
            try {
                localStorage.setItem(THEME_STORAGE_KEY, nextDark ? 'dark' : 'light');
            } catch (e) {}

            syncButtons(nextDark);

            if (!prefersReducedMotion) {
                const activeIcon = btn.querySelector(nextDark ? '[data-theme-icon="sun"]' : '[data-theme-icon="moon"]');
                if (activeIcon) {
                    animate(activeIcon, { rotate: [-45, 0], scale: [0.7, 1] }, { duration: 0.28, ease: SCOLA_EASE });
                }
            }
        });
    });
}

function setupCurtainTransitions(prefersReducedMotion) {
    const stage = document.getElementById('scola-curtain-stage');
    const strips = stage ? Array.from(stage.querySelectorAll('.scola-curtain-strip')) : [];
    const curtainBadge = document.getElementById('scola-curtain-badge');
    const curtainLabel = document.getElementById('scola-curtain-label');

    if (!stage || strips.length === 0) {
        document.documentElement.classList.remove('scola-curtain-entering');
        return;
    }

    const resetCurtains = () => {
        document.documentElement.classList.remove('scola-curtain-entering');
        strips.forEach((strip) => {
            strip.style.transition = 'none';
            strip.style.transform = 'skewX(-11deg) translate3d(0, 115%, 0)';
        });
        if (curtainBadge) {
            curtainBadge.style.transition = 'none';
            curtainBadge.style.opacity = '0';
            curtainBadge.style.transform = 'scale(0.96)';
        }
    };

    if (prefersReducedMotion) {
        sessionStorage.removeItem(TRANSITION_STORAGE_KEY);
        resetCurtains();
        return;
    }

    // 1. Reveal 4 Slanted Strips Upward on Arrival (if navigated via Curtain Wipe)
    const pendingLabel = sessionStorage.getItem(TRANSITION_STORAGE_KEY);
    if (pendingLabel !== null || document.documentElement.classList.contains('scola-curtain-entering')) {
        sessionStorage.removeItem(TRANSITION_STORAGE_KEY);
        if (curtainLabel && pendingLabel) {
            curtainLabel.textContent = pendingLabel;
        }

        requestAnimationFrame(() => {
            if (curtainBadge) {
                animate(
                    curtainBadge,
                    { opacity: [1, 0], transform: ['scale(1)', 'scale(0.94)'] },
                    { duration: 0.16, ease: SCOLA_EASE }
                );
            }
            animate(
                strips,
                { transform: ['skewX(-11deg) translate3d(0, 0%, 0)', 'skewX(-11deg) translate3d(0, -115%, 0)'] },
                { duration: 0.34, delay: stagger(0.045), ease: SCOLA_EASE }
            ).finished.then(resetCurtains);
        });

        // Safety fallback so curtain never blocks page interaction
        setTimeout(resetCurtains, 950);
    }

    // 2. Ensure bfcache Back/Forward restores clean unblocked state
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            sessionStorage.removeItem(TRANSITION_STORAGE_KEY);
            resetCurtains();
        }
    });

    // 3. Intercept Internal Page Navigation Links for 4-Strip Slanted Wipe Exit
    let navigating = false;
    document.addEventListener('click', (event) => {
        if (navigating || event.defaultPrevented) return;
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        const link = event.target.closest('a[href]');
        if (!link) return;
        if (link.hasAttribute('download') || link.hasAttribute('data-no-transition')) return;

        const targetAttr = (link.getAttribute('target') || '').toLowerCase();
        if (targetAttr && targetAttr !== '_self') return;

        const rawHref = link.getAttribute('href') || '';
        if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:') || rawHref.startsWith('javascript:')) {
            return;
        }

        let destUrl;
        try {
            destUrl = new URL(link.href, window.location.href);
        } catch {
            return;
        }

        if (destUrl.origin !== window.location.origin) return;

        // Skip file downloads / inline file viewer endpoints
        if (destUrl.pathname.endsWith('/export-csv') || (destUrl.pathname.includes('/berkas/') && destUrl.pathname.endsWith('/lihat'))) {
            return;
        }

        // Skip same-page hash navigation
        if (destUrl.pathname === window.location.pathname && destUrl.search === window.location.search) {
            return;
        }

        event.preventDefault();
        navigating = true;

        const labelText = (link.getAttribute('data-transition-label') || link.textContent || 'SCOLA')
            .replace(/\s+/g, ' ')
            .trim()
            .slice(0, 32)
            .toUpperCase();

        if (curtainLabel) {
            curtainLabel.textContent = labelText || 'MEMBUKA HALAMAN';
        }
        sessionStorage.setItem(TRANSITION_STORAGE_KEY, labelText || 'MEMBUKA HALAMAN');

        strips.forEach((strip) => {
            strip.style.transition = 'none';
            strip.style.transform = 'skewX(-11deg) translate3d(0, 115%, 0)';
        });

        animate(
            strips,
            { transform: ['skewX(-11deg) translate3d(0, 115%, 0)', 'skewX(-11deg) translate3d(0, 0%, 0)'] },
            { duration: 0.24, delay: stagger(0.042), ease: WIPE_EASE }
        ).finished.then(() => {
            window.location.href = destUrl.href;
        });

        if (curtainBadge) {
            animate(
                curtainBadge,
                { opacity: [0, 1], transform: ['scale(0.94)', 'scale(1)'] },
                { duration: 0.2, delay: 0.1, ease: SCOLA_EASE }
            );
        }

        // Safety navigation trigger in case animation promise does not resolve
        setTimeout(() => {
            window.location.href = destUrl.href;
        }, 460);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    setupThemeToggle(prefersReducedMotion);
    setupCurtainTransitions(prefersReducedMotion);

    // 1. Mobile Navigation Drawer Toggle
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu-drawer');
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden');
            menuToggle.setAttribute('aria-expanded', String(isHidden));
            if (isHidden && !prefersReducedMotion) {
                animate(mobileMenu, { opacity: [0, 1], y: [-8, 0] }, { duration: 0.24, ease: SCOLA_EASE });
            }
        });
    }

    // 2. Interactive Flow / Journey Step Tabs (Landing Page)
    const journeyBtns = document.querySelectorAll('[data-journey-step]');
    const journeyPanels = document.querySelectorAll('[data-journey-panel]');
    if (journeyBtns.length > 0 && journeyPanels.length > 0) {
        journeyBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-journey-step');
                journeyBtns.forEach((b) => {
                    const active = b.getAttribute('data-journey-step') === target;
                    b.setAttribute('data-active', active ? 'true' : 'false');
                });
                journeyPanels.forEach((panel) => {
                    const match = panel.getAttribute('data-journey-panel') === target;
                    if (match) {
                        panel.classList.remove('hidden');
                        if (!prefersReducedMotion) {
                            animate(panel, { opacity: [0, 1], y: [8, 0] }, { duration: 0.28, ease: SCOLA_EASE });
                        }
                    } else {
                        panel.classList.add('hidden');
                    }
                });
            });
        });
    }

    // 2b. Interactive Selectable Origami Textboxes (Select / Deselect Toggle)
    document.querySelectorAll('[data-selectable-group]').forEach((group) => {
        const boxes = group.querySelectorAll('[data-selectable-box]');
        boxes.forEach((box) => {
            box.addEventListener('click', () => {
                const isAlreadySelected = box.getAttribute('data-selected') === 'true';
                boxes.forEach((item) => {
                    const nextState = !isAlreadySelected && item === box;
                    item.setAttribute('data-selected', nextState ? 'true' : 'false');
                    item.setAttribute('aria-pressed', nextState ? 'true' : 'false');
                });
                if (!isAlreadySelected && !prefersReducedMotion) {
                    animate(box, { scale: [0.985, 1] }, { duration: 0.22, ease: SCOLA_EASE });
                }
            });
        });
    });

    if (prefersReducedMotion) {
        return;
    }

    // 3. Top Scroll Progress Line
    const scrollBar = document.querySelector('[data-motion="scroll-progress"]');
    if (scrollBar) {
        scroll(animate(scrollBar, { scaleX: [0, 1] }, { ease: 'linear' }));
    }

    // 4. Hero Stagger Entrance (Immediate above-the-fold choreography)
    const heroItems = document.querySelectorAll('[data-motion="hero-item"]');
    if (heroItems.length > 0) {
        animate(
            heroItems,
            { opacity: [0, 1], y: [18, 0] },
            { duration: 0.55, delay: stagger(0.065), ease: SCOLA_EASE }
        );
    }

    // 5. Scroll-Triggered Section Reveals
    document.querySelectorAll('[data-motion="reveal"]').forEach((el) => {
        el.style.opacity = '0';
        inView(
            el,
            () => {
                animate(
                    el,
                    { opacity: [0, 1], y: [16, 0] },
                    { duration: 0.5, ease: SCOLA_EASE }
                );
            },
            { amount: 0.08 }
        );
    });

    // 6. Staggered Bento / Scholarship Card Grids
    document.querySelectorAll('[data-motion="stagger-grid"]').forEach((grid) => {
        const cards = grid.querySelectorAll('[data-motion-card]');
        if (cards.length === 0) return;

        cards.forEach((c) => {
            c.style.opacity = '0';
        });

        inView(
            grid,
            () => {
                animate(
                    cards,
                    { opacity: [0, 1], y: [18, 0], scale: [0.985, 1] },
                    { duration: 0.48, delay: stagger(0.06), ease: SCOLA_EASE }
                );
            },
            { amount: 0.08 }
        );
    });

    // 7. Smooth Table Row Stagger
    document.querySelectorAll('[data-motion="table-stagger"]').forEach((tbody) => {
        const rows = tbody.querySelectorAll('tr');
        if (rows.length === 0) return;

        inView(
            tbody,
            () => {
                animate(
                    rows,
                    { opacity: [0, 1], x: [-8, 0] },
                    { duration: 0.36, delay: stagger(0.035), ease: SCOLA_EASE }
                );
            },
            { amount: 0.05 }
        );
    });

    // 8. Progress Bar Smooth Fill
    document.querySelectorAll('[data-motion="progress-fill"]').forEach((bar) => {
        const targetWidth = bar.getAttribute('data-width') || '0%';
        bar.style.width = '0%';
        inView(bar, () => {
            animate(bar, { width: [0, targetWidth] }, { duration: 0.72, ease: SCOLA_EASE });
        });
    });

    // 9. Tactile Press Feedback
    press('[data-motion="pill-press"]', (element) => {
        animate(element, { scale: 0.97 }, { duration: 0.12, ease: SCOLA_EASE });
        return () => animate(element, { scale: 1 }, { duration: 0.18, ease: SCOLA_EASE });
    });
});
