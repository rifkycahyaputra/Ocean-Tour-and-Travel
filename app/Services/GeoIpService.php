<?php

namespace App\Services;

use Illuminate\Http\Request;

class GeoIpService
{
    /**
     * Read the country code supplied by Hostinger's GeoIP integration.
     */
    public function countryCode(Request $request): ?string
    {
        $visitorIp = $request->ip();

        if (filter_var(
            $visitorIp,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE,
        ) === false) {
            return null;
        }

        $countryCode = $request->server('GEOIP_COUNTRY_CODE') ?? getenv('GEOIP_COUNTRY_CODE');

        if (! is_string($countryCode)) {
            return null;
        }

        $countryCode = strtoupper(trim($countryCode));

        return preg_match('/\A[A-Z]{2}\z/', $countryCode) === 1 ? $countryCode : null;
    }
}
