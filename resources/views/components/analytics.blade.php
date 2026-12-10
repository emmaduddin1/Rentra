@props(['event' => null])

@php
    $measurementId = config('seo.ga4_measurement_id');
    $event = session()->pull('analytics_event') ?? $event;
@endphp

@if (\App\Support\Seo::production(request()) && is_string($measurementId) && preg_match('/^G-[A-Z0-9]+$/D', $measurementId))
    <div data-tenantism-analytics data-measurement-id="{{ $measurementId }}" data-event="{{ $event }}" class="mt-3 text-xs text-slate-600">
        <button type="button" class="link-muted" data-analytics-settings hidden>{{ __('Analytics preferences') }}</button>
        <div data-analytics-options hidden>
            <p>{{ __('Allow optional Google Analytics to measure how Tenantism is used?') }}</p>
            <button type="button" class="link-muted mt-1 mr-3" data-analytics-decision="yes">{{ __('Allow analytics') }}</button>
            <button type="button" class="link-muted mt-1" data-analytics-decision="no">{{ __('Decline analytics') }}</button>
        </div>
    </div>
@endif
