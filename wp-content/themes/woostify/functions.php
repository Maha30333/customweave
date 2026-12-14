<?php
/**
 * Woostify
 *
 * @package woostify
 */

// Define constants.
define('WOOSTIFY_VERSION', '2.6.1');
define('WOOSTIFY_PRO_MIN_VERSION', '1.7.2');
define('WOOSTIFY_THEME_DIR', get_template_directory() . '/');
define('WOOSTIFY_THEME_URI', get_template_directory_uri() . '/');

// Woostify svgs icon.
require_once WOOSTIFY_THEME_DIR . 'inc/class-woostify-icon.php';

// Woostify functions, hooks.
require_once WOOSTIFY_THEME_DIR . 'inc/woostify-functions.php';
require_once WOOSTIFY_THEME_DIR . 'inc/woostify-template-hooks.php';
require_once WOOSTIFY_THEME_DIR . 'inc/woostify-template-builder.php';
require_once WOOSTIFY_THEME_DIR . 'inc/woostify-template-functions.php';

// Woostify generate css.
require_once WOOSTIFY_THEME_DIR . 'inc/customizer/class-woostify-webfont-loader.php';
require_once WOOSTIFY_THEME_DIR . 'inc/customizer/class-woostify-fonts-helpers.php';
require_once WOOSTIFY_THEME_DIR . 'inc/customizer/class-woostify-get-css.php';

// Woostify customizer.
require_once WOOSTIFY_THEME_DIR . 'inc/class-woostify.php';
require_once WOOSTIFY_THEME_DIR . 'inc/customizer/class-woostify-customizer.php';

// Woostify woocommerce.
if (woostify_is_woocommerce_activated()) {
	require_once WOOSTIFY_THEME_DIR . 'inc/woocommerce/class-woostify-woocommerce.php';
	require_once WOOSTIFY_THEME_DIR . 'inc/woocommerce/class-woostify-adjacent-products.php';
	require_once WOOSTIFY_THEME_DIR . 'inc/woocommerce/woostify-woocommerce-template-functions.php';
	require_once WOOSTIFY_THEME_DIR . 'inc/woocommerce/woostify-woocommerce-archive-product-functions.php';
	require_once WOOSTIFY_THEME_DIR . 'inc/woocommerce/woostify-woocommerce-single-product-functions.php';
	require_once WOOSTIFY_THEME_DIR . 'inc/woocommerce/woostify-woocommerce-query-update.php';
	require_once WOOSTIFY_THEME_DIR . 'inc/admin/class-woostify-product-video.php';
}

// Woostify admin.
require_once WOOSTIFY_THEME_DIR . 'inc/admin/class-woostify-admin.php';
require_once WOOSTIFY_THEME_DIR . 'inc/admin/class-woostify-meta-boxes.php';

// Compatibility.
require_once WOOSTIFY_THEME_DIR . 'inc/compatibility/class-woostify-divi-builder.php';

/**
 * Note: Do not add any custom code here. Please use a custom plugin so that your customizations aren't lost during updates.
 */
// 1. Remove Price Everywhere
add_filter( 'woocommerce_get_price_html', 'remove_price_for_all', 100, 2 );
function remove_price_for_all( $price, $product ) {
    return ''; 
}

// 2. Remove Add to Cart Button
add_action( 'init', 'remove_add_to_cart_buttons' );
function remove_add_to_cart_buttons() {
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_product_summary_add_to_cart', 30 );
}


// 1. Shop/Catalog page par custom "Get a Quote" button add karne ke liye
add_action( 'woocommerce_after_shop_loop_item', 'custom_b2b_quote_button', 10 );

// 2. Single Product page par custom "Get a Quote" button add karne ke liye
add_action( 'woocommerce_single_product_summary', 'custom_b2b_quote_button', 30 );

function custom_b2b_quote_button() {
    global $product;
    
    // Yahan apne Contact ya Request Quote page ka URL dalein (e.g., '/contact/')
    $contact_page_url = site_url( '/contact/' ); 
    
    // Product ka naam pick karne ke liye
    $product_name = get_the_title();
    
    // Light theme ke liye premium dark button ka HTML
    echo '<a href="' . esc_url( $contact_page_url ) . '?product=' . urlencode($product_name) . '" class="button b2b-quote-btn" style="background-color: #212529; color: #ffffff; padding: 12px 24px; text-align: center; text-decoration: none; display: inline-block; font-weight: 600; font-size: 15px; border-radius: 4px; margin-top: 15px; border: none; transition: background 0.3s ease;">Get a Quote</a>';
}
