<?php

namespace Modules\Main\Traits\Seo;


use Illuminate\Http\Request;
use Modules\Main\Models\SeoModel;

trait Seoable
{
    use SeoSaver, /*SeoGenerator*/ \Modules\Main\Traits\Seo\SeoGenerator;

    public function seo()
    {
        return $this->morphOne(SeoModel::class, 'model', 'model_type', 'model_id');
    }


}
