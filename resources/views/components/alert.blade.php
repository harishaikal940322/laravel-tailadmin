@props([
    'type'        => 'info',
    'title'       => null,
    'dismissible' => false,
])

@php
$styles = [
    'info'    => ['wrap' => 'bg-blue-50 border-blue-200 text-blue-800',   'icon' => '💙'],
    'success' => ['wrap' => 'bg-green-50 border-green-200 text-green-800', 'icon' => '✅'],
    'warning' => ['wrap' => 'bg-yellow-50 border-yellow-200 text-yellow-800', 'icon' => '⚠️'],
    'danger'  => ['wrap' => 'bg-red-50 border-red-200 text-red-800',       'icon' => '❌'],
];
$s    = $styles[$type] ?? $styles['info'];
$wrap = $s['wrap'];
$icon = $s['icon'];
@endphp

<div
    @if($dismissible) x-data="{ show: true }" x-show="show" x-transition @endif
    {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-lg border p-4 text-sm $wrap"]) }}
    role="alert"
>
    <span class="shrink-0 text-base leading-none mt-0.5" aria-hidden="true">{{ $icon }}</span>

    <div class="flex-1 min-w-0">
        @if($title)
            <p class="font-semibold mb-0.5">{{ $title }}</p>
        @endif
        <div class="leading-relaxed">{{ $slot }}</div>
    </div>

    @if($dismissible)
        <button
            @click="show = false"
            class="shrink-0 ml-2 rounded p-0.5 opacity-60 hover:opacity-100 transition"
            aria-label="Dismiss"
        >
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/>
            </svg>
        </button>
    @endif
</div>
