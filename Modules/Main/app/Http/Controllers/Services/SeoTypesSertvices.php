<?php

namespace Modules\Main\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\SeoModel;
use Modules\Main\Traits\Trash\HasTrash;


class SeoTypesSertvices
{
    //use HasTrash;
    //const model = Module::class;

    public function getView(array $inputs)
    {

        return app(ServiceWrapper::class)(function() use ($inputs) {
            $type=$inputs['seoType'];
            $instanceData=$inputs['instance'] ?? null;
            $id=$inputs['id'] ?? null;
            $seoData = $instanceData && $id
                ? SeoModel::where('model_type',$instanceData)->where('model_id', $id)->first()
                :  null;

            $view = match ($type) {
                'Article' => view('main::layouts.admin.sections.seo.article' ,['seoData'=>$seoData]),
                'Blog' => view('main::layouts.admin.sections.seo.blog' ,['seoData'=>$seoData]),
                'Event' => view('main::layouts.admin.sections.seo.event' ,['seoData'=>$seoData]),
                'FAQPage' => view('main::layouts.admin.sections.seo.faq' ,['seoData'=>$seoData]),
                'HowTo' => view('main::layouts.admin.sections.seo.howto' ,['seoData'=>$seoData]),
                'JobPosition' => view('main::layouts.admin.sections.seo.JobPosition' ,['seoData'=>$seoData]),
                'Person' => view('main::layouts.admin.sections.seo.person' ,['seoData'=>$seoData]),
                'SoftwareApplication' => view('main::layouts.admin.sections.seo.software' ,['seoData'=>$seoData]),
                'VideoObject' => view('main::layouts.admin.sections.seo.video' ,['seoData'=>$seoData]),
                'Product' => view('main::layouts.admin.sections.seo.product' ,['seoData'=>$seoData]),
                'ContactPage' => view('main::layouts.admin.sections.seo.contact' ,['seoData'=>$seoData]),
/*
               'Recipe' => view('main::layouts.admin.sections.seo.recipe' ,['seoData'=>$seoData]),
*/
                default => view('main::layouts.admin.sections.seo.webpage' ,['seoData'=>$seoData]),
            };
            return $view->render();
        });

    }

}
