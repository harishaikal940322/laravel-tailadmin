<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Spatie\Permission\Models\Permission;

new #[Layout('components.layouts.app')] #[Title('Add Permission')]
class extends Component {
    public string $name = '';

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:100|unique:permissions,name',
        ]);

        Permission::create(['name' => $this->name, 'guard_name' => 'web']);

        session()->flash('success', 'Permission created successfully.');
        $this->redirect(route('admin.permissions.index'), navigate: true);
    }
};
?>

<div>
    <x-page-header title="Add Permission" description="Create a new system permission.">
        <a href="{{ route('admin.permissions.index') }}"
           class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
            ← Back
        </a>
    </x-page-header>

    <x-card>
        <form wire:submit="save" class="space-y-5">
            <x-form-input
                name="name"
                label="Permission Name"
                wire:model="name"
                :error="$errors->first('name')"
                placeholder="e.g. view reports"
                required
            />

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.permissions.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                    Create Permission
                </button>
            </div>
        </form>
    </x-card>
</div>
