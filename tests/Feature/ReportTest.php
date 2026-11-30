<?php

use App\Models\Attendance;
use App\Models\User;

it('forbids staff from viewing reports', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs($staff)->get('/reports/attendance')->assertForbidden();
    $this->actingAs($staff)->get('/reports/attendance/pdf')->assertForbidden();
});

it('shows the attendance report to hr and admin', function (string $role) {
    $staff = User::factory()->staff()->create(['name' => 'Report Person']);
    Attendance::factory()->for($staff)->create();
    Attendance::factory()->for($staff)->late()->onDate(today()->subDay())->create();

    $this->actingAs(User::factory()->{$role}()->create())
        ->get('/reports/attendance?'.http_build_query(['from' => today()->subDays(5)->toDateString(), 'to' => today()->toDateString()]))
        ->assertOk()
        ->assertSee('Report Person')
        ->assertViewHas('summary', ['total' => 2, 'present' => 1, 'late' => 1]);
})->with(['hr', 'admin']);

it('filters the report by employee and date range', function () {
    $included = User::factory()->create(['name' => 'Included Person']);
    $excluded = User::factory()->create(['name' => 'Excluded Person']);
    Attendance::factory()->for($included)->create();
    Attendance::factory()->for($excluded)->create();
    Attendance::factory()->for($included)->onDate(today()->subMonths(2))->create();

    $this->actingAs(User::factory()->hr()->create())
        ->get('/reports/attendance?'.http_build_query([
            'from' => today()->subDays(5)->toDateString(),
            'to' => today()->toDateString(),
            'user_id' => $included->id,
        ]))
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['total'] === 1)
        ->assertDontSee('Excluded Person</td>', false);
});

it('downloads the report as a pdf', function () {
    Attendance::factory()->create();

    $response = $this->actingAs(User::factory()->hr()->create())
        ->get('/reports/attendance/pdf');

    $response->assertOk()->assertHeader('content-type', 'application/pdf');
    expect($response->headers->get('content-disposition'))->toContain('attendance-');
});
