<?php 
	 function astra_child_enqueue_styles() {

    // โหลด parent theme
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // โหลด child theme style.css
    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style'),
        wp_get_theme()->get('Version')
    );

    // โหลด custom css เพิ่ม (ถ้ามี)
    wp_enqueue_style(
        'custom-style',
        get_stylesheet_directory_uri() . '/css/custom.css',
        array('child-style'),
        '1.0',
        'all'
    );
}
add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_styles' );
/* =========================
   AJAX Cart Count Update
========================= */

add_filter( 'woocommerce_add_to_cart_fragments', 'update_cart_count_fragment' );

function update_cart_count_fragment( $fragments ) {

    ob_start();
    ?>
    <span class="cart-count">
        <?php echo WC()->cart->get_cart_contents_count(); ?>
    </span>
    <?php

    $fragments['.cart-count'] = ob_get_clean();

    return $fragments;
}

 ?>
