<?php

namespace Lareon\Modules\Blog\App\Http\Controllers\Web\Client\Posts;

use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Lareon\Modules\Blog\App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Lareon\Modules\Blog\App\Models\Category;
use Lareon\Modules\Blog\App\Models\ImportantPost;
use Lareon\Modules\Blog\App\Models\Post;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Spatie\SchemaOrg\Schema;
use Teksite\Handler\Actions\ServiceWrapper;

class PostsController extends Controller
{
    public function __construct(public SeoGeneratorLogic $seo)
    {
    }

    public function index()
    {
        $page = Page::where('label', 'blog-index')->first() ?? null;
        $seo = $page ? $this->seo->generate($page)->result : null;

        $posts = Post::query()->with(['categories']);
        if ($keyword = request()->categories) {
            $posts = $posts->whereHas('categories', function (Builder $query) use ($keyword) {
                $query->where('title', $keyword);
            });
        }
        $posts = $posts->latest('updated_at')->select(['id', 'slug', 'featured_image', 'title'])->paginate(20);
        $categories = Category::query()->select('id', 'title')->get();

        $pinnedPosts = ImportantPost::query()->with('post')->get()->map(function ($item) {
            return $item->post;
        });


        return view('pages.blog.index', compact('seo', 'page', 'posts', 'pinnedPosts', 'categories'));
    }

    public function show(Post $post)
    {
        $seo = $this->seo->generate($post)->result;
        $lastPosts = Post::query()->select(['id', 'title', 'slug', 'featured_image'])->latest()->take(5)->get();

        $svg = $this->makeSvg($post)->result;

        $extra = $post->getMeta();

        return View::first(["pages.blog.templates.$post->template", 'pages.blog.show'], compact('post', 'seo', 'lastPosts', 'svg', 'extra'));
    }

    private function makeSvg(Post $post)
    {
        return app(ServiceWrapper::class)(function () use ($post) {
            return (new Writer(
                new ImageRenderer(
                    new RendererStyle(100, 0, null, null, Fill::uniformColor(new Rgb(255, 255, 255), new Rgb(45, 55, 72))),
                    new SvgImageBackEnd
                )
            ))->writeString($post->path());
        });
    }

    protected function generateBlogIndexSchema($page, $posts)
    {
        return '';
        /*     $itemList = Schema::itemList()->itemListElement(
                 $posts->map(function ($post, $index) {
                     return Schema::listItem()
                         ->position($index + 1)
                         ->url($post->path())
                         ->item(
                             Schema::blogPosting()
                                 ->headline($post->title)
                                 ->description(Str::limit(strip_tags($post->excerpt ?? ''), 150))
                                 ->url($post->path())
                                 ->datePublished(optional($post->published_at ?? $post->created_at)->toIso8601String())
                                 ->dateModified(optional($post->updated_at)->toIso8601String())
                                 ->image($post->featured_image)
                         );
                 })->toArray()
             );*/

        return Schema::blog()
            ->name($page->title ?? __('blog'))
            ->description($page->description ?? __('you can see last posts of :site in this page', ['site' => __(config('app.name'))]))
            ->url(url()->current())
            ->toScript();
    }


}
