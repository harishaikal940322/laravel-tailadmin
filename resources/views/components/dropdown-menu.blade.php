@props([
    'align' => 'right',
])

@php
$alignClass = $align === 'left'
    ? 'left-0 origin-top-left'
    : 'right-0 origin-top-right';
@endphp

<div class="relative inline-block" x-data="{ open: false }" @click.outside="open = false">

    @if(isset($trigger))
        <div @click="open = !open">{{ $trigger }}</div>
    @else
        <button
            @click="open = !open"
            type="button"
            class="inline-flex items-center rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition"
            aria-haspopup="true"
            :aria-expanded="open"
        >
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 3a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM10 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM11.5 15.5a1.5 1.5 0 10-3 0 1.5 1.5 0 003 0z"/>
            </svg>
        </button>
    @endif

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click="open = false"
        class="absolute z-20 mt-1 min-w-[10rem] rounded-xl border border-gray-200 bg-white py-1.5 shadow-lg {{ $alignClass }}"
        style="display: none;"
    >
        {{ $slot }}
    </div>

</div>
