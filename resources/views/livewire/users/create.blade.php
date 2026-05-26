<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

new #[Layout('components.layouts.app')] #[Title('Add User')]
class extends Component {
    public string $name              = '';
    public string $email             = '';
    public string $password          = '';
    public string $password_confirmation = '';
    public string $role              = '';
    public bool   $is_active         = true;

    public function save(): void
    {
        $this->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:8|confirmed',
            'role'                  => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name'      => $this->name,
            'email'     => $this->email,
            'password'  => Hash::make($this->password),
            'is_active' => $this->is_active,
        ]);

        $user->syncRoles($this->role);

        session()->flash('success', 'User created successfully.');
        $this->redirect(route('admin.users.index'), navigate: true);
    }

    public function with(): array
    {
        return ['roles' => Role::orderBy('name')->pluck('name')];
    }
};
?>

<div>
    <x-page-header title="Add User" description="Create a new system user.">
        <a href="{{ route('admin.users.index') }}"
           class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
            ← Back
        </a>
    </x-page-header>

    <x-card>
        <form wire:submit="save" class="space-y-5">
            <x-form-input
                name="name"
                label="Full Name"
                wire:model="name"
                :error="$errors->first('name')"
                required
            />

            <x-form-input
                name="email"
                type="email"
                label="Email Address"
                wire:model="email"
                :error="$errors->first('email')"
                required
            />

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-form-input
                    name="password"
                    type="password"
                    label="Password"
                    wire:model="password"
                    :error="$errors->first('password')"
                    required
                />
                <x-form-input
                    name="password_confirmation"
                    type="password"
                    label="Confirm Password"
                    wire:model="password_confirmation"
                    required
                />
            </div>

            <x-form-select
                name="role"
                label="Role"
                wire:model="role"
                :error="$errors->first('role')"
                :options="$roles->map(fn($r) => ['value' => $r, 'label' => Str::ucfirst($r)])->toArray()"
                placeholder="Select a role"
                required
            />

            <x-form-toggle
                name="is_active"
                label="Active"
                wire:model="is_active"
                :checked="$is_active"
            />

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.users.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                    Create User
                </button>
            </div>
        </form>
    </x-card>
</div>
