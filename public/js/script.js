function showMessage() {
    alert("Welcome to Laravel Home Page!");
}
// for home page
window.addEventListener("scroll", function () {
    let header = document.querySelector(".anime-header");

    if (window.scrollY > 80) {
        header.classList.add("scrolled");
    } else {
        header.classList.remove("scrolled");
    }
});
// for about page
window.addEventListener("scroll", function(){

    let cards = document.querySelectorAll(".card-box");

    cards.forEach(card => {
        let position = card.getBoundingClientRect().top;

        if(position < window.innerHeight - 100){
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }
    });

});




// ===== SCROLL REVEAL ANIMATION =====
function revealOnScroll() {
    // Animate section titles
    document.querySelectorAll('.section-title').forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight - 80) {
            el.classList.add('visible');
        }
    });

    // Animate cards with stagger delay
    document.querySelectorAll('.card-box').forEach((card, index) => {
        if (card.getBoundingClientRect().top < window.innerHeight - 100) {
            setTimeout(() => {
                card.classList.add('visible');
            }, index * 150); // each card appears 150ms after previous
        }
    });

    // Animate about image
    document.querySelectorAll('.img-fluid.rounded-4').forEach(img => {
        if (img.getBoundingClientRect().top < window.innerHeight - 100) {
            img.classList.add('visible');
        }
    });
}

// Run on scroll and on page load
window.addEventListener('scroll', revealOnScroll);
window.addEventListener('load', revealOnScroll);





/* ================================================
   timeline.js  —  public/js/timeline.js
   ================================================ */

document.addEventListener('DOMContentLoaded', () => {

    // ── 1. Scroll Reveal via IntersectionObserver ─────────────────
    const items = document.querySelectorAll('.timeline-item');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                revealObserver.unobserve(entry.target); // reveal once
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -60px 0px'
    });

    items.forEach(item => revealObserver.observe(item));


    // ── 2. Section-wide parallax on mouse move ────────────────────
    const section = document.querySelector('.timeline-section');

    if (section) {
        section.addEventListener('mousemove', (e) => {
            const rect = section.getBoundingClientRect();
            const cx   = (e.clientX - rect.left)  / rect.width  - 0.5; // -0.5 → 0.5
            const cy   = (e.clientY - rect.top)   / rect.height - 0.5;
            const depth = 6; // max px shift

            document.querySelectorAll('.timeline-img').forEach(img => {
                img.style.transform = `scale(1.08) translate(${cx * depth}px, ${cy * depth}px)`;
            });
        });

        section.addEventListener('mouseleave', () => {
            document.querySelectorAll('.timeline-img').forEach(img => {
                img.style.transform = ''; // reset to CSS default
            });
        });
    }


    // ── 3. 3D Tilt on individual image cards ─────────────────────
    document.querySelectorAll('.timeline-image-wrap').forEach(card => {

        card.addEventListener('mouseenter', () => {
            card.style.transition = 'transform 0.15s ease';
        });

        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x    = (e.clientX - rect.left) / rect.width  - 0.5;
            const y    = (e.clientY - rect.top)  / rect.height - 0.5;

            card.style.transform = `perspective(800px) rotateY(${x * 6}deg) rotateX(${-y * 6}deg)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transition = 'transform 0.6s cubic-bezier(0.76, 0, 0.24, 1)';
            card.style.transform  = 'perspective(800px) rotateY(0deg) rotateX(0deg)';
        });
    });

});