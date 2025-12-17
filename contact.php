<!-- تواصل معنا -->

<?php include 'layout/dark-navigation.php'; ?>


<section class="contact-section ">
    <div class="container">
        <div class="contact-header d-flex justify-content-between align-items-center">
            <div class="d-flex flex-column">
                <h1>تواصل معنا</h1>
                <h2>كيف تبلغ القلاع؟</h2>
            </div>
            <!-- authenticated -->
            <?php include 'layout/authenticated.php'; ?>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <h3 class="contact-title">أرسل الينا تفاصيل مشروعك للعمل عليه</h3>
                <h4 class="contact-social-title">البريد الاكترونى</h4>
                <a class="contact-email" href="">info@alqelaa.com</a>
                <h5 class="contact-social-title">رقم الجوال</h5>
                <a class="contact-phone" href="">05488819044</a>
                <h6 class="contact-social-title">العنوان</h6>
                <p class="contact-address">المملكة العربية السعودية <br>خميس مشيط -مركز المبطي التجارى <br>حى
                    المنتزه طريق الملك فيصل</p>
                <p class="contact-social-title">تابعنا على منصات التواصل</p>
                <div class="contact-social-icons">
                    <a class="contact-pinterest" href="https://pinterest.com/yourprofile" target="_blank"><i
                            class="fa-brands fa-pinterest contact-icon"></i></a>
                    <a class="contact-instagram" href="https://instagram.com/yourprofile" target="_blank"><i
                            class="fa-brands fa-instagram contact-icon"></i></a>
                    <a class="contact-youtube" href="https://www.youtube.com/?app=desktop&hl=ar" target="_blank"><i
                            class="fa-brands fa-youtube contact-icon"></i></a>
                    <a class="contact-linkedin" href="https://linkedin.com/in/yourprofile" target="_blank"><i
                            class="fa-brands fa-linkedin-in contact-icon"></i></a>
                    <a class="contact-twitter" href="https://twitter.com/yourprofile" target="_blank"><i
                            class="fa-brands fa-twitter contact-icon"></i></a>
                    <a class="contact-facebook" href="https://facebook.com/yourpage" target="_blank"><i
                            class="fa-brands fa-square-facebook contact-icon"></i></a>
                </div>
            </div>
            <div class="col-md-6 contact-image-container d-flex align-items-center">
                <img class="contact-image" src="assets/images/building1.png" alt="building">
            </div>
        </div>
        <div class="contact-map-wrapper">
            <iframe
                src="https://www.openstreetmap.org/export/embed.html?bbox=46.650%2C24.640%2C46.770%2C24.740&layer=mapnik&marker=24.7136%2C46.6753"
                style="border:0; width:100%; height:450px;" loading="lazy" title="خريطة السعودية - الرياض">
            </iframe>
        </div>
    </div>
</section>

<!-- QA section -->
<?php include 'components/home/qa-accordion.php'; ?>


<!-- Contact Section -->
<?php include 'components/home/contact-section.php'; ?>

<!-- Footer -->
<?php include 'layout/footer.php'; ?>