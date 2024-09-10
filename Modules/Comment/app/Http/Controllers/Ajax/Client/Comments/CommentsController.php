<?php

namespace Modules\Comment\Http\Controllers\Ajax\Client\Comments;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Comment\Http\Controllers\Services\ClientCommentsServices;
use Modules\Comment\Http\Requests\Client\LoadMoreCommentRequest;
use Modules\Comment\Http\Requests\Client\SubmitNewCommentRequest;
use Modules\Main\Services\Facade\apiResponse;

class CommentsController extends Controller
{
    public function __construct(public ClientCommentsServices $services)
    {
    }

    public function store(SubmitNewCommentRequest $request)
    {
        $result = $this->services->submitNewComment($request->validated());
        return apiResponse::response()->byResult($result)->reply();

    }

    public function more(LoadMoreCommentRequest $request)
    {

        $inputs = $request->validated();
        $result = $this->services->loadMoreCommentByAjax($inputs);
        return apiResponse::response()->byResult($result)->reply();
    }
}
