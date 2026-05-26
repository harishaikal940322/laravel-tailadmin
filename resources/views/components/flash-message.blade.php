@php
$types = [
    'success' => [
        'bg'   => 'bg-green-50 border-green-200',
        'icon' => 'text-green-500',
        'text' => 'text-green-800',
        'svg'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />',
    ],
    'error' => [
        'bg'   => 'bg-red-50 border-red-200',
        'icon' => 'text-red-500',
        'text' => 'text-red-800',
        'svg'  => '<path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />',
    ],
    'warning' => [
        'bg'   => 'bg-yellow-50 border-yellow-200',
        'icon' => 'text-yellow-500',
        'text' => 'text-yellow-800',
        'svg'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />',
    ],
    'info' => [
        'bg'   => 'bg-blue-50 border-blue-200',
        'icon' => 'text-blue-500',
        'text' => 'text-blue-800',
        'svg'  => '<path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zm-9-3.75h.008v.008H12V8.25z" />',
    ],
];

$flashTypes = ['success', 'error', 'warning', 'info'];
@endphp

@foreach($flashTypes as $type)
    @if(session()->has($type))
        @php $t = $types[$type]; @endphp
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 5000)"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="mb-3 flex items-start gap-3 rounded-lg border px-4 py-3 shadow-sm {{ $t['bg'] }}"
            role="alert"
        >

            <svg class="mt-0.5 h-5 w-5 shrink-0 {{ $t['icon'] }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                {!! $t['svg'] !!}
            </svg>

            <p class="flex-1 text-sm font-medium {{ $t['text'] }}">
                {{ session($type) }}
            </p>

            <button
                @click="show = false"
                class="shrink-0 rounded p-0.5 transition hover:bg-black/10"
                aria-label="Dismiss"
            >
                <svg class="h-4 w-4 {{ $t['icon'] }}" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/>
                </svg>
            </button>
        </div>
    @endif
@endforeach
