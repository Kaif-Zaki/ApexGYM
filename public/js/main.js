/* ==========================================================================
   Apex Gym & Fitness - UI Interactivity & Animations Script (main.js)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    
    // Navbar scroll handler
    const navbar = document.querySelector('.navbar-custom');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        // Initial call in case of page reload below top
        if (window.scrollY > 40) navbar.classList.add('scrolled');
    }
    
    // 1. Initialize AOS (Animate on Scroll)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50
        });
    }

    // 2. Initialize Vanilla Tilt JS (3D card hover tilts)
    if (typeof VanillaTilt !== 'undefined') {
        VanillaTilt.init(document.querySelectorAll('.tilt-card'), {
            max: 12,
            speed: 400,
            glare: true,
            'max-glare': 0.2,
            scale: 1.02
        });
    }

    // 3. Initialize PureCounter JS (Animated numbers statistics)
    if (typeof PureCounter !== 'undefined') {
        new PureCounter({
            selector: '.purecounter',
            delay: 10,
            time: 2000,
            once: true,
            repeat: false
        });
    }

    // 4. Initialize GLightbox (Media lightbox popup showcase)
    if (typeof GLightbox !== 'undefined') {
        GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            autoplayVideos: true
        });
    }

    // 5. Initialize Vanta.js (Net network grid background effect)
    const vantaContainer = document.getElementById('vanta-canvas');
    if (vantaContainer && typeof VANTA !== 'undefined' && typeof THREE !== 'undefined') {
        VANTA.NET({
            el: '#vanta-canvas',
            mouseControls: true,
            touchControls: true,
            gyroControls: false,
            minHeight: 200.00,
            minWidth: 200.00,
            scale: 1.00,
            scaleMobile: 1.00,
            color: 0x00f0ff,
            backgroundColor: 0x090a0f,
            points: 12.00,
            maxDistance: 22.00,
            spacing: 16.00
        });
    }

    // 6. Initialize SwiperJS Carousel Systems
    // Plans Swiper
    if (document.querySelector('.plans-swiper') && typeof Swiper !== 'undefined') {
        new Swiper('.plans-swiper', {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true
            },
            breakpoints: {
                576: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                1200: { slidesPerView: 3 }
            }
        });
    }

    // Testimonials Swiper
    if (document.querySelector('.testimonials-swiper') && typeof Swiper !== 'undefined') {
        new Swiper('.testimonials-swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false
            },
            pagination: {
                el: '.swiper-pagination-testimonials',
                clickable: true
            },
            breakpoints: {
                768: { slidesPerView: 2 }
            }
        });
    }

    // 7. Initialize GSAP (GreenSock scroll indicators / entries)
    if (typeof gsap !== 'undefined') {
        // Register ScrollTrigger if available
        if (typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
        }

        // Hero entrance staggers
        gsap.from('.hero-content h1', {
            opacity: 0,
            y: 40,
            duration: 1.2,
            ease: 'power4.out',
            delay: 0.2
        });

        gsap.from('.hero-content p', {
            opacity: 0,
            y: 20,
            duration: 1,
            ease: 'power3.out',
            delay: 0.6
        });

        gsap.from('.hero-actions', {
            opacity: 0,
            y: 20,
            duration: 1,
            ease: 'power3.out',
            delay: 0.8
        });

        // Trigger animations on stats rows
        if (document.querySelector('.stats-container')) {
            gsap.from('.stats-item', {
                scrollTrigger: {
                    trigger: '.stats-container',
                    start: 'top 80%'
                },
                opacity: 0,
                y: 30,
                duration: 0.8,
                stagger: 0.2,
                ease: 'power2.out'
            });
        }

        // Trigger staggers on glass card panels
        if (document.querySelector('.glass-trigger-row')) {
            gsap.from('.glass-trigger-row .glass-panel', {
                scrollTrigger: {
                    trigger: '.glass-trigger-row',
                    start: 'top 85%'
                },
                opacity: 0,
                y: 50,
                duration: 1,
                stagger: 0.25,
                ease: 'power3.out'
            });
        }
    }

    // 8. Custom High-Performance Scrollspy highlighting active section in navbar
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    const sections = document.querySelectorAll('section[id]');

    function updateActiveNavLink() {
        let currentSectionId = 'home';
        const scrollPosition = window.scrollY + 160; // Offset matching the fixed-top floating navbar height

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            if (scrollPosition >= sectionTop && scrollPosition < (sectionTop + sectionHeight)) {
                currentSectionId = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            const href = link.getAttribute('href');
            if (href && (href.endsWith('#' + currentSectionId) || href === '#' + currentSectionId)) {
                link.classList.add('active');
            }
        });
    }

    if (sections.length > 0 && navLinks.length > 0) {
        window.addEventListener('scroll', updateActiveNavLink);
        updateActiveNavLink(); // Run initially on page load
    }
});
