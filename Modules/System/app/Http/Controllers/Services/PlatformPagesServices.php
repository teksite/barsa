<?php

namespace Modules\System\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\System\Models\PlatformPage;


class PlatformPagesServices
{
     use HasTrash;
     const model = PlatformPage::class;


    public function getAllPages()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(PlatformPage::class ,['title']);
        });
    }

    public function registerPage(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $pages = PlatformPage::query()->create($inputs);
            $pages->saveTags($inputs['tags'] ?? null);
            $pages->saveSeo($inputs);

            return $pages;
        });
    }

    public function changePage(array $inputs, PlatformPage $page , array $meta=[])
    {
        return app(ServiceWrapper::class)(function () use ($meta, $inputs, $page) {
            $page->update($inputs);
            foreach ($meta as $key=>$value){

               $metaData= $page->meta()->firstWhere('key',$key);
                if (!!$metaData){
                    $metaData->update(['value'=>$value]);
                }elseif ($value){
                    $page->meta()->create(['key'=>$key,'value'=>$value]);
                }
            }
            $page->saveTags($inputs['tags'] ?? null);
            $page->saveSeo($inputs);
            return $page;
        });
    }

    public function destroyPage(PlatformPage $page)
    {
        return app(ServiceWrapper::class)(fn()=> $page->delete());
    }

}
