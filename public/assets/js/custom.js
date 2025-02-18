
$( document ).ready(function() {
    //Menu toggle
    let menuIcon = document.querySelector(".menu-icon");
    let sidebar = document.querySelector(".sidebar");
    let overlay = document.querySelector(".sidebar-overlay");
    let body = document.querySelector("body");

    function menuAnim() {
        menuIcon.classList.toggle("active");
        overlay.classList.toggle("active");
    }

    function sidebarToggle() {
        sidebar.classList.toggle("active");
        body.classList.toggle("hide_body");
    }

    function closeSidebar() {
        sidebar.classList.remove("active");
        menuIcon.classList.remove("active");
        overlay.classList.remove("active");
        body.classList.remove("hide_body");
    }

    menuIcon.addEventListener("click", menuAnim);
    menuIcon.addEventListener("click", sidebarToggle);
    overlay.addEventListener("click", closeSidebar);

    //For tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    $(".tags-cont").slideUp();
    $(".tags-verticals").click(function() {
        $(".tags-cont").slideToggle();
    });

});