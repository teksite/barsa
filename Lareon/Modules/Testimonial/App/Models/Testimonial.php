<?php

namespace Lareon\Modules\Testimonial\App\Models;

use Illuminate\Database\Eloquent\Model;
use Lareon\CMS\App\Cast\AvatarCast;
use Lareon\CMS\App\Cast\ImageCast;

class Testimonial extends Model
{
    protected $fillable = ['name', 'description', 'gender', 'position', 'featured_image',];

    protected function casts()
    {
        return [
            'featured_image' => AvatarCast::class
        ];
    }
    public static function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'gender' => 'required|string|in:male,female',
            'position' => 'nullable|string|max:255',
            'featured_image' => 'nullable|string|max:255',
        ];
    }


}
