<?php

namespace Modules\Main\Http\Controllers\Services;

use Illuminate\Support\Facades\DB;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Nwidart\Modules\Facades\Module;


class BackupsServices
{
    public function getAllTables(): ServiceResult
    {
        return app(ServiceWrapper::class)(function (){
            $tablesQuery = DB::select('SHOW TABLES');
            $tables=[];
            foreach ($tablesQuery as $table) {
                $tables[]= array_values((array)$table)[0];
            }
            return $tables;
        });
    }

}
