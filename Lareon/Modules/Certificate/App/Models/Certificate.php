<?php

namespace Lareon\Modules\Certificate\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Lareon\CMS\App\Cast\ImageCast;

class Certificate extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'featured_image', 'body', 'group_id'];

    protected $casts = [
        'featured_image' => ImageCast::class,
    ];

    public static function rules(): array
    {
        return [
            'title' => 'required|unique:certificates,title',
            'body' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'group_id' => 'nullable|exists:certificate_groups,id'
        ];

    }


    public function group(): BelongsTo
    {
        return $this->belongsTo(CertificateGroup::class, 'group_id');
    }
}
