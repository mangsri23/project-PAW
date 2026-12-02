(function () {
    "use strict";

    const dashboard = document.querySelector(".admin-dashboard");
    const toggle = document.querySelector("[data-sidebar-toggle]");
    const closeButton = document.querySelector("[data-sidebar-close]");

    if (!dashboard || !toggle || !closeButton) {
        return;
    }

    function setSidebar(open) {
        dashboard.classList.toggle("sidebar-open", open);
        toggle.setAttribute("aria-expanded", String(open));
        document.body.style.overflow = open ? "hidden" : "";
    }

    toggle.addEventListener("click", function () {
        setSidebar(!dashboard.classList.contains("sidebar-open"));
    });

    closeButton.addEventListener("click", function () {
        setSidebar(false);
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            setSidebar(false);
        }
    });

    window.addEventListener("resize", function () {
        if (window.innerWidth > 1024) {
            setSidebar(false);
        }
    });
})();
