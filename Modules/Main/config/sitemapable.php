<?php


use App\Models\User;

return [
    'diver' => 'config',

   'mappables' => [
       [
           'file_name' => 'user_sitemap',
           'single' => [
               'model' => User::class,
               'driver' => 'config',

               'image' => [
                   'url_column' => 'avatar',
                   'title_column' => 'name',
               ],
               'priority' => 0.7,
               'changeFrequently_column' => 'updated_at'

           ],
       ],

   ]

];
