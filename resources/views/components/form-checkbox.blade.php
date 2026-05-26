@props([
    'name',
    'id'       => null,
    'label'    => null,
    'value'    => '1',
    'checked'  => false,
    'required' => false,
    'error'    => null,
    'disabled' => false,
])

@php $inputId = $id ?? $name; @endphp

<div class="space-y-1">
    <div class="flex items-start gap-2">
        <div class="flex h-5 items-center">
            <input
                type="checkbox"
                id="{{ $inputId }}"
                name="{{ $name }}"
                value="{{ $value }}"
                {{ $attributes->merge([
                    'class' => 'h-4 w-4 rounded border-gray-300 text-indigo-600
                                focus:ring-2 focus:ring-indigo-500 focus:ring-offset-0
                                disabled:cursor-not-allowed disabled:opacity-50'
                ]) }}
                @checked(old($name, $checked))
                @disabled($disabled)
            />
        </div>
        @if($label)
            <label for="{{ $inputId }}" class="block text-sm text-gray-700 leading-5 cursor-pointer">
                {{ $label }}
                @if($required)
                    <span class="text-red-500 ml-0.5">*</span>
                @endif
            </label>
        @endif
    </div>

    @if($error)
        <p class="text-xs text-red-600 mt-1">{{ $error }}</p>
    @endif
</div>
