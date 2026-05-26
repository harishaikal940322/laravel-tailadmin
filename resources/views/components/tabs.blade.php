@props([
    'tabs',
    'default' => null,
])

@php
$defaultTab = $default ?? ($tabs[0]['id'] ?? '');
@endphp

<div x-data="{ activeTab: '{{ $defaultTab }}' }">

    <div class="border-b border-gray-200">
        <nav class="-mb-px flex gap-1 overflow-x-auto px-1" aria-label="Tabs">
            @foreach($tabs as $tab)
                <button
                    type="button"
                    @click="activeTab = '{{ $tab['id'] }}'"
                    :class="activeTab === '{{ $tab['id'] }}'
                        ? 'border-indigo-500 text-indigo-600'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="shrink-0 border-b-2 px-4 py-3 text-sm font-medium transition whitespace-nowrap"
                    :aria-selected="activeTab === '{{ $tab['id'] }}'"
                    role="tab"
                >
                    @if(isset($tab['icon']))
                        <span class="mr-1.5">{{ $tab['icon'] }}</span>
                    @endif
                    {{ $tab['label'] }}
                    @if(isset($tab['count']))
                        <span class="ml-2 rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600"
                              :class="activeTab === '{{ $tab['id'] }}' ? 'bg-indigo-100 text-indigo-600' : ''">
                            {{ $tab['count'] }}
                        </span>
                    @endif
                </button>
            @endforeach
        </nav>
    </div>

    <div class="mt-5">
        {{ $slot }}
    </div>

</div>
