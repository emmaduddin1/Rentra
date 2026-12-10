<?php

namespace App\Support;

use Illuminate\Http\Request;

class Analytics
{
    public static function measurementId(Request $request): ?string
    {
        $id = config('seo.ga4_measurement_id');

        return Seo::production($request) && is_string($id) && preg_match('/^G-[A-Z0-9]+$/D', $id)
            ? $id
            : null;
    }
}
