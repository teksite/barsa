<?php

namespace Modules\Main\View\Components;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\View\Component;
use Illuminate\View\View;

class PanelEditorLayout extends Component
{
    public function __construct()
    {
    }

    /**
     * Get the view/contents that represent the component.
     */
    public function render(): View|string
    {
        return view('main::layouts.panel.editor');
    }
}
