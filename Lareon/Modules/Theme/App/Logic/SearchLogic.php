<?php

namespace Lareon\Modules\Theme\App\Logic;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Tag\App\Models\Tag;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class SearchLogic
{
    public function search(?string $keyword, ?string $targetModel = 'tag')
    {
        $targetModel ??= 'tag';

        return app(ServiceWrapper::class)(function () use ($targetModel, $keyword) {

            $searchables = collect(config('search.theme.models', []));

            $results=[];
            foreach ($searchables as $searchable) {
                $modelClass = $searchable['model'];
                $columns = $searchable['columns'];
                $label = $searchable['label'];

                $query = $modelClass::query();

                $query->where(function ($q) use ($columns, $keyword, $modelClass) {

                    foreach ($columns as $col) {
                        // $q->orWhereFullText($col, $keyword);
                        $q->orWhere($col, 'like', "%{$keyword}%");
                    }

                    if (method_exists($modelClass, 'tags')) {
                        $q->orWhereHas('tags', function ($tagQuery) use ($keyword) {
                            $tagQuery->where('title', 'like', "%{$keyword}%");
                        });
                    }

                });
                $results['count'][$label]=$query->count();
                if ($targetModel ===$label){
                    $results['items']=$query->paginate(20);
                }
            }
            return $results;



        });
    }
}

