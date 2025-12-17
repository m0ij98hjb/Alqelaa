<!-- Hero Section -->
<section id="home" class="hero">
    <div class="container">
        <div class="row align-items-center">
            <!-- Hero Content -->
            <div class="col-lg-10">
                <div class="hero-content ">
                    <h1 class="hero-text">
                        <span class="position-relative">
                            <!-- <div class="glass-circle"></div> -->
                            <div class="d-flex justify-content-center align-items-center w-fit glass-circle">
                                <?php
                                include 'layout/glass.php';
                                renderGlassSurface(); // No content, renders empty glass-surface__content
                                ?>
                            </div>
                            الجودة
                        </span><br />
                        ليست خيارًا <span class="orange-text font-quran">بل</span> أساس
                    </h1>
                    <p class="fade-up">القلاع للمقاولات العامة تجمع بين المهنية والكفاءة خلال فريق عمل كبير منتقى
                        بعناية، يمتاز
                        بالخبرة الكبيرة في مجال العمل، من خلفيات ثقافية وجنسيات مختلفة، يتوفر لهم كافة المعدات
                        والآلات الحديثة ما يضفي التنوعية المطلوبة على أعمال الشركة.</p>
                </div>
            </div>

            <!-- Hero Image Swiper -->
            <div class="col-lg-2 position-relative py-3">
                <div class="hero-image fade-left">
                    <!-- Counter Badge -->
                    <div class="image-counter" id="imageCounter">1/5</div>

                    <div class="swiper hero-swiper">
                        <div class="swiper-wrapper">
                            <!-- Slides -->
                            <div class="swiper-slide">
                                <img src="assets/images/hero-slider1.png" alt="Hero 1"
                                    class="slide-hero-image shadow-lg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="assets/images/hero-slider1.png" alt="Hero 2"
                                    class="slide-hero-image shadow-lg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="assets/images/hero-slider1.png" alt="Hero 3"
                                    class="slide-hero-image shadow-lg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="assets/images/hero-slider1.png" alt="Hero 4"
                                    class="slide-hero-image shadow-lg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="assets/images/hero-slider1.png" alt="Hero 5"
                                    class="slide-hero-image shadow-lg" />
                            </div>
                        </div>

                    </div>
                </div>
                <div class="glass-circle vision-title">
                    <?php
                    $content = 'السعودية 2030 في عيون القلاع';
                    renderGlassSurface($content); // Corrected function call syntax
                    ?>
                </div>
            </div>
            <a href="#about" class="btn-primary-custom hero-btn experince-see">رؤية القلاع 2030</a>
        </div>
    </div>
</section>