<?php

namespace Lareon\Modules\Theme\App\Http\Controllers\Web\Client\Pages;

use App\Jobs\ResizeImageJob;
use Illuminate\Http\Request;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Lareon\Modules\Tag\App\Models\Tag;
use Lareon\Modules\Testimonial\App\Models\Testimonial;
use Lareon\Modules\Theme\App\Http\Controllers\Controller;
use Lareon\Modules\Theme\App\Logic\SearchLogic;

class SearchController extends Controller
{
    public function __construct(public SearchLogic $logic)
    {
    }

    public function search(Request $request)
    {
        if (auth()->id() !==1){
            abort(403 , 'under maintenance');
        }
        $page = Page::where('label', 'search-page')->first() ?? null;
        $keyword = $request->has('q') ? $request->input('q') : null;

        $seo = (new SeoGeneratorLogic())->generate($page)->result  ;
        $seo = $page ?:  $seo ."\n". $this->defaultSearchSeo($keyword);

        $label = $request->has('label') ? $request->input('label') : null;
        $result = $keyword ? (new SearchLogic())->search($keyword, $label)->result : [];
        return view('pages.search', compact('seo', 'page', 'result'));
    }


    private function defaultSearchSeo(string $keyword = null): string
    {
        $siteName = __(config('site.name'));
        $url = url()->current();

        $title = $keyword
            ? __('search results for :title', ['title' => $keyword])
            : __('search on :site', ['site' => $siteName]);

        $description = $keyword
            ? __("explore search results for :title on :site.", [
                'site'  => $siteName,
                'title' => $keyword
            ])
            : __("search across all content on :site to find products, articles, and more.", [
                'site' => $siteName
            ]);

        return <<<HTML
<title>{$title}</title>
<meta name="description" content="{$description}">
<meta name="robots" content="noindex, follow">
<link rel="canonical" href="{$url}">
HTML;
    }


}


