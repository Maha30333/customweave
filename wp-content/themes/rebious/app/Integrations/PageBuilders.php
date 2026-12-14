<?php
namespace Rebious\Integrations;

// Fierce Security: Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Handles page builder harmony and canvas integrations safely.
 */
class PageBuilders {

    /**
     * Initialize the module.
     */
    public static function init(): void {
        add_filter( 'body_class', [ self::class, 'add_canvas_body_class' ] );
    }

    /**
     * Check if the current page is utilizing a Blank Canvas template.
     * Ensures compatibility with both Full Site Editing and third-party builders.
     *
     * @return bool
     */
    private static function is_canvas_active(): bool {
        // In FSE, custom templates registered in theme.json are best checked via slug
        $template_slug = get_page_template_slug();
        
        return $template_slug === 'template-canvas' || 
               is_page_template( 'elementor_canvas' ) || 
               is_page_template( 'elementor_header_footer' );
    }

    /**
     * Inject a specific class into the body tag for explicit CSS targeting if needed.
     *
     * @param array $classes Existing body classes.
     * @return array Modified body classes.
     */
    public static function add_canvas_body_class( array $classes ): array {
        if ( self::is_canvas_active() ) {
            $classes[] = 'rebious-canvas';
        }
        
        // Prevent duplicate classes from being output
        return array_unique( $classes );
    }
}