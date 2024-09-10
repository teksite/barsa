<?php

namespace Modules\Page\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\Page\Models\page;


class PagesServices
{
     use HasTrash;
     const model = page::class;

    public function getAllPages()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Page::class ,['title' ,'status' , 'created_at']);
        });
    }

    public function registerPage(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $inputs['user_id']=auth()->id();

            $page = Page::query()->create($inputs);
            $page->saveTags($inputs['tags'] ?? null);
            $page->saveSeo($inputs);
            return $page;

        });
    }

    public function changePage(array $inputs, Page $page)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $page) {

            $page->update($inputs);
            foreach ($inputs['extra'] as $key=>$value){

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

    public function destroyPage(Page $page)
    {
        return app(ServiceWrapper::class)(fn()=>$page->delete());
    }


}
