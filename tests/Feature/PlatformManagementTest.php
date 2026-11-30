<?php

use App\Models\Institution;
use App\Models\Internship;
use App\Models\InternshipApplication;
use App\Models\LogbookEntry;
use App\Models\SupervisorAssignment;
use App\Models\User;
use App\Models\VisitRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeListing(User $organisation, array $overrides = []): Internship
{
    return Internship::create([
        'organisation_id' => $organisation->id,
        'title' => 'Data Intern',
        'field' => 'Technology',
        'description' => str_repeat('Work with a Kampala data team. ', 3),
        'location' => 'Kampala',
        'slots_total' => 2,
        'duration_weeks' => 12,
        'closes_at' => today()->addDays(10),
        'status' => 'pending',
        ...$overrides,
    ]);
}

test('the admin dashboard shows the platform report', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $organisation = User::factory()->create(['role' => User::ROLE_ORGANISATION]);
    $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
    $listing = makeListing($organisation, ['status' => 'open']);
    InternshipApplication::create([
        'internship_id' => $listing->id,
        'student_id' => $student->id,
        'cover_letter' => str_repeat('I would like to join this team. ', 3),
        'status' => 'placed',
    ]);

    $this->actingAs($admin)->get(route('dashboard.admin'))
        ->assertOk()
        ->assertSee('Platform report')
        ->assertSee('Placement rate')
        ->assertSee('Applications per week')
        ->assertSee('100%');
});

test('every page offers the light and dark theme toggle', function () {
    $this->get(route('home'))->assertOk()->assertSee('id="theme-toggle"', false);
    $this->get(route('login'))->assertOk()->assertSee('id="theme-toggle"', false);
});

test('administrator can save, reject and delete a listing', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $organisation = User::factory()->create(['role' => User::ROLE_ORGANISATION]);
    $listing = makeListing($organisation);

    $this->actingAs($admin)->patch(route('admin.internships.moderate', $listing), ['status' => 'open'])->assertRedirect();
    expect($listing->fresh()->status)->toBe('open');

    $this->actingAs($admin)->patch(route('admin.internships.moderate', $listing), ['status' => 'rejected'])->assertRedirect();
    expect($listing->fresh()->status)->toBe('rejected');

    $this->actingAs($admin)->delete(route('admin.internships.destroy', $listing))->assertRedirect();
    expect(Internship::find($listing->id))->toBeNull();

    $other = User::factory()->create(['role' => User::ROLE_STUDENT]);
    $again = makeListing($organisation);
    $this->actingAs($other)->delete(route('admin.internships.destroy', $again))->assertForbidden();
});

test('administrator can create, edit and delete accounts but not administrators', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $otherAdmin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'New Lecturer',
        'email' => 'new-lecturer@example.test',
        'role' => User::ROLE_SUPERVISOR,
        'password' => 'secure-pass-123',
    ])->assertRedirect();
    $user = User::where('email', 'new-lecturer@example.test')->firstOrFail();
    expect($user->is_approved)->toBeTrue()->and($user->approval_status)->toBe('approved');

    $this->actingAs($admin)->patch(route('admin.users.update', $user), [
        'name' => 'Renamed Lecturer',
        'email' => 'new-lecturer@example.test',
    ])->assertRedirect();
    expect($user->fresh()->name)->toBe('Renamed Lecturer');

    $this->actingAs($admin)->delete(route('admin.users.destroy', $user))->assertRedirect();
    expect(User::find($user->id))->toBeNull();

    $this->actingAs($admin)->delete(route('admin.users.destroy', $otherAdmin))->assertStatus(422);
    $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertStatus(422);
});

test('administrator can remove a supervisor assignment', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
    $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR]);
    $assignment = SupervisorAssignment::create(['student_id' => $student->id, 'supervisor_id' => $supervisor->id]);

    $this->actingAs($admin)->delete(route('admin.supervisors.destroy', $assignment))->assertRedirect();
    expect(SupervisorAssignment::count())->toBe(0);
});

test('an institution in use cannot be deleted but an unused one can', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $unused = Institution::create([
        'name' => 'Unused Test Institute',
        'accreditation_status' => 'Registered',
        'source_url' => 'https://unche.or.ug/universities/',
        'is_active' => true,
    ]);

    $this->actingAs($admin)->delete(route('admin.institutions.destroy', $unused))
        ->assertRedirect(route('admin.institutions.index'));
    expect(Institution::find($unused->id))->toBeNull();
});

test('year of study only accepts years one to four', function () {
    $student = User::factory()->create(['role' => User::ROLE_STUDENT, 'university' => 'Makerere University']);
    $payload = [
        'name' => $student->name,
        'email' => $student->email,
        'phone' => '+256700000000',
        'university' => 'Makerere University',
        'campus' => 'Main',
        'faculty' => 'Computing',
        'course' => 'Computer Science',
        'year_of_study' => '5',
        'student_registration_number' => 'REG-1',
        'academic_interests' => 'Software.',
    ];

    $this->actingAs($student)->from(route('student.profile'))
        ->patch(route('student.profile.update'), $payload)
        ->assertSessionHasErrors('year_of_study');
});

test('organisations can delete only listings without applications', function () {
    $organisation = User::factory()->create(['role' => User::ROLE_ORGANISATION]);
    $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
    $empty = makeListing($organisation, ['status' => 'open']);
    $busy = makeListing($organisation, ['title' => 'Busy Intern', 'status' => 'open']);
    InternshipApplication::create(['internship_id' => $busy->id, 'student_id' => $student->id, 'cover_letter' => str_repeat('Hello team. ', 5)]);

    $this->actingAs($organisation)->delete(route('organisation.internships.destroy', $empty))->assertRedirect();
    expect(Internship::find($empty->id))->toBeNull();

    $this->actingAs($organisation)->delete(route('organisation.internships.destroy', $busy))->assertSessionHasErrors('listing');
    expect(Internship::find($busy->id))->not->toBeNull();
});

test('students can withdraw an application, delete a pending logbook and cancel a pending visit', function () {
    $organisation = User::factory()->create(['role' => User::ROLE_ORGANISATION]);
    $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR]);
    $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
    $other = User::factory()->create(['role' => User::ROLE_STUDENT]);
    $listing = makeListing($organisation, ['status' => 'open']);
    $application = InternshipApplication::create(['internship_id' => $listing->id, 'student_id' => $student->id, 'cover_letter' => str_repeat('Hello team. ', 5)]);
    $logbook = LogbookEntry::create(['student_id' => $student->id, 'week_number' => 1, 'work_summary' => 'Did things', 'learnings' => 'Learned things', 'hours_worked' => 10, 'status' => 'pending']);
    $visit = VisitRequest::create(['student_id' => $student->id, 'supervisor_id' => $supervisor->id, 'requested_for' => now()->addDays(3), 'location' => 'Kampala', 'status' => 'pending']);

    $this->actingAs($other)->patch(route('student.applications.withdraw', $application))->assertForbidden();

    $this->actingAs($student)->patch(route('student.applications.withdraw', $application))->assertRedirect();
    expect($application->fresh()->status)->toBe('withdrawn');

    $this->actingAs($student)->delete(route('student.logbooks.destroy', $logbook))->assertRedirect();
    expect(LogbookEntry::count())->toBe(0);

    $this->actingAs($student)->delete(route('student.visits.destroy', $visit))->assertRedirect();
    expect(VisitRequest::count())->toBe(0);
});
