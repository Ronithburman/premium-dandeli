<?php
/**
 * The Header for Premium Dandeli Resort Theme
 *
 * Implements high-scale brand presence, zero-overlap desktop navigation,
 * a low-profile frosted sticky scroll bar, and full-screen mobile menu drawer.
 *
 * @package Premium_Dandeli
 * @version 2.0.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <!-- SEO Meta Description -->
    <meta name="description" content="<?php echo esc_attr(__('24-hour all-inclusive jungle stays in Dandeli starting at ₹1,400/person. 3 buffet meals, 10+ resort activities, kayaking, boating, zipline & Kali river rafting.', 'premium-dandeli')); ?>">

    <!-- Golden Peacock Favicon Suite -->
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_template_directory_uri() . '/assets/images/favicon.svg?v=2'); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url(get_template_directory_uri() . '/assets/images/favicon-32x32.png?v=2'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(get_template_directory_uri() . '/assets/images/apple-touch-icon.png?v=2'); ?>">

    <!-- Social Open Graph & WhatsApp Link Preview (Compressed JPG < 250 KB) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
    <meta property="og:title" content="<?php echo esc_attr(__('Premium Dandeli Resort | All-Inclusive Western Ghats Eco Retreat', 'premium-dandeli')); ?>">
    <meta property="og:description" content="<?php echo esc_attr(__('24-hour all-inclusive jungle stays in Dandeli starting at ₹1,400/person. 3 buffet meals, 10+ resort activities, kayaking, boating, zipline & Kali river rafting.', 'premium-dandeli')); ?>">
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>">
    <meta property="og:image" content="<?php echo esc_url(get_template_directory_uri() . '/assets/images/og-preview.jpg'); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr(__('Premium Dandeli Resort | All-Inclusive Western Ghats Eco Retreat', 'premium-dandeli')); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr(__('24-hour all-inclusive jungle stays in Dandeli starting at ₹1,400/person. 3 buffet meals, 10+ resort activities, kayaking, boating, zipline & Kali river rafting.', 'premium-dandeli')); ?>">
    <meta name="twitter:image" content="<?php echo esc_url(get_template_directory_uri() . '/assets/images/og-preview.jpg'); ?>">

    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-[#0C130F] text-[#F6F4EF] font-sans antialiased selection:bg-[#C8A45D] selection:text-[#0C130F]'); ?>>
<?php wp_body_open(); ?>

<?php
$logo_url = premium_dandeli_asset('assets/images/logo.png');
$whatsapp_default = 'https://wa.me/919886352266?text=' . rawurlencode('Hello, I would like to inquire about a booking at Premium Dandeli Resort.');
?>

<!-- ========================================================================= -->
<!-- 1. HERO TOP BAR (Primary Hero Navigation & Scaled Logo)                  -->
<!-- ========================================================================= -->
<header id="site-header" class="absolute top-0 left-0 right-0 z-40 w-full pt-4 sm:pt-6 md:pt-[1.8vh] pb-2 md:pb-[1vh] px-6 md:px-16 flex items-center justify-between md:flex-col md:items-center md:justify-center pointer-events-auto">
    
    <!-- Resort Brand Mark (Left-aligned on mobile with wordmark, centered emblem on desktop) -->
    <div id="site-logo-container" class="site-branding flex items-center md:flex-col md:items-center md:justify-center mb-0 md:mb-[1vh] will-change-transform">
        <?php if (has_custom_logo()) : ?>
            <?php the_custom_logo(); ?>
        <?php else : ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="inline-flex items-center gap-2.5 min-h-[44px] md:min-h-0 md:inline-block group focus:outline-none transition-transform duration-500 hover:scale-[1.02]">
                <img 
                    src="<?php echo esc_url($logo_url); ?>" 
                    alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?> - Dandeli Luxury Resort" 
                    class="hero-logo-img h-9 sm:h-10 md:h-[8.5vh] w-auto object-contain filter drop-shadow-[0_12px_32px_rgba(0,0,0,0.95)] group-hover:brightness-110 transition-all duration-500"
                    width="360"
                    height="144"
                    loading="eager"
                    fetchpriority="high"
                    decoding="async"
                >
                <span class="md:hidden font-serif text-sm sm:text-base font-normal tracking-[0.08em] text-[#F6F4EF] group-hover:text-[#C8A45D] transition-colors duration-300 whitespace-nowrap">
                    <?php esc_html_e('Premium Dandeli', 'premium-dandeli'); ?>
                </span>
            </a>
        <?php endif; ?>
    </div>

    <!-- Borderless Mobile Menu Trigger (Clean uppercase label + hairline two-line icon) -->
    <button 
        id="mobile-menu-toggle" 
        type="button" 
        aria-label="<?php esc_attr_e('Open Navigation Menu', 'premium-dandeli'); ?>" 
        aria-expanded="false" 
        class="md:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-end gap-2.5 text-[#F6F4EF] hover:text-[#C8A45D] active:text-[#C8A45D] transition-colors duration-300 focus:outline-none bg-transparent border-0 py-2 pl-3"
    >
        <span class="text-[10px] uppercase tracking-[0.25em] font-medium"><?php esc_html_e('Menu', 'premium-dandeli'); ?></span>
        <svg class="w-4 h-3.5 text-current transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 18 12" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 3.5h16M1 8.5h16"/>
        </svg>
    </button>

    <!-- Desktop Single-Row Navigation (Clean horizontal alignment below logo with comfortable breathing room) -->
    <nav class="primary-navigation hidden md:flex items-center justify-center" aria-label="<?php esc_attr_e('Primary Navigation', 'premium-dandeli'); ?>">
        <ul class="flex items-center justify-center gap-6 lg:gap-10 text-[10px] sm:text-[11px] lg:text-xs uppercase tracking-[0.25em] font-medium text-white/90">
            <li>
                <a href="#experiences" class="relative hover:text-[#C8A45D] hover:drop-shadow-[0_0_12px_rgba(200,164,93,0.7)] transition-all duration-300 py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[1px] after:bg-[#C8A45D] hover:after:w-full after:transition-all after:duration-300">
                    <?php esc_html_e('Experience', 'premium-dandeli'); ?>
                </a>
            </li>
            <li>
                <a href="#pursuits" class="relative hover:text-[#C8A45D] hover:drop-shadow-[0_0_12px_rgba(200,164,93,0.7)] transition-all duration-300 py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[1px] after:bg-[#C8A45D] hover:after:w-full after:transition-all after:duration-300">
                    <?php esc_html_e('Activities', 'premium-dandeli'); ?>
                </a>
            </li>
            <li>
                <a href="#packages" class="relative hover:text-[#C8A45D] hover:drop-shadow-[0_0_12px_rgba(200,164,93,0.7)] transition-all duration-300 py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[1px] after:bg-[#C8A45D] hover:after:w-full after:transition-all after:duration-300">
                    <?php esc_html_e('Tariffs', 'premium-dandeli'); ?>
                </a>
            </li>
            <li>
                <a href="#sanctuaries" class="relative hover:text-[#C8A45D] hover:drop-shadow-[0_0_12px_rgba(200,164,93,0.7)] transition-all duration-300 py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[1px] after:bg-[#C8A45D] hover:after:w-full after:transition-all after:duration-300">
                    <?php esc_html_e('Stay', 'premium-dandeli'); ?>
                </a>
            </li>
            <li>
                <a href="#exhibition" class="relative hover:text-[#C8A45D] hover:drop-shadow-[0_0_12px_rgba(200,164,93,0.7)] transition-all duration-300 py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[1px] after:bg-[#C8A45D] hover:after:w-full after:transition-all after:duration-300">
                    <?php esc_html_e('Gallery', 'premium-dandeli'); ?>
                </a>
            </li>
            <li>
                <a href="#reviews" class="relative hover:text-[#C8A45D] hover:drop-shadow-[0_0_12px_rgba(200,164,93,0.7)] transition-all duration-300 py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[1px] after:bg-[#C8A45D] hover:after:w-full after:transition-all after:duration-300">
                    <?php esc_html_e('Reviews', 'premium-dandeli'); ?>
                </a>
            </li>
        </ul>
    </nav>
</header>


<!-- ========================================================================= -->
<!-- 2. MINIMAL STICKY SCROLL BAR (Appears smoothly when scrolling past hero)   -->
<!-- ========================================================================= -->
<aside 
    id="sticky-header" 
    class="fixed top-0 left-0 right-0 z-50 w-full bg-[#0B1510]/95 backdrop-blur-md border-b border-[#C8A45D]/25 px-6 sm:px-10 lg:px-16 py-3.5 flex items-center justify-between transform -translate-y-full opacity-0 pointer-events-none transition-all duration-500 ease-out"
    aria-label="<?php esc_attr_e('Sticky Navigation Bar', 'premium-dandeli'); ?>"
>
    <!-- Left: Resort Identity -->
    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-3 group focus:outline-none">
        <span class="font-serif text-base sm:text-lg font-medium text-[#F6F4EF] group-hover:text-[#C8A45D] tracking-wider transition-colors duration-300">
            <?php esc_html_e('Premium Dandeli', 'premium-dandeli'); ?>
        </span>
        <span class="hidden sm:inline-block text-[9px] uppercase tracking-[0.25em] text-[#C8A45D] font-light border-l border-[#C8A45D]/40 pl-3">
            <?php esc_html_e('Eco Retreat', 'premium-dandeli'); ?>
        </span>
    </a>

    <!-- Center: Minimal Anchor Links (Desktop) -->
    <nav class="hidden md:flex items-center gap-6 lg:gap-8 text-[11px] uppercase tracking-[0.25em] font-light text-stone-300" aria-label="<?php esc_attr_e('Sticky Menu', 'premium-dandeli'); ?>">
        <a href="#experiences" class="hover:text-[#C8A45D] transition-colors duration-200"><?php esc_html_e('Experience', 'premium-dandeli'); ?></a>
        <a href="#pursuits" class="hover:text-[#C8A45D] transition-colors duration-200"><?php esc_html_e('Activities', 'premium-dandeli'); ?></a>
        <a href="#packages" class="hover:text-[#C8A45D] transition-colors duration-200"><?php esc_html_e('Tariffs', 'premium-dandeli'); ?></a>
        <a href="#sanctuaries" class="hover:text-[#C8A45D] transition-colors duration-200"><?php esc_html_e('Stay', 'premium-dandeli'); ?></a>
        <a href="#exhibition" class="hover:text-[#C8A45D] transition-colors duration-200"><?php esc_html_e('Gallery', 'premium-dandeli'); ?></a>
        <a href="#reviews" class="hover:text-[#C8A45D] transition-colors duration-200"><?php esc_html_e('Reviews', 'premium-dandeli'); ?></a>
    </nav>

    <!-- Right: Reserve Trigger (Opens slide-over booking drawer) -->
    <div class="flex items-center gap-4">
        <button 
            type="button" 
            class="open-booking-drawer inline-flex items-center gap-2 py-2 px-5 sm:px-6 border border-[#C8A45D] text-[10px] sm:text-[11px] uppercase tracking-[0.25em] font-medium text-[#C8A45D] hover:bg-[#C8A45D] hover:text-[#0C130F] transition-all duration-300 focus:outline-none"
        >
            <span><?php esc_html_e('Reserve', 'premium-dandeli'); ?></span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/>
            </svg>
        </button>
    </div>
</aside>


<!-- ========================================================================= -->
<!-- 3. FULL-SCREEN MOBILE MENU OVERLAY DRAWER                                 -->
<!-- ========================================================================= -->
<div 
    id="mobile-menu-drawer" 
    class="fixed inset-0 z-50 bg-[#0B1510]/98 backdrop-blur-2xl opacity-0 pointer-events-none transition-all duration-500 ease-in-out flex flex-col justify-between p-8 sm:p-12 md:hidden"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
>
    <!-- Drawer Top Bar -->
    <div class="flex items-center justify-between border-b border-[#C8A45D]/20 pb-6">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block focus:outline-none">
            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" class="h-16 w-auto object-contain" loading="lazy" decoding="async" width="160" height="64">
        </a>
        <button 
            id="mobile-menu-close" 
            type="button" 
            aria-label="<?php esc_attr_e('Close Navigation Menu', 'premium-dandeli'); ?>" 
            class="text-stone-300 hover:text-[#C8A45D] transition-colors p-2 focus:outline-none"
        >
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Centered Drawer Navigation Links -->
    <nav class="flex flex-col items-center justify-center space-y-7 text-center my-auto py-8" aria-label="<?php esc_attr_e('Mobile Navigation', 'premium-dandeli'); ?>">
        <a href="#experiences" class="mobile-nav-link font-serif text-2xl sm:text-3xl text-stone-100 hover:text-[#C8A45D] transition-colors tracking-wide">
            <?php esc_html_e('Experience', 'premium-dandeli'); ?>
        </a>
        <a href="#pursuits" class="mobile-nav-link font-serif text-2xl sm:text-3xl text-stone-100 hover:text-[#C8A45D] transition-colors tracking-wide">
            <?php esc_html_e('Activities', 'premium-dandeli'); ?>
        </a>
        <a href="#packages" class="mobile-nav-link font-serif text-2xl sm:text-3xl text-stone-100 hover:text-[#C8A45D] transition-colors tracking-wide">
            <?php esc_html_e('Tariffs', 'premium-dandeli'); ?>
        </a>
        <a href="#sanctuaries" class="mobile-nav-link font-serif text-2xl sm:text-3xl text-stone-100 hover:text-[#C8A45D] transition-colors tracking-wide">
            <?php esc_html_e('Stay', 'premium-dandeli'); ?>
        </a>
        <a href="#exhibition" class="mobile-nav-link font-serif text-2xl sm:text-3xl text-stone-100 hover:text-[#C8A45D] transition-colors tracking-wide">
            <?php esc_html_e('Gallery', 'premium-dandeli'); ?>
        </a>
        <a href="#reviews" class="mobile-nav-link font-serif text-2xl sm:text-3xl text-stone-100 hover:text-[#C8A45D] transition-colors tracking-wide">
            <?php esc_html_e('Reviews', 'premium-dandeli'); ?>
        </a>
    </nav>

    <!-- Drawer Footer Direct WhatsApp Booking CTA -->
    <div class="pt-6 border-t border-[#C8A45D]/20 flex flex-col items-center gap-4 text-center">
        <button 
            type="button" 
            class="open-booking-drawer btn-luxury-escape w-full py-4 text-xs tracking-[0.25em] text-center"
        >
            <span class="relative z-10 flex items-center justify-center gap-2">
                <span><?php esc_html_e('Check Availability / Inquire', 'premium-dandeli'); ?></span>
                <svg class="w-4 h-4 text-[#C8A45D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/>
                </svg>
            </span>
        </button>
        <span class="text-[10px] tracking-widest uppercase text-stone-400">
            <?php esc_html_e('+91 98863 52266 • Western Ghats, Dandeli', 'premium-dandeli'); ?>
        </span>
    </div>
</div>
