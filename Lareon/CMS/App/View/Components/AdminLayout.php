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

        $cacheKey = 'admin_module_data_user_' . $user->id;
        $this->moduleData = Cache::remember($cacheKey, now()->addMinutes(5), function () {
            $raw = ModuleDashboardData::all();
            $result = [];
            foreach ($raw as $key => $value) {
                $result[$key] = is_callable($value) ? $value() : $value;
            }
            return $result;
        });
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('lareon::admin.layouts.master');
    }
}
