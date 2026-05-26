<div
    x-data="{
        open: false,
        title: 'Are you sure?',
        message: '',
        action: '',
        params: [],
        confirm() {
            if (this.action) {
                this.$wire[this.action](...this.params);
            }
            this.open = false;
        }
    }"
    x-on:open-confirm.window="
        title   = $event.detail.title   ?? 'Are you sure?';
        message = $event.detail.message ?? 'This action cannot be undone.';
        action  = $event.detail.action  ?? '';
        params  = $event.detail.params  ?? [];
        open    = true;
    "
    x-show="open"
    x-trap.noscroll="open"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    style="display:none;"
>

    <div
        x-show="open"
        x-transition:enter="duration-200 ease-out"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="duration-150 ease-in"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"
    ></div>

    <div
        x-show="open"
        x-transition:enter="duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="duration-150 ease-in"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative w-full max-w-sm rounded-xl bg-white p-6 shadow-xl"
    >

        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
            <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>

        <h3 class="mb-2 text-center text-base font-semibold text-gray-900" x-text="title"></h3>
        <p class="mb-6 text-center text-sm text-gray-500" x-text="message"></p>

        <div class="flex justify-end gap-3">
            <button
                @click="open = false"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
            >
                Cancel
            </button>
            <button
                @click="confirm()"
                class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700"
            >
                Confirm
            </button>
        </div>
    </div>
</div>
