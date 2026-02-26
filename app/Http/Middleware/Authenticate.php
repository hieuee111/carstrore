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
        return $request->expectsJson() ? null : route('admin.login');
        // if (! $request->expectsJson()) {
        //     if ($request->is('admin/*')) {
        //         return route('admin.login'); // Chuyển hướng admin
        //     }
        //     return route('cart'); // Chuyển hướng người dùng thường
        // }
        
    }
}
