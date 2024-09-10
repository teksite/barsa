<?php
if (!function_exists('captcha_img')) {

    function captcha_img(string $config = 'default'): string
    {
        return app('captcha')->img($config);
    }
}


