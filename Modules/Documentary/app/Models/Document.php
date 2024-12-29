<?php

namespace Modules\Documentary\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Traits\EntitiesChanged\HasEntitiesChanged;
use Modules\Main\Traits\Seo\HasSeo;
use Modules\Main\Traits\Tag\HasTag;


class Document extends Model
{
    use HasTag, SoftDeletes, HasSeo, HasEntitiesChanged;

    protected $table = 'documents';

    protected $fillable = ['title', 'slug', 'body', 'excerpt', 'featured_image', 'category_id', 'order', 'link_text', 'link_url'];

    protected $casts = [
        'slug' => SlugCast::class . ':posts.show',
        'featured_image' => ImageCast::class,
    ];

    public function path()
    {
        return route('documentaries.documents.show', $this);
    }

    public function breadcrumb()
    {
        return
            [
                __('documentaries') => route('documentaries.documents.index'),
                $this->attributes['title'] => $this->path(),
            ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
