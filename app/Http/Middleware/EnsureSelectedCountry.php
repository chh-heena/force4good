<?php

namespace App\Http\Middleware;

use App\Support\CountryContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSelectedCountry
{
    public function handle(Request $request, Closure $next): Response
    {
        $isCountrySelectionRoute = $request->routeIs('region.select') || $request->routeIs('region.select.store');

        if ($isCountrySelectionRoute) {
            return $next($request);
        }

        $sessionRegion = $request->session()->get('region');
        $userRegion = $request->user()?->region;

        if ($sessionRegion === null && $userRegion === null) {
            return redirect()->route('region.select');
        }

        $region = CountryContext::normalize($sessionRegion ?? $userRegion ?? CountryContext::INDIA);
        $request->session()->put('region', $region);

        return $next($request);
    }
}
