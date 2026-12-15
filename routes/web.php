<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Lareon\Modules\Questionnaire\App\Notifications\NewFormSubmitNotifiaction;

Route::prefix('test')->group(function () {
    Route::get('/', function () {
        $content = [
            'subject' => 'test',
            'heading' => 'test email',
            'introduction' => 'this is a simple email',
            'explanation' => 'sdasdada',
        ];

        Notification::route('mail', 'sina.zangiband@gmail.com')
                    ->notify(
                        new NewFormSubmitNotifiaction($content)
                    );

        return 'Notification sent successfully.';
    });
});
