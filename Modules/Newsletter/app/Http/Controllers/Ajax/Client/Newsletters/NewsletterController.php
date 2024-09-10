<?php

namespace Modules\Newsletter\Http\Controllers\Ajax\Client\Newsletters;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Newsletter\Http\Requests\Client\NewMailRequest;

class NewsletterController extends Controller
{
    public function __construct()
    {
    }

    public function store(NewMailRequest $request): RedirectResponse
    {
        dd('sdfsf');
    }

}
