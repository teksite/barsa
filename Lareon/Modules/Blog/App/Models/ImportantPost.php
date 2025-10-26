<?php

namespace Lareon\Modules\Blog\App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportantPost extends Model
{
    protected $table = 'blog_important_posts';
    public $timestamps = false;
    protected $fillable =['order' ,'post_id'];

    public function post(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public static function rules(): array
    {
        return [
            'post_id' => 'nullable|array',
            'post_id.*' => 'required|integer|exists:blog_posts,id',
        ];
    }
}
