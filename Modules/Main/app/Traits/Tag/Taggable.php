<?php

namespace Modules\Main\Traits\Tag;

use Modules\Main\Models\Tag;

trait Taggable
{
    use SaveTag;
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'model', 'tag_models', 'model_id', 'tag_id');
    }

}
