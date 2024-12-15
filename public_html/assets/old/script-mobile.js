jQuery(document).ready(function ($) {
    $(".site-menu-mobile-container li ul").prepend("<li class='menu-back'><span uk-icon='icon:forward'></span> برگشت </li>");
    $("ul.sub-menu").parents("li").addClass('parent-menu');
    $(".site-menu-mobile-container li").click(function () {
        $(this).children("ul").addClass("submenuActive");

    });
    $(".menu-back").click(function (e) {
        e.stopPropagation();
        $(this).parent("ul").removeClass("submenuActive");
    });
    $('.side-menu-column').click(function(e){
        e.stopPropagation(); // Prevent bubbling
    });
    $(document).click(function() {
        $(".site-menu-mobile-container ul.submenuActive").removeClass("submenuActive");
    });
})
