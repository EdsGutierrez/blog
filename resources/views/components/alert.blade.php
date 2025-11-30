
@props(['type' => 'info'])

{{-- @php
    switch ($type) {
        case 'info':
            $class = 'text-fg-brand-strong rounded-base bg-brand-softer';
            break;
        case 'danger':
            $class = 'text-fg-danger-strong rounded-base bg-danger-sof';
            break;
        case 'success':
            $class = 'text-fg-success-strong rounded-base bg-success-soft';
            break;
        case 'warning':
            $class = 'text-fg-warning rounded-base bg-warning-soft';
            break;
        case 'dark':
            $class = 'text-heading rounded-base bg-neutral-secondary-medium';
            break;

        default:
            $class = 'text-fg-brand-strong rounded-base bg-brand-softer';
            break;
    }
@endphp --}}
@php
    $wrapperClasses = match($type) {
        'danger'  => 'bg-red-50 border-red-200 text-red-800',
        'success' => 'bg-green-50 border-green-200 text-green-800',
        'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
        'info'    => 'bg-blue-50 border-blue-200 text-blue-800',
        'dark'    => 'bg-gray-800 border-gray-700 text-gray-100',
        default   => 'bg-blue-50 border-blue-200 text-blue-800',
    };

    $icon = match($type) {
        'danger'  => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z',
        'success' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'warning' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        'info'    => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'dark'    => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4',
        default   => '',
    };
@endphp

<div class="relative p-5 pr-12 rounded-lg border {{ $wrapperClasses }} shadow-sm">
    <!-- Icono -->
    <svg class="absolute right-4 top-5 w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
        <path d="{{ $icon }}" />
    </svg>

    <!-- Título (grande y con color correcto) -->
    @if($title || $this->has('title'))
        <h3 class="text-lg font-semibold mb-2 pr-8">
            {{ $title ?? $title }}
        </h3>
    @endif

    <!-- Contenido -->
    <div class="text-sm leading-relaxed">
        {{ $slot }}
    </div>
</div>