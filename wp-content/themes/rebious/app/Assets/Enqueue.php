<?php
namespace Rebious\Assets;

// Fierce Security: Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Handles the strict loading of CSS and JS assets.
 */
class Enqueue {

    /**
     * Initialize the module.
     */
    public static function init(): void {
        add_action( 'wp_enqueue_scripts', [ self::class, 'enqueue_styles' ] );
    }

    /**
     * Enqueue the primary stylesheet with dynamic versioning for cache busting.
     * Optimized to natively support child themes.
     */
    public static function enqueue_styles(): void {
        $theme         = wp_get_theme();
        // Fallback versioning in case theme metadata is temporarily unavailable
        $theme_version = $theme->exists() ? $theme->get( 'Version' ) : '1.0.0';
        
        wp_enqueue_style(
            'rebious-style',
            get_stylesheet_uri(), // Native WP function ensuring child theme compatibility
            [],
            $theme_version,
            'all'
        );
    }
}