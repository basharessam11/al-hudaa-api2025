<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],  // حدد المسارات المسموح بها

    'allowed_methods' => ['*'],  // السماح بأي طريقة HTTP

     'allowed_origins' => ['https://el-huda.vercel.app', 'https://admin.hoda-academy.com','http://127.0.0.1:8000'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],  // السماح بأي هيدر

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,  // السماح باستخدام الكوكيز

];
