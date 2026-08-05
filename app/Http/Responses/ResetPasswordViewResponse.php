<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class ResetPasswordViewResponse implements \Laravel\Fortify\Contracts\ResetPasswordViewResponse
{
    public function toResponse($request): Response
    {
        return Inertia::render('Auth/ResetPassword', [
            'token' => $request->route('token'),
            'email' => $request->email,
            'errors' => session('errors')?->all() ?? [],
            'status' => session('status'),
        ])->toResponse($request);
    }
}
