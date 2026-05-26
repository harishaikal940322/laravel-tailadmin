@props([
    'name',
    'id'       => null,
    'label'    => null,
    'checked'  => false,
    'disabled' => false,
    'error'    => null,
    'hint'     => null,
])

@php $inputId = $id ?? $name; @endphp

<div class="space-y-1">
    <label class="inline-flex cursor-pointer items-center gap-3 @if($disabled) cursor-not-allowed opacity-60 @endif">

        <input
            type="checkbox"
            id="{{ $inputId }}"
            name="{{ $name }}"
            value="1"
            class="peer sr-only"
            @checked(old($name, $checked))
            @disabled($disabled)
            {{ $attributes->only(['wire:model', 'wire:model.live', 'x-model', '@change', 'wire:click']) }}
        />

        <div class="relative h-6 w-11 rounded-full bg-gray-200 transition-colors
                    peer-checked:bg-indigo-600
                    peer-disabled:cursor-not-allowed peer-disabled:opacity-50
                    after:absolute after:left-[2px] after:top-[2px]
                    after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow
                    after:transition-transform
                    peer-checked:after:translate-x-5">
        </div>

        @if($label)
            <span class="text-sm font-medium text-gray-700 select-none">{{ $label }}</span>
        @endif
    </label>

    @if($hint && !$error)
        <p class="text-xs text-gray-500 ml-14">{{ $hint }}</p>
    @endif

    @if($error)
        <p class="text-xs text-red-600 ml-14">{{ $error }}</p>
    @endif
</div>
