<?php

namespace App\Http\Controllers;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Show the attendance report with filters.
     */
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $query = $this->query($filters);

        return view('reports.index', [
            'filters' => $filters,
            'attendances' => (clone $query)->paginate(20)->withQueryString(),
            'summary' => $this->summary($query),
            'users' => User::query()->orderBy('name')->get(['id', 'name', 'employee_id']),
        ]);
    }

    /**
     * Download the filtered attendance report as a PDF.
     */
    public function pdf(Request $request): Response
    {
        $filters = $this->filters($request);
        $query = $this->query($filters);

        $pdf = Pdf::loadView('reports.attendance-pdf', [
            'filters' => $filters,
            'attendances' => (clone $query)->get(),
            'summary' => $this->summary($query),
            'selectedUser' => $filters['user_id'] ? User::find($filters['user_id']) : null,
        ]);

        $filename = sprintf('attendance-%s-to-%s.pdf', $filters['from']->toDateString(), $filters['to']->toDateString());

        return $pdf->download($filename);
    }

    /**
     * Validate the report filters, defaulting to the current month.
     *
     * @return array{from: Carbon, to: Carbon, user_id: int|null, status: string|null}
     */
    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['nullable', 'in:'.implode(',', array_column(AttendanceStatus::cases(), 'value'))],
        ]);

        return [
            'from' => isset($validated['from']) ? Carbon::parse($validated['from']) : today()->startOfMonth(),
            'to' => isset($validated['to']) ? Carbon::parse($validated['to']) : today(),
            'user_id' => isset($validated['user_id']) ? (int) $validated['user_id'] : null,
            'status' => $validated['status'] ?? null,
        ];
    }

    /**
     * Build the filtered attendance query.
     *
     * @param  array{from: Carbon, to: Carbon, user_id: int|null, status: string|null}  $filters
     * @return Builder<Attendance>
     */
    private function query(array $filters): Builder
    {
        return Attendance::query()
            ->with('user:id,name,employee_id')
            ->whereDate('date', '>=', $filters['from'])
            ->whereDate('date', '<=', $filters['to'])
            ->when($filters['user_id'], fn (Builder $query, int $userId) => $query->where('user_id', $userId))
            ->when($filters['status'], fn (Builder $query, string $status) => $query->where('status', $status))
            ->orderByDesc('date')
            ->orderBy('clock_in');
    }

    /**
     * Summarise the filtered records.
     *
     * @param  Builder<Attendance>  $query
     * @return array{total: int, present: int, late: int}
     */
    private function summary(Builder $query): array
    {
        $counts = (clone $query)->reorder()->toBase()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return [
            'total' => (int) $counts->sum(),
            'present' => (int) ($counts[AttendanceStatus::Present->value] ?? 0),
            'late' => (int) ($counts[AttendanceStatus::Late->value] ?? 0),
        ];
    }
}
