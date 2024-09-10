<?php

namespace App\Http\Controllers\Web\Client\StaticPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Modules\Main\Traits\Seo\SeoGenerator;
use Modules\Theme\Models\ThemeSetting;

class HomeController extends Controller
{
    use SeoGenerator;
    public function show()
    {
        $seo =$this->generateSeo([
            'seo_type'=>'WebPage',
            'title'=>config('app.name') .' - ' . __('homepage'),
            'description'=>'برسا نوین رای با ارائه مقالات مختف در زمینه های مختلف برنامه نویسی و نرم افزارهای اداری سعی در افزایش و بهبود سطح علمی دارد',
        ]);

        $data=ThemeSetting::query()->where('key','LIKE',"homepage_%")->get()->pluck('value','key')->toArray();

        return view('pages.home' ,compact('data','seo'));
    }
}
