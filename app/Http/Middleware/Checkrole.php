<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Checkrole {

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
{
    if (!auth()->check()) {
        return redirect('login');
    }

    $userRole = auth()->user()->role;

    // Tambahkan trim() untuk menghindari error karena spasi di database
    if (in_array(trim($userRole), $roles)) {
        return $next($request);
    }

    abort(403, 'ANDA TIDAK MEMILIKI HAK AKSES KE HALAMAN INI');
}
    }


