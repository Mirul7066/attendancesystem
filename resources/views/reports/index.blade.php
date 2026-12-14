<x-layouts.app title="Attendance Report">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold">Attendance Report</h1>
        <a href="{{ route('reports.pdf', request()->query()) }}"
           class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Download PDF</a>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="mt-6 grid gap-4 rounded-xl bg-white p-4 shadow sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label for="from" class="block text-xs font-medium text-slate-500">From</label>
            <input id="from" type="date" name="from" value="{{ $filters['from']->toDateString() }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="to" class="block text-xs font-medium text-slate-500">To</label>
            <input id="to" type="date" name="to" value="{{ $filters['to']->toDateString() }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="user_id" class="block text-xs font-medium text-slate-500">Employee</label>
            <select id="user_id" name="user_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">All employees</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected($filters['user_id'] === $user->id)>{{ $user->name }}{{ $user->employee_id ? " ({$user->employee_id})" : '' }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="block text-xs font-medium text-slate-500">Status</label>
            <select id="status" name="status" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Any</option>
                @foreach (\App\Enums\AttendanceStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Filter</button>
            <a href="{{ route('reports.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm">Reset</a>
        </div>
    </form>

    @if ($errors->any())
        <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
    @endif

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-white p-4 shadow"><p class="text-sm text-slate-500">Total records</p><p class="text-2xl font-bold">{{ $summary['total'] }}</p></div>
        <div class="rounded-xl bg-white p-4 shadow"><p class="text-sm text-slate-500">On time</p><p class="text-2xl font-bold text-green-600">{{ $summary['present'] }}</p></div>
        <div class="rounded-xl bg-white p-4 shadow"><p class="text-sm text-slate-500">Late</p><p class="text-2xl font-bold text-amber-600">{{ $summary['late'] }}</p></div>
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl bg-white p-4 shadow">
        <table class="w-full text-left text-sm">
            <thead class="border-b text-slate-500">
                <tr>
                    <th class="py-2">Date</th>
                    <th>Employee</th>
                    <th>Clock In</th>
                    <th>Clock Out</th>
                    <th>Hours</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($attendances as $attendance)
                    <tr>
                        <td class="py-2">{{ $attendance->date->format('d M Y') }}</td>
                        <td>{{ $attendance->user->name }} <span class="text-xs text-slate-400">{{ $attendance->user->employee_id }}</span></td>
                        <td>{{ $attendance->clock_in->format('h:i A') }}</td>
                        <td>{{ $attendance->clock_out?->format('h:i A') ?? '—' }}</td>
                        <td>{{ $attendance->worked_hours ?? '—' }}</td>
                        <td><x-status-badge :status="$attendance->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-slate-400">No records match these filters.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $attendances->links() }}</div>
    </div>
</x-layouts.app>
