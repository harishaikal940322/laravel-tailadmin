@props([
    'title',
    'description'  => null,
    'breadcrumbs'  => [],
])

<div class="mb-6">

    @if(count($breadcrumbs))
        <nav class="mb-2 flex flex-wrap items-center gap-1 text-xs text-gray-500" aria-label="Breadcrumb">
            @foreach($breadcrumbs as $i => $crumb)
                @if($i > 0)
                    <svg class="h-3 w-3 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
                    </svg>
                @endif

                @if(isset($crumb['url']))
                    <a href="{{ $crumb['url'] }}" class="hover:text-indigo-600 transition">{{ $crumb['label'] }}</a>
                @else
                    <span class="font-medium text-gray-800" aria-current="page">{{ $crumb['label'] }}</span>
                @endif
            @endforeach
        </nav>
    @endif

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $title }}</h1>
            @if($description)
                <p class="mt-1 text-sm text-gray-500">{{ $description }}</p>
            @endif
        </div>

        @if($slot->isNotEmpty())
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                {{ $slot }}
            </div>
        @endif
    </div>

</div>
