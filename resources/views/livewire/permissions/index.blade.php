<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Spatie\Permission\Models\Permission;

new #[Layout('components.layouts.app')] #[Title('Permissions')]
class extends Component {
    public function delete(int $id): void
    {
        $permission = Permission::findOrFail($id);

        if ($permission->roles()->count() > 0) {
            $this->dispatch('toast', type: 'danger', message: 'Cannot delete permission assigned to roles.');
            return;
        }

        $permission->delete();
        $this->dispatch('toast', type: 'success', message: 'Permission deleted.');
    }

    public function with(): array
    {
        return [
            'permissions' => Permission::orderBy('name')->get(),
        ];
    }
};
?>

<div>
    <x-page-header title="Permissions" description="Manage individual permissions.">
        <a href="{{ route('admin.permissions.create') }}"
           class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
            + Add Permission
        </a>
    </x-page-header>

    <x-flash-message />

    <x-card :padding="false">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Permission</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Guard</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Assigned To</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($permissions as $permission)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $permission->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $permission->guard_name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $permission->roles->pluck('name')->join(', ') ?: '—' }}</td>
                        <td class="px-4 py-3 text-sm">
                            <x-dropdown-menu>
                                <a href="{{ route('admin.permissions.edit', $permission->id) }}"
                                   class="flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Edit</a>
                                <div class="my-1 border-t border-gray-100"></div>
                                <button wire:click="delete({{ $permission->id }})"
                                        wire:confirm="Delete this permission? This cannot be undone."
                                        class="flex w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 text-left">
                                    Delete
                                </button>
                            </x-dropdown-menu>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">
                        <x-empty-state icon="🔑" title="No permissions found" description="Run seeders or create your first permission." />
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
</div>
