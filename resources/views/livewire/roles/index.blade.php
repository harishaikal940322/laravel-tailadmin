<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Spatie\Permission\Models\Role;

new #[Layout('components.layouts.app')] #[Title('Roles & Permissions')]
class extends Component {
    public function delete(int $id): void
    {
        $role = Role::findOrFail($id);

        if (in_array($role->name, ['super_admin', 'admin'])) {
            $this->dispatch('toast', type: 'danger', message: 'Cannot delete system roles.');
            return;
        }

        $role->delete();
        $this->dispatch('toast', type: 'success', message: 'Role deleted.');
    }

    public function with(): array
    {
        return [
            'roles' => Role::withCount('permissions', 'users')->orderBy('name')->get(),
        ];
    }
};
?>

<div>
    <x-page-header title="Roles & Permissions" description="Manage roles and their permissions.">
        <a href="{{ route('admin.roles.create') }}"
           class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
            + Add Role
        </a>
    </x-page-header>

    <x-flash-message />

    <x-card :padding="false">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Role</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Permissions</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Users</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($roles as $role)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                            {{ Str::ucfirst(str_replace('_', ' ', $role->name)) }}
                            @if(in_array($role->name, ['super_admin', 'admin']))
                                <x-badge color="indigo" class="ml-2">System</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $role->permissions_count }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $role->users_count }}</td>
                        <td class="px-4 py-3 text-sm">
                            <x-dropdown-menu>
                                <a href="{{ route('admin.roles.edit', $role->id) }}"
                                   class="flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Edit</a>
                                @unless(in_array($role->name, ['super_admin', 'admin']))
                                    <div class="my-1 border-t border-gray-100"></div>
                                    <button wire:click="delete({{ $role->id }})"
                                            wire:confirm="Delete this role?"
                                            class="flex w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 text-left">
                                        Delete
                                    </button>
                                @endunless
                            </x-dropdown-menu>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">
                        <x-empty-state icon="🔐" title="No roles found" description="Create your first role." />
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
</div>
