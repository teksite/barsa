<?php

namespace Lareon\Modules\Team\App\Models;

use Illuminate\Database\Eloquent\Model;
use Lareon\CMS\App\Cast\AvatarCast;

class Team extends Model
{
    protected $fillable = ['name', 'label', 'featured_image', 'excerpt', 'url', 'linkedin', 'whatsapp', 'telegram', 'email', 'phone',];

    protected $casts = [
        'featured_image' => AvatarCast::class
    ];

    public static function rules()
    {
        return [
            'name' => 'required|string|max:250',
            'label' => 'nullable|string|max:250',
            'featured_image' => 'nullable|string|max:250',
            'excerpt' => 'nullable|string|max:250',
            'url' => 'nullable|string|max:250',
            'linkedin' => 'nullable|string|max:250',
            'whatsapp' => 'nullable|string|max:250',
            'telegram' => 'nullable|string|max:250',
            'email' => 'nullable|string|max:250',
            'phone' => 'nullable|string|max:250',
        ];
    }
}
