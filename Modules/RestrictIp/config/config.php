<?php

return [
    'name' => 'RestrictIp',


        /*
        |--------------------------------------------------------------------------
        | White list
        |--------------------------------------------------------------------------
        |
        | this list are IPs which can access the app and send and get data
        | to allow every on except black list leave this empty
        |
        |
        */

        "white"=>[
            //
        ],

        /*
        |--------------------------------------------------------------------------
        | Black list
        |--------------------------------------------------------------------------
        |
        | this list are IPs which can con not access the app and send and get data
        | to allow every one leave this empty
        |
        |
        */


        "black"=>[
           // '127.0.0.1', #example
          //  ['127.0.1.2','127.0.1.3'], #example
          //'172.16.176.129'
        ],


];
