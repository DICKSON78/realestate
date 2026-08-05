<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class VerifyEmailViewResponse implements \Laravel\Fortify\Contracts\VerifyEmailViewResponse
{
    public function toResponse($request): Response
    {
        return Inertia::render('Auth/VerifyEmail', [
            'errors' => session('errors')?->all() ?? [],
            'status' => session('status'),
        ])->toResponse($request);
    }
}
