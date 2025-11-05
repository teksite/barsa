<?php

namespace Lareon\CMS\App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

class SetLanguage
{
    protected array $supportedLocales = ['fa', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $subdomain = explode('.', $host)[0];

        $localeFromSubdomain = in_array($subdomain, $this->supportedLocales)  ? $subdomain : null;

        $cookieName = $this->getCookieName($request);
        $localeFromCookie = $request->cookie($cookieName, 'fa');

        $locale = $localeFromCookie
            ?? $localeFromSubdomain
            ?? config('app.fallback_locale', 'fa');

        App::setLocale($locale);
        Config::set('app.locale', $locale);

        return $next($request);
    }

    private function getCookieName(Request $request): string
    {
        return match (true) {
            $request->routeIs('admin.*') => 'admin-lang',
            $request->routeIs('panel.*') => 'panel-lang',
            default => 'client-lang',
        };
    }
}
