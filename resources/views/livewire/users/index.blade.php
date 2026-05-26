<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\User;

new #[Layout('components.layouts.app')] #[Title('Users')]
class extends Component {
    use WithPagination;

    public string $search   = '';
    public string $sortCol  = 'name';
    public string $sortDir  = 'asc';
    public int    $perPage  = 10;
    public ?int   $deleteId = null;

    public function updatedSearch(): void  { $this->resetPage(); }
    public function updatedPerPage(): void { $this->resetPage(); }

    public function sort(string $col): void
    {
        $this->sortDir = ($this->sortCol === $col && $this->sortDir === 'asc') ? 'desc' : 'asc';
        $this->sortCol = $col;
        $this->resetPage();
    }

    public function toggleActive(int $id): void
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => ! $user->is_active]);
        $this->dispatch('toast', type: 'success', message: 'Status updated.');
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->dispatch('open-modal', 'confirm-delete-user');
    }

    public function delete(): void
    {
        User::findOrFail($this->deleteId)->delete();
        $this->deleteId = null;
        $this->dispatch('close-modal', 'confirm-delete-user');
        $this->dispatch('toast', type: 'success', message: 'User deleted.');
    }

    public function with(): array
    {
        $users = User::query()
            ->when($this->search, fn($q) =>
                $q->where(fn($sub) =>
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                )
            )
            ->orderBy($this->sortCol, $this->sortDir)
            ->paginate($this->perPage);

        return compact('users');
    }
};
?>

<div>
    <x-page-header title="Users" description="Manage system users.">
        <a href="{{ route('admin.users.create') }}"
           class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
            + Add User
        </a>
    </x-page-header>

    <x-flash-message />

    <x-card :padding="false">
        <x-data-table
            :headers="[
                ['key' => 'name',       'label' => 'Name',    'sortable' => true],
                ['key' => 'email',      'label' => 'Email',   'sortable' => true],
                ['key' => 'role',       'label' => 'Role',    'sortable' => false],
                ['key' => 'is_active',  'label' => 'Status',  'sortable' => true],
                ['key' => 'created_at', 'label' => 'Created', 'sortable' => true],
                ['key' => 'actions',    'label' => '',        'sortable' => false],
            ]"
            :sort-col="$sortCol"
            :sort-dir="$sortDir"
            :per-page="$perPage"
            :paginator="$users"
            wire:model.live="search"
            wire:model.live="perPage"
        >
            @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-500">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-sm">
                        <x-badge color="indigo">{{ $user->getRoleNames()->first() ?? '—' }}</x-badge>
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <x-form-toggle
                            :name="'active_'.$user->id"
                            :checked="$user->is_active"
                            wire:click="toggleActive({{ $user->id }})"
                        />
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-400">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <x-dropdown-menu>
                            <a href="{{ route('admin.users.edit', $user->id) }}"
                               class="flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Edit</a>
                            <div class="my-1 border-t border-gray-100"></div>
                            <button wire:click="confirmDelete({{ $user->id }})"
                                    class="flex w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 text-left">
                                Delete
                            </button>
                        </x-dropdown-menu>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">
                    <x-empty-state icon="👥" title="No users found"
                                   :description="$search ? 'Try a different search.' : 'No users exist yet.'" />
                </td></tr>
            @endforelse
        </x-data-table>
    </x-card>

    <x-modal name="confirm-delete-user" title="Delete User">
        <p class="text-sm text-gray-600">This will permanently delete the user. Are you sure?</p>
        <div class="mt-6 flex justify-end gap-3">
            <button @click="$dispatch('close-modal', 'confirm-delete-user')"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                Cancel
            </button>
            <button wire:click="delete"
                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                Yes, Delete
            </button>
        </div>
    </x-modal>
</div>
