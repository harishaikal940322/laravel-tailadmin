@props([
    'label',
    'value',
    'change'  => null,
    'trend'   => null,
    'icon'    => null,
    'color'   => 'indigo',
])

@php
$colors = [
    'indigo' => 'bg-indigo-50 text-indigo-600',
    'green'  => 'bg-green-50 text-green-600',
    'red'    => 'bg-red-50 text-red-600',
    'yellow' => 'bg-yellow-50 text-yellow-600',
    'blue'   => 'bg-blue-50 text-blue-600',
    'purple' => 'bg-purple-50 text-purple-600',
];
$iconCls = $colors[$color] ?? $colors['indigo'];

$trendColors = [
    'up'      => 'text-green-600',
    'down'    => 'text-red-600',
    'neutral' => 'text-gray-500',
];
$trendArrows = [
    'up'      => '↑',
    'down'    => '↓',
    'neutral' => '→',
];
$trendCls   = $trendColors[$trend] ?? 'text-gray-500';
$trendArrow = $trendArrows[$trend] ?? '';
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border border-gray-200 bg-white p-5 shadow-sm']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">{{ $label }}</p>
            <p class="mt-1.5 text-3xl font-bold text-gray-900 leading-none">{{ $value }}</p>

            @if($change)
                <p class="mt-2 flex items-center gap-1 text-xs font-medium {{ $trendCls }}">
                    @if($trendArrow) <span>{{ $trendArrow }}</span> @endif
                    <span>{{ $change }}</span>
                    <span class="font-normal text-gray-400">vs last period</span>
                </p>
            @endif
        </div>

        @if($icon)
            <div class="shrink-0 rounded-xl p-3 text-xl {{ $iconCls }}" aria-hidden="true">
                {{ $icon }}
            </div>
        @endif
    </div>

    @if($slot->isNotEmpty())
        <div class="mt-4 border-t border-gray-100 pt-4">
            {{ $slot }}
        </div>
    @endif
</div>
