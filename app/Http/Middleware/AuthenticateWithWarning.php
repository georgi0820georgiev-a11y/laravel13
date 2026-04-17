<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

class AuthenticateWithWarning extends Authenticate
{
    protected function unauthenticated($request, array $guards)
    {
        if ($request->hasSession() && ! $request->expectsJson()) {
            $request->session()->flash('warning', 'You must log in before you can favorite, like, or comment on movies.');
        }

        parent::unauthenticated($request, $guards);
    }

    protected function redirectTo(Request $request)
    {
        return route('login');
    }
}
