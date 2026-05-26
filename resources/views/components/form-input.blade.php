@props([
    'name',
    'id'       => null,
    'type'     => 'text',
    'label'    => null,
    'value'    => null,
    'required' => false,
    'error'    => null,
    'disabled' => false,
    'hint'     => null,
    'prefix'   => null,
])

@php $inputId = $id ?? $name; @endphp

<div class="space-y-1">
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required) <span class="text-red-500 ml-0.5">*</span> @endif
        </label>
    @endif

    <div @class(['flex rounded-lg shadow-sm' => $prefix, 'relative' => !$prefix])>
        @if($prefix)
            <span class="inline-flex items-center rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 px-3 text-sm text-gray-500">
                {{ $prefix }}
            </span>
        @endif

        <input
            type="{{ $type }}"
            id="{{ $inputId }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            {{ $attributes->merge([
                'class' => 'block w-full px-3 py-2 text-sm bg-white text-gray-900
                            placeholder:text-gray-400 transition shadow-sm
                            focus:outline-none focus:ring-2
                            disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400 '
                            . ($prefix ? 'rounded-r-lg border border-gray-300 ' : 'rounded-lg border ')
                            . ($error
                                ? 'border-red-500 focus:ring-red-500 focus:border-red-500'
                                : 'border-gray-300 focus:ring-indigo-500 focus:border-indigo-500'),
            ]) }}
            @disabled($disabled)
        />
    </div>

    @if($hint && !$error)
        <p class="text-xs text-gray-500">{{ $hint }}</p>
    @endif

    @if($error)
        <p class="text-xs text-red-600">{{ $error }}</p>
    @endif
</div>
