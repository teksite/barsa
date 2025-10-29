
// Check if a Swiper container exists
if (document.querySelector('.swiper')) {
    // Dynamically import Swiper and its modules
    import('swiper').then(({default: Swiper}) => {
        import('swiper/modules').then(({Autoplay, Navigation}) => {
            // Import Swiper CSS dynamically
            Promise.all([
                import('swiper/css'),
                import('swiper/css/navigation'),
                import('swiper/css/pagination')
            ]).then(() => {
                // Initialize homepage slider
                new Swiper("#homepageSlider", {
                    modules: [Navigation, Autoplay],
                    slidesPerView: 1,
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                });

                // Initialize homepage customers slider
                new Swiper("#homepageCustomers", {
                    modules: [Autoplay],
                    slidesPerView: 4,
                    loop: true,
                    autoplay: {
                        delay: 1000,
                        disableOnInteraction: false,
                    },
                });

                new Swiper("#customersSoftware", {
                    modules: [Autoplay],
                    slidesPerView: 4,
                    direction: 'horizontal',
                    loop: true,
                    autoplay:
                        {
                            delay: 3000,
                        },
                    freeMode: true,
                });

            });
        });
    }).catch(error => console.error('Error loading Swiper:', error));
}
