<?php

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\User;

beforeEach(function () {
    config(['attendance.work_start_time' => '09:00']);
});

it('shows the attendance page', function () {
    $this->actingAs(User::factory()->create())
        ->get('/attendance')
        ->assertOk()
        ->assertSee('Clock In');
});

it('clocks in on time before the work start time', function () {
    $this->travelTo(today()->setTime(8, 45));
    $user = User::factory()->create();

    $this->actingAs($user)->post('/attendance/clock-in')->assertSessionHas('success');

    $attendance = $user->attendances()->sole();
    expect($attendance->status)->toBe(AttendanceStatus::Present)
        ->and($attendance->clock_out)->toBeNull();
});

it('marks a clock in after the work start time as late', function () {
    $this->travelTo(today()->setTime(9, 30));
    $user = User::factory()->create();

    $this->actingAs($user)->post('/attendance/clock-in');

    expect($user->attendances()->sole()->status)->toBe(AttendanceStatus::Late);
});

it('prevents clocking in twice on the same day', function () {
    $user = User::factory()->create();
    Attendance::factory()->for($user)->notClockedOut()->create();

    $this->actingAs($user)->post('/attendance/clock-in')->assertSessionHas('error');

    expect($user->attendances()->count())->toBe(1);
});

it('clocks out after clocking in', function () {
    $this->travelTo(today()->setTime(17, 30));
    $user = User::factory()->create();
    $attendance = Attendance::factory()->for($user)->notClockedOut()->create();

    $this->actingAs($user)->post('/attendance/clock-out')->assertSessionHas('success');

    expect($attendance->fresh()->clock_out->format('H:i'))->toBe('17:30');
});

it('prevents clocking out without clocking in', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/attendance/clock-out')->assertSessionHas('error');
});

it('prevents clocking out twice', function () {
    $user = User::factory()->create();
    $attendance = Attendance::factory()->for($user)->create();
    $originalClockOut = $attendance->clock_out;

    $this->actingAs($user)->post('/attendance/clock-out')->assertSessionHas('error');

    expect($attendance->fresh()->clock_out->equalTo($originalClockOut))->toBeTrue();
});
