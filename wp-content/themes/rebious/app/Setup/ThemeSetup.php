<?php
namespace Rebious\Setup;

// Fierce Security: Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registers essential WordPress features for the FSE architecture.
 */
class ThemeSetup {

    /**
     * Initialize the module.
     */
    public static function init(): void {
        add_action( 'after_setup_theme', [ self::class, 'setup' ] );
    }

    /**
     * Define theme supports and load text domain.
     */
    public static function setup(): void {
        // Load theme text domain for translation readiness
        load_theme_textdomain( 'rebious', get_template_directory() . '/languages' );

        // Essential FSE Supports
        add_theme_support( 'wp-block-styles' );
        add_theme_support( 'editor-styles' );
        add_theme_support( 'responsive-embeds' );
        
        // Native typography and layout features handled by theme.json
        // Native supports for standard WordPress rendering
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        
        // Enable wide alignment for blocks
        add_theme_support( 'align-wide' );
    }
}