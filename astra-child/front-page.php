<?php
get_header();
?>

<style>
/* =========================
   HERO
========================= */
.hero {
    position: relative;
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;

    background:
        linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)),
        url("http://punnaweeh.rf.gd/wp-content/uploads/2026/02/hamsterbg.jpg");
    background-size: cover;
    background-position: center;
    color: #fff;
}

.hero h1 {
    font-size: 56px;
    color: #FFFFFF;
    font-weight: 700;
    letter-spacing: -1px;
    margin-bottom: 15px;
}

.hero p {
    font-size: 20px;
    opacity: 0.95;
    margin-bottom: 40px;
}

.hero .btn {
    display: inline-block;
    background: #e07a5f;
    color: #fff;
    padding: 16px 40px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
}

.hero .btn:hover {
    background: #d45d3d;
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(224,122,95,0.35);
}
.hero-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    line-height: 0;
}

.hero-wave svg {
    display: block;
    width: 100%;
    height: 120px;
}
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
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
    text-align: center;
}

.woocommerce ul.products li.product:hover,
.woocommerce ul.products li.product-category:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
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
   FEATURES SECTION - ICONIC STYLE
========================= */
.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

.feature {
    background: #fffaf0;
    padding: 25px 20px;
    border-radius: 18px;
    text-align: center;
    box-shadow: var(--card-shadow);
    transition: var(--transition);
    font-weight: 600;
    color: var(--secondary);
    position: relative;
    overflow: hidden;
}

.feature::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--primary);
    transform: scaleX(0);
    transform-origin: left;
    transition: var(--transition);
}

.feature:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
}

.feature:hover::before {
    transform: scaleX(1);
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

    .section-divider {
    width: 80px;
    height: 4px;
    background: #e07a5f;
    margin: 0 auto 40px;
    border-radius: 4px;
}
/* ===== Promo Infinite Marquee ===== */

.promo-strip {
    background: #fff3ed;
    overflow: hidden;
    padding: 16px 0;
    position: relative;
    width: 100%;
}

.promo-marquee {
    display: flex;
    width: max-content;
    animation: marquee 25s linear infinite;
}

.promo-content {
    display: flex;
    gap: 60px;
    padding-right: 60px;
    white-space: nowrap;
    font-weight: 600;
    color: #5a3e36;
}

@keyframes marquee {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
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

<!-- HERO -->
<section class="hero">
    <h1>อุปกรณ์เลี้ยงแฮมสเตอร์ ครบ จบ ที่เดียว 🐹</h1>
    <p>กรง อาหาร ของเล่น ล้อวิ่ง คุณภาพดี ราคาน่ารัก</p>
    <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="btn">
    ช้อปเลยตอนนี้
</a>
    
    <div class="hero-wave">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
        <path d="M0,40 C300,120 1140,0 1440,80 L1440,120 L0,120 Z" 
              style="fill:#ffffff;"></path>
    </svg>
</div>
</section>



<!-- FEATURES -->
<section class="section">
    <h2>ทำไมต้องเลือกเรา</h2>
    <div class="features">
        <div class="feature">🚚 ส่งภายใน 1-2 วัน</div>
        <div class="feature">💖 สินค้าคุณภาพ</div>
        <div class="feature">💰 ราคาคุ้มค่า</div>
        <div class="feature">🎁 มีของแถมทุกออเดอร์</div>
    </div>
</section>

<!-- CATEGORIES -->
<section class="section">
    <h2>หมวดหมู่สินค้า</h2>
    <?php echo do_shortcode('[product_categories number="4"]'); ?>
</section>





<!-- PRODUCTS -->
<section class="section">
    <h2>สินค้าแนะนำ</h2>
    <?php echo do_shortcode('[products limit="8"]'); ?>
</section>

<section class="promo-strip">
    <div class="promo-marquee">
        <div class="promo-content">
            <span>🎉 ซื้อครบ 500 บาท ส่งฟรีทั่วประเทศ!</span>
            <span>🐹 ของแท้ คุณภาพดี ราคาน่ารัก</span>
            <span>🚚 ส่งไวภายใน 1-2 วัน</span>
        </div>

        <!-- duplicate เพื่อให้ไหลต่อเนื่อง -->
        <div class="promo-content">
            <span>🎉 ซื้อครบ 500 บาท ส่งฟรีทั่วประเทศ!</span>
            <span>🐹 ของแท้ คุณภาพดี ราคาน่ารัก</span>
            <span>🚚 ส่งไวภายใน 1-2 วัน</span>
        </div>
    </div>
</section>

<?php
get_footer();