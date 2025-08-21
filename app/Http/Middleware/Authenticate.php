<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {

        if (!$request->expectsJson()) {

            if (preg_match('/dashboard/i',url()->current())) {

                return route('admin.login');
            }
            else if(preg_match('/api/i',url()->current())) {
                return route('api.auth');
            }

        }
        else

            return route('home');
    }
}
