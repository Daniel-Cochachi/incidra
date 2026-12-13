<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response
    {
        $usuario = request()->user();

        if(!$usuario){
            return redirect()->route('login');
        }

        if(!in_array($usuario->rol->value, $roles,true)){
            abort(403, 'no tienes permisos para acceder.');
        }

        return $next($request);
    }
}
