<?php
namespace Rebious;

// Fierce Security: Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Main Bootloader for the Rebious Theme.
 * Initializes all enterprise modules.
 */
class Bootloader {
    
    /**
     * Initialize the theme classes.
     */
    public static function init(): void {
        \Rebious\Setup\ThemeSetup::init();
        \Rebious\Assets\Enqueue::init();
        \Rebious\Integrations\PageBuilders::init();
    }
}