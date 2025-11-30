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