<x-layouts.app title="My Attendance">
    <div class="grid gap-6 md:grid-cols-3">
        <section class="rounded-xl bg-white p-6 text-center shadow md:col-span-1">
            <p class="text-sm text-slate-500">{{ now()->format('l, d F Y') }}</p>
            <p id="live-clock" class="mt-2 font-mono text-4xl font-bold">{{ now()->format('H:i:s') }}</p>
            <p class="mt-1 text-xs text-slate-400">Work starts at {{ $workStartTime }}</p>

            <div class="mt-6 space-y-2 text-sm">
                <p>Clock in: <strong>{{ $today?->clock_in?->format('h:i A') ?? '—' }}</strong></p>
                <p>Clock out: <strong>{{ $today?->clock_out?->format('h:i A') ?? '—' }}</strong></p>
                @if ($today)
                    <p>Status: <x-status-badge :status="$today->status" /></p>
                @endif
            </div>

            <div class="mt-6">
                @if (! $today)
                    <form method="POST" action="{{ route('attendance.clock-in') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-lg bg-green-600 px-4 py-3 text-lg font-semibold text-white hover:bg-green-700">Clock In</button>
                    </form>
                @elseif (! $today->clock_out)
                    <form method="POST" action="{{ route('attendance.clock-out') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-3 text-lg font-semibold text-white hover:bg-red-700">Clock Out</button>
                    </form>
                @else
                    <p class="rounded-lg bg-slate-100 px-4 py-3 text-sm text-slate-600">You're done for today. Worked {{ $today->worked_hours }} hours.</p>
                @endif
            </div>
        </section>

        <section class="rounded-xl bg-white p-6 shadow md:col-span-2">
            <h2 class="text-lg font-semibold">My History</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b text-slate-500">
                        <tr>
                            <th class="py-2">Date</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($history as $attendance)
                            <tr>
                                <td class="py-2">{{ $attendance->date->format('d M Y') }}</td>
                                <td>{{ $attendance->clock_in->format('h:i A') }}</td>
                                <td>{{ $attendance->clock_out?->format('h:i A') ?? '—' }}</td>
                                <td>{{ $attendance->worked_hours ?? '—' }}</td>
                                <td><x-status-badge :status="$attendance->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-400">No attendance records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $history->links() }}</div>
        </section>
    </div>

    <script>
        setInterval(() => {
            document.getElementById('live-clock').textContent = new Date().toLocaleTimeString('en-GB');
        }, 1000);
    </script>
</x-layouts.app>
