<?php

namespace Modules\Newsletter\Http\Controllers\Web\Admin\NewsLetters;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Newsletter\Http\Controllers\Services\NewsletterService;
use Modules\Newsletter\Http\Requests\Admin\NewMailNewsletterRequest;
use Modules\Newsletter\Http\Requests\Admin\UpdateMailNewsletterRequest;
use Modules\Newsletter\Models\Newsletter;

class MailsListController extends Controller
{
    public function __construct(public NewsletterService $newsletterService)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:newsletter-read'),
            new Middleware('can:newsletter-create', only: ['create', 'store']),
            new Middleware('can:newsletter-edit', only: ['edit', 'update']),
            new Middleware('can:newsletter-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->newsletterService->getAllMail();
        $mails=$results->data;
        return view('newsletter::pages.admin.mails.index', compact('mails'));

    }


    public function create()
    {
        return redirect()->action([MailsListController::class,'index']);
    }


    public function store(NewMailNewsletterRequest $request): RedirectResponse
    {
        $result = $this->newsletterService->registerMail($request->validated());

        return WebResponse::byResult($result, 'admin.newsletters.mails.index')->routeParams($result->data)->go();

    }



    public function show(Newsletter $mail)
    {
        abort(404);
    }


    public function edit(Newsletter $mail)
    {
        return view('newsletter::pages.admin.mails.edit', compact('mail'));
    }


    public function update(UpdateMailNewsletterRequest $request, Newsletter $mail): RedirectResponse
    {
        $result = $this->newsletterService->changeMail($request->validated(), $mail);
        return WebResponse::redirect()->byResult($result, 'admin.newsletters.mails.edit')->routeParams($result->data)->go();
    }



    public function destroy(Newsletter $mail)
    {
        $result = $this->newsletterService->destroyMail($mail);
        return WebResponse::redirect()->byResult($result, 'admin.newsletters.mails.index')->go();

    }
}
