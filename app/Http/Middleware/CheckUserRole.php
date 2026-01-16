<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use App\Constants\Constants;
use App\Models\Role;

class CheckUserRole
{

    public function handle(Request $request, Closure $next)
    {
        if(!auth()->user())
            return redirect('index');

        if (auth()->user()->role_id == Role::where('name', Constants::ADMIN_ROLE)->first()->id)
            return $next($request);

        return redirect('index');
    }
}
