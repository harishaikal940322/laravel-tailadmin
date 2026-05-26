@props([
    'icon'        => '📭',
    'title'       => 'No records found',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center py-14 px-4 text-center']) }}>

    @if(isset($iconSlot))
        <div class="mb-4 text-gray-300">{{ $iconSlot }}</div>
    @else
        <div class="mb-4 text-5xl leading-none" aria-hidden="true">{{ $icon }}</div>
    @endif

    <h3 class="text-sm font-semibold text-gray-900">{{ $title }}</h3>

    @if($description)
        <p class="mt-1 text-sm text-gray-500 max-w-xs">{{ $description }}</p>
    @endif

    @if($slot->isNotEmpty())
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif

</div>
