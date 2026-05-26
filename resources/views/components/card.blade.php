@props([
    'padding' => true,
    'shadow'  => true,
])

<div {{ $attributes->merge([
    'class' => 'rounded-xl border border-gray-200 bg-white '
             . ($shadow ? 'shadow-sm ' : '')
]) }}>

    @isset($header)
        <div class="border-b border-gray-200 px-5 py-4">
            {{ $header }}
        </div>
    @endisset

    <div @class(['p-5' => $padding])>
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="rounded-b-xl border-t border-gray-200 bg-gray-50 px-5 py-4">
            {{ $footer }}
        </div>
    @endisset

</div>
