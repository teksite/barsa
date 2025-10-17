<?php

namespace Lareon\Modules\Certificate\App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateGroup extends Model
{
    protected $fillable = ['title'];

    public static function rules()
    {
        return [
            'title' => 'required|unique:certificate_groups,title',
        ];
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class, 'group_id');
    }
}
