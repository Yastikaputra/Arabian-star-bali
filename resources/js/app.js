document.addEventListener('DOMContentLoaded', () => {
    // 1. Scroll-reveal via IntersectionObserver
    const revealEls = document.querySelectorAll('[data-reveal]');
    if (revealEls.length > 0 && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.setAttribute('data-reveal', 'visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.setAttribute('data-reveal', 'visible'));
    }

    // 2. Transparent Header at top -> Solid White Header on Scroll (for Homepage)
    const siteHeader = document.getElementById('site-header');
    if (siteHeader && siteHeader.dataset.transparentHero === 'true') {
        const navLinks = siteHeader.querySelectorAll('[data-nav-link]');
        const brandTitle = siteHeader.querySelector('[data-brand-title]');
        const brandSub = siteHeader.querySelector('[data-brand-sub]');
        const headerTones = siteHeader.querySelectorAll('[data-header-tone]');
        const headerChevrons = siteHeader.querySelectorAll('[data-header-chevron]');
        const headerDivider = siteHeader.querySelector('[data-header-divider]');
        const headerWaLink = document.getElementById('header-wa-link');
        const menuToggle = document.getElementById('mobile-menu-toggle');

        const syncHeader = () => {
            const scrolled = window.scrollY > 36;
            if (scrolled) {
                siteHeader.classList.remove('bg-transparent', 'text-white');
                siteHeader.classList.add('bg-white/95', 'backdrop-blur-sm', 'shadow-sm', 'border-b', 'border-[#E8DFCE]', 'text-[#2B2418]');
                navLinks.forEach((link) => {
                    if (link.dataset.active === 'true') {
                        link.classList.remove('text-[#F3D88A]', 'border-[#E0B34E]');
                        link.classList.add('text-[#7A5406]', 'border-[#7A5406]');
                        return;
                    }
                    link.classList.remove('text-white', 'hover:text-[#F3D88A]');
                    link.classList.add('text-[#2B2418]', 'hover:text-[#7A5406]');
                });
                headerTones.forEach((el) => {
                    el.classList.remove('text-white', 'hover:text-[#F3D88A]');
                    el.classList.add('text-[#2B2418]', 'hover:text-[#7A5406]');
                });
                headerChevrons.forEach((el) => {
                    el.classList.remove('text-white/80');
                    el.classList.add('text-[#7A5406]');
                });
                if (headerDivider) {
                    headerDivider.classList.remove('bg-white/25');
                    headerDivider.classList.add('bg-[#E2D8C3]');
                }
                if (headerWaLink) {
                    headerWaLink.classList.remove('text-[#F3D88A]', 'hover:text-white');
                    headerWaLink.classList.add('text-[#7A5406]', 'hover:text-[#2B2418]');
                }
                if (brandTitle) {
                    brandTitle.classList.remove('text-[#F3D88A]');
                    brandTitle.classList.add('text-[#7A5406]');
                }
                if (brandSub) {
                    brandSub.classList.remove('text-[#F3D88A]');
                    brandSub.classList.add('text-[#8A6008]');
                }
                if (menuToggle) {
                    menuToggle.classList.remove('text-white', 'hover:text-[#F3D88A]');
                    menuToggle.classList.add('text-[#2B2418]', 'hover:text-[#7A5406]');
                }
            } else {
                siteHeader.classList.add('bg-transparent', 'text-white');
                siteHeader.classList.remove('bg-white/95', 'backdrop-blur-sm', 'shadow-sm', 'border-b', 'border-[#E8DFCE]', 'text-[#2B2418]');
                navLinks.forEach((link) => {
                    if (link.dataset.active === 'true') {
                        link.classList.add('text-[#F3D88A]', 'border-[#E0B34E]');
                        link.classList.remove('text-[#7A5406]', 'border-[#7A5406]');
                        return;
                    }
                    link.classList.add('text-white', 'hover:text-[#F3D88A]');
                    link.classList.remove('text-[#2B2418]', 'hover:text-[#7A5406]');
                });
                headerTones.forEach((el) => {
                    el.classList.add('text-white', 'hover:text-[#F3D88A]');
                    el.classList.remove('text-[#2B2418]', 'hover:text-[#7A5406]');
                });
                headerChevrons.forEach((el) => {
                    el.classList.add('text-white/80');
                    el.classList.remove('text-[#7A5406]');
                });
                if (headerDivider) {
                    headerDivider.classList.add('bg-white/25');
                    headerDivider.classList.remove('bg-[#E2D8C3]');
                }
                if (headerWaLink) {
                    headerWaLink.classList.add('text-[#F3D88A]', 'hover:text-white');
                    headerWaLink.classList.remove('text-[#7A5406]', 'hover:text-[#2B2418]');
                }
                if (brandTitle) {
                    brandTitle.classList.add('text-[#F3D88A]');
                    brandTitle.classList.remove('text-[#7A5406]');
                }
                if (brandSub) {
                    brandSub.classList.add('text-[#F3D88A]');
                    brandSub.classList.remove('text-[#8A6008]');
                }
                if (menuToggle) {
                    menuToggle.classList.add('text-white', 'hover:text-[#F3D88A]');
                    menuToggle.classList.remove('text-[#2B2418]', 'hover:text-[#7A5406]');
                }
            }
        };

        window.addEventListener('scroll', syncHeader, { passive: true });
        syncHeader();
    }

    // 3. Language & Currency Dropdown Toggles (Accessible + Outside click + Escape)
    const setupDropdown = (btnId, menuId, wrapperId) => {
        const btn = document.getElementById(btnId);
        const menu = document.getElementById(menuId);
        const wrapper = document.getElementById(wrapperId);
        if (!btn || !menu || !wrapper) return;

        const close = (restoreFocus = false) => {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
            if (restoreFocus) btn.focus();
        };

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !menu.classList.contains('hidden');
            if (isOpen) {
                close(false);
            } else {
                menu.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
            }
        });

        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) close(false);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
                close(true);
            }
        });
    };

    setupDropdown('lang-dropdown-btn', 'lang-dropdown-menu', 'lang-dropdown-wrapper');
    setupDropdown('currency-dropdown-btn', 'currency-dropdown-menu', 'currency-dropdown-wrapper');

    // Scroll-to-top button
    const scrollTopBtn = document.getElementById('scroll-to-top');
    if (scrollTopBtn) {
        const toggleScrollBtn = () => {
            if (window.scrollY > 360) {
                scrollTopBtn.classList.remove('hidden');
                scrollTopBtn.classList.add('inline-flex');
            } else {
                scrollTopBtn.classList.add('hidden');
                scrollTopBtn.classList.remove('inline-flex');
            }
        };
        window.addEventListener('scroll', toggleScrollBtn, { passive: true });
        toggleScrollBtn();
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        });
    }

    // 4. Mobile Navigation Drawer (Accessible + Escape + Focus return)
    const menuTrigger = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');
    const menuClose = document.getElementById('mobile-menu-close');
    const menuBackdrop = document.getElementById('mobile-menu-backdrop');

    const openDrawer = () => {
        if (!mobileDrawer || !menuTrigger) return;
        mobileDrawer.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        menuTrigger.setAttribute('aria-expanded', 'true');
        if (menuClose) menuClose.focus();
    };

    const closeDrawer = () => {
        if (!mobileDrawer || !menuTrigger) return;
        mobileDrawer.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        menuTrigger.setAttribute('aria-expanded', 'false');
        menuTrigger.focus();
    };

    if (menuTrigger && mobileDrawer) {
        menuTrigger.addEventListener('click', openDrawer);
        if (menuClose) menuClose.addEventListener('click', closeDrawer);
        if (menuBackdrop) menuBackdrop.addEventListener('click', closeDrawer);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !mobileDrawer.classList.contains('hidden')) {
                closeDrawer();
            }
        });
    }

    // 4. WhatsApp Conversion Tracking
    window.trackWhatsAppConversion = (label, item = '') => {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'whatsapp_booking',
            booking_context: label,
            booking_item: item,
        });
        if (typeof window.gtag === 'function') {
            window.gtag('event', 'whatsapp_booking', {
                event_category: 'Booking',
                event_label: label + (item ? ': ' + item : ''),
            });
        }
    };

    document.querySelectorAll('[data-wa-track]').forEach((el) => {
        el.addEventListener('click', () => {
            const label = el.getAttribute('data-wa-track') || 'general';
            const item = el.getAttribute('data-wa-item') || '';
            window.trackWhatsAppConversion(label, item);
        });
    });

    // 5. Accessible Gallery Lightbox
    const lightbox = document.getElementById('gallery-lightbox');
    const galleryCards = Array.from(document.querySelectorAll('[data-lightbox-trigger]'));
    if (lightbox && galleryCards.length > 0) {
        const lbImg = document.getElementById('lightbox-image');
        const lbTitle = document.getElementById('lightbox-title');
        const lbCaption = document.getElementById('lightbox-caption');
        const lbClose = document.getElementById('lightbox-close');
        const lbPrev = document.getElementById('lightbox-prev');
        const lbNext = document.getElementById('lightbox-next');
        let currentIndex = 0;
        let lastFocused = null;

        const renderLightbox = (index) => {
            currentIndex = (index + galleryCards.length) % galleryCards.length;
            const trigger = galleryCards[currentIndex];
            lbImg.src = trigger.getAttribute('data-src') || '';
            lbImg.alt = trigger.getAttribute('data-title') || '';
            lbTitle.textContent = trigger.getAttribute('data-title') || '';
            lbCaption.textContent = trigger.getAttribute('data-caption') || '';
        };

        const openLightbox = (index) => {
            lastFocused = document.activeElement;
            renderLightbox(index);
            lightbox.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            if (lbClose) lbClose.focus();
        };

        const closeLightbox = () => {
            lightbox.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            if (lastFocused) lastFocused.focus();
        };

        galleryCards.forEach((btn, idx) => {
            btn.addEventListener('click', () => openLightbox(idx));
        });

        if (lbClose) lbClose.addEventListener('click', closeLightbox);
        if (lbPrev) lbPrev.addEventListener('click', () => renderLightbox(currentIndex - 1));
        if (lbNext) lbNext.addEventListener('click', () => renderLightbox(currentIndex + 1));

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (lightbox.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') renderLightbox(currentIndex - 1);
            if (e.key === 'ArrowRight') renderLightbox(currentIndex + 1);
        });
    }
});
