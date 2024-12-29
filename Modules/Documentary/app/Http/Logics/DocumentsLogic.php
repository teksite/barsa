<?php

namespace Modules\Documentary\Http\Logics;

use Modules\Documentary\Models\Category;
use Modules\Documentary\Models\Document;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Fetch\FetchData;
use Modules\Main\Traits\Trash\HasTrash;
use Illuminate\Support\Arr;

class DocumentsLogic
{
    use HasTrash ,FetchData;
    const model = Document::class;

    public function getAllDocuments()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Document::class ,['title' ,'status' , 'created_at' ,'published_at']);
        });
    }

    public function registerDocument(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $document = Document::query()->create(Arr::except($inputs,['tags','seo']));

            $document->saveTags($inputs['tags'] ?? null);
            $document->saveSeo($inputs['seo']  ?? []);
            return $document;

        });
    }

    public function changeDocument(array $inputs, Document $document)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $document) {
            $category=Category::find($inputs['category_id']);
            if ($category) $inputs['order']=$category->documents()->max('order') + 1 ?? 1;
            $document->update($inputs);

            $document->saveTags($inputs['tags'] ?? null);
            $document->saveSeo($inputs['seo']  ?? []);
            return $document;
        });
    }

    public function destroyDocument(Document $document)
    {
        return app(ServiceWrapper::class)(fn()=> $document->delete());
    }
}
