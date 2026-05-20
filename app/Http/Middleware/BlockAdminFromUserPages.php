<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockAdminFromUserPages
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Jika user adalah admin dan mencoba akses route user yang diblokir
        if ($user && $user->role === 'admin') {
            $blockedRoutes = [
                '/',                           // Home page
                '/profil',                     // Profile user
                '/create-article',             // Create article (user version)
                '/explore',                    // Explore page
                '/article/',                   // Article detail (user version)
                // Jangan blokir '/profile' karena admin perlu edit profile mereka
            ];

            // Cek apakah current path mengandung route yang diblokir
            foreach ($blockedRoutes as $blockedRoute) {
                if (str_contains($request->path(), $blockedRoute) || $request->is($blockedRoute)) {
                    return redirect()->route('admin.dashboard');
                }
            }

            // Blokir route names tertentu juga
            $blockedRouteNames = [
                'home',
                'profil',
                'create-article',
                'explore',
                'article.show',
            ];

            if (in_array($request->route()?->getName(), $blockedRouteNames)) {
                return redirect()->route('admin.dashboard');
            }
        }

        return $next($request);
    }
}