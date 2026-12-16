<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Shop admin sign-in
    |--------------------------------------------------------------------------
    |
    | Filament signs in with this account. Customers stay out of /admin.
    | Change the password before the shop is public.
    |
    */

    'email' => env('ADMIN_EMAIL', 'admin@jaja-shop.test'),

    'password' => env('ADMIN_PASSWORD', 'admin'),

];
