<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Manda con 301 cualquier visita a www.<dominio> al dominio principal (APP_URL),
 * para que Google vea una sola versión del sitio.
 */
class DominioCanonico
{
    public function handle(Request $request, Closure $next): Response
    {
        $principal = parse_url((string) config('app.url'), PHP_URL_HOST);

        if ($principal && $request->getHost() === 'www.' . $principal) {
            return redirect()->to(rtrim((string) config('app.url'), '/') . $request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
