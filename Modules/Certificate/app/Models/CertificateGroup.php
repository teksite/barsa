<?php

namespace Modules\Certificate\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateGroup extends Model
{
    protected $fillable = ['title'];

    public function certificates()
    {
        return $this->hasMany(Certificate::class, 'group_id');
    }
}
