<?php

/*
|--------------------------------------------------------------------------
| Store details
|--------------------------------------------------------------------------
|
| The one place to edit the details that appear on the About, Contact,
| Privacy and Terms pages. Every value can also be set from the .env file.
| Anything left empty is simply not shown on the page.
|
*/

return [

    // Where customers write to. Defaults to the address the store sends mail from.
    'contact_email' => env('STORE_CONTACT_EMAIL', env('MAIL_FROM_ADDRESS', '')),

    'contact_phone' => env('STORE_CONTACT_PHONE', ''),

    'address' => env('STORE_ADDRESS', ''),

    'support_hours' => env('STORE_SUPPORT_HOURS', ''),

];
