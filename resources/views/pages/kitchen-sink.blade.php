@extends('layouts.app')

@section('content')
<x-page-header
    title="Kitchen Sink"
    description="Smoke test — all 22 meidoAi components rendered on one page."
    :breadcrumbs="[
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Kitchen Sink'],
    ]"
/>

{{-- Toast container (always present) --}}
<x-toast />

<div class="space-y-10">

    {{-- ───────────────────────── ALERTS ────────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Alert</h2></x-slot>
        <div class="space-y-3">
            <x-alert type="info"    title="Info">    This is an info alert.</x-alert>
            <x-alert type="success" title="Success"> Operation completed successfully.</x-alert>
            <x-alert type="warning" title="Warning"> Double-check your inputs.</x-alert>
            <x-alert type="danger"  title="Danger" :dismissible="true">Something went wrong (dismissible).</x-alert>
        </div>
    </x-card>

    {{-- ────────────────────────── BADGES ───────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Badge</h2></x-slot>
        <div class="flex flex-wrap gap-2">
            <x-badge color="gray">   Gray   </x-badge>
            <x-badge color="green">  Green  </x-badge>
            <x-badge color="red">    Red    </x-badge>
            <x-badge color="yellow"> Yellow </x-badge>
            <x-badge color="blue">   Blue   </x-badge>
            <x-badge color="indigo"> Indigo </x-badge>
            <x-badge color="purple"> Purple </x-badge>
            <x-badge color="orange"> Orange </x-badge>
        </div>
    </x-card>

    {{-- ─────────────────────── BREADCRUMB ───────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Breadcrumb</h2></x-slot>
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => '/'],
            ['label' => 'Settings',  'url' => '#'],
            ['label' => 'Profile'],
        ]" />
    </x-card>

    {{-- ────────────────────────── STATS CARDS ──────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Stats Card</h2></x-slot>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stats-card label="Total Users"   value="4,382"  change="+12.4%"  trend="up"      color="indigo" icon="👤" />
            <x-stats-card label="Revenue"       value="$9,200" change="+5.1%"   trend="up"      color="green"  icon="💰" />
            <x-stats-card label="Bounce Rate"   value="38.2%"  change="-2.8%"   trend="down"    color="red"    icon="📉" />
            <x-stats-card label="Avg. Session"  value="3m 42s" change="0%"      trend="neutral" color="yellow" icon="⏱" />
        </div>
    </x-card>

    {{-- ─────────────────────── TABS ─────────────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Tabs</h2></x-slot>
        <x-tabs
            :tabs="[
                ['id' => 'tab-a', 'label' => 'Overview',  'icon' => '📊', 'count' => 3],
                ['id' => 'tab-b', 'label' => 'Analytics', 'icon' => '📈'],
                ['id' => 'tab-c', 'label' => 'Settings',  'icon' => '⚙️'],
            ]"
            default="tab-a"
        >
            <div x-show="activeTab === 'tab-a'">Overview tab content.</div>
            <div x-show="activeTab === 'tab-b'">Analytics tab content.</div>
            <div x-show="activeTab === 'tab-c'">Settings tab content.</div>
        </x-tabs>
    </x-card>

    {{-- ─────────────────────── FORM INPUTS ─────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Form Input</h2></x-slot>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-form-input name="full_name"  label="Full Name"  placeholder="John Doe" :required="true" />
            <x-form-input name="email_addr" label="Email"      type="email" placeholder="you@example.com" />
            <x-form-input name="price"      label="Price"      prefix="RM" placeholder="0.00" />
            <x-form-input name="disabled_f" label="Disabled"   :disabled="true" value="Read only" />
            <x-form-input name="with_err"   label="With Error" error="This field is required." />
        </div>
    </x-card>

    {{-- ─────────────────────── FORM SELECT ─────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Form Select</h2></x-slot>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-form-select
                name="status"
                label="Status"
                :options="['active' => 'Active', 'inactive' => 'Inactive', 'pending' => 'Pending']"
                selected="active"
            />
            <x-form-select
                name="role"
                label="Role (with error)"
                :options="['admin' => 'Admin', 'user' => 'User']"
                error="Please select a role."
            />
        </div>
    </x-card>

    {{-- ─────────────────────── FORM TEXTAREA ───────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Form Textarea</h2></x-slot>
        <x-form-textarea name="notes" label="Notes" placeholder="Enter your notes..." :rows="4" />
    </x-card>

    {{-- ─────────────────────── FORM CHECKBOX ───────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Form Checkbox</h2></x-slot>
        <div class="space-y-2">
            <x-form-checkbox name="agree"    label="I agree to the Terms of Service" :checked="true" />
            <x-form-checkbox name="newsletter" label="Subscribe to newsletter" />
            <x-form-checkbox name="disabled_c" label="Disabled option" :disabled="true" />
        </div>
    </x-card>

    {{-- ─────────────────────── FORM RADIO ──────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Form Radio</h2></x-slot>
        <div class="space-y-2">
            <x-form-radio name="plan" value="basic"      label="Basic Plan"    :checked="true" />
            <x-form-radio name="plan" value="pro"        label="Pro Plan" />
            <x-form-radio name="plan" value="enterprise" label="Enterprise" />
        </div>
    </x-card>

    {{-- ─────────────────────── FORM TOGGLE ─────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Form Toggle</h2></x-slot>
        <div class="space-y-3">
            <x-form-toggle name="notify"    label="Email notifications"  :checked="true" />
            <x-form-toggle name="dark_mode" label="Dark mode" />
            <x-form-toggle name="disabled_t" label="Disabled toggle" :disabled="true" />
        </div>
    </x-card>

    {{-- ─────────────────────── FORM FILE ───────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Form File</h2></x-slot>
        <x-form-file name="avatar" label="Upload Avatar" accept="image/*" />
    </x-card>

    {{-- ──────────────────────── MODAL ──────────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Modal</h2></x-slot>
        <button
            type="button"
            @click="$dispatch('open-modal', 'demo-modal')"
            class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition"
        >
            Open Modal
        </button>

        <x-modal name="demo-modal" title="Demo Modal" maxWidth="md">
            <p class="text-sm text-gray-600">This is the modal body. You can put any content here.</p>
            <div class="mt-4 flex justify-end gap-2">
                <button @click="$dispatch('close-modal', 'demo-modal')"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700 transition">
                    Confirm
                </button>
            </div>
        </x-modal>
    </x-card>

    {{-- ────────────────────── CONFIRM DIALOG ───────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Confirm Dialog</h2></x-slot>
        {{-- Global singleton — place once per page --}}
        <x-confirm-dialog />
        <button
            type="button"
            @click="$dispatch('open-confirm', { title: 'Delete Record', message: 'Are you sure you want to delete this record? This action cannot be undone.' })"
            class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition"
        >
            Delete Record
        </button>
    </x-card>

    {{-- ────────────────────── DROPDOWN MENU ───────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Dropdown Menu</h2></x-slot>
        <x-dropdown-menu>
            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit</a>
            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Duplicate</a>
            <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Delete</a>
        </x-dropdown-menu>
        <p class="mt-2 text-xs text-gray-400">Custom trigger via x-slot:trigger is also supported.</p>
    </x-card>

    {{-- ──────────────────────── DATA TABLE ─────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Data Table (static demo)</h2></x-slot>
        <x-data-table
            :headers="[
                ['key' => 'name',   'label' => 'Name',   'sortable' => true],
                ['key' => 'email',  'label' => 'Email'],
                ['key' => 'role',   'label' => 'Role'],
                ['key' => 'status', 'label' => 'Status'],
            ]"
            :searchable="false"
        >
            <tr>
                <td class="px-4 py-3 text-sm text-gray-900">Haris</td>
                <td class="px-4 py-3 text-sm text-gray-500">haris@example.com</td>
                <td class="px-4 py-3"><x-badge color="indigo">super_admin</x-badge></td>
                <td class="px-4 py-3"><x-badge color="green">Active</x-badge></td>
            </tr>
            <tr>
                <td class="px-4 py-3 text-sm text-gray-900">Alice</td>
                <td class="px-4 py-3 text-sm text-gray-500">alice@example.com</td>
                <td class="px-4 py-3"><x-badge color="blue">admin</x-badge></td>
                <td class="px-4 py-3"><x-badge color="green">Active</x-badge></td>
            </tr>
            <tr>
                <td class="px-4 py-3 text-sm text-gray-900">Bob</td>
                <td class="px-4 py-3 text-sm text-gray-500">bob@example.com</td>
                <td class="px-4 py-3"><x-badge color="gray">user</x-badge></td>
                <td class="px-4 py-3"><x-badge color="yellow">Pending</x-badge></td>
            </tr>
        </x-data-table>
    </x-card>

    {{-- ────────────────────── EMPTY STATE ──────────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Empty State</h2></x-slot>
        <x-empty-state
            icon="📭"
            title="No records found"
            description="Get started by creating your first record."
        >
            <button class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700 transition">
                + Add Record
            </button>
        </x-empty-state>
    </x-card>

    {{-- ────────────────────── FLASH MESSAGE ───────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Flash Message</h2></x-slot>
        <p class="text-sm text-gray-500 mb-3">Flash messages auto-render from session. Demo below forces a value:</p>
        <x-flash-message />
        @php session()->flash('success', 'Record saved successfully!') @endphp
        <x-flash-message />
    </x-card>

    {{-- ────────────────────── TOAST TRIGGER ───────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Toast (triggered)</h2></x-slot>
        <div class="flex flex-wrap gap-2">
            <button type="button"
                @click="$dispatch('toast', { type: 'success', message: 'Saved!', title: 'Success' })"
                class="rounded-lg bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700 transition">
                Success Toast
            </button>
            <button type="button"
                @click="$dispatch('toast', { type: 'danger', message: 'Something failed.', title: 'Error' })"
                class="rounded-lg bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-700 transition">
                Error Toast
            </button>
            <button type="button"
                @click="$dispatch('toast', { type: 'warning', message: 'Check your input.', title: 'Warning' })"
                class="rounded-lg bg-yellow-500 px-4 py-2 text-sm text-white hover:bg-yellow-600 transition">
                Warning Toast
            </button>
            <button type="button"
                @click="$dispatch('toast', { type: 'info', message: 'FYI: new update available.' })"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700 transition">
                Info Toast
            </button>
        </div>
    </x-card>

    {{-- ─────────────────────── CASCADE SELECT ─────────────────────── --}}
    <x-card>
        <x-slot name="header"><h2 class="font-semibold text-gray-700">Cascade Select (Livewire Volt)</h2></x-slot>
        <x-alert type="info">
            <code>cascade-select</code> is a Livewire Volt component (requires Category + SubCategory models).
            Use it as <code>&lt;livewire:cascade-select /&gt;</code> inside a Livewire page.
            File: <code>resources/views/livewire/cascade-select.blade.php</code>
        </x-alert>
    </x-card>

</div>
@endsection
