<?php

namespace Modules\Form\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Layout extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $id)
    {
        //
    }

    /**
     * Get the view/contents that represent the component.
     */
    public function render(): View|string
    {
        return view('form::layouts.client.form-layout');
    }
}
