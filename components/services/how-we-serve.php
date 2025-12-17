<!-- Hero Section -->
<section class="hero-section" id="heroSection">
    <div class="hero-circle" id="heroCircle">
        <h1 class="hero-text" id="heroText">كيف نعمل </h1>
    </div>
</section>

<!-- Content Section -->
<section class="content-section" id="contentSection">
    <div class="container">
        <h2 class="section-title">كيف نخدم عملاءنا</h2>
        <p class="section-subtitle">نحن نتّبع منهجية مدروسة لضمان أفضل نتائج لكل مشروع.</p>

        <div class="service-card">
            <img src="assets/images/road.png" alt="التقييم والتخطيط" class="service-image">

            <div class="service-content px-4">
                <p class="service-description">
                    نبدأ بفهم احتياج العميل والسوق المستهدف. بنعمل تحليل عميق يحدد التحديات والفرص، وده بيخلينا نأسس
                    لخطة دقيقة ومبنية على الواقع.
                </p>
                <div class="bottom-services-content">
                    <h3 class="service-title">الفهم والتحليل</h3>
                    <div class="service-number">001</div>
                </div>
            </div>
        </div>
        <div class="service-card">
            <img src="assets/images/road.png" alt="التقييم والتخطيط" class="service-image">

            <div class="service-content px-4">
                <p class="service-description">
                    نبدأ بفهم احتياج العميل والسوق المستهدف. بنعمل تحليل عميق يحدد التحديات والفرص، وده بيخلينا نأسس
                    لخطة دقيقة ومبنية على الواقع.
                </p>
                <div class="bottom-services-content">
                    <h3 class="service-title">الفهم والتحليل</h3>
                    <div class="service-number">001</div>
                </div>
            </div>
        </div>
        <div class="service-card">
            <img src="assets/images/road.png" alt="التقييم والتخطيط" class="service-image">

            <div class="service-content px-4">
                <p class="service-description">
                    نبدأ بفهم احتياج العميل والسوق المستهدف. بنعمل تحليل عميق يحدد التحديات والفرص، وده بيخلينا نأسس
                    لخطة دقيقة ومبنية على الواقع.
                </p>
                <div class="bottom-services-content">
                    <h3 class="service-title">الفهم والتحليل</h3>
                    <div class="service-number">001</div>
                </div>
            </div>
        </div>
    </div>
</section>



<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script>
    gsap.registerPlugin(ScrollTrigger);

    // Timeline يربط كل حاجة مع بعض
    let tl = gsap.timeline({
        scrollTrigger: {
            trigger: "#heroSection",
            start: "top top",
            end: "bottom top",
            scrub: true,
            pin: true
        }
    });

    // تكبير الدائرة
    tl.to("#heroCircle", {
        scale: 10,
        ease: "power2.out"
    });

    // إخفاء النص (آخر حاجة تختفي من الهيرو)
    tl.to("#heroText", {
        opacity: 0,
        duration: 0.5
    });

    // اختفاء الهيرو سيكشن نفسه + ظهور الكونتنت سيكشن في نفس اللحظة
    tl.to("#heroSection", {
        opacity: 0,
        duration: 0.5
    }, "<"); // نفس توقيت اختفاء النص

    tl.to("#contentSection", {
        opacity: 1,
        duration: 0.5
    }, "<"); // يظهر مع نفس لحظة اختفاء الهيرو


    // Animation for service cards
    gsap.utils.toArray(".service-card").forEach((card, i) => {
        gsap.to(card, {
            y: 0,
            opacity: 1,
            duration: 0.6,
            ease: "power3.out",
            delay: i * 0.1,
            scrollTrigger: {
                trigger: card,
                start: "top 85%",
                toggleActions: "play none none reverse"
            }
        });
    });
</script>