@props([
    'name',
    'label'    => null,
    'options'  => [],
    'selected' => null,
    'required' => false,
    'error'    => null,
    'disabled' => false,
    'inline'   => false,
])

<div class="space-y-2">
    @if($label)
        <span class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-0.5">*</span>
            @endif
        </span>
    @endif

    <div class="{{ $inline ? 'flex flex-wrap gap-4' : 'space-y-2' }}">
        @foreach($options as $value => $optLabel)
            @php
                $text     = is_array($optLabel) ? $optLabel['label'] : $optLabel;
                $hint     = is_array($optLabel) ? ($optLabel['hint'] ?? null) : null;
                $radioId  = $name . '_' . $value;
                $isChecked = old($name, $selected) == $value;
            @endphp
            <div class="flex items-start gap-2">
                <div class="flex h-5 items-center">
                    <input
                        type="radio"
                        id="{{ $radioId }}"
                        name="{{ $name }}"
                        value="{{ $value }}"
                        {{ $attributes->merge([
                            'class' => 'h-4 w-4 border-gray-300 text-indigo-600
                                        focus:ring-2 focus:ring-indigo-500 focus:ring-offset-0
                                        disabled:cursor-not-allowed disabled:opacity-50'
                        ]) }}
                        @checked($isChecked)
                        @disabled($disabled)
                    />
                </div>
                <div>
                    <label for="{{ $radioId }}" class="block text-sm text-gray-700 leading-5 cursor-pointer">
                        {{ $text }}
                    </label>
                    @if($hint)
                        <p class="text-xs text-gray-400">{{ $hint }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    @if($error)
        <p class="text-xs text-red-600 mt-1">{{ $error }}</p>
    @endif
</div>
