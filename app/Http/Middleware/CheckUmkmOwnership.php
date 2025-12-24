<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUmkmOwnership
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        if ($user->isAdmin()) {
            return $next($request);
        }

        // For UMKM owner, check if they have an UMKM
        if ($user->isUmkmOwner() && !$user->umkm) {
            // If accessing product routes, redirect to create UMKM first
            if ($request->routeIs('owner.products.*')) {
                return redirect()->route('owner.umkm.create')
                    ->with('warning', 'Anda harus membuat UMKM terlebih dahulu sebelum menambahkan produk.');
            }
        }

        return $next($request);
    }
}
