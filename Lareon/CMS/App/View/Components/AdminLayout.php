<?php

namespace Lareon\CMS\App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\Component;
use Lareon\CMS\App\Services\ModuleDashboardData;

class AdminLayout extends Component
{
    public array $moduleData = [];

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $user = auth()->user();

            $raw = ModuleDashboardData::all();
        $result = array_map(function ($value) {
            return is_callable($value) ? $value() : $value;
        }, $raw);
        $this->moduleData = $result;

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('lareon::admin.layouts.master');
    }
}
