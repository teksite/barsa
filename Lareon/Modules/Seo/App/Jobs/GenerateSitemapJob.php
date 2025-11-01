<?php

namespace Lareon\Modules\Seo\App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Lareon\Modules\Seo\App\Logic\SitemapLogic;

class GenerateSitemapJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;

    public $tries = 3;

    public function backoff(): array
    {
        return [5, 30, 120]; // retry after 5s, 30s, 2min
    }

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        $this->onQueue('medium');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (cache()->get('sitemap:generating')) {
            return;
        }
        cache()->put('sitemap:generating', true, now()->addMinutes(10));

        try {
            (new SitemapLogic)->generateSitemaps();
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
        }
        finally {
            cache()->forget('sitemap:generating');
        }
    }
}
