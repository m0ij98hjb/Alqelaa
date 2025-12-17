// =======================
// Register Plugins
// =======================
gsap.registerPlugin(ScrollTrigger);

// =======================
// Navbar scroll effect
// =======================
window.addEventListener("scroll", () => {
    const navbar = document.querySelector(".navbar");
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    }
});

// =======================
// GSAP Animations
// =======================
// Hero animations
gsap.from(".hero-content", {
    duration: 1,
    y: 100,
    opacity: 0,
    ease: "power2.out",
});

gsap.from(".hero-image", {
    duration: 1,
    x: 100,
    opacity: 0,
    ease: "power2.out",
    delay: 0.3,
});

// Scroll-triggered animations
function animateOnScroll(selector, from, to) {
    gsap.utils.toArray(selector).forEach((element) => {
        gsap.fromTo(element, from, {
            ...to,
            scrollTrigger: {
                trigger: element,
                start: "top 85%",
                toggleActions: "play none none reverse",
            },
        });
    });
}

animateOnScroll(".fade-up", { y: 50, opacity: 0 }, { y: 0, opacity: 1, duration: 1, ease: "power2.out" });
animateOnScroll(".fade-left", { x: -50, opacity: 0 }, { x: 0, opacity: 1, duration: 1, ease: "power2.out" });
animateOnScroll(".fade-right", { x: 50, opacity: 0 }, { x: 0, opacity: 1, duration: 1, ease: "power2.out" });
animateOnScroll(".scale-in", { scale: 0.8, opacity: 0 }, { scale: 1, opacity: 1, duration: 1, ease: "power2.out" });

// Counter Animation
document.querySelectorAll("[data-count]").forEach((counter) => {
    const target = parseInt(counter.getAttribute("data-count"));
    gsap.to(counter, {
        innerHTML: target,
        duration: 2,
        ease: "power2.out",
        snap: { innerHTML: 1 },
        scrollTrigger: {
            trigger: counter,
            start: "top 85%",
            toggleActions: "play none none reverse",
        },
    });
});

// =======================
// Swipers
// =======================
// Partners Swiper
if (document.querySelector(".partners-swiper")) {
    new Swiper(".partners-swiper", {
        slidesPerView: 2,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        breakpoints: {
            640: { slidesPerView: 3, spaceBetween: 20 },
            768: { slidesPerView: 4, spaceBetween: 30 },
            1024: { slidesPerView: 6, spaceBetween: 40 },
        },
    });
}

// Experience Swiper
if (document.querySelector(".experience-swiper")) {
    new Swiper(".experience-swiper", {
        slidesPerView: 1,
        spaceBetween: 10,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            640: { slidesPerView: 2, spaceBetween: 20 },
            768: { slidesPerView: 3, spaceBetween: 30 },
            1024: { slidesPerView: 4, spaceBetween: 30 },
        },
    });
}

// Projects Swiper
if (document.querySelector(".projects-swiper")) {
    new Swiper(".projects-swiper", {
        slidesPerView: 1,
        spaceBetween: 20,
        pagination: { el: ".swiper-pagination", clickable: true },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            768: { slidesPerView: 2, spaceBetween: 30 },
            1200: { slidesPerView: 2, spaceBetween: 40 },
        },
    });
}


// Hero Swiper
if (document.querySelector(".hero-swiper")) {
    new Swiper(".hero-swiper", {
        loop: true,
        spaceBetween: 0,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        grabCursor: true,
        simulateTouch: true,
        on: {
            slideChange: function () {
                const total = this.slides.length - this.loopedSlides * 2; // fix loop duplicates
                const current = (this.realIndex || 0) + 1;
                const counterEl = document.getElementById("imageCounter");
                if (counterEl) counterEl.textContent = `${current}/${total}`;
            },
        },
    });
}

// =======================
// Smooth scrolling for navigation links
// =======================
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            target.scrollIntoView({ behavior: "smooth", block: "start" });
        }
    });
});

// =======================
// DOMContentLoaded Scripts
// =======================
document.addEventListener("DOMContentLoaded", () => {
    // Form submission
    const form = document.querySelector(".contact-form");
    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            alert("تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.");
            form.reset();
        });
    }

    // FAQ Accordion
    const accordionButtons = document.querySelectorAll(".accordion-button");
    accordionButtons.forEach((button) => {
        button.addEventListener("click", function (e) {
            e.preventDefault();
            const collapseElement = document.querySelector(this.getAttribute("data-bs-target"));
            if (collapseElement) {
                const collapse =
                    bootstrap.Collapse.getInstance(collapseElement) ||
                    new bootstrap.Collapse(collapseElement, { parent: document.querySelector("#faqAccordion") });

                if (collapseElement.classList.contains("show")) {
                    collapseElement.classList.remove("show");
                    collapse.hide();
                } else {
                    const accordionParent = document.querySelector("#faqAccordion");
                    if (accordionParent) {
                        accordionParent.querySelectorAll(".accordion-collapse.show").forEach((openCollapse) => {
                            if (openCollapse !== collapseElement) {
                                openCollapse.classList.remove("show");
                                bootstrap.Collapse.getInstance(openCollapse)?.hide();
                            }
                        });
                    }
                    collapseElement.classList.add("show");
                    collapse.show();
                }
            }
        });
    });

    // Contact section (welcome screen toggle)
    const welcomeScreen = document.querySelector(".welcome-screen");
    const startBtn = document.querySelector(".start-btn");
    const contactWrapper = document.querySelector(".contact-form-wrapper");
    const cancelBtn = document.querySelector(".cancel-btn");

    if (startBtn && welcomeScreen && contactWrapper) {
        startBtn.addEventListener("click", () => {
            welcomeScreen.classList.add("hidden");
            contactWrapper.classList.add("active");
        });
    }

    if (cancelBtn && welcomeScreen && contactWrapper) {
        cancelBtn.addEventListener("click", () => {
            contactWrapper.classList.remove("active");
            welcomeScreen.classList.remove("hidden");
        });
    }
});

// =======================
// Window load
// =======================
window.addEventListener("load", () => {
    gsap.to(".hero", { opacity: 1, duration: 0.5 });
});

// =======================
// Parallax effect for hero section
// =======================
gsap.to(".hero", {
    backgroundPosition: "50% 100%",
    ease: "none",
    scrollTrigger: {
        trigger: ".hero",
        start: "top bottom",
        end: "bottom top",
        scrub: true,
    },
});


// Mobile sidebar functionality
const mobileToggle = document.getElementById('mobileToggle');
const mobileSidebar = document.getElementById('mobileSidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const body = document.body;

function toggleSidebar() {
    mobileToggle.classList.toggle('active');
    mobileSidebar.classList.toggle('active');
    sidebarOverlay.classList.toggle('active');
    body.classList.toggle('sidebar-open');
}

function closeSidebar() {
    mobileToggle.classList.remove('active');
    mobileSidebar.classList.remove('active');
    sidebarOverlay.classList.remove('active');
    body.classList.remove('sidebar-open');
}

// Event listeners
mobileToggle.addEventListener('click', toggleSidebar);
sidebarOverlay.addEventListener('click', closeSidebar);

// Close sidebar when clicking on navigation links
document.querySelectorAll('.sidebar-nav-item').forEach(item => {
    item.addEventListener('click', closeSidebar);
});

// Navbar scroll effect
window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Close sidebar on escape key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && mobileSidebar.classList.contains('active')) {
        closeSidebar();
    }
});

// Handle window resize
window.addEventListener('resize', function () {
    if (window.innerWidth > 768 && mobileSidebar.classList.contains('active')) {
        closeSidebar();
    }
});