<?php


use Modules\Documentary\Models\Document;

return [
    [
        'name' => 'documentaries',
        'model' => Document::class,
        'columns' => ['title', 'body'],
        'relations' => ['tags'],

    ],

];
