<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Middleware = "អ្នកយាមទ្វារ" ដែលពិនិត្យមុនពេល Request ទៅដល់ Controller
// AdminOnly អនុញ្ញាតឱ្យតែ admin ចូលបាន; គ្រូនឹងឃើញ Error 403
class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'ទំព័រនេះសម្រាប់តែអ្នកគ្រប់គ្រង (Admin) ប៉ុណ្ណោះ។');
        }

        return $next($request);
    }
}
