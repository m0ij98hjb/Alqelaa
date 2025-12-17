<style>
    .section-title {
        opacity: 0;
        transform: translateY(-30px);
        animation: fadeInDown 1s ease-out forwards;
    }

    @keyframes fadeInDown {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .arrow-image {
        flex-shrink: 0;
        opacity: 1 !important;
        transform: translateX(-50px);
        animation: slideInRight 1s ease-out 0.5s forwards;
    }

    @keyframes slideInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .arrow-image img {
        width: auto;
        max-width: 100%;
        height: auto;
        /* filter: brightness(0) invert(1); */
        animation: bounce 2s infinite;
    }

    @keyframes bounce {

        0%,
        20%,
        50%,
        80%,
        100% {
            transform: translateY(0);
        }

        40% {
            transform: translateY(-10px);
        }

        60% {
            transform: translateY(-5px);
        }
    }

    .stat-card {
        backdrop-filter: blur(10px);
        padding: 2rem 1.5rem;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        opacity: 0;
        transform: translateY(50px) scale(0.8);
        animation: cardAppear 0.8s ease-out forwards;
    }

    .stat-card:nth-child(1) {
        animation-delay: 0.2s;
    }

    .stat-card:nth-child(2) {
        animation-delay: 0.4s;
    }

    .stat-card:nth-child(3) {
        animation-delay: 0.6s;
    }

    .stat-card:nth-child(4) {
        animation-delay: 0.8s;
    }

    .stat-card:nth-child(5) {
        animation-delay: 1s;
    }

    .stat-card:nth-child(6) {
        animation-delay: 1.2s;
    }

    @keyframes cardAppear {
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .stat-card:hover {
        transform: translateY(-10px) scale(1.05);
        background: rgba(255, 255, 255, 0.25);
    }

    .stat-card.empty {
        background: transparent;
        border: none;
        pointer-events: none;
    }

    /* Pulse animation for numbers */
    .stat-number.counting {
        animation: pulse 0.3s ease-in-out;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    /* Responsive design */
    @media (max-width: 768px) {


        .section-title {
            font-size: 2rem;
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
        }

        .stat-label {
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<body>
    <section class="analysis py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-right">
                    <h2 class="section-title">إحصائياتنا</h2>
                </div>
            </div>

            <div class="d-flex">
                <div class="arrow-image">
                    <img src="assets/images/down-arrow.png" alt="down arrow image">
                </div>

                <div class="stats-grid">
                    <div class="stat-card empty"></div>

                    <div class="stat-card">
                        <div class="stat-number" data-target="150">0</div>
                        <div class="stat-label">مشروع مكتمل</div>
                    </div>

                    <div class="stat-card top-left">
                        <div class="stat-number" data-target="20">0</div>
                        <div class="stat-label">سنة خبرة</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-number" data-target="90">0</div>
                        <div class="stat-label">مهندس وخبير</div>
                    </div>

                    <div class="stat-card middle-bottom">
                        <div class="stat-number" data-target="100">0</div>
                        <div class="stat-label">التزام بالجودة والسلامة</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-number" data-target="50">0</div>
                        <div class="stat-label">عميل شريك</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Counter animation function
        function animateCounter(element, target, duration = 2000, hasPlus = true, hasPercent = false) {
            const startTime = Date.now();
            const startValue = 0;

            function updateCounter() {
                const currentTime = Date.now();
                const progress = Math.min((currentTime - startTime) / duration, 1);

                // Easing function for smooth animation
                const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                const currentValue = Math.floor(startValue + (target - startValue) * easeOutQuart);

                // Update display
                let displayValue = currentValue.toString();
                if (hasPlus && currentValue > 0) displayValue = '+' + displayValue;
                if (hasPercent && progress === 1) displayValue = target + '%';

                element.textContent = displayValue;

                // Add pulse effect during counting
                element.classList.add('counting');
                setTimeout(() => element.classList.remove('counting'), 300);

                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                }
            }

            updateCounter();
        }

        // Intersection Observer for triggering animations when in view
        function createObserver() {
            const options = {
                threshold: 0.3,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const statsNumbers = entry.target.querySelectorAll('.stat-number[data-target]');

                        statsNumbers.forEach((numberElement, index) => {
                            const target = parseInt(numberElement.dataset.target);
                            const hasPlus = target !== 100; // All except 100% have plus
                            const hasPercent = target === 100; // Only 100 has percent

                            // Delay each counter slightly for a cascading effect
                            setTimeout(() => {
                                animateCounter(numberElement, target, 2500, hasPlus, hasPercent);
                            }, index * 200);
                        });

                        // Only trigger once
                        observer.unobserve(entry.target);
                    }
                });
            }, options);

            return observer;
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function () {
            const observer = createObserver();
            const statsSection = document.querySelector('.analysis');

            if (statsSection) {
                observer.observe(statsSection);
            }

            // Backup trigger after 1 second if intersection observer doesn't fire
            setTimeout(() => {
                const statsNumbers = document.querySelectorAll('.stat-number[data-target]');
                statsNumbers.forEach((numberElement, index) => {
                    if (numberElement.textContent === '0') {
                        const target = parseInt(numberElement.dataset.target);
                        const hasPlus = target !== 100;
                        const hasPercent = target === 100;

                        setTimeout(() => {
                            animateCounter(numberElement, target, 2500, hasPlus, hasPercent);
                        }, index * 200);
                    }
                });
            }, 1000);
        });

        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function () {
            const statCards = document.querySelectorAll('.stat-card:not(.empty)');

            statCards.forEach(card => {
                card.addEventListener('mouseenter', function () {
                    this.style.transform = 'translateY(-15px) scale(1.05)';
                });

                card.addEventListener('mouseleave', function () {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>