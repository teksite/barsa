jQuery(document).ready(function ($) {

    // form ajax //
    $('form[name="tkform').on('submit', function () {
        let form_data = $(this).serializeArray();
        $('#msg_res').html("<span uk-spinner></span> <span>لطفا کمی صبر کنید ...</span>");
        jQuery.ajax({
            url: '/wp-admin/admin-ajax.php', // Here goes our WordPress AJAX endpoint.
            type: 'post',
            datatype: 'json',
            data: form_data,
            success: function (response) {
                // You can craft something here to handle the message return
                $('#msg_res').html(response["msg_resposne"]);
                // $('form[name="contact-me"] input:not([type=hidden])');
            },
            error: function (err) {
                // You can craft something here to handle an error if something goes wrong when doing the AJAX request.
                $('#msg_res').html("<p style='color:#8b0000'>در ارسال درخواست شما مشکلی پیش آمده است لطفا دوباره تلاش کنید یا با تیم پشتیبانی ما تماس بگیرید. </p>");

            }
        });
        // This return prevents the submit event to refresh the page.
        return false;
    });


//    Toogle show
    function toggleShow(id) {
        $('#' + "'" + id + "'").toggle();
    }

//show more list

    $('ul.list-feature.more-list').each(function () {
        var LiN = $(this).find('li').length;
        if (LiN > 5) {
            $('li', this).eq(5).nextAll().addClass('display-none');
            $(this).after(`<a class="show_button_list">نمایش همه لیست </a>`);
        }
    });
    $('.show_button_list').on('click', function (e) {
        e.preventDefault();
        if ($(this).hasClass('active-btn')) {
            $(this).text('نمایش همه لیست').removeClass('active-btn');
        } else {
            $(this).text('مخفی کردن').addClass('active-btn');
        }
        $(this).siblings('ul').children('li:gt(5)').toggleClass('display-none');
    });

    //UNIQUE CODE GFORM
    $('#gform_5 #input_5_8').on('focusout', function () {
        let gCode = $(this).val();

        jQuery.ajax({
            url: 'https://barsasoft.com/wp-admin/admin-ajax.php', // Here goes our WordPress AJAX endpoint.
            type: 'post',
            datatype: 'json',
            data: {gCode: gCode, action: "my_operator"},
            success: function (response) {
                // You can craft something here to handle the message return
                if (response["msg_resposne"] == "true") {


                    $('#gform_5 #gform_submit_button_5').css({'display': 'none'})
                    $('#gform_5 #res-msg').text("کد معرفی شما قبلا استفاده شده است و امکان استفاده مجدد آن وجود ندارد")
                } else {
                    $('#gform_5 #res-msg').text("")
                }
            },
            error: function (err) {
                // You can craft something here to handle an error if something goes wrong when doing the AJAX request.
            }
        });
        // This return prevents the submit event to refresh the page.
        return false;
    });

//


});

