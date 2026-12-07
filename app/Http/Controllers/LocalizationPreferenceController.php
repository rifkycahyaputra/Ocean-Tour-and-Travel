<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class LocalizationPreferenceController extends Controller
{
    public function redirectRoot(Request $request): RedirectResponse
    {
        $localePreference = $request->session()->get('locale_preference');

        if (is_string($localePreference) && in_array($localePreference, ['id', 'en'], true)) {
            return redirect()->route('home', ['locale' => $localePreference]);
        }

        $legacyLocale = $request->session()->get('locale');
        $detectedCountry = $request->session()->get('detected_country');
        $legacyDefaultLocale = is_string($detectedCountry) && strtoupper($detectedCountry) !== 'ID'
            ? 'en'
            : 'id';

        if (
            is_string($legacyLocale)
            && in_array($legacyLocale, ['id', 'en'], true)
            && $legacyLocale !== $legacyDefaultLocale
        ) {
            return redirect()->route('home', ['locale' => $legacyLocale]);
        }

        $locale = is_string($detectedCountry) && strtoupper($detectedCountry) !== 'ID'
            ? 'en'
            : 'id';

        return redirect()->route('home', ['locale' => $locale]);
    }

    public function updateLocale(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, ['id', 'en'], true), 404);

        $request->session()->put('locale_preference', $locale);
        $request->session()->put('locale', $locale);
        $request->session()->put('customer_category', $locale === 'en' ? 'wna' : 'wni');
        App::setLocale($locale);

        return redirect()->to($this->localizedReferer($request, $locale));
    }

    private function localizedReferer(Request $request, string $locale): string
    {
        $referer = $request->headers->get('referer');
        $refererParts = is_string($referer) ? parse_url($referer) : false;

        if (
            ! is_array($refererParts)
            || ! isset($refererParts['scheme'], $refererParts['host'])
            || isset($refererParts['user'])
            || isset($refererParts['pass'])
        ) {
            return route('home', ['locale' => $locale], absolute: false);
        }

        $refererOrigin = strtolower(
            $refererParts['scheme'].'://'.$refererParts['host']
            .(isset($refererParts['port']) ? ':'.$refererParts['port'] : ''),
        );

        if ($refererOrigin !== strtolower($request->getSchemeAndHttpHost())) {
            return route('home', ['locale' => $locale], absolute: false);
        }

        $path = $refererParts['path'] ?? '/';

        if (! str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return route('home', ['locale' => $locale], absolute: false);
        }

        $pathSegments = explode('/', trim($path, '/'));
        if (! in_array($pathSegments[0] ?? null, ['id', 'en'], true)) {
            return route('home', ['locale' => $locale], absolute: false);
        }

        array_shift($pathSegments);
        $localizedPath = '/'.$locale.($pathSegments === [] ? '' : '/'.implode('/', $pathSegments));

        try {
            $matchedRoute = Route::getRoutes()->match(Request::create($localizedPath, 'GET'));
        } catch (NotFoundHttpException) {
            return route('home', ['locale' => $locale], absolute: false);
        }

        $routeName = $matchedRoute->getName();
        $allowedRoutes = ['home', 'about', 'transportation', 'testimonial', 'tours.index', 'tours.filter', 'tours.show'];
        if (! is_string($routeName) || ! in_array($routeName, $allowedRoutes, true)) {
            return route('home', ['locale' => $locale], absolute: false);
        }

        $parameters = $matchedRoute->parameters();
        if ($routeName === 'tours.show' && ! Tour::query()->active()->where('slug', $parameters['slug'] ?? '')->exists()) {
            return route('home', ['locale' => $locale], absolute: false);
        }

        $query = [];
        if (isset($refererParts['query'])) {
            parse_str($refererParts['query'], $query);
        }

        return route($routeName, [...$query, ...$parameters], absolute: false);
    }
}
