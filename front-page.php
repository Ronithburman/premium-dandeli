<?php
/**
 * The template for displaying the Front Page
 *
 * Implements 6 distinct luxury chapters with tonal transitions,
 * razor-sharp architectural photography, Lenis + GSAP ScrollTrigger choreography,
 * interactive editorial index, and full-bleed waterside interlude.
 *
 * @package Premium_Dandeli
 * @version 2.0.0
 */

get_header();

// Local Luxury Imagery Assets directly from theme directory (Zero external fallbacks)
$theme_version       = wp_get_theme()->get('Version') ?: '2.0.0';
$hero_bg_url         = premium_dandeli_asset('assets/images/hero-bg.webp', ['assets/images/hero-bg.jpg']);
$activity_water_url  = premium_dandeli_asset('assets/images/activity-water.webp', ['assets/images/activity-water.jpg']);
$activity_jungle_url = premium_dandeli_asset('assets/images/activity-jungle.webp', ['assets/images/activity-jungle.jpg']);
$activity_night_url  = premium_dandeli_asset('assets/images/activity-nightlife.webp', ['assets/images/activity-nightlife.jpg']);
$interlude_pool_url  = premium_dandeli_asset('assets/images/interlude-pool.webp', ['assets/images/interlude-pool.jpg', 'assets/images/interlude-pool.jpeg']);
$room_suite_url      = premium_dandeli_asset('assets/images/room-suite.webp', ['assets/images/room-suite.jpg']);
$room_bath_url       = premium_dandeli_asset('assets/images/room-bath.webp', ['assets/images/room-bath.jpg']);
$room_tent_url       = add_query_arg('v', $theme_version, premium_dandeli_asset('assets/images/room-tent.webp', ['assets/images/room-tent.jpg', 'assets/images/room-tent.jpeg']));
$logo_url            = premium_dandeli_asset('assets/images/logo.png');

// WhatsApp Inquiries Link (+91 9886352266)
$whatsapp_hero_url   = 'https://wa.me/919886352266?text=' . rawurlencode('Hello, I would like to inquire about a booking at Premium Dandeli Resort.');
$whatsapp_group_url  = 'https://wa.me/919886352266?text=' . rawurlencode('Hello, I would like to request a group quote for hosting a retreat/offsite at Premium Dandeli Resort (up to 150 guests).');
?>

<main id="primary" class="site-main">

    <!-- ===================================================================== -->
    <!-- CHAPTER 1: THE HERO (Dark Photographic Sanctuary)                     -->
    <!-- ===================================================================== -->
    <section 
        id="hero" 
        class="relative min-h-[100svh] w-full flex flex-col justify-between overflow-hidden bg-[#0C130F] px-6 sm:px-10 md:px-16 pt-28 sm:pt-32 md:pt-[18vh] pb-20 sm:pb-24 md:pb-[2vh]"
        aria-label="<?php esc_attr_e('Hero Sanctuary', 'premium-dandeli'); ?>"
    >

        <!-- Parallax Background Image with ScrollTrigger Scrub (Bulletproof Zero-Gap Overscan) -->
        <div class="parallax-stage absolute inset-x-0 -top-[15%] w-full h-[130%] overflow-hidden pointer-events-none z-0">
            <img 
                id="hero-bg" 
                src="<?php echo esc_url($hero_bg_url); ?>" 
                alt="<?php esc_attr_e('Untamed Dandeli Rainforest Canopy and River Vista at Night', 'premium-dandeli'); ?>" 
                class="absolute inset-0 w-full h-full object-cover object-center will-change-transform transform-gpu select-none scale-100"
                loading="eager"
                fetchpriority="high"
                decoding="async"
            >
        </div>

        <!-- Dark Cinematic Gradient & Vignette Overlays -->
        <div id="hero-overlay" class="absolute inset-0 bg-gradient-to-b from-[#0C130F]/90 via-[#0C130F]/45 to-[#0C130F]/95 pointer-events-none z-10" aria-hidden="true"></div>
        <div class="absolute inset-0 hero-vignette pointer-events-none z-10 opacity-85" aria-hidden="true"></div>

        <!-- Hero Centerpiece: Vertically centered in remaining space with generous separation -->
        <div class="relative z-20 w-full max-w-4xl mx-auto text-center flex flex-col items-center justify-center my-auto px-4 py-2 sm:py-4 md:py-0">

            <!-- Geographic Heritage Eyebrow -->
            <div class="hero-anim-item will-change-transform mb-3 sm:mb-4 md:mb-[1.2vh] flex items-center justify-center gap-3 sm:gap-4">
                <span class="w-6 sm:w-12 h-[1px] bg-[#C8A45D]/60"></span>
                <span class="text-[9px] sm:text-xs font-medium uppercase tracking-ultra-wide text-[#DFCAA0]">
                    <?php esc_html_e('Untamed Western Ghats • Dandeli', 'premium-dandeli'); ?>
                </span>
                <span class="w-6 sm:w-12 h-[1px] bg-[#C8A45D]/60"></span>
            </div>

            <!-- Display Headline (Playfair Display Luxury Serif with Fluid vh Scaling - 2-Line Stacked) -->
            <h1 class="hero-headline hero-headline-fluid font-serif font-normal text-white tracking-tight drop-shadow-2xl mb-2 sm:mb-2.5 md:mb-[1.2vh]">
                <?php esc_html_e('Wilderness,', 'premium-dandeli'); ?><br><?php esc_html_e('Refined.', 'premium-dandeli'); ?>
            </h1>

            <!-- Subheadline -->
            <p class="hero-anim-item hero-subheadline-fluid will-change-transform font-sans font-light text-stone-200/90 tracking-wide w-full max-w-full sm:max-w-md md:max-w-lg mx-auto mb-5 sm:mb-6 md:mb-[2.4vh] leading-relaxed drop-shadow-md">
                <?php esc_html_e("Experience Dandeli's most exclusive eco-luxury retreat.", 'premium-dandeli'); ?>
            </p>

            <!-- Call to Action Button: Opens booking drawer -->
            <div class="hero-anim-item will-change-transform">
                <button 
                    type="button"
                    class="open-booking-drawer btn-luxury-escape group py-3 sm:py-3.5 md:py-[1.2vh] px-8 sm:px-10 md:px-12 text-[11px] sm:text-xs tracking-[0.25em] font-medium transition-all duration-500 ease-out focus:outline-none"
                >
                    <span class="relative z-10 flex items-center gap-2.5 sm:gap-3">
                        <span><?php esc_html_e('Book Your Escape', 'premium-dandeli'); ?></span>
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-[#C8A45D] transform group-hover:translate-x-1.5 transition-transform duration-300 ease-out" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/>
                        </svg>
                    </span>
                </button>
            </div>

        </div>

        <!-- Ambient Luxury Scroll Indicator -->
        <a 
            href="#promise" 
            class="hero-anim-item relative z-20 hidden md:flex flex-col items-center gap-1.5 sm:gap-2 mx-auto group transition-opacity duration-300 hover:opacity-100 focus:outline-none"
        >
            <span class="text-[9px] uppercase tracking-[0.3em] text-stone-300 group-hover:text-[#C8A45D] transition-colors duration-300 font-light">
                <?php esc_html_e('Explore', 'premium-dandeli'); ?>
            </span>
            <div class="w-[1px] h-5 sm:h-7 md:h-[2.8vh] bg-gradient-to-b from-[#C8A45D]/80 via-[#C8A45D]/40 to-transparent animate-pulse"></div>
        </a>

    </section>


    <!-- ===================================================================== -->
    <!-- CHAPTER 2: THE 24-HOUR PROMISE (Warm Alabaster #F6F4EF)               -->
    <!-- ===================================================================== -->
    <section 
        id="promise" 
        class="bg-[#F6F4EF] text-stone-900 py-28 sm:py-36 lg:py-44 px-6 sm:px-10 md:px-16 lg:px-24 relative overflow-hidden" 
        aria-labelledby="promise-heading"
    >
        <div class="max-w-7xl mx-auto">

            <!-- Asymmetric Editorial Intro Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                
                <!-- Left Column: Chapter Kicker & Large Serif Statement -->
                <div class="lg:col-span-6">
                    <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-[#C8A45D] block mb-4">
                        <?php esc_html_e('01 / The All-Inclusive Retreat', 'premium-dandeli'); ?>
                    </span>
                    <h2 id="promise-heading" class="resort-heading font-serif text-4xl sm:text-5xl lg:text-6xl text-[#111C16] font-normal leading-[1.1] tracking-tight">
                        <?php esc_html_e('The Complete Dandeli Experience', 'premium-dandeli'); ?>
                    </h2>
                </div>

                <!-- Right Column: Concise Editorial Offering Copy -->
                <div class="lg:col-span-6 lg:pt-3">
                    <p class="font-sans text-lg sm:text-xl font-light text-stone-700 leading-relaxed sm:leading-loose mb-6">
                        <?php esc_html_e('Check-in at 11 AM. From the moment you arrive, everything is taken care of. Enjoy a 1-night stay inclusive of 3 buffet meals (Lunch, Dinner, Breakfast) and over 10 curated wilderness activities.', 'premium-dandeli'); ?>
                    </p>
                    <p class="font-sans text-sm sm:text-base font-light text-stone-500 leading-relaxed">
                        <?php esc_html_e('Unhurried pacing, private teak decks, and immersive guided expeditions—curated to leave you deeply restored in the heart of the Western Ghats.', 'premium-dandeli'); ?>
                    </p>
                </div>

            </div>

            <!-- Crisp Hairline-Bordered 4-Column Summary Strip -->
            <div class="border-t border-b border-[#C8A45D]/30 py-8 sm:py-10 mt-16 sm:mt-24 grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8">
                
                <div class="flex flex-col border-r border-[#C8A45D]/20 pr-4">
                    <span class="font-serif text-2xl sm:text-3xl text-[#111C16] font-normal">11:00 AM</span>
                    <span class="text-[10px] uppercase tracking-[0.2em] text-[#C8A45D] font-medium mt-1"><?php esc_html_e('Check-In to 11 AM Next Day', 'premium-dandeli'); ?></span>
                </div>

                <div class="flex flex-col md:border-r border-[#C8A45D]/20 sm:pr-4">
                    <span class="font-serif text-2xl sm:text-3xl text-[#111C16] font-normal">1 Night</span>
                    <span class="text-[10px] uppercase tracking-[0.2em] text-[#C8A45D] font-medium mt-1"><?php esc_html_e('Eco Sanctuary Stay', 'premium-dandeli'); ?></span>
                </div>

                <div class="flex flex-col border-r border-[#C8A45D]/20 pr-4 pt-4 sm:pt-0">
                    <span class="font-serif text-2xl sm:text-3xl text-[#111C16] font-normal">3 Buffets</span>
                    <span class="text-[10px] uppercase tracking-[0.2em] text-[#C8A45D] font-medium mt-1"><?php esc_html_e('Lunch, Dinner, Breakfast', 'premium-dandeli'); ?></span>
                </div>

                <div class="flex flex-col pt-4 sm:pt-0">
                    <span class="font-serif text-2xl sm:text-3xl text-[#111C16] font-normal">10+ Activities</span>
                    <span class="text-[10px] uppercase tracking-[0.2em] text-[#C8A45D] font-medium mt-1"><?php esc_html_e('Included Wilderness Pursuits', 'premium-dandeli'); ?></span>
                </div>

            </div>

        </div>
    </section>


    <!-- ===================================================================== -->
    <!-- CHAPTER 3: WILDERNESS EXPERIENCES (Deep Jungle Green #111C16)         -->
    <!-- 24-Hour Living Rhythm: 11:00 AM to 11:00 AM Chronological Itinerary   -->
    <!-- ===================================================================== -->
    <section 
        id="experiences" 
        class="bg-[#111C16] text-[#F6F4EF] py-28 sm:py-36 lg:py-44 px-6 sm:px-10 md:px-16 lg:px-24 relative" 
        aria-labelledby="experiences-heading"
    >
        <div class="max-w-7xl mx-auto">

            <!-- Asymmetric Left-Aligned Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16 sm:mb-24 pb-8 border-b border-[#C8A45D]/20">
                <div>
                    <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-[#C8A45D] block mb-3">
                        <?php esc_html_e('02 / 24-Hour Living Rhythm', 'premium-dandeli'); ?>
                    </span>
                    <h2 id="experiences-heading" class="resort-heading font-serif text-4xl sm:text-5xl lg:text-6xl font-normal text-white tracking-tight">
                        <?php esc_html_e('A Day in the Wilderness', 'premium-dandeli'); ?>
                    </h2>
                </div>
                <p class="font-sans text-sm sm:text-base font-light text-stone-300 max-w-md">
                    <?php esc_html_e('From 11:00 AM check-in to 11:00 AM departure—an unhurried sequence of river rapids, canopy trails, and night fires.', 'premium-dandeli'); ?>
                </p>
            </div>

            <!-- Two-Column Interactive Editorial Showcase (Vertically Balanced & Centered) -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-16 items-center">

                <!-- ------------------------------------------------------------- -->
                <!-- LEFT COLUMN: Chronological Living Rhythm Timeline Rows        -->
                <!-- ------------------------------------------------------------- -->
                <div class="md:col-span-6 lg:col-span-5 flex flex-col divide-y divide-[#C8A45D]/20 border-t border-b border-[#C8A45D]/20">

                    <!-- Chapter 01: 11:00 AM — Arrival & Waterscape -->
                    <div 
                        class="editorial-row editorial-row-active py-7 sm:py-8 pl-4 sm:pl-6 pr-2 sm:pr-4 cursor-pointer group transition-all duration-300"
                        data-index="1"
                        tabindex="0"
                        role="button"
                        aria-expanded="true"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex flex-col gap-1 sm:gap-1.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="editorial-row-index font-serif text-xs tracking-widest text-[#C8A45D] transition-colors duration-300">01</span>
                                    <span class="w-1.5 h-[1px] bg-[#C8A45D]/60"></span>
                                    <span class="editorial-row-time text-[10px] sm:text-xs uppercase tracking-[0.22em] text-[#DFCAA0] font-medium transition-colors duration-300">11:00 AM</span>
                                </div>
                                <h3 class="editorial-row-title font-serif text-2xl sm:text-3xl text-white font-normal transition-colors duration-300">
                                    <?php esc_html_e('Arrival & Waterscape', 'premium-dandeli'); ?>
                                </h3>
                            </div>
                            <span class="editorial-arrow text-[#C8A45D] transition-transform duration-300 transform group-hover:translate-x-1 pt-1 text-base sm:text-lg">→</span>
                        </div>

                        <!-- Expandable Content -->
                        <div class="editorial-row-content">
                            <!-- Mobile-only razor-sharp photo with subtle offset hairline frame (cleanly inset to avoid accordion overflow clipping) -->
                            <div class="md:hidden mt-3.5 mb-5 pr-4 pb-4">
                                <div class="relative">
                                    <div class="timeline-offset-frame absolute inset-0 translate-x-2.5 translate-y-2.5 border border-[#C8A45D]/35 pointer-events-none z-0" aria-hidden="true"></div>
                                    <div class="relative z-10 curtain-frame shadow-xl border border-[#C8A45D]/25 overflow-hidden">
                                        <img src="<?php echo esc_url($activity_water_url); ?>" alt="<?php esc_attr_e('Arrival and River Adventures at Dandeli', 'premium-dandeli'); ?>" class="w-full h-48 sm:h-56 object-cover object-center select-none" loading="lazy" decoding="async">
                                    </div>
                                </div>
                            </div>

                            <p class="font-sans text-xs sm:text-sm font-light text-stone-300 leading-relaxed pl-5 sm:pl-6">
                                <?php esc_html_e('Lakeside check-in, Buffet Lunch, the Infinity Swimming Pool, and the core river adventures (Boating, Kayaking & Zorbing).', 'premium-dandeli'); ?>
                            </p>
                            <p class="font-sans text-[11px] sm:text-xs italic text-[#DFCAA0] pl-5 sm:pl-6 mt-2.5">
                                <?php esc_html_e('Optional Add-on: White Water Rafting — ₹700/head (1 km, 40-minute ride; subject to seasonal water level release).', 'premium-dandeli'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Chapter 02: 04:00 PM — Golden Hour on the Lawn -->
                    <div 
                        class="editorial-row py-7 sm:py-8 pl-4 sm:pl-6 pr-2 sm:pr-4 cursor-pointer group transition-all duration-300"
                        data-index="2"
                        tabindex="0"
                        role="button"
                        aria-expanded="false"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex flex-col gap-1 sm:gap-1.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="editorial-row-index font-serif text-xs tracking-widest text-stone-400 transition-colors duration-300">02</span>
                                    <span class="w-1.5 h-[1px] bg-stone-600"></span>
                                    <span class="editorial-row-time text-[10px] sm:text-xs uppercase tracking-[0.22em] text-stone-400 font-medium transition-colors duration-300">04:00 PM</span>
                                </div>
                                <h3 class="editorial-row-title font-serif text-2xl sm:text-3xl text-stone-300 font-normal transition-colors duration-300">
                                    <?php esc_html_e('Golden Hour on the Lawn', 'premium-dandeli'); ?>
                                </h3>
                            </div>
                            <span class="editorial-arrow text-stone-500 group-hover:text-[#C8A45D] transition-transform duration-300 transform group-hover:translate-x-1 pt-1 text-base sm:text-lg">→</span>
                        </div>

                        <div class="editorial-row-content">
                            <!-- Mobile-only razor-sharp photo with subtle offset hairline frame (cleanly inset to avoid accordion overflow clipping) -->
                            <div class="md:hidden mt-3.5 mb-5 pr-4 pb-4">
                                <div class="relative">
                                    <div class="timeline-offset-frame absolute inset-0 translate-x-2.5 translate-y-2.5 border border-[#C8A45D]/35 pointer-events-none z-0" aria-hidden="true"></div>
                                    <div class="relative z-10 curtain-frame shadow-xl border border-[#C8A45D]/25 overflow-hidden">
                                        <img src="<?php echo esc_url($interlude_pool_url); ?>" alt="<?php esc_attr_e('Golden Hour Recreation and Lawn Sports', 'premium-dandeli'); ?>" class="w-full h-48 sm:h-56 object-cover object-center select-none" loading="lazy" decoding="async">
                                    </div>
                                </div>
                            </div>

                            <p class="font-sans text-xs sm:text-sm font-light text-stone-300 leading-relaxed pl-5 sm:pl-6">
                                <?php esc_html_e('Archery, Badminton, Volleyball, Dart, and Local Sightseeing as the forest cools down.', 'premium-dandeli'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Chapter 03: 07:30 PM — After Dark -->
                    <div 
                        class="editorial-row py-7 sm:py-8 pl-4 sm:pl-6 pr-2 sm:pr-4 cursor-pointer group transition-all duration-300"
                        data-index="3"
                        tabindex="0"
                        role="button"
                        aria-expanded="false"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex flex-col gap-1 sm:gap-1.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="editorial-row-index font-serif text-xs tracking-widest text-stone-400 transition-colors duration-300">03</span>
                                    <span class="w-1.5 h-[1px] bg-stone-600"></span>
                                    <span class="editorial-row-time text-[10px] sm:text-xs uppercase tracking-[0.22em] text-stone-400 font-medium transition-colors duration-300">07:30 PM</span>
                                </div>
                                <h3 class="editorial-row-title font-serif text-2xl sm:text-3xl text-stone-300 font-normal transition-colors duration-300">
                                    <?php esc_html_e('After Dark', 'premium-dandeli'); ?>
                                </h3>
                            </div>
                            <span class="editorial-arrow text-stone-500 group-hover:text-[#C8A45D] transition-transform duration-300 transform group-hover:translate-x-1 pt-1 text-base sm:text-lg">→</span>
                        </div>

                        <div class="editorial-row-content">
                            <!-- Mobile-only razor-sharp photo with subtle offset hairline frame (cleanly inset to avoid accordion overflow clipping) -->
                            <div class="md:hidden mt-3.5 mb-5 pr-4 pb-4">
                                <div class="relative">
                                    <div class="timeline-offset-frame absolute inset-0 translate-x-2.5 translate-y-2.5 border border-[#C8A45D]/35 pointer-events-none z-0" aria-hidden="true"></div>
                                    <div class="relative z-10 curtain-frame shadow-xl border border-[#C8A45D]/25 overflow-hidden">
                                        <img src="<?php echo esc_url($activity_night_url); ?>" alt="<?php esc_attr_e('Night Campfire and Evening Music under the Canopy', 'premium-dandeli'); ?>" class="w-full h-48 sm:h-56 object-cover object-center select-none" loading="lazy" decoding="async">
                                    </div>
                                </div>
                            </div>

                            <p class="font-sans text-xs sm:text-sm font-light text-stone-300 leading-relaxed pl-5 sm:pl-6">
                                <?php esc_html_e('High-energy Rain Dance, Night Campfire, Evening Music, and Buffet Dinner under the canopy.', 'premium-dandeli'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Chapter 04: 06:30 AM — The Morning Trail -->
                    <div 
                        class="editorial-row py-7 sm:py-8 pl-4 sm:pl-6 pr-2 sm:pr-4 cursor-pointer group transition-all duration-300"
                        data-index="4"
                        tabindex="0"
                        role="button"
                        aria-expanded="false"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex flex-col gap-1 sm:gap-1.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="editorial-row-index font-serif text-xs tracking-widest text-stone-400 transition-colors duration-300">04</span>
                                    <span class="w-1.5 h-[1px] bg-stone-600"></span>
                                    <span class="editorial-row-time text-[10px] sm:text-xs uppercase tracking-[0.22em] text-stone-400 font-medium transition-colors duration-300">06:30 AM</span>
                                </div>
                                <h3 class="editorial-row-title font-serif text-2xl sm:text-3xl text-stone-300 font-normal transition-colors duration-300">
                                    <?php esc_html_e('The Morning Trail', 'premium-dandeli'); ?>
                                </h3>
                            </div>
                            <span class="editorial-arrow text-stone-500 group-hover:text-[#C8A45D] transition-transform duration-300 transform group-hover:translate-x-1 pt-1 text-base sm:text-lg">→</span>
                        </div>

                        <div class="editorial-row-content">
                            <!-- Mobile-only razor-sharp photo with subtle offset hairline frame (cleanly inset to avoid accordion overflow clipping) -->
                            <div class="md:hidden mt-3.5 mb-5 pr-4 pb-4">
                                <div class="relative">
                                    <div class="timeline-offset-frame absolute inset-0 translate-x-2.5 translate-y-2.5 border border-[#C8A45D]/35 pointer-events-none z-0" aria-hidden="true"></div>
                                    <div class="relative z-10 curtain-frame shadow-xl border border-[#C8A45D]/25 overflow-hidden">
                                        <img src="<?php echo esc_url($activity_jungle_url); ?>" alt="<?php esc_attr_e('Morning Jungle Trekking and Bird Watching in Dandeli', 'premium-dandeli'); ?>" class="w-full h-48 sm:h-56 object-cover object-center select-none" loading="lazy" decoding="async">
                                    </div>
                                </div>
                            </div>

                            <p class="font-sans text-xs sm:text-sm font-light text-stone-300 leading-relaxed pl-5 sm:pl-6">
                                <?php esc_html_e('Guided Jungle Trekking with Bird Watching, followed by Buffet Breakfast ahead of 11:00 AM check-out.', 'premium-dandeli'); ?>
                            </p>
                        </div>
                    </div>

                </div>

                <!-- ------------------------------------------------------------- -->
                <!-- RIGHT COLUMN: Scaled Architectural Frame with Offset Hairline -->
                <!-- Balanced ~4:3 landscape ratio, right-aligned to reserve button -->
                <!-- ------------------------------------------------------------- -->
                <div class="hidden md:flex md:col-span-6 lg:col-span-7 items-center justify-end my-auto">
                    <div class="w-full max-w-full md:max-w-[540px] lg:max-w-[640px] xl:max-w-[670px] pr-4 pb-4 lg:pr-5 lg:pb-5">
                        <div class="relative">
                            
                            <!-- Architectural Offset Champagne-Gold Hairline Frame (Behind Photo) -->
                            <div 
                                class="timeline-offset-frame absolute inset-0 translate-x-3.5 translate-y-3.5 lg:translate-x-4 lg:translate-y-4 border border-[#C8A45D]/35 pointer-events-none z-0" 
                                aria-hidden="true"
                            ></div>

                            <!-- Foreground Photograph Stage (Crisp 1px border, 0px corners, balanced ~4:3 landscape ratio) -->
                            <div class="editorial-frame curtain-frame relative z-10 h-[430px] lg:h-[480px] xl:h-[500px] w-full shadow-2xl bg-[#09110D] border border-[#C8A45D]/25 overflow-hidden">
                                
                                <!-- Photo 1: Arrival & Waterscape (Active by Default) -->
                                <img 
                                    id="editorial-photo-1" 
                                    src="<?php echo esc_url($activity_water_url); ?>" 
                                    alt="<?php esc_attr_e('Arrival and River Adventures along the Kali River', 'premium-dandeli'); ?>" 
                                    class="editorial-photo absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-out select-none opacity-100 will-change-transform"
                                    loading="lazy"
                                    decoding="async"
                                >

                                <!-- Photo 2: Golden Hour on the Lawn -->
                                <img 
                                    id="editorial-photo-2" 
                                    src="<?php echo esc_url($interlude_pool_url); ?>" 
                                    alt="<?php esc_attr_e('Lawn Recreation and Infinity Pool in the Afternoon', 'premium-dandeli'); ?>" 
                                    class="editorial-photo absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-out select-none opacity-0 pointer-events-none will-change-transform"
                                    loading="lazy"
                                    decoding="async"
                                >

                                <!-- Photo 3: After Dark -->
                                <img 
                                    id="editorial-photo-3" 
                                    src="<?php echo esc_url($activity_night_url); ?>" 
                                    alt="<?php esc_attr_e('Night Campfire, Rain Dance, and Evening Music under the Canopy', 'premium-dandeli'); ?>" 
                                    class="editorial-photo absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-out select-none opacity-0 pointer-events-none will-change-transform"
                                    loading="lazy"
                                    decoding="async"
                                >

                                <!-- Photo 4: The Morning Trail -->
                                <img 
                                    id="editorial-photo-4" 
                                    src="<?php echo esc_url($activity_jungle_url); ?>" 
                                    alt="<?php esc_attr_e('Morning Jungle Trekking and Bird Watching in Dandeli', 'premium-dandeli'); ?>" 
                                    class="editorial-photo absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-out select-none opacity-0 pointer-events-none will-change-transform"
                                    loading="lazy"
                                    decoding="async"
                                >

                            </div>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- ===================================================================== -->
    <!-- CHAPTER 3: INCLUDED EXPERIENCES (Warm Alabaster #F6F4EF)              -->
    <!-- 3-Column Printed Hotel Compendium Directory · Zero Photography        -->
    <!-- ===================================================================== -->
    <section 
        id="pursuits" 
        class="relative z-20 [isolation:isolate] bg-[#F6F4EF] text-stone-900 py-24 sm:py-32 lg:py-36 px-6 sm:px-10 md:px-16 lg:px-24 border-t border-stone-200" 
        aria-labelledby="pursuits-heading"
    >
        <div class="max-w-7xl mx-auto">

            <!-- Section Header: Calm & Confident Editorial Compendium Title -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-6 sm:mb-8 pb-6 sm:pb-7 border-b border-[#C8A45D]/30">
                <div>
                    <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-[#C8A45D] block mb-3">
                        <?php esc_html_e('03 / RESORT PURSUITS', 'premium-dandeli'); ?>
                    </span>
                    <h2 id="pursuits-heading" class="resort-heading font-serif text-4xl sm:text-5xl lg:text-6xl font-normal text-[#111C16] tracking-tight">
                        <?php esc_html_e('Included Experiences', 'premium-dandeli'); ?>
                    </h2>
                </div>
                <p class="font-sans text-xs sm:text-sm font-light text-stone-600 max-w-md leading-relaxed">
                    <?php esc_html_e('10 in-house resort activities and 3 core river pursuits come standard with every stay. Zero hidden surcharges.', 'premium-dandeli'); ?>
                </p>
            </div>

            <!-- 3-Band Typographic Wall (Kinfolk Print Editorial Spread) -->
            <div class="pursuits-wall flex flex-col">

                <!-- ------------------------------------------------------------- -->
                <!-- BAND 01: River & Adventure                                    -->
                <!-- ------------------------------------------------------------- -->
                <div class="pursuit-band pt-5 sm:pt-6 pb-8 sm:pb-10 lg:pb-12 border-b border-[#111C16]/10 flex flex-col md:flex-row items-start gap-3 md:gap-8 lg:gap-12">
                    <!-- Band Label (Top-Aligned with First Line) -->
                    <div class="w-full md:w-52 lg:w-60 flex-shrink-0 pt-0 md:pt-2">
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono text-xs text-[#C8A45D] font-medium tracking-widest">01</span>
                            <span class="text-[11px] sm:text-xs uppercase tracking-[0.25em] font-medium text-stone-500">
                                <?php esc_html_e('River & Adventure', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Flowing Serif Wall (Clean generous spacing, zero dangling slashes) -->
                    <div class="flex-1 flex flex-wrap items-baseline gap-x-8 sm:gap-x-10 lg:gap-x-12 gap-y-4 sm:gap-y-6">
                        <!-- Boating -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Boating', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Calm, meditative glides across Kali river waters · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-boat pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Boating', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Kayaking (Distinct sailboat/paddle icon) -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Kayaking', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Solo and tandem paddles through scenic river bends · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-sailboat pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Kayaking', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Zorbing -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Zorbing', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Inflatable sphere rolling across river shallows · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-sphere pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Zorbing', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- River Swimming (Distinct person-simple-swim icon) -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('River Swimming', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Guided natural river dips with life jackets and safety gear provided · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-person-simple-swim pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('River Swimming', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Zipline (Price superscript removed) -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Zipline', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('High-line flight soaring above the rainforest canopy · Included in the ₹1,600+ Canopy Glide tier.', 'premium-dandeli'); ?>" 
                            data-package="The Canopy Glide + Zipline (₹1,600 / person)"
                        >
                            <i class="ph-light ph-parachute pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Zipline', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- White Water Rafting (Distinct waves icon, price superscript removed) -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('White Water Rafting', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('1 km Grade 2–3 Kali River rapid expedition · Included in the ₹2,000 Kali Rapids tier.', 'premium-dandeli'); ?>" 
                            data-package="The Kali Rapids + Rafting (₹2,000 / person)"
                        >
                            <i class="ph-light ph-waves pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('White Water Rafting', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- ------------------------------------------------------------- -->
                <!-- BAND 02: Forest & Lawn                                        -->
                <!-- ------------------------------------------------------------- -->
                <div class="pursuit-band py-8 sm:py-10 lg:py-12 border-b border-[#111C16]/10 flex flex-col md:flex-row items-start gap-3 md:gap-8 lg:gap-12">
                    <!-- Band Label (Top-Aligned with First Line) -->
                    <div class="w-full md:w-52 lg:w-60 flex-shrink-0 pt-0 md:pt-2">
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono text-xs text-[#C8A45D] font-medium tracking-widest">02</span>
                            <span class="text-[11px] sm:text-xs uppercase tracking-[0.25em] font-medium text-stone-500">
                                <?php esc_html_e('Forest & Lawn', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Flowing Serif Wall (Clean generous spacing, zero dangling slashes) -->
                    <div class="flex-1 flex flex-wrap items-baseline gap-x-8 sm:gap-x-10 lg:gap-x-12 gap-y-4 sm:gap-y-6">
                        <!-- Jungle Trekking -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Jungle Trekking', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Guided morning forest trail under tall teak and bamboo canopy · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-mountains pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Jungle Trekking', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Bird Watching -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Bird Watching', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Spot Great Indian Hornbills, Malabar Pied Hornbills & Western Ghats native species · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-bird pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Bird Watching', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Infinity Swimming Pool -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Infinity Swimming Pool', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Lakeside freshwater swimming framed by forest palms and sunbeds · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-swimming-pool pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Infinity Swimming Pool', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Archery -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Archery', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Target range practice with recurve bows and arrows on the lawn · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-target pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Archery', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Badminton -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Badminton', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Open-air lawn court rallies with quality rackets and shuttles provided · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-tennis-ball pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Badminton', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Volleyball -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Volleyball', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Lawn court matches beside the forest canopy · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-volleyball pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Volleyball', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Dart -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Dart', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Precision target play in our shaded open-air pavilion · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-crosshair pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Dart', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Local Sightseeing -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Local Sightseeing', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Curated excursions to Dandeli viewpoints, Supa Dam, and river banks · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-binoculars pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Local Sightseeing', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- ------------------------------------------------------------- -->
                <!-- BAND 03: After Dark                                           -->
                <!-- ------------------------------------------------------------- -->
                <div class="pursuit-band py-8 sm:py-10 lg:py-12 border-b border-[#111C16]/10 flex flex-col md:flex-row items-start gap-3 md:gap-8 lg:gap-12">
                    <!-- Band Label (Top-Aligned with First Line) -->
                    <div class="w-full md:w-52 lg:w-60 flex-shrink-0 pt-0 md:pt-2">
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono text-xs text-[#C8A45D] font-medium tracking-widest">03</span>
                            <span class="text-[11px] sm:text-xs uppercase tracking-[0.25em] font-medium text-stone-500">
                                <?php esc_html_e('After Dark', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Flowing Serif Wall (Clean generous spacing, zero dangling slashes) -->
                    <div class="flex-1 flex flex-wrap items-baseline gap-x-8 sm:gap-x-10 lg:gap-x-12 gap-y-4 sm:gap-y-6">
                        <!-- Rain Dance -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Rain Dance', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Illuminated overhead water mist with uplifting forest rhythm beats · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-cloud-rain pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Rain Dance', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Night Campfire -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Night Campfire', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Living fireside warmth, communal stories, and stargazing under open forest sky · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-campfire pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Night Campfire', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Evening Music -->
                        <div 
                            class="pursuit-item group" 
                            tabindex="0" 
                            role="button" 
                            data-name="<?php esc_attr_e('Evening Music', 'premium-dandeli'); ?>" 
                            data-note="<?php esc_attr_e('Atmospheric acoustic melodies and ambient wilderness sounds · Included with every stay package.', 'premium-dandeli'); ?>" 
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <i class="ph-light ph-music-notes pursuit-icon mr-1.5 sm:mr-2" aria-hidden="true"></i>
                            <span class="pursuit-title font-serif text-2xl sm:text-3xl lg:text-[2rem] font-normal leading-tight">
                                <?php esc_html_e('Evening Music', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Live Editorial Note Bar: Calm, Fixed-Height Crossfade Status Line -->
            <div class="pursuit-editorial-bar mt-8 sm:mt-12 pt-6 border-t border-[#111C16]/10 flex items-center justify-between text-xs sm:text-sm font-sans font-light text-stone-600">
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <span id="pursuit-detail-dot" class="w-1.5 h-1.5 rounded-full bg-[#C8A45D] flex-shrink-0 transition-transform duration-300"></span>
                    <p id="pursuit-detail-text" class="truncate leading-relaxed transition-opacity duration-200" data-default="<?php esc_attr_e('All equipment, safety gear, and naturalist guidance included · Hover or tap any pursuit for details.', 'premium-dandeli'); ?>">
                        <?php esc_html_e('All equipment, safety gear, and naturalist guidance included · Hover or tap any pursuit for details.', 'premium-dandeli'); ?>
                    </p>
                </div>
                <div class="hidden md:flex items-center gap-2 pl-6 flex-shrink-0 text-[10px] uppercase tracking-[0.25em] text-[#8F7034] font-medium">
                    <span><?php esc_html_e('17 Curated Pursuits', 'premium-dandeli'); ?></span>
                </div>
            </div>

        </div>
    </section>


    <!-- ===================================================================== -->
    <!-- CHAPTER 4: STAY PACKAGES & TARIFFS (Deep Jungle Green #111C16)        -->
    <!-- Interactive 3-Tier Package Ledger & Universal Base Inclusions         -->
    <!-- ===================================================================== -->
    <section 
        id="packages" 
        class="relative z-20 [isolation:isolate] bg-[#0C130F] text-[#F6F4EF] pt-28 sm:pt-36 lg:pt-44 pb-16 sm:pb-20 lg:pb-24 px-6 sm:px-10 md:px-16 lg:px-24 border-t border-[#C8A45D]/20" 
        aria-labelledby="packages-heading"
    >
        <span id="tariffs" class="absolute -top-24 pointer-events-none" aria-hidden="true"></span>
        <div class="max-w-7xl mx-auto">

            <!-- Section Header: Asymmetric Kicker, Heading, and Context -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16 sm:mb-20 pb-8 border-b border-[#C8A45D]/20">
                <div>
                    <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-[#C8A45D] block mb-3">
                        <?php esc_html_e('04 / STAY PACKAGES', 'premium-dandeli'); ?>
                    </span>
                    <h2 id="packages-heading" class="resort-heading font-serif text-4xl sm:text-5xl lg:text-6xl font-normal text-white tracking-tight">
                        <?php esc_html_e('Stay Packages', 'premium-dandeli'); ?>
                    </h2>
                </div>
                <p class="font-sans text-sm sm:text-base font-light text-stone-300 max-w-md">
                    <?php esc_html_e('An unhurried 24-hour retreat where full-board hospitality meets nature. Transparent pricing with zero hidden surcharges.', 'premium-dandeli'); ?>
                </p>
            </div>

            <!-- Universal Inclusions Phosphor Strip (Borderless 4-Item Horizontal Strip / 2x2 Grid on Mobile) -->
            <div class="mb-14 sm:mb-20">
                <div class="text-[10px] sm:text-xs uppercase tracking-[0.3em] text-[#C8A45D] font-medium mb-4 sm:mb-6">
                    <?php esc_html_e('Universal Inclusions on Every Package', 'premium-dandeli'); ?>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-x-6 sm:gap-x-8 gap-y-6 sm:gap-y-8">
                    <!-- Item 1: 1 Night Stay -->
                    <div class="flex items-start gap-3 sm:gap-3.5">
                        <i class="ph-light ph-moon text-[#C8A45D] text-xl sm:text-[22px] flex-shrink-0 mt-0.5" aria-hidden="true"></i>
                        <div>
                            <span class="block font-serif text-base sm:text-lg text-white font-normal leading-snug">
                                <?php esc_html_e('1 Night Stay', 'premium-dandeli'); ?>
                            </span>
                            <span class="block font-sans text-xs text-stone-300 font-light mt-0.5">
                                <?php esc_html_e('11:00 AM – 11:00 AM', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Item 2: 3 Buffet Meals -->
                    <div class="flex items-start gap-3 sm:gap-3.5">
                        <i class="ph-light ph-fork-knife text-[#C8A45D] text-xl sm:text-[22px] flex-shrink-0 mt-0.5" aria-hidden="true"></i>
                        <div>
                            <span class="block font-serif text-base sm:text-lg text-white font-normal leading-snug">
                                <?php esc_html_e('3 Buffet Meals', 'premium-dandeli'); ?>
                            </span>
                            <span class="block font-sans text-xs text-stone-300 font-light mt-0.5">
                                <?php esc_html_e('Lunch, Dinner & Breakfast', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Item 3: 10+ Resort Activities -->
                    <div class="flex items-start gap-3 sm:gap-3.5">
                        <i class="ph-light ph-compass text-[#C8A45D] text-xl sm:text-[22px] flex-shrink-0 mt-0.5" aria-hidden="true"></i>
                        <div>
                            <span class="block font-serif text-base sm:text-lg text-white font-normal leading-snug">
                                <?php esc_html_e('10+ Resort Activities', 'premium-dandeli'); ?>
                            </span>
                            <span class="block font-sans text-xs text-stone-300 font-light mt-0.5">
                                <?php esc_html_e('Pool, Trek, Campfire & more', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Item 4: 3 River Pursuits -->
                    <div class="flex items-start gap-3 sm:gap-3.5">
                        <i class="ph-light ph-waves text-[#C8A45D] text-xl sm:text-[22px] flex-shrink-0 mt-0.5" aria-hidden="true"></i>
                        <div>
                            <span class="block font-serif text-base sm:text-lg text-white font-normal leading-snug">
                                <?php esc_html_e('3 River Pursuits', 'premium-dandeli'); ?>
                            </span>
                            <span class="block font-sans text-xs text-stone-300 font-light mt-0.5">
                                <?php esc_html_e('Boating, Kayaking & Zorbing', 'premium-dandeli'); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3-Tier Architectural Comparison (0px Sharp Edges, Unfused Panels) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6">

                <!-- --------------------------------------------------------- -->
                <!-- TIER: The Jungle Retreat (Desktop: Left | Mobile: 1st)    -->
                <!-- --------------------------------------------------------- -->
                <div 
                    class="tariff-row order-1 md:order-1 relative flex flex-col justify-between p-7 sm:p-9 lg:p-11 bg-[#111B15] border border-[#C8A45D]/30 hover:border-[#C8A45D]/60 rounded-none transition-all duration-300 group cursor-pointer"
                    data-package="The Jungle Retreat (₹1,400 / person)"
                    tabindex="0"
                    role="button"
                >
                    <!-- Top & Middle Content -->
                    <div>
                        <!-- Tier Header Kicker -->
                        <div class="min-h-[26px] flex items-center mb-3">
                            <span class="text-[9px] sm:text-[10px] uppercase tracking-[0.25em] text-[#C8A45D] font-medium">
                                <?php esc_html_e('Base Inclusions', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Serif Title -->
                        <h3 class="font-serif text-2xl sm:text-3xl text-white font-normal tracking-tight mb-6 sm:mb-8 transition-colors duration-300 group-hover:text-[#DFCAA0]">
                            <?php esc_html_e('The Jungle Retreat', 'premium-dandeli'); ?>
                        </h3>

                        <!-- Monumental Price Block -->
                        <div class="mb-6 sm:mb-8 pb-6 sm:pb-8 border-b border-[#C8A45D]/15">
                            <div class="flex items-baseline gap-1">
                                <span class="font-serif text-4xl sm:text-5xl lg:text-6xl text-white font-normal tracking-tight">₹1,400</span>
                            </div>
                            <span class="text-[10px] sm:text-[11px] uppercase tracking-[0.25em] text-[#C8A45D] font-medium block mt-1.5">
                                <?php esc_html_e('per person · all-inclusive', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Single Clear Differentiator -->
                        <div class="mb-8 sm:mb-12">
                            <span class="text-[10px] uppercase tracking-[0.25em] text-stone-400 font-medium block mb-2">
                                <?php esc_html_e('Core Inclusions', 'premium-dandeli'); ?>
                            </span>
                            <p class="font-sans text-xs sm:text-sm font-light text-stone-200 leading-relaxed">
                                <?php esc_html_e('All standard stay, meal, resort & river inclusions.', 'premium-dandeli'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Full-Width Bottom Button (Locks to Exact Desktop Baseline) -->
                    <div class="pt-4">
                        <button 
                            type="button" 
                            class="open-booking-drawer w-full py-3.5 sm:py-4 px-6 text-xs uppercase tracking-[0.22em] font-medium text-[#F6F4EF] border border-[#C8A45D]/50 hover:bg-[#C8A45D] hover:border-[#C8A45D] hover:text-[#0C130F] transition-all duration-300 inline-flex items-center justify-center gap-2.5 focus:outline-none group/btn"
                            data-package="The Jungle Retreat (₹1,400 / person)"
                        >
                            <span><?php esc_html_e('Reserve This Package', 'premium-dandeli'); ?></span>
                            <span class="text-[#C8A45D] group-hover/btn:text-[#0C130F] transform group-hover/btn:translate-x-1.5 transition-transform duration-300">→</span>
                        </button>
                    </div>
                </div>

                <!-- --------------------------------------------------------- -->
                <!-- TIER: The Kali Rapids (Desktop: Center Anchor | Mobile: 2nd) -->
                <!-- --------------------------------------------------------- -->
                <div 
                    class="tariff-row tariff-row-flagship order-2 md:order-2 relative flex flex-col justify-between p-7 sm:p-9 lg:p-11 bg-[#18281F] border border-[#C8A45D]/50 border-t-2 border-t-[#C8A45D] rounded-none transition-all duration-300 group cursor-pointer"
                    data-package="The Kali Rapids + Rafting (₹2,000 / person)"
                    tabindex="0"
                    role="button"
                >
                    <!-- Whisper-Quiet Champagne-Gold Top Hairline Accent -->
                    <div class="absolute top-0 inset-x-0 h-[2px] bg-[#C8A45D] pointer-events-none" aria-hidden="true"></div>

                    <!-- Top & Middle Content -->
                    <div>
                        <!-- Expedition Tier Kicker Badge -->
                        <div class="min-h-[26px] flex items-center mb-3">
                            <span class="text-[9px] sm:text-[10px] uppercase tracking-[0.25em] text-[#DFCAA0] font-medium border border-[#C8A45D]/40 bg-[#0C130F]/50 px-2.5 py-1">
                                <?php esc_html_e('Expedition Tier', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Serif Title -->
                        <h3 class="font-serif text-2xl sm:text-3xl text-white font-normal tracking-tight mb-6 sm:mb-8 transition-colors duration-300 group-hover:text-[#DFCAA0]">
                            <?php esc_html_e('The Kali Rapids', 'premium-dandeli'); ?>
                        </h3>

                        <!-- Monumental Price Block -->
                        <div class="mb-6 sm:mb-8 pb-6 sm:pb-8 border-b border-[#C8A45D]/20">
                            <div class="flex items-baseline gap-1">
                                <span class="font-serif text-4xl sm:text-5xl lg:text-6xl text-white font-normal tracking-tight">₹2,000</span>
                            </div>
                            <span class="text-[10px] sm:text-[11px] uppercase tracking-[0.25em] text-[#C8A45D] font-medium block mt-1.5">
                                <?php esc_html_e('per person · all-inclusive', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Single Clear Differentiator -->
                        <div class="mb-8 sm:mb-12">
                            <span class="text-[10px] uppercase tracking-[0.25em] text-[#DFCAA0] font-medium block mb-2">
                                <?php esc_html_e('+ Whitewater Rafting', 'premium-dandeli'); ?>
                            </span>
                            <p class="font-sans text-xs sm:text-sm font-light text-stone-100 leading-relaxed">
                                <?php esc_html_e('Everything in Jungle Retreat, plus 1 km White Water Rafting (Grade 2–3 Kali rapids).', 'premium-dandeli'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Full-Width Bottom Button (Solid Champagne Gold, Locks to Exact Desktop Baseline) -->
                    <div class="pt-4">
                        <button 
                            type="button" 
                            class="open-booking-drawer w-full py-3.5 sm:py-4 px-6 text-xs uppercase tracking-[0.22em] font-medium text-[#0C130F] bg-[#C8A45D] hover:bg-[#d6b572] border border-[#C8A45D] hover:border-[#d6b572] transition-all duration-300 inline-flex items-center justify-center gap-2.5 focus:outline-none group/btn"
                            data-package="The Kali Rapids + Rafting (₹2,000 / person)"
                        >
                            <span><?php esc_html_e('Reserve This Package', 'premium-dandeli'); ?></span>
                            <span class="transform group-hover/btn:translate-x-1.5 transition-transform duration-300">→</span>
                        </button>
                    </div>
                </div>

                <!-- --------------------------------------------------------- -->
                <!-- TIER: The Canopy Glide (Desktop: Right | Mobile: 3rd)      -->
                <!-- --------------------------------------------------------- -->
                <div 
                    class="tariff-row order-3 md:order-3 relative flex flex-col justify-between p-7 sm:p-9 lg:p-11 bg-[#111B15] border border-[#C8A45D]/30 hover:border-[#C8A45D]/60 rounded-none transition-all duration-300 group cursor-pointer"
                    data-package="The Canopy Glide + Zipline (₹1,600 / person)"
                    tabindex="0"
                    role="button"
                >
                    <!-- Top & Middle Content -->
                    <div>
                        <!-- Tier Header Kicker -->
                        <div class="min-h-[26px] flex items-center mb-3">
                            <span class="text-[9px] sm:text-[10px] uppercase tracking-[0.25em] text-[#C8A45D] font-medium">
                                <?php esc_html_e('Canopy Adventure', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Serif Title -->
                        <h3 class="font-serif text-2xl sm:text-3xl text-white font-normal tracking-tight mb-6 sm:mb-8 transition-colors duration-300 group-hover:text-[#DFCAA0]">
                            <?php esc_html_e('The Canopy Glide', 'premium-dandeli'); ?>
                        </h3>

                        <!-- Monumental Price Block -->
                        <div class="mb-6 sm:mb-8 pb-6 sm:pb-8 border-b border-[#C8A45D]/15">
                            <div class="flex items-baseline gap-1">
                                <span class="font-serif text-4xl sm:text-5xl lg:text-6xl text-white font-normal tracking-tight">₹1,600</span>
                            </div>
                            <span class="text-[10px] sm:text-[11px] uppercase tracking-[0.25em] text-[#C8A45D] font-medium block mt-1.5">
                                <?php esc_html_e('per person · all-inclusive', 'premium-dandeli'); ?>
                            </span>
                        </div>

                        <!-- Single Clear Differentiator -->
                        <div class="mb-8 sm:mb-12">
                            <span class="text-[10px] uppercase tracking-[0.25em] text-[#C8A45D] font-medium block mb-2">
                                <?php esc_html_e('+ Aerial Adventure', 'premium-dandeli'); ?>
                            </span>
                            <p class="font-sans text-xs sm:text-sm font-light text-stone-200 leading-relaxed">
                                <?php esc_html_e('Everything in Jungle Retreat, plus Aerial Zipline across the forest canopy.', 'premium-dandeli'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Full-Width Bottom Button (Locks to Exact Desktop Baseline) -->
                    <div class="pt-4">
                        <button 
                            type="button" 
                            class="open-booking-drawer w-full py-3.5 sm:py-4 px-6 text-xs uppercase tracking-[0.22em] font-medium text-[#F6F4EF] border border-[#C8A45D]/50 hover:bg-[#C8A45D] hover:border-[#C8A45D] hover:text-[#0C130F] transition-all duration-300 inline-flex items-center justify-center gap-2.5 focus:outline-none group/btn"
                            data-package="The Canopy Glide + Zipline (₹1,600 / person)"
                        >
                            <span><?php esc_html_e('Reserve This Package', 'premium-dandeli'); ?></span>
                            <span class="text-[#C8A45D] group-hover/btn:text-[#0C130F] transform group-hover/btn:translate-x-1.5 transition-transform duration-300">→</span>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Quiet Policy Footnote with Upgraded Contrast and Legibility -->
            <div class="mt-10 sm:mt-12 pt-6 border-t border-[#C8A45D]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs font-light leading-relaxed">
                <p class="text-stone-300">
                    <span class="text-[#C8A45D] font-medium tracking-wide"><?php esc_html_e("Children's Tariff:", 'premium-dandeli'); ?></span>
                    <?php esc_html_e('Ages 5–10 charged at 50%; young explorers under 5 stay and dine complimentary.', 'premium-dandeli'); ?>
                </p>
                <p class="text-stone-400 text-xs">
                    <?php esc_html_e('Transportation to and from the resort is not included in package rates.', 'premium-dandeli'); ?>
                </p>
            </div>

        </div>

        <!-- Subtle Champagne Gold Hairline Divider Transitioning into Deep Forest Charcoal Footer -->
        <div class="absolute bottom-0 left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-[#C8A45D]/40 to-transparent pointer-events-none" aria-hidden="true"></div>
    </section>


    <!-- ===================================================================== -->
    <!-- CHAPTER 5: WATERSIDE & DINING INTERLUDE (Cinema Aperture Reveal)      -->
    <!-- ===================================================================== -->
    <section 
        id="interlude" 
        class="relative z-10 [isolation:isolate] w-full bg-[#F6F4EF] p-0 h-[140svh] md:h-[155svh]"
        aria-label="<?php esc_attr_e('Gastronomy and Serenity Interlude', 'premium-dandeli'); ?>"
    >
        <!-- Sticky Viewport Wrapper (CSS native sticky across the runway; no GSAP pin) -->
        <div id="interlude-sticky-wrap" class="sticky top-0 h-[100svh] w-full overflow-hidden flex items-center justify-center">

            <!-- Cinema Aperture Frame (Expands from Warm Alabaster gallery mat to 100% full-bleed edge-to-edge) -->
            <div 
                id="interlude-aperture" 
                class="relative w-full h-[100svh] flex items-center justify-center overflow-hidden bg-[#0C130F] px-6 sm:px-12 py-8 sm:py-12 will-change-[clip-path]"
            >
                <!-- Scrubbed Parallax Background Image (Bulletproof Overscan) -->
                <div class="parallax-stage absolute inset-x-0 -top-[15%] w-full h-[130%] overflow-hidden pointer-events-none z-0 will-change-transform">
                    <img 
                        id="interlude-bg" 
                        src="<?php echo esc_url($interlude_pool_url); ?>" 
                        alt="<?php esc_attr_e('Waterside Pool and Open-Air Dining at Premium Dandeli', 'premium-dandeli'); ?>" 
                        class="absolute inset-0 w-full h-full object-cover object-center will-change-transform transform-gpu select-none brightness-[1.08] contrast-[1.04]"
                        loading="lazy"
                        decoding="async"
                    >
                </div>

                <!-- Soft Architectural Scrim: Subtle Dark Cushion Behind Centered Copy Fading Out to Clear Twilight Vistas -->
                <div class="absolute inset-0 bg-gradient-to-b from-[#0C130F]/40 via-transparent to-[#0C130F]/50 pointer-events-none z-10" aria-hidden="true"></div>
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_rgba(12,19,15,0.48)_0%,_rgba(12,19,15,0.28)_50%,_rgba(12,19,15,0.15)_85%)] pointer-events-none z-10" aria-hidden="true"></div>

                <!-- Editorial Centerpiece Block -->
                <div id="interlude-copy" class="relative z-20 max-w-3xl mx-auto text-center px-4 will-change-transform">
                    
                    <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-[#C8A45D] block mb-4 drop-shadow-[0_2px_8px_rgba(0,0,0,0.85)]">
                        <?php esc_html_e('05 / GASTRONOMY & SERENITY', 'premium-dandeli'); ?>
                    </span>

                    <h2 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-normal text-white tracking-tight leading-[1.12] mb-6 sm:mb-8 drop-shadow-[0_4px_16px_rgba(0,0,0,0.95)] drop-shadow-[0_1px_3px_rgba(0,0,0,0.9)]">
                        <?php esc_html_e('From Morning Mist to Lakeside Feasts', 'premium-dandeli'); ?>
                    </h2>

                    <p class="font-sans text-base sm:text-lg lg:text-xl font-light text-stone-100 leading-relaxed mb-8 drop-shadow-[0_2px_8px_rgba(0,0,0,0.95)]">
                        <?php esc_html_e('3 Freshly Prepared Veg & Non-Veg Buffet Meals (1 Lunch, 1 Dinner, 1 Breakfast) included with every stay. Locally sourced coastal spices, fresh riverside harvests, and open-air dining framed by living teak and bamboo.', 'premium-dandeli'); ?>
                    </p>

                    <div class="inline-flex items-center gap-3 text-xs uppercase tracking-[0.25em] text-[#DFCAA0] border border-[#C8A45D]/50 bg-[#0C130F]/70 backdrop-blur-md py-2.5 px-6 shadow-[0_4px_20px_rgba(0,0,0,0.6)]">
                        <span><?php esc_html_e('Inclusive Dining • Unlimited Buffets', 'premium-dandeli'); ?></span>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- ===================================================================== -->
    <!-- CHAPTER 6: SANCTUARIES IN THE WILD (Warm Alabaster #F6F4EF)            -->
    <!-- ===================================================================== -->
    <section 
        id="sanctuaries" 
        class="relative z-20 [isolation:isolate] bg-[#F6F4EF] text-stone-900 py-28 sm:py-36 lg:py-44 px-6 sm:px-10 md:px-16 lg:px-24 border-t border-stone-200" 
        aria-labelledby="sanctuaries-heading"
    >
        <span id="stay" class="absolute -top-24 pointer-events-none" aria-hidden="true"></span>
        <div class="max-w-7xl mx-auto">

            <!-- Asymmetric Editorial Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16 sm:mb-24 pb-8 border-b border-[#C8A45D]/30">
                <div>
                    <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-[#C8A45D] block mb-3">
                        <?php esc_html_e('06 / ACCOMMODATIONS', 'premium-dandeli'); ?>
                    </span>
                    <h2 id="sanctuaries-heading" class="resort-heading font-serif text-4xl sm:text-5xl lg:text-6xl font-normal text-[#111C16] tracking-tight">
                        <?php esc_html_e('Sanctuaries in the Wild', 'premium-dandeli'); ?>
                    </h2>
                </div>
                <p class="font-sans text-sm sm:text-base font-light text-stone-600 max-w-md">
                    <?php esc_html_e('Elemental rainforest stillness paired with quiet, modern architectural comfort.', 'premium-dandeli'); ?>
                </p>
            </div>

            <!-- Calm Symmetrical 2-Column Gallery Layout (0px Razor-Sharp Edges) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16 xl:gap-20">

                <!-- --------------------------------------------------------- -->
                <!-- STAY 1: The Forest-View Suites                            -->
                <!-- --------------------------------------------------------- -->
                <article class="stay-anim-card will-change-transform flex flex-col justify-between">
                    
                    <div>
                        <!-- Razor-Sharp Architectural Photo Stage with Offset Hairline Frame -->
                        <div class="pr-3 pb-3 sm:pr-4 sm:pb-4 lg:pr-4.5 lg:pb-4.5">
                            <div class="relative">
                                <!-- Architectural Offset Champagne-Gold Hairline Frame (Behind Photo) -->
                                <div 
                                    class="stay-offset-frame absolute inset-0 translate-x-2.5 translate-y-2.5 sm:translate-x-3 sm:translate-y-3 lg:translate-x-3.5 lg:translate-y-3.5 border border-[#C8A45D]/60 pointer-events-none z-0" 
                                    aria-hidden="true"
                                ></div>

                                <!-- Foreground Photograph Stage (0px Corners, Crisp 1px border) -->
                                <div class="curtain-frame relative z-10 overflow-hidden bg-stone-900 shadow-xl border border-[#C8A45D]/25 group">
                                    <img 
                                        id="suite-photo-main" 
                                        src="<?php echo esc_url($room_suite_url); ?>" 
                                        alt="<?php esc_attr_e('The Forest-View Suites at Premium Dandeli Resort', 'premium-dandeli'); ?>" 
                                        class="w-full h-[240px] sm:h-[300px] md:h-[320px] lg:h-[350px] xl:h-[370px] object-cover object-center select-none"
                                        loading="lazy"
                                        decoding="async"
                                    >

                                    <!-- Suite View / Stone Washroom Switcher (Bottom-Left Inset Architectural Tab Bar) -->
                                    <div class="absolute bottom-3 left-3 sm:bottom-4 sm:left-4 z-20 inline-flex items-center bg-[#F6F4EF] border border-[#C8A45D]/50 shadow-md p-0.5 sm:p-1 select-none">
                                        <button 
                                            type="button" 
                                            id="btn-suite-room" 
                                            class="suite-switch-tab font-medium text-[#111C16] border-b-2 border-[#C8A45D] py-1 px-2.5 sm:px-3 text-[10px] sm:text-xs uppercase tracking-wider inline-flex items-center focus:outline-none transition-all duration-300"
                                            data-src="<?php echo esc_url($room_suite_url); ?>"
                                        >
                                            <?php esc_html_e('Suite View', 'premium-dandeli'); ?>
                                        </button>
                                        <button 
                                            type="button" 
                                            id="btn-suite-bath" 
                                            class="suite-switch-tab text-stone-500 hover:text-[#111C16] border-b-2 border-transparent py-1 px-2.5 sm:px-3 text-[10px] sm:text-xs uppercase tracking-wider inline-flex items-center focus:outline-none transition-all duration-300"
                                            data-src="<?php echo esc_url($room_bath_url); ?>"
                                        >
                                            <?php esc_html_e('Stone Washroom', 'premium-dandeli'); ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Content Block: Title & Concise Specs (Exact Horizontal Baseline with Stay 2) -->
                        <div class="pt-6 sm:pt-7">
                            <h3 class="font-serif text-2xl sm:text-3xl text-[#111C16] font-normal leading-snug mb-2.5">
                                <?php esc_html_e('The Forest-View Suites', 'premium-dandeli'); ?>
                            </h3>

                            <p class="font-sans text-xs sm:text-sm text-stone-600 font-light tracking-wide mb-6">
                                <?php esc_html_e('Couples & Families · AC · Lounge Seating · Private Stone Bath', 'premium-dandeli'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Architectural Deep Jungle Green CTA Button -->
                    <div>
                        <button 
                            type="button" 
                            class="open-booking-drawer group w-full sm:w-auto inline-flex items-center justify-center gap-3 text-xs uppercase tracking-[0.25em] font-medium text-[#F6F4EF] bg-[#111C16] border border-[#111C16] hover:bg-[#C8A45D] hover:border-[#C8A45D] hover:text-[#0C130F] py-3.5 px-7 sm:px-8 sm:py-4 shadow-sm hover:shadow-lg transition-all duration-300 focus:outline-none"
                            data-stay="Forest-View Suite"
                        >
                            <span class="relative z-10"><?php esc_html_e('Check Availability', 'premium-dandeli'); ?></span>
                            <span class="relative z-10 transform group-hover:translate-x-1.5 transition-transform duration-300 text-[#C8A45D] group-hover:text-[#0C130F]">→</span>
                        </button>
                    </div>

                </article>


                <!-- --------------------------------------------------------- -->
                <!-- STAY 2: The Group AC Tents                                -->
                <!-- --------------------------------------------------------- -->
                <article class="stay-anim-card will-change-transform flex flex-col justify-between">
                    
                    <div>
                        <!-- Razor-Sharp Architectural Photo Stage with Offset Hairline Frame -->
                        <div class="pr-3 pb-3 sm:pr-4 sm:pb-4 lg:pr-4.5 lg:pb-4.5">
                            <div class="relative">
                                <!-- Architectural Offset Champagne-Gold Hairline Frame (Behind Photo) -->
                                <div 
                                    class="stay-offset-frame absolute inset-0 translate-x-2.5 translate-y-2.5 sm:translate-x-3 sm:translate-y-3 lg:translate-x-3.5 lg:translate-y-3.5 border border-[#C8A45D]/60 pointer-events-none z-0" 
                                    aria-hidden="true"
                                ></div>

                                <!-- Foreground Photograph Stage (0px Corners, Crisp 1px border) -->
                                <div class="curtain-frame relative z-10 overflow-hidden bg-stone-900 shadow-xl border border-[#C8A45D]/25 group">
                                    <img 
                                        src="<?php echo esc_url($room_tent_url); ?>" 
                                        alt="<?php esc_attr_e('The Group AC Tents at Premium Dandeli Resort', 'premium-dandeli'); ?>" 
                                        class="w-full h-[240px] sm:h-[300px] md:h-[320px] lg:h-[350px] xl:h-[370px] object-cover object-center select-none"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Content Block: Title & Concise Specs (Exact Horizontal Baseline with Stay 1) -->
                        <div class="pt-6 sm:pt-7">
                            <h3 class="font-serif text-2xl sm:text-3xl text-[#111C16] font-normal leading-snug mb-2.5">
                                <?php esc_html_e('The Group AC Tents', 'premium-dandeli'); ?>
                            </h3>

                            <p class="font-sans text-xs sm:text-sm text-stone-600 font-light tracking-wide mb-6">
                                <?php esc_html_e('Friends & Squads · AC · Communal Bedding · Attached Bath', 'premium-dandeli'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Architectural Deep Jungle Green CTA Button -->
                    <div>
                        <button 
                            type="button" 
                            class="open-booking-drawer group w-full sm:w-auto inline-flex items-center justify-center gap-3 text-xs uppercase tracking-[0.25em] font-medium text-[#F6F4EF] bg-[#111C16] border border-[#111C16] hover:bg-[#C8A45D] hover:border-[#C8A45D] hover:text-[#0C130F] py-3.5 px-7 sm:px-8 sm:py-4 shadow-sm hover:shadow-lg transition-all duration-300 focus:outline-none"
                            data-stay="Group AC Tent"
                        >
                            <span class="relative z-10"><?php esc_html_e('Check Availability', 'premium-dandeli'); ?></span>
                            <span class="relative z-10 transform group-hover:translate-x-1.5 transition-transform duration-300 text-[#C8A45D] group-hover:text-[#0C130F]">→</span>
                        </button>
                    </div>

                </article>

            </div>

            <!-- ============================================================= -->
            <!-- 150-GUEST CAPACITY ARCHITECTURAL BAND                         -->
            <!-- Sleek full-width editorial callout framed by thin gold hairlines -->
            <!-- ============================================================= -->
            <div class="mt-16 sm:mt-24 lg:mt-28 pt-10 sm:pt-14 pb-10 sm:pb-14 border-t border-b border-[#C8A45D]/35">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 sm:gap-8 lg:gap-14">
                    
                    <!-- Left: Subheading Kicker, Display Headline, and Supporting Copy -->
                    <div class="max-w-3xl">
                        <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-[#C8A45D] block mb-2.5">
                            <?php esc_html_e('Private Buyouts & Group Retreats', 'premium-dandeli'); ?>
                        </span>
                        <h3 class="font-serif text-2xl sm:text-4xl lg:text-5xl text-[#111C16] font-normal tracking-tight mb-3">
                            <?php esc_html_e('Hosting Up to 150 Guests.', 'premium-dandeli'); ?>
                        </h3>
                        <p class="font-sans text-xs sm:text-base font-light text-stone-600 leading-relaxed max-w-2xl">
                            <?php esc_html_e('Designed for corporate offsites, college excursions, and grand family gatherings—combining Forest-View Suites and Group AC Tents across one private wilderness estate.', 'premium-dandeli'); ?>
                        </p>
                    </div>

                    <!-- Right: Refined Understated CTA Link -->
                    <div class="lg:flex-shrink-0 w-full sm:w-auto pt-2 lg:pt-0">
                        <button 
                            type="button" 
                            class="open-booking-drawer group w-full sm:w-auto inline-flex items-center justify-center gap-3 text-xs sm:text-sm uppercase tracking-[0.25em] font-medium text-[#111C16] hover:text-[#C8A45D] transition-all duration-300 py-3.5 sm:py-4 px-6 sm:px-9 min-h-[44px] border border-[#111C16]/25 hover:border-[#C8A45D] bg-[#F6F4EF] hover:bg-[#111C16] hover:text-white shadow-sm focus:outline-none"
                            data-package="Group / Corporate Event (Up to 150 Guests)"
                            data-stay="The Group AC Tent"
                            data-guests="25"
                        >
                            <span><?php esc_html_e('Request Group Quote', 'premium-dandeli'); ?></span>
                            <span class="text-[#C8A45D] transform group-hover:translate-x-1.5 transition-transform duration-300">→</span>
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- ===================================================================== -->
    <!-- CHAPTER 7: THE GALLERY (Deep Jungle Green #111C16)                     -->
    <!-- 35mm Architectural Contact Sheet · Continuous Infinite Loop Marquee    -->
    <!-- ===================================================================== -->
    <?php
    $gallery_plates = [
        1 => [
            'url'    => premium_dandeli_asset('assets/images/gallery8.webp', ['assets/images/gallery8.jpeg']),
            'title'  => __('The Waterfall Bridge', 'premium-dandeli'),
            'time'   => '06:45 PM',
            'desc'   => __('River footbridge and waterfall weir illuminated beneath the twilight forest canopy.', 'premium-dandeli'),
            'width'  => 'w-[84vw] sm:w-[580px] lg:w-[640px]',
        ],
        2 => [
            'url'    => premium_dandeli_asset('assets/images/gallery5.webp', ['assets/images/gallery5.jpeg']),
            'title'  => __('Lakeside Infinity Pool', 'premium-dandeli'),
            'time'   => '03:30 PM',
            'desc'   => __('Freshwater lap pool framed by living teak forest and the quiet Kali riverbank.', 'premium-dandeli'),
            'width'  => 'w-[80vw] sm:w-[520px] lg:w-[580px]',
        ],
        3 => [
            'url'    => premium_dandeli_asset('assets/images/gallery10.webp', ['assets/images/gallery10.jpeg']),
            'title'  => __('Forest Sanctuary Cottages', 'premium-dandeli'),
            'time'   => '10:00 AM',
            'desc'   => __('Earthy vernacular cottages nestled under cathedral bamboo and morning sun.', 'premium-dandeli'),
            'width'  => 'w-[74vw] sm:w-[460px] lg:w-[500px]',
        ],
        4 => [
            'url'    => premium_dandeli_asset('assets/images/gallery2.webp', ['assets/images/gallery2.jpeg']),
            'title'  => __('Open-Air Evening Dining', 'premium-dandeli'),
            'time'   => '08:15 PM',
            'desc'   => __('Freshly prepared coastal buffet dinners and conversations under glowing lanterns.', 'premium-dandeli'),
            'width'  => 'w-[82vw] sm:w-[540px] lg:w-[600px]',
        ],
        5 => [
            'url'    => premium_dandeli_asset('assets/images/gallery7.webp', ['assets/images/gallery7.jpeg']),
            'title'  => __('Safari Tent Walkway', 'premium-dandeli'),
            'time'   => '07:00 PM',
            'desc'   => __('Stone cobblestone promenade connecting luxury Swiss tents at dusk.', 'premium-dandeli'),
            'width'  => 'w-[74vw] sm:w-[460px] lg:w-[500px]',
        ],
        6 => [
            'url'    => premium_dandeli_asset('assets/images/gallery4.webp', ['assets/images/gallery4.jpeg']),
            'title'  => __('The Activity Pavilion', 'premium-dandeli'),
            'time'   => '05:30 PM',
            'desc'   => __('Lawn lounge terrace with twilight chess, archery target, and hanging lanterns.', 'premium-dandeli'),
            'width'  => 'w-[80vw] sm:w-[520px] lg:w-[560px]',
        ],
        7 => [
            'url'    => premium_dandeli_asset('assets/images/gallery6.webp', ['assets/images/gallery6.jpeg']),
            'title'  => __('Veranda Twilight Tea', 'premium-dandeli'),
            'time'   => '06:00 PM',
            'desc'   => __('Steaming Malabar tea and evening snacks overlooking the illuminated lawns.', 'premium-dandeli'),
            'width'  => 'w-[74vw] sm:w-[460px] lg:w-[500px]',
        ],
        8 => [
            'url'    => premium_dandeli_asset('assets/images/gallery9.webp', ['assets/images/gallery9.jpeg']),
            'title'  => __('Suite Downtime', 'premium-dandeli'),
            'time'   => '09:30 PM',
            'desc'   => __('Unwinding in spacious air-conditioned suites after a full day on the river.', 'premium-dandeli'),
            'width'  => 'w-[78vw] sm:w-[500px] lg:w-[540px]',
        ],
        9 => [
            'url'    => premium_dandeli_asset('assets/images/gallery1.webp', ['assets/images/gallery1.jpeg']),
            'title'  => __('The Group Suite Interior', 'premium-dandeli'),
            'time'   => '02:00 PM',
            'desc'   => __('Minimalist teak furniture and crisp linens tailored for group retreats.', 'premium-dandeli'),
            'width'  => 'w-[74vw] sm:w-[460px] lg:w-[500px]',
        ],
        10 => [
            'url'    => premium_dandeli_asset('assets/images/gallery3.webp', ['assets/images/gallery3.jpeg']),
            'title'  => __('High-Ceiling Family Villa', 'premium-dandeli'),
            'time'   => '11:30 AM',
            'desc'   => __('Airy vaulted interiors with forest window vistas and generous lounging space.', 'premium-dandeli'),
            'width'  => 'w-[82vw] sm:w-[540px] lg:w-[600px]',
        ],
    ];
    ?>
    <section 
        id="exhibition" 
        class="relative z-30 [isolation:isolate] bg-[#111C16] text-[#F6F4EF] border-t border-[#C8A45D]/20 overflow-hidden" 
        aria-labelledby="exhibition-heading"
    >
        <!-- Top Editorial Museum Bar -->
        <div class="max-w-7xl mx-auto px-6 sm:px-10 md:px-16 lg:px-24 pt-20 sm:pt-28 pb-8 sm:pb-12 border-b border-[#C8A45D]/20">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-[#C8A45D] block mb-3">
                        <?php esc_html_e('07 / THE GALLERY', 'premium-dandeli'); ?>
                    </span>
                    <h2 id="exhibition-heading" class="resort-heading font-serif text-4xl sm:text-5xl lg:text-6xl font-normal text-white tracking-tight">
                        <?php esc_html_e('Life at the Resort', 'premium-dandeli'); ?>
                    </h2>
                    <p class="font-sans text-xs sm:text-sm font-light text-stone-400 max-w-lg leading-relaxed mt-3">
                        <?php esc_html_e('A continuous 35mm visual chronicle of waterside afternoons, open-air gatherings, and living teak canopy.', 'premium-dandeli'); ?>
                    </p>
                </div>

                <!-- Right: Live Plate Counter & Motion Cue -->
                <div class="flex items-center gap-6 sm:gap-10">
                    <div class="flex items-baseline gap-1.5 font-serif">
                        <span id="exhibition-counter" class="text-2xl sm:text-3xl text-[#C8A45D] font-normal tracking-wider">10</span>
                        <span class="text-stone-500 text-xs sm:text-sm font-light"><?php esc_html_e('Plates', 'premium-dandeli'); ?></span>
                    </div>
                    <div class="flex items-center gap-2.5 text-[10px] uppercase tracking-[0.25em] text-stone-400 select-none">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#C8A45D] animate-pulse"></span>
                        <span class="hidden lg:inline"><?php esc_html_e('Hover to Pause · Click to Enlarge', 'premium-dandeli'); ?></span>
                        <span class="lg:hidden"><?php esc_html_e('Tap to Enlarge', 'premium-dandeli'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Continuous Infinite Horizontal Marquee Stage (Architectural 35mm Contact Sheet) -->
        <div id="exhibition-marquee-wrap" class="relative w-full overflow-hidden py-10 sm:py-14 lg:py-16 select-none group border-y border-[#C8A45D]/15 bg-[#0D1611]/40">
            <div id="exhibition-marquee-track" class="flex items-start will-change-transform">
                
                <?php for ($loop = 0; $loop < 2; $loop++) : ?>
                    <div class="flex items-start gap-6 sm:gap-8 lg:gap-10 pr-6 sm:pr-8 lg:pr-10 flex-shrink-0" aria-hidden="<?php echo $loop === 1 ? 'true' : 'false'; ?>">
                        <?php foreach ($gallery_plates as $idx => $plate) : ?>
                            <article 
                                class="exhibition-plate group/plate relative flex-shrink-0 cursor-pointer select-none <?php echo esc_attr($plate['width']); ?>"
                                data-index="<?php echo esc_attr($idx); ?>"
                                data-src="<?php echo esc_url($plate['url']); ?>"
                                data-title="<?php echo esc_attr($plate['title']); ?>"
                                data-time="<?php echo esc_attr($plate['time']); ?>"
                                data-desc="<?php echo esc_attr($plate['desc']); ?>"
                                tabindex="0"
                                role="button"
                                aria-label="<?php echo esc_attr(sprintf(__('View Plate %02d: %s in fullscreen', 'premium-dandeli'), $idx, $plate['title'])); ?>"
                            >
                                <!-- Image Frame: Uniform Horizon Height, Razor-sharp 0px corners, 35mm film border -->
                                <div class="relative overflow-hidden bg-[#0C130F] border border-[#C8A45D]/25 group-hover/plate:border-[#C8A45D] transition-colors duration-400 shadow-2xl h-[270px] sm:h-[350px] lg:h-[420px]">
                                    <img 
                                        src="<?php echo esc_url($plate['url']); ?>" 
                                        alt="<?php echo esc_attr($plate['title']); ?>" 
                                        class="exhibition-photo w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover/plate:scale-105"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    
                                    <!-- Filmic ambient vignette -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/20 pointer-events-none"></div>

                                    <!-- 35mm Negative Frame Micro-Badge -->
                                    <div class="absolute top-3 left-3 text-[9px] font-mono tracking-widest text-[#C8A45D]/80 bg-[#0C130F]/85 backdrop-blur-sm px-1.5 py-0.5 border border-[#C8A45D]/20 pointer-events-none select-none">
                                        <?php printf(__('35MM · %02d', 'premium-dandeli'), $idx); ?>
                                    </div>

                                    <!-- Expand View Micro-Glyph -->
                                    <div class="absolute top-3 right-3 w-7 h-7 bg-[#0C130F]/85 backdrop-blur-sm border border-[#C8A45D]/30 flex items-center justify-center text-[#C8A45D] opacity-0 group-hover/plate:opacity-100 transition-opacity duration-300 pointer-events-none">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Architectural Contact Sheet Caption Strictly Below Photograph -->
                                <div class="mt-3.5 flex items-baseline justify-between gap-3 text-xs border-b border-[#C8A45D]/15 pb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-[#C8A45D] text-[11px] font-medium tracking-wider"><?php printf('%02d', $idx); ?></span>
                                        <span class="text-stone-600">·</span>
                                        <h3 class="text-white font-serif text-sm tracking-wide group-hover/plate:text-[#DFCAA0] transition-colors duration-300 m-0 p-0 inline font-normal"><?php echo esc_html($plate['title']); ?></h3>
                                    </div>
                                    <span class="text-[#C8A45D] font-mono text-[10px] tracking-widest whitespace-nowrap"><?php echo esc_html($plate['time']); ?></span>
                                </div>
                                <p class="font-sans text-[11px] sm:text-xs font-light text-stone-400 leading-relaxed mt-1 line-clamp-2">
                                    <?php echo esc_html($plate['desc']); ?>
                                </p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endfor; ?>

            </div>
        </div>

        <!-- Razor-Thin Champagne Gold Divider transitioning into The Guestbook -->
        <div class="w-full h-[1px] bg-gradient-to-r from-transparent via-[#C8A45D]/30 to-transparent relative"></div>
    </section>


    <!-- ===================================================================== -->
    <!-- CHAPTER 8: GUEST NOTES (Warm Alabaster #F6F4EF)                       -->
    <!-- Asymmetric Editorial Split · Borderless Typographic Stream            -->
    <!-- ===================================================================== -->
    <?php
    $guest_reflections = [
        1 => [
            'name'    => 'Shweta Davari',
            'context' => __('Verified Google Guest', 'premium-dandeli'),
            'quote'   => __('The resort service was amazing. Rooms are neat and clean. The food is also delicious and service is also good. Overall nice and recommendable.', 'premium-dandeli'),
        ],
        2 => [
            'name'    => 'Prachi Chingale',
            'context' => __('Verified Google Guest', 'premium-dandeli'),
            'quote'   => __('The location is peaceful, surrounded by beautiful greenery, and perfect for a relaxing escape.', 'premium-dandeli'),
        ],
        3 => [
            'name'    => 'Raghuram Hingoli',
            'context' => __('Google Local Guide', 'premium-dandeli'),
            'quote'   => __("Really appreciate the service I received here. If I visit again, it's because of Badri Brother—felt very happy with his warmth, service, and quick response.", 'premium-dandeli'),
        ],
        4 => [
            'name'    => 'Aditya Wadkar',
            'context' => __('Verified Google Guest', 'premium-dandeli'),
            'quote'   => __('Good ambiance and service. Food was delicious, and the accommodations are affordable.', 'premium-dandeli'),
        ],
        5 => [
            'name'    => 'Kashish Bareth',
            'context' => __('Verified Google Guest', 'premium-dandeli'),
            'quote'   => __('Such a comfortable and beautiful resort—the best I have ever seen.', 'premium-dandeli'),
        ],
    ];
    ?>
    <section 
        id="reviews" 
        class="relative z-20 [isolation:isolate] bg-[#F6F4EF] text-stone-900 py-24 sm:py-32 lg:py-36 px-6 sm:px-10 md:px-16 lg:px-24 border-t border-stone-200" 
        aria-labelledby="reviews-heading"
    >
        <div class="max-w-7xl mx-auto">

            <!-- Asymmetric Editorial Split (Zero Card Boxes) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 xl:gap-20 items-start">

                <!-- --------------------------------------------------------- -->
                <!-- LEFT COLUMN: Sticky Trust Anchor (Desktop Sticky)         -->
                <!-- --------------------------------------------------------- -->
                <div class="lg:col-span-5 xl:col-span-4 lg:sticky lg:top-32 xl:top-36 self-start">
                    
                    <!-- Section Eyebrow -->
                    <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-[0.3em] text-[#C8A45D] block mb-3">
                        <?php esc_html_e('08 / GUEST NOTES', 'premium-dandeli'); ?>
                    </span>

                    <!-- Grounded Serif Title -->
                    <h2 id="reviews-heading" class="resort-heading font-serif text-4xl sm:text-5xl font-normal text-[#111C16] tracking-tight leading-[1.1] mb-6">
                        <?php esc_html_e('Guest Notes', 'premium-dandeli'); ?>
                    </h2>

                    <!-- Trust Score & Star Glyphs -->
                    <div class="pt-6 border-t border-[#C8A45D]/30 mb-6">
                        <div class="flex items-baseline gap-3 mb-2">
                            <span class="font-serif text-5xl sm:text-6xl font-normal text-[#111C16] tracking-tight leading-none">4.8</span>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-1 text-[#C8A45D]" aria-label="<?php esc_attr_e('5 out of 5 stars', 'premium-dandeli'); ?>">
                                    <?php for ($s = 0; $s < 5; $s++) : ?>
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    <?php endfor; ?>
                                </div>
                                <span class="font-sans text-[11px] uppercase tracking-[0.2em] text-stone-500 font-medium mt-1">
                                    <?php esc_html_e('350+ Google Reflections', 'premium-dandeli'); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Trust Note Prose -->
                    <p class="font-sans text-xs sm:text-sm font-light text-stone-600 leading-relaxed mb-8">
                        <?php esc_html_e('Every reflection presented here is unedited and shared directly by travelers on Google Maps. Personal hosting, authentic coastal spices, and quiet Kali river waters.', 'premium-dandeli'); ?>
                    </p>

                    <!-- Clean External Link -->
                    <div>
                        <a 
                            href="https://maps.app.goo.gl/awtcinhdigqKNsf68?g_st=awb" 
                            target="_blank" 
                            rel="noopener noreferrer" 
                            class="group inline-flex items-center gap-2.5 text-xs uppercase tracking-[0.22em] font-medium text-[#111C16] hover:text-[#8F7034] pb-1.5 border-b border-[#111C16] hover:border-[#8F7034] transition-colors focus:outline-none"
                            title="<?php esc_attr_e('Open resort reviews on Google Maps in a new tab', 'premium-dandeli'); ?>"
                        >
                            <span><?php esc_html_e('Read All Reviews on Google', 'premium-dandeli'); ?></span>
                            <span class="text-[#C8A45D] transform group-hover:translate-x-1 group-hover:-translate-y-0.5 transition-transform duration-200">↗</span>
                        </a>
                    </div>

                </div>

                <!-- --------------------------------------------------------- -->
                <!-- RIGHT COLUMN: Borderless Typographic Review Stream        -->
                <!-- --------------------------------------------------------- -->
                <div id="reviews-list" class="lg:col-span-7 xl:col-span-8 flex flex-col divide-y divide-[#111C16]/15 border-t border-b border-[#111C16]/15">
                    <?php foreach ($guest_reflections as $idx => $review) : ?>
                        <article class="guest-note-row py-8 sm:py-10 transition-colors duration-200">
                            <!-- Index & Star Glyph Micro-Row -->
                            <div class="flex items-center justify-between text-xs mb-3">
                                <span class="font-mono text-xs text-[#C8A45D] font-medium tracking-wider">
                                    <?php printf('%02d / 05', $idx); ?>
                                </span>
                                <div class="flex items-center gap-0.5 text-[#C8A45D]/90 text-[11px]" aria-hidden="true">
                                    ★★★★★
                                </div>
                            </div>

                            <!-- Monumental Serif Quote -->
                            <blockquote class="font-serif text-xl sm:text-2xl lg:text-[1.65rem] font-normal text-[#111C16] leading-snug sm:leading-[1.38] tracking-tight mb-5">
                                “<?php echo esc_html($review['quote']); ?>”
                            </blockquote>

                            <!-- Reviewer Attribution Foot -->
                            <div class="flex flex-wrap items-center justify-between gap-3 text-xs pt-1">
                                <div class="flex items-center gap-2.5">
                                    <cite class="font-serif text-sm sm:text-base font-medium text-[#111C16] not-italic">
                                        <?php echo esc_html($review['name']); ?>
                                    </cite>
                                    <span class="text-stone-300">·</span>
                                    <span class="font-sans text-xs text-stone-500 font-light">
                                        <?php echo esc_html($review['context']); ?>
                                    </span>
                                </div>
                                <span class="inline-flex items-center gap-1 text-[10px] uppercase tracking-wider text-emerald-900 font-mono">
                                    <span class="text-emerald-700 font-bold">✓</span>
                                    <span><?php esc_html_e('Verified Google Review', 'premium-dandeli'); ?></span>
                                </span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

            </div>

        </div>
    </section>


    <!-- ===================================================================== -->
    <!-- SITE FOOTER (Deep Forest Charcoal #0C130F)                           -->
    <!-- ===================================================================== -->
    <footer 
        id="colophon" 
        class="site-footer relative z-20 [isolation:isolate] bg-[#0C130F] text-[#F6F4EF] pt-12 sm:pt-14 lg:pt-16 pb-24 sm:pb-28 lg:pb-20 px-6 sm:px-10 md:px-16 lg:px-24 border-t border-[#C8A45D]/20" 
        role="contentinfo"
    >
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8">
            
            <div class="flex flex-col items-center md:items-start gap-2 text-center md:text-left">
                <img src="<?php echo esc_url($logo_url); ?>" alt="Premium Dandeli Logo" class="h-16 w-auto object-contain" loading="lazy" decoding="async" width="160" height="64">
                <a 
                    href="https://maps.app.goo.gl/awtcinhdigqKNsf68?g_st=awb" 
                    target="_blank" 
                    rel="noopener noreferrer" 
                    class="text-[11px] text-stone-400 hover:text-[#C8A45D] tracking-wider font-light mt-1 inline-flex items-center gap-1.5 transition-colors duration-200 group focus:outline-none"
                    title="<?php esc_attr_e('View Resort on Google Maps', 'premium-dandeli'); ?>"
                >
                    <svg class="w-3.5 h-3.5 text-[#C8A45D]/75 group-hover:text-[#C8A45D] flex-shrink-0 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                    <span><?php esc_html_e('Western Ghats, Dandeli', 'premium-dandeli'); ?></span>
                    <span class="text-[#C8A45D] text-[10px] transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform duration-200">↗</span>
                </a>
            </div>

            <div class="flex flex-col items-center md:items-end gap-3 text-center md:text-right">
                <div class="flex flex-wrap items-center justify-center md:justify-end gap-6 text-xs uppercase tracking-[0.2em] text-stone-300">
                    <a href="#experiences" class="hover:text-[#C8A45D] transition-colors"><?php esc_html_e('Experience', 'premium-dandeli'); ?></a>
                    <a href="#pursuits" class="hover:text-[#C8A45D] transition-colors"><?php esc_html_e('Activities', 'premium-dandeli'); ?></a>
                    <a href="#packages" class="hover:text-[#C8A45D] transition-colors"><?php esc_html_e('Tariffs', 'premium-dandeli'); ?></a>
                    <a href="#sanctuaries" class="hover:text-[#C8A45D] transition-colors"><?php esc_html_e('Stay', 'premium-dandeli'); ?></a>
                    <a href="#exhibition" class="hover:text-[#C8A45D] transition-colors"><?php esc_html_e('Gallery', 'premium-dandeli'); ?></a>
                    <a href="#reviews" class="hover:text-[#C8A45D] transition-colors"><?php esc_html_e('Reviews', 'premium-dandeli'); ?></a>
                </div>
                <div class="flex flex-wrap items-center justify-center md:justify-end gap-x-3 gap-y-1.5 text-xs text-[#C8A45D] tracking-wider">
                    <a 
                        href="https://maps.app.goo.gl/awtcinhdigqKNsf68?g_st=awb" 
                        target="_blank" 
                        rel="noopener noreferrer" 
                        class="hover:underline flex items-center gap-1 text-stone-300 hover:text-[#C8A45D] transition-colors"
                    >
                        <span><?php esc_html_e('Get Directions', 'premium-dandeli'); ?></span>
                        <span class="text-[#C8A45D]">→</span>
                    </a>
                    <span class="text-stone-600 select-none">•</span>
                    <a href="tel:+919886352266" class="hover:underline text-stone-200 hover:text-[#C8A45D] transition-colors">+91 98863 52266</a>
                    <span class="text-stone-600 select-none">•</span>
                    <a href="https://wa.me/919886352266" target="_blank" rel="noopener noreferrer" class="hover:underline text-[#DFCAA0] hover:text-white transition-colors"><?php esc_html_e('Direct WhatsApp Concierge', 'premium-dandeli'); ?></a>
                </div>
                <div class="text-[10px] text-stone-500 tracking-widest uppercase mt-2">
                    &copy; <?php echo esc_html(date_i18n('Y')); ?> <?php esc_html_e('Premium Dandeli Resort. Sustainable Eco-Luxury in Nature.', 'premium-dandeli'); ?>
                </div>
            </div>

        </div>
    </footer>

</main>

<?php
get_footer();
