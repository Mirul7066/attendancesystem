<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attendance Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { color: #64748b; margin-bottom: 12px; }
        .summary td { padding: 4px 12px 4px 0; }
        table.records { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.records th, table.records td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: left; }
        table.records th { background: #e2e8f0; }
        .late { color: #b45309; font-weight: bold; }
        .footer { margin-top: 16px; color: #94a3b8; font-size: 9px; }
    </style>
</head>
<body>
    <h1>{{ config('app.name') }} — Attendance Report</h1>
    <div class="meta">
        Period: {{ $filters['from']->format('d M Y') }} to {{ $filters['to']->format('d M Y') }}
        @if ($selectedUser) · Employee: {{ $selectedUser->name }} @endif
        @if ($filters['status']) · Status: {{ \App\Enums\AttendanceStatus::from($filters['status'])->label() }} @endif
    </div>

    <table class="summary">
        <tr>
            <td>Total records: <strong>{{ $summary['total'] }}</strong></td>
            <td>On time: <strong>{{ $summary['present'] }}</strong></td>
            <td>Late: <strong>{{ $summary['late'] }}</strong></td>
        </tr>
    </table>

    <table class="records">
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Clock In</th>
                <th>Clock Out</th>
                <th>Hours</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($attendances as $attendance)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $attendance->date->format('d M Y') }}</td>
                    <td>{{ $attendance->user->employee_id ?? '-' }}</td>
                    <td>{{ $attendance->user->name }}</td>
                    <td>{{ $attendance->clock_in->format('h:i A') }}</td>
                    <td>{{ $attendance->clock_out?->format('h:i A') ?? '-' }}</td>
                    <td>{{ $attendance->worked_hours ?? '-' }}</td>
                    <td class="{{ $attendance->status === \App\Enums\AttendanceStatus::Late ? 'late' : '' }}">{{ $attendance->status->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center">No records found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Generated {{ now()->format('d M Y h:i A') }}</div>
</body>
</html>
