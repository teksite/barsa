<?php

namespace Lareon\Modules\Theme\App\Logic;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;
use Teksite\Module\Facade\Module;

class SearchLogic
{

    public function search(?string $keyword, ?string $targetModel = null)
    {

        return app(ServiceWrapper::class)(function () use ($targetModel, $keyword) {


            $searchables = collect(config('search.theme.models', []));
            $results = [
                'count' => [],
                'items' => [],
            ];
            $allItems = collect();

            foreach ($searchables as $searchable) {
                $modelClass = $searchable['model'];
                $columns = $searchable['columns'];
                $label = $searchable['label'];
                $selected = $searchable['selected'] ?? ['id', 'title', 'featured_image', 'slug' ,'created_at', 'updated_at'];
                $selected[] = 'created_at';
                $selected[] = 'updated_at';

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
                if (is_null($targetModel)) {
                    $allItems = $allItems->merge($query->select($selected)->orderBy('updated_at')->get());
                }
            }
            if (is_null($targetModel)) {
                $perPage = 20;
                $page = Paginator::resolveCurrentPage() ?: 1;
                $paginatedItems = new LengthAwarePaginator(
                    $allItems->forPage($page, $perPage),
                    $allItems->count(),
                    $perPage,
                    $page,
                    ['path' => Paginator::resolveCurrentPath()]
                );
                $results['items'] = $paginatedItems;
            }
            return $results;

        });
    }


    public function searchByModel(?string $keyword, ?string $targetModel = 'tag')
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

                if (!$this->isModuleEnable($modelClass ?? '')) continue;


                $columns = $searchable['columns'];
                $label = $searchable['label'];
                $selected = $searchable['selected'] ?? ['id', 'title', 'featured_image', 'slug'];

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

    private function isModuleEnable(?string $model): bool
    {
        if (is_null($model) || !class_exists($model) || strlen(trim($model)) === 0) return false;
        $module = Str::between($model, 'Modules\\', '\\App');
        return Module::isEnabled($module);
    }
}

