(function () {
    "use strict";

    function ready(callback) {
        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", callback);
        } else {
            callback();
        }
    }

    ready(function () {
        var root = document.querySelector("[data-carousel]");

        if (!root) {
            return;
        }

        var track = root.querySelector("[data-carousel-track]");
        var prev = root.querySelector("[data-carousel-prev]");
        var next = root.querySelector("[data-carousel-next]");
        var reduce = window.matchMedia("(prefers-reduced-motion: reduce)");

        if (!track || !prev || !next) {
            return;
        }

        var update = function () {
            prev.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
        };

        var move = function (direction) {
            var card = track.querySelector(".treatment-card");
            var gap = 16;
            var step = card ? card.getBoundingClientRect().width + gap : track.clientWidth;

            track.scrollBy({
                left: direction * step,
                behavior: reduce.matches ? "auto" : "smooth"
            });
        };

        prev.addEventListener("click", function () {
            move(-1);
        });

        next.addEventListener("click", function () {
            move(1);
        });

        track.addEventListener("keydown", function (event) {
            if (event.key === "ArrowRight") {
                event.preventDefault();
                move(1);
            } else if (event.key === "ArrowLeft") {
                event.preventDefault();
                move(-1);
            }
        });

        track.addEventListener("scroll", update, { passive: true });
        window.addEventListener("resize", update, { passive: true });

        update();
    });
})();
