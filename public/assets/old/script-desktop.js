jQuery(document).ready(function ($) {
    /*  HEADER  */
    $(".header-menu-list  .menu-item-has-children ").prepend("<span class='has-child-icon' uk-icon='icon: triangle-down'></span>")

    $("ul.sub-menu").parent('.menu-item-has-children').mouseleave(function () {
        if ($(window).width() > 1182) {
            $(this).removeClass("active-menu");
        }
    });


    $("ul.sub-menu").parent('.menu-item-has-children').mouseenter(function () {
        if ($(window).width() > 1182) {
            $(this).addClass("active-menu");
            $(this).siblings().removeClass("active-menu");
        }
    });


    //
    $('#drop-down-btn').click(function () {
        $('.header-menu-list').slideToggle();
        $('.header-menu-list').toggleClass("show-menu");
        $('.header-menu-list ul.sub-menu').slideUp();
    });


    $(window).on('resize', function () {
        if ($(window).width() > 1182) {
            $('.header-menu-list').removeAttr('style');
            $('.header-menu-list ul').removeAttr('style');


        }
    });


    $("li.menu-item-has-children .has-child-icon").click(function () {
        if ($(window).width() < 1182) {
            $(this).parents("li.menu-item-has-children").siblings().children("ul.sub-menu").slideUp();
            $(this).siblings("ul.sub-menu").slideToggle();
        }
    });


//    POST no-disrupt-post
    $('.no-disrupt-post button').bind('click', function () {
        $(this).toggleClass('full-page-btn');
        if ($(this).hasClass('full-page-btn')) {

            $(this).attr('uk-icon', 'icon: shrink');

            $('article').removeClass(['uk-width-2-3@l', 'uk-width-3-4@xl']);
            $('.post-sidebar-col').removeClass(['uk-width-1-3@l', 'uk-width-1-4@xl']);
        } else {
            
            $(this).attr('uk-icon', 'icon: expand');

            $('article').addClass(['uk-width-2-3@l', 'uk-width-3-4@xl']);
            $('.post-sidebar-col').addClass(['uk-width-1-3@l', 'uk-width-1-4@xl']);

        }

    });

});

