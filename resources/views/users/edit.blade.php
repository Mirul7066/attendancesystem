<x-layouts.app title="Edit User">
    <div class="mx-auto max-w-xl rounded-xl bg-white p-6 shadow">
        <h1 class="text-xl font-bold">Edit {{ $user->name }}</h1>

        <form method="POST" action="{{ route('users.update', $user) }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            @include('users._form')

            <div class="flex gap-2 pt-2">
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Save</button>
                <a href="{{ route('users.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
