<?php

namespace Modules\Comment\Http\Controllers\Web\Client\Comments;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Comment\Http\Controllers\Services\ClientCommentsServices;
use Modules\Comment\Http\Requests\Client\SubmitNewCommentRequest;
use Modules\Main\Services\Facade\WebResponse;

class CommentsController extends Controller
{
    public function __construct(public ClientCommentsServices $services)
    {
    }

    public function store(SubmitNewCommentRequest $request)
    {
        $result = $this->services->submitNewComment($request->validated());
        return WebResponse::redirect()->byResult($result)->go();
    }


}
