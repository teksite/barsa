<?php

namespace Modules\Newsletter\Http\Controllers\Services;

use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceWrapper;
use Modules\Newsletter\Jobs\SendEmailByNewsletterJob;
use Modules\Newsletter\Models\Newsletter;


class SendEmailsService
{
    //use HasTrash;
    //const model = Module::class;

    public function getAllJobs()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(function () {

                $query = DB::table('job_batches')->where('name', 'newsletter');

                if ($orderBy = request()->get('order') ?? 'id') {
                    $sort = match (request()->get('sort')) {
                        'desc' => 'desc',
                        default => 'asc'
                    };
                    if (Schema::hasColumn('job_batches', $orderBy)) {
                        $query = $query ? $query->orderBy($orderBy, $sort) : $query;
                    }
                }

                $query = $query->paginate();

                return $query;

            });
        });
    }

    public function sendEmails(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {

            $title = $inputs['title'];
            $content = $inputs['content'];

            $emails = Newsletter::query()->select('email')->pluck('email')->toArray();

            $jobBatch = collect([]);

            foreach ($emails as $email) {
                $jobBatch->push(new SendEmailByNewsletterJob($email, $title, $content));
            }
            return Bus::batch($jobBatch)->catch(function (\Throwable $exception) {
                Log::error($exception->getMessage());
            })->onQueue('newsletter')->before(function (Batch $batch) {
                // The batch has been created but no jobs have been added...
            })->progress(function (Batch $batch) {
                // A single job has completed successfully...
            })->then(function (Batch $batch) {
                // All jobs completed successfully...
            })->catch(function (Batch $batch, \Throwable $e) {
                // First batch job failure detected...
            })->finally(function (Batch $batch) {
                // The batch has finished executing...
            })->name('newsletter')->dispatch();
        });
    }


    public function retryJob($id)
    {
        return app(ServiceWrapper::class)(function () use ($id) {
            $batch = Bus::findBatch($id);
            if ($batch) Artisan::call("queue:retry-batch $id");
        });
    }

    public function canceljob($id)
    {
        return app(ServiceWrapper::class)(function () use ($id) {
            $batch = Bus::findBatch($id);
            $batch?->cancel();
        });
    }

}
