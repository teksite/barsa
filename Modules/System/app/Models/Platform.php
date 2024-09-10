<?php

namespace Modules\System\Models;

use Illuminate\Database\Eloquent\Model;

class Platform extends Model
{
    protected $fillable = [];

    public function pages()
    {
        return $this->belongsTo(platformPage::class ,'platform_id');
    }
}
