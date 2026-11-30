<?php

namespace App\Http\Controllers;

use App\Enums\AttendanceStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Show today's attendance card and the user's attendance history.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('attendance.index', [
            'today' => $user->todayAttendance,
            'history' => $user->attendances()->latest('date')->paginate(10),
            'workStartTime' => config('attendance.work_start_time'),
        ]);
    }

    /**
     * Clock the user in for today.
     */
    public function clockIn(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->todayAttendance()->exists()) {
            return back()->with('error', 'You have already clocked in today.');
        }

        $now = now();
        $workStartsAt = today()->setTimeFromTimeString(config('attendance.work_start_time'));

        $user->attendances()->create([
            'date' => today(),
            'clock_in' => $now,
            'status' => $now->greaterThan($workStartsAt) ? AttendanceStatus::Late : AttendanceStatus::Present,
        ]);

        return back()->with('success', 'Clocked in at '.$now->format('h:i A').'.');
    }

    /**
     * Clock the user out for today.
     */
    public function clockOut(Request $request): RedirectResponse
    {
        $attendance = $request->user()->todayAttendance;

        if (! $attendance) {
            return back()->with('error', 'You have not clocked in today.');
        }

        if ($attendance->clock_out) {
            return back()->with('error', 'You have already clocked out today.');
        }

        $attendance->update(['clock_out' => now()]);

        return back()->with('success', 'Clocked out at '.$attendance->clock_out->format('h:i A').'.');
    }
}
