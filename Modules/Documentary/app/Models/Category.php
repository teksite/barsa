<?php

namespace Modules\Documentary\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

class Category extends Model
{

    use HasRecursiveRelationships /*, HasSeo */;

    protected $table='document_categories';

    protected $fillable = ['parent_id', 'title'];


    public function path()
    {
        return Route::has('blog.category.show') ? route('blog.category.show', $this) : null;
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
