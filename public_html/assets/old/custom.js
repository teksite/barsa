jQuery(document).ready(function ($) {

    $('.showToggle').bind('click', function (event) {
        event.preventDefault();
        let element = $(this).attr('aria-controls');
        $(element).toggle();
        $(this).toggleClass('show-state');
        if ($(this).hasClass('show-state')) {
            $(this).text('نمایش لیست برخی از مشتری های برسا')
        } else {
            $(this).text('مخفی کردن لیست');

        }
    });

    //
    $("#seminarVideoBtn").bind('click', function (event) {

        if ($("#seminarVideo").get(0).paused) {
            $("#seminarVideo").trigger('play');
            $(this).addClass("videoIsPlayed");
            $(this).html("<i class='icofont-pause icofont-3x'></i>")
        } else {
            $("#seminarVideo").trigger('pause');
            $(this).removeClass("videoIsPlayed")
            $(this).html("<i class='icofont-play-alt-1 icofont-3x'></i>")

        }
    });
    $("#seminarVideo").on('ended', function (event) {
        $(this)[0].load();
        $("#seminarVideoBtn").html("<i class='icofont-play-alt-1 icofont-3x'></i>");
        $('#seminarVideoBtn').removeClass("videoIsPlayed")

    });

    /**/



    /* VIDEO BANNER */
    $(".play_video_banner_btn").on("click", function () {
        $(".video-banner-hide-sec").css({"opacity": "1", "display": "block"});
        $(".video-banner-visible-sec").css({"opacity": "0", "display": "none"});
        $(".video-banner-sec").find(".video-sec video").remove();

        $(this).parents(".video-banner-sec").children(".video-banner-hide-sec").css({
            "opacity": "0",
            "display": "none"
        });
        $(this).parents(".video-banner-sec").children(".video-banner-visible-sec").css({
            "opacity": "1",
            "display": "block"
        });
        $(this).parents(".video-banner-sec").find(".video-sec").prepend("<video loop muted controls playsinline autoplay class='videoIntroLand'><source src=" + $(this).attr('videosrc') + " type='video/mp4'></video>");


    })
    $(".close_video_banner_btn").on("click", function () {
        $(this).parents(".video-banner-sec").children(".video-banner-hide-sec").css({
            "opacity": "1",
            "display": "block"
        });
        $(this).parents(".video-banner-sec").children(".video-banner-visible-sec").css({
            "opacity": "0",
            "display": "none"
        });
        $(this).parents(".video-banner-sec").find(".video-sec video").remove()
    })


//
    if ($('.counter-item').length) {
        var a = 0;
        $(window).scroll(function () {
            var oTop = $(".counter-item").offset().top - window.innerHeight;
            if (a == 0 && $(window).scrollTop() >= oTop) {
                $(".counter").each(function () {
                    var $this = $(this),
                        countTo = $this.attr("data-number");
                    $({
                        countNum: $this.text()
                    }).animate(
                        {
                            countNum: countTo
                        },

                        {
                            duration: 3000,
                            easing: "swing",
                            step: function () {
                                //$this.text(Math.ceil(this.countNum));
                                $this.text(
                                    Math.ceil(this.countNum).toLocaleString("en")
                                );
                            },
                            complete: function () {
                                $this.text(
                                    Math.ceil(this.countNum).toLocaleString("en")
                                );
                                //alert('finished');
                            }
                        }
                    );
                });
                a = 1;
            }
        });
    }


});


