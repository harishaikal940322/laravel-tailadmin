@props([
    'headers'        => [],
    'sortCol'        => null,
    'sortDir'        => 'asc',
    'perPage'        => 10,
    'paginator'      => null,
    'searchable'     => true,
    'perPageOptions' => [10, 25, 50, 100],
])

<div class="space-y-4">

    <div class="flex flex-wrap items-center justify-between gap-3">

        @if($searchable)
        <div class="relative w-64">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.197 5.197a7.5 7.5 0 0 0 10.606 10.606Z" />
                </svg>
            </div>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search..."
                class="block w-full rounded-lg border border-gray-300 bg-white py-2 pl-9 pr-3 text-sm
                       text-gray-900 shadow-sm placeholder:text-gray-400
                       focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
            />
        </div>
        @endif

        <div class="flex items-center gap-2 text-sm text-gray-600">
            <span>Show</span>
            <select
                wire:model.live="perPage"
                class="rounded-md border border-gray-300 bg-white px-2 py-1.5 text-sm shadow-sm
                       focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
            >
                @foreach($perPageOptions as $n)
                    <option value="{{ $n }}" @selected($perPage == $n)>{{ $n }}</option>
                @endforeach
            </select>
            <span>entries</span>
        </div>
    </div>

    <div class="relative overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
        <div wire:loading.flex class="absolute inset-0 z-10 items-center justify-center bg-white/60 backdrop-blur-sm">
            <svg class="h-6 w-6 animate-spin text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
        </div>

        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    @foreach($headers as $col)
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 whitespace-nowrap">
                            @if($col['sortable'] ?? false)
                                <button
                                    wire:click="sort('{{ $col['key'] }}')"
                                    class="inline-flex items-center gap-1 transition hover:text-gray-900"
                                >
                                    {{ $col['label'] }}
                                    @if($sortCol === $col['key'])
                                        <span class="text-indigo-500 text-xs">
                                            {{ $sortDir === 'asc' ? '↑' : '↓' }}
                                        </span>
                                    @else
                                        <span class="text-gray-300 text-xs">↕</span>
                                    @endif
                                </button>
                            @else
                                {{ $col['label'] }}
                            @endif
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if($paginator)
        <div class="flex flex-wrap items-center justify-between gap-3 text-sm text-gray-600">
            @if($paginator->total() > 0)
                <span>
                    Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}
                    of {{ $paginator->total() }} results
                </span>
            @else
                <span>No results found.</span>
            @endif

            @if($paginator->hasPages())
                {{ $paginator->links() }}
            @endif
        </div>
    @endif

</div>
