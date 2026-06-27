<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class LoginViewResponse implements \Laravel\Fortify\Contracts\LoginViewResponse
{
    public function toResponse($request): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => true,
            'canRegister' => true,
            'errors' => session('errors')?->all() ?? [],
            'status' => session('status'),
        ])->toResponse($request);
    }
}
