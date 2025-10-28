<?php

namespace Lareon\Modules\Menu\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = ['title', 'classes'];

    public static function rules()
    {
        return [
            'title' => 'required|max:255|string',
            'classes' => 'nullable|string',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            $post->label = 'menu_' . time();
        });
    }

    public function subs()
    {
        return $this->hasMany(MenuItem::class, 'menu_id');
    }

    public function treeItems()
    {
        return MenuItem::query()
            ->treeOf(function ($query) {
                $query->where('menu_id', $this->id)
                    ->whereNull('parent_id');
            })
            ->breadthFirst()
            ->orderBy('position')
            ->get()
            ->toTree();
    }


    public static function treeByLabel(string $label)
    {
        $menu = static::query()->where('label', $label)->first();

        return $menu ? $menu->treeItems() : collect();
    }
}
