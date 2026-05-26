<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;

new #[Layout('components.layouts.app')] #[Title('Edit Role')]
class extends Component {
    public int    $roleId      = 0;
    public string $name        = '';
    public array  $permissions = [];

    public function mount(Role $role): void
    {
        $this->roleId      = $role->id;
        $this->name        = $role->name;
        $this->permissions = $role->permissions->pluck('name')->toArray();
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:100|unique:roles,name,' . $this->roleId,
        ]);

        $role = Role::findOrFail($this->roleId);
        $role->update(['name' => $this->name]);
        $role->syncPermissions($this->permissions);

        session()->flash('success', 'Role updated successfully.');
        $this->redirect(route('admin.roles.index'), navigate: true);
    }

    public function with(): array
    {
        $allPermissions = Permission::orderBy('name')->get()
            ->groupBy(fn($p) => Str::afterLast($p->name, ' '));

        return compact('allPermissions');
    }
};
?>

<div>
    <x-page-header title="Edit Role" description="Update role name and permissions.">
        <a href="{{ route('admin.roles.index') }}"
           class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
            ← Back
        </a>
    </x-page-header>

    <form wire:submit="save" class="space-y-5">
        <x-card>
            <x-form-input
                name="name"
                label="Role Name"
                wire:model="name"
                :error="$errors->first('name')"
                required
            />
        </x-card>

        <x-card title="Permissions">
            @forelse($allPermissions as $group => $perms)
                <div class="mb-6">
                    <h4 class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-500">
                        {{ Str::ucfirst($group) }}
                    </h4>
                    <div class="flex flex-wrap gap-4">
                        @foreach($perms as $perm)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    wire:model="permissions"
                                    value="{{ $perm->name }}"
                                    class="rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                                />
                                <span class="text-sm text-gray-700">
                                    {{ Str::ucfirst(Str::before($perm->name, ' '.$group)) }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @empty
                <x-empty-state icon="🔑" title="No permissions defined" description="Run seeders first." />
            @endforelse

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.roles.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                    Save Changes
                </button>
            </div>
        </x-card>
    </form>
</div>
