(function () {
    "use strict";

    document.documentElement.classList.add("js");

    function ready(callback) {
        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", callback);
        } else {
            callback();
        }
    }

    ready(function () {
        var form = document.getElementById("booking-form");

        if (!form) {
            return;
        }

        var steps = Array.prototype.slice.call(form.querySelectorAll("[data-step]"));
        var indicators = Array.prototype.slice.call(document.querySelectorAll("[data-step-indicator]"));
        var slotSelect = document.getElementById("disponibilidad_id");
        var preview = document.getElementById("slot-preview");
        var current = Number(form.getAttribute("data-start-step")) || 1;

        if (!steps.length) {
            return;
        }

        current = Math.min(Math.max(current, 1), steps.length);

        var valueOf = function (id) {
            var field = document.getElementById(id);
            return field ? field.value.trim() : "";
        };

        var selectedSlotText = function () {
            if (!slotSelect || !slotSelect.selectedOptions.length) {
                return "";
            }

            return slotSelect.selectedOptions[0].textContent.replace(/\s+/g, " ").trim();
        };

        var updateSummary = function () {
            var slot = selectedSlotText();
            var mapping = {
                "summary-slot": slot,
                "summary-name": valueOf("nombre_completo"),
                "summary-dni": valueOf("dni"),
                "summary-birth": valueOf("fecha_nacimiento"),
                "summary-phone": valueOf("telefono"),
                "summary-address": valueOf("direccion")
            };

            Object.keys(mapping).forEach(function (id) {
                var node = document.getElementById(id);

                if (node) {
                    node.textContent = mapping[id] || "Sin completar";
                }
            });

            if (preview) {
                preview.textContent = slot ? "Seleccionaste: " + slot : "";
                preview.hidden = slot === "";
            }
        };

        var showStep = function (step, focus) {
            current = step;

            steps.forEach(function (fieldset) {
                fieldset.classList.toggle("is-active", Number(fieldset.getAttribute("data-step")) === current);
            });

            indicators.forEach(function (indicator) {
                var number = Number(indicator.getAttribute("data-step-indicator"));
                indicator.classList.toggle("is-active", number === current);
                indicator.classList.toggle("is-complete", number < current);

                if (number === current) {
                    indicator.setAttribute("aria-current", "step");
                } else {
                    indicator.removeAttribute("aria-current");
                }
            });

            updateSummary();

            if (focus) {
                var active = steps[current - 1];
                var first = active.querySelector("select, input:not([type=hidden]), button");

                if (first) {
                    first.focus();
                }
            }
        };

        var validateStep = function (step) {
            var fields = step.querySelectorAll("input, select, textarea");

            for (var i = 0; i < fields.length; i++) {
                var field = fields[i];

                if (field.disabled || field.type === "hidden") {
                    continue;
                }

                if (!field.checkValidity()) {
                    field.reportValidity();
                    return false;
                }
            }

            return true;
        };

        form.querySelectorAll("[data-step-next]").forEach(function (button) {
            button.addEventListener("click", function () {
                if (!validateStep(steps[current - 1])) {
                    return;
                }

                showStep(Math.min(current + 1, steps.length), true);
            });
        });

        form.querySelectorAll("[data-step-prev]").forEach(function (button) {
            button.addEventListener("click", function () {
                showStep(Math.max(current - 1, 1), true);
            });
        });

        if (slotSelect) {
            slotSelect.addEventListener("change", updateSummary);
        }

        form.addEventListener("submit", function (event) {
            if (current !== steps.length) {
                event.preventDefault();
                showStep(Math.min(current + 1, steps.length), true);
                return;
            }

            updateSummary();

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });

        showStep(current, false);
    });
})();
