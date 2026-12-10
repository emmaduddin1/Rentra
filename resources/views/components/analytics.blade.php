@props(['event' => null])

@php
    $measurementId = \App\Support\Analytics::measurementId(request());
@endphp

@if ($measurementId !== null)
    @php
        $event = session()->pull('analytics_event') ?? $event;
        $signup = auth()->check() ? session()->pull('analytics_signup') : null;
    @endphp
    <div data-tenantism-analytics data-measurement-id="{{ $measurementId }}" data-event="{{ $event }}" @if ($signup) data-signup="{{ $signup }}" @endif class="mt-3 text-xs text-slate-600">
        <button type="button" class="link-muted" data-analytics-settings hidden>{{ __('Analytics preferences') }}</button>
        <div data-analytics-options hidden>
            <p>{{ __('Allow optional Google Analytics to measure how Tenantism is used?') }}</p>
            <button type="button" class="link-muted mt-1 mr-3" data-analytics-decision="yes">{{ __('Allow analytics') }}</button>
            <button type="button" class="link-muted mt-1" data-analytics-decision="no">{{ __('Decline analytics') }}</button>
        </div>
    </div>
@endif
