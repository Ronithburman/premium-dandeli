<?php
/**
 * The template for displaying the footer
 *
 * Includes the Luxury Slide-Over Booking Drawer, Floating Inquiry Trigger,
 * Lenis Smooth Scroll + GSAP ScrollTrigger synchronization, Parallax scrubs,
 * Masked reveals, and Interactive Editorial crossfades.
 *
 * @package Premium_Dandeli
 * @version 2.0.0
 */
?>

<!-- ========================================================================= -->
<!-- 1. SLIDE-OVER LUXURY BOOKING DRAWER                                       -->
<!-- ========================================================================= -->
<div 
    id="booking-drawer-backdrop" 
    class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-500 ease-out"
    aria-hidden="true"
></div>

<aside 
    id="booking-drawer" 
    data-lenis-prevent
    class="fixed inset-y-0 right-0 z-50 w-full sm:max-w-md h-[100dvh] bg-[#0A1610]/98 backdrop-blur-2xl border-l border-[#C8A45D]/30 flex flex-col justify-between transform translate-x-full transition-transform duration-500 ease-out shadow-2xl"
    aria-label="<?php esc_attr_e('Reservation Concierge', 'premium-dandeli'); ?>"
    role="dialog"
    aria-modal="true"
>
    <!-- Fixed Top Header -->
    <div class="flex-shrink-0 px-6 sm:px-8 pt-6 pb-4 sm:pt-7 sm:pb-5 border-b border-[#C8A45D]/20 flex items-center justify-between">
        <div>
            <span class="text-[10px] uppercase tracking-[0.25em] text-[#C8A45D] font-medium block">
                <?php esc_html_e('Bespoke Reservation', 'premium-dandeli'); ?>
            </span>
            <h3 class="font-serif text-xl sm:text-2xl text-white font-normal mt-0.5">
                <?php esc_html_e('Plan Your Escape', 'premium-dandeli'); ?>
            </h3>
        </div>
        <button 
            type="button" 
            id="close-booking-drawer" 
            aria-label="<?php esc_attr_e('Close Booking Drawer', 'premium-dandeli'); ?>" 
            class="text-stone-400 hover:text-[#C8A45D] transition-colors p-2 focus:outline-none min-h-[44px] min-w-[44px] inline-flex items-center justify-center -mr-2"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Dedicated Scrollable Middle Body -->
    <div 
        id="booking-drawer-scroll"
        data-lenis-prevent
        class="drawer-scrollbar flex-1 min-h-0 overflow-y-auto overscroll-contain px-6 sm:px-8 py-5 sm:py-6 space-y-4 sm:space-y-5"
    >
        
        <!-- Field 1: Select Package -->
        <div>
            <label class="block text-xs uppercase tracking-[0.2em] text-[#DFCAA0] font-medium mb-2">
                <?php esc_html_e('1. Select Expedition Package', 'premium-dandeli'); ?>
            </label>
            <div class="grid grid-cols-1 gap-1.5 sm:gap-2">
                <label class="drawer-option flex items-center gap-3 py-2.5 px-3 cursor-pointer">
                    <input type="radio" name="drawer-package" value="The Jungle Retreat (₹1,400 / person)" checked class="sr-only">
                    <span class="drawer-dot-outer" aria-hidden="true"><span class="drawer-dot-inner"></span></span>
                    <div class="flex-1 flex items-center justify-between min-w-0">
                        <span class="block text-xs font-serif text-white truncate"><?php esc_html_e('The Jungle Retreat', 'premium-dandeli'); ?></span>
                        <span class="text-xs text-[#C8A45D] font-medium ml-2 flex-shrink-0">₹1,400 / head</span>
                    </div>
                </label>
                <label class="drawer-option flex items-center gap-3 py-2.5 px-3 cursor-pointer">
                    <input type="radio" name="drawer-package" value="The Canopy Glide + Zipline (₹1,600 / person)" class="sr-only">
                    <span class="drawer-dot-outer" aria-hidden="true"><span class="drawer-dot-inner"></span></span>
                    <div class="flex-1 flex items-center justify-between min-w-0">
                        <span class="block text-xs font-serif text-white truncate"><?php esc_html_e('The Canopy Glide + Zipline', 'premium-dandeli'); ?></span>
                        <span class="text-xs text-[#C8A45D] font-medium ml-2 flex-shrink-0">₹1,600 / head</span>
                    </div>
                </label>
                <label class="drawer-option flex items-center gap-3 py-2.5 px-3 cursor-pointer">
                    <input type="radio" name="drawer-package" value="The Kali Rapids + Rafting (₹2,000 / person)" class="sr-only">
                    <span class="drawer-dot-outer" aria-hidden="true"><span class="drawer-dot-inner"></span></span>
                    <div class="flex-1 flex items-center justify-between min-w-0">
                        <span class="block text-xs font-serif text-white truncate"><?php esc_html_e('The Kali Rapids + Rafting', 'premium-dandeli'); ?></span>
                        <span class="text-xs text-[#C8A45D] font-medium ml-2 flex-shrink-0">₹2,000 / head</span>
                    </div>
                </label>
                <label class="drawer-option flex items-center gap-3 py-2.5 px-3 cursor-pointer">
                    <input type="radio" name="drawer-package" value="Group / Corporate Event (Up to 150 Guests)" class="sr-only">
                    <span class="drawer-dot-outer" aria-hidden="true"><span class="drawer-dot-inner"></span></span>
                    <div class="flex-1 flex items-center justify-between min-w-0">
                        <span class="block text-xs font-serif text-white truncate"><?php esc_html_e('Group / Corporate Event', 'premium-dandeli'); ?></span>
                        <span class="text-[10px] text-[#DFCAA0] uppercase tracking-wider ml-2 flex-shrink-0">Up to 150 Guests</span>
                    </div>
                </label>
            </div>
        </div>

        <!-- Field 2: Preferred Stay -->
        <div>
            <label class="block text-xs uppercase tracking-[0.2em] text-[#DFCAA0] font-medium mb-2">
                <?php esc_html_e('2. Preferred Sanctuary', 'premium-dandeli'); ?>
            </label>
            <div class="space-y-1.5 sm:space-y-2">
                <!-- 2-Column Row for Suites & Tents -->
                <div class="grid grid-cols-2 gap-2.5">
                    <label class="drawer-option flex items-start gap-2.5 p-2.5 cursor-pointer">
                        <input type="radio" name="drawer-stay" value="The Forest-View Suite" checked class="sr-only">
                        <span class="drawer-dot-outer mt-0.5" aria-hidden="true"><span class="drawer-dot-inner"></span></span>
                        <div class="min-w-0">
                            <span class="block text-xs font-serif text-white leading-tight truncate"><?php esc_html_e('The Forest Suite', 'premium-dandeli'); ?></span>
                            <span class="block text-[10px] text-stone-400 font-light mt-0.5 leading-tight"><?php esc_html_e('Couples & Families', 'premium-dandeli'); ?></span>
                        </div>
                    </label>
                    <label class="drawer-option flex items-start gap-2.5 p-2.5 cursor-pointer">
                        <input type="radio" name="drawer-stay" value="The Group AC Tent" class="sr-only">
                        <span class="drawer-dot-outer mt-0.5" aria-hidden="true"><span class="drawer-dot-inner"></span></span>
                        <div class="min-w-0">
                            <span class="block text-xs font-serif text-white leading-tight truncate"><?php esc_html_e('The Group Tent', 'premium-dandeli'); ?></span>
                            <span class="block text-[10px] text-stone-400 font-light mt-0.5 leading-tight"><?php esc_html_e('Squads & Groups', 'premium-dandeli'); ?></span>
                        </div>
                    </label>
                </div>
                <!-- Slim Full-Width Bar for Undecided -->
                <label class="drawer-option flex items-center gap-2.5 py-2 px-3 cursor-pointer">
                    <input type="radio" name="drawer-stay" value="Undecided / Need Guidance" class="sr-only">
                    <span class="drawer-dot-outer" aria-hidden="true"><span class="drawer-dot-inner"></span></span>
                    <span class="text-xs text-stone-300"><?php esc_html_e('Undecided / Suggest Best Option', 'premium-dandeli'); ?></span>
                </label>
            </div>
        </div>

        <!-- Field 3: Guests Stepper -->
        <div>
            <label class="block text-xs uppercase tracking-[0.2em] text-[#DFCAA0] font-medium mb-2">
                <?php esc_html_e('3. Number of Guests', 'premium-dandeli'); ?>
            </label>
            <div class="flex items-center justify-between border border-[#C8A45D]/25 bg-[#111B15] py-2 px-3 sm:px-4">
                <span class="text-xs text-stone-300" id="guest-count-label">2 Guests</span>
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-guest-minus" class="w-8 h-8 flex items-center justify-center border border-[#C8A45D]/40 text-white hover:border-[#C8A45D] hover:bg-[#C8A45D]/10 text-base focus:outline-none transition-colors rounded-none">-</button>
                    <span id="guest-count-val" class="w-8 text-center text-sm font-serif text-white">2</span>
                    <button type="button" id="btn-guest-plus" class="w-8 h-8 flex items-center justify-center border border-[#C8A45D]/40 text-white hover:border-[#C8A45D] hover:bg-[#C8A45D]/10 text-base focus:outline-none transition-colors rounded-none">+</button>
                </div>
            </div>
        </div>

        <!-- Field 4: Preferred Check-in Date -->
        <div>
            <label for="drawer-checkin-date" class="block text-xs uppercase tracking-[0.2em] text-[#DFCAA0] font-medium mb-2">
                <?php esc_html_e('4. Preferred Check-in Date', 'premium-dandeli'); ?>
            </label>
            <input 
                type="date" 
                id="drawer-checkin-date" 
                style="color-scheme: dark;"
                class="w-full max-w-full bg-[#111B15] border border-[#C8A45D]/25 text-xs text-white py-2.5 px-3 focus:outline-none focus:border-[#C8A45D] appearance-none rounded-none"
            >
        </div>

        <!-- Package Inclusions Note -->
        <div class="border-t border-[#C8A45D]/20 pt-3 text-[11px] text-stone-400 font-light leading-relaxed">
            <span class="text-[#C8A45D] font-medium"><?php esc_html_e('All-Inclusive Stay Includes:', 'premium-dandeli'); ?></span>
            <ul class="mt-1 space-y-0.5 text-stone-400">
                <li>• 11:00 AM Check-in to 11:00 AM Check-out</li>
                <li>• 3 Full Buffet Meals (Lunch, Dinner, Breakfast)</li>
                <li>• 10+ Curated River & Jungle Activities</li>
            </ul>
        </div>

    </div>

    <!-- Drawer Footer Submit Button (Pinned Bottom) -->
    <div class="flex-shrink-0 px-6 sm:px-8 pt-4 pb-5 sm:pt-4 sm:pb-6 border-t border-[#C8A45D]/20 bg-[#0A1610]/98">
        <button 
            type="button" 
            id="btn-drawer-whatsapp-submit" 
            class="w-full py-3.5 sm:py-4 px-6 text-xs uppercase tracking-[0.22em] font-medium text-[#0C130F] bg-[#C8A45D] hover:bg-[#d6b572] border border-[#C8A45D] hover:border-[#d6b572] rounded-none transition-all duration-300 inline-flex items-center justify-center gap-2.5 focus:outline-none min-h-[48px] group shadow-sm"
        >
            <i class="ph-light ph-whatsapp-logo text-lg sm:text-xl flex-shrink-0" aria-hidden="true"></i>
            <span><?php esc_html_e('Continue to WhatsApp', 'premium-dandeli'); ?></span>
            <span class="transform group-hover:translate-x-1 transition-transform duration-300">→</span>
        </button>
        <span class="block text-center text-[10px] text-stone-400 tracking-wider uppercase mt-2 sm:mt-2.5 font-light">
            <?php esc_html_e('Direct inquiry to +91 98863 52266', 'premium-dandeli'); ?>
        </span>
    </div>
</aside>


<!-- ========================================================================= -->
<!-- 2. REFINED FLOATING WHATSAPP BOOKING TRIGGER                              -->
<!-- ========================================================================= -->
<button 
    type="button" 
    id="floating-booking-trigger"
    aria-label="<?php esc_attr_e('Inquire or Book Stay', 'premium-dandeli'); ?>"
    class="open-booking-drawer fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40 flex items-center gap-2.5 sm:gap-3 py-2.5 px-4 sm:py-3 sm:px-6 bg-[#0B1A13]/95 backdrop-blur-md border border-[#C8A45D]/70 text-[#F6F4EF] shadow-[0_10px_30px_rgba(0,0,0,0.65)] hover:border-[#C8A45D] hover:bg-[#11241C] transition-all duration-300 focus:outline-none group"
>
    <span class="w-2 h-2 rounded-full bg-[#C8A45D] animate-pulse"></span>
    <span class="text-[9px] sm:text-[11px] uppercase tracking-[0.2em] sm:tracking-[0.25em] font-medium">
        <?php esc_html_e('Inquire / Book Stay', 'premium-dandeli'); ?>
    </span>
</button>


<!-- ========================================================================= -->
<!-- 3. BORDERLESS EDITORIAL LIGHTBOX (Full Uncropped Photography Viewer)      -->
<!-- ========================================================================= -->
<div 
    id="editorial-lightbox" 
    class="fixed inset-0 z-[100] bg-[#090E0B]/98 backdrop-blur-2xl opacity-0 pointer-events-none transition-opacity duration-300 ease-out flex flex-col justify-between p-4 sm:p-8 select-none"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-label="<?php esc_attr_e('Visual Exhibition Lightbox', 'premium-dandeli'); ?>"
>
    <!-- Lightbox Top Bar -->
    <div class="flex items-center justify-between border-b border-[#C8A45D]/20 pb-3 sm:pb-4">
        <div class="flex items-center gap-3 sm:gap-4">
            <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.28em] text-[#C8A45D]">
                <?php esc_html_e('Exhibition Plate', 'premium-dandeli'); ?>
            </span>
            <span class="text-stone-600">/</span>
            <span class="font-serif text-sm sm:text-base text-white tracking-widest">
                <span id="lightbox-counter">01</span> <span class="text-stone-500 font-light text-xs">/ 10</span>
            </span>
        </div>

        <button 
            type="button" 
            id="lightbox-close" 
            aria-label="<?php esc_attr_e('Close Exhibition Lightbox', 'premium-dandeli'); ?>" 
            class="text-stone-400 hover:text-[#C8A45D] transition-colors p-2 focus:outline-none min-h-[44px] min-w-[44px] inline-flex items-center justify-center gap-2"
        >
            <span class="hidden sm:inline-block text-[10px] uppercase tracking-[0.25em] text-stone-400"><?php esc_html_e('Close [Esc]', 'premium-dandeli'); ?></span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Center Stage: Full Uncropped Image with Left & Right Arrows -->
    <div class="relative flex-1 flex items-center justify-center my-auto p-2 sm:p-6 overflow-hidden">
        <!-- Previous Arrow Trigger (Desktop) -->
        <button 
            type="button" 
            id="lightbox-prev" 
            aria-label="<?php esc_attr_e('Previous Plate', 'premium-dandeli'); ?>"
            class="hidden md:inline-flex absolute left-4 lg:left-8 z-10 w-12 h-12 items-center justify-center border border-[#C8A45D]/30 bg-[#0C130F]/70 text-[#C8A45D] hover:bg-[#C8A45D] hover:text-[#0C130F] transition-all duration-300 focus:outline-none"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 19.5L8.25 12l7.5-7.5"/>
            </svg>
        </button>

        <!-- Uncropped Image Frame with Soft Zoom In -->
        <div class="relative max-w-full max-h-[76vh] flex items-center justify-center">
            <img 
                id="lightbox-img" 
                src="" 
                alt="" 
                class="max-w-[92vw] max-h-[72vh] object-contain shadow-2xl transition-all duration-300 select-none border border-[#C8A45D]/20 opacity-0 transform scale-95"
                decoding="async"
            >
        </div>

        <!-- Next Arrow Trigger (Desktop) -->
        <button 
            type="button" 
            id="lightbox-next" 
            aria-label="<?php esc_attr_e('Next Plate', 'premium-dandeli'); ?>"
            class="hidden md:inline-flex absolute right-4 lg:right-8 z-10 w-12 h-12 items-center justify-center border border-[#C8A45D]/30 bg-[#0C130F]/70 text-[#C8A45D] hover:bg-[#C8A45D] hover:text-[#0C130F] transition-all duration-300 focus:outline-none"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
            </svg>
        </button>
    </div>

    <!-- Lightbox Bottom Caption Bar -->
    <div class="border-t border-[#C8A45D]/20 pt-3 sm:pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div>
            <h4 id="lightbox-title" class="font-serif text-lg sm:text-xl text-white font-normal tracking-wide"></h4>
            <p id="lightbox-desc" class="font-sans text-xs font-light text-stone-400 mt-0.5"></p>
        </div>
        <div class="flex items-center gap-4 text-stone-400">
            <span id="lightbox-time" class="font-mono text-xs text-[#C8A45D] tracking-widest"></span>
            <span class="hidden md:inline text-[10px] text-stone-500 uppercase tracking-widest">← / → to navigate</span>
        </div>
    </div>
</div>


<!-- ========================================================================= -->
<!-- 4. LENIS SMOOTH SCROLL & GSAP PHYSICAL CHOREOGRAPHY                       -->
<!-- ========================================================================= -->
<script>
(function() {
    'use strict';

    // Check prefers-reduced-motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /**
     * 1. Lenis Smooth Scroll Initialisation
     */
    let lenis = null;
    function initLenis() {
        if (typeof Lenis !== 'undefined' && !prefersReducedMotion) {
            if (!lenis) {
                lenis = new Lenis({
                    duration: 1.25,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    smoothWheel: true,
                    touchMultiplier: 1.5,
                });
                window.lenis = lenis;
            }

            if (typeof ScrollTrigger !== 'undefined' && !window.__lenisGsapTickerBound) {
                lenis.on('scroll', ScrollTrigger.update);

                gsap.ticker.add((time) => {
                    lenis.raf(time * 1000);
                });
                window.__lenisGsapTickerBound = true;

                gsap.ticker.lagSmoothing(0);
                ScrollTrigger.update();
            }
        }
    }
    initLenis();

    /**
     * 2. Minimal Sticky Header Scroll Reveal
     */
    const stickyHeader = document.getElementById('sticky-header');
    function updateStickyHeader() {
        if (!stickyHeader) return;
        const scrollY = window.scrollY || window.pageYOffset;
        if (scrollY > 550) {
            stickyHeader.classList.remove('-translate-y-full', 'opacity-0', 'pointer-events-none');
            stickyHeader.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');
        } else {
            stickyHeader.classList.add('-translate-y-full', 'opacity-0', 'pointer-events-none');
            stickyHeader.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
        }
    }
    window.addEventListener('scroll', updateStickyHeader, { passive: true });

    /**
     * 3. Mobile Navigation Drawer
     */
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileClose  = document.getElementById('mobile-menu-close');
    const mobileDrawer = document.getElementById('mobile-menu-drawer');
    const mobileLinks  = document.querySelectorAll('.mobile-nav-link');

    function openMobileDrawer() {
        if (!mobileDrawer) return;
        mobileDrawer.classList.remove('opacity-0', 'pointer-events-none');
        mobileDrawer.classList.add('opacity-100', 'pointer-events-auto');
        mobileDrawer.setAttribute('aria-hidden', 'false');
        if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
        if (lenis) lenis.stop();
        document.body.style.overflow = 'hidden';
    }

    function closeMobileDrawer() {
        if (!mobileDrawer) return;
        mobileDrawer.classList.add('opacity-0', 'pointer-events-none');
        mobileDrawer.classList.remove('opacity-100', 'pointer-events-auto');
        mobileDrawer.setAttribute('aria-hidden', 'true');
        if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
        if (lenis) lenis.start();
        document.body.style.overflow = '';
    }

    if (mobileToggle) mobileToggle.addEventListener('click', openMobileDrawer);
    if (mobileClose)  mobileClose.addEventListener('click', closeMobileDrawer);
    mobileLinks.forEach(link => link.addEventListener('click', closeMobileDrawer));

    /**
     * 4. Luxury WhatsApp Slide-Over Booking Drawer
     */
    const bookingDrawer   = document.getElementById('booking-drawer');
    const bookingBackdrop = document.getElementById('booking-drawer-backdrop');
    const closeBookingBtn = document.getElementById('close-booking-drawer');
    const openDrawerBtns  = document.querySelectorAll('.open-booking-drawer');
    const guestMinusBtn   = document.getElementById('btn-guest-minus');
    const guestPlusBtn    = document.getElementById('btn-guest-plus');
    const guestValElem    = document.getElementById('guest-count-val');
    const guestLabelElem  = document.getElementById('guest-count-label');
    const checkinInput    = document.getElementById('drawer-checkin-date');
    const submitDrawerBtn = document.getElementById('btn-drawer-whatsapp-submit');

    // Set minimum date to today
    if (checkinInput) {
        const today = new Date().toISOString().split('T')[0];
        checkinInput.min = today;
    }

    let guestCount = 2;
    if (guestMinusBtn && guestPlusBtn) {
        guestMinusBtn.addEventListener('click', function() {
            if (guestCount > 1) {
                if (guestCount > 20) {
                    guestCount -= 5;
                } else {
                    guestCount--;
                }
                if (guestCount < 1) guestCount = 1;
                guestValElem.textContent = guestCount;
                guestLabelElem.textContent = guestCount + (guestCount === 1 ? ' Guest' : ' Guests');
            }
        });
        guestPlusBtn.addEventListener('click', function() {
            if (guestCount < 150) {
                if (guestCount >= 20) {
                    guestCount += 5;
                } else {
                    guestCount++;
                }
                if (guestCount > 150) guestCount = 150;
                guestValElem.textContent = guestCount;
                guestLabelElem.textContent = guestCount + ' Guests';
            }
        });
    }

    function openBookingDrawer(options) {
        if (!bookingDrawer || !bookingBackdrop) return;
        
        let preselectedStay    = null;
        let preselectedPackage = null;
        let preselectedGuests  = null;

        if (typeof options === 'string') {
            preselectedStay = options;
        } else if (typeof options === 'object' && options !== null) {
            preselectedStay    = options.stay || null;
            preselectedPackage = options.package || null;
            preselectedGuests  = options.guests || null;
        }

        // If preselected package provided, select corresponding radio
        if (preselectedPackage) {
            let pkgRadio = document.querySelector('input[name="drawer-package"][value="' + preselectedPackage + '"]');
            if (!pkgRadio) {
                const allPkgRadios = document.querySelectorAll('input[name="drawer-package"]');
                allPkgRadios.forEach(r => {
                    const cleanP = preselectedPackage.split('(')[0].trim();
                    if (r.value.includes(cleanP) || preselectedPackage.includes(r.value.split('(')[0].trim())) {
                        pkgRadio = r;
                    }
                });
            }
            if (pkgRadio) {
                pkgRadio.checked = true;
                pkgRadio.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        // If preselected stay provided, select corresponding radio
        if (preselectedStay) {
            let stayRadio = document.querySelector('input[name="drawer-stay"][value="' + preselectedStay + '"]');
            if (!stayRadio) {
                const allStayRadios = document.querySelectorAll('input[name="drawer-stay"]');
                allStayRadios.forEach(r => {
                    const cleanVal = r.value.replace(/^The\s+/, '').trim();
                    const cleanStay = preselectedStay.replace(/^The\s+/, '').trim();
                    if (r.value === preselectedStay || cleanVal === cleanStay || r.value.includes(cleanStay) || cleanStay.includes(cleanVal)) {
                        stayRadio = r;
                    }
                });
            }
            if (stayRadio) {
                stayRadio.checked = true;
                stayRadio.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        // If guests count provided, update counter
        if (preselectedGuests) {
            const parsedGuests = parseInt(preselectedGuests, 10);
            if (!isNaN(parsedGuests) && parsedGuests > 0) {
                guestCount = parsedGuests;
                if (guestValElem) guestValElem.textContent = guestCount;
                if (guestLabelElem) guestLabelElem.textContent = guestCount + (guestCount === 1 ? ' Guest' : ' Guests');
            }
        }

        // Close mobile drawer if open
        closeMobileDrawer();

        bookingBackdrop.classList.remove('opacity-0', 'pointer-events-none');
        bookingBackdrop.classList.add('opacity-100', 'pointer-events-auto');
        bookingDrawer.classList.remove('translate-x-full');
        bookingDrawer.classList.add('translate-x-0');
        
        // Safely pause Lenis smooth scroll and lock background
        if (typeof lenis !== 'undefined' && lenis && typeof lenis.stop === 'function') {
            lenis.stop();
        } else if (window.lenis && typeof window.lenis.stop === 'function') {
            window.lenis.stop();
        }
        document.body.style.overflow = 'hidden';
    }

    function closeBookingDrawer() {
        if (!bookingDrawer || !bookingBackdrop) return;
        bookingDrawer.classList.remove('translate-x-0');
        bookingDrawer.classList.add('translate-x-full');
        bookingBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
        bookingBackdrop.classList.add('opacity-0', 'pointer-events-none');
        
        // Safely resume Lenis smooth scroll and unlock background
        if (typeof lenis !== 'undefined' && lenis && typeof lenis.start === 'function') {
            lenis.start();
        } else if (window.lenis && typeof window.lenis.start === 'function') {
            window.lenis.start();
        }
        document.body.style.overflow = '';
    }

    // Prevent Lenis / window scroll hijacking inside the drawer scrollable body
    const drawerScrollBody = document.getElementById('booking-drawer-scroll');
    if (drawerScrollBody) {
        drawerScrollBody.addEventListener('wheel', function(e) {
            e.stopPropagation();
        }, { passive: false });
        drawerScrollBody.addEventListener('touchmove', function(e) {
            e.stopPropagation();
        }, { passive: false });
    }

    openDrawerBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const stay   = this.getAttribute('data-stay');
            const pkg    = this.getAttribute('data-package');
            const guests = this.getAttribute('data-guests');
            openBookingDrawer({ stay: stay, package: pkg, guests: guests });
        });
    });

    // Also support clicking directly on a tariff row to open drawer with that package
    document.querySelectorAll('.tariff-row').forEach(function(row) {
        row.addEventListener('click', function(e) {
            if (e.target.closest('button')) return; // handled by button
            const pkg = this.getAttribute('data-package');
            openBookingDrawer({ package: pkg });
        });
    });

    if (closeBookingBtn) closeBookingBtn.addEventListener('click', closeBookingDrawer);
    if (bookingBackdrop) bookingBackdrop.addEventListener('click', closeBookingDrawer);

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeBookingDrawer();
            closeMobileDrawer();
        }
    });

    // Handle WhatsApp Submission from Drawer
    if (submitDrawerBtn) {
        submitDrawerBtn.addEventListener('click', function() {
            const selectedPkgRadio = document.querySelector('input[name="drawer-package"]:checked');
            const packageName = selectedPkgRadio ? selectedPkgRadio.value : 'The Jungle Retreat (₹1,400 / person)';

            const selectedStayRadio = document.querySelector('input[name="drawer-stay"]:checked');
            const stayName = selectedStayRadio ? selectedStayRadio.value : 'The Forest-View Suite';

            const dateVal = checkinInput && checkinInput.value ? checkinInput.value : 'Flexible / To be confirmed';

            const message = 
                'Hello, I would like to inquire about a booking at Premium Dandeli Resort.\n' +
                '• Selected Package: ' + packageName + '\n' +
                '• Preferred Stay: ' + stayName + '\n' +
                '• Number of Guests: ' + guestCount + (guestCount === 1 ? ' Guest' : ' Guests') + '\n' +
                '• Preferred Check-in Date: ' + dateVal;

            const waUrl = 'https://wa.me/919886352266?text=' + encodeURIComponent(message);
            window.open(waUrl, '_blank', 'noopener,noreferrer');
            closeBookingDrawer();
        });
    }

    /**
     * 5. Interactive Editorial Index (24-Hour Living Rhythm: Left List + Right Photo Crossfade)
     */
    const editorialRows   = document.querySelectorAll('.editorial-row');
    const editorialPhotos = document.querySelectorAll('.editorial-photo');

    editorialRows.forEach(function(row) {
        function activateRow() {
            const targetIndex = row.getAttribute('data-index');

            editorialRows.forEach(function(r) {
                const isTarget = (r === row);
                r.classList.toggle('editorial-row-active', isTarget);
                r.setAttribute('aria-expanded', isTarget ? 'true' : 'false');

                const rIndex = r.querySelector('.editorial-row-index');
                const rTime  = r.querySelector('.editorial-row-time');
                const rTitle = r.querySelector('.editorial-row-title');
                const rArrow = r.querySelector('.editorial-arrow');

                if (isTarget) {
                    if (rIndex) rIndex.className = 'editorial-row-index font-serif text-xs tracking-widest text-[#C8A45D] transition-colors duration-300';
                    if (rTime)  rTime.className  = 'editorial-row-time text-[10px] sm:text-xs uppercase tracking-[0.22em] text-[#DFCAA0] font-medium transition-colors duration-300';
                    if (rTitle) rTitle.className = 'editorial-row-title font-serif text-2xl sm:text-3xl text-white font-normal transition-colors duration-300';
                    if (rArrow) rArrow.className = 'editorial-arrow text-[#C8A45D] transition-transform duration-300 transform group-hover:translate-x-1 pt-1 text-base sm:text-lg';
                } else {
                    if (rIndex) rIndex.className = 'editorial-row-index font-serif text-xs tracking-widest text-stone-400 transition-colors duration-300';
                    if (rTime)  rTime.className  = 'editorial-row-time text-[10px] sm:text-xs uppercase tracking-[0.22em] text-stone-400 font-medium transition-colors duration-300';
                    if (rTitle) rTitle.className = 'editorial-row-title font-serif text-2xl sm:text-3xl text-stone-300 font-normal transition-colors duration-300';
                    if (rArrow) rArrow.className = 'editorial-arrow text-stone-500 group-hover:text-[#C8A45D] transition-transform duration-300 transform group-hover:translate-x-1 pt-1 text-base sm:text-lg';
                }
            });

            // GSAP Smooth Crossfade with slow subtle zoom settle
            if (typeof gsap !== 'undefined') {
                editorialPhotos.forEach(function(img) {
                    if (img.id === 'editorial-photo-' + targetIndex) {
                        gsap.fromTo(img, 
                            { opacity: 0, scale: 1.05 },
                            { opacity: 1, scale: 1, duration: 0.85, ease: "power2.out", overwrite: true }
                        );
                        img.classList.remove('pointer-events-none');
                    } else {
                        gsap.to(img, { opacity: 0, duration: 0.5, ease: "power2.out", overwrite: true });
                        img.classList.add('pointer-events-none');
                    }
                });
            }

            // Smooth ScrollTrigger refresh after mobile accordion expansion
            setTimeout(function() {
                if (typeof ScrollTrigger !== 'undefined') {
                    ScrollTrigger.refresh();
                }
            }, 520);
        }

        row.addEventListener('click', activateRow);
        row.addEventListener('mouseenter', activateRow);
        row.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                activateRow();
            }
        });
    });

    /**
     * 6. Suite Photo Text Switcher (Suite View / Stone Washroom)
     */
    const suiteMainPhoto = document.getElementById('suite-photo-main');
    const suiteTabs      = document.querySelectorAll('.suite-switch-tab');

    if (suiteMainPhoto && suiteTabs.length > 0) {
        suiteTabs.forEach(function(tab) {
            tab.addEventListener('click', function() {
                const targetSrc = this.getAttribute('data-src');
                if (!targetSrc || suiteMainPhoto.src === targetSrc) return;

                if (typeof gsap !== 'undefined') {
                    gsap.to(suiteMainPhoto, {
                        opacity: 0.25,
                        duration: 0.25,
                        ease: "power2.out",
                        onComplete: function() {
                            suiteMainPhoto.src = targetSrc;
                            gsap.to(suiteMainPhoto, { opacity: 1, duration: 0.5, ease: "power2.out" });
                        }
                    });
                } else {
                    suiteMainPhoto.src = targetSrc;
                }

                suiteTabs.forEach(function(t) {
                    t.className = 'suite-switch-tab text-stone-500 hover:text-[#111C16] border-b-2 border-transparent py-1 px-2.5 sm:px-3 text-[10px] sm:text-xs uppercase tracking-wider inline-flex items-center focus:outline-none transition-all duration-300';
                });
                this.className = 'suite-switch-tab font-medium text-[#111C16] border-b-2 border-[#C8A45D] py-1 px-2.5 sm:px-3 text-[10px] sm:text-xs uppercase tracking-wider inline-flex items-center focus:outline-none transition-all duration-300';
            });
        });
    }

    /**
     * 7. Included Experiences "Kinfolk Typographic Wall" & Live Editorial Note Bar
     */
    const pursuitsWall  = document.querySelector('.pursuits-wall');
    const pursuitItems  = document.querySelectorAll('.pursuit-item');
    const detailText    = document.getElementById('pursuit-detail-text');
    const detailDot     = document.getElementById('pursuit-detail-dot');
    const defaultNote   = detailText ? (detailText.getAttribute('data-default') || detailText.textContent.trim()) : '';

    let crossfadeTimer = null;

    function setEditorialNote(htmlContent, isActive) {
        if (!detailText) return;
        clearTimeout(crossfadeTimer);
        detailText.style.opacity = '0';
        crossfadeTimer = setTimeout(function() {
            detailText.innerHTML = htmlContent;
            detailText.style.opacity = '1';
            if (detailDot) {
                detailDot.style.transform = isActive ? 'scale(1.4)' : 'scale(1)';
                detailDot.style.backgroundColor = isActive ? '#8F7034' : '#C8A45D';
            }
        }, 120);
    }

    if (pursuitsWall && pursuitItems.length > 0) {
        pursuitItems.forEach(function(item) {
            const name = item.getAttribute('data-name') || '';
            const note = item.getAttribute('data-note') || '';
            const pkg  = item.getAttribute('data-package') || '';

            const activeHtml = '<strong class="font-normal text-[#111C16]">' + name + '</strong> — <span class="text-stone-700">' + note + '</span>';

            // Desktop Hover Interactions
            item.addEventListener('mouseenter', function() {
                pursuitsWall.classList.add('has-hover');
                pursuitItems.forEach(function(i) { i.classList.remove('is-active'); });
                item.classList.add('is-active');
                setEditorialNote(activeHtml, true);
            });

            // Focus Accessibility
            item.addEventListener('focus', function() {
                pursuitsWall.classList.add('has-hover');
                pursuitItems.forEach(function(i) { i.classList.remove('is-active'); });
                item.classList.add('is-active');
                setEditorialNote(activeHtml, true);
            });

            // Click / Tap: Select and open booking drawer
            item.addEventListener('click', function() {
                pursuitsWall.classList.add('has-hover');
                pursuitItems.forEach(function(i) { i.classList.remove('is-active'); });
                item.classList.add('is-active');
                setEditorialNote(activeHtml, true);

                if (typeof openBookingDrawer === 'function' && pkg) {
                    openBookingDrawer({ package: pkg });
                }
            });

            item.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    if (typeof openBookingDrawer === 'function' && pkg) {
                        openBookingDrawer({ package: pkg });
                    }
                }
            });
        });

        pursuitsWall.addEventListener('mouseleave', function() {
            pursuitsWall.classList.remove('has-hover');
            pursuitItems.forEach(function(i) { i.classList.remove('is-active'); });
            setEditorialNote(defaultNote, false);
        });
    }

    /**
     * 8. Visual Exhibition Lightbox & Mobile Filmstrip Controller
     */
    const exhibitionPlates = Array.from(document.querySelectorAll('.exhibition-plate'));
    const lightboxModal    = document.getElementById('editorial-lightbox');
    const lightboxClose    = document.getElementById('lightbox-close');
    const lightboxPrev     = document.getElementById('lightbox-prev');
    const lightboxNext     = document.getElementById('lightbox-next');
    const lightboxImg      = document.getElementById('lightbox-img');
    const lightboxCounter  = document.getElementById('lightbox-counter');
    const lightboxTitle    = document.getElementById('lightbox-title');
    const lightboxDesc     = document.getElementById('lightbox-desc');
    const lightboxTime     = document.getElementById('lightbox-time');
    let currentPlateIdx = 1;

    // Deduplicate plates data across both seamless marquee sets
    const platesData = [];
    exhibitionPlates.forEach(function(plate) {
        const idx = parseInt(plate.getAttribute('data-index'), 10) || 1;
        if (!platesData.some(function(p) { return p.index === idx; })) {
            platesData.push({
                index: idx,
                src:   plate.getAttribute('data-src'),
                title: plate.getAttribute('data-title'),
                time:  plate.getAttribute('data-time'),
                desc:  plate.getAttribute('data-desc')
            });
        }
    });
    const totalPlates = platesData.length || 10;

    function setLightboxContent(idx) {
        const plate = platesData.find(function(p) { return p.index === idx; }) || platesData[idx - 1];
        if (!plate || !lightboxImg) return;

        currentPlateIdx = idx;

        // Soft zoom settle animation
        lightboxImg.classList.add('opacity-0', 'scale-95');
        setTimeout(function() {
            lightboxImg.src = plate.src;
            lightboxImg.alt = plate.title;
            if (lightboxCounter) lightboxCounter.textContent = idx < 10 ? '0' + idx : idx;
            if (lightboxTitle)   lightboxTitle.textContent   = plate.title;
            if (lightboxDesc)    lightboxDesc.textContent    = plate.desc;
            if (lightboxTime)    lightboxTime.textContent    = plate.time;

            lightboxImg.onload = function() {
                lightboxImg.classList.remove('opacity-0', 'scale-95');
                lightboxImg.classList.add('opacity-100', 'scale-100');
            };
            if (lightboxImg.complete) {
                lightboxImg.classList.remove('opacity-0', 'scale-95');
                lightboxImg.classList.add('opacity-100', 'scale-100');
            }
        }, 80);
    }

    function openLightbox(idx) {
        if (!lightboxModal) return;
        setLightboxContent(idx);

        lightboxModal.classList.remove('opacity-0', 'pointer-events-none');
        lightboxModal.classList.add('opacity-100', 'pointer-events-auto');
        lightboxModal.setAttribute('aria-hidden', 'false');

        // Pause Lenis smooth scroll
        if (lenis) lenis.stop();
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        if (!lightboxModal) return;
        lightboxModal.classList.add('opacity-0', 'pointer-events-none');
        lightboxModal.classList.remove('opacity-100', 'pointer-events-auto');
        lightboxModal.setAttribute('aria-hidden', 'true');

        if (lightboxImg) {
            lightboxImg.classList.add('opacity-0', 'scale-95');
            lightboxImg.classList.remove('opacity-100', 'scale-100');
        }

        // Resume Lenis smooth scroll
        if (lenis) lenis.start();
        document.body.style.overflow = '';
    }

    function nextPlate() {
        const nextIdx = (currentPlateIdx % totalPlates) + 1;
        setLightboxContent(nextIdx);
    }

    function prevPlate() {
        const prevIdx = currentPlateIdx === 1 ? totalPlates : currentPlateIdx - 1;
        setLightboxContent(prevIdx);
    }

    // Attach click listeners to plates
    exhibitionPlates.forEach(function(plate) {
        plate.addEventListener('click', function(e) {
            e.preventDefault();
            const idx = parseInt(this.getAttribute('data-index'), 10) || 1;
            openLightbox(idx);
        });
        plate.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const idx = parseInt(this.getAttribute('data-index'), 10) || 1;
                openLightbox(idx);
            }
        });
    });

    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    if (lightboxNext)  lightboxNext.addEventListener('click', nextPlate);
    if (lightboxPrev)  lightboxPrev.addEventListener('click', prevPlate);

    // Keyboard Navigation: ArrowLeft, ArrowRight, Escape
    document.addEventListener('keydown', function(e) {
        if (!lightboxModal || lightboxModal.getAttribute('aria-hidden') === 'true') return;

        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowRight') {
            nextPlate();
        } else if (e.key === 'ArrowLeft') {
            prevPlate();
        }
    });

    // Touch Swipe Gesture for Lightbox
    let touchStartX = 0;
    let touchStartY = 0;
    if (lightboxModal) {
        lightboxModal.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });

        lightboxModal.addEventListener('touchend', function(e) {
            const touchEndX = e.changedTouches[0].screenX;
            const touchEndY = e.changedTouches[0].screenY;
            const diffX = touchEndX - touchStartX;
            const diffY = touchEndY - touchStartY;

            if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 40) {
                if (diffX < 0) {
                    nextPlate();
                } else {
                    prevPlate();
                }
            }
        }, { passive: true });
    }

    // 9. Marquee Track Touch-Friendly Pause & Resume on Mobile
    const exhibitionMarqueeTrack = document.getElementById('exhibition-marquee-track');
    if (exhibitionMarqueeTrack) {
        exhibitionMarqueeTrack.addEventListener('touchstart', function() {
            this.style.animationPlayState = 'paused';
        }, { passive: true });
        exhibitionMarqueeTrack.addEventListener('touchend', function() {
            this.style.animationPlayState = 'running';
        }, { passive: true });
        exhibitionMarqueeTrack.addEventListener('touchcancel', function() {
            this.style.animationPlayState = 'running';
        }, { passive: true });
    }



    /**
     * 10. GSAP ScrollTrigger Physical Motion Choreography
     */
    function initMotion() {
        initLenis();

        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
            console.warn('GSAP or ScrollTrigger not available.');
            return;
        }

        gsap.registerPlugin(ScrollTrigger);

        if (prefersReducedMotion) {
            return;
        }

        // Helper to construct a deterministic, unified aperture master timeline
        function setupInterludeTimeline(isMobile) {
            const interludeSec = document.getElementById('interlude');
            const interludeAperture = document.getElementById('interlude-aperture');
            if (!interludeSec || !interludeAperture) return null;

            const interludeStage = interludeAperture.querySelector('.parallax-stage');
            const interludeBg = document.getElementById('interlude-bg');
            const interludeCopy = document.getElementById('interlude-copy');

            const startClip = isMobile ? "inset(16% 10%)" : "inset(14% 18%)";
            const startPos = isMobile ? "top 28%" : "top 25%";

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: '#interlude',
                    start: startPos,
                    end: 'bottom bottom',
                    scrub: 0.4,
                    invalidateOnRefresh: true,
                    fastScrollEnd: false,
                    once: false
                }
            });

            // 1. Aperture expands from cinematic gallery mat to full bleed
            tl.fromTo(interludeAperture,
                { clipPath: startClip },
                { clipPath: "inset(0% 0%)", ease: "none" },
                0
            );

            // 2. Parallax stage settles from 1.12 to 1.0
            if (interludeStage) {
                tl.fromTo(interludeStage,
                    { scale: 1.12 },
                    { scale: 1.0, ease: "none" },
                    0
                );
            }

            // 3. Background photo subtle parallax (unified in master scrub, zero conflicting second ST)
            if (interludeBg) {
                tl.fromTo(interludeBg,
                    { yPercent: isMobile ? -3 : -6 },
                    { yPercent: isMobile ? 3 : 6, ease: "none" },
                    0
                );
            }

            // 4. Centered editorial copy subtly lifts and gains full focus
            if (interludeCopy) {
                tl.fromTo(interludeCopy,
                    { y: 24, opacity: 0.85 },
                    { y: 0, opacity: 1, ease: "none" },
                    0
                );
            }

            return tl;
        }

        // A. Responsive Parallax & Aperture with modern gsap.matchMedia
        const mm = gsap.matchMedia();

        // Desktop Parallax Scrubs (min-width: 768px)
        mm.add("(min-width: 768px)", function() {
            const heroBg = document.getElementById('hero-bg');
            if (heroBg) {
                gsap.fromTo(heroBg, 
                    { yPercent: 0 },
                    {
                        yPercent: 8,
                        ease: "none",
                        scrollTrigger: {
                            trigger: '#hero',
                            start: 'top top',
                            end: 'bottom top',
                            scrub: true,
                            invalidateOnRefresh: true
                        }
                    }
                );
            }

            const heroOverlay = document.getElementById('hero-overlay');
            if (heroOverlay) {
                gsap.fromTo(heroOverlay, 
                    { opacity: 0.8 },
                    {
                        opacity: 0.98,
                        ease: "none",
                        scrollTrigger: {
                            trigger: '#hero',
                            start: 'top top',
                            end: 'bottom top',
                            scrub: true,
                            invalidateOnRefresh: true
                        }
                    }
                );
            }

            // Cinema Aperture Expanding Reveal (Desktop: Cinema Letterbox to Full-Bleed across Sticky Runway)
            setupInterludeTimeline(false);
        });

        // Mobile: Proportional portrait aperture expand across Sticky Runway
        mm.add("(max-width: 767px)", function() {
            setupInterludeTimeline(true);
        });

        // B. Hero Intro Entrance (Progressive Enhancement: gsap.from with clearProps)
        const heroTl = gsap.timeline({ defaults: { ease: "power2.out" } });

        const siteLogo = document.getElementById('site-logo-container');
        if (siteLogo) {
            heroTl.from(siteLogo, {
                opacity: 0,
                y: -16,
                duration: 1.1,
                clearProps: "all"
            }, 0.1);
        }

        const heroHeadline = document.querySelector('.hero-headline');
        if (heroHeadline) {
            heroTl.from(heroHeadline, {
                opacity: 0,
                y: 28,
                duration: 1.2,
                clearProps: "all"
            }, 0.25);
        }

        const heroItems = document.querySelectorAll('.hero-anim-item');
        if (heroItems.length > 0) {
            heroTl.from(heroItems, {
                opacity: 0,
                y: 20,
                duration: 1.0,
                stagger: 0.15,
                clearProps: "all"
            }, 0.4);
        }

        // C. Section Display Headings Reveal (Progressive Enhancement: 100% visible by default, upward glide)
        document.querySelectorAll('.resort-heading:not(#interlude *)').forEach(function(heading) {
            gsap.from(heading, {
                y: 32,
                opacity: 0,
                duration: 1.1,
                ease: "power2.out",
                clearProps: "all",
                scrollTrigger: {
                    trigger: heading,
                    start: 'top 92%',
                    toggleActions: 'play none none none',
                    once: true,
                    fastScrollEnd: true
                }
            });
        });

        // D. Included Experiences "Kinfolk 3-Band Typographic Wall" Staggered Entrance
        const pursuitBands = document.querySelectorAll('.pursuit-band');
        if (pursuitBands.length > 0) {
            gsap.from(pursuitBands, {
                opacity: 0,
                y: 28,
                duration: 0.9,
                stagger: 0.14,
                ease: "power2.out",
                clearProps: "all",
                scrollTrigger: {
                    trigger: '#pursuits',
                    start: 'top 85%',
                    toggleActions: 'play none none none',
                    once: true,
                    fastScrollEnd: true
                }
            });
        }

        // E. Symmetrical Accommodations Staggered Reveals
        const stayCards = document.querySelectorAll('.stay-anim-card');
        if (stayCards.length > 0) {
            gsap.from(stayCards, {
                opacity: 0,
                y: 36,
                duration: 1.2,
                stagger: 0.2,
                ease: "power2.out",
                clearProps: "all",
                scrollTrigger: {
                    trigger: '#sanctuaries',
                    start: 'top 82%',
                    toggleActions: 'play none none none',
                    once: true,
                    fastScrollEnd: true
                }
            });
        }

        // F. Guest Notes Borderless Typographic Entrance
        const guestNotes = document.querySelectorAll('.guest-note-row');
        if (guestNotes.length > 0) {
            gsap.from(guestNotes, {
                opacity: 0,
                y: 24,
                duration: 0.85,
                stagger: 0.1,
                ease: "power2.out",
                clearProps: "all",
                scrollTrigger: {
                    trigger: '#reviews-list',
                    start: 'top 88%',
                    toggleActions: 'play none none none',
                    once: true,
                    fastScrollEnd: true
                }
            });
        }

        // G. Expedition Tariff Staggered Reveals
        const tariffRows = document.querySelectorAll('.tariff-row');
        if (tariffRows.length > 0) {
            gsap.from(tariffRows, {
                opacity: 0,
                y: 30,
                duration: 1.1,
                stagger: 0.16,
                ease: "power2.out",
                clearProps: "all",
                scrollTrigger: {
                    trigger: '#packages',
                    start: 'top 85%',
                    toggleActions: 'play none none none',
                    once: true,
                    fastScrollEnd: true
                }
            });
        }

        // H. Bulletproof Synchronization & Refresh
        ScrollTrigger.refresh();

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(function() {
                ScrollTrigger.refresh(true);
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMotion);
    } else {
        initMotion();
    }

    // Comprehensive refresh once all styles, Tailwind CDN, and high-res images settle
    window.addEventListener('load', function() {
        if (typeof ScrollTrigger !== 'undefined') {
            ScrollTrigger.refresh(true);
            if (typeof ScrollTrigger.update === 'function') {
                ScrollTrigger.update();
            }
        }
    });

    // Lightweight debounced ResizeObserver on document.body for late layout shifts
    if (typeof ResizeObserver !== 'undefined' && document.body) {
        let bodyResizeTimer = null;
        let lastBodyHeight = document.body.scrollHeight;
        const bodyObserver = new ResizeObserver(function(entries) {
            for (const entry of entries) {
                const currentHeight = Math.round(entry.contentRect.height);
                if (Math.abs(currentHeight - lastBodyHeight) > 120) {
                    lastBodyHeight = currentHeight;
                    clearTimeout(bodyResizeTimer);
                    bodyResizeTimer = setTimeout(function() {
                        if (typeof ScrollTrigger !== 'undefined' && !ScrollTrigger.isScrolling()) {
                            ScrollTrigger.refresh();
                        }
                    }, 200);
                }
            }
        });
        bodyObserver.observe(document.body);
    }
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
