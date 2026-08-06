<?php

use App\Providers\FortifyServiceProvider;
use Laravel\Fortify\Features;

return [
    'guard' => 'web',
    'passwords' => 'users',
    'username' => 'email',
    'email' => 'email',
    'lowercase_usernames' => true,
    'home' => '/',
    'redirects' => [
        'register' => '/client/dashboard',
        'logout' => '/login',
    ],
    'prefix' => '',
    'domain' => null,
    'middleware' => ['web'],
    'limiters' => [
        'login' => null,
        'two-factor' => null,
    ],
    'views' => true,
    'features' => [
        Features::registration(),
        Features::resetPasswords(),
        Features::emailVerification(),
        Features::updateProfileInformation(),
        Features::updatePasswords(),
        // Features::twoFactorAuthentication(['confirm' => true, 'confirmPassword' => true]),
    ],
];
