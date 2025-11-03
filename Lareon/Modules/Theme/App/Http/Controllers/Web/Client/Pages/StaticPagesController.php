<?php

namespace Lareon\Modules\Theme\App\Http\Controllers\Web\Client\Pages;

use App\Jobs\ResizeImageJob;
use Illuminate\Http\Request;
use Lareon\Modules\Blog\App\Models\Post;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Lareon\Modules\Tag\App\Models\Tag;
use Lareon\Modules\Testimonial\App\Models\Testimonial;
use Lareon\Modules\Theme\App\Http\Controllers\Controller;
use Lareon\Modules\Theme\App\Logic\SearchLogic;

class StaticPagesController extends Controller
{
    public function __construct(public SeoGeneratorLogic $seo)
    {
    }

    public function home()
    {
        $page = Page::where('label', 'home-page')->first() ?? null;
        $extra = $page->getMeta();

        $seo = $page ? $this?->seo?->generate($page)->result : null;
        $posts=Post::query()->latest()->limit(5)->get() ?? [];
        return view('pages.home', compact('seo', 'page','extra' ,'posts'));
    }

}
