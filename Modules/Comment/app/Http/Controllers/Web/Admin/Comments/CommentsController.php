<?php

namespace Modules\Comment\Http\Controllers\Web\Admin\Comments;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Comment\Http\Controllers\Services\CommentsServices;
use Modules\Comment\Http\Requests\Admin\NewCommentRequest;
use Modules\Comment\Http\Requests\Admin\UpdateCommentRequest;
use Modules\Comment\Models\Comment;
use Modules\Main\Services\Facade\WebResponse;

class CommentsController extends Controller implements HasMiddleware
{
    public function __construct(public CommentsServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:comment-read'),
            new Middleware('can:comment-create', only: ['create', 'store']),
            new Middleware('can:comment-edit', only: ['edit', 'update']),
            new Middleware('can:comment-delete', only: ['destroy']),
        ];
    }


    public function index()
    {
        $result=$this->services->getAllComments();
        $comments=$result->data;
        $trash=$this->services->trashesCount();
        $trashCount = $trash->data;
        return view('comment::pages.admin.comments.index', compact('comments', 'trashCount'));
    }


    public function create()
    {
        return view('comment::create');
    }


    public function store(NewCommentRequest $request): RedirectResponse
    {
        $result=$this->services->replyToComment($request->validated());
        $comment=$result->data;
        return WebResponse::redirect()->byResult($result , 'admin.comments.edit')->routeParams($comment)->go();
    }


    public function show(Comment $comment)
    {
        return view('comment::pages.admin.comments.create', compact('comment'));

    }


    public function edit(Comment $comment)
    {
        $bloodline = $comment->bloodline()->orderBy('parent_id')->get();
        return view('comment::pages.admin.comments.edit', compact('comment', 'bloodline'));
    }


    public function update(UpdateCommentRequest $request, Comment $comment): RedirectResponse
    {
        $result=$this->services->changeComment($request->validated(), $comment);
        return WebResponse::redirect()->byResult($result , 'admin.comments.edit')->routeParams($comment)->go();
    }


    public function destroy(Comment $comment)
    {
        $result = $this->services->destroyComment($comment);
        return WebResponse::redirect()->byResult($result, 'admin.comments.index')->go();
    }
}
