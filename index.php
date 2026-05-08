<?php
/* DATABASE CONNECTION Dummy*/
$connData = mysqli_connect(
    "localhost",
    "root",      // database username
    "",         // database password
    "u1576094_cng"       // database name
);
?>

<!DOCTYPE html>
<html lang="en" class="has-custom-pointer">
<head>
<meta name="viewport" content="width=device-width,initial-scale=1" />
<link rel="icon" href="./assets/images/favIcon.png">
<link rel="apple-touch-icon" href="./assets/images/favIcon.png">
<title>AI-Xperience Summit</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet" href="https://orlinkzz.github.io/fontawesome-pro-v6.7.0/css/all.css">
<link href="./assets/css/root.css" rel="stylesheet">
<link href="./assets/css/spacing-helper.css" rel="stylesheet">
<!-- FontAwesome -->
<!-- Particle.js -->
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<!-- SWIPER JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- SWIPER CSS -->
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<!-- SECTION PROGRAM -->
<!-- SWIPER CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<style>
html, body {
    height: 100%;
    margin: 0;
}

/* ================= HEADER ================= */
.particle-header {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    background: var(--navy-gradient-deep)
}

/* PARALLAX BACKGROUND */
.parallax-bg {
    position: absolute;
    top: -10%;
    left: -10%;
    width: 120%;
    height: 120%;
    background: var(--navy-gradient-deep);
    z-index: 0;
    transform: translate3d(0,0,0);
}

/* PARTICLES */
#particles-js {
    position: absolute;
    width: 100%;
    height: 100%;
    z-index: 1;
}

/* OVERLAY */
.particle-header::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(10,26,43,0.3), rgba(10,26,43,0.85));
    z-index: 2;
}

/* CONTENT */
.header-content {
    position: relative;
    z-index: 3;
    padding: 20px 0 60px;
}

/* TEXT STYLE */
.logo-text {
    font-weight: 800;
    font-size: 1.8rem;
    color: white;
}
.logo-text span {
    color: #FFD966;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.4rem 1.1rem;
    border: 1px solid rgba(201, 169, 110, 0.25);
    border-radius: 2px;
    font-size: var(--fs-082);
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 2.5rem;
    background: rgba(28, 43, 86, 0.4);
    backdrop-filter: blur(12px);
    opacity: 1;
    transform: translateY(30px);
    animation: heroFadeUp 0.9s 1.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.hero-title {
    font-family: var(--font-display);
    font-size: var(--fs-fluid-hero-home);
    font-weight: 300;
    line-height: 1.05;
    color: var(--cream);
    margin-bottom: 1.8rem;
}

.hero-desc {
    font-size: var(--fs-105);
    line-height: 1.8;
    color: rgba(189, 178, 162, 0.7);
    max-width: 460px;
    margin-bottom: 2.8rem;
}

@media(max-width:768px){
    .hero-title { font-size: 2.2rem; }
}
.text-italic{
    font-style: italic !important;
}
</style>
</head>

<body>

<?php
    include "./core/inti/header.php";

    // SAFE GET PARAMETER
    $page   = $_GET['page'] ?? 'home';
    $action = $_GET['action'] ?? null;

    // SIMPLE ROUTER
    if($page == "" || $page == "home"){
        include "./core/page/home.php";
    }
    else if($action == ""){
        include "./core/page/$page.php";
    } else {
        include "./core/page/$page-$action.php";
    }

    include "./core/inti/footer.php";
?>


<script>
function initParticles() {
    const el = document.getElementById("particles-js");

    if (!el || typeof particlesJS === "undefined") return;

    particlesJS("particles-js", {
        particles: {
            number: {
                value: 80,
                density: { enable: true, value_area: 800 }
            },
            color: {
                value: ["#FFD966", "#FFB347", "#FFFFFF", "#6AB0DE", "#FFA07A"]
            },
            shape: { type: "circle" },
            opacity: {
                value: 0.7,
                random: true
            },
            size: {
                value: 2,
                random: true
            },
            line_linked: {
                enable: true,
                distance: 140,
                color: "#c9a96e",
                opacity: 0.2,
                width: 1
            },
            move: {
                enable: true,
                speed: 1,
                random: true,
                out_mode: "out"
            }
        },
        interactivity: {
            events: {
                onhover: { enable: false },
                onclick: { enable: false }
            }
        },
        retina_detect: true
    });
}

document.addEventListener("DOMContentLoaded", initParticles);
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {

    /* ================= ELEMENTS ================= */
    const nav = document.querySelector('.nav-wrapper');
    const links = document.querySelectorAll('.nav-menu a');
    const sections = document.querySelectorAll('section');

    const toggle = document.querySelector('.menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');

    const parallaxBg = document.querySelector('.parallax-bg');
    const counters = document.querySelectorAll('.counting');

    /* ================= OVERLAY ================= */
    const overlay = document.createElement('div');
    overlay.className = 'mobile-overlay';
    document.body.appendChild(overlay);

    /* ================= STATE ================= */
    let ticking = false;
    let lastScroll = 0;

    /* ================= CLOSE MENU ================= */
    const closeMenu = () => {
        mobileMenu?.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    };

    const openMenu = () => {
        mobileMenu?.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    /* ================= NAV SCROLL ================= */
    function handleScroll() {
        const scrollY = window.scrollY;

        nav?.classList.toggle('nav-scrolled', scrollY > 20);

        /* ACTIVE MENU */
        sections.forEach(sec => {
            const id = sec.id;
            if (!id) return;

            const top = sec.offsetTop - 120;
            const bottom = top + sec.offsetHeight;

            if (scrollY >= top && scrollY < bottom) {
                links.forEach(a => a.classList.remove('active'));

                document
                    .querySelector(`.nav-menu a[href="#${id}"]`)
                    ?.classList.add('active');
            }
        });

        lastScroll = scrollY;
    }

    /* ================= COUNTER ================= */
    function runCounter(counter) {
        const target = +counter.dataset.number;
        const suffix = counter.dataset.suffix || '';

        let count = 0;
        const speed = target / 100;

        const update = () => {
            count += speed;

            if (count < target) {
                counter.innerText = Math.floor(count) + suffix;
                requestAnimationFrame(update);
            } else {
                counter.innerText = target + suffix;
            }
        };

        update();
    }

    const counterObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                runCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(c => counterObserver.observe(c));

    /* ================= PARALLAX ================= */
    function updateParallax() {
        const scrollY = window.scrollY;

        if (parallaxBg) {
            parallaxBg.style.transform = `translateY(${scrollY * 0.2}px)`;
        }

        ticking = false;
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(updateParallax);
            requestAnimationFrame(handleScroll);
            ticking = true;
        }
    });

    /* ================= MOUSE PARALLAX ================= */
    document.addEventListener('mousemove', (e) => {
        if (!parallaxBg) return;

        const x = (e.clientX / window.innerWidth - 0.5) * 15;
        const y = (e.clientY / window.innerHeight - 0.5) * 15;

        parallaxBg.style.transform = `translate(${x}px, ${y}px)`;
    });

    /* ================= MOBILE MENU ================= */
    toggle?.addEventListener('click', openMenu);
    overlay.addEventListener('click', closeMenu);

    /* ================= CLONE MENU ================= */
    function cloneMenu() {
        const desktopMenu = document.querySelector('.nav-menu');
        if (!desktopMenu || !mobileMenu) return;

        const clone = desktopMenu.cloneNode(true);
        clone.classList.remove('d-none', 'd-lg-flex', 'nav-menu');

        mobileMenu.innerHTML = '';

        // WRAPPER FLEX ROW (header mobile menu)
        const topBar = document.createElement('div');
        topBar.className = 'mobile-menu-top d-flex justify-content-between align-items-center';

        // CLOSE BUTTON
        const closeBtn = document.createElement('button');
        closeBtn.className = 'mobile-menu-close';
        closeBtn.innerHTML = '&times;';
        closeBtn.addEventListener('click', closeMenu);

        topBar.appendChild(closeBtn);

        // APPEND
        mobileMenu.appendChild(topBar);
        mobileMenu.appendChild(clone);

        // link behavior
        mobileMenu.querySelectorAll('a').forEach(a => {
            a.classList.remove('nav-link');
            a.addEventListener('click', closeMenu);
        });
    }

    cloneMenu();

});
</script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>

<!-- CURSOR -->
<div class="cursor-dot"></div>
<div class="cursor-ring"></div>
<script>
    const dot = document.querySelector('.cursor-dot');
    const ring = document.querySelector('.cursor-ring');

    // target interaktif// target interaktif
    const cursorLinks = document.querySelectorAll('a, button, img, .custom-hover, .visual-card, .cursor-hover');
    
    let mouseX = 0;
    let mouseY = 0;
    let ringX = 0;
    let ringY = 0;

    // show cursor
    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;

        dot.style.opacity = 1;
        ring.style.opacity = 1;

        dot.style.transform = `translate(${mouseX}px, ${mouseY}px)`;
    });

    // smooth follow (ring agak delay biar premium)
    function animate() {
        ringX += (mouseX - ringX) * 0.15;
        ringY += (mouseY - ringY) * 0.15;

        ring.style.transform = `translate(${ringX}px, ${ringY}px) translate(calc(-50% + 3px), calc(-50% + 3px))`;

        requestAnimationFrame(animate);
    }

    cursorLinks.forEach(el => {
        el.addEventListener('mouseenter', () => {
            ring.classList.add('hover');
        });
        el.addEventListener('mouseleave', () => {
            ring.classList.remove('hover');
        });
    });

    animate();
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {

    const nav = document.querySelector('.nav-wrapper');
    const sections = document.querySelectorAll('section');
    const toggle = document.querySelector('.menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');

    let lastScroll = 0;

    const logo = document.getElementById('navLogo');

    /* ================= NAV SCROLL ================= */
    window.addEventListener('scroll', () => {
        const current = window.scrollY;

        // background
        nav.classList.toggle('nav-scrolled', current > 50);

        // hide/show
        // if (current > lastScroll && current > 100) {
        //     nav.classList.add('nav-hidden');
        // } else {
        //     nav.classList.remove('nav-hidden');
        // }

        if (current > 50) {
            logo.src = logo.dataset.scrolled;
            logo.style.filter = "none"; // reset filter
        } else {
            logo.src = logo.dataset.default;
            logo.style.filter = "brightness(0) saturate(100%) invert(94%) sepia(9%) saturate(591%) hue-rotate(352deg) brightness(96%) contrast(93%)";
        }

        lastScroll = current;

        // active link
        sections.forEach(sec => {
            const top = sec.offsetTop - 120;
            const bottom = top + sec.offsetHeight;
            const id = sec.id;

            if (current >= top && current < bottom) {
                document.querySelectorAll('.nav-menu a')
                    .forEach(a => a.classList.remove('active'));

                document.querySelector(`.nav-menu a[href="#${id}"]`)
                    ?.classList.add('active');
            }
        });
    });
});
</script>
<script>
const swiper = new Swiper(".programSwiper", {
    slidesPerView: 3,
    spaceBetween: 24,
    loop: true,

    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },

    navigation: {
        nextEl: ".program-next",
        prevEl: ".program-prev",
    },

    breakpoints: {
        0: {
            slidesPerView: 1,
        },
        768: {
            slidesPerView: 2,
        },
        1200: {
            slidesPerView: 3,
        }
    }
});

const speakerSwiper = new Swiper(".speakerSwiper", {
    slidesPerView: 4,
    spaceBetween: 24,
    loop: true,
    speed: 800,

    navigation: {
        nextEl: ".speaker-next",
        prevEl: ".speaker-prev",
    },

    breakpoints: {
        0: {
            slidesPerView: 1.2,
            spaceBetween: 16,
        },

        576: {
            slidesPerView: 2,
            spaceBetween: 20,
        },

        992: {
            slidesPerView: 3,
            spaceBetween: 24,
        },

        1200: {
            slidesPerView: 4,
            spaceBetween: 24,
        }
    }
});

const participantSwiper = new Swiper(".participantSwiper", {

    slidesPerView: 4,
    spaceBetween: 24,
    loop: true,
    speed: 900,

    navigation: {
        nextEl: ".participant-next",
        prevEl: ".participant-prev",
    },

    autoplay: {
        delay: 3500,
        disableOnInteraction: false,
    },

    breakpoints: {

        0: {
            slidesPerView: 1.2,
            spaceBetween: 16,
        },

        576: {
            slidesPerView: 2,
            spaceBetween: 18,
        },

        992: {
            slidesPerView: 3,
            spaceBetween: 22,
        },

        1200: {
            slidesPerView: 4,
            spaceBetween: 24,
        }
    }
});
</script>
</body>
</html>