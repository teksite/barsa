<?php

namespace Lareon\Modules\Catalog\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Lareon\CMS\App\Cast\ImageCast;

class Catalog extends Model
{
    use SoftDeletes;

    protected $fillable = ['title','excerpt','featured_image','file'];

    protected $casts=[
        'featured_image'=>ImageCast::class
    ];

    public static function rules()
    {
        return [
            'title' => 'required|string|unique:catalogs,title',
            'excerpt' => 'nullable',
            'featured_image' => 'nullable|string|max:200',
            'file' => 'nullable|string|max:200',
        ];
    }

    public static function rulesForModels()
    {
        return [
            'catalog_id' => 'nullable|exists:catalogs,id',
        ];
    }

    public function path(){
        return $this->file ;
    }
}
