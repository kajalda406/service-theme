<?php

//Task 1: Custom Post Type + ACF + Ajax
/**
 * Sets up theme defaults and supports.
 */
function service_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'service-theme' ),
		)
	);

    // WooCommerce Support
    add_theme_support( 'woocommerce' );

    // Product Gallery Features
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'service_theme_setup' );

/**
 * Registers Services post type and service categories taxonomy.
 *
 * @return void
 */
function register_services_cpt() {
	register_post_type(
		'services',
		array(
			'labels'       => array(
				'name'          => __( 'Services', 'service-theme' ),
				'singular_name' => __( 'Service', 'service-theme' ),
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-admin-tools',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			//'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'services' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'service-category',
		'services',
		array(
			'labels'       => array(
				'name'          => __( 'Service Categories', 'service-theme' ),
				'singular_name' => __( 'Service Category', 'service-theme' ),
			),
			'hierarchical' => true,
			'rewrite'      => array( 'slug' => 'service-category' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'register_services_cpt' );

require_once get_template_directory() . '/acf-services-fields.php';


/**
 * Services AJAX + Scripts Setup
 */

// ─────────────────────────────────────────────
// 1. ENQUEUE STYLES & SCRIPTS FOR SERVICES PAGE
// ─────────────────────────────────────────────
function services_enqueue_scripts() {
    // Only load on the services page (adjust is_page() slug/ID as needed)
    if ( ! is_page( 'services' ) && ! is_singular( 'services' ) && ! is_post_type_archive( 'services' ) ) {
        return;
    }

    wp_enqueue_style(
        'services-style',
        get_template_directory_uri() . '/assets/css/services.css',
        array(),
        '1.0.0'
    );

    wp_enqueue_script(
        'services-ajax',
        get_template_directory_uri() . '/assets/js/services.js',
        array( 'jquery' ),
        '1.0.0',
        true
    );

    // Pass AJAX URL and nonce to JS
    wp_localize_script( 'services-ajax', 'servicesAjax', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'services_load_more_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'services_enqueue_scripts' );


// ─────────────────────────────────────────────
// 2. AJAX HANDLER — Load More Services
// ─────────────────────────────────────────────
function ajax_load_more_services() {
    // Verify nonce
    check_ajax_referer( 'services_load_more_nonce', 'nonce' );

    $paged    = isset( $_POST['page'] )     ? intval( $_POST['page'] )     : 1;
    $category = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : '';
    $per_page = 6; // Services per page

    $args = array(
        'post_type'      => 'services',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $paged,
        'orderby'        => 'menu_order date',
        'order'          => 'ASC',
    );

    // Filter by category if provided
    if ( ! empty( $category ) && $category !== 'all' ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'service-category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    $query = new WP_Query( $args );

    $response = array(
        'posts'    => '',
        'found'    => $query->found_posts,
        'max'      => $query->max_num_pages,
        'current'  => $paged,
    );

    if ( $query->have_posts() ) {
        ob_start();
        while ( $query->have_posts() ) {
            $query->the_post();
            // Load the service card partial
            get_template_part( 'template-parts/service', 'card' );
        }
        $response['posts'] = ob_get_clean();
        wp_reset_postdata();
    }

    wp_send_json_success( $response );
}
add_action( 'wp_ajax_load_more_services',        'ajax_load_more_services' );
add_action( 'wp_ajax_nopriv_load_more_services', 'ajax_load_more_services' );


// ─────────────────────────────────────────────
// 3. HELPER: Get Service Categories
// ─────────────────────────────────────────────
function get_service_categories() {
    return get_terms( array(
        'taxonomy'   => 'service-category',
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ) );
}

//Task 2: WooCommerce Custom Logic
// ─────────────────────────────────────────────
// WOOCOMMERCE FIRST ORDER DISCOUNT (10%)
// ─────────────────────────────────────────────

// ─────────────────────────────────────────────
// 1. SET DEFAULT DISCOUNT META FOR NEW USERS ON REGISTRATION
// ─────────────────────────────────────────────

function custom_set_discount_meta( $user_id ) {
    update_user_meta( $user_id, 'discount_eligible', 'yes' );
    update_user_meta( $user_id, 'discount_used',     'no'  );
}
add_action( 'user_register', 'custom_set_discount_meta' );


// ─────────────────────────────────────────────
// 2. APPLY 10% DISCOUNT IN CART (ONCE PER USER)
// ─────────────────────────────────────────────

function custom_loggedin_user_discount( $cart ) {

    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
        return;
    }

    if ( ! is_user_logged_in() ) {
        return;
    }

    $user_id  = get_current_user_id();
    $eligible = get_user_meta( $user_id, 'discount_eligible', true );
    $used     = get_user_meta( $user_id, 'discount_used',     true );

    // Handle existing users with no meta set
    if ( $eligible === '' ) {
        update_user_meta( $user_id, 'discount_eligible', 'yes' );
        update_user_meta( $user_id, 'discount_used',     'no'  );
        $eligible = 'yes';
        $used     = 'no';
    }

    if ( $eligible === 'yes' && $used !== 'yes' ) {

        $subtotal = $cart->get_subtotal();

        if ( $subtotal <= 0 ) {
            return;
        }

        $discount = $subtotal * 0.10;

        $cart->add_fee(
            '10% First Order Discount',
            -$discount,
            false
        );

        // Show notice only once
        $existing_notices = wc_get_notices( 'success' );
        $already_shown    = false;

        if ( ! empty( $existing_notices ) ) {
            foreach ( $existing_notices as $notice ) {
                $notice_text = is_array( $notice ) ? ( $notice['notice'] ?? '' ) : $notice;
                if ( strpos( $notice_text, '10%' ) !== false ) {
                    $already_shown = true;
                    break;
                }
            }
        }

        if ( ! $already_shown ) {
            wc_add_notice( 'Your 10% first-order discount has been applied!', 'success' );
        }
    }
}
add_action( 'woocommerce_cart_calculate_fees', 'custom_loggedin_user_discount' );


// ─────────────────────────────────────────────
// 3. MARK DISCOUNT AS USED AFTER SUCCESSFUL ORDER
//─────────────────────────────────────────────

function custom_mark_discount_used( $order_id ) {

    $order = wc_get_order( $order_id );

    if ( ! $order ) {
        return;
    }

    $user_id = $order->get_user_id();

    if ( ! $user_id ) {
        return;
    }

    $used = get_user_meta( $user_id, 'discount_used', true );

    if ( $used !== 'yes' ) {
        update_user_meta( $user_id, 'discount_used',     'yes' );
        update_user_meta( $user_id, 'discount_eligible', 'no'  );
    }
}
add_action( 'woocommerce_order_status_processing', 'custom_mark_discount_used' );
add_action( 'woocommerce_order_status_completed',  'custom_mark_discount_used' );


// ─────────────────────────────────────────────
// 4. ADMIN USERS COLUMN — DISCOUNT STATUS
// ─────────────────────────────────────────────

function custom_discount_user_column( $columns ) {
    $columns['discount_status'] = 'Discount Status';
    return $columns;
}
add_filter( 'manage_users_columns', 'custom_discount_user_column' );

function custom_discount_user_column_value( $val, $column_name, $user_id ) {
    if ( $column_name !== 'discount_status' ) {
        return $val;
    }

    $eligible = get_user_meta( $user_id, 'discount_eligible', true );
    $used     = get_user_meta( $user_id, 'discount_used',     true );

    if ( $used === 'yes' ) {
        return '<span style="color:#b91c1c;font-weight:600;">&#x2713; Used</span>';
    }

    if ( $eligible === 'yes' ) {
        return '<span style="color:#15803d;font-weight:600;">&#x25CF; Eligible</span>';
    }

    return '<span style="color:#92400e;">Not Set</span>';
}
add_filter( 'manage_users_custom_column', 'custom_discount_user_column_value', 10, 3 );