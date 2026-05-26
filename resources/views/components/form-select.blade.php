@props([
    'name',
    'id'             => null,
    'options'        => [],
    'selected'       => null,
    'placeholder'    => '-- Select --',
    'label'          => null,
    'required'       => false,
    'error'          => null,
    'disabled'       => false,
])

@php $inputId = $id ?? $name; @endphp

<div class="space-y-1">
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-0.5">*</span>
            @endif
        </label>
    @endif

    <select
        id="{{ $inputId }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'block w-full rounded-lg border px-3 py-2 text-sm shadow-sm
                        bg-white text-gray-900 transition
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                        disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400 '
                        . ($error ? 'border-red-500 focus:ring-red-500 focus:border-red-500'
                                  : 'border-gray-300'),
        ]) }}
        @disabled($disabled)
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $value => $text)
            <option value="{{ $value }}" @selected(old($name, $selected) == $value)>
                {{ $text }}
            </option>
        @endforeach
    </select>

    @if($error)
        <p class="text-xs text-red-600 mt-1">{{ $error }}</p>
    @endif
</div>
