document.addEventListener("DOMContentLoaded", function () {

    const toggleBtn = document.getElementById("sidebarToggle");

    if (!toggleBtn) {
        console.log("Toggle button not found");
        return;
    }

    toggleBtn.addEventListener("click", function () {
        document.body.classList.toggle("sidebar-collapsed");
    });

    // submenu toggle
    document.querySelectorAll(".has-submenu > a").forEach(item => {
        item.addEventListener("click", function (e) {
            e.preventDefault();
            this.parentElement.classList.toggle("open");
        });
    });

});
