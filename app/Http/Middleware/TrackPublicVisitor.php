<?php

namespace App\Http\Middleware;

use App\Models\PublicVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPublicVisitor
{
    /**
     * Handle an incoming request.
     *
     * Live online tabs continue using /api/visitor-ping and /api/visitor-leave,
     * while persistent daily total visitors are recorded cleanly on valid public GET hits.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && $response->getStatusCode() < 400) {
            PublicVisit::recordFromRequest($request, issueCookieIfMissing: true);
        }

        return $response;
    }
}
