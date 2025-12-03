<?php

use Illuminate\Http\Request;

Route::post('/test', function (Request $request) {
    \Illuminate\Support\Facades\Log::info('ddddddddd');
    foreach ($request->all() as $key => $value) {
      Log::info($key );
      Log::info( $value);

      \Illuminate\Support\Facades\Log::info('------------');


    }

});
