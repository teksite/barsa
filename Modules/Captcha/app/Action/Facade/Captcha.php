<?php

namespace Modules\Captcha\Action\Facade;

use Illuminate\Support\Facades\Facade;


class Captcha extends Facade
{
    /**
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'Captcha';
    }
}
