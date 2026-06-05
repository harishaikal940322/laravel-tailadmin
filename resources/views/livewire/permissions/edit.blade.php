<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Spatie\Permission\Models\Permission;

new #[Layout('components.layouts.app')] #[Title('Edit Permission')]
class extends Component {
    public int    $permissionId = 0;
    public string $name         = '';

    public function mount(Permission $permission): void
    {
        $this->permissionId = $permission->id;
        $this->name         = $permission->name;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:100|unique:permissions,name,' . $this->permissionId,
        ]);

        $permission = Permission::findOrFail($this->permissionId);
        $permission->update(['name' => $this->name]);

        session()->flash('success', 'Permission updated successfully.');
        $this->redirect(route('admin.permissions.index'), navigate: true);
    }
};
?>

<div>
    <x-page-header title="Edit Permission" description="Update permission name.">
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
                required
            />

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.permissions.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                    Save Changes
                </button>
            </div>
        </form>
    </x-card>
</div>
