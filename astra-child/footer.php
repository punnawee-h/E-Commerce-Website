<?php
/**
 * Custom Footer
 */
?>

<style>
/* =========================
   FOOTER
========================= */

.custom-footer {
    background: #5a3e36;
    color: #fff;
    margin-top: 80px;
    font-family: sans-serif;
}

.footer-container {
    max-width: 1200px;
    margin: auto;
    padding: 60px 20px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 40px;
}

.footer-col h3 {
    margin-bottom: 20px;
    font-size: 18px;
}

.footer-col p {
    font-size: 14px;
    line-height: 1.6;
}

.footer-col ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-col ul li {
    margin-bottom: 10px;
}

.footer-col ul li a {
    color: #ddd;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.footer-col ul li a:hover {
    color: #e07a5f;
}

.footer-social a {
    display: inline-block;
    margin-right: 12px;
    color: #ddd;
    font-size: 14px;
    text-decoration: none;
    transition: 0.3s;
}

.footer-social a:hover {
    color: #e07a5f;
}

.footer-bottom {
    text-align: center;
    padding: 20px;
    background: #4b322c;
    font-size: 13px;
}

/* =========================
   RESPONSIVE
========================= */

@media screen and (max-width: 768px) {

    .custom-footer .footer-container {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 20px !important;
    }

    .custom-footer .footer-col {
        width: 100% !important;
        margin: 0 !important;
    }

}
</style>

<footer class="custom-footer">

    <div class="footer-container">

        <div class="footer-col">
            <h3>About Us</h3>
            <p>ร้านของเราจำหน่ายสินค้าคุณภาพดี ดีไซน์ทันสมัย พร้อมจัดส่งทั่วประเทศ</p>
        </div>

        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="<?php echo home_url(); ?>">หน้าหลัก</a></li>
                <li><a href="<?php echo wc_get_page_permalink('shop'); ?>">ร้านค้า</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Customer Service</h3>
            <ul>
                <li><a href="#">คำถามที่พบบ่อย</a></li>
                <li><a href="#">นโยบายการคืนสินค้า</a></li>
                <li><a href="#">เงื่อนไขการใช้งาน</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Follow Us</h3>
            <div class="footer-social">
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">Line</a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        © <?php echo date('Y'); ?> HamsterHub. All Rights Reserved.
    </div>

</footer>

<?php wp_footer(); ?> <!-- สำคัญมาก -->

</body>
</html>