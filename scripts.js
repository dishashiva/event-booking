// scripts.js

$(document).ready(function () {
    // Smooth scroll to events section
    $(".scroll-to-events").on("click", function (e) {
        e.preventDefault();
        const target = $("#events");
        if (target.length) {
            $("html, body").animate(
                {
                    scrollTop: target.offset().top - 70
                },
                600
            );
        }
    });

    // Subtle hover scale on event cards
    $(".events-grid").on("mouseenter", ".event-card", function () {
        $(this).stop().animate({ marginTop: "-4px" }, 150);
    });

    $(".events-grid").on("mouseleave", ".event-card", function () {
        $(this).stop().animate({ marginTop: "0px" }, 150);
    });
});
