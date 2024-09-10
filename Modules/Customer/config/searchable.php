<?php


use Modules\Customer\Models\Customer;

return [
    [
        'name' => 'customers',
        'model' => Customer::class,
        'columns' => ['title', 'body'],
        'permissions' => ['client-panel']
    ],



];
