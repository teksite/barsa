<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Lareon\Modules\Blog\App\Models\Post;

class PostLayout extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public Post $post ,public  ?string $seo=null)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('layouts.client.post-layout',['seo'=>$this->seo ,'post'=>$this->post]);
    }
}
