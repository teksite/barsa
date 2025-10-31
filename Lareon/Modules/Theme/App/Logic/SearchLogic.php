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
            $results = [
                'count' => [],
                'items' => [],
            ];

            foreach ($searchables as $searchable) {

                $modelClass = $searchable['model'];
                $columns = $searchable['columns'];
                $label = $searchable['label'];

                $query = $modelClass::query()->orderBy('created_at', 'desc');

                $query->where(function ($q) use ($columns, $keyword, $modelClass) {

                    foreach ($columns as $col) {
                        $q->orWhere($col, 'LIKE', "%{$keyword}%");
                    }

                    if (in_array('tags', array_keys((new $modelClass)->getRelations() ?? []))
                        || method_exists($modelClass, 'tags')) {

                        $q->orWhereHas('tags', function ($tagQuery) use ($keyword) {
                            $tagQuery->where('title', 'LIKE', "%{$keyword}%");
                        });
                    }
                });

                $results['count'][$label] = (clone $query)->count();

                if ($targetModel === $label) {
                    $results['items'] = $query
                        ->select(['id','title','featured_image','slug'])
                        ->paginate(20);
                }
            }

            return $results;


        });
    }
}

