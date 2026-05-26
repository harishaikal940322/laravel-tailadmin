@props([
    'items' => [],
])

<nav {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-1 text-sm text-gray-500']) }}
     aria-label="Breadcrumb">
    @foreach($items as $i => $item)
        @if($i > 0)
            <svg class="h-4 w-4 text-gray-400 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd"
                      d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z"
                      clip-rule="evenodd"/>
            </svg>
        @endif

        @if(isset($item['url']))
            <a href="{{ $item['url'] }}"
               class="hover:text-indigo-600 transition truncate max-w-[160px]"
               title="{{ $item['label'] }}">
                {{ $item['label'] }}
            </a>
        @else
            <span class="font-medium text-gray-800 truncate max-w-[200px]"
                  aria-current="page"
                  title="{{ $item['label'] }}">
                {{ $item['label'] }}
            </span>
        @endif
    @endforeach
</nav>
