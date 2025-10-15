<?php

namespace Lareon\Modules\Skill\App\Models;

use Illuminate\Database\Eloquent\Model;
use Lareon\CMS\App\Cast\ImageCast;
use Lareon\CMS\App\Models\User;

class Skill extends Model
{
    protected $fillable = ['title', 'logo'];

    protected function casts(): array
    {
        return [
            'title' => 'string',
            'logo' => ImageCast::class,
        ];
    }

    public static function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:skills,title',
            'logo' => 'nullable|string|max:255',
        ];
    }

    public static function rulesForModels(): array
    {
        return [
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:255|exists:skills,id',
        ];
    }

    public function users(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
