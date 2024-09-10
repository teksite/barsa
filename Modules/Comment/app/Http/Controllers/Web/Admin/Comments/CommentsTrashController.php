<?php

namespace Modules\Comment\Http\Controllers\Web\Admin\Comments;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Comment\Http\Controllers\Services\CommentsServices;
use Modules\Main\Services\Facade\WebResponse;

class CommentsTrashController extends Controller
{

    public function __construct(public CommentsServices $services)
    {

    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:comment-force-delete'),
        ];
    }

    public function index()
    {
        $res =$this->services->getAllTrashes();
        $comments=$res->data;

        return view('comment::pages.admin.comments.trash',compact('comments'));
    }


    public function undo($id): RedirectResponse
    {
        $result = $this->services->restoreOne($id);
        return WebResponse::byResult($result, 'admin.comments.trash.index')->go();
    }


    public function prune($id): RedirectResponse
    {
        $result = $this->services->deleteOne($id);
        return WebResponse::byResult($result, 'admin.comments.trash.index')->go();
    }


    public function restore(): RedirectResponse
    {
        $result = $this->services->restoreAll();
        return WebResponse::byResult($result, 'admin.comments.index')->go();
    }


    public function flush(): RedirectResponse
    {
        $result = $this->services->deleteAll();
        return WebResponse::byResult($result, 'admin.comments.index')->go();
    }


}
