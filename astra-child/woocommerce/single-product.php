<?php
defined( 'ABSPATH' ) || exit;
get_header( 'shop' );
?>

<style>
/* ===============================
   SINGLE PRODUCT PREMIUM
=============================== */

.custom-single-product {
    max-width: 1200px;
    margin: 0 auto;
    padding: 60px 20px;
}

/* Layout Desktop */
.product-grid {
    display: grid;
    grid-template-columns: 55% 45%;
    gap: 60px;
    align-items: start;
}

/* ===============================
   IMAGE SECTION
=============================== */

.woocommerce div.product div.images {
    width: 100%;
}

.woocommerce div.product div.images img {
    width: 100%;
    height: auto;
    border-radius: 18px;
}

/* ===============================
   SUMMARY SECTION
=============================== */

.summary {
    padding-top: 10px;
}

.summary h1.product_title {
    font-size: 28px;
    margin-bottom: 15px;
}

.summary .price {
    font-size: 22px;
    color: #e07a5f;
    font-weight: 600;
    margin-bottom: 20px;
}

.summary .woocommerce-product-details__short-description {
    margin-bottom: 25px;
    line-height: 1.6;
}

/* Add to cart button */
.summary .single_add_to_cart_button {
    background: #5a3e36;
    border-radius: 50px;
    padding: 12px 28px;
    font-size: 15px;
    transition: 0.3s;
}

.summary .single_add_to_cart_button:hover {
    background: #e07a5f;
}

/* ===============================
   RESPONSIVE
=============================== */

/* Tablet */
@media (max-width: 1024px) {

    .product-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .summary h1.product_title {
        font-size: 24px;
    }

    .summary .price {
        font-size: 20px;
    }
}
    
    /* ===============================
   RECOMMENDED PRODUCTS
=============================== */
/* =========================
   SECTION
========================= */
.section {
    padding: 80px 20px;
    max-width: 1200px;
    margin: auto;
}

.section h2 {
    text-align: center;
    margin-bottom: 50px;
    font-size: 28px;
    color: #5a3e36;
    position: relative;
}

.section h2:after {
    content: "";
    width: 60px;
    height: 3px;
    background: #e07a5f;
    display: block;
    margin: 15px auto 0;
    border-radius: 3px;
}

/* =========================
   WooCommerce Category
========================= */
.woocommerce ul.products {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
}

.woocommerce ul.products li.product,
.woocommerce ul.products li.product-category {
    background: #fff;
    padding: 20px;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    transition: 0.3s ease;
    text-align: center;
}

.woocommerce ul.products li.product:hover,
.woocommerce ul.products li.product-category:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

.woocommerce ul.products li.product img,
.woocommerce ul.products li.product-category img {
    border-radius: 14px;
    height: 220px;
    object-fit: cover;
    margin-bottom: 15px;
}

/* =========================
   Product Text
========================= */
.woocommerce ul.products li.product h2 {
    font-size: 16px;
    color: #333;
    margin-bottom: 10px;
}

.woocommerce ul.products li.product .price {
    color: #e07a5f;
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 12px;
}

/* ปุ่มสินค้า */
.woocommerce ul.products li.product .button {
    background: #5a3e36;
    color: #fff;
    border-radius: 30px;
    padding: 8px 18px;
    font-size: 13px;
    transition: 0.3s;
}

.woocommerce ul.products li.product .button:hover {
    background: #e07a5f;
}

/* =========================
   Responsive
========================= */
@media (max-width: 1024px) {
    .woocommerce ul.products {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}

@media (max-width: 600px) {

    .hero {
        padding: 100px 20px;
    }

    .hero h1 {
        font-size: 32px;
    }


    .section {
        padding: 60px 15px;
    }
}
/* Mobile */
    /* =========================
   Responsive
========================= */

/* Tablet */
@media (max-width: 1024px) {
    .woocommerce ul.products {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}

/* Mobile */
@media (max-width: 600px) {
    .woocommerce ul.products {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 15px;
    }

    .section {
        padding: 60px 15px;
    }
}
@media (max-width: 600px) {

    .custom-single-product {
        padding: 30px 15px;
    }

    .product-grid {
        grid-template-columns: 2fr;
        gap: 25px;
    }

    .woocommerce div.product div.images img {
        border-radius: 14px;
    }

    .summary {
        text-align: left;
    }

    .summary h1.product_title {
        font-size: 20px;
    }

    .summary .price {
        font-size: 18px;
    }

    .summary .single_add_to_cart_button {
        width: 100%;
        padding: 14px;
        font-size: 14px;
    }

    .summary form.cart {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
}
</style>

<div class="custom-single-product ast-container">

<?php
while ( have_posts() ) :
    the_post();
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class(); ?>>

    <div class="product-grid">
        <?php
            /**
             * Hook: woocommerce_before_single_product_summary.
             * @hooked woocommerce_show_product_images - 20
             */
            do_action( 'woocommerce_before_single_product_summary' );
        ?>

        <div class="summary entry-summary">
            <?php
                /**
                 * Hook: woocommerce_single_product_summary.
                 */
                do_action( 'woocommerce_single_product_summary' );
            ?>
        </div>
    </div>


    <?php
        /**
         * Hook: woocommerce_after_single_product_summary.
         */
        do_action( 'woocommerce_after_single_product_summary' );
    ?>

</div>

<?php endwhile; ?>

</div>

<!-- PRODUCTS -->
<section class="section">
    <h2>สินค้าแนะนำ</h2>
    <?php echo do_shortcode('[products limit="8"]'); ?>
</section>
<?php get_footer( 'shop' ); ?>