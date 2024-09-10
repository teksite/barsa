<?php

namespace Modules\Comment\Http\Controllers\Web\Panel\Comments;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Comment\Http\Controllers\Services\ClientCommentsServices;
use Modules\Comment\Http\Requests\Client\UpdateCommentsRequest;
use Modules\Comment\Models\Comment;
use Modules\Main\Services\Facade\WebResponse;

class CommentsController extends Controller implements HasMiddleware
{
    protected int $delete_until;
    protected int $edit_until;

    public function __construct(public ClientCommentsServices $services)
    {
        $this->delete_until = config('comment.delete_until');

        $this->edit_until = config('comment.edit_until');
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:client-comment-read'),
            new Middleware('can:client-comment-create', only: ['create', 'store']),
            new Middleware('can:client-comment-edit', only: ['edit', 'update']),
            new Middleware('can:client-comment-delete', only: ['destroy']),
        ];
    }


    public function index()
    {
        $result = $this->services->getAllComments();
        $comments = $result->data;
        return view('comment::pages.panel.comments.index', compact('comments'));
    }


    public function create()
    {
        abort(404);
    }


    public function store(Request $request): RedirectResponse
    {
        abort(404);
    }


    public function show(Comment $comment)
    {
        return view('comment::show');
    }


    public function edit(Comment $comment)
    {

        $this->checking($comment, $this->edit_until);

        return view('comment::pages.panel.comments.edit', compact('comment'));
    }


    public function update(UpdateCommentsRequest $request, Comment $comment)
    {
        $this->checking($comment, $this->edit_until);

        $result = $this->services->changeComment($request->validated(),$comment);
        return WebResponse::redirect()->byResult($result , 'panel.comments.index', successMessage: __('messages.client_item_updated'))->go();



    }


    public function destroy(Comment $comment)
    {
        $this->checking($comment, $this->delete_until);

        $result = $this->services->destroyComment($comment);
        return WebResponse::redirect()->byResult($result,'panel.comments.index', successMessage: __('messages.client_item_deleted'))->go();

    }


    private function checking(Comment $comment, $minutes)
    {
       if($comment->user_id !=auth()->user()->id) abort(403);
        if (now() > \Carbon\Carbon::parse($comment->created_at)->addMinutes($minutes) || $comment->confirmed) abort(403);
    }

}
