<x-layouts.app title="Manage users" flush>
    <x-page-header
        title="Manage users"
        intro="View accounts and manage their roles."
        :crumbs="[['label' => 'Dashboard', 'href' => route('dashboard')], ['label' => 'Manage users']]"
    />

    <div class="container tw:pb-16">
        <x-table stack caption="User accounts and their roles">
            <x-slot:head>
                <x-table.row header>
                    <x-table.column-header>Name</x-table.column-header>
                    <x-table.column-header>Email</x-table.column-header>
                    <x-table.column-header>Role</x-table.column-header>
                    <x-table.column-header><span class="sr-only">Actions</span></x-table.column-header>
                </x-table.row>
            </x-slot:head>

            @foreach ($users as $user)
                <x-table.row>
                    <x-table.cell :text="$user->name" />
                    <x-table.cell :text="$user->email" />
                    <x-table.cell :text="$user->role" />

                    <x-table.cell type="action" align="end">
                        @if ($user->id !== auth()->id() && in_array($user->role, ['support', 'supporter'], true))
                            <form method="POST" action="{{ route('admin.users.update-role', $user) }}">
                                @method('PATCH')
                                @csrf

                                <input type="hidden" name="role"
                                       value="{{ $user->role === 'support' ? 'supporter' : 'support' }}">

                                <x-button type="submit" variant="secondary">
                                    {{ $user->role === 'support' ? 'Remove support access' : 'Make support' }}
                                </x-button>
                            </form>
                        @endif
                    </x-table.cell>
                </x-table.row>
            @endforeach
        </x-table>

        <x-pagination :paginator="$users" />
    </div>
</x-layouts.app>
