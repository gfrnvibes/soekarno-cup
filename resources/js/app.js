import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Scroll progress bar & Navbar dynamic styling & Back-to-top
    const progressBar = document.getElementById('scroll-progress');
    const navbar = document.getElementById('main-navbar');
    const backToTop = document.getElementById('back-to-top');

    const handleScroll = () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;

        if (progressBar) {
            progressBar.style.width = `${progress}%`;
        }

        if (navbar) {
            if (scrollTop > 40) {
                navbar.classList.add('bg-zinc-950/95', 'backdrop-blur-md', 'border-red-600/40', 'shadow-2xl');
                navbar.classList.remove('bg-transparent', 'border-white/10');
            } else {
                navbar.classList.remove('bg-zinc-950/95', 'backdrop-blur-md', 'border-red-600/40', 'shadow-2xl');
                navbar.classList.add('bg-transparent', 'border-white/10');
            }
        }

        if (backToTop) {
            if (scrollTop > 500) {
                backToTop.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
                backToTop.classList.add('opacity-100', 'translate-y-0');
            } else {
                backToTop.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
                backToTop.classList.remove('opacity-100', 'translate-y-0');
            }
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    // 2. Smooth anchor scrolling with fixed navbar offset
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            if (!targetId || targetId === '#') return;
            const target = document.querySelector(targetId);
            if (!target) return;

            e.preventDefault();
            const navHeight = navbar ? navbar.offsetHeight : 80;
            const targetY = target.getBoundingClientRect().top + window.scrollY - navHeight;
            window.scrollTo({ top: targetY, behavior: 'smooth' });

            // Close mobile menu if open
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
            }
        });
    });

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 3. Mobile menu toggle
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // 4. Scroll-triggered reveal animations
    const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const revealObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = entry.target.getAttribute('data-delay');
                        if (delay) {
                            entry.target.style.transitionDelay = `${delay}ms`;
                        }
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );

        revealEls.forEach((el) => revealObserver.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 5. Animated number counters
    const counters = document.querySelectorAll('[data-counter]');
    if ('IntersectionObserver' in window && counters.length > 0) {
        const counterObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const target = parseInt(el.getAttribute('data-counter') || '0', 10);
                    const suffix = el.getAttribute('data-suffix') || '';
                    const duration = 1400;
                    const startTime = performance.now();

                    const step = (now) => {
                        const elapsed = now - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        const current = Math.floor(eased * target);
                        el.textContent = current.toLocaleString('id-ID') + suffix;
                        if (progress < 1) {
                            requestAnimationFrame(step);
                        } else {
                            el.textContent = target.toLocaleString('id-ID') + suffix;
                        }
                    };

                    requestAnimationFrame(step);
                    obs.unobserve(el);
                });
            },
            { threshold: 0.4 }
        );

        counters.forEach((c) => counterObserver.observe(c));
    }

    // 6. Interactive registration flow tabs
    const tabButtons = document.querySelectorAll('[data-step-tab]');
    const tabPanels = document.querySelectorAll('[data-step-panel]');

    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const stepId = btn.getAttribute('data-step-tab');

            tabButtons.forEach((b) => {
                const isActive = b.getAttribute('data-step-tab') === stepId;
                b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                if (isActive) {
                    b.classList.add('bg-red-600', 'text-white', 'border-red-500');
                    b.classList.remove('bg-zinc-900/80', 'text-zinc-400', 'border-zinc-800', 'hover:border-red-600/50');
                } else {
                    b.classList.remove('bg-red-600', 'text-white', 'border-red-500');
                    b.classList.add('bg-zinc-900/80', 'text-zinc-400', 'border-zinc-800', 'hover:border-red-600/50');
                }
            });

            tabPanels.forEach((panel) => {
                if (panel.getAttribute('data-step-panel') === stepId) {
                    panel.classList.remove('hidden');
                } else {
                    panel.classList.add('hidden');
                }
            });
        });
    });

    // 7. Interactive Match Center tabs (Bracket, Klasemen, Riwayat) + Mega Menu deep-link switch
    const matchTabButtons = document.querySelectorAll('[data-match-tab]');
    const matchTabPanels = document.querySelectorAll('[data-match-panel]');

    const activateMatchTab = (tabId) => {
        if (!tabId) return;
        matchTabButtons.forEach((b) => {
            const isActive = b.getAttribute('data-match-tab') === tabId;
            b.setAttribute('aria-selected', isActive ? 'true' : 'false');
            if (isActive) {
                b.classList.add('bg-red-600', 'text-white', 'border-red-500');
                b.classList.remove('bg-zinc-900/80', 'text-zinc-400', 'border-zinc-800', 'hover:border-red-600/50', 'hover:text-white');
            } else {
                b.classList.remove('bg-red-600', 'text-white', 'border-red-500');
                b.classList.add('bg-zinc-900/80', 'text-zinc-400', 'border-zinc-800', 'hover:border-red-600/50', 'hover:text-white');
            }
        });

        matchTabPanels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.getAttribute('data-match-panel') !== tabId);
        });
    };

    matchTabButtons.forEach((btn) => {
        btn.addEventListener('click', () => activateMatchTab(btn.getAttribute('data-match-tab')));
    });

    // Mega menu items that also switch a Match Center tab
    document.querySelectorAll('[data-open-match-tab]').forEach((link) => {
        link.addEventListener('click', () => {
            activateMatchTab(link.getAttribute('data-open-match-tab'));
            closeAllMegaMenus();
        });
    });

    // 7b. Interactive Desktop Mega Menu (hover + click + Escape to close)
    const megaTriggers = document.querySelectorAll('[data-mega-trigger]');
    const megaPanels = document.querySelectorAll('[data-mega-panel]');

    const closeAllMegaMenus = () => {
        megaPanels.forEach((p) => p.classList.add('hidden'));
        megaTriggers.forEach((t) => {
            t.setAttribute('aria-expanded', 'false');
            t.classList.remove('text-red-500');
        });
    };

    megaTriggers.forEach((trigger) => {
        const key = trigger.getAttribute('data-mega-trigger');
        const wrapper = trigger.closest('[data-mega-group]');
        const panel = document.querySelector(`[data-mega-panel="${key}"]`);
        if (!panel || !wrapper) return;

        let closeTimer = null;

        const openMenu = () => {
            clearTimeout(closeTimer);
            closeAllMegaMenus();
            panel.classList.remove('hidden');
            trigger.setAttribute('aria-expanded', 'true');
            trigger.classList.add('text-red-500');
        };

        const scheduleClose = () => {
            closeTimer = setTimeout(() => {
                panel.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.classList.remove('text-red-500');
            }, 140);
        };

        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            const isOpen = !panel.classList.contains('hidden');
            if (isOpen) {
                closeAllMegaMenus();
            } else {
                openMenu();
            }
        });

        wrapper.addEventListener('mouseenter', openMenu);
        wrapper.addEventListener('mouseleave', scheduleClose);
        panel.querySelectorAll('a').forEach((a) => a.addEventListener('click', closeAllMegaMenus));
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-mega-group]')) {
            closeAllMegaMenus();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllMegaMenus();
    });

    // 8. Interactive FAQ Accordion
    const faqTriggers = document.querySelectorAll('[data-faq-trigger]');
    faqTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const item = trigger.closest('.faq-item');
            if (!item) return;
            const isOpen = item.getAttribute('data-open') === 'true';

            document.querySelectorAll('.faq-item').forEach((other) => {
                other.setAttribute('data-open', 'false');
            });

            item.setAttribute('data-open', isOpen ? 'false' : 'true');
        });
    });

    // 8. Subtle 3D tilt interaction on sharp cards (desktop pointer devices)
    if (window.matchMedia('(pointer: fine)').matches) {
        document.querySelectorAll('[data-tilt]').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = `perspective(900px) rotateX(${(-y * 5).toFixed(2)}deg) rotateY(${(x * 5).toFixed(2)}deg) translateY(-4px)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateY(0px)';
            });
        });
    }
});
