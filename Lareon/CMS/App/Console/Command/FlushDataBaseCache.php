<?php

namespace Lareon\CMS\App\Console\Command;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class FlushDataBaseCache extends Command
{

    protected $signature = 'cache:flush-all';

    protected $description = 'clear expired database cache';

    protected Filesystem $files;


    public function handle(): int
    {
        $deleted = DB::table('cache')->where('expiration', '<', time())->delete();

        $this->info("Deleted {$deleted} expired cache item(s).");

        $cachePath = storage_path('framework/cache/data');
        $deletedFiles = 0;

        foreach (File::allFiles($cachePath) as $file) {
            if ($file->getMTime() < time()) { // یا شرط منقضی شدن دیگه
                File::delete($file->getRealPath());
                $deletedFiles++;
            }
        }

        $this->info("Deleted {$deletedFiles} old cache file(s).");

        return 0;
    }
}
