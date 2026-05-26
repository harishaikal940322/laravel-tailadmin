@props([
    'name',
    'id'       => null,
    'label'    => null,
    'accept'   => null,
    'multiple' => false,
    'required' => false,
    'error'    => null,
    'hint'     => null,
    'preview'  => false,
])

@php $inputId = $id ?? $name; @endphp

<div
    class="space-y-1"
    x-data="{
        filename: '',
        previewUrl: null,
        handleFiles(event) {
            const files = event.target.files;
            if (!files.length) return;
            this.filename = files.length > 1
                ? `${files.length} files selected`
                : files[0].name;
            @if($preview)
            if (files[0] && files[0].type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => this.previewUrl = e.target.result;
                reader.readAsDataURL(files[0]);
            } else {
                this.previewUrl = null;
            }
            @endif
        }
    }"
>
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required) <span class="text-red-500 ml-0.5">*</span> @endif
        </label>
    @endif

    @if($preview)
        <div x-show="previewUrl" class="mb-2">
            <img :src="previewUrl" alt="Preview"
                 class="h-24 w-24 rounded-lg object-cover border border-gray-200 shadow-sm" />
        </div>
    @endif

    <label
        for="{{ $inputId }}"
        class="flex cursor-pointer items-center gap-3 rounded-lg border-2 border-dashed px-4 py-3 text-sm transition select-none
               {{ $error ? 'border-red-400 hover:border-red-500 bg-red-50' : 'border-gray-300 hover:border-indigo-400 hover:bg-indigo-50' }}"
    >

        <svg class="h-5 w-5 shrink-0 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
        </svg>

        <span
            x-text="filename || '{{ $multiple ? 'Choose files...' : 'Choose file...' }}'"
            :class="filename ? 'text-gray-900 font-medium' : 'text-gray-400'"
            class="truncate flex-1 min-w-0"
        ></span>

        <span class="shrink-0 rounded-md bg-white border border-gray-300 px-3 py-1 text-xs font-medium text-gray-600 shadow-sm">
            Browse
        </span>

        <input
            type="file"
            id="{{ $inputId }}"
            name="{{ $name }}"
            class="sr-only"
            @if($accept) accept="{{ $accept }}" @endif
            @if($multiple) multiple @endif
            {{ $attributes->only(['wire:model', 'wire:model.live']) }}
            @change="handleFiles($event)"
        />
    </label>

    @if($hint && !$error)
        <p class="text-xs text-gray-500">{{ $hint }}</p>
    @endif

    @if($error)
        <p class="text-xs text-red-600">{{ $error }}</p>
    @endif
</div>
