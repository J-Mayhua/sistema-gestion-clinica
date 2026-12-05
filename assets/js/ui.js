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
        var year = document.getElementById("current-year");
        if (year) {
            year.textContent = String(new Date().getFullYear());
        }

        var navToggle = document.querySelector(".nav-toggle");
        var nav = document.getElementById("primary-nav");

        if (navToggle && nav) {
            var closeNav = function () {
                nav.classList.remove("is-open");
                navToggle.setAttribute("aria-expanded", "false");
                navToggle.setAttribute("aria-label", "Abrir menú");
            };

            navToggle.addEventListener("click", function () {
                var open = nav.classList.toggle("is-open");
                navToggle.setAttribute("aria-expanded", open ? "true" : "false");
                navToggle.setAttribute("aria-label", open ? "Cerrar menú" : "Abrir menú");
            });

            nav.addEventListener("click", function (event) {
                if (event.target.closest("a")) {
                    closeNav();
                }
            });

            document.addEventListener("click", function (event) {
                if (!nav.contains(event.target) && !navToggle.contains(event.target)) {
                    closeNav();
                }
            });

            document.addEventListener("keydown", function (event) {
                if (event.key === "Escape") {
                    closeNav();
                }
            });
        }

        var userMenu = document.querySelector("[data-user-menu]");

        if (userMenu) {
            var userToggle = userMenu.querySelector(".user-menu-toggle");
            var closeUserMenu = function () {
                userMenu.classList.remove("is-open");
                if (userToggle) {
                    userToggle.setAttribute("aria-expanded", "false");
                }
            };

            if (userToggle) {
                userToggle.addEventListener("click", function (event) {
                    event.stopPropagation();
                    var open = userMenu.classList.toggle("is-open");
                    userToggle.setAttribute("aria-expanded", open ? "true" : "false");
                });
            }

            document.addEventListener("click", function (event) {
                if (!userMenu.contains(event.target)) {
                    closeUserMenu();
                }
            });

            document.addEventListener("keydown", function (event) {
                if (event.key === "Escape") {
                    closeUserMenu();
                }
            });
        }

        var dialog = document.getElementById("confirm-dialog");
        var pendingForm = null;

        if (dialog && typeof dialog.showModal === "function") {
            var message = dialog.querySelector("[data-confirm-message]");
            var accept = dialog.querySelector("[data-modal-confirm]");
            var cancel = dialog.querySelector("[data-modal-cancel]");

            var closeDialog = function () {
                pendingForm = null;
                if (dialog.open) {
                    dialog.close();
                }
            };

            document.addEventListener("submit", function (event) {
                var form = event.target;

                if (!form.matches("form[data-confirm]") || form.dataset.confirmed === "true") {
                    return;
                }

                event.preventDefault();
                pendingForm = form;

                if (message) {
                    message.textContent = form.dataset.confirm || "¿Confirmas esta acción?";
                }

                if (accept) {
                    accept.textContent = form.dataset.confirmLabel || "Sí, continuar";
                }

                dialog.showModal();

                if (cancel) {
                    cancel.focus();
                }
            });

            if (cancel) {
                cancel.addEventListener("click", closeDialog);
            }

            if (accept) {
                accept.addEventListener("click", function () {
                    if (!pendingForm) {
                        closeDialog();
                        return;
                    }

                    var form = pendingForm;
                    form.dataset.confirmed = "true";
                    closeDialog();
                    form.requestSubmit();
                });
            }

            dialog.addEventListener("click", function (event) {
                if (event.target === dialog) {
                    closeDialog();
                }
            });

            dialog.addEventListener("cancel", function (event) {
                event.preventDefault();
                closeDialog();
            });
        } else {
            document.addEventListener("submit", function (event) {
                var form = event.target;

                if (form.matches("form[data-confirm]") && form.dataset.confirmed !== "true") {
                    if (!window.confirm(form.dataset.confirm || "¿Confirmas esta acción?")) {
                        event.preventDefault();
                    } else {
                        form.dataset.confirmed = "true";
                    }
                }
            });
        }

        var tabs = document.querySelectorAll("[data-auth-tab]");
        var panels = document.querySelectorAll("[data-auth-panel]");

        if (tabs.length && panels.length) {
            var activateTab = function (name, focusPanel) {
                tabs.forEach(function (tab) {
                    var selected = tab.getAttribute("data-auth-tab") === name;
                    tab.setAttribute("aria-selected", selected ? "true" : "false");
                    tab.tabIndex = selected ? 0 : -1;
                    tab.classList.toggle("is-active", selected);
                });

                panels.forEach(function (panel) {
                    var selected = panel.getAttribute("data-auth-panel") === name;
                    panel.hidden = !selected;
                    panel.classList.toggle("is-active", selected);

                    if (selected && focusPanel) {
                        var firstInput = panel.querySelector("input, select, textarea, button");
                        if (firstInput) {
                            firstInput.focus();
                        }
                    }
                });
            };

            tabs.forEach(function (tab) {
                tab.addEventListener("click", function () {
                    activateTab(tab.getAttribute("data-auth-tab"), false);
                });

                tab.addEventListener("keydown", function (event) {
                    var index = Array.prototype.indexOf.call(tabs, tab);
                    var next = null;

                    if (event.key === "ArrowRight" || event.key === "ArrowDown") {
                        next = tabs[(index + 1) % tabs.length];
                    } else if (event.key === "ArrowLeft" || event.key === "ArrowUp") {
                        next = tabs[(index - 1 + tabs.length) % tabs.length];
                    } else if (event.key === "Home") {
                        next = tabs[0];
                    } else if (event.key === "End") {
                        next = tabs[tabs.length - 1];
                    }

                    if (next) {
                        event.preventDefault();
                        next.focus();
                        activateTab(next.getAttribute("data-auth-tab"), false);
                    }
                });
            });

            var activeTab = document.querySelector("[data-auth-tab].is-active") || tabs[0];
            activateTab(activeTab.getAttribute("data-auth-tab"), false);

            document.querySelectorAll("[data-auth-switch]").forEach(function (button) {
                button.addEventListener("click", function () {
                    var name = button.getAttribute("data-auth-switch");
                    var target = document.querySelector('[data-auth-tab="' + name + '"]');

                    if (target) {
                        activateTab(name, true);
                        target.focus();
                    }
                });
            });
        }

        document.querySelectorAll("[data-toggle-password]").forEach(function (button) {
            button.addEventListener("click", function () {
                var targetId = button.getAttribute("data-toggle-password");
                var input = document.getElementById(targetId);

                if (!input) {
                    return;
                }

                var show = input.type === "password";
                input.type = show ? "text" : "password";
                button.setAttribute("aria-pressed", show ? "true" : "false");
                button.setAttribute("aria-label", show ? "Ocultar contraseña" : "Mostrar contraseña");
            });
        });

        document.querySelectorAll("[data-autohide]").forEach(function (alert) {
            window.setTimeout(function () {
                alert.classList.add("is-hiding");
                window.setTimeout(function () {
                    alert.remove();
                }, 250);
            }, Number(alert.getAttribute("data-autohide")) || 6000);
        });
    });
})();
