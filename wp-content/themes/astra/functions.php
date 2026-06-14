<?php
/**
 * Astra functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Define Constants
 */
define( 'ASTRA_THEME_VERSION', '4.13.4' );
define( 'ASTRA_THEME_SETTINGS', 'astra-settings' );
define( 'ASTRA_THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'ASTRA_THEME_URI', trailingslashit( esc_url( get_template_directory_uri() ) ) );
define( 'ASTRA_THEME_ORG_VERSION', file_exists( ASTRA_THEME_DIR . 'inc/w-org-version.php' ) );

/**
 * Minimum Version requirement of the Astra Pro addon.
 * This constant will be used to display the notice asking user to update the Astra addon to the version defined below.
 */
define( 'ASTRA_EXT_MIN_VER', '4.12.0' );

/**
 * Load in-house compatibility.
 */
if ( ASTRA_THEME_ORG_VERSION ) {
	require_once ASTRA_THEME_DIR . 'inc/w-org-version.php';
}

/**
 * Setup helper functions of Astra.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-theme-options.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-theme-strings.php';
require_once ASTRA_THEME_DIR . 'inc/core/common-functions.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-icons.php';

define( 'ASTRA_WEBSITE_BASE_URL', 'https://wpastra.com' );

/**
 * Update theme
 */
require_once ASTRA_THEME_DIR . 'inc/theme-update/astra-update-functions.php';
require_once ASTRA_THEME_DIR . 'inc/theme-update/class-astra-theme-background-updater.php';

/**
 * Fonts Files
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-font-families.php';
if ( is_admin() ) {
	require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts-data.php';
}

require_once ASTRA_THEME_DIR . 'inc/lib/webfont/class-astra-webfont-loader.php';
require_once ASTRA_THEME_DIR . 'inc/lib/docs/class-astra-docs-loader.php';
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts.php';

require_once ASTRA_THEME_DIR . 'inc/dynamic-css/custom-menu-old-header.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/container-layouts.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/astra-icons.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-walker-page.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-enqueue-scripts.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-gutenberg-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-wp-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-command-palette.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/block-editor-compatibility.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/inline-on-mobile.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/content-background.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/dark-mode.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-dynamic-css.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-global-palette.php';

// Enable NPS Survey only if the starter templates version is < 4.3.7 or > 4.4.4 to prevent fatal error.
if ( ! defined( 'ASTRA_SITES_VER' ) || version_compare( ASTRA_SITES_VER, '4.3.7', '<' ) || version_compare( ASTRA_SITES_VER, '4.4.4', '>' ) ) {
	// NPS Survey Integration
	require_once ASTRA_THEME_DIR . 'inc/lib/class-astra-nps-notice.php';
	require_once ASTRA_THEME_DIR . 'inc/lib/class-astra-nps-survey.php';
}

/**
 * Custom template tags for this theme.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-attr.php';
require_once ASTRA_THEME_DIR . 'inc/template-tags.php';

require_once ASTRA_THEME_DIR . 'inc/widgets.php';
require_once ASTRA_THEME_DIR . 'inc/core/theme-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/admin-functions.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-memory-limit-notice.php';
require_once ASTRA_THEME_DIR . 'inc/core/sidebar-manager.php';

/**
 * Markup Functions
 */
require_once ASTRA_THEME_DIR . 'inc/markup-extras.php';
require_once ASTRA_THEME_DIR . 'inc/extras.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog-config.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog.php';
require_once ASTRA_THEME_DIR . 'inc/blog/single-blog.php';

/**
 * Markup Files
 */
require_once ASTRA_THEME_DIR . 'inc/template-parts.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-loop.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-mobile-header.php';

/**
 * Functions and definitions.
 */
require_once ASTRA_THEME_DIR . 'inc/class-astra-after-setup-theme.php';

// Required files.
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-helper.php';

require_once ASTRA_THEME_DIR . 'inc/schema/class-astra-schema.php';

/* Setup API */
require_once ASTRA_THEME_DIR . 'admin/includes/class-astra-learn.php';
require_once ASTRA_THEME_DIR . 'admin/includes/class-astra-api-init.php';

if ( is_admin() ) {
	/**
	 * Admin Menu Settings
	 */
	require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-settings.php';
	require_once ASTRA_THEME_DIR . 'admin/class-astra-admin-loader.php';
	require_once ASTRA_THEME_DIR . 'inc/lib/astra-notices/class-bsf-admin-notices.php';
}

/**
 * BSF Analytics.
 */
require_once ASTRA_THEME_DIR . 'admin/class-astra-bsf-analytics.php';

/**
 * Metabox additions.
 */
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-boxes.php';
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-box-operations.php';
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-elementor-editor-settings.php';

/**
 * Customizer additions.
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-customizer.php';

/**
 * Astra Modules.
 */
require_once ASTRA_THEME_DIR . 'inc/modules/posts-structures/class-astra-post-structures.php';
require_once ASTRA_THEME_DIR . 'inc/modules/related-posts/class-astra-related-posts.php';

/**
 * Compatibility
 */
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gutenberg.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-jetpack.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/woocommerce/class-astra-woocommerce.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/edd/class-astra-edd.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/lifterlms/class-astra-lifterlms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/learndash/class-astra-learndash.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bb-ultimate-addon.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-contact-form-7.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-visual-composer.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-site-origin.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gravity-forms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bne-flyout.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-ubermeu.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-divi-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-amp.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-yoast-seo.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/surecart/class-astra-surecart.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-starter-content.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-buddypress.php';
require_once ASTRA_THEME_DIR . 'inc/addons/transparent-header/class-astra-ext-transparent-header.php';
require_once ASTRA_THEME_DIR . 'inc/addons/breadcrumbs/class-astra-breadcrumbs.php';
require_once ASTRA_THEME_DIR . 'inc/addons/scroll-to-top/class-astra-scroll-to-top.php';
require_once ASTRA_THEME_DIR . 'inc/addons/heading-colors/class-astra-heading-colors.php';
require_once ASTRA_THEME_DIR . 'inc/builder/class-astra-builder-loader.php';

// Elementor Compatibility requires PHP 5.4 for namespaces.
if ( version_compare( PHP_VERSION, '5.4', '>=' ) ) {
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor.php';
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor-pro.php';
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-web-stories.php';
}

// Beaver Themer compatibility requires PHP 5.3 for anonymous functions.
if ( version_compare( PHP_VERSION, '5.3', '>=' ) ) {
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-themer.php';
}

require_once ASTRA_THEME_DIR . 'inc/core/markup/class-astra-markup.php';

/**
 * Abilities API integration.
 */
require_once ASTRA_THEME_DIR . 'inc/abilities/bootstrap.php';

/**
 * Load deprecated functions
 */
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-filters.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-functions.php';

/**
 * Add custom home page styling to Astra dynamic CSS.
 */
function illika_custom_home_styles( $css ) {
    $custom_css = "
    /* Custom home page styling improvements */
    .elementor-1600 .elementor-element.elementor-element-88855a2:not(.elementor-motion-effects-element-type-background),
    .elementor-1600 .elementor-element.elementor-element-88855a2 > .elementor-motion-effects-container > .elementor-motion-effects-layer {
        background-image: radial-gradient(circle at 18% 18%, rgba(212,175,55,0.16), transparent 24%), linear-gradient(180deg, #141414 0%, #0d0d0d 100%);
        background-color: #111111;
    }

    .elementor-1600 .elementor-heading-title,
    .elementor-1600 .elementor-widget-heading .elementor-heading-title,
    .elementor-95 .elementor-heading-title,
    .elementor-2306 .elementor-heading-title {
        color: #f6e6c2;
        text-shadow: 0 18px 40px rgba(0, 0, 0, 0.22);
    }

    .elementor-1600 .elementor-widget-text-editor,
    .elementor-1600 .elementor-widget-text-editor p,
    .elementor-95 .elementor-widget-text-editor,
    .elementor-2306 .elementor-widget-text-editor {
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.75;
    }

    .elementor-1600 .elementor-button,
    .elementor-95 .elementor-button,
    .elementor-2306 .elementor-button {
        border-radius: 58px;
        padding: 22px 48px;
        min-width: 280px;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        background: linear-gradient(135deg, #d6b95d 0%, #f4dd9c 42%, #b88c19 100%) !important;
        color: #111111 !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.24);
        text-shadow: 0 1px 0 rgba(255, 255, 255, 0.14);
        transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, border-color 0.25s ease;
    }

    .elementor-1600 .elementor-button:hover,
    .elementor-95 .elementor-button:hover,
    .elementor-2306 .elementor-button:hover {
        transform: translateY(-1px) scale(1.01);
        box-shadow: 0 32px 98px rgba(0, 0, 0, 0.28);
        border-color: rgba(255, 255, 255, 0.24) !important;
        background: linear-gradient(135deg, #f8e6aa 0%, #e7c54b 46%, #a47f12 100%) !important;
        color: #0e0e0e !important;
    }

    .elementor-1600 .elementor-button .elementor-button-icon svg path,
    .elementor-95 .elementor-button .elementor-button-icon svg path,
    .elementor-2306 .elementor-button .elementor-button-icon svg path {
        fill: #1a1a1a;
    }

    .elementor-95 .elementor-element.elementor-element-4b65d42 .elementor-button {
        padding: 22px 54px;
        min-width: 300px;
    }

    .elementor-95 .elementor-element.elementor-element-93e771b .elementor-button {
        padding: 22px 54px;
        min-width: 300px;
    }

    .elementor-1600 .elementor-widget-image img,
    .elementor-95 .elementor-widget-image img,
    .elementor-2306 .elementor-widget-image img {
        transition: transform 0.35s ease, filter 0.35s ease, box-shadow 0.35s ease;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-widget-image,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-widget-image,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-widget-image {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 6px;
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.22), rgba(255, 255, 255, 0.1));
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08), 0 24px 84px rgba(0, 0, 0, 0.26);
        backdrop-filter: blur(1px);
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-widget-image::after,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-widget-image::after,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-widget-image::after {
        content: \"\";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.22), transparent 24%),
                    radial-gradient(circle at bottom left, rgba(255, 215, 140, 0.1), transparent 36%);
        mix-blend-mode: screen;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-widget-image img,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-widget-image img,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-widget-image img,
    .elementor-95 .elementor-element.elementor-element-5958b34 img,
    .elementor-95 .elementor-element.elementor-element-40fcf41 img,
    .elementor-95 .elementor-element.elementor-element-0b048da img {
        border-radius: 18px !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        box-shadow: 0 18px 48px rgba(0, 0, 0, 0.26) !important;
        object-fit: cover !important;
        filter: saturate(1.18) contrast(1.12) brightness(1.04) !important;
        transform: translateZ(0) !important;
        display: block !important;
        width: 100% !important;
        transition: transform 0.35s ease, filter 0.35s ease, box-shadow 0.35s ease !important;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34:hover img,
    .elementor-95 .elementor-element.elementor-element-40fcf41:hover img,
    .elementor-95 .elementor-element.elementor-element-0b048da:hover img {
        transform: scale(1.03) !important;
        filter: saturate(1.12) brightness(1.05) !important;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-image,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-image,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-image {
        position: relative !important;
        overflow: hidden !important;
        border-radius: 22px !important;
        padding: 6px !important;
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.16), rgba(255, 255, 255, 0.05)) !important;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-image::after,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-image::after,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-image::after {
        content: \"\";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.08), transparent 42%) !important;
    }

    .elementor-1600 .elementor-widget-image:hover img,
    .elementor-95 .elementor-widget-image:hover img,
    .elementor-2306 .elementor-widget-image:hover img {
        transform: scale(1.03);
        filter: saturate(1.12) brightness(1.05);
    }

    .elementor-1600 .elementor-divider-separator,
    .elementor-95 .elementor-divider-separator,
    .elementor-2306 .elementor-divider-separator {
        max-width: 80px;
        border-color: rgba(212, 175, 55, 0.78);
    }

    .elementor-95 .elementor-element.elementor-element-5958b34,
    .elementor-95 .elementor-element.elementor-element-40fcf41,
    .elementor-95 .elementor-element.elementor-element-0b048da,
    .elementor-2306 .hfe-infocard,
    .elementor-2306 .elementor-element.elementor-element-bfcc157 {
        border-radius: 28px;
        border: 1px solid rgba(212, 175, 55, 0.22);
        background: linear-gradient(180deg, rgba(18, 18, 18, 0.96), rgba(12, 12, 12, 0.94));
        box-shadow: 0 26px 84px rgba(0, 0, 0, 0.24);
        overflow: hidden;
        transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease, background 0.35s ease;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-widget-image img,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-widget-image img,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-widget-image img {
        border-radius: 20px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.06);
        object-fit: cover;
        filter: saturate(1.1) contrast(1.05);
        transition: transform 0.35s ease, filter 0.35s ease;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34:hover .elementor-widget-image img,
    .elementor-95 .elementor-element.elementor-element-40fcf41:hover .elementor-widget-image img,
    .elementor-95 .elementor-element.elementor-element-0b048da:hover .elementor-widget-image img {
        transform: scale(1.02);
    }

    .elementor-95 .elementor-element.elementor-element-5958b34:hover,
    .elementor-95 .elementor-element.elementor-element-40fcf41:hover,
    .elementor-95 .elementor-element.elementor-element-0b048da:hover,
    .elementor-2306 .hfe-infocard:hover,
    .elementor-2306 .elementor-element.elementor-element-bfcc157:hover {
        transform: translateY(-4px);
        box-shadow: 0 38px 108px rgba(0, 0, 0, 0.28);
        border-color: rgba(212, 175, 55, 0.38);
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-heading-title,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-heading-title,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-heading-title {
        color: #f7e3af;
        font-size: 1.1rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-top: 24px;
        margin-bottom: 10px;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-widget-text-editor,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-widget-text-editor,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-widget-text-editor {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.98rem;
        line-height: 1.8;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-widget-divider,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-widget-divider,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-widget-divider {
        margin: 26px 0 18px;
    }

    .elementor-95 .elementor-element.elementor-element-5958b34 .elementor-widget-divider .elementor-divider-separator,
    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-widget-divider .elementor-divider-separator,
    .elementor-95 .elementor-element.elementor-element-0b048da .elementor-widget-divider .elementor-divider-separator {
        border-color: rgba(212, 175, 55, 0.55);
        max-width: 48px;
    }

    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-testimonial-wrapper,
    .elementor-95 .elementor-element.elementor-element-c40fe96 .elementor-testimonial-wrapper,
    .elementor-95 .elementor-element.elementor-element-4a0337a .elementor-testimonial-wrapper,
    .elementor-95 .elementor-element.elementor-element-aa25c57 .elementor-testimonial-wrapper {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(212, 175, 55, 0.16);
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.22);
        padding: 34px 32px 30px;
        border-radius: 28px;
        backdrop-filter: blur(10px);
    }

    .elementor-95 .elementor-element.elementor-element-40fcf41 .elementor-testimonial-content,
    .elementor-95 .elementor-element.elementor-element-c40fe96 .elementor-testimonial-content,
    .elementor-95 .elementor-element.elementor-element-4a0337a .elementor-testimonial-content,
    .elementor-95 .elementor-element.elementor-element-aa25c57 .elementor-testimonial-content {
        color: rgba(248, 232, 187, 0.95) !important;
    }

    .elementor-95 .elementor-testimonial-content,
    .elementor-2306 .elementor-testimonial-content {
        color: rgba(246, 230, 194, 0.95);
        line-height: 1.85;
        font-size: 16px;
    }

    .elementor-95 .elementor-testimonial-content a,
    .elementor-2306 .elementor-testimonial-content a {
        color: #f7e6b8;
        text-decoration: underline;
    }

    /* Premium WooCommerce product cards on home page */
    .elementor-95 .woocommerce ul.products li.product,
    .elementor-95 .woocommerce-page ul.products li.product,
    .elementor-95 .wc-block-grid__product {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(18, 18, 18, 0.95);
        box-shadow: 0 28px 94px rgba(0, 0, 0, 0.28);
        transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease, background 0.35s ease;
    }

    .elementor-95 .woocommerce ul.products li.product:hover,
    .elementor-95 .woocommerce-page ul.products li.product:hover,
    .elementor-95 .wc-block-grid__product:hover {
        transform: translateY(-4px);
        box-shadow: 0 38px 116px rgba(0, 0, 0, 0.32);
        border-color: rgba(212, 175, 55, 0.24);
    }

    .elementor-95 .woocommerce ul.products li.product .woocommerce-loop-product__link,
    .elementor-95 .woocommerce-page ul.products li.product .woocommerce-loop-product__link,
    .elementor-95 .wc-block-grid__product .woocommerce-loop-product__link,
    .elementor-95 .wc-block-grid__product a {
        display: block;
        position: relative;
        z-index: 1;
    }

    .elementor-95 .woocommerce ul.products li.product a img,
    .elementor-95 .woocommerce-page ul.products li.product a img,
    .elementor-95 .wc-block-grid__product img,
    .elementor-95 .wc-block-grid__product .wc-block-grid__product-image img {
        width: 100% !important;
        border-radius: 20px;
        box-shadow: 0 22px 54px rgba(0, 0, 0, 0.28) !important;
        filter: saturate(1.12) contrast(1.08) brightness(1.06) !important;
        object-fit: cover !important;
        transition: transform 0.35s ease, filter 0.35s ease, box-shadow 0.35s ease !important;
    }

    .elementor-95 .woocommerce ul.products li.product:hover a img,
    .elementor-95 .woocommerce-page ul.products li.product:hover a img,
    .elementor-95 .wc-block-grid__product:hover img,
    .elementor-95 .wc-block-grid__product:hover .wc-block-grid__product-image img {
        transform: scale(1.03) !important;
        filter: saturate(1.14) contrast(1.1) brightness(1.08) !important;
    }

    .elementor-95 .woocommerce ul.products li.product .woocommerce-loop-product__title,
    .elementor-95 .woocommerce-page ul.products li.product .woocommerce-loop-product__title,
    .elementor-95 .wc-block-grid__product .woocommerce-loop-product__title,
    .elementor-95 .wc-block-grid__product .wc-block-grid__product-title {
        color: #f6e6c2 !important;
        font-size: 1.05rem;
        letter-spacing: 0.04em;
        margin: 0 0 0.65em;
    }

    .elementor-95 .woocommerce ul.products li.product .price,
    .elementor-95 .woocommerce-page ul.products li.product .price,
    .elementor-95 .wc-block-grid__product .price {
        color: rgba(255, 255, 255, 0.92) !important;
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 0.75em;
    }

    .elementor-95 .woocommerce ul.products li.product .button,
    .elementor-95 .woocommerce-page ul.products li.product .button,
    .elementor-95 .wc-block-grid__product .button,
    .elementor-95 .wc-block-grid__product .ast-woo-shop-loop-product__button {
        background: linear-gradient(135deg, #d6b95d 0%, #f4dd9c 45%, #b88c19 100%) !important;
        color: #111111 !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        border-radius: 58px !important;
        padding: 16px 28px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.08em !important;
        box-shadow: 0 18px 48px rgba(0, 0, 0, 0.18) !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease !important;
    }

    .elementor-95 .woocommerce ul.products li.product .button:hover,
    .elementor-95 .woocommerce-page ul.products li.product .button:hover,
    .elementor-95 .wc-block-grid__product .button:hover,
    .elementor-95 .wc-block-grid__product .ast-woo-shop-loop-product__button:hover {
        transform: translateY(-1px) scale(1.01) !important;
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.24) !important;
        background: linear-gradient(135deg, #f8e6aa 0%, #e7c54b 46%, #a47f12 100%) !important;
        color: #0e0e0e !important;
    }

    .elementor-95 .woocommerce ul.products li.product .ast-woo-product-category,
    .elementor-95 .woocommerce-page ul.products li.product .ast-woo-product-category,
    .elementor-95 .wc-block-grid__product .wc-block-grid__product-category {
        color: rgba(246, 230, 194, 0.84) !important;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        font-size: 0.78rem;
        margin-bottom: 0.55em;
    }

    .elementor-95 .woocommerce ul.products,
    .elementor-95 .woocommerce-page ul.products,
    .elementor-95 .wc-block-grid__products {
        gap: 26px;
    }
    ";

    return $css . $custom_css;
}
add_filter( 'astra_dynamic_theme_css', 'illika_custom_home_styles' );

function illika_custom_home_image_styles() {
    echo '<style id="illika-home-image-styles">'
        . 'body.elementor-page-95 .elementor-element.elementor-element-5958b34 img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-40fcf41 img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-0b048da img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-5958b34 .elementor-image img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-40fcf41 .elementor-image img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-0b048da .elementor-image img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-5958b34 .elementor-widget-image img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-40fcf41 .elementor-widget-image img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-0b048da .elementor-widget-image img {'
        . 'width: 100% !important;'
        . 'display: block !important;'
        . 'border-radius: 22px !important;'
        . 'border: 1px solid rgba(255, 255, 255, 0.14) !important;'
        . 'box-shadow: 0 26px 72px rgba(0, 0, 0, 0.32) !important;'
        . 'filter: saturate(1.15) contrast(1.08) !important;'
        . 'object-fit: cover !important;'
        . 'transition: transform 0.35s ease, filter 0.35s ease, box-shadow 0.35s ease !important;'
        . '}'
        . 'body.elementor-page-95 .elementor-element.elementor-element-5958b34:hover img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-40fcf41:hover img,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-0b048da:hover img {'
        . 'transform: scale(1.03) !important;'
        . '}'
        . 'body.elementor-page-95 .elementor-element.elementor-element-5958b34 .elementor-image,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-40fcf41 .elementor-image,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-0b048da .elementor-image,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-5958b34 .elementor-widget-image,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-40fcf41 .elementor-widget-image,'
        . 'body.elementor-page-95 .elementor-element.elementor-element-0b048da .elementor-widget-image {'
        . 'position: relative !important;'
        . 'overflow: hidden !important;'
        . 'padding: 6px !important;'
        . 'border-radius: 24px !important;'
        . 'background: linear-gradient(135deg, rgba(212, 175, 55, 0.16), rgba(255, 255, 255, 0.05)) !important;'
        . 'box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08) !important;'
        . '}'
        . '</style>';
}
add_action( 'wp_head', 'illika_custom_home_image_styles', 999 );
