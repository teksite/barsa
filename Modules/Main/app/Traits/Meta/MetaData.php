<?php

namespace Modules\Main\Traits\Meta;

use Modules\Main\Models\MetaModel;

trait MetaData
{
    public function meta()
    {
        return $this->morphMany(MetaModel::class, 'model');
    }

    public function metaArray(?string $column='value')
    {
        $data = [];
        $this->meta()->get()->map(function ($item) use ($column, &$data) {
            $data[$item->key] =  $item->$column;
        });
        return $data;
    }
    public function getMeta(?string $column='value')
    {
        $data = [];
        $this->meta()->get()->map(function ($item) use ($column, &$data) {
            $data[$item->key] =  $item->$column;
        });
        return $data;
    }
}
