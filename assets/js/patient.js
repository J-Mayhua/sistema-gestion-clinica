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
        var grid = document.getElementById("schedule-grid");

        if (!grid) {
            return;
        }

        var chips = document.querySelectorAll("[data-specialty-filter]");
        var cards = Array.prototype.slice.call(grid.querySelectorAll("[data-specialty]"));
        var empty = document.getElementById("filter-empty");
        var count = document.getElementById("schedule-count");

        if (!chips.length || !cards.length) {
            return;
        }

        var applyFilter = function (value) {
            var visible = 0;

            cards.forEach(function (card) {
                var show = value === "all" || card.getAttribute("data-specialty") === value;
                card.hidden = !show;

                if (show) {
                    visible++;
                }
            });

            chips.forEach(function (chip) {
                var active = chip.getAttribute("data-specialty-filter") === value;
                chip.classList.toggle("is-active", active);
                chip.setAttribute("aria-pressed", active ? "true" : "false");
            });

            if (empty) {
                empty.hidden = visible !== 0;
            }

            if (count) {
                count.textContent = visible + (visible === 1 ? " horario" : " horarios");
            }
        };

        chips.forEach(function (chip) {
            chip.addEventListener("click", function () {
                applyFilter(chip.getAttribute("data-specialty-filter"));
            });
        });

        applyFilter("all");
    });
})();
