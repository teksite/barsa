<?php

namespace Modules\Documentary\Http\Controllers\Web\Client\Documents;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Modules\Documentary\Models\Category;
use Modules\Documentary\Models\Document;
use Modules\Main\Http\Logics\SeoGeneralLogic;
use Modules\Main\Traits\Seo\SeoGenerator;

class DocumentsController extends Controller
{
    use SeoGenerator;


    public function index(Request $request)
    {
        $documents = null;
        if ($keyword = $request->input('s')) {
            $documents = Document::query()->where('title', 'LIKE', "%{$keyword}%")->orWhere('body', 'LIKE', "%{$keyword}%")
                ->orWhereHas('tags', function (Builder $query) use ($keyword) {
                    $query->where('title', 'LIKE', "%{$keyword}%");
                })
                ->paginate(20);
        }


        return view("pages.documentary.index", compact('documents'));
    }


    public function show(Document $document)
    {

        $previous =  $document->category->documents()->where('order', '<', $document->order)->orderBy('order' , 'desc')->select(['title', 'slug' ,'id'])->first() ?? null;
        $next =  $document->category->documents()->where('order', '>', $document->order)->orderBy('order' ,'asc')->select(['title', 'slug' ,'id'])->first() ?? null;
        $seo = $document->generateSeo();
        return view("pages.documentary.show", compact('document', 'seo', 'next', 'previous'));
    }
}
