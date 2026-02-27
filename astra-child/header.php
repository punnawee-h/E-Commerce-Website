<?php
/**
 * Custom Header with Inline CSS (Fixed)
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>

    <style>
        /* Main Header */
        .main-header {
            position: sticky;
            top: 0;
            z-index: 999;
            background:#5a3e36;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .site-content {
            margin-top: 0 !important;
        }

       .container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;
    padding: 10px 20px;
}
        .logo {
    flex: 1;
}

.nav-menu {
    flex: 1;
    display: flex;
    justify-content: center;
}

.header-icons {
    flex: 1;
    display: flex;
    justify-content: flex-end;
}

        /* Logo */
        .logo a {
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
            color: #ffffff;
        }

        /* Navigation */
        .nav-menu > ul {
            list-style: none;
            display: flex;
            gap: 25px;
            margin: 0;
            padding: 0;
        }

        .nav-menu ul li {
            position: relative;
        }

        .nav-menu ul li a {
            text-decoration: none;
           color: #ffffff;
            font-weight: 500;
        }

        .nav-menu ul li a:hover {
            color: #e07a5f;
        }

       /* ===== Dropdown ใหม่ ===== */
        
/* เมนูหลัก */
.nav-menu > ul {
    display: flex;
    gap: 25px;
}

/* dropdown */
.dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;

    display: flex;
    flex-direction: column;

    background: #fff6f2;
    min-width: 200px;
    padding: 12px 0;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);

    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateY(15px);
    transition: all 0.25s ease;
}

.has-dropdown:hover > .dropdown-menu {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}
        
        
/* ลิงก์ */
.dropdown-menu li a {
    display: block;
    padding: 10px 18px;
    text-decoration: none;
    color: #5a3e36; 
    font-weight: 500;
    transition: all 0.25s ease;
}

/* Hover ใหม่ นุ่ม ๆ */
.dropdown-menu li a:hover {
    background: #e07a5f;
    color: #ffffff;
    padding-left: 22px;
}
        .dropdown-menu {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

        /* บังคับสีพื้นหลัง dropdown */
.main-header .sub-menu,
.main-header .dropdown-menu {
    background: #fff6f2 !important;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

/* สีตัวอักษร */
.main-header .sub-menu li a,
.main-header .dropdown-menu li a {
    color: #5a3e36 !important;
}

/* hover */
.main-header .sub-menu li a:hover,
.main-header .dropdown-menu li a:hover {
    background: #e07a5f !important;
    color: #ffffff !important;
}
        /* Icons */
        .cart-icon {
            font-size: 18px;
            text-decoration: none;
            color: #444;
        }

        .cart-count {
            margin-left: 3px;
            font-weight: 500;
            color: #e07a5f;
        }

        /* Hamburger */
        .hamburger {
            display: none;
            font-size: 26px;
            cursor: pointer;
        }

        
       /* ===== Responsive ===== */
@media (max-width: 768px) {
    .main-header {
        transition: transform 0.3s ease;
    }

    .main-header.hide-header {
        transform: translateY(-100%);
    }

    .container {
        grid-template-columns: auto 1fr auto;
        grid-template-rows: auto auto;
        align-items: center;
    }

    .hamburger {
        display: block;
        grid-column: 1;
        grid-row: 1;
    }

    .logo {
        grid-column: 2;
        grid-row: 1;
        justify-self: center;
    }

    .header-icons {
        grid-column: 3;
        grid-row: 1;
        justify-self: end;
    }

    /* เมนู */
    .nav-menu {
        grid-column: 1 / 4;
        grid-row: 2;
        width: 100%;
        margin-top: 10px;

        max-height: 0;
        overflow: hidden;
        opacity: 0;
        transition: max-height 0.35s ease, opacity 0.25s ease;
    }

    .nav-menu.open {
        max-height: 600px;
        opacity: 1;
    }

    .nav-menu > ul {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: stretch;
    }

    .nav-menu ul li {
        border-bottom: 1px solid rgba(255,255,255,0.15);
        width: 100%;
    }

    .nav-menu ul li a {
        width: 100%;
        text-align: left;
        padding: 16px 20px;
    }

    /* dropdown มือถือ */
    .dropdown-menu {
        position: static;
        height: 0;
        overflow: hidden;

        opacity: 0;
        padding: 0;              /* ❗ ปิดแล้วไม่ต้องมี padding */
        transition: height 0.35s cubic-bezier(.4,0,.2,1),
                    opacity 0.25s ease;
    }

    .has-dropdown.active > .dropdown-menu {
        padding: 10px 0 10px 15px;  /* ใส่ padding ตอนเปิดเท่านั้น */
    }

    /* เส้นคั่นใน dropdown */
.dropdown-menu li {
    border-bottom: 1px solid rgba(255,255,255,0.12);
}

/* เอาเส้นอันสุดท้ายออก */
.dropdown-menu li:last-child {
    border-bottom: none;
}
}
        /* ซ่อนบน Desktop */
@media (min-width: 769px) {
    .all-products {
        display: none;
    }
}
    </style>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?> <!-- สำคัญมาก ห้ามลบ -->

<header class="main-header">
    <div class="container">

        <!-- Hamburger (Mobile) -->
        <div class="hamburger" onclick="toggleMenu()">☰</div>

        <!-- Logo -->
        <div class="logo">
            <a href="<?php echo home_url(); ?>">NaweeHam 🐹</a>
        </div>

        <!-- Navigation -->
        <nav class="nav-menu">
            <ul>
                <li class="has-dropdown">
                    <a href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>">
                        สินค้า
                    </a>
                    <ul class="dropdown-menu">
                        <li class="all-products">
    <a href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>">
        สินค้าทั้งหมด
    </a>
</li>
                        <li><a href="<?php echo home_url('/product-category/house/'); ?>">กรงแฮมสเตอร์</a></li>
                        <li><a href="<?php echo home_url('/product-category/foods/'); ?>">อาหารแฮมสเตอร์</a></li>
                        <li><a href="<?php echo home_url('/product-category/toys/'); ?>">ของเล่น</a></li>
                        <li><a href="<?php echo home_url('/product-category/house/wheel/'); ?>">ล้อวิ่ง</a></li>
                    </ul>
                </li>

                <li>
                    <a href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>">
                        โปรโมชั่น
                    </a>
                </li>

                <li><a href="<?php echo home_url('/blog'); ?>">บทความ</a></li>
            </ul>
        </nav>

        <!-- Cart -->
        <div class="header-icons">
            <a class="cart-icon" href="<?php echo wc_get_cart_url(); ?>">
                🛒
                <?php if ( WC()->cart && WC()->cart->get_cart_contents_count() > 0 ) : ?>
                    <span class="cart-count">
                        <?php echo WC()->cart->get_cart_contents_count(); ?>
                    </span>
                <?php endif; ?>
            </a>
        </div>

    </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const menu = document.querySelector('.nav-menu');
    const hamburger = document.querySelector('.hamburger');
    const header = document.querySelector(".main-header");
    let lastScroll = 0;

    /* =========================
       เปิด/ปิดเมนูหลัก
    ========================== */
    hamburger.addEventListener('click', function () {

        const isOpen = menu.classList.contains('open');

        if (isOpen) {
            closeAllDropdowns();
        }

        menu.classList.toggle('open');
    });

    /* =========================
       Mobile Dropdown
    ========================== */
    document.querySelectorAll('.has-dropdown > a').forEach(link => {

        link.addEventListener('click', function(e) {

            if (window.innerWidth > 768) return;

            e.preventDefault();

            const parent = this.parentElement;
            const dropdown = parent.querySelector('.dropdown-menu');
            const isOpen = parent.classList.contains('active');

            closeAllDropdowns(parent);

            if (!isOpen) {
                parent.classList.add('active');
                dropdown.style.height = dropdown.scrollHeight + "px";
                dropdown.style.opacity = 1;
            }
        });

    });

    /* =========================
       กดพื้นที่ว่างปิดเมนู
    ========================== */
    document.addEventListener('click', function (e) {

        const isClickInsideMenu = menu.contains(e.target);
        const isClickHamburger = hamburger.contains(e.target);

        if (menu.classList.contains('open') &&
            window.innerWidth <= 768 &&
            !isClickInsideMenu &&
            !isClickHamburger) {

            menu.classList.remove('open');
            closeAllDropdowns();
        }
    });

    /* =========================
       Scroll ซ่อน header มือถือ
    ========================== */
    window.addEventListener("scroll", function () {

        if (window.innerWidth > 768) return;

        const currentScroll = window.pageYOffset;

        if (currentScroll > lastScroll && currentScroll > 80) {
            header.classList.add("hide-header");
        } else {
            header.classList.remove("hide-header");
        }

        lastScroll = currentScroll;
    });

    /* =========================
       ฟังก์ชันช่วยปิด dropdown
    ========================== */
    function closeAllDropdowns(except = null) {
        document.querySelectorAll('.has-dropdown').forEach(item => {

            if (item !== except) {
                item.classList.remove('active');

                const dropdown = item.querySelector('.dropdown-menu');
                if (dropdown) {
                    dropdown.style.height = 0;
                    dropdown.style.opacity = 0;
                }
            }
        });
    }

});
</script>