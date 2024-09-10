<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Modules\Main\Http\Controllers\Services\BackupsServices;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class DatabaseBackupController extends Controller
{
    public function __construct(public BackupsServices $services)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:app-setting'),
        ];
    }
    public function index()
    {
      $result=$this->services->getAllTables();
      $tables=$result->data;
      return view('main::pages.admin.settings.backups',compact('tables'));
    }

    public function export(?string $table =null)
    {
       
    }





}
