@props([
    'name',
    'id'           => null,
    'label'        => null,
    'value'        => null,
    'rows'         => 4,
    'required'     => false,
    'error'        => null,
    'disabled'     => false,
    'hint'         => null,
    'maxlength'    => null,
    'resizable'    => true,
])

@php $inputId = $id ?? $name; @endphp

<div class="space-y-1" @if($maxlength) x-data="{ count: {{ strlen(old($name, $value ?? '')) }} }" @endif>
    @if($label)
        <div class="flex items-center justify-between">
            <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-700">
                {{ $label }}
                @if($required) <span class="text-red-500 ml-0.5">*</span> @endif
            </label>
            @if($maxlength)
                <span class="text-xs text-gray-400">
                    <span x-text="count">{{ strlen(old($name, $value ?? '')) }}</span>/{{ $maxlength }}
                </span>
            @endif
        </div>
    @endif

    <textarea
        id="{{ $inputId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->merge([
            'class' => 'block w-full rounded-lg border px-3 py-2 text-sm bg-white text-gray-900
                        placeholder:text-gray-400 shadow-sm transition
                        focus:outline-none focus:ring-2
                        disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400 '
                        . (!$resizable ? 'resize-none ' : '')
                        . ($error
                            ? 'border-red-500 focus:ring-red-500 focus:border-red-500'
                            : 'border-gray-300 focus:ring-indigo-500 focus:border-indigo-500'),
        ]) }}
        @if($maxlength) maxlength="{{ $maxlength }}" x-on:input="count = $event.target.value.length" @endif
        @disabled($disabled)
    >{{ old($name, $value) }}</textarea>

    @if($hint && !$error)
        <p class="text-xs text-gray-500">{{ $hint }}</p>
    @endif

    @if($error)
        <p class="text-xs text-red-600">{{ $error }}</p>
    @endif
</div>
