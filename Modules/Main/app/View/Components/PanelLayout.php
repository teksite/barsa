<?php

namespace Modules\Main\View\Components;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\View\Component;
use Illuminate\View\View;

class PanelLayout extends Component
{
    /**
     * Create a new component instance.
     */
    public User|Authenticatable $current_user;
    public function __construct()
    {
        $this->current_user=auth()->user();
    }

    /**
     * Get the view/contents that represent the component.
     */
    public function render(): View|string
    {
        return view('main::layouts.panel.master');
    }
}
