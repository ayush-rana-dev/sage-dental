/**
 * ============================================================
 * COMPLETE MENU ACCESSIBILITY FIX
 * ============================================================
 * Disclosure navigation: links navigate, buttons show/hide
 * Step 1: Place disclosure buttons after each parent link
 * Step 2: Buttons - Enter/Space = Toggle ONLY
 * Step 3: Links - Enter/Space = Navigate ONLY
 * Step 4: Arrow navigation inside submenus
 * Step 5: Close on Escape, Tab, Click outside
 * ============================================================
 */

(function () {
    'use strict';

    // ============================================================
    // STEP 1: INITIALIZE
    // ============================================================
    function initAccessibility() {
        ensureDisclosureStructure();
        fixIcons();
        fixLinks();
        fixSubmenuNavigation();
        setupGlobalListeners();
        console.log('✅ Menu accessibility initialized');
    }

    function getDisclosureButton(parentItem) {
        if (!parentItem) return null;
        return parentItem.querySelector(':scope > .icon, :scope > .sub-menu-icon, :scope > button.submenu-disclosure');
    }

    function disclosureLabelFor(link) {
        if (!link) return 'Submenu';
        const clone = link.cloneNode(true);
        clone.querySelectorAll('.icon, .sub-menu-icon, svg, img').forEach(function(node) {
            node.remove();
        });
        const text = (clone.textContent || '').replace(/\s+/g, ' ').trim();
        return (text || 'Menu') + ' submenu';
    }

    function ensureDisclosureStructure() {
        const nav = document.querySelector('header nav.navbar, header #site-navigation');
        if (nav && !nav.getAttribute('aria-label') && !nav.getAttribute('aria-labelledby')) {
            nav.setAttribute('aria-label', 'Primary Navigation');
        }

        document.querySelectorAll('header nav .menu-item-has-children').forEach(function(li) {
            const link = li.querySelector(':scope > a');
            const submenu = li.querySelector(':scope > ul.sub-menu');
            if (!link || !submenu) return;

            link.querySelectorAll('.icon, .sub-menu-icon').forEach(function(ctrl) {
                li.insertBefore(ctrl, submenu);
            });

            const nested = !!(li.parentElement && li.parentElement.closest('ul.sub-menu'));
            let button = li.querySelector(':scope > .icon, :scope > .sub-menu-icon');

            if (!button) {
                button = document.createElement('span');
                button.className = nested ? 'sub-menu-icon' : 'icon';
                button.innerHTML = '<span></span><span></span>';
                li.insertBefore(button, submenu);
            }

            li.querySelectorAll(':scope > .menu-toggle-icon').forEach(function(extra) {
                extra.remove();
            });

            link.removeAttribute('aria-expanded');
            link.removeAttribute('aria-haspopup');
            link.removeAttribute('aria-controls');
        });
    }

    // ============================================================
    // STEP 2: FIX ICONS - Enter/Space = Toggle ONLY
    // ============================================================
    function fixIcons() {
        document.querySelectorAll('.menu-item-has-children .icon, .menu-item-has-children .sub-menu-icon').forEach(function(icon) {
            // Skip if already fixed
            if (icon.dataset.iconFixed === 'true') return;
            icon.dataset.iconFixed = 'true';

            // Make focusable
            icon.setAttribute('tabindex', '0');
            icon.setAttribute('role', 'button');
            icon.style.cursor = 'pointer';

            // Get parent and submenu
            const parent = icon.closest('.menu-item-has-children');
            if (!parent) return;

            const submenu = parent.querySelector(':scope > ul.sub-menu');
            if (!submenu) return;

            // Keep the disclosure control after the link, never inside it
            if (icon.parentElement && icon.parentElement.closest('a')) {
                const owner = icon.closest('.menu-item-has-children');
                const submenuEl = owner ? owner.querySelector(':scope > ul.sub-menu') : null;
                if (owner && submenuEl) owner.insertBefore(icon, submenuEl);
            }

            // Set ARIA attributes. The label stays the same when expanded.
            const link = parent.querySelector(':scope > a');
            icon.setAttribute('aria-label', disclosureLabelFor(link));

            if (!submenu.id) {
                submenu.id = 'submenu-' + Date.now() + '-' + Math.random().toString(36).substr(2, 4);
            }
            icon.setAttribute('aria-controls', submenu.id);

            // Set initial expanded state from the visible submenu, not only the .open class
            icon.setAttribute('aria-expanded', isSubmenuOpen(parent, submenu) ? 'true' : 'false');

            // --- EVENT: KEYDOWN on icon ---
            icon.addEventListener('keydown', function(e) {
                // Enter or Space = Toggle ONLY (NO redirect)
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    toggleSubmenu(this);
                    return false;
                }

                // Escape = Close this submenu only if open (otherwise let it bubble to parent)
                if (e.key === 'Escape') {
                    const parentEl = this.closest('.menu-item-has-children');
                    if (parentEl && (parentEl.classList.contains('open') || parentEl.classList.contains('menu-active'))) {
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        toggleSubmenu(this, false);
                    }
                }
            }, true); // Capture phase

            // --- EVENT: CLICK on icon ---
            icon.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                toggleSubmenu(this);
            });
        });
    }

    // ============================================================
    // STEP 3: FIX LINKS - links navigate and never toggle
    // ============================================================
    function fixLinks() {
        document.querySelectorAll('.menu-item-has-children > a').forEach(function(link) {
            if (link.dataset.linkFixed === 'true') return;
            link.dataset.linkFixed = 'true';

            link.removeAttribute('aria-expanded');
            link.removeAttribute('aria-haspopup');
            link.removeAttribute('aria-controls');

            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (!href || href === '#' || href.indexOf('javascript:') === 0) {
                    e.preventDefault();
                }
            });
        });
    }

    // ============================================================
    // STEP 4: FIX SUBMENU NAVIGATION - Arrow keys only
    // ============================================================
    function fixSubmenuNavigation() {
        document.querySelectorAll('.sub-menu').forEach(function(submenu) {
            submenu.querySelectorAll('a, button, [tabindex="0"]').forEach(function(item) {
                // Skip if already fixed
                if (item.dataset.arrowNav === 'true') return;
                item.dataset.arrowNav = 'true';

                item.addEventListener('keydown', function(e) {
                    const parentSubmenu = this.closest('.sub-menu');
                    if (!parentSubmenu) return;

                    // Visible focusable items in this submenu ONLY
                    const items = Array.from(parentSubmenu.querySelectorAll('a, button, [tabindex="0"]')).filter(function(el) {
                        const st = window.getComputedStyle(el);
                        const r = el.getBoundingClientRect();
                        return st.display !== 'none' && st.visibility !== 'hidden' && r.width > 0 && r.height > 0;
                    });
                    if (!items.length) return;
                    const currentIndex = items.indexOf(this);
                    if (currentIndex === -1) return;

                    // --- Arrow Down ---
                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        e.stopPropagation();

                        if (currentIndex < items.length - 1) {
                            items[currentIndex + 1].focus();
                        } else {
                            items[0].focus();
                        }
                    }

                    // --- Arrow Up ---
                    if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        e.stopPropagation();

                        if (currentIndex > 0) {
                            items[currentIndex - 1].focus();
                        } else {
                            const parentItem = parentSubmenu.closest('.menu-item-has-children');
                            const parentLink = parentItem ? parentItem.querySelector(':scope > a') : null;
                            if (parentLink) {
                                parentLink.focus();
                            } else {
                                items[items.length - 1].focus();
                            }
                        }
                    }

                    // --- Escape ---
                    if (e.key === 'Escape') {
                        const openItem = this.closest('.menu-item-has-children.open, .menu-item-has-children.menu-active');
                        if (openItem) {
                            e.preventDefault();
                            e.stopPropagation();
                            const icon = getDisclosureButton(openItem);
                            if (icon) toggleSubmenu(icon, false);
                        }
                    }

                    // --- Home ---
                    if (e.key === 'Home') {
                        e.preventDefault();
                        items[0].focus();
                    }

                    // --- End ---
                    if (e.key === 'End') {
                        e.preventDefault();
                        items[items.length - 1].focus();
                    }
                });
            });
        });
    }

    // ============================================================
    // STEP 5: TOGGLE SUBMENU
    // ============================================================
    function isSubmenuOpen(parentItem, submenu) {
        if (!parentItem || !submenu) return false;
        if (parentItem.classList.contains('open') || parentItem.classList.contains('menu-active') || parentItem.classList.contains('submenu-open')) {
            return true;
        }
        const button = getDisclosureButton(parentItem);
        if (button && button.getAttribute('aria-expanded') === 'true') {
            return true;
        }
        if (window.matchMedia('(max-width: 991px)').matches) {
            const style = window.getComputedStyle(submenu);
            return style.display !== 'none' && style.visibility !== 'hidden' && parseFloat(style.opacity) > 0 && parseFloat(style.height) > 0;
        }
        return false;
    }

    function syncNestedExpandedState(parentItem) {
        if (!parentItem) return;
        parentItem.querySelectorAll(':scope > ul.sub-menu > li.menu-item-has-children').forEach(function(child) {
            const childSub = child.querySelector(':scope > ul.sub-menu');
            const childIcon = child.querySelector(':scope > .sub-menu-icon, :scope > .icon');
            if (!childSub || !childIcon) return;
            childIcon.setAttribute('aria-expanded', isSubmenuOpen(child, childSub) ? 'true' : 'false');
        });
    }

    function closeMenuItem(item) {
        if (!item) return;
        item.querySelectorAll('.menu-item-has-children.open, .menu-item-has-children.menu-active, .menu-item-has-children.a11y-kb-open').forEach(closeMenuItem);
        item.classList.remove('open', 'active', 'menu-active', 'a11y-kb-open', 'submenu-open');
        const sub = item.querySelector(':scope > ul.sub-menu');
        if (sub) {
            sub.style.display = '';
            sub.style.visibility = '';
            sub.style.opacity = '';
            sub.style.height = '';
            sub.style.maxHeight = '';
            sub.style.clipPath = '';
        }
        const btn = getDisclosureButton(item);
        if (btn) btn.setAttribute('aria-expanded', 'false');
    }

    function toggleSubmenu(trigger, forceOpen) {
        const parentItem = trigger.closest('.menu-item-has-children');
        if (!parentItem) return;

        const submenu = parentItem.querySelector(':scope > ul.sub-menu');
        if (!submenu) return;

        const isOpen = isSubmenuOpen(parentItem, submenu);
        const shouldOpen = forceOpen !== undefined ? forceOpen : !isOpen;

        if (shouldOpen) {
            // Close other menus at same level (siblings only)
            document.querySelectorAll('.menu-item-has-children.open').forEach(function(item) {
                if (item !== parentItem && !item.contains(parentItem)) {
                    closeMenuItem(item);
                }
            });

            // Open this one
            setHeaderOffset();
            parentItem.classList.add('open', 'active', 'menu-active', 'a11y-kb-open');
            submenu.style.display = 'block';
            submenu.style.visibility = 'visible';
            submenu.style.opacity = '1';
            submenu.style.maxHeight = 'none';
            submenu.style.height = 'auto';
            submenu.style.clipPath = 'none';

            trigger.setAttribute('aria-expanded', 'true');
            syncNestedExpandedState(parentItem);

            if (window.innerWidth >= 992 && submenu.closest('ul.sub-menu')) {
                setTimeout(function() {
                    submenu.scrollIntoView({ block: 'nearest' });
                }, 20);
            }

            // Focus first item in submenu
            const firstItem = submenu.querySelector('a, button, [tabindex="0"]');
            if (firstItem) {
                setTimeout(function() {
                    firstItem.focus();
                }, 100);
            }
        } else {
            // Close
            closeMenuItem(parentItem);
            setTimeout(function() {
                trigger.focus();
            }, 50);
        }
    }

    // ============================================================
    // STEP 6: CLOSE ALL SUBMENUS
    // ============================================================
    function closeAllSubmenus() {
        document.querySelectorAll('.menu-item-has-children.open').forEach(closeMenuItem);
    }

    // ============================================================
    // STEP 7: GLOBAL LISTENERS
    // ============================================================
    function setupGlobalListeners() {
        // --- Click outside ---
        document.addEventListener('click', function(e) {
            const target = e.target;
            const isInsideMenu = target.closest('.menu-item-has-children') ||
                               target.closest('.navbar-nav') ||
                               target.closest('.nav_links') ||
                               target.closest('.navbar');

            if (!isInsideMenu) {
                closeAllSubmenus();
            }
        }, true);

        // --- Escape key ---
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const openMenus = document.querySelectorAll('.menu-item-has-children.open');
                if (openMenus.length > 0) {
                    const openButton = document.querySelector('.menu-item-has-children.open > .icon, .menu-item-has-children.open > .sub-menu-icon, .menu-item-has-children.menu-active > .icon, .menu-item-has-children.menu-active > .sub-menu-icon');
                    closeAllSubmenus();
                    if (openButton) openButton.focus();
                }
            }
        });

        // --- Tab key ---
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Tab') {
                setTimeout(function() {
                    const active = document.activeElement;
                    document.querySelectorAll('.menu-item-has-children.open').forEach(function(item) {
                        if (!active || !item.contains(active)) {
                            closeMenuItem(item);
                        }
                    });
                }, 10);
            }
        });

        // --- Window blur ---
        window.addEventListener('blur', function() {
            if (window.innerWidth > 991) {
                closeAllSubmenus();
            }
        });

        window.addEventListener('resize', setHeaderOffset);
        window.addEventListener('orientationchange', setHeaderOffset);
    }

    let headerObserver = null;

    function setHeaderOffset() {
        const header = document.querySelector('header.main-new-header');
        if (!header) return;
        const rect = header.getBoundingClientRect();
        const topFixed = window.getComputedStyle(header).position === 'fixed';
        const offset = topFixed ? Math.ceil(Math.max(rect.height, rect.bottom)) : Math.ceil(rect.height);
        document.documentElement.style.setProperty('--sage-header-offset', offset + 'px');
        if (!headerObserver && typeof ResizeObserver !== 'undefined') {
            headerObserver = new ResizeObserver(setHeaderOffset);
            headerObserver.observe(header);
            const nav = header.querySelector('nav.navbar');
            if (nav) headerObserver.observe(nav);
        }
    }

    // ============================================================
    // RAMP #100185: Mark Join Now section icons decorative (WCAG 1.1.1)
    // ============================================================
    function fixJoinNowDecorativeImages() {
        document.querySelectorAll('.join_now-main .row_main .icon img').forEach(function(img) {
            img.setAttribute('alt', '');
            img.setAttribute('aria-hidden', 'true');
        });
        document.querySelectorAll('.join_now-main .row_main .icon svg, .join_now-main .card_main .icon_right svg').forEach(function(svg) {
            svg.setAttribute('aria-hidden', 'true');
            svg.removeAttribute('role');
            svg.removeAttribute('aria-label');
        });
    }

    // ============================================================
    // RAMP #100190: Ensure Spanish /espanol/ main content carries lang="es" (WCAG 3.1.2)
    // ============================================================
    function fixEspanolLanguage() {
        const htmlLang = (document.documentElement.getAttribute('lang') || '').toLowerCase();
        if (!/\/espanol(\/|$)/i.test(window.location.pathname) || htmlLang.indexOf('es') === 0) return;

        document.querySelectorAll(
            '#main-content, section.espanol_gray_slider, section.espanol_banner_main, div.espanol_counter, ' +
            'section.espanol_third, section.espanol_slider, section.espanol_second, section.about-faq-section, ' +
            'section.sage-cta-section-main'
        ).forEach(function(el) {
            if (!el.getAttribute('lang')) el.setAttribute('lang', 'es');
        });

        document.querySelectorAll(
            '.main-footer .col_div.col_1 p, .main-footer h2, .main-footer h3, .main-footer h4, .main-footer .cta-btn, ' +
            '.main-footer .copy-right p, .main-footer .col_div.col_4 .contact-item'
        ).forEach(function(el) {
            const txt = (el.textContent || '').trim();
            if (/(En Sage Dental|Enlaces|Ponte en contacto|Mantente conectado|RESERVA TU CITA|Todos los derechos|Ll[áa]manos|Correo electr[óo]nico)/i.test(txt)) {
                el.setAttribute('lang', 'es');
            }
        });

        document.querySelectorAll('.main-footer a').forEach(function(a) {
            const txt = (a.textContent || '').trim();
            if (/^(Inicio|Servicios|Sobre nosotros|Asequibilidad|Nuestras ubicaciones|Recursos|Ni[ñn]os|Carreras|Transiciones|Pagar mi factura|Leer descargos de responsabilidad|Accesibilidad del sitio web|Solicitud de registros|Pol[íi]tica de cookies|Pol[íi]tica de privacidad|T[ée]rminos de servicio|Pol[íi]tica de cancelaci[óo]n|Pr[áa]cticas|Aviso de privacidad|Preferencias de cookies|¡?RESERVA TU CITA HOY MISMO!?)/i.test(txt)) {
                a.setAttribute('lang', 'es');
            }
        });
    }

    // ============================================================
    // RAMP #100194: Stop infinite SMIL phone & animated globe icons (WCAG 2.2.2)
    // ============================================================
    function stopInfinitePhoneAnimations() {
        document.querySelectorAll(
            'header svg animate, header svg animateTransform, header svg animateMotion, header svg set, ' +
            'footer svg animate, footer svg animateTransform, footer svg animateMotion, footer svg set, ' +
            '.weston-hours_sec svg animate, .weston-hours_sec svg animateTransform, .weston-hours_sec svg animateMotion, .weston-hours_sec svg set, ' +
            '.cta-buttons.with_icons svg animate, .cta-buttons.with_icons svg animateTransform, .cta-buttons.with_icons svg animateMotion, .cta-buttons.with_icons svg set'
        ).forEach(function(anim) {
            const repeat = (anim.getAttribute('repeatCount') || '').toLowerCase();
            if (!repeat || repeat === 'indefinite' || parseFloat(repeat) > 3) {
                anim.remove();
            }
        });

        document.querySelectorAll('header .language-switcher .language-icon img').forEach(function(img) {
            const src = (img.getAttribute('src') || '').toLowerCase();
            if (src.indexOf('.gif') !== -1 || src.indexOf('global') !== -1) {
                const svgNS = 'http://www.w3.org/2000/svg';
                const svg = document.createElementNS(svgNS, 'svg');
                svg.setAttribute('width', '26');
                svg.setAttribute('height', '26');
                svg.setAttribute('viewBox', '0 0 24 24');
                svg.setAttribute('fill', 'none');
                svg.setAttribute('aria-hidden', 'true');
                svg.setAttribute('focusable', 'false');
                svg.innerHTML =
                    '<circle cx="12" cy="12" r="9.5" stroke="#1C689C" stroke-width="1.6"></circle>' +
                    '<ellipse cx="12" cy="12" rx="4.2" ry="9.5" stroke="#1C689C" stroke-width="1.6"></ellipse>' +
                    '<path d="M2.8 9.2H21.2M2.8 14.8H21.2" stroke="#1C689C" stroke-width="1.6" stroke-linecap="round"></path>';
                img.replaceWith(svg);
            }
        });

        document.querySelectorAll('header .language-switcher .arrow svg').forEach(function(arrowSvg) {
            arrowSvg.setAttribute('aria-hidden', 'true');
            arrowSvg.setAttribute('focusable', 'false');
        });
    }

    // ============================================================
    // STEP 8: IFRAME TITLES
    // Third-party chat widgets inject iframes after load. Give every
    // untitled iframe a unique, descriptive title.
    // ============================================================
    function isSpanishPage() {
        const lang = (document.documentElement.lang || '').toLowerCase();
        return lang.indexOf('es') === 0 || /\/es(\/|$)/.test(window.location.pathname);
    }

    function iframeContext(iframe) {
        const parent = iframe.parentElement;
        return [
            iframe.getAttribute('src') || '',
            iframe.id || '',
            iframe.name || '',
            (iframe.className || '').toString(),
            parent ? (parent.id || '') : '',
            parent ? (parent.className || '').toString() : ''
        ].join(' ').toLowerCase();
    }

    function describeUntitledIframe(iframe) {
        const spanish = isSpanishPage();
        const context = iframeContext(iframe);
        const parentId = iframe.parentElement ? (iframe.parentElement.id || '') : '';
        const inPodium = !!(iframe.closest('#podium-website-widget, #podium-google-recaptcha-v3-element, [id*="podium"], [class*="podium"]'));
        const hidden = iframe.style.display === 'none' || iframe.getAttribute('aria-hidden') === 'true';
        const src = iframe.getAttribute('src') || '';

        if (parentId === 'podium-google-recaptcha-v3-element' || (inPodium && (context.indexOf('recaptcha') !== -1 || (!src && hidden)))) {
            return spanish ? 'reCAPTCHA del chat de Podium' : 'Podium chat reCAPTCHA';
        }
        if (inPodium || context.indexOf('podium') !== -1 || context.indexOf('webchat') !== -1 || context.indexOf('chat') !== -1) {
            return spanish ? 'Chat de Sage Dental' : 'Sage Dental chat';
        }
        if (context.indexOf('recaptcha') !== -1) {
            return 'reCAPTCHA';
        }
        if (context.indexOf('youtube') !== -1) {
            return spanish ? 'Reproductor de video de YouTube' : 'YouTube video player';
        }
        if (context.indexOf('vimeo') !== -1) {
            return spanish ? 'Reproductor de video de Vimeo' : 'Vimeo video player';
        }
        if (context.indexOf('google.com/maps') !== -1 || context.indexOf('maps.google') !== -1) {
            return spanish ? 'Mapa de ubicacion de Sage Dental' : 'Sage Dental location map';
        }
        if (context.indexOf('icims') !== -1) {
            return spanish ? 'Ofertas de empleo de Sage Dental' : 'Sage Dental job listings';
        }
        return spanish ? 'Contenido incrustado' : 'Embedded content';
    }

    function uniqueIframeTitle(baseTitle, iframe) {
        const used = [];
        document.querySelectorAll('iframe').forEach(function(other) {
            if (other === iframe) return;
            const title = (other.getAttribute('title') || '').trim().toLowerCase();
            if (title) used.push(title);
        });
        if (used.indexOf(baseTitle.toLowerCase()) === -1) return baseTitle;
        let n = 2;
        while (used.indexOf((baseTitle + ' ' + n).toLowerCase()) !== -1) n += 1;
        return baseTitle + ' ' + n;
    }

    function fixIframeTitles() {
        document.querySelectorAll('iframe').forEach(function(iframe) {
            const current = (iframe.getAttribute('title') || '').trim();
            if (current) return;
            iframe.setAttribute('title', uniqueIframeTitle(describeUntitledIframe(iframe), iframe));
        });
    }

    // ============================================================
    // LEAVE-SITE MODAL (#sagePopup): Disable auto-redirect timer
    // and ensure proper dialog focus management
    // ============================================================
    let leaveSiteClickBound = false;
    let lastPopupTrigger = null;

    function getModalFocusables(modalEl) {
        return Array.from(modalEl.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )).filter(function(el) {
            const style = window.getComputedStyle(el);
            return style.display !== 'none' && style.visibility !== 'hidden' && el.getClientRects().length > 0;
        });
    }

    function resolvePopupSite(link) {
        const clone = link.cloneNode(true);
        clone.querySelectorAll('svg, img').forEach(function(node) { node.remove(); });
        const text = (clone.textContent || '').replace(/\s+/g, ' ').trim();
        const attr = (link.getAttribute('data-website-name') || '').trim();
        const href = (link.getAttribute('href') || '').toLowerCase();

        if (text === 'Espanol' || attr === 'Sage Dental Espanol') return 'Espanol';
        if (text === 'Careers' || /careers/i.test(attr) || href.indexOf('sage-careers') !== -1) return 'Careers';
        if (text === 'Transitions' || /transitions/i.test(attr) || href.indexOf('/transitions') !== -1) return 'Transitions';
        if (text === 'Kids' || /kids/i.test(attr) || href.indexOf('/kids') !== -1) return 'Kids';
        return text;
    }

    function openAccessibleLeavePopup(link) {
        const site = resolvePopupSite(link);
        const url = link.href;

        if (site === 'Espanol') {
            window.location.href = url;
            return;
        }

        const sites = {
            Careers: 'Sage Dental Careers',
            Transitions: 'Sage Dental Transitions',
            Kids: 'Sage Dental Kids'
        };
        const siteTitle = sites[site];
        const modalEl = document.getElementById('sagePopup');
        const titleEl = document.getElementById('sagePopupLabel');
        const bodyEl = document.getElementById('sagePopupBody');
        const continueBtn = document.getElementById('continueBtn');

        if (!siteTitle || !modalEl || !titleEl || !bodyEl || !continueBtn || typeof bootstrap === 'undefined' || !bootstrap.Modal) {
            window.open(url, '_blank', 'noopener,noreferrer');
            return;
        }

        fixLeaveSiteModal();
        lastPopupTrigger = link;
        titleEl.textContent = siteTitle;
        bodyEl.innerHTML = '';

        const msgP = document.createElement('p');
        msgP.className = 'mb-0';
        msgP.textContent = 'You are leaving the Sage Dental website regarding the patient experience to visit the ' +
            siteTitle + ' site. If you are looking for information about our practices, procedures, or the patient experience, ' +
            'please click "Cancel" below. Otherwise, click "Continue" to open the ' + siteTitle + ' site in a new tab.';
        bodyEl.appendChild(msgP);

        continueBtn.href = url;
        continueBtn.setAttribute('rel', 'noopener noreferrer');

        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show(link);
    }

    function fixLeaveSiteModal() {
        if (!leaveSiteClickBound) {
            leaveSiteClickBound = true;
            document.addEventListener('click', function(e) {
                const link = e.target.closest('.popup-link a, #menu-item-41780 a, #menu-item-41781 a');
                if (!link) return;
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                openAccessibleLeavePopup(link);
            }, true);
        }

        const modalEl = document.getElementById('sagePopup');
        if (!modalEl || modalEl.dataset.timeLimitFixed === 'true') return;
        modalEl.dataset.timeLimitFixed = 'true';

        modalEl.setAttribute('tabindex', '-1');
        modalEl.setAttribute('role', 'dialog');
        modalEl.setAttribute('aria-modal', 'true');
        modalEl.setAttribute('aria-describedby', 'sagePopupBody');

        let modalClosing = false;

        modalEl.addEventListener('show.bs.modal', function(e) {
            modalClosing = false;
            if (!lastPopupTrigger && e.relatedTarget && typeof e.relatedTarget.focus === 'function') {
                lastPopupTrigger = e.relatedTarget;
            }
        });

        modalEl.addEventListener('shown.bs.modal', function() {
            const focusables = getModalFocusables(modalEl);
            const target = focusables[0] || modalEl;
            if (!modalEl.contains(document.activeElement) || document.activeElement === modalEl) {
                target.focus();
            }
        });

        modalEl.addEventListener('hide.bs.modal', function() {
            modalClosing = true;
            if (modalEl.contains(document.activeElement) && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
        });

        modalEl.addEventListener('hidden.bs.modal', function() {
            modalClosing = false;
            const trigger = lastPopupTrigger;
            lastPopupTrigger = null;
            if (trigger && document.contains(trigger)) {
                trigger.focus();
                setTimeout(function() {
                    if (document.contains(trigger) && document.activeElement !== trigger) {
                        trigger.focus();
                    }
                }, 0);
            }
        });

        document.addEventListener('keydown', function(e) {
            if (!modalEl.classList.contains('show')) return;

            if (e.key === 'Escape') {
                e.preventDefault();
                e.stopPropagation();
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    modal.hide();
                }
                return;
            }

            if (e.key !== 'Tab') return;
            const focusables = getModalFocusables(modalEl);
            if (!focusables.length) {
                e.preventDefault();
                modalEl.focus();
                return;
            }

            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            const active = document.activeElement;

            if (!modalEl.contains(active)) {
                e.preventDefault();
                (e.shiftKey ? last : first).focus();
            } else if (e.shiftKey && (active === first || active === modalEl)) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && active === last) {
                e.preventDefault();
                first.focus();
            }
        }, true);

        document.addEventListener('focusin', function(e) {
            if (modalClosing || !modalEl.classList.contains('show')) return;
            if (!modalEl.contains(e.target)) {
                const focusables = getModalFocusables(modalEl);
                (focusables[0] || modalEl).focus();
            }
        }, true);

        const continueBtn = document.getElementById('continueBtn');
        if (continueBtn) {
            continueBtn.addEventListener('click', function() {
                if (typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) setTimeout(function() { modal.hide(); }, 100);
            });
        }
    }

    let bookNowSyncing = false;

    function addBookNowAutocomplete() {
        const map = {
            first_name: 'given-name',
            last_name: 'family-name',
            email: 'email',
            phone: 'tel-national',
            dob: 'bday',
            zip: 'postal-code',
            guarantor_first_name: 'given-name',
            guarantor_last_name: 'family-name',
            guarantor_email: 'email',
            guarantor_phone: 'tel-national',
            guarantor_dob: 'bday',
            guarantor_zip: 'postal-code'
        };
        Object.keys(map).forEach(function(id) {
            const el = document.getElementById(id);
            if (el && el.getAttribute('autocomplete') !== map[id]) {
                el.setAttribute('autocomplete', map[id]);
            }
        });
    }

    function addBookNowRequiredStates() {
        const guarantorForm = document.getElementById('guarantor-form');
        if (guarantorForm) {
            const gConsent = guarantorForm.querySelector('#consent');
            if (gConsent) {
                gConsent.id = 'guarantor_consent';
                const gLabel = guarantorForm.querySelector('label[for="consent"]');
                if (gLabel) gLabel.setAttribute('for', 'guarantor_consent');
            }
        }

        const setReq = function(el, isRequired) {
            if (!el) return;
            if (el.getAttribute('aria-required') !== 'true') {
                el.setAttribute('aria-required', 'true');
            }
            if (isRequired && !el.hasAttribute('required')) {
                el.setAttribute('required', '');
            } else if (!isRequired && el.hasAttribute('required')) {
                el.removeAttribute('required');
            }
        };

        ['first_name', 'last_name', 'email', 'phone', 'dob', 'zip', 'consent'].forEach(function(id) {
            setReq(document.getElementById(id), true);
        });

        const guarantorVisible = !!(guarantorForm && window.getComputedStyle(guarantorForm).display !== 'none');
        [
            'guarantor_first_name',
            'guarantor_last_name',
            'guarantor_email',
            'guarantor_phone',
            'guarantor_dob',
            'guarantor_zip',
            'guarantor_consent'
        ].forEach(function(id) {
            setReq(document.getElementById(id), guarantorVisible);
        });

        ['clinic-select', 'selected-date', 'service-select', 'provider-select'].forEach(function(id) {
            setReq(document.getElementById(id), true);
        });

        const customDateInput = document.querySelector('#sage-form input.custom-date-display');
        const dateWrapper = document.getElementById('date-input-wrapper');
        if (dateWrapper && !customDateInput && dateWrapper.getAttribute('aria-required') !== 'true') {
            dateWrapper.setAttribute('aria-required', 'true');
        }
        setReq(customDateInput, true);
    }

    function fixBookNowDecorativeImages() {
        document.querySelectorAll('.book-an-appointmen-new .img-wrap-appointment img, #sage-form #loading img').forEach(function(img) {
            if (img.getAttribute('alt') !== '') img.setAttribute('alt', '');
            if (img.getAttribute('aria-hidden') !== 'true') img.setAttribute('aria-hidden', 'true');
        });
        document.querySelectorAll('#sage-form svg:not([role="img"])').forEach(function(svg) {
            if (svg.getAttribute('aria-hidden') !== 'true') svg.setAttribute('aria-hidden', 'true');
            if (svg.getAttribute('focusable') !== 'false') svg.setAttribute('focusable', 'false');
        });
    }

    function fixBookNowCalendarResponsive() {
        const openCalBtn = document.getElementById('open-calendar');
        if (openCalBtn) {
            if (openCalBtn.getAttribute('role') !== 'button') openCalBtn.setAttribute('role', 'button');
            if (openCalBtn.getAttribute('tabindex') !== '0') openCalBtn.setAttribute('tabindex', '0');
            if (!openCalBtn.getAttribute('aria-label')) openCalBtn.setAttribute('aria-label', 'Jump to appointment calendar');
            if (openCalBtn.dataset.kbCalFixed !== 'true') {
                openCalBtn.dataset.kbCalFixed = 'true';
                openCalBtn.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        const calSection = document.querySelector('#sage-form .calendar-section');
                        if (window.innerWidth < 992) {
                            if (calSection && !calSection.classList.contains('show-calendar')) {
                                openCalBtn.click();
                            }
                        } else if (calSection) {
                            calSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                        setTimeout(function() {
                            const fcBtn = document.querySelector('#fc-calendar button, #fc-calendar a.fc-daygrid-day-number');
                            if (fcBtn) fcBtn.focus();
                        }, 120);
                    }
                });
            }
        }

        const step2 = document.getElementById('step-2');
        if (step2) {
            const visible = window.getComputedStyle(step2).display !== 'none';
            if (visible && step2.dataset.step2Sized !== 'true') {
                step2.dataset.step2Sized = 'true';
                setTimeout(function() {
                    window.dispatchEvent(new Event('resize'));
                }, 60);
            } else if (!visible && step2.dataset.step2Sized === 'true') {
                delete step2.dataset.step2Sized;
            }
        }
    }

    function fixBookNowCalendarLegend() {
        const group = document.querySelector('#sage-form .calendar-section .checkbox-group');
        if (!group) return;

        [
            { id: 'available', symbol: '\u2713', fallback: 'Available' },
            { id: 'not-available', symbol: '\u00D7', fallback: 'Not-Available' }
        ].forEach(function(item) {
            const cb = group.querySelector('input[type="checkbox"]#' + item.id);
            if (!cb) return;
            const wrappingLabel = cb.closest('label');
            const lbl = wrappingLabel ||
                group.querySelector('label[for="' + item.id + '"]') ||
                (cb.nextElementSibling && cb.nextElementSibling.tagName === 'LABEL' ? cb.nextElementSibling : null);
            const text = (lbl ? lbl.textContent.replace(/\s+/g, ' ').trim() : '') || item.fallback;

            const legend = document.createElement('span');
            legend.className = 'calendar-legend-item calendar-legend-item--' + item.id;
            legend.id = item.id;

            const swatch = document.createElement('span');
            swatch.className = 'calendar-legend-swatch';
            swatch.setAttribute('aria-hidden', 'true');
            swatch.textContent = item.symbol;

            const textNode = document.createElement('span');
            textNode.className = 'calendar-legend-text';
            textNode.textContent = text;

            legend.appendChild(swatch);
            legend.appendChild(textNode);

            if (wrappingLabel) {
                wrappingLabel.parentNode.replaceChild(legend, wrappingLabel);
            } else {
                cb.parentNode.insertBefore(legend, cb);
                cb.remove();
                if (lbl) lbl.remove();
            }
        });
    }

    function activateCalendarDateCell(td) {
        if (!td) return;
        const dateStr = td.getAttribute('data-date') || '';
        const target = td.querySelector('.fc-daygrid-day-frame') || td;
        const r = target.getBoundingClientRect();
        const cx = r.left + r.width / 2;
        const cy = r.top + r.height / 2;
        const pointerOpts = {
            bubbles: true,
            cancelable: true,
            view: window,
            isPrimary: true,
            pointerId: 1,
            pointerType: 'mouse',
            button: 0,
            buttons: 1,
            clientX: cx,
            clientY: cy
        };

        if (typeof window.PointerEvent === 'function') {
            target.dispatchEvent(new PointerEvent('pointerdown', pointerOpts));
        }
        target.dispatchEvent(new MouseEvent('mousedown', {
            bubbles: true, cancelable: true, view: window, button: 0, buttons: 1, clientX: cx, clientY: cy
        }));
        if (typeof window.PointerEvent === 'function') {
            target.dispatchEvent(new PointerEvent('pointerup', Object.assign({}, pointerOpts, { buttons: 0 })));
        }
        target.dispatchEvent(new MouseEvent('mouseup', {
            bubbles: true, cancelable: true, view: window, button: 0, clientX: cx, clientY: cy
        }));
        target.dispatchEvent(new MouseEvent('click', {
            bubbles: true, cancelable: true, view: window, detail: 1, button: 0, clientX: cx, clientY: cy
        }));

        const sel = document.getElementById('selected-date');
        if (sel && dateStr && sel.value !== dateStr) {
            if (typeof window.jQuery !== 'undefined') {
                window.jQuery(sel).val(dateStr).trigger('change');
            } else {
                sel.value = dateStr;
                sel.dispatchEvent(new Event('change', { bubbles: true }));
            }
            if (window.innerWidth < 992) {
                const overlay = document.querySelector('.calendar-overlay');
                if (overlay) overlay.click();
            }
        }

        if (dateStr) {
            setTimeout(function() {
                if (document.activeElement && document.activeElement !== document.body) return;
                const activeDay = document.querySelector('#fc-calendar .fc-daygrid-day[data-date="' + dateStr + '"] .fc-daygrid-day-number');
                if (activeDay) activeDay.focus({ preventScroll: true });
            }, 90);
        }
    }

    function fixBookNowCalendarStates() {
        const calendar = document.getElementById('fc-calendar');
        if (!calendar) return;

        // ADA-100054: Calendar tables and row/section wrappers act as meaningful grid structures, not presentation
        calendar.querySelectorAll('[role="presentation"]').forEach(function(el) {
            el.removeAttribute('role');
        });

        // ADA-100058: Ensure FullCalendar grid has a clear accessible name including visible month/year
        const titleEl = calendar.querySelector('.fc-toolbar-title');
        const monthTitle = titleEl ? titleEl.textContent.replace(/\s+/g, ' ').trim() : '';
        const gridLabel = monthTitle
            ? ('Appointment Availability Calendar, ' + monthTitle)
            : 'Appointment Availability Calendar';
        calendar.querySelectorAll('table.fc-scrollgrid, table.fc-scrollgrid-sync-table, table[role="grid"]').forEach(function(grid) {
            if (grid.getAttribute('role') !== 'grid') {
                grid.setAttribute('role', 'grid');
            }
            if (grid.getAttribute('aria-label') !== gridLabel) {
                grid.setAttribute('aria-label', gridLabel);
            }
        });
        calendar.querySelectorAll('table.fc-col-header').forEach(function(hdrTable) {
            if (hdrTable.getAttribute('aria-label') !== 'Days of the week') {
                hdrTable.setAttribute('aria-label', 'Days of the week');
            }
        });

        // ADA-100056: 2D Grid arrow-key, Home, and End keyboard navigation across calendar cells
        if (calendar.dataset.sageGridNavBound !== 'true') {
            calendar.dataset.sageGridNavBound = 'true';
            calendar.addEventListener('keydown', function(e) {
                const curCell = e.target && e.target.closest ? e.target.closest('td.fc-daygrid-day') : null;
                if (!curCell) return;
                const key = e.key;
                if (['ArrowRight', 'ArrowLeft', 'ArrowDown', 'ArrowUp', 'Home', 'End'].indexOf(key) === -1) return;

                const rows = Array.from(calendar.querySelectorAll('.fc-scrollgrid-sync-table tr[role="row"]'));
                const rowEl = curCell.closest('tr');
                const rowIdx = rows.indexOf(rowEl);
                if (rowIdx === -1) return;

                const rowCells = Array.from(rowEl.querySelectorAll('td.fc-daygrid-day'));
                const colIdx = rowCells.indexOf(curCell);
                if (colIdx === -1) return;

                let nextCell = null;
                if (key === 'ArrowRight') {
                    if (colIdx + 1 < rowCells.length) {
                        nextCell = rowCells[colIdx + 1];
                    } else if (rows[rowIdx + 1]) {
                        nextCell = rows[rowIdx + 1].querySelector('td.fc-daygrid-day');
                    }
                } else if (key === 'ArrowLeft') {
                    if (colIdx > 0) {
                        nextCell = rowCells[colIdx - 1];
                    } else if (rows[rowIdx - 1]) {
                        const prevCells = rows[rowIdx - 1].querySelectorAll('td.fc-daygrid-day');
                        nextCell = prevCells[prevCells.length - 1] || null;
                    }
                } else if (key === 'ArrowDown' && rows[rowIdx + 1]) {
                    nextCell = rows[rowIdx + 1].querySelectorAll('td.fc-daygrid-day')[colIdx] || null;
                } else if (key === 'ArrowUp' && rows[rowIdx - 1]) {
                    nextCell = rows[rowIdx - 1].querySelectorAll('td.fc-daygrid-day')[colIdx] || null;
                } else if (key === 'Home') {
                    if (e.ctrlKey && rows[0]) {
                        nextCell = rows[0].querySelector('td.fc-daygrid-day');
                    } else {
                        nextCell = rowCells[0] || null;
                    }
                } else if (key === 'End') {
                    if (e.ctrlKey && rows.length) {
                        const lastCells = rows[rows.length - 1].querySelectorAll('td.fc-daygrid-day');
                        nextCell = lastCells[lastCells.length - 1] || null;
                    } else {
                        nextCell = rowCells[rowCells.length - 1] || null;
                    }
                }

                if (nextCell) {
                    e.preventDefault();
                    e.stopPropagation();
                    const nextFocus = nextCell.querySelector('.fc-daygrid-day-number') || nextCell;
                    nextFocus.focus({ preventScroll: true });
                }
            });
        }

        calendar.querySelectorAll('.fc-daygrid-day[data-date]').forEach(function(td) {
            const dayEl = td.querySelector('.fc-daygrid-day-number') || td;
            const raw = (dayEl.getAttribute('aria-label') || dayEl.getAttribute('title') || td.getAttribute('data-date') || dayEl.textContent || '');
            const base = raw.replace(/(?:,\s*(?:Selected|Available|Not available))+/gi, '').trim();
            if (!base) return;

            const isSelected = td.classList.contains('selected-day');
            const isAvail = td.classList.contains('available-day');
            const isUnavail = td.classList.contains('unavailable-day');

            // ADA-100056: Programmatic gridcell selection state
            if (isSelected) {
                if (td.getAttribute('aria-selected') !== 'true') td.setAttribute('aria-selected', 'true');
            } else if (isAvail) {
                if (td.getAttribute('aria-selected') !== 'false') td.setAttribute('aria-selected', 'false');
            } else if (td.hasAttribute('aria-selected')) {
                td.removeAttribute('aria-selected');
            }

            let statusText = '';
            if (isSelected) {
                statusText = 'Selected, Available';
            } else if (isAvail) {
                statusText = 'Available';
            } else if (isUnavail) {
                statusText = 'Not available';
            }

            const label = statusText ? (base + ', ' + statusText) : base;

            if (dayEl.getAttribute('aria-label') !== label) {
                dayEl.setAttribute('aria-label', label);
            }

            // ADA-100060: Provide real HTML availability status in cell when CSS is disabled
            const frame = td.querySelector('.fc-daygrid-day-frame') || td;
            let srStatus = frame.querySelector(':scope > .sage-cal-status');
            if (statusText) {
                if (!srStatus) {
                    srStatus = document.createElement('span');
                    srStatus.className = 'sage-sr-only sage-cal-status';
                    frame.appendChild(srStatus);
                }
                const wantedSrText = ' ' + statusText;
                if (srStatus.textContent !== wantedSrText) {
                    srStatus.textContent = wantedSrText;
                }
            } else if (srStatus) {
                srStatus.remove();
            }

            // ADA-100055: Expose button role on all calendar date controls (available and disabled)
            if (dayEl.tagName === 'A' && !dayEl.getAttribute('href') && dayEl.getAttribute('role') !== 'button') {
                dayEl.setAttribute('role', 'button');
            }

            if (isAvail) {
                if (dayEl.hasAttribute('aria-disabled')) dayEl.removeAttribute('aria-disabled');
                if (dayEl.getAttribute('tabindex') !== '0') dayEl.setAttribute('tabindex', '0');
                if (dayEl.dataset.calKeyFixed !== 'true') {
                    dayEl.dataset.calKeyFixed = 'true';
                    dayEl.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            e.stopPropagation();
                            activateCalendarDateCell(td);
                        }
                    });
                }
            } else {
                if (dayEl.getAttribute('aria-disabled') !== 'true') dayEl.setAttribute('aria-disabled', 'true');
                if (dayEl.getAttribute('tabindex') !== '-1') dayEl.setAttribute('tabindex', '-1');
            }
        });
    }

    function setComboboxActiveOption(customInput, list, opts, nextIdx) {
        if (!customInput || !list || !opts.length) return;
        const idx = Math.max(0, Math.min(nextIdx, opts.length - 1));
        opts.forEach(function(opt, i) {
            opt.classList.toggle('is-active-option', i === idx);
        });
        const active = opts[idx];
        if (active && active.id) {
            customInput.setAttribute('aria-activedescendant', active.id);
            active.scrollIntoView({ block: 'nearest' });
        }
    }

    function syncComboboxSelectedOptions(list, selectedDate) {
        if (!list) return [];
        const currentVal = selectedDate ? selectedDate.value : '';
        const opts = Array.from(list.querySelectorAll('li, .custom-date-option, .figma-date-option'));
        opts.forEach(function(opt, i) {
            if (!opt.id) opt.id = 'figma-date-opt-' + i;
            if (opt.getAttribute('role') !== 'option') opt.setAttribute('role', 'option');
            if (opt.getAttribute('tabindex') !== '-1') opt.setAttribute('tabindex', '-1');
            const isSel = !!(currentVal && opt.getAttribute('data-value') === currentVal);
            if (opt.getAttribute('aria-selected') !== String(isSel)) {
                opt.setAttribute('aria-selected', String(isSel));
            }
        });
        return opts;
    }

    function fixBookNowDateAccessibleName() {
        const wrapper = document.getElementById('date-input-wrapper');
        const selectedDate = document.getElementById('selected-date');
        const customInput = document.querySelector('#sage-form input.custom-date-display');
        const list = document.getElementById('figma-date-dropdown-list');
        if (!wrapper && !selectedDate && !customInput) return;

        const fieldRoot = (wrapper || customInput || selectedDate).closest('.form-group, .date-group, .selection-inner-div') ||
            (wrapper || customInput || selectedDate).parentElement;
        let label = document.getElementById('date-label') || (fieldRoot ? fieldRoot.querySelector('label') : null);
        if (label && !label.id) label.id = 'date-label';

        if (selectedDate && selectedDate.getAttribute('aria-label') === 'Date selection dropdown') {
            selectedDate.removeAttribute('aria-label');
        }

        const listOpen = !!(list && window.getComputedStyle(list).display !== 'none');
        let opts = [];
        if (list) {
            if (list.getAttribute('role') !== 'listbox') list.setAttribute('role', 'listbox');
            if (label && list.getAttribute('aria-labelledby') !== label.id) list.setAttribute('aria-labelledby', label.id);
            opts = syncComboboxSelectedOptions(list, selectedDate);
        }

        if (customInput) {
            if (!customInput.id) customInput.id = 'custom-date-display';
            if (label) {
                if (label.getAttribute('for') !== customInput.id) label.setAttribute('for', customInput.id);
                if (customInput.getAttribute('aria-labelledby') !== label.id) customInput.setAttribute('aria-labelledby', label.id);
            }
            if (customInput.hasAttribute('aria-label')) customInput.removeAttribute('aria-label');
            if (customInput.getAttribute('role') !== 'combobox') customInput.setAttribute('role', 'combobox');
            if (customInput.getAttribute('aria-haspopup') !== 'listbox') customInput.setAttribute('aria-haspopup', 'listbox');
            if (customInput.getAttribute('aria-autocomplete') !== 'none') customInput.setAttribute('aria-autocomplete', 'none');
            if (list && customInput.getAttribute('aria-controls') !== list.id) customInput.setAttribute('aria-controls', list.id);
            if (customInput.getAttribute('aria-expanded') !== String(listOpen)) {
                customInput.setAttribute('aria-expanded', String(listOpen));
            }
            if (!listOpen && customInput.hasAttribute('aria-activedescendant')) {
                customInput.removeAttribute('aria-activedescendant');
                opts.forEach(function(o) { o.classList.remove('is-active-option'); });
            }

            if (wrapper) {
                ['role', 'tabindex', 'aria-label', 'aria-labelledby', 'aria-expanded', 'aria-haspopup', 'aria-required'].forEach(function(attr) {
                    if (wrapper.hasAttribute(attr)) wrapper.removeAttribute(attr);
                });
            }

            if (customInput.dataset.dateKbFixed !== 'true') {
                customInput.dataset.dateKbFixed = 'true';

                customInput.addEventListener('click', function() {
                    setTimeout(function() {
                        const open = !!(list && window.getComputedStyle(list).display !== 'none');
                        customInput.setAttribute('aria-expanded', String(open));
                        const curOpts = syncComboboxSelectedOptions(list, selectedDate);
                        if (open && curOpts.length) {
                            const selIdx = Math.max(0, curOpts.findIndex(function(o) { return o.getAttribute('aria-selected') === 'true'; }));
                            setComboboxActiveOption(customInput, list, curOpts, selIdx);
                        } else {
                            customInput.removeAttribute('aria-activedescendant');
                        }
                    }, 0);
                });

                customInput.addEventListener('keydown', function(e) {
                    if (!list) return;
                    const isOpen = window.getComputedStyle(list).display !== 'none';
                    const curOpts = syncComboboxSelectedOptions(list, selectedDate);
                    if (!curOpts.length) return;
                    const activeId = customInput.getAttribute('aria-activedescendant');
                    let curIdx = activeId ? curOpts.findIndex(function(o) { return o.id === activeId; }) : -1;

                    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        if (!isOpen) {
                            list.style.display = 'block';
                            customInput.setAttribute('aria-expanded', 'true');
                            const selIdx = curOpts.findIndex(function(o) { return o.getAttribute('aria-selected') === 'true'; });
                            setComboboxActiveOption(customInput, list, curOpts, selIdx >= 0 ? selIdx : (e.key === 'ArrowUp' ? curOpts.length - 1 : 0));
                        } else if (e.key === 'ArrowDown') {
                            setComboboxActiveOption(customInput, list, curOpts, curIdx < curOpts.length - 1 ? curIdx + 1 : 0);
                        } else {
                            setComboboxActiveOption(customInput, list, curOpts, curIdx > 0 ? curIdx - 1 : curOpts.length - 1);
                        }
                    } else if (e.key === 'Home' && isOpen) {
                        e.preventDefault();
                        e.stopPropagation();
                        setComboboxActiveOption(customInput, list, curOpts, 0);
                    } else if (e.key === 'End' && isOpen) {
                        e.preventDefault();
                        e.stopPropagation();
                        setComboboxActiveOption(customInput, list, curOpts, curOpts.length - 1);
                    } else if (e.key === 'Enter' || e.key === ' ') {
                        if (!isOpen) {
                            e.preventDefault();
                            e.stopPropagation();
                            e.stopImmediatePropagation();
                            list.style.display = 'block';
                            customInput.setAttribute('aria-expanded', 'true');
                            const selIdx = curOpts.findIndex(function(o) { return o.getAttribute('aria-selected') === 'true'; });
                            setComboboxActiveOption(customInput, list, curOpts, selIdx >= 0 ? selIdx : 0);
                        } else if (e.key === 'Enter' && curIdx >= 0) {
                            e.preventDefault();
                            e.stopPropagation();
                            e.stopImmediatePropagation();
                            curOpts[curIdx].click();
                            list.style.display = 'none';
                            customInput.setAttribute('aria-expanded', 'false');
                            customInput.removeAttribute('aria-activedescendant');
                            syncComboboxSelectedOptions(list, selectedDate);
                            customInput.focus();
                        }
                    } else if (e.key === 'Escape' && isOpen) {
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        list.style.display = 'none';
                        customInput.setAttribute('aria-expanded', 'false');
                        customInput.removeAttribute('aria-activedescendant');
                        customInput.focus();
                    }
                }, true);
            }
        } else if (wrapper) {
            if (wrapper.hasAttribute('aria-label')) wrapper.removeAttribute('aria-label');
            if (label && wrapper.getAttribute('aria-labelledby') !== label.id) wrapper.setAttribute('aria-labelledby', label.id);
            if (wrapper.getAttribute('tabindex') !== '0') wrapper.setAttribute('tabindex', '0');
            if (wrapper.getAttribute('aria-expanded') !== String(listOpen)) {
                wrapper.setAttribute('aria-expanded', String(listOpen));
            }
        }

        if (list && list.dataset.listKbFixed !== 'true') {
            list.dataset.listKbFixed = 'true';
            list.addEventListener('click', function() {
                setTimeout(function() {
                    syncComboboxSelectedOptions(list, selectedDate);
                    if (customInput) {
                        customInput.setAttribute('aria-expanded', 'false');
                        customInput.removeAttribute('aria-activedescendant');
                        customInput.focus();
                    }
                }, 0);
            });
        }
    }

    function syncTimeSlotsState(container) {
        const slots = Array.from(container.querySelectorAll('.time-slot'));
        if (!slots.length) return;
        let selectedIdx = slots.findIndex(function(s) { return s.classList.contains('selected'); });
        const focusIdx = selectedIdx >= 0 ? selectedIdx : 0;

        slots.forEach(function(slot, idx) {
            if (slot.getAttribute('role') !== 'radio') slot.setAttribute('role', 'radio');
            if (slot.hasAttribute('aria-selected')) slot.removeAttribute('aria-selected');
            const checked = idx === selectedIdx ? 'true' : 'false';
            if (slot.getAttribute('aria-checked') !== checked) slot.setAttribute('aria-checked', checked);
            const tab = idx === focusIdx ? '0' : '-1';
            if (slot.getAttribute('tabindex') !== tab) slot.setAttribute('tabindex', tab);
        });
    }

    function fixBookNowTimeRadioGroup() {
        const group = document.getElementById('time-slots');
        if (!group) return;

        if (group.getAttribute('role') !== 'radiogroup') group.setAttribute('role', 'radiogroup');
        const label = document.getElementById('time-label') ||
            (group.parentElement ? group.parentElement.querySelector('label') : null);
        if (label) {
            if (!label.id) label.id = 'time-label';
            if (group.getAttribute('aria-labelledby') !== label.id) group.setAttribute('aria-labelledby', label.id);
            if (group.hasAttribute('aria-label')) group.removeAttribute('aria-label');
        }

        syncTimeSlotsState(group);

        if (group.dataset.radioGroupFixed !== 'true') {
            group.dataset.radioGroupFixed = 'true';
            group.addEventListener('click', function() {
                setTimeout(function() { syncTimeSlotsState(group); }, 0);
            });
            group.addEventListener('keydown', function(e) {
                const slots = Array.from(group.querySelectorAll('.time-slot'));
                if (!slots.length) return;
                const current = e.target.closest('.time-slot');
                if (!current) return;
                const idx = slots.indexOf(current);
                if (idx === -1) return;

                let nextIdx = -1;
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    nextIdx = (idx + 1) % slots.length;
                } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    nextIdx = (idx - 1 + slots.length) % slots.length;
                } else if (e.key === ' ' || e.key === 'Enter') {
                    e.preventDefault();
                    current.click();
                    return;
                }

                if (nextIdx >= 0) {
                    e.preventDefault();
                    const target = slots[nextIdx];
                    syncTimeSlotsState(group);
                    target.setAttribute('tabindex', '0');
                    target.focus();
                    target.click();
                }
            });
        }
    }

    function syncBookNowStepState() {
        const form = document.getElementById('sage-form');
        if (!form) return;

        const root = form.closest('.book-an-appointmen-new') || form;
        root.querySelectorAll('.step-indicator .step-label[tabindex]').forEach(function(lbl) {
            lbl.removeAttribute('tabindex');
        });

        const step2 = document.getElementById('step-2');
        const step2Visible = !!(step2 && window.getComputedStyle(step2).display !== 'none');
        const step1Item = root.querySelector('.step-indicator .step-item[data-step="1"]');
        const step2Item = root.querySelector('.step-indicator .step-item[data-step="2"]');

        root.querySelectorAll('.step-header-first').forEach(function(el) {
            const want = step2Visible ? 'none' : 'block';
            if (el.style.display !== want) el.style.display = want;
            const heading = el.querySelector('h1, h2, h3');
            if (heading) replaceHeadingTag(heading, step2Visible ? 'h2' : 'h1');
        });
        root.querySelectorAll('.step-header-second').forEach(function(el) {
            const want = step2Visible ? 'block' : 'none';
            if (el.style.display !== want) el.style.display = want;
            const heading = el.querySelector('h1, h2, h3');
            if (heading) replaceHeadingTag(heading, step2Visible ? 'h1' : 'h2');
        });

        if (step1Item) {
            if (step2Visible) {
                if (!step1Item.classList.contains('external-step-class')) step1Item.classList.add('external-step-class');
                if (step1Item.getAttribute('role') !== 'link') step1Item.setAttribute('role', 'link');
                if (step1Item.getAttribute('tabindex') !== '0') step1Item.setAttribute('tabindex', '0');
                if (step1Item.getAttribute('aria-label') !== 'Your Information, Return to Step 1') {
                    step1Item.setAttribute('aria-label', 'Your Information, Return to Step 1');
                }
                if (step1Item.hasAttribute('aria-current')) step1Item.removeAttribute('aria-current');
            } else {
                if (step1Item.classList.contains('external-step-class')) step1Item.classList.remove('external-step-class');
                if (step1Item.getAttribute('role') === 'link') step1Item.removeAttribute('role');
                if (step1Item.hasAttribute('tabindex')) step1Item.removeAttribute('tabindex');
                if (step1Item.hasAttribute('aria-label')) step1Item.removeAttribute('aria-label');
                if (step1Item.getAttribute('aria-current') !== 'step') step1Item.setAttribute('aria-current', 'step');
            }

            if (step1Item.dataset.stepLinkFixed !== 'true') {
                step1Item.dataset.stepLinkFixed = 'true';
                step1Item.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && step1Item.getAttribute('role') === 'link') {
                        e.preventDefault();
                        e.stopPropagation();
                        const backBtn = document.getElementById('back-button');
                        if (backBtn) {
                            backBtn.click();
                            setTimeout(function() {
                                const firstInput = document.getElementById('first_name');
                                if (firstInput) firstInput.focus();
                            }, 80);
                        }
                    }
                });
            }
        }

        if (step2Item) {
            if (step2Visible) {
                if (step2Item.getAttribute('aria-current') !== 'step') step2Item.setAttribute('aria-current', 'step');
            } else if (step2Item.hasAttribute('aria-current')) {
                step2Item.removeAttribute('aria-current');
            }
        }
    }

    function ensureBookNowStatusAlert() {
        const form = document.getElementById('sage-form');
        if (!form) return null;

        let alertEl = document.getElementById('sage-status-alert');
        if (!alertEl) {
            alertEl = document.createElement('div');
            alertEl.id = 'sage-status-alert';
            alertEl.className = 'sage-sr-only';
            alertEl.setAttribute('role', 'alert');
            alertEl.setAttribute('aria-live', 'assertive');
            alertEl.setAttribute('aria-atomic', 'true');
            form.appendChild(alertEl);
        }

        if (form.dataset.statusAlertFixed !== 'true') {
            form.dataset.statusAlertFixed = 'true';
            form.addEventListener('click', function(e) {
                const trigger = e.target.closest('#check-availability, #submit-guarantor, #book-now');
                if (!trigger) return;

                setTimeout(function() {
                    syncBookNowStepState();
                    if (typeof enhanceBookNowErrorSuggestionsAfterSubmit === 'function') {
                        enhanceBookNowErrorSuggestionsAfterSubmit();
                    }
                    const seen = new Set();
                    const msgs = [];
                    form.querySelectorAll('.field-error-message, #step2-error-message, #error-message, .error-message, #form-error-message, #guarantor-error-message').forEach(function(el) {
                        if (el.id === 'sage-status-alert' || el.offsetParent === null) return;
                        const st = window.getComputedStyle(el);
                        if (st.display === 'none' || st.visibility === 'hidden') return;
                        const clone = el.cloneNode(true);
                        clone.querySelectorAll('br').forEach(function(br) { br.replaceWith('. '); });
                        const txt = (clone.textContent || '').replace(/\s+/g, ' ').replace(/\.{2,}/g, '.').trim();
                        if (txt && !seen.has(txt)) {
                            seen.add(txt);
                            msgs.push(txt);
                        }
                    });

                    alertEl.textContent = '';
                    if (msgs.length) {
                        setTimeout(function() {
                            alertEl.textContent = 'Error: ' + msgs.join(' ');
                        }, 40);
                    }
                }, 60);
            });
        }

        return alertEl;
    }

    const BOOK_NOW_EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function validateBookNowDobValue(val) {
        const raw = (val || '').trim();
        if (!raw) return 'Please enter your Date of Birth in MM/DD/YYYY format (e.g., 05/20/1990).';
        const m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(raw);
        if (!m) {
            return 'Entered Date of Birth is not allowed. Enter a valid date between 01/01/1900 and today in MM/DD/YYYY format (e.g., 05/20/1990).';
        }
        const month = parseInt(m[1], 10);
        const day = parseInt(m[2], 10);
        const year = parseInt(m[3], 10);
        const dt = new Date(year, month - 1, day);
        const now = new Date();
        now.setHours(23, 59, 59, 999);
        const validCalendar = dt.getFullYear() === year && dt.getMonth() === month - 1 && dt.getDate() === day;
        if (year < 1900 || !validCalendar || dt > now) {
            return 'Entered Date of Birth is not allowed. Valid dates are between 01/01/1900 and today in MM/DD/YYYY format (e.g., 05/20/1990).';
        }
        return '';
    }

    function setFieldSuggestionError(inputEl, message) {
        if (!inputEl) return;
        const container = inputEl.closest('.form-group, .checkbox-group, div') || inputEl.parentElement;
        if (!container) return;
        let err = container.querySelector('.field-error-message');
        if (!message) {
            inputEl.setAttribute('aria-invalid', 'false');
            inputEl.style.borderColor = '';
            if (err) err.remove();
            return;
        }
        if (!err) {
            err = document.createElement('div');
            err.className = 'field-error-message';
            container.appendChild(err);
        }
        if (!err.id) err.id = 'error-' + (inputEl.id || 'field') + '-a11y';
        err.textContent = message;
        inputEl.setAttribute('aria-invalid', 'true');
        inputEl.setAttribute('aria-describedby', err.id);
        inputEl.style.borderColor = '#B71C1C';
    }

    function enhanceBookNowErrorSuggestionsAfterSubmit() {
        const dobInputs = ['dob', 'guarantor_dob'].map(function(id) { return document.getElementById(id); }).filter(Boolean);
        dobInputs.forEach(function(inp) {
            if (inp.offsetParent === null) return;
            const errMsg = validateBookNowDobValue(inp.value);
            const container = inp.closest('.form-group, div') || inp.parentElement;
            const existing = container ? container.querySelector('.field-error-message') : null;
            if (errMsg && (existing || inp.value.trim())) {
                setFieldSuggestionError(inp, errMsg);
            }
        });

        ['email', 'guarantor_email'].forEach(function(id) {
            const inp = document.getElementById(id);
            if (!inp || inp.offsetParent === null) return;
            const val = inp.value.trim();
            const container = inp.closest('.form-group, div') || inp.parentElement;
            const existing = container ? container.querySelector('.field-error-message') : null;
            if (val && !BOOK_NOW_EMAIL_RE.test(val)) {
                setFieldSuggestionError(inp, 'Please enter a valid email address. For example: example@gmail.com.');
            } else if (existing && !/example@/i.test(existing.textContent)) {
                existing.textContent = 'Please enter a valid email address. For example: example@gmail.com.';
            }
        });

        const gErr = document.getElementById('guarantor-error-message');
        const gForm = document.getElementById('guarantor-form');
        if (gErr && gForm && window.getComputedStyle(gErr).display !== 'none') {
            if (gErr.getAttribute('role') !== 'alert') gErr.setAttribute('role', 'alert');
            if (gErr.getAttribute('aria-live') !== 'assertive') gErr.setAttribute('aria-live', 'assertive');
            gForm.querySelectorAll('input').forEach(function(inp) {
                if (inp.offsetParent === null || inp.type === 'hidden' || inp.type === 'button' || inp.type === 'submit') return;
                if (inp.id === 'guarantor_email' && inp.value.trim() && !BOOK_NOW_EMAIL_RE.test(inp.value.trim())) {
                    setFieldSuggestionError(inp, 'Please enter a valid email address. For example: example@gmail.com.');
                } else if (inp.id === 'guarantor_dob') {
                    const dobErr = validateBookNowDobValue(inp.value);
                    if (dobErr) setFieldSuggestionError(inp, dobErr);
                } else if (inp.style.borderColor === 'red' || inp.style.borderColor === 'rgb(255, 0, 0)') {
                    setFieldSuggestionError(inp, 'Please complete this required field correctly.');
                }
            });
            const parts = [];
            gForm.querySelectorAll('.field-error-message').forEach(function(el) {
                const t = (el.textContent || '').trim();
                if (t && parts.indexOf(t) === -1) parts.push(t);
            });
            if (parts.length) gErr.textContent = parts.join(' ');
        }
    }

    function enhanceBookNowErrorSuggestions() {
        const form = document.getElementById('sage-form');
        if (!form || form.dataset.errorSuggestFixed === 'true') return;
        form.dataset.errorSuggestFixed = 'true';

        form.addEventListener('blur', function(e) {
            const target = e.target;
            if (!target) return;
            if (target.id === 'email' || target.id === 'guarantor_email') {
                const v = target.value.trim();
                if (v && !BOOK_NOW_EMAIL_RE.test(v)) {
                    setFieldSuggestionError(target, 'Please enter a valid email address. For example: example@gmail.com.');
                } else if (v) {
                    setFieldSuggestionError(target, '');
                }
            } else if (target.id === 'dob' || target.id === 'guarantor_dob') {
                const v = target.value.trim();
                if (v) {
                    setFieldSuggestionError(target, validateBookNowDobValue(v));
                }
            }
        }, true);

        form.addEventListener('click', function(e) {
            const btn = e.target.closest('#check-availability, #submit-guarantor');
            if (!btn) return;
            const isGuarantor = btn.id === 'submit-guarantor';
            const dobInput = document.getElementById(isGuarantor ? 'guarantor_dob' : 'dob');
            if (dobInput && dobInput.offsetParent !== null) {
                const raw = dobInput.value.trim();
                const matchesPluginRegex = /^(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/(19|20)\d\d$/.test(raw);
                const err = validateBookNowDobValue(raw);
                if (err && matchesPluginRegex) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    setFieldSuggestionError(dobInput, err);
                    const sumEl = document.getElementById(isGuarantor ? 'guarantor-error-message' : 'form-error-message');
                    if (sumEl) {
                        sumEl.style.display = 'block';
                        if (isGuarantor) sumEl.textContent = err;
                    }
                    const alertEl = document.getElementById('sage-status-alert');
                    if (alertEl) {
                        alertEl.textContent = '';
                        setTimeout(function() { alertEl.textContent = 'Error: ' + err; }, 40);
                    }
                    dobInput.focus();
                }
            }
        }, true);
    }

    function initBookNowAccessibility() {
        if (bookNowSyncing || !document.getElementById('sage-form')) return;
        bookNowSyncing = true;
        try {
            addBookNowAutocomplete();
            addBookNowRequiredStates();
            fixBookNowDecorativeImages();
            fixBookNowCalendarResponsive();
            fixBookNowCalendarLegend();
            fixBookNowCalendarStates();
            fixBookNowDateAccessibleName();
            fixBookNowTimeRadioGroup();
            syncBookNowStepState();
            ensureBookNowStatusAlert();
            enhanceBookNowErrorSuggestions();
        } finally {
            bookNowSyncing = false;
        }
    }

    let homeSyncing = false;

    function humanizeOfferLabel(url, fallback) {
        const cleanPath = (url || '').split('?')[0].split('#')[0].replace(/\/+$/, '');
        const seg = cleanPath ? cleanPath.split('/').pop() : '';
        const text = decodeURIComponent(seg || '').replace(/[-_]+/g, ' ').trim();
        if (!text) return fallback;
        return 'View ' + text.replace(/\b\w/g, function(ch) { return ch.toUpperCase(); }) + ' special offer';
    }

    function resolveOfferFullText(href, imgSrc, currentAlt) {
        const hay = ((imgSrc || '') + ' ' + (href || '') + ' ' + (currentAlt || '')).toLowerCase();
        if (hay.indexOf('new-patient') !== -1) {
            return 'New Patient Package*: FREE Exam & X-rays, FREE Gum Disease & Oral Cancer Screening, 25% OFF General Treatment | Learn More';
        }
        if (hay.indexOf('500-off') !== -1 || hay.indexOf('implant') !== -1) {
            return 'Restore Your Smile with Dental Implants* — $500 OFF | Learn More';
        }
        if (hay.indexOf('ortho') !== -1 || hay.indexOf('braces') !== -1 || hay.indexOf('aligner') !== -1) {
            return 'Braces or Clear Aligners: Zero Down, Zero Interest* | Learn More';
        }
        if (hay.indexOf('sagecare') !== -1) {
            return 'No insurance? Save up to 65% with SageCare+ | Learn More';
        }
        return '';
    }

    function fixHomepageOfferLinks() {
        let offersChanged = false;
        document.querySelectorAll('.slider-sec .swiper-slide a').forEach(function(link, i) {
            const label = (link.getAttribute('aria-label') || '').trim();
            const img = link.querySelector('img');
            const imgAlt = img ? (img.getAttribute('alt') || '').trim() : '';
            const imgSrc = img ? (img.getAttribute('src') || '') : '';
            const cleanSlug = function(s) {
                if (!s) return s;
                let cleaned = s.replace(/\s*\(\d+\)\s*$/g, '').trim();
                if (/[-_]/.test(cleaned) && (cleaned.indexOf(' ') === -1 || /[-_].*[-_]/.test(cleaned) || /\s*\(\d+\)/.test(s))) {
                    cleaned = cleaned.replace(/([A-Za-z0-9])[-_]+([A-Za-z0-9])/g, '$1 $2').trim();
                }
                return cleaned;
            };
            const fullOfferText = resolveOfferFullText(link.getAttribute('href'), imgSrc, imgAlt);
            const generic = !label || /^cta click$/i.test(label) || /^learn more$/i.test(label);
            let finalLabel = fullOfferText || cleanSlug(label);
            if (!fullOfferText && generic) {
                const better = (imgAlt && !/^cta click$/i.test(imgAlt))
                    ? cleanSlug(imgAlt)
                    : humanizeOfferLabel(link.getAttribute('href'), 'View Sage Dental special offer ' + (i + 1));
                finalLabel = better;
            }
            if (finalLabel && finalLabel !== label) link.setAttribute('aria-label', finalLabel);
            if (img && img.getAttribute('alt') !== finalLabel && (fullOfferText || !imgAlt || /^cta click$/i.test(imgAlt) || imgAlt.indexOf('-') !== -1 || /\(\d+\)\s*$/.test(imgAlt))) {
                img.setAttribute('alt', finalLabel || cleanSlug(imgAlt));
            }
            if (img && img.hasAttribute('aria-hidden')) img.removeAttribute('aria-hidden');
            const existingCap = link.querySelector('.sage-offer-card-label');
            const nextCap = finalLabel || 'View Special Offer';
            if (existingCap) {
                if (existingCap.textContent !== nextCap) {
                    existingCap.textContent = nextCap;
                    offersChanged = true;
                }
            } else {
                const cap = document.createElement('span');
                cap.className = 'sage-offer-card-label';
                cap.textContent = nextCap;
                link.appendChild(cap);
                offersChanged = true;
            }
        });
        if (offersChanged && window.__sageOffersSwiper && typeof window.__sageOffersSwiper.update === 'function') {
            window.__sageOffersSwiper.update();
        }

        document.querySelectorAll('.tips_sec .loop-card').forEach(function(card) {
            const h3 = card.querySelector('.right_sec h3');
            const title = h3 ? h3.textContent.trim() : '';
            if (!title) return;
            card.querySelectorAll('a').forEach(function(a) {
                const aria = (a.getAttribute('aria-label') || '').trim();
                const txt = (a.textContent || '').trim();
                if (!aria && /continue reading|read more/i.test(txt)) {
                    a.setAttribute('aria-label', 'Read more about ' + title);
                }
            });
        });
    }

    function fixHomepageImageFunctions() {
        document.querySelectorAll('.svg-wrap-new, .svg-wrap-new svg, .service-page-scroll-sec span.icon-comon, .service-page-scroll-sec span.icon-comon svg, .service-page-scroll-sec span.icon-comon img, .animate-btn-main svg, .baner .wave-svg, .baner .wave-btn svg, .counter_sec .counter-box img, .nearby-location-section svg, .nearby-location-section .leaflet-tile-pane img, .nearby-location-section .leaflet-shadow-pane img').forEach(function(el) {
            if (el.getAttribute('aria-hidden') !== 'true') el.setAttribute('aria-hidden', 'true');
            if (el.tagName === 'IMG' && el.getAttribute('alt') !== '') el.setAttribute('alt', '');
            if (el.tagName.toLowerCase() === 'svg' && el.getAttribute('focusable') !== 'false') el.setAttribute('focusable', 'false');
        });

        document.querySelectorAll('.slider_sec .logo-slider .slick-slide').forEach(function(slide) {
            const isCloned = slide.classList.contains('slick-cloned');
            if (!isCloned && slide.hasAttribute('aria-hidden')) {
                slide.removeAttribute('aria-hidden');
            }
        });

        document.querySelectorAll('.slider_sec .logo-slider .slick-slide img').forEach(function(img) {
            const isCloned = !!img.closest('.slick-cloned');
            if (isCloned) {
                if (img.getAttribute('alt') !== '') img.setAttribute('alt', '');
                if (img.getAttribute('aria-hidden') !== 'true') img.setAttribute('aria-hidden', 'true');
            } else {
                let alt = (img.getAttribute('alt') || '').trim();
                if (/inscurance/i.test(alt)) alt = alt.replace(/inscurance/ig, 'Insurance');
                if (!alt || /^insurance logo$/i.test(alt)) {
                    const srcName = (img.getAttribute('src') || '').split('?')[0].split('/').pop().replace(/\.[a-z0-9]+$/i, '');
                    const pretty = srcName.replace(/[-_]+/g, ' ').replace(/\d+$/, '').trim();
                    alt = pretty ? pretty.replace(/\b\w/g, function(c) { return c.toUpperCase(); }) + ' Insurance' : 'Accepted Dental Insurance Provider';
                }
                if (img.getAttribute('alt') !== alt) img.setAttribute('alt', alt);
                if (img.hasAttribute('aria-hidden')) img.removeAttribute('aria-hidden');
            }
        });

        document.querySelectorAll('.tabs-sec .content-right-svg-only > img, .tabs-sec .mobile-image-set-sage > img').forEach(function(img) {
            if (img.hasAttribute('aria-hidden')) img.removeAttribute('aria-hidden');
            const alt = (img.getAttribute('alt') || '').trim();
            if (!alt || /^patients love image$/i.test(alt) || /^group-102$/i.test(alt)) {
                img.setAttribute('alt', 'Experience the Sage Dental Difference');
            }
        });

        document.querySelectorAll('.testimonial_sec .disc .start').forEach(function(stars) {
            if (stars.getAttribute('role') !== 'img') stars.setAttribute('role', 'img');
            if (!stars.getAttribute('aria-label')) stars.setAttribute('aria-label', '5 out of 5 stars');
        });
    }

    function syncWheelTabsState(activeIndex) {
        const tabsSec = document.querySelector('section.tabs-sec');
        if (!tabsSec) return;
        const panels = Array.from(tabsSec.querySelectorAll('.content-right-svg-only[data-index]'));
        if (!panels.length) return;

        let chosen = activeIndex;
        if (!chosen) {
            const cur = panels.find(function(p) { return p.classList.contains('active'); }) || panels[0];
            chosen = cur.getAttribute('data-index');
        }

        panels.forEach(function(panel) {
            const idx = panel.getAttribute('data-index');
            const isSel = idx === String(chosen);
            if (panel.classList.contains('active') !== isSel) panel.classList.toggle('active', isSel);
            if (panel.getAttribute('role') !== 'tabpanel') panel.setAttribute('role', 'tabpanel');
            const targetId = 'sage-wheel-panel-' + idx;
            if (panel.id !== targetId) panel.id = targetId;
            const targetLabelBy = 'sage-wheel-tab-' + idx;
            if (panel.getAttribute('aria-labelledby') !== targetLabelBy) panel.setAttribute('aria-labelledby', targetLabelBy);
            if (isSel) {
                if (panel.hasAttribute('hidden')) panel.removeAttribute('hidden');
                if (panel.getAttribute('aria-hidden') !== 'false') panel.setAttribute('aria-hidden', 'false');
            } else {
                if (!panel.hasAttribute('hidden')) panel.setAttribute('hidden', '');
                if (panel.getAttribute('aria-hidden') !== 'true') panel.setAttribute('aria-hidden', 'true');
            }
        });

        const tablist = document.getElementById('sage-wheel-tablist');
        if (tablist) {
            tablist.querySelectorAll('[role="tab"]').forEach(function(tab) {
                const isSel = tab.getAttribute('data-index') === String(chosen);
                tab.setAttribute('aria-selected', isSel ? 'true' : 'false');
                tab.setAttribute('tabindex', isSel ? '0' : '-1');
            });
        }

        const svg = tabsSec.querySelector('.left svg');
        if (svg) {
            if (String(chosen) === '1') {
                svg.querySelectorAll('[id^="path-"]').forEach(function(p) {
                    p.classList.remove('active-path', 'inactive-path');
                });
            } else {
                svg.querySelectorAll('[id^="path-"]:not(#path-1)').forEach(function(p) {
                    const pIdx = (p.id || '').split('-')[1];
                    p.classList.toggle('active-path', pIdx === String(chosen));
                    p.classList.toggle('inactive-path', pIdx !== String(chosen));
                });
            }
        }
    }

    function buildHomepageWheelTabs() {
        const tabsSec = document.querySelector('section.tabs-sec');
        if (!tabsSec) return;

        const svg = tabsSec.querySelector('.left svg');
        if (svg && svg.getAttribute('aria-hidden') !== 'true') {
            svg.setAttribute('aria-hidden', 'true');
            svg.setAttribute('focusable', 'false');
        }

        const wrapper = tabsSec.querySelector('.wrapper');
        const panels = Array.from(tabsSec.querySelectorAll('.content-right-svg-only[data-index]'));
        if (!wrapper || !panels.length) return;

        // ADA-100031: Ensure visible HTML text for wheel center & Group-102 graphic
        if (!document.getElementById('sage-tabs-visible-intro')) {
            const srOld = Array.from(tabsSec.querySelectorAll('p.sage-sr-only')).find(function(p) {
                return /sage dental difference/i.test(p.textContent || '');
            });
            const isEs = (document.documentElement.lang || '').toLowerCase().indexOf('es') === 0 ||
                window.location.pathname.indexOf('/es/') === 0;
            const intro = document.createElement('div');
            intro.id = 'sage-tabs-visible-intro';
            intro.className = 'sage-tabs-visible-intro';
            intro.innerHTML =
                '<p class="sage-tabs-intro-eyebrow">' + (isEs ? 'Por qu\u00e9 los pacientes aman a Sage Dental' : 'Why Patients Love Sage Dental') + '</p>' +
                '<p class="sage-tabs-intro-title">' + (isEs ? 'Vive la diferencia de Sage Dental' : 'Experience the Sage Dental Difference') + '</p>';
            if (srOld && srOld.parentNode) {
                srOld.parentNode.replaceChild(intro, srOld);
            } else {
                wrapper.parentNode.insertBefore(intro, wrapper);
            }
        }

        if (!document.getElementById('sage-wheel-tablist')) {
            const tablist = document.createElement('div');
            tablist.id = 'sage-wheel-tablist';
            tablist.className = 'sage-wheel-tablist';
            tablist.setAttribute('role', 'tablist');
            tablist.setAttribute('aria-label', 'Why Patients Love Sage Dental');
            tablist.setAttribute('aria-orientation', 'horizontal');

            panels.forEach(function(panel) {
                const idx = panel.getAttribute('data-index');
                const heading = panel.querySelector('h2, h3');
                const text = heading ? heading.textContent.replace(/\s+/g, ' ').trim() : ('Option ' + idx);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.id = 'sage-wheel-tab-' + idx;
                btn.className = 'sage-wheel-tab';
                btn.setAttribute('role', 'tab');
                btn.setAttribute('data-index', idx);
                btn.setAttribute('aria-controls', 'sage-wheel-panel-' + idx);
                btn.textContent = text;
                btn.addEventListener('click', function() {
                    syncWheelTabsState(idx);
                });
                btn.addEventListener('keydown', function(e) {
                    const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));
                    const cur = tabs.indexOf(btn);
                    if (cur === -1) return;
                    let next = -1;
                    if (e.key === 'ArrowRight') next = (cur + 1) % tabs.length;
                    else if (e.key === 'ArrowLeft') next = (cur - 1 + tabs.length) % tabs.length;
                    else if (e.key === 'Home') next = 0;
                    else if (e.key === 'End') next = tabs.length - 1;
                    if (next >= 0) {
                        e.preventDefault();
                        const target = tabs[next];
                        syncWheelTabsState(target.getAttribute('data-index'));
                        target.focus();
                    }
                });
                tablist.appendChild(btn);
            });

            wrapper.parentNode.insertBefore(tablist, wrapper);
        }

        if (svg && svg.dataset.wheelTabSync !== 'true') {
            svg.dataset.wheelTabSync = 'true';
            svg.addEventListener('click', function(e) {
                const p = e.target.closest('[id^="path-"]');
                if (!p) return;
                const idx = (p.id || '').split('-')[1];
                setTimeout(function() { syncWheelTabsState(idx); }, 0);
            });
        }

        syncWheelTabsState();
    }

    function syncTipsCardFocusability() {
        const cards = Array.from(document.querySelectorAll('.tips_sec .loop-card'));
        if (!cards.length) return;
        let frontCard = cards.find(function(c) { return c.classList.contains('active'); }) || cards[0];
        let maxZ = -Infinity;
        cards.forEach(function(c) {
            const z = parseInt(window.getComputedStyle(c).zIndex, 10);
            if (!isNaN(z) && z > maxZ) {
                maxZ = z;
                frontCard = c;
            }
        });

        cards.forEach(function(card) {
            const isFront = card === frontCard;
            if (card.classList.contains('active') !== isFront) card.classList.toggle('active', isFront);
            const targetHidden = isFront ? 'false' : 'true';
            if (card.getAttribute('aria-hidden') !== targetHidden) card.setAttribute('aria-hidden', targetHidden);
            if ('inert' in card && card.inert !== !isFront) card.inert = !isFront;
            card.querySelectorAll('a, button').forEach(function(el) {
                if (isFront) {
                    if (el.getAttribute('tabindex') === '-1') el.removeAttribute('tabindex');
                } else if (el.getAttribute('tabindex') !== '-1') {
                    el.setAttribute('tabindex', '-1');
                }
            });
        });
    }

    function syncSlickHiddenFocusability() {
        document.querySelectorAll('.slick-slider').forEach(function(slider) {
            const isLogo = slider.classList.contains('logo-slider');
            const $ = window.jQuery;
            if ($ && slider.dataset.sageSlickFocusBound !== 'true') {
                slider.dataset.sageSlickFocusBound = 'true';
                $(slider).on('init.sageFocusSync reInit.sageFocusSync afterChange.sageFocusSync setPosition.sageFocusSync', function() {
                    setTimeout(syncSlickHiddenFocusability, 0);
                });
            }
            slider.querySelectorAll('.slick-slide').forEach(function(slide) {
                const isCloned = slide.classList.contains('slick-cloned');
                const isActive = slide.classList.contains('slick-active');
                const isHidden = isLogo
                    ? isCloned
                    : (isCloned || !isActive);

                if (isHidden) {
                    if (slide.getAttribute('aria-hidden') !== 'true') slide.setAttribute('aria-hidden', 'true');
                    if (slide.getAttribute('tabindex') !== '-1') slide.setAttribute('tabindex', '-1');
                    if ('inert' in slide && !slide.inert) slide.inert = true;
                    slide.querySelectorAll('a, button, input, select, textarea, [tabindex]').forEach(function(el) {
                        if (el.getAttribute('tabindex') !== '-1') el.setAttribute('tabindex', '-1');
                    });
                } else {
                    if (isLogo) {
                        if (slide.hasAttribute('aria-hidden')) slide.removeAttribute('aria-hidden');
                        if (slide.hasAttribute('tabindex')) slide.removeAttribute('tabindex');
                    } else {
                        if (slide.getAttribute('aria-hidden') !== 'false') slide.setAttribute('aria-hidden', 'false');
                        if (slide.querySelector('a, button') && slide.hasAttribute('tabindex')) slide.removeAttribute('tabindex');
                    }
                    if ('inert' in slide && slide.inert) slide.inert = false;
                    slide.querySelectorAll('a, button').forEach(function(el) {
                        if (el.getAttribute('tabindex') === '-1') el.removeAttribute('tabindex');
                    });
                }
            });
        });
    }

    function syncSwiperOfferSlides() {
        const swiperEl = document.querySelector('.slider-sec .my-carousel__swiper');
        if (!swiperEl) return;
        const isMobile = window.innerWidth < 768;
        swiperEl.querySelectorAll('.swiper-slide').forEach(function(slide) {
            const st = window.getComputedStyle(slide);
            const vis = isMobile
                ? slide.classList.contains('swiper-slide-active')
                : (slide.classList.contains('swiper-slide-active') || slide.classList.contains('swiper-slide-prev') || slide.classList.contains('swiper-slide-next')) && parseFloat(st.opacity) > 0.3;
            const hid = vis ? 'false' : 'true';
            if (slide.getAttribute('aria-hidden') !== hid) slide.setAttribute('aria-hidden', hid);
            if ('inert' in slide && slide.inert !== !vis) slide.inert = !vis;
            slide.querySelectorAll('a, button').forEach(function(el) {
                if (vis) {
                    if (el.getAttribute('tabindex') === '-1') el.removeAttribute('tabindex');
                } else if (el.getAttribute('tabindex') !== '-1') {
                    el.setAttribute('tabindex', '-1');
                }
            });
        });
    }

    function initHomepageMotionControls() {
        const techSlider = document.querySelector('.technology_sec .js-carousel');
        if (!techSlider) return;

        const marqueeHost = techSlider.closest('.marquee-main') || techSlider.parentElement;
        if (!marqueeHost || document.getElementById('sage-tech-pause-btn')) return;

        const controls = document.createElement('div');
        controls.className = 'sage-tech-controls';
        controls.setAttribute('role', 'group');
        controls.setAttribute('aria-label', 'Image showcase controls');

        const prevSvg = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" focusable="false"><path d="M10.5 3.5L5.5 8L10.5 12.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        const nextSvg = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" focusable="false"><path d="M5.5 3.5L10.5 8L5.5 12.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        const pauseSvg = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" focusable="false"><rect x="3.5" y="3" width="3" height="10" rx="1" fill="currentColor"/><rect x="9.5" y="3" width="3" height="10" rx="1" fill="currentColor"/></svg>';
        const playSvg = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" focusable="false"><path d="M4.5 3.2L12.5 8L4.5 12.8V3.2Z" fill="currentColor"/></svg>';

        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'sage-tech-ctrl-btn sage-tech-prev';
        prevBtn.setAttribute('aria-label', 'Previous image');
        prevBtn.innerHTML = prevSvg;

        const pauseBtn = document.createElement('button');
        pauseBtn.type = 'button';
        pauseBtn.id = 'sage-tech-pause-btn';
        pauseBtn.className = 'sage-tech-ctrl-btn sage-motion-toggle-btn';

        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'sage-tech-ctrl-btn sage-tech-next';
        nextBtn.setAttribute('aria-label', 'Next image');
        nextBtn.innerHTML = nextSvg;

        const syncPauseUI = function(paused) {
            pauseBtn.setAttribute('aria-label', paused ? 'Start image scroll' : 'Stop image scroll');
            pauseBtn.innerHTML = paused ? playSvg : pauseSvg;
        };
        syncPauseUI(techSlider.dataset.paused === 'true');

        const stepMarquee = function(dir) {
            techSlider.dataset.paused = 'true';
            syncPauseUI(true);
            if (typeof techSlider._sageStep === 'function') {
                techSlider._sageStep(dir);
            }
        };

        prevBtn.addEventListener('click', function() { stepMarquee(-1); });
        nextBtn.addEventListener('click', function() { stepMarquee(1); });
        pauseBtn.addEventListener('click', function() {
            const nextPaused = techSlider.dataset.paused !== 'true';
            techSlider.dataset.paused = nextPaused ? 'true' : 'false';
            syncPauseUI(nextPaused);
        });

        controls.appendChild(prevBtn);
        controls.appendChild(pauseBtn);
        controls.appendChild(nextBtn);
        marqueeHost.appendChild(controls);
    }

    function wireHomepageCarousels() {
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const $ = window.jQuery;

        // 1. Hero region carousel (section.baner)
        const banner = document.querySelector('section.baner');
        if (banner) {
            if (banner.getAttribute('role') !== 'region') banner.setAttribute('role', 'region');
            if (banner.getAttribute('aria-roledescription') !== 'carousel') banner.setAttribute('aria-roledescription', 'carousel');
            if (!banner.getAttribute('aria-label')) banner.setAttribute('aria-label', 'Featured dental care highlights');

            const toggleBtn = banner.querySelector('[data-hero-toggle="true"]');
            const prevBtn = banner.querySelector('[data-hero-prev="true"]');
            const nextBtn = banner.querySelector('[data-hero-next="true"]');
            const statusEl = document.getElementById('sage-hero-slide-status');

            if (toggleBtn && toggleBtn.dataset.wired !== 'true') {
                toggleBtn.dataset.wired = 'true';
                const syncHeroToggleUI = function(paused) {
                    toggleBtn.setAttribute('aria-label', paused ? 'Start slide rotation' : 'Stop slide rotation');
                    toggleBtn.innerHTML = paused ? '&#9654;' : '&#10074;&#10074;';
                    if (statusEl) statusEl.setAttribute('aria-live', paused ? 'polite' : 'off');
                };
                if (reduced) syncHeroToggleUI(true);
                toggleBtn.addEventListener('click', function() {
                    const ctrl = window.__sageHeroControl;
                    if (!ctrl) return;
                    const wantPause = !ctrl.isPaused();
                    if (wantPause) ctrl.pause();
                    else ctrl.play();
                    syncHeroToggleUI(wantPause);
                });
            }
            if (prevBtn && prevBtn.dataset.wired !== 'true') {
                prevBtn.dataset.wired = 'true';
                prevBtn.addEventListener('click', function() {
                    const ctrl = window.__sageHeroControl;
                    if (!ctrl) return;
                    ctrl.pause();
                    ctrl.setSlide(ctrl.currentIndex - 1);
                    if (toggleBtn) {
                        toggleBtn.setAttribute('aria-label', 'Start slide rotation');
                        toggleBtn.innerHTML = '&#9654;';
                    }
                    if (statusEl) statusEl.setAttribute('aria-live', 'polite');
                });
            }
            if (nextBtn && nextBtn.dataset.wired !== 'true') {
                nextBtn.dataset.wired = 'true';
                nextBtn.addEventListener('click', function() {
                    const ctrl = window.__sageHeroControl;
                    if (!ctrl) return;
                    ctrl.pause();
                    ctrl.setSlide(ctrl.currentIndex + 1);
                    if (toggleBtn) {
                        toggleBtn.setAttribute('aria-label', 'Start slide rotation');
                        toggleBtn.innerHTML = '&#9654;';
                    }
                    if (statusEl) statusEl.setAttribute('aria-live', 'polite');
                });
            }
        }

        // 2. Easy Savings for Starters Swiper carousel (.slider-sec)
        const offersWrapper = document.querySelector('.slider-sec .my-carousel__swiper');
        if (offersWrapper) {
            const origSlides = Array.from(offersWrapper.querySelectorAll('.swiper-slide:not(.swiper-slide-duplicate)'));
            origSlides.forEach(function(slide, idx) {
                if (slide.getAttribute('role') !== 'group') slide.setAttribute('role', 'group');
                if (slide.getAttribute('aria-roledescription') !== 'slide') slide.setAttribute('aria-roledescription', 'slide');
                const cap = slide.querySelector('.sage-offer-card-label');
                const name = (idx + 1) + ' of ' + origSlides.length + (cap ? ': ' + cap.textContent.trim() : '');
                if (slide.getAttribute('aria-label') !== name) slide.setAttribute('aria-label', name);
            });
            const swWrap = offersWrapper.querySelector('.swiper-wrapper');
            if (swWrap && !swWrap.hasAttribute('aria-live')) {
                swWrap.setAttribute('aria-atomic', 'false');
                swWrap.setAttribute('aria-live', 'polite');
            }
            const offersToggle = offersWrapper.querySelector('[data-offers-toggle="true"]');
            if (offersToggle && offersToggle.dataset.wired !== 'true') {
                offersToggle.dataset.wired = 'true';
                let offersTimer = null;
                offersToggle.addEventListener('click', function() {
                    if (offersTimer) {
                        clearInterval(offersTimer);
                        offersTimer = null;
                        offersToggle.setAttribute('aria-label', 'Start slide rotation');
                        offersToggle.innerHTML = '&#9654;';
                        if (swWrap) swWrap.setAttribute('aria-live', 'polite');
                    } else {
                        offersToggle.setAttribute('aria-label', 'Stop slide rotation');
                        offersToggle.innerHTML = '&#10074;&#10074;';
                        if (swWrap) swWrap.setAttribute('aria-live', 'off');
                        offersTimer = setInterval(function() {
                            const next = offersWrapper.querySelector('.my-carousel__control--next');
                            if (next) next.click();
                        }, 4000);
                    }
                });
            }
        }

        // 3. Supported Insurance Providers carousel (section.slider_sec)
        const logoSec = document.querySelector('section.slider_sec');
        const logoSlider = logoSec ? logoSec.querySelector('.logo-slider') : null;
        if (logoSec && logoSlider) {
            if (logoSec.getAttribute('role') !== 'region') logoSec.setAttribute('role', 'region');
            if (logoSec.getAttribute('aria-roledescription') !== 'carousel') logoSec.setAttribute('aria-roledescription', 'carousel');
            if (!logoSec.getAttribute('aria-label')) logoSec.setAttribute('aria-label', 'Accepted dental insurance providers');

            const getTrack = function() { return logoSlider.querySelector('.slick-track'); };
            const syncLogoAria = function() {
                fixHomepageImageFunctions();
                const trk = getTrack();
                const isSliderPaused = logoSlider.classList.contains('sage-motion-paused') || !!(reduced && !logoSec.querySelector('.sage-logo-controls'));
                if (trk) {
                    trk.setAttribute('aria-atomic', 'false');
                    trk.setAttribute('aria-live', isSliderPaused ? 'polite' : 'off');
                }
                const realLogosNow = Array.from(logoSlider.querySelectorAll('.slick-slide:not(.slick-cloned)'));
                realLogosNow.forEach(function(slide, i) {
                    if (slide.getAttribute('role') !== 'group') slide.setAttribute('role', 'group');
                    if (slide.getAttribute('aria-roledescription') !== 'slide') slide.setAttribute('aria-roledescription', 'slide');
                    const img = slide.querySelector('img');
                    const alt = img ? img.getAttribute('alt') : '';
                    const label = (i + 1) + ' of ' + realLogosNow.length + (alt ? ': ' + alt : '');
                    if (slide.getAttribute('aria-label') !== label) slide.setAttribute('aria-label', label);
                });
            };
            if ($) {
                const $lsInit = $(logoSlider);
                $lsInit.off('init.sageLogoA11y reInit.sageLogoA11y afterChange.sageLogoA11y setPosition.sageLogoA11y')
                    .on('init.sageLogoA11y reInit.sageLogoA11y afterChange.sageLogoA11y setPosition.sageLogoA11y', function() {
                        syncLogoAria();
                    });
                try {
                    const sInit = $lsInit.slick('getSlick');
                    const realCount = logoSlider.querySelectorAll('.slick-slide:not(.slick-cloned)').length;
                    if (sInit && realCount > 1 && sInit.options && sInit.options.slidesToShow >= realCount) {
                        const fitShow = Math.max(1, realCount - 1);
                        if (!sInit.activeBreakpoint && sInit.originalSettings) {
                            sInit.originalSettings.slidesToShow = fitShow;
                        }
                        $lsInit.slick('slickSetOption', 'slidesToShow', fitShow, true);
                    }
                } catch (e) {}
            }
            syncLogoAria();
            const realLogos = Array.from(logoSlider.querySelectorAll('.slick-slide:not(.slick-cloned)'));

            if (!logoSec.querySelector('.sage-logo-controls') && $ && realLogos.length > 1) {
                const wrap = document.createElement('div');
                wrap.className = 'sage-carousel-controls sage-logo-controls';
                wrap.innerHTML =
                    '<button type="button" class="sage-carousel-prev" aria-label="Previous insurance provider"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="21" viewBox="0 0 12 21" fill="none" aria-hidden="true"><path d="M10.2417 19.4834L1 10.2417L10.2417 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>' +
                    '<button type="button" class="sage-carousel-toggle" aria-label="Stop slide rotation">&#10074;&#10074;</button>' +
                    '<button type="button" class="sage-carousel-next" aria-label="Next insurance provider"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="21" viewBox="0 0 12 21" fill="none" aria-hidden="true"><path d="M1 19.4834L10.2417 10.2417L1 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
                logoSec.appendChild(wrap);

                const pBtn = wrap.querySelector('.sage-carousel-prev');
                const tBtn = wrap.querySelector('.sage-carousel-toggle');
                const nBtn = wrap.querySelector('.sage-carousel-next');
                let paused = !!reduced;
                let stepTimer = null;
                const pauseLogoSlider = function() {
                    const $ls = $(logoSlider);
                    const sObj = $ls.slick('getSlick');
                    const trk = getTrack();
                    $ls.slick('slickPause');
                    if (sObj) sObj.animating = false;
                    if (trk) {
                        trk.style.transform = window.getComputedStyle(trk).transform;
                        trk.style.transition = 'none';
                        trk.setAttribute('aria-live', 'polite');
                    }
                    logoSlider.classList.add('sage-motion-paused');
                };
                const stepLogoSlider = function(dir) {
                    try {
                        if (stepTimer) clearTimeout(stepTimer);
                        paused = true;
                        tBtn.setAttribute('aria-label', 'Start slide rotation');
                        tBtn.innerHTML = '&#9654;';
                        const $ls = $(logoSlider);
                        const sObj = $ls.slick('getSlick');
                        const trk = getTrack();
                        $ls.slick('slickPause');
                        if (sObj) {
                            sObj.animating = false;
                            if (sObj.options) {
                                sObj.options.speed = 300;
                                sObj.options.cssEase = 'ease';
                            }
                        }
                        if (trk) {
                            trk.style.transition = '';
                        }
                        $ls.slick(dir < 0 ? 'slickPrev' : 'slickNext');
                        stepTimer = setTimeout(function() {
                            const sCur = $ls.slick('getSlick');
                            if (sCur) sCur.animating = false;
                            pauseLogoSlider();
                        }, 320);
                    } catch (e) {}
                };
                if (paused) {
                    try { pauseLogoSlider(); } catch (e) {}
                    tBtn.setAttribute('aria-label', 'Start slide rotation');
                    tBtn.innerHTML = '&#9654;';
                } else {
                    try {
                        const $lsStart = $(logoSlider);
                        const sStart = $lsStart.slick('getSlick');
                        if (sStart) sStart.animating = false;
                        $lsStart.slick('slickPlay');
                    } catch (e) {}
                }
                pBtn.addEventListener('click', function() { stepLogoSlider(-1); });
                nBtn.addEventListener('click', function() { stepLogoSlider(1); });
                tBtn.addEventListener('click', function() {
                    paused = !paused;
                    if (stepTimer) clearTimeout(stepTimer);
                    try {
                        const $ls = $(logoSlider);
                        const sObj = $ls.slick('getSlick');
                        const trk = getTrack();
                        if (paused) {
                            pauseLogoSlider();
                        } else {
                            if (sObj) {
                                sObj.animating = false;
                                sObj.paused = false;
                                if (sObj.options) {
                                    sObj.options.speed = 7000;
                                    sObj.options.cssEase = 'linear';
                                }
                            }
                            if (trk) {
                                trk.style.transition = '';
                                trk.style.transform = '';
                                trk.setAttribute('aria-live', 'off');
                            }
                            logoSlider.classList.remove('sage-motion-paused');
                            $ls.slick('slickPlay');
                        }
                    } catch (e) {}
                    tBtn.setAttribute('aria-label', paused ? 'Start slide rotation' : 'Stop slide rotation');
                    tBtn.innerHTML = paused ? '&#9654;' : '&#10074;&#10074;';
                });
            }
        }

        // 7. Location Details: Meet The Team carousel (.single-location-meet-members)
        const teamSec = document.querySelector('.single-location-meet-members');
        const teamSlider = teamSec ? teamSec.querySelector('.sage-dentists-slider') : null;
        if (teamSec && teamSlider) {
            const teamHeading = teamSec.querySelector('.top-title h2');
            if (teamHeading && !teamHeading.id) teamHeading.id = 'sage-location-team-heading';
            if (teamSec.getAttribute('role') !== 'region') teamSec.setAttribute('role', 'region');
            if (teamSec.getAttribute('aria-roledescription') !== 'carousel') teamSec.setAttribute('aria-roledescription', 'carousel');
            if (teamHeading && !teamSec.getAttribute('aria-labelledby')) teamSec.setAttribute('aria-labelledby', teamHeading.id);

            const syncTeamAria = function() {
                const trk = teamSlider.querySelector('.slick-track');
                if (trk) {
                    trk.setAttribute('aria-atomic', 'false');
                    if (!trk.hasAttribute('aria-live')) trk.setAttribute('aria-live', 'polite');
                }
                const realMembers = Array.from(teamSlider.querySelectorAll('.slick-slide:not(.slick-cloned)'));
                realMembers.forEach(function(slide, i) {
                    if (slide.getAttribute('role') !== 'group') slide.setAttribute('role', 'group');
                    if (slide.getAttribute('aria-roledescription') !== 'slide') slide.setAttribute('aria-roledescription', 'slide');
                    const h3 = slide.querySelector('h3');
                    const lbl = (i + 1) + ' of ' + realMembers.length + (h3 ? ': ' + h3.textContent.trim() : '');
                    if (slide.getAttribute('aria-label') !== lbl) slide.setAttribute('aria-label', lbl);
                });
                const prevArrow = teamSlider.querySelector('button.slick-prev');
                if (prevArrow) {
                    prevArrow.setAttribute('type', 'button');
                    prevArrow.setAttribute('aria-label', 'Previous team member');
                }
                const nextArrow = teamSlider.querySelector('button.slick-next');
                if (nextArrow) {
                    nextArrow.setAttribute('type', 'button');
                    nextArrow.setAttribute('aria-label', 'Next team member');
                }
            };
            if ($) {
                $(teamSlider).off('init.sageTeamA11y reInit.sageTeamA11y afterChange.sageTeamA11y setPosition.sageTeamA11y')
                    .on('init.sageTeamA11y reInit.sageTeamA11y afterChange.sageTeamA11y setPosition.sageTeamA11y', syncTeamAria);
            }
            syncTeamAria();

            const teamHost = teamSlider.parentElement;
            if (teamHost && !teamHost.querySelector('.sage-team-controls') && teamSlider.querySelectorAll('.slick-slide:not(.slick-cloned)').length > 1) {
                const wrap = document.createElement('div');
                wrap.className = 'sage-carousel-controls sage-team-controls';
                wrap.innerHTML = '<button type="button" class="sage-carousel-toggle" data-team-toggle="true" aria-label="Start slide rotation">&#9654;</button>';
                teamHost.appendChild(wrap);

                const tToggle = wrap.querySelector('.sage-carousel-toggle');
                let teamTimer = null;
                const stopTeamRotation = function() {
                    if (teamTimer) {
                        clearInterval(teamTimer);
                        teamTimer = null;
                    }
                    tToggle.setAttribute('aria-label', 'Start slide rotation');
                    tToggle.innerHTML = '&#9654;';
                    const trk = teamSlider.querySelector('.slick-track');
                    if (trk) trk.setAttribute('aria-live', 'polite');
                };
                tToggle.addEventListener('click', function() {
                    if (teamTimer) {
                        stopTeamRotation();
                    } else {
                        tToggle.setAttribute('aria-label', 'Stop slide rotation');
                        tToggle.innerHTML = '&#10074;&#10074;';
                        const trk = teamSlider.querySelector('.slick-track');
                        if (trk) trk.setAttribute('aria-live', 'off');
                        teamTimer = setInterval(function() {
                            if ($) { try { $(teamSlider).slick('slickNext'); } catch (e) {} }
                        }, 5000);
                    }
                });
                teamSlider.querySelectorAll('button.slick-prev, button.slick-next').forEach(function(btn) {
                    btn.addEventListener('click', stopTeamRotation);
                });
            }
        }

        // 8. Location Details: Specializes In carousel (.services.sage-services .new_location_slider)
        const locSpecSec = document.querySelector('.services.sage-services');
        const locSpecRegion = locSpecSec ? locSpecSec.querySelector('.data-serice-ul') : null;
        const locSpecSlider = locSpecRegion ? locSpecRegion.querySelector('.new_location_slider') : null;
        if (locSpecSec && locSpecRegion && locSpecSlider) {
            const locSpecHeading = locSpecSec.querySelector('.top-title h2');
            if (locSpecHeading && !locSpecHeading.id) locSpecHeading.id = 'sage-location-specializes-heading';
            if (locSpecRegion.getAttribute('role') !== 'region') locSpecRegion.setAttribute('role', 'region');
            if (locSpecRegion.getAttribute('aria-roledescription') !== 'carousel') locSpecRegion.setAttribute('aria-roledescription', 'carousel');
            if (locSpecHeading && !locSpecRegion.getAttribute('aria-labelledby')) locSpecRegion.setAttribute('aria-labelledby', locSpecHeading.id);

            const syncSpecAria = function() {
                const trk = locSpecSlider.querySelector('.slick-track');
                if (trk) {
                    trk.setAttribute('aria-atomic', 'false');
                    if (!trk.hasAttribute('aria-live')) trk.setAttribute('aria-live', 'polite');
                }
                const realLocSpecs = Array.from(locSpecSlider.querySelectorAll('.slick-slide:not(.slick-cloned)'));
                realLocSpecs.forEach(function(slide, i) {
                    if (slide.getAttribute('role') !== 'group') slide.setAttribute('role', 'group');
                    if (slide.getAttribute('aria-roledescription') !== 'slide') slide.setAttribute('aria-roledescription', 'slide');
                    const h3 = slide.querySelector('h3');
                    const lbl = (i + 1) + ' of ' + realLocSpecs.length + (h3 ? ': ' + h3.textContent.trim() : '');
                    if (slide.getAttribute('aria-label') !== lbl) slide.setAttribute('aria-label', lbl);
                });
            };
            if ($) {
                $(locSpecSlider).off('init.sageSpecA11y reInit.sageSpecA11y afterChange.sageSpecA11y setPosition.sageSpecA11y')
                    .on('init.sageSpecA11y reInit.sageSpecA11y afterChange.sageSpecA11y setPosition.sageSpecA11y', syncSpecAria);
            }
            syncSpecAria();

            const specToggle = locSpecRegion.querySelector('[data-specialties-toggle="true"]');
            if (specToggle && specToggle.dataset.wired !== 'true') {
                specToggle.dataset.wired = 'true';
                let specTimer = null;
                const stopSpecRotation = function() {
                    if (specTimer) {
                        clearInterval(specTimer);
                        specTimer = null;
                    }
                    specToggle.setAttribute('aria-label', 'Start slide rotation');
                    specToggle.innerHTML = '&#9654;';
                    const trk = locSpecSlider.querySelector('.slick-track');
                    if (trk) trk.setAttribute('aria-live', 'polite');
                };
                specToggle.addEventListener('click', function() {
                    if (specTimer) {
                        stopSpecRotation();
                    } else {
                        specToggle.setAttribute('aria-label', 'Stop slide rotation');
                        specToggle.innerHTML = '&#10074;&#10074;';
                        const trk = locSpecSlider.querySelector('.slick-track');
                        if (trk) trk.setAttribute('aria-live', 'off');
                        specTimer = setInterval(function() {
                            if ($) { try { $(locSpecSlider).slick('slickNext'); } catch (e) {} }
                        }, 5000);
                    }
                });
                locSpecRegion.querySelectorAll('.prev_arrow_p, .next_arrow_n').forEach(function(btn) {
                    if (btn.dataset.sageSpecArrowBound === 'true') return;
                    btn.dataset.sageSpecArrowBound = 'true';
                    btn.addEventListener('click', function() {
                        if (specTimer) stopSpecRotation();
                    });
                });
            }
        }

        // 4. Testimonials carousel (section.testimonial_sec)
        const testSec = document.querySelector('section.testimonial_sec');
        const testSlider = testSec ? testSec.querySelector('.testimonial_slider') : null;
        if (testSec && testSlider) {
            const track = testSlider.querySelector('.slick-track');
            if (track) {
                track.setAttribute('aria-atomic', 'false');
                if (!track.hasAttribute('aria-live')) track.setAttribute('aria-live', reduced ? 'polite' : 'off');
            }
            const realTestSlides = Array.from(testSlider.querySelectorAll('.slick-slide:not(.slick-cloned)'));
            realTestSlides.forEach(function(slide, i) {
                if (slide.getAttribute('role') !== 'group') slide.setAttribute('role', 'group');
                if (slide.getAttribute('aria-roledescription') !== 'slide') slide.setAttribute('aria-roledescription', 'slide');
                const author = slide.querySelector('.testimonial-author, h4');
                const label = (i + 1) + ' of ' + realTestSlides.length + (author ? ': ' + author.textContent.trim() : '');
                if (slide.getAttribute('aria-label') !== label) slide.setAttribute('aria-label', label);
            });

            testSec.querySelectorAll('.slider_btn').forEach(function(btnBar) {
                if (btnBar.querySelector('.sage-carousel-toggle') || !$) return;
                const toggle = document.createElement('button');
                toggle.type = 'button';
                toggle.className = 'slick_btn sage-carousel-toggle';
                toggle.setAttribute('aria-label', reduced ? 'Start slide rotation' : 'Stop slide rotation');
                toggle.innerHTML = reduced ? '&#9654;' : '&#10074;&#10074;';
                if (reduced) { try { $(testSlider).slick('slickPause'); } catch (e) {} }
                toggle.addEventListener('click', function() {
                    const nowPaused = toggle.getAttribute('aria-label') === 'Stop slide rotation';
                    try { $(testSlider).slick(nowPaused ? 'slickPause' : 'slickPlay'); } catch (e) {}
                    testSec.querySelectorAll('.sage-carousel-toggle').forEach(function(b) {
                        b.setAttribute('aria-label', nowPaused ? 'Start slide rotation' : 'Stop slide rotation');
                        b.innerHTML = nowPaused ? '&#9654;' : '&#10074;&#10074;';
                    });
                    if (track) track.setAttribute('aria-live', nowPaused ? 'polite' : 'off');
                });
                const nextBtn = btnBar.querySelector('.right_arrow');
                if (nextBtn) btnBar.insertBefore(toggle, nextBtn);
                else btnBar.appendChild(toggle);
            });
        }

        // 5. Sage Tips carousel (section.cards-loop-sec.tips_sec)
        const tipsSec = document.querySelector('section.tips_sec');
        if (tipsSec) {
            const tipsCards = Array.from(tipsSec.querySelectorAll('.loop-card'));
            tipsCards.forEach(function(card, idx) {
                if (card.getAttribute('role') !== 'group') card.setAttribute('role', 'group');
                if (card.getAttribute('aria-roledescription') !== 'slide') card.setAttribute('aria-roledescription', 'slide');
                const h3 = card.querySelector('h3');
                const lbl = (idx + 1) + ' of ' + tipsCards.length + (h3 ? ': ' + h3.textContent.trim() : '');
                if (card.getAttribute('aria-label') !== lbl) card.setAttribute('aria-label', lbl);
            });
            const tipBtns = tipsSec.querySelector('.slider_btn_card');
            if (tipBtns && !tipBtns.querySelector('.sage-carousel-toggle')) {
                const toggle = document.createElement('button');
                toggle.type = 'button';
                toggle.className = 'slick_btn sage-carousel-toggle';
                toggle.setAttribute('aria-label', 'Start slide rotation');
                toggle.innerHTML = '&#9654;';
                let tipTimer = null;
                const wrapEl = tipsSec.querySelector('.loop-wrapper');
                toggle.addEventListener('click', function() {
                    if (tipTimer) {
                        clearInterval(tipTimer);
                        tipTimer = null;
                        toggle.setAttribute('aria-label', 'Start slide rotation');
                        toggle.innerHTML = '&#9654;';
                        if (wrapEl) wrapEl.setAttribute('aria-live', 'polite');
                    } else {
                        toggle.setAttribute('aria-label', 'Stop slide rotation');
                        toggle.innerHTML = '&#10074;&#10074;';
                        if (wrapEl) wrapEl.setAttribute('aria-live', 'off');
                        tipTimer = setInterval(function() {
                            const n = tipsSec.querySelector('.arrow-next');
                            if (n) n.click();
                        }, 5000);
                    }
                });
                const nextBtn = tipBtns.querySelector('.arrow-next');
                if (nextBtn) tipBtns.insertBefore(toggle, nextBtn);
                else tipBtns.appendChild(toggle);
            }
        }

        // 6. General Dentistry mobile carousel (.all_services_sec)
        const mobileWrap = document.querySelector('.all_services_sec .mobile-card-wrap');
        const mobileToggle = document.querySelector('.all_services_sec [data-carousel-target=".mobile-card-wrap"]');
        const specSec = document.querySelector('.all_services_sec');
        if (specSec && mobileWrap) {
            const specHeading = specSec.querySelector('h2');
            if (specHeading && !specHeading.id) specHeading.id = 'sage-specialties-heading';
            const specContainer = specSec.querySelector('.container_main');
            if (specContainer && window.innerWidth <= 991) {
                specContainer.setAttribute('role', 'region');
                specContainer.setAttribute('aria-roledescription', 'carousel');
                if (specHeading) specContainer.setAttribute('aria-labelledby', specHeading.id);
            } else if (specContainer) {
                specContainer.removeAttribute('role');
                specContainer.removeAttribute('aria-roledescription');
                specContainer.removeAttribute('aria-labelledby');
            }
        }
        if (mobileWrap && $) {
            const realSpecs = Array.from(mobileWrap.querySelectorAll('.slick-slide:not(.slick-cloned)'));
            realSpecs.forEach(function(slide, i) {
                if (slide.getAttribute('role') !== 'group') slide.setAttribute('role', 'group');
                if (slide.getAttribute('aria-roledescription') !== 'slide') slide.setAttribute('aria-roledescription', 'slide');
                const h3 = slide.querySelector('h3');
                const lbl = (i + 1) + ' of ' + realSpecs.length + (h3 ? ': ' + h3.textContent.trim() : '');
                if (slide.getAttribute('aria-label') !== lbl) slide.setAttribute('aria-label', lbl);
            });
            if (mobileToggle && mobileToggle.dataset.wired !== 'true') {
                mobileToggle.dataset.wired = 'true';
                let mPaused = !!reduced;
                if (mPaused) {
                    try { $(mobileWrap).slick('slickPause'); } catch (e) {}
                    mobileToggle.setAttribute('aria-label', 'Start slide rotation');
                    mobileToggle.innerHTML = '&#9654;';
                }
                mobileToggle.addEventListener('click', function() {
                    mPaused = !mPaused;
                    try { $(mobileWrap).slick(mPaused ? 'slickPause' : 'slickPlay'); } catch (e) {}
                    mobileToggle.setAttribute('aria-label', mPaused ? 'Start slide rotation' : 'Stop slide rotation');
                    mobileToggle.innerHTML = mPaused ? '&#9654;' : '&#10074;&#10074;';
                });
            }
        }
    }

    function initHomepageAccessibility() {
        if (homeSyncing || (!document.querySelector('section.baner') && !document.querySelector('.slider-sec') && !document.querySelector('.testimonial_sec') && !document.querySelector('section.tabs-sec') && !document.querySelector('.tips_sec') && !document.querySelector('.technology_sec') && !document.querySelector('.service-page-scroll-sec') && !document.querySelector('.animate-btn-main'))) return;
        homeSyncing = true;
        try {
            fixHomepageOfferLinks();
            fixHomepageImageFunctions();
            buildHomepageWheelTabs();
            syncTipsCardFocusability();
            syncSwiperOfferSlides();
            syncSlickHiddenFocusability();
            initHomepageMotionControls();
            wireHomepageCarousels();
        } finally {
            homeSyncing = false;
        }
    }

    // ============================================================
    // STEP 9: WATCH FOR DYNAMIC CHANGES
    // ============================================================
    function watchForChanges() {
        let mutTimer = null;
        const observer = new MutationObserver(function() {
            if (mutTimer) return;
            mutTimer = setTimeout(function() {
                mutTimer = null;
                ensureDisclosureStructure();
                document.querySelectorAll('.menu-item-has-children .icon:not([data-icon-fixed="true"]), .menu-item-has-children .sub-menu-icon:not([data-icon-fixed="true"])').forEach(function() {
                    fixIcons();
                    fixLinks();
                    fixSubmenuNavigation();
                });
                fixIframeTitles();
                stopInfinitePhoneAnimations();
                fixJoinNowDecorativeImages();
                fixLocationsCounterTag();
                fixLocationsSortLabel();
                fixLocationsSearchButtons();
                fixClinicMapPopupDialog();
                fixMapMarkerAccessibleNames();
                fixLocationDecorativeMedia();
                initBookNowAccessibility();
                initHomepageAccessibility();
                setHeaderOffset();
            }, 120);
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['class', 'style']
        });
    }

    // ============================================================
    // STEP 10: RUN
    // ============================================================
    function replaceHeadingTag(el, nextTag) {
        if (!el || !el.parentNode) return el;
        const wanted = String(nextTag || '').toUpperCase();
        if (!wanted || el.tagName === wanted) return el;
        const replacement = document.createElement(wanted.toLowerCase());
        Array.from(el.attributes).forEach(function(attr) {
            replacement.setAttribute(attr.name, attr.value);
        });
        while (el.firstChild) {
            replacement.appendChild(el.firstChild);
        }
        el.parentNode.replaceChild(replacement, el);
        return replacement;
    }

    function fixLocationsCounterTag() {
        document.querySelectorAll('.main-wrapper h2.find-lication-title').forEach(function(titleHeading) {
            replaceHeadingTag(titleHeading, 'h1');
        });

        const counters = document.querySelectorAll('[id="total-locations"]');
        if (!counters.length) return;

        counters.forEach(function(node) {
            const counter = node.tagName === 'H3' ? replaceHeadingTag(node, 'h2') : node;
            if (counter.dataset.sageCounterObserved !== 'true') {
                counter.dataset.sageCounterObserved = 'true';
                const boxObserver = new MutationObserver(function() {
                    if (counter.querySelector('b')) {
                        fixLocationsCounterTag();
                    }
                });
                boxObserver.observe(counter, { childList: true, subtree: true });
            }

            const bolds = counter.querySelectorAll('b');
            bolds.forEach(function(bEl) {
                const strong = document.createElement('strong');
                strong.className = 'sage-locations-count-strong';
                strong.textContent = bEl.textContent;
                bEl.parentNode.replaceChild(strong, bEl);

                // Keep cached jQuery references to the detached <b> synced into all live <strong> elements
                if (!bEl._sageMirrorObserver) {
                    bEl._sageMirrorObserver = new MutationObserver(function() {
                        const text = bEl.textContent;
                        document.querySelectorAll('[id="total-locations"] strong').forEach(function(s) {
                            if (s.textContent !== text) s.textContent = text;
                        });
                    });
                    bEl._sageMirrorObserver.observe(bEl, { childList: true, characterData: true, subtree: true });
                }
            });
        });
    }

    let clinicPopupCounter = 0;
    let lastClinicPopupTrigger = null;
    let lastFocusedPopupEl = null;

    function getClinicPopupFocusables(popupEl) {
        if (!popupEl) return [];
        return Array.from(popupEl.querySelectorAll(
            'button:not(:disabled), a[href], input:not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])'
        )).filter(function(el) {
            const st = window.getComputedStyle(el);
            const r = el.getBoundingClientRect();
            return st.display !== 'none' && st.visibility !== 'hidden' && r.width > 0 && r.height > 0;
        });
    }

    function enhanceClinicPopupNode(popupEl) {
        if (!popupEl || popupEl.classList.contains('leaflet-popup') === false) return;
        fixLocationDecorativeMedia(popupEl);

        if (popupEl.getAttribute('role') !== 'dialog') popupEl.setAttribute('role', 'dialog');
        if (popupEl.getAttribute('aria-modal') !== 'true') popupEl.setAttribute('aria-modal', 'true');
        if (popupEl.getAttribute('tabindex') !== '-1') popupEl.setAttribute('tabindex', '-1');

        const titleEl = popupEl.querySelector('.clinic-popup-title, .popup-title, h3, h2');
        if (titleEl && titleEl.textContent.trim()) {
            if (!titleEl.id) {
                clinicPopupCounter += 1;
                titleEl.id = 'clinic-popup-dialog-title-' + clinicPopupCounter;
            }
            if (popupEl.getAttribute('aria-labelledby') !== titleEl.id) {
                popupEl.setAttribute('aria-labelledby', titleEl.id);
            }
            if (popupEl.hasAttribute('aria-label')) popupEl.removeAttribute('aria-label');
        } else {
            if (popupEl.hasAttribute('aria-labelledby')) popupEl.removeAttribute('aria-labelledby');
            if (popupEl.getAttribute('aria-label') !== 'Location details') {
                popupEl.setAttribute('aria-label', 'Location details');
            }
        }

        const descEl = popupEl.querySelector('.clinic-popup-address-row, .clinic-popup-address-text');
        if (descEl && descEl.textContent.trim()) {
            if (!descEl.id) {
                clinicPopupCounter += 1;
                descEl.id = 'clinic-popup-dialog-desc-' + clinicPopupCounter;
            }
            if (popupEl.getAttribute('aria-describedby') !== descEl.id) {
                popupEl.setAttribute('aria-describedby', descEl.id);
            }
        }

        const closeBtn = popupEl.querySelector('.leaflet-popup-close-button');
        if (closeBtn) {
            if (closeBtn.getAttribute('role') !== 'button') closeBtn.setAttribute('role', 'button');
            if (closeBtn.getAttribute('aria-label') !== 'Close dialog') closeBtn.setAttribute('aria-label', 'Close dialog');
            if (closeBtn.getAttribute('tabindex') !== '0') closeBtn.setAttribute('tabindex', '0');
            if (closeBtn.dataset.sageCloseWired !== 'true') {
                closeBtn.dataset.sageCloseWired = 'true';
                closeBtn.addEventListener('keydown', function(e) {
                    if (e.key === ' ' || e.key === 'Enter') {
                        e.preventDefault();
                        closeBtn.click();
                    }
                });
            }
        }

        if (lastFocusedPopupEl !== popupEl) {
            lastFocusedPopupEl = popupEl;
            setTimeout(function() {
                if (!document.contains(popupEl)) return;
                if (popupEl.contains(document.activeElement) && document.activeElement !== popupEl) return;
                const focusables = getClinicPopupFocusables(popupEl);
                const target = focusables[0] || popupEl;
                try {
                    target.focus({ preventScroll: true });
                } catch (err) {
                    target.focus();
                }
            }, 60);
        }
    }

    function fixClinicMapPopupDialog() {
        const popups = Array.from(document.querySelectorAll('.leaflet-popup'));
        if (popups.length) {
            popups.forEach(enhanceClinicPopupNode);
        } else if (lastFocusedPopupEl) {
            lastFocusedPopupEl = null;
            const restoreTarget = lastClinicPopupTrigger;
            if (restoreTarget && document.contains(restoreTarget)) {
                setTimeout(function() {
                    try {
                        restoreTarget.focus({ preventScroll: true });
                    } catch (err) {
                        restoreTarget.focus();
                    }
                }, 30);
            }
        }

        if (document.documentElement.dataset.sageLeafletModalBound === 'true') return;
        document.documentElement.dataset.sageLeafletModalBound = 'true';

        document.addEventListener('pointerdown', function(e) {
            const trigger = e.target && e.target.closest ? e.target.closest('.leaflet-marker-icon, .clickable-clinic, .clinic-card a, .clinic-card button') : null;
            if (trigger) lastClinicPopupTrigger = trigger;
        }, true);

        document.addEventListener('click', function(e) {
            if (e.target && e.target.closest && e.target.closest('.leaflet-marker-icon, .clickable-clinic, .leaflet-popup-close-button')) {
                setTimeout(fixClinicMapPopupDialog, 50);
            }
        }, true);

        document.addEventListener('keydown', function(e) {
            const marker = e.target && e.target.closest ? e.target.closest('.leaflet-marker-icon') : null;
            if (marker && (e.key === 'Enter' || e.key === ' ')) {
                lastClinicPopupTrigger = marker;
                if (e.key === ' ') {
                    e.preventDefault();
                    marker.click();
                    return;
                }
            }

            const activePopups = Array.from(document.querySelectorAll('.leaflet-popup[role="dialog"]')).filter(function(p) {
                const r = p.getBoundingClientRect();
                return window.getComputedStyle(p).display !== 'none' && r.width > 0 && r.height > 0;
            });
            if (!activePopups.length) return;
            const activePopup = activePopups[activePopups.length - 1];

            if (e.key === 'Escape') {
                const closeBtn = activePopup.querySelector('.leaflet-popup-close-button');
                if (closeBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeBtn.click();
                }
                return;
            }

            if (e.key === 'Tab') {
                const focusables = getClinicPopupFocusables(activePopup);
                if (!focusables.length) return;
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                const active = document.activeElement;

                if (!activePopup.contains(active)) {
                    e.preventDefault();
                    e.stopPropagation();
                    first.focus({ preventScroll: true });
                } else if (e.shiftKey && (active === first || active === activePopup)) {
                    e.preventDefault();
                    e.stopPropagation();
                    last.focus({ preventScroll: true });
                } else if (!e.shiftKey && active === last) {
                    e.preventDefault();
                    e.stopPropagation();
                    first.focus({ preventScroll: true });
                }
            }
        }, true);
    }

    // ADA-100067: Mark location card and popup images and decorative icons as decorative
    function fixLocationDecorativeMedia(root) {
        const scope = root || document;
        scope.querySelectorAll('.all-location-content-box img, .clinic-card img, .clinic-popup-card img').forEach(function(img) {
            if (img.getAttribute('alt') !== '') {
                img.setAttribute('alt', '');
            }
        });
        scope.querySelectorAll('.all-location-content-box svg, .clinic-card svg, .clinic-popup-card svg').forEach(function(svg) {
            if (svg.getAttribute('aria-hidden') !== 'true') {
                svg.setAttribute('aria-hidden', 'true');
            }
            if (svg.getAttribute('focusable') !== 'false') {
                svg.setAttribute('focusable', 'false');
            }
        });
        scope.querySelectorAll('.clinic-card i, .clinic-popup-card i').forEach(function(icon) {
            if (icon.getAttribute('aria-hidden') !== 'true') {
                icon.setAttribute('aria-hidden', 'true');
            }
        });
    }

    // ADA-100069: Add visible label associated with #location-sort matching its accessible name
    function fixLocationsSortLabel() {
        const sortSelect = document.getElementById('location-sort');
        if (!sortSelect) return;

        const isEs = (document.documentElement.lang || '').toLowerCase().indexOf('es') === 0 ||
            window.location.pathname.indexOf('/es/') === 0;
        const labelText = isEs ? 'Ordenar ubicaciones' : 'Sort locations';

        let labelEl = document.querySelector('label.sage-sort-label[for="location-sort"]');
        if (!labelEl) {
            labelEl = document.createElement('label');
            labelEl.className = 'sage-sort-label';
            labelEl.setAttribute('for', 'location-sort');
            labelEl.textContent = labelText;

            const selectWrap = sortSelect.closest('.all-location-top-select');
            const resetWrap = sortSelect.closest('.wrap-btn-reset');
            if (resetWrap && selectWrap && selectWrap.parentNode === resetWrap) {
                resetWrap.insertBefore(labelEl, selectWrap);
            } else {
                sortSelect.parentNode.insertBefore(labelEl, sortSelect);
            }
        }
        sortSelect.removeAttribute('aria-label');
    }

    // ADA-100072: Ensure every Leaflet map pinpoint button has a descriptive accessible name
    function extractPopupClinicTitle(content) {
        if (!content) return '';
        let root = null;
        if (typeof content === 'string') {
            root = document.createElement('div');
            root.innerHTML = content;
        } else if (content.nodeType === 1) {
            root = content;
        }
        if (!root) return '';
        const titleEl = root.querySelector('.clinic-popup-title, .popup-title, h3, h2, strong');
        return titleEl ? titleEl.textContent.replace(/\s+/g, ' ').trim() : '';
    }

    function applyMarkerIconAccessibility(iconEl, label) {
        if (!iconEl) return;
        if (label && iconEl.getAttribute('aria-label') !== label) {
            iconEl.setAttribute('aria-label', label);
        }
        iconEl.querySelectorAll('svg').forEach(function(svg) {
            if (svg.getAttribute('aria-hidden') !== 'true') {
                svg.setAttribute('aria-hidden', 'true');
            }
            if (svg.getAttribute('focusable') !== 'false') {
                svg.setAttribute('focusable', 'false');
            }
        });
    }

    function patchLeafletMarkerA11y() {
        if (typeof window.L === 'undefined' || !window.L.Marker || !window.L.Marker.prototype) return;
        const proto = window.L.Marker.prototype;
        if (proto._sageA11yLabelPatched) return;
        proto._sageA11yLabelPatched = true;

        const origBindPopup = proto.bindPopup;
        proto.bindPopup = function(content) {
            const title = extractPopupClinicTitle(content);
            if (title) {
                this._sageMarkerLabel = title + ' location details';
                applyMarkerIconAccessibility(this._icon, this._sageMarkerLabel);
            }
            return origBindPopup.apply(this, arguments);
        };

        if (typeof proto._initIcon === 'function') {
            const origInitIcon = proto._initIcon;
            proto._initIcon = function() {
                const res = origInitIcon.apply(this, arguments);
                let label = this._sageMarkerLabel || '';
                if (!label && typeof this.getPopup === 'function') {
                    const popup = this.getPopup();
                    if (popup && typeof popup.getContent === 'function') {
                        const title = extractPopupClinicTitle(popup.getContent());
                        if (title) {
                            label = title + ' location details';
                            this._sageMarkerLabel = label;
                        }
                    }
                }
                applyMarkerIconAccessibility(this._icon, label);
                return res;
            };
        }
    }

    function fixMapMarkerAccessibleNames() {
        patchLeafletMarkerA11y();
        const markers = document.querySelectorAll('#map .leaflet-marker-icon[role="button"], .leaflet-marker-icon[role="button"]');
        if (!markers.length) return;

        const cardTitles = Array.from(document.querySelectorAll('#locations-list .all-location-content-box, #locations-list .clinic-card')).map(function(card) {
            const heading = card.querySelector('.clinic-card-title, h5, h3');
            return heading ? heading.textContent.replace(/\s+/g, ' ').trim() : '';
        }).filter(Boolean);

        markers.forEach(function(marker, idx) {
            let label = marker.getAttribute('aria-label') || '';
            if (!label && !marker.getAttribute('aria-labelledby')) {
                const fallbackTitle = (markers.length === cardTitles.length && cardTitles[idx]) ? cardTitles[idx] : '';
                label = fallbackTitle ? (fallbackTitle + ' location details') : 'Clinic location details';
            }
            applyMarkerIconAccessibility(marker, label);
        });
    }

    // ADA-100064: Ensure locations search links acting as buttons expose button semantics and keyboard activation
    function fixLocationsSearchButtons() {
        document.querySelectorAll('#main-search-btn, #search-btn').forEach(function(btn) {
            if (btn.tagName === 'A') {
                if (btn.getAttribute('role') !== 'button') btn.setAttribute('role', 'button');
                if (btn.getAttribute('tabindex') !== '0') btn.setAttribute('tabindex', '0');
                const ariaLabel = btn.getAttribute('aria-label') || '';
                if (!ariaLabel || ariaLabel === 'Search Location') {
                    btn.setAttribute('aria-label', 'Search');
                }
                if (btn.dataset.sageBtnKeyFixed !== 'true') {
                    btn.dataset.sageBtnKeyFixed = 'true';
                    btn.addEventListener('keydown', function(e) {
                        if (e.key === ' ' && !e.defaultPrevented) {
                            e.preventDefault();
                            btn.click();
                        }
                    });
                }
            }
            btn.querySelectorAll('svg').forEach(function(svg) {
                if (svg.getAttribute('aria-hidden') !== 'true') svg.setAttribute('aria-hidden', 'true');
                if (svg.getAttribute('focusable') !== 'false') svg.setAttribute('focusable', 'false');
            });
        });
    }

    // ADA-100075: Keep distance slider unfilled track high contrast (#04101B) vs banner gradient
    function syncDistanceSliderContrast(slider) {
        if (!slider) return;
        var min = parseFloat(slider.min);
        var max = parseFloat(slider.max);
        var val = parseFloat(slider.value);
        if (isNaN(min)) min = 10;
        if (isNaN(max) || max <= min) max = 100;
        if (isNaN(val)) val = 20;
        var pct = ((val - min) / (max - min)) * 96;
        if (pct < 0) pct = 0;
        if (pct > 100) pct = 100;
        slider.style.setProperty(
            'background',
            'linear-gradient(to right, #ffffff ' + pct + '%, #04101B ' + pct + '%)',
            'important'
        );
    }

    function fixDistanceSliderContrast() {
        var sliders = document.querySelectorAll('#distance-slider');
        if (!sliders.length) return;
        for (var i = 0; i < sliders.length; i++) {
            var slider = sliders[i];
            syncDistanceSliderContrast(slider);
            if (!slider.getAttribute('data-ada-slider-bound')) {
                slider.setAttribute('data-ada-slider-bound', 'true');
                slider.addEventListener('input', function() {
                    syncDistanceSliderContrast(this);
                });
                slider.addEventListener('change', function() {
                    syncDistanceSliderContrast(this);
                });
            }
        }
    }

    function run() {
        setHeaderOffset();
        initAccessibility();
        watchForChanges();
        fixIframeTitles();
        stopInfinitePhoneAnimations();
        fixJoinNowDecorativeImages();
        fixEspanolLanguage();
        fixLeaveSiteModal();
        fixLocationsCounterTag();
        fixLocationsSortLabel();
        fixLocationsSearchButtons();
        fixClinicMapPopupDialog();
        fixMapMarkerAccessibleNames();
        fixLocationDecorativeMedia();
        fixDistanceSliderContrast();
        initBookNowAccessibility();
        initHomepageAccessibility();
    }

    fixLeaveSiteModal();
    patchLeafletMarkerA11y();

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(run, 100);
        });
    } else {
        setTimeout(run, 100);
    }

    window.addEventListener('load', function() {
        setTimeout(run, 300);
        setTimeout(run, 1000);
        setTimeout(fixIframeTitles, 2000);
        setTimeout(fixIframeTitles, 4000);
        setTimeout(fixIframeTitles, 7000);
    });

    // ============================================================
    // STEP 10: MODAL CLOSE FIX (Existing code)
    // ============================================================
    if (typeof jQuery !== 'undefined') {
        jQuery('.insurance-modal-close').on('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                jQuery(this).trigger('click');
            }
        });
    }


jQuery(document).ready(function($) {
    var $modal = $('#insurance-result-modal');
    var $dialog = $('#insurance-modal-dialog');
    var $focusable = null;

    // Get all focusable elements inside active dialog container
    function getFocusable() {
        var $box = $('#insurance-modal-dialog').length ? $('#insurance-modal-dialog') : $modal.find('.insurance-modal-content').first();
        return $box.find('button:not(:disabled), a[href], input:not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])').filter(':visible');
    }

    // Open modal
    $(document).on('insurance:open', function() {
        $modal.css('display', 'flex').scrollTop(0);
        $('body').addClass('modal-open');
        // Preserve trigger captured before async search when already set
        var $existingPrev = $modal.data('prevFocus');
        if (!$existingPrev || !$existingPrev.length) {
            $modal.data('prevFocus', $(document.activeElement));
        }
        var $heading = $('#modal-heading');
        if ($heading.length) {
            $heading.focus();
        } else {
            $focusable = getFocusable();
            if ($focusable.length) $focusable.first().focus();
        }
    });

    // Close modal
    $(document).on('insurance:close', function() {
        $modal.hide();
        $('body').removeClass('modal-open');
        // Return focus
        var $prev = $modal.data('prevFocus');
        if ($prev && $prev.length) setTimeout(function() { $prev.focus(); }, 50);
    });

    // Tab trap
    $(document).on('keydown', function(e) {
        if (!$modal.is(':visible')) return;

        if (e.key === 'Escape') {
            $(document).trigger('insurance:close');
            return;
        }

        if (e.key === 'Tab') {
            $focusable = getFocusable();
            if (!$focusable.length) return;

            var $focused = $(document.activeElement);
            var $box = $('#insurance-modal-dialog').length ? $('#insurance-modal-dialog') : $modal.find('.insurance-modal-content').first();
            var first = $focusable.first();
            var last = $focusable.last();

            if ($box.length && !$box[0].contains(document.activeElement)) {
                e.preventDefault();
                first.focus();
            } else if (e.shiftKey && ($focused.is(first) || $focused.is($box))) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && $focused.is(last)) {
                e.preventDefault();
                first.focus();
            }
        }
    });

    // Close button
    $('.insurance-modal-close').on('click', function() {
        $(document).trigger('insurance:close');
    });

    // Click outside
    $modal.on('click', function(e) {
        if ($(e.target).is($modal)) {
            $(document).trigger('insurance:close');
        }
    });
});

// Update your showResultModal
function showResultModal(response, found) {
    $('#insurance-result-content').html(`
        <h2>${found ? "Let's Book An Appointment!" : "Let's Get Some More Details"}</h2>
        <div class='sage-p'><p>${response.message || ''}</p></div>
    `);
    $(document).trigger('insurance:open');
}

// Update your hideModal
function hideModal() {
    $(document).trigger('insurance:close');
    lastLoggedSearch = '';
}

// Get elements
const input = document.getElementById('insurance-search-input');
const suggestionsList = document.getElementById('suggestions-list');

// When Enter is pressed on any suggestion item
if (input && suggestionsList) {
    suggestionsList.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const activeItem = document.activeElement;
            if (activeItem && activeItem.classList.contains('suggestion-item')) {
                // Put the text in the input
                input.value = activeItem.textContent.trim();
                
                // TRIGGER THE CLICK EVENT - this will run your existing processing
                activeItem.click();
                
                // Focus back to input
                input.focus();
            }
        }
    });
}




})();