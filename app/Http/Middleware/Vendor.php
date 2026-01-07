<?php
namespace App\Http\Middleware;

use Closure;

class Vendor
{
    public function handle($request, Closure $next)
    {
        if(auth()->check() && auth()->user()->role == 'vendor'){
            return $next($request);
        }

        session()->flash('error','Access denied.');
        return redirect('/');
    }
}
