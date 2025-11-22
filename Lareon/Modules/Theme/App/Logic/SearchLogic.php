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

        return app(ServiceWrapper::class)(function () use ($targetModel, $keyword) {

            $targetModel ??= 'tag';


            $searchables = collect(config('search.theme.models', []));
            $results = [
                'count' => [],
                'items' => [],
            ];

            foreach ($searchables as $searchable) {
                $modelClass = $searchable['model'];
                $columns = $searchable['columns'];
                $label = $searchable['label'];
                $selected=$searchable['selected'] ??['id', 'title', 'featured_image', 'slug'] ;

                $hasTagsRelation = method_exists($modelClass, 'tags') ||
                    array_key_exists('tags', (new $modelClass)->getRelations() ?? []);

                $query = $modelClass::query()
                    ->latest()
                    ->where(function ($q) use ($columns, $keyword, $hasTagsRelation) {
                        foreach ($columns as $col) {
                            $q->orWhere($col, 'LIKE', "%{$keyword}%");
                        }
                        $q->when($hasTagsRelation, function ($q) use ($keyword) {
                            $q->orWhereHas('tags', function ($tagQuery) use ($keyword) {
                                $tagQuery->where('title', 'LIKE', "%{$keyword}%");
                            });
                        });
                    });

                // Count Query
                $results['count'][$label] = (clone $query)->count() ?? 0;

                // Items only for the selected resource
                if ($targetModel === $label) {
                    $results['items'] = $query
                        ->select($selected)
                        ->paginate(20);
                }
            }

            return $results;

        });
    }
}

