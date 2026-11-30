<x-layouts.app title="Users">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold">{{ auth()->user()->isAdmin() ? 'Users' : 'Staff' }}</h1>
        <a href="{{ route('users.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Add User</a>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="mt-6 flex flex-wrap gap-2">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search name, email or employee ID"
               class="w-full max-w-xs rounded-md border border-slate-300 px-3 py-2 text-sm">
        @if (auth()->user()->isAdmin())
            <select name="role" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">All roles</option>
                @foreach (\App\Enums\Role::cases() as $role)
                    <option value="{{ $role->value }}" @selected($selectedRole === $role)>{{ $role->label() }}</option>
                @endforeach
            </select>
        @endif
        <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Search</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-xl bg-white p-4 shadow">
        <table class="w-full text-left text-sm">
            <thead class="border-b text-slate-500">
                <tr>
                    <th class="py-2">Employee ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($users as $user)
                    <tr>
                        <td class="py-2">{{ $user->employee_id ?? '—' }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role->label() }}</td>
                        <td>
                            @if ($user->is_active)
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-700">Active</span>
                            @else
                                <span class="rounded-full bg-slate-200 px-2 py-0.5 text-xs font-semibold text-slate-600">Inactive</span>
                            @endif
                        </td>
                        <td class="space-x-2 text-right whitespace-nowrap">
                            @can('update', $user)
                                <a href="{{ route('users.edit', $user) }}" class="text-indigo-600 hover:underline">Edit</a>
                            @endcan
                            @can('delete', $user)
                                <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline"
                                      onsubmit="return confirm(@js("Permanently delete {$user->name} and their attendance records?"))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-slate-400">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-layouts.app>
