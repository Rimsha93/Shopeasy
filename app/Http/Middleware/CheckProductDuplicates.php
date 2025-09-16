<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckProductDuplicates
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function handle($request, $next)
    {
        if ($request->isMethod('post')) {
            $duplicate = Product::where('name', $request->name)
                        ->orWhere('description', $request->description)
                        ->exists();
                        
            if ($duplicate) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['duplicate' => 'This product already exists.']);
            }
        }
        
        return $next($request);
    }
}