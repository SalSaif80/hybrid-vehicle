const lightbox = GLightbox({
    selector: ".glightbox",
    loop: true,
    autoplayVideos: false, // Disable autoplay; videos will start when clicked
    touchNavigation: true,
    closeOnOutsideClick: true,
    plyr: {
        css: "https://cdn.plyr.io/3.6.8/plyr.css",
        js: "https://cdn.plyr.io/3.6.8/plyr.js",
    },
});
