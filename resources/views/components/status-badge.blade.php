@props(['status'])

<span @class([
    'rounded-full px-2 py-0.5 text-xs font-semibold',
    'bg-green-100 text-green-700' => $status === \App\Enums\AttendanceStatus::Present,
    'bg-amber-100 text-amber-700' => $status === \App\Enums\AttendanceStatus::Late,
])>{{ $status->label() }}</span>
