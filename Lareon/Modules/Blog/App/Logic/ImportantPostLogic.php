<?php

namespace Lareon\Modules\Blog\App\Logic;

use Illuminate\Support\Arr;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\CMS\App\Events\CreateOrUpdateInstanceEvent;
use Lareon\Modules\Blog\App\Models\ImportantPost;
use Lareon\Modules\Blog\App\Models\Post;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class ImportantPostLogic
{
    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return ImportantPost::query()->orderBy('order')->get()->map(function ($item) {
                return [
                    'title' => $item->post->title,
                    'post_id' => $item->post->id,
                    'order' => $item->order,
                ];
            });
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $inputs['order'] = ImportantPost::query()->max('order') + 1;
            return ImportantPost::query()->create([
                'post_id' => $inputs['post_id'],
                'order' => $inputs['order'],
            ]);
        });
    }

    public function change(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            ImportantPost::query()->delete();
            $i=1;
            foreach ($inputs['post_id'] as $id) {
                ImportantPost::query()->create([
                    'post_id' => $id,
                    'order' => $i,
                ]);
                $i++;
            }
        });
    }


}

