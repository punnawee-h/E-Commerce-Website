<?php
defined('ABSPATH') || exit;
get_header('shop');
?>

<style>
/* =================================
   SHOP PREMIUM FULL RESPONSIVE
================================= */

/* Container */
.custom-shop-container {
    max-width: 1300px;
    margin: 60px auto;
    padding: 0 20px;
}

/* Header */
.shop-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    flex-wrap: wrap;
    gap: 15px;
}

.shop-header h1 {
    font-size: 32px;
    color: #5a3e36;
    font-weight: 700;
    margin: 0;
}

.shop-meta {
    display: flex;
    gap: 15px;
    align-items: center;
}

/* Remove Woo default spacing */
.woocommerce ul.products {
    margin: 0 !important;
    padding: 0 !important;
}

/* =================================
   GRID LAYOUT
================================= */

.custom-product-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 28px;
}

/* =================================
   PRODUCT CARD
================================= */

.custom-product-grid li.product {
    list-style: none;
    background: #ffffff;
    padding: 18px;
    border-radius: 20px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    text-align: center;
    position: relative;
}

.custom-product-grid li.product:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

/* Product Link */
.custom-product-grid li.product a {
    text-decoration: none;
    color: inherit;
    display: block;
}

/* =================================
   IMAGE
================================= */

.custom-product-grid li.product img {
    border-radius: 16px;
    height: 220px;
    width: 100%;
    object-fit: cover;
    margin-bottom: 12px;
    transition: 0.4s ease;
}

.custom-product-grid li.product:hover img {
    transform: scale(1.05);
}

/* =================================
   TITLE
================================= */

.custom-product-grid li.product h2,
.custom-product-grid li.product .woocommerce-loop-product__title {
    font-size: 14px !important;
    font-weight: 500 !important;
    margin: 8px 0 6px;
    line-height: 1.4;
    min-height: 38px;
}

/* Hover Title */
.custom-product-grid li.product h2:hover {
    color: #e07a5f;
}

/* =================================
   PRICE
================================= */

.custom-product-grid li.product .price {
    color: #e07a5f;
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 6px;
}

/* =================================
   HIDE ELEMENTS
================================= */

/* Hide category */
.custom-product-grid li.product .product-categories,
.custom-product-grid li.product .posted_in {
    display: none !important;
}

/* Hide Add to Cart */
.custom-product-grid li.product .button {
    display: none !important;
}

/* Sale badge */
.custom-product-grid span.onsale {
    background: #e07a5f;
    border-radius: 50px;
    padding: 4px 10px;
    font-size: 11px !important;
    top: 10px !important;
    left: 10px !important;
}

/* =================================
   PAGINATION
================================= */

.woocommerce nav.woocommerce-pagination {
    margin-top: 50px;
    text-align: center;
}

/* =================================
   RESPONSIVE
================================= */

/* Tablet */
@media (max-width: 1024px) {

    .custom-product-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .custom-product-grid li.product img {
        height: 200px;
    }

    .shop-header h1 {
        font-size: 26px;
    }
}

/* Mobile */
@media (max-width: 600px) {

    .custom-product-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .custom-product-grid li.product {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

    .custom-product-grid li.product img {
        height: 160px;
        border-radius: 12px;
    }

   .custom-product-grid li.product h2,
.custom-product-grid li.product .woocommerce-loop-product__title {
    font-size: 12px !important;
    line-height: 1.4;
    
    display: -webkit-box;
    -webkit-line-clamp: 2; /* จำกัด 2 บรรทัด */
    -webkit-box-orient: vertical;
    overflow: hidden;

    min-height: 40px; /* ทำให้ทุกตัวสูงเท่ากัน */
}

    .custom-product-grid li.product .price {
        font-size: 13px;
    }

    .shop-header {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .shop-header h1 {
        font-size: 22px;
    }

    .shop-meta {
        justify-content: center;
    }
}

/* Small Mobile */
@media (max-width: 400px) {
    .custom-product-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="custom-shop-container">

    <div class="shop-header">
        <h1><?php woocommerce_page_title(); ?></h1>

        <div class="shop-meta">
            <?php woocommerce_result_count(); ?>
            <?php woocommerce_catalog_ordering(); ?>
        </div>
    </div>

    <?php if (woocommerce_product_loop()) : ?>

        <div class="custom-product-grid">
            <?php
            while (have_posts()) :
                the_post();
                wc_get_template_part('content', 'product');
            endwhile;
            ?>
        </div>

        <?php woocommerce_pagination(); ?>

    <?php else : ?>
        <?php do_action('woocommerce_no_products_found'); ?>
    <?php endif; ?>

</div>

<?php get_footer('shop'); ?>