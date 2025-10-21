<?php

namespace Lareon\CMS\App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaModel extends Model
{
    protected $fillable = ['key', 'value', 'meta_id', 'meda_type'];

    public function casts()
    {
        return [
            'value' => 'json'
        ];
    }

    public function model()
    {
        return $this->morphTo('model', 'model_type', 'model_id');
    }

    public static function rulesForModels()
    {
        return [
            'extra'=>'nullable|array',

        ];
    }
}
