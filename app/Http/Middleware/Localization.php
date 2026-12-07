<?php

namespace App\Http\Middleware;

use App\Services\GeoIpService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class Localization
{
    private const LOCALIZED_ROUTES = [
        'home',
        'about',
        'transportation',
        'testimonial',
        'tours.index',
        'tours.filter',
        'tours.show',
        'tours.booking.whatsapp',
    ];

    public function __construct(private GeoIpService $geoIpService) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session();

        if ($session->missing('detected_country')) {
            $detectedCountry = $this->geoIpService->countryCode($request);
        } else {
            $detectedCountry = $session->get('detected_country');
        }

        if (! is_string($detectedCountry) || preg_match('/\A[A-Za-z]{2}\z/', $detectedCountry) !== 1) {
            $detectedCountry = null;
        } else {
            $detectedCountry = strtoupper($detectedCountry);
        }

        $session->put('detected_country', $detectedCountry);

        $route = $request->route();
        $routeName = $route?->getName();

        if (is_string($routeName) && in_array($routeName, self::LOCALIZED_ROUTES, true)) {
            $locale = $route->parameter('locale');
            abort_unless(is_string($locale) && in_array($locale, ['id', 'en'], true), 404);

            $session->put('locale', $locale);
            $session->put('customer_category', $locale === 'en' ? 'wna' : 'wni');
            URL::defaults(['locale' => $locale]);
            App::setLocale($locale);

            return $next($request);
        }

        $locale = $session->get('locale');
        if (! is_string($locale) || ! in_array($locale, ['id', 'en'], true)) {
            $locale = $detectedCountry !== null && $detectedCountry !== 'ID' ? 'en' : 'id';
        }

        URL::defaults(['locale' => $locale]);
        App::setLocale($locale);

        return $next($request);
    }
}
