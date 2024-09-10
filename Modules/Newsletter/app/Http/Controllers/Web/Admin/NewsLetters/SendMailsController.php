<?php

namespace Modules\Newsletter\Http\Controllers\Web\Admin\NewsLetters;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Newsletter\Http\Controllers\Services\SendEmailsService;
use Modules\Newsletter\Http\Requests\Admin\NewSendingEmailRequest;


class SendMailsController extends Controller
{
    public function __construct(public SendEmailsService $sendEmailService)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:newsletter-send'),
        ];
    }


    public function index()
    {
        $results = $this->sendEmailService->getAllJobs();
        $batchJobs=$results->data;

        return view('newsletter::pages.admin.send.index', compact('batchJobs'));
    }


    public function create()
    {
        return view('newsletter::pages.admin.send.create');
    }


    public function store(NewSendingEmailRequest $request)
    {

       $result = $this->sendEmailService->sendEmails($request->validated());
       return redirect()->route('admin.newsletters.send.index');
    }



    public function show($id)
    {
        abort(404);
    }



    public function edit($id)
    {
        abort(404);
    }


    public function update($id): RedirectResponse
    {
        $result = $this->sendEmailService->retryJob($id);
        return WebResponse::redirect()->toRoute('admin.newsletters.send.index')->go();
    }



    public function destroy($id)
    {
        $result = $this->sendEmailService->canceljob($id);
        return WebResponse::redirect()->toRoute('admin.newsletters.send.index')->go();
    }
}
