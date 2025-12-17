<style>
    .vision-swiper {
        width: 100%;
        height: 100vh;
        /* full screen */
    }

    .vision-swiper .swiper-slide {
        position: relative;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #fff;
        /* text white by default */
    }

    .vision-swiper .overlay-content {
        text-align: right;
        max-width: 600px;
        margin: 0;
        margin-inline-start: auto;
        /* يلتصق باليمين */
    }

    .vision-swiper .overlay-content h2 {
        font-size: 2rem;
        margin-bottom: 1rem;
    }
    @media (max-width: 568px) {
        .vision-swiper .overlay-content h2 {
            text-align: center; 
        }
    }

    .vision-swiper .overlay-content .Enhances-quality1 {
        font-size: clamp(10px, 2vw, 20px); 
        line-height: 1.5;
    }
    @media (max-width: 568px) {
        .vision-swiper .overlay-content .Enhances-quality1 {
            font-size: 12px; 
            font-weight: 600;
            text-align: center;
            line-height: 1.7;
            margin-top: 200px;
        }
        }
         /* Enhances-quality */
.Enhances-quality {
  font-weight: 600;
  font-size: clamp(14px, 2vw, 24px);
}

@media (max-width: 568px) {
  .Enhances-quality {
    font-size: 16px; 
    text-align: center;
  }
}
ul .unstyled {
  font-size: clamp(14px, 2vw, 24px);
}
@media (max-width: 568px) {
  ul .unstyled {
    font-size: 16px; 
    text-align: center;
  }
}



    /* أول سلايد محتواه يسار */
    .vision-swiper .swiper-slide.first-slide .overlay-content {
        text-align: right;
        position: absolute;
        top: 60px;
        left:130px;
         direction: rtl;
        /* يلتصق بالشمال */
    }
    @media (max-width: 568px) {
  .vision-swiper .swiper-slide.first-slide .overlay-content {
    text-align: right;   
    position: absolute;
    top: 20px;           
    left: 13px;          
    right: auto;        
    direction: rtl;      
    font-size: 18px; 
    text-align: center;   
    line-height: 1.4;    
  }
}


    /* الـ Overlay */
    .vision-swiper .swiper-slide::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        /* لون شفاف فوق الصورة */
        z-index: 1;
    }

    /* النص فوق الـ Overlay */
    .vision-swiper .swiper-slide>* {
        position: relative;
        z-index: 2;
    }
   
</style>

<!-- our project -->
<?php include 'layout/glass.php'; ?>

<!-- navbar -->
<?php include 'layout/dark-navigation.php'; ?>


<div class="vision-page">
<section class="about-section ">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- العناوين -->
        <div class="mb-5">
            <h5 class="about-title">تعرف اكثر علينا</h5>
            <h3 class="about-subtitle mb-5"> رؤية السعودية 2030</h3>
        </div>

        <!-- authenticated -->
        <?php include 'layout/authenticated.php'; ?>
    </div>
</section>

<section class="vision-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- العمود الخاص بالنصوص -->
            <div class="col-md-6 vision-text">
                <h3>رؤية السعودية 2030<br>بعين القلاع</h3>
                <ul>
                    <li>مجتمع حيوي</li>
                    <li>اقتصاد مزدهر</li>
                    <li>وطن طموح</li>
                </ul>
            </div>

            <!-- العمود الخاص بالصورة -->
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="assets/images/flag-image.png" class="img-fluid" alt="علم السعودية">
            </div>

        </div>
    </div>
</section>


<!-- Swiper -->
<div class="swiper vision-swiper">
    <div class="swiper-wrapper">

        <div class="swiper-slide first-slide" style="background-image: url('assets/images/banner.png');">
            <div class="overlay-content">
                <p class="Enhances-quality1">
                    تلتزم شركة القلاع بتنفيذ رؤية المملكة العربية السعودية لعام 2030 والتي وضعها صاحب السمو الملكي
                    الأمير
                    محمد بن سلمان عام 2016م، وتتمثل هذه الرؤية في تعزيز ريادة المملكة العربية السعودية عالميًا وذلك خلال
                    محاور ثلاث: بناء مجتمع حيوي، اقتصاد مزدهر، وطن طموح.
                </p>
            </div>
        </div>

        <div class="swiper-slide" style="background-image: url('assets/images/vision/slide1.png');">
            <div class="overlay-content">
                <h2>.بناء مجتمع حيوي</h2>
                <p class="Enhances-quality">تسعى القلاع لتنفيذ مشاريع تعزز جودة الحياة ونمط المعيشة الحديث، من خلال إنشاء وتطوير:</p>
                <ul class="list-unstyled">
                    <li class="unstyled">المجمعات التجارية والترفيهية</li>
                    <li class="unstyled">المرافق العامة والخدمات المجتمعية</li>
                </ul>
            </div>
        </div>
        <div class="swiper-slide" style="background-image: url('assets/images/vision/slide3.png');">
            <div class="overlay-content">
                <h2>اقتصاد مزدهر</h2>
                <p class="Enhances-quality">تشارك القلاع بفعالية في تعزيز الاقتصاد الوطني من خلال:</p>
                <ul class="list-unstyled">
                    <li class="unstyled">تطوير محطات الطاقة والوقود</li>
                    <li class="unstyled">دعم المشاريع المستدامة والطاقة النظيفة</li>
                </ul>
            </div>
        </div>
        <div class="swiper-slide" style="background-image: url('assets/images/vision/slide2.png');">
            <div class="overlay-content">
                <h2>.بناء مجتمع حيوي</h2>
                <p class="Enhances-quality">تفتخر القلاع بشراكتها مع عدد من الجهات الحكومية، ومساهمتها في:</p>
                <ul class="list-unstyled">
                    <li class="unstyled">تطوير البنية التحتية</li>
                    <li class="unstyled">دعم مشاريع التنمية</li>
                    <li class="unstyled">تمكين الكوادر الوطنية</li>
                </ul>
            </div>
        </div>
    </div>

</div>


<!-- Contact Section -->
<?php include 'components/home/contact-section.php'; ?>
</div>


<!-- Footer -->
<?php include 'layout/footer.php'; ?>

<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper(".vision-swiper", {
        direction: "vertical",
        slidesPerView: 1,
        spaceBetween: 0,
        mousewheel: {
            forceToAxis: true, // ensures vertical scroll only
            releaseOnEdges: true // let scroll continue after last slide
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        }
    });
</script>