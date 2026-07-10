/* ==========================================
   FEATURED PRODUCTS SLIDER
========================================== */

new Swiper(".featuredSwiper", {

    loop: true,

    spaceBetween: 30,

    autoplay: {
        delay: 3500,
        disableOnInteraction: false
    },

    breakpoints: {

        0: {
            slidesPerView: 1
        },

        768: {
            slidesPerView: 2
        },

        1200: {
            slidesPerView: 3
        }

    }

});



/* ==========================================
   TESTIMONIAL SLIDER
========================================== */

new Swiper(".testimonialSwiper", {

    loop: true,

    autoplay: {
        delay: 4000,
        disableOnInteraction: false
    },

    spaceBetween: 30,

    breakpoints: {

        0: {
            slidesPerView: 1
        },

        768: {
            slidesPerView: 2
        },

        1200: {
            slidesPerView: 3
        }

    }

});