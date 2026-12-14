<?php
namespace Rebious\Utils;

// Fierce Security: Prevent direct execution.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * PSR-4 Compliant Autoloader for the Rebious Theme.
 */
class Autoloader {
    
    /**
     * Register the autoloader.
     */
    public static function register(): void {
        spl_autoload_register( [ self::class, 'autoload' ] );
    }

    /**
     * Autoload the specific class.
     *
     * @param string $class_name The fully-qualified class name.
     */
    public static function autoload( string $class_name ): void {
        $prefix = 'Rebious\\';
        $base_dir = trailingslashit( get_template_directory() ) . 'app/';

        // Does the class use the namespace prefix?
        $len = strlen( $prefix );
        if ( strncmp( $prefix, $class_name, $len ) !== 0 ) {
            // No, move to the next registered autoloader.
            return;
        }

        // Get the relative class name.
        $relative_class = substr( $class_name, $len );

        // Replace the namespace prefix with the base directory, replace namespace
        // separators with directory separators in the relative class name, append
        // with .php
        $file = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

        // If the file exists, require it.
        if ( file_exists( $file ) ) {
            require $file;
        }
    }
}