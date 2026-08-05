<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class RequestPasswordResetLinkViewResponse implements \Laravel\Fortify\Contracts\RequestPasswordResetLinkViewResponse
{
    public function toResponse($request): Response
    {
        return Inertia::render('Auth/ForgotPassword', [
            'errors' => session('errors')?->all() ?? [],
            'status' => session('status'),
        ])->toResponse($request);
    }
}
