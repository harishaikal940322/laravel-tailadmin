<div
    x-data="toastManager()"
    x-on:toast.window="add($event.detail)"
    class="fixed top-4 right-4 z-50 flex flex-col gap-2 pointer-events-none"
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-x-8"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-8"
            :class="{
                'bg-green-50 border-green-200 text-green-800': toast.type === 'success',
                'bg-red-50 border-red-200 text-red-800':     toast.type === 'danger',
                'bg-yellow-50 border-yellow-200 text-yellow-800': toast.type === 'warning',
                'bg-blue-50 border-blue-200 text-blue-800':  toast.type === 'info',
            }"
            class="pointer-events-auto flex items-start gap-3 rounded-xl border px-4 py-3 text-sm shadow-lg w-80 max-w-xs"
        >

            <span class="shrink-0 text-base leading-none mt-0.5" x-text="{
                success: '✅',
                danger:  '❌',
                warning: '⚠️',
                info:    'ℹ️',
            }[toast.type] ?? 'ℹ️'"></span>

            <div class="flex-1 min-w-0">
                <p x-text="toast.title" x-show="toast.title" class="font-semibold text-xs mb-0.5"></p>
                <p x-text="toast.message" class="leading-relaxed"></p>
            </div>

            <button @click="remove(toast.id)"
                    class="shrink-0 ml-1 rounded p-0.5 opacity-50 hover:opacity-100 transition">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/>
                </svg>
            </button>
        </div>
    </template>
</div>

<script>
function toastManager() {
    return {
        toasts: [],
        add({ type = 'info', message = '', title = null, duration = 3500 }) {
            const id = Date.now();
            this.toasts.push({ id, type, message, title, visible: true });
            setTimeout(() => this.remove(id), duration);
        },
        remove(id) {
            const t = this.toasts.find(t => t.id === id);
            if (t) t.visible = false;
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }, 300);
        },
    };
}
</script>
