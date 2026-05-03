<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditLogMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user() && $request->isMethod('POST') && $request->routeIs('login')) {
            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'login',
                'subject_type' => get_class($request->user()),
                'subject_id' => $request->user()->id,
                'meta' => ['email' => $request->user()->email],
                'ip_address' => $request->ip(),
            ]);
        }

        return $response;
    }
}
