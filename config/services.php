<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'google_maps' => [
        'api_key' => env('GOOGLE_MAPS_API_KEY'),
    ],

    'myfatoorah' => [
        'token' => env('MYFATOORAH_TOKEN' , 'W36hIKlkus-VwMwAosTmomZH3WFBbdzq5Iaswigx_wv5BWlEs9guMwKvq4bC18rxwEkyMypPMmldkqK1F4i1nA-5AbkA3Nu35mD8YHgDQ-8pYqzWKKZbbOOAeOdg5T6D0ZDE9_PAKc9UqKXq-2qLh8JE89kkKhYn-Nrarnk0jLjAY4wz3LPMhmxH1cRydhV58ZwL-QoVRR7zEauOLYSwL3XOetoB70_HCYUVWNA-pTQurLZntyaeDuXuSDt2kaJxKG39KQ3B4MlVZqOvBvHF72wkYre1I4C50RQcWAwcc_iNGBoytjsfHWwBV9n837DMOQXCDrrdh4qyyNqUxDWMQ4JpCagEqg0qP3n2KaaXL86jbCoYs-yugWbt4-j7oPIeg5LVHOEM287JGbutU6zdXZb-jOKLlapeGnAMYbPnewxracDpU_RfrMJ-fOJ7fF3u5yqem5Iw_cMNXRoyt6T0_8vUJJNngE4H6I9sSwwVkLNk5FHeL7nBhKc119eSZDwlfNhKFlMxTuSxDaTyl8zUvsZ-zywsu6sGt1vQ8vBvoqIVV3BG9XuE4nD8yl2BMI3crngrsGhU_Vs4ZBJPYVEerKxkzGOoVE5FWxDb-uLL64GH2YLnVRZOOSXmqwht80Z3xCbKEYvTDeQm8nNqgenZhbWCbu9-DPUdV1eXwnjhwrX0jux-'),
        'test_mode' => env('MYFATOORAH_TEST_MODE', true),
        'country_iso' => 'SAU',
        'currency_iso' => 'SAR',
        'language' => 'ar',
        'mobile_country_code' => '+966',
        'notification_option' => 'Lnk', // Lnk for payment link, SMS for SMS, EML for email
    ],

];
