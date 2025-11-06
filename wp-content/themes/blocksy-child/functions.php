<?php

if (! defined('WP_DEBUG')) {
	die( 'Direct access forbidden.' );
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
});

/**
 * Customize WooCommerce Webhook Payload
 * Tambahkan code ini ke functions.php theme Anda
 */

// Tambahkan kategori produk ke webhook payload
add_filter('woocommerce_webhook_payload', 'add_product_categories_to_webhook', 10, 4);

function add_product_categories_to_webhook($payload, $resource, $resource_id, $id) {
    // Hanya untuk webhook order
    if ($resource !== 'order') {
        return $payload;
    }
    
    // Pastikan line_items ada
    if (isset($payload['line_items']) && is_array($payload['line_items'])) {
        
        // Loop setiap item di order
        foreach ($payload['line_items'] as $key => $item) {
            $product_id = $item['product_id'];
            
            // Ambil kategori produk
            $terms = get_the_terms($product_id, 'product_cat');
            $categories = array();
            
            if ($terms && !is_wp_error($terms)) {
                foreach ($terms as $term) {
                    $categories[] = array(
                        'id' => $term->term_id,
                        'name' => $term->name,
                        'slug' => $term->slug
                    );
                }
            }
            
            // Tambahkan kategori ke item
            $payload['line_items'][$key]['categories'] = $categories;
        }
    }
    
    return $payload;
}

// Optional: Log webhook untuk debugging
add_action('woocommerce_webhook_process_delivery', 'log_webhook_delivery', 10, 5);

function log_webhook_delivery($arg, $response_code, $response_message, $response_headers, $webhook_id) {
    // Uncomment baris di bawah jika ingin log webhook di debug.log
    error_log('Webhook ID: ' . $webhook_id . ' - Response: ' . $response_code);
}