<?php

namespace Modules\Main\Traits\Tag;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Main\Models\Tag;

trait SaveTag
{
    protected function saveOrCreateTags(Collection $tags): Collection
    {
        return $tags->map(fn($item) => Tag::query()->firstOrCreate(['title' => $item]));
    }

    public function saveTags(array|Collection|null $tags = null): void
    {
        if (is_null($tags)){
            $this->tags()->detach();
            return;
        }

        if (is_array($tags)) $tags = collect($tags);

        $savedTags = $this->saveOrCreateTags($tags);

        $this->tags()->sync($savedTags->pluck('id')->toArray());
    }

}
