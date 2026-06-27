<?php

namespace App\Http\Responses;

use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class RegisterViewResponse implements \Laravel\Fortify\Contracts\RegisterViewResponse
{
    public function toResponse($request): Response
    {
        return Inertia::render('Auth/Register', [
            'errors' => session('errors')?->all() ?? [],
        ])->toResponse($request);
    }
}
