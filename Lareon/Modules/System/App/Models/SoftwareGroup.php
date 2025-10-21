<?php

namespace Lareon\Modules\System\App\Models;

use Illuminate\Database\Eloquent\Model;
use Lareon\CMS\App\Cast\ImageCast;
use Lareon\CMS\App\Enums\PublishStatusEnum;
use Teksite\Extralaravel\Casts\SlugCast;
use Illuminate\Validation\Rule;


class SoftwareGroup extends Model
{
    protected $table = 'system_software_groups';

    protected $fillable = ['solution_id', 'title', 'excerpt', 'body', 'featured_image', 'icon',];

    protected function casts(): array
    {
        return [
            'featured_image' => ImageCast::class,
            'icon' => ImageCast::class,
        ];
    }

    public static function rulesForModel()
    {
        return [
            'title'=>'required|string|max:200|unique:system_software_groups,title',
            'excerpt'=>'nullable|string',
            'body'=>'nullable|string',
            'featured_image'=>'nullable|string|max:200',
            'icon'=>'nullable|string|max:200',
        ];
    }

    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }

    public function software()
    {
        return $this->hasMany(Software::class, 'group_id');
    }
}
