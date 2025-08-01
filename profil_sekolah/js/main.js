document.addEventListener("DOMContentLoaded", () => {
    // Smooth Scroll hanya untuk anchor lokal (internal)
    const navLinks = document.querySelectorAll('a[href^="#"]');
    navLinks.forEach(link => {
        const href = link.getAttribute("href");
        if (href.length > 1 && href.startsWith("#")) {
            link.addEventListener("click", function (e) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: "smooth" });
                }
            });
        }
    });

    // Efek animasi scroll masuk (fade-in)
    const animatedItems = document.querySelectorAll(".fade-in");

    const animateOnScroll = () => {
        const windowHeight = window.innerHeight;
        animatedItems.forEach(item => {
            const position = item.getBoundingClientRect().top;
            if (position < windowHeight - 100) {
                item.classList.add("visible");
            }
        });
    };

    window.addEventListener("scroll", animateOnScroll);
    animateOnScroll();
});
