<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        .banner-container {
            margin: 0;
            padding: 100px 0;
            width: 100%;
            overflow: hidden;
        }

        .banner-wrapper {
            position: relative;
            height: 400px;
            margin: 0 auto;
            padding: 0;
            width: 100%;
            max-width: 1400px;
        }

        .banner-part {
            position: absolute;
            height: 100%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            box-sizing: border-box;
        }

        .left-part {
            left: 0;
            width: calc(50% - 60px);
            background: #1a2238;
            z-index: 1;
        }

        .right-part {
            right: 0;
            width: calc(50% - 60px);
            background: #1a2238;
            z-index: 1;
        }

        .middle-arrow {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            height: 100%;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 120px;
            top: 0;
        }

        .middle-arrow img {
            height: auto;
            width: auto;
            object-fit: contain;
            max-height: 520px;
        }

        .content-wrapper {
            text-align: center;
            width: 100%;
            max-width: 600px;
        }

        .main-title {
            font-size: clamp(20px, 2.5vw, 32px);
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .subtitle {
            font-size: clamp(16px, 2vw, 20px);
            font-weight: 400;
            opacity: 0.9;
            line-height: 1.6;
        }

        .director-title {
            font-size: clamp(18px, 2.2vw, 22px);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .director-name {
            font-size: clamp(14px, 1.8vw, 18px);
            font-weight: 400;
        }

        /* Tablet */
        @media (max-width: 992px) {
            .banner-wrapper {
                height: 350px;
            }

            .banner-part {
                padding: 30px;
            }
        }

        /* Mobile */
        @media (max-width: 576px) {
            .banner-container {
                padding: 50px 0;
            }

            .banner-wrapper {
                height: auto;
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .banner-part {
                position: relative;
                width: 100%;
                height: auto;
                padding: 20px;
            }

            .left-part,
            .right-part {
                width: 100%;
                transform: none !important;
            }

            .middle-arrow {
                display: none !important;
                /* hide middle arrow */
            }
        }
    </style>
</head>

<body>
    <div class="banner-container">
        <div class="banner-wrapper">
            <!-- Left Part -->
            <div class="banner-part left-part" id="leftPart">
                <div class="content-wrapper">
                    <h2 class="main-title">نحن في شركة الفياء للمقاولات العامة نسعد بالتعامل والتعاون معكم لتنجز
                        المشاريع وطموح ونطمح لتحقيق تطلعاتكم</h2>
                    <p class="subtitle">وأن تكونوا دائما من أهل الإبداع والإتقان من خلال فريق مؤهل وذو خبرة طويلة لتحقيق
                        أهدافكم العليا</p>
                </div>
            </div>

            <!-- Middle Arrow -->
            <div class="banner-part middle-arrow" id="middleArrow">
                <img src="assets/images/middle-arrow.png" alt="Middle Arrow">
            </div>

            <!-- Right Part -->
            <div class="banner-part right-part" id="rightPart">
                <div class="content-wrapper">
                    <h3 class="main-title">رسالة من قلب القيادة</h3>
                    <p class="director-title">خلفة المدير العام</p>
                    <p class="director-name">المدير العام المؤسس / أ. دري محمد التراوي</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const tl = gsap.timeline();

        // Mobile: no transforms, no arrow
        if (window.innerWidth <= 576) {
            gsap.set("#leftPart", { opacity: 0 });
            gsap.set("#rightPart", { opacity: 0 });

            tl.to("#leftPart", {
                duration: 1,
                opacity: 1,
                ease: "power3.out"
            })
                .to("#rightPart", {
                    duration: 1,
                    opacity: 1,
                    ease: "power3.out"
                }, "-=0.5");
        } else {
            // Desktop/tablet: with transforms + arrow
            gsap.set("#leftPart", { x: -100, opacity: 0 });
            gsap.set("#rightPart", { x: 100, opacity: 0 });
            gsap.set("#middleArrow", { scale: 0, rotation: 180, opacity: 0 });

            tl.to("#leftPart", {
                duration: 1,
                x: 0,
                opacity: 1,
                transform: "perspective(500px) rotateX(0deg) rotateY(-15deg) scale(0.9)",
                ease: "power3.out"
            })
                .to("#rightPart", {
                    duration: 1,
                    x: 0,
                    opacity: 1,
                    transform: "perspective(500px) rotateX(0deg) rotateY(15deg) scale(0.9)",
                    ease: "power3.out"
                }, "-=0.5")
                .to("#middleArrow", {
                    duration: 0.8,
                    scale: 1,
                    rotation: 0,
                    opacity: 1,
                    ease: "back.out(1.7)"
                }, "-=0.3");
        }
    </script>
</body>