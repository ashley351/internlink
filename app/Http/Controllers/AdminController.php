<?php

namespace App\Http\Controllers;

use App\Models\ActivityAudit;
use App\Models\Institution;
use App\Models\Internship;
use App\Models\InternshipApplication;
use App\Models\LogbookEntry;
use App\Models\PlacementMessage;
use App\Models\SupervisorAssignment;
use App\Models\User;
use App\Models\VisitRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('workspaces.admin', [
            'report' => $this->platformReport(),
            'institutionNames' => Institution::query()->where('is_active', true)->orderBy('name')->pluck('name'),
            'users' => User::query()->orderBy('is_approved')->latest()->paginate(25, ['*'], 'users_page'),
            'pendingRegistrations' => User::query()
                ->whereIn('role', [User::ROLE_ORGANISATION, User::ROLE_SUPERVISOR])
                ->where('approval_status', 'pending')
                ->latest()
                ->paginate(10, ['*'], 'pending_registrations_page'),
            'registrationHistory' => User::query()
                ->whereIn('role', [User::ROLE_ORGANISATION, User::ROLE_SUPERVISOR])
                ->whereIn('approval_status', ['approved', 'rejected'])
                ->with('approvalDecider')
                ->latest('approval_decided_at')
                ->paginate(20, ['*'], 'registration_history_page'),
            'internships' => Internship::query()->with('organisation')->latest()->paginate(20, ['*'], 'listings_page'),
            'applications' => InternshipApplication::query()->with(['student', 'internship.organisation'])->latest()->paginate(25, ['*'], 'applications_page'),
            'assignments' => SupervisorAssignment::query()->with(['student', 'supervisor'])->latest()->paginate(25, ['*'], 'assignments_page'),
            'logbooks' => LogbookEntry::query()->with(['student', 'reviewer'])->latest()->paginate(25, ['*'], 'logbooks_page'),
            'visits' => VisitRequest::query()->with(['student', 'supervisor'])->latest('requested_for')->paginate(25, ['*'], 'visits_page'),
            'messages' => PlacementMessage::query()->with(['student', 'supervisor', 'sender'])->latest()->paginate(25, ['*'], 'messages_page'),
            'audits' => ActivityAudit::with('actor')->latest()->take(20)->get(),
            'students' => User::where('role', User::ROLE_STUDENT)->orderBy('name')->get(),
            'supervisors' => User::query()
                ->where('role', User::ROLE_SUPERVISOR)
                ->where('approval_status', 'approved')
                ->where('is_approved', true)
                ->orderBy('name')
                ->get(),
            'counts' => [
                'students' => User::where('role', User::ROLE_STUDENT)->count(),
                'supervisors' => User::where('role', User::ROLE_SUPERVISOR)->count(),
                'organisations' => User::where('role', User::ROLE_ORGANISATION)->count(),
                'pending_organisations' => User::query()->where('role', User::ROLE_ORGANISATION)->where('approval_status', 'pending')->count(),
                'pending_supervisors' => User::query()->where('role', User::ROLE_SUPERVISOR)->where('approval_status', 'pending')->count(),
                'pending_listings' => Internship::where('status', 'pending')->count(),
            ],
        ]);
    }

    public function assignSupervisor(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'supervisor_id' => ['required', 'exists:users,id'],
        ]);
        $student = User::whereKey($data['student_id'])->where('role', User::ROLE_STUDENT)->firstOrFail();
        $supervisor = User::whereKey($data['supervisor_id'])->where('role', User::ROLE_SUPERVISOR)->firstOrFail();

        $assignment = SupervisorAssignment::updateOrCreate(
            ['student_id' => $student->id],
            ['supervisor_id' => $supervisor->id],
        );

        ActivityAudit::create([
            'actor_id' => $request->user()->id,
            'action' => 'supervisor_assigned',
            'subject_type' => SupervisorAssignment::class,
            'subject_id' => $assignment->id,
            'details' => ['student_id' => $student->id, 'supervisor_id' => $supervisor->id],
        ]);

        return back()->with('status', 'Supervisor assignment saved.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $assignableRoles = array_values(array_diff(User::ROLES, [User::ROLE_ADMIN]));
        $data = $request->validate(['role' => ['required', 'in:'.implode(',', $assignableRoles)]]);
        abort_if($user->is($request->user()) || $user->role === User::ROLE_ADMIN, 422, 'Administrator roles are managed through the protected setup process.');

        $previousRole = $user->role;
        if ($data['role'] !== $previousRole) {
            $isAwaitingApproval = in_array($data['role'], [User::ROLE_SUPERVISOR, User::ROLE_ORGANISATION], true);
            $user->update([
                'role' => $data['role'],
                'is_approved' => ! $isAwaitingApproval,
                'approval_status' => $isAwaitingApproval ? 'pending' : 'approved',
                'approval_decided_by' => null,
                'approval_decided_at' => null,
            ]);
        }
        ActivityAudit::create([
            'actor_id' => $request->user()->id,
            'action' => 'user_role_updated',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'details' => ['from' => $previousRole, 'to' => $data['role']],
        ]);

        return back()->with('status', 'Account role updated and recorded.');
    }

    public function approveAccount(Request $request, User $user): RedirectResponse
    {
        return $this->decideAccount($request, $user, 'approved');
    }

    public function rejectAccount(Request $request, User $user): RedirectResponse
    {
        return $this->decideAccount($request, $user, 'rejected');
    }

    private function decideAccount(Request $request, User $user, string $status): RedirectResponse
    {
        abort_unless(in_array($user->role, [User::ROLE_SUPERVISOR, User::ROLE_ORGANISATION], true), 404);
        abort_unless(in_array($status, ['approved', 'rejected'], true), 422);

        $user->update([
            'is_approved' => $status === 'approved',
            'approval_status' => $status,
            'approval_decided_by' => $request->user()->id,
            'approval_decided_at' => now(),
        ]);
        ActivityAudit::create([
            'actor_id' => $request->user()->id,
            'action' => 'account_'.$status,
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'details' => ['role' => $user->role, 'status' => $status],
        ]);

        return back()->with('status', 'Account registration '.$status.'.');
    }

    public function moderateInternship(Request $request, Internship $internship): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:open,closed,rejected']]);
        $previousStatus = $internship->status;
        $internship->update(['status' => $data['status']]);
        ActivityAudit::create([
            'actor_id' => $request->user()->id,
            'action' => 'internship_moderated',
            'subject_type' => Internship::class,
            'subject_id' => $internship->id,
            'details' => ['from' => $previousStatus, 'to' => $data['status']],
        ]);

        return back()->with('status', 'Internship listing moderation saved.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in([User::ROLE_STUDENT, User::ROLE_SUPERVISOR, User::ROLE_ORGANISATION])],
            'university' => ['nullable', 'string', Rule::exists('institutions', 'name')->where('is_active', true)],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $user = DB::transaction(function () use ($data, $request): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'university' => $data['role'] === User::ROLE_ORGANISATION ? null : ($data['university'] ?? null),
                'is_approved' => true,
                'approval_status' => 'approved',
                'approval_decided_by' => $request->user()->id,
                'approval_decided_at' => now(),
            ]);

            if ($user->role === User::ROLE_STUDENT) {
                $user->studentProfile()->create([
                    'institution_id' => $user->university
                        ? Institution::query()->where('name', $user->university)->value('id')
                        : null,
                ]);
            }

            return $user;
        });

        $this->audit($request, 'user_created', User::class, $user->id, ['role' => $user->role]);

        return back()->with('status', 'Account created and approved.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        abort_if($user->role === User::ROLE_ADMIN, 422, 'Administrator accounts are managed through the protected setup process.');

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'university' => ['nullable', 'string', Rule::exists('institutions', 'name')],
            'password' => ['nullable', 'string', 'min:8', 'max:255'],
        ]);

        $changes = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if ($user->role !== User::ROLE_ORGANISATION) {
            $changes['university'] = $data['university'] ?? null;
        }

        if (filled($data['password'] ?? null)) {
            $changes['password'] = $data['password'];
        }

        $user->update($changes);

        if ($user->role === User::ROLE_STUDENT && $user->studentProfile && $user->university) {
            $user->studentProfile->update([
                'institution_id' => Institution::query()->where('name', $user->university)->value('id'),
            ]);
        }

        $this->audit($request, 'user_updated', User::class, $user->id, ['fields' => array_keys($changes)]);

        return back()->with('status', 'Account details saved.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()) || $user->role === User::ROLE_ADMIN, 422, 'Administrator accounts cannot be deleted from the dashboard.');

        $letterPath = $user->studentProfile?->application_letter_path;
        $this->audit($request, 'user_deleted', User::class, $user->id, ['role' => $user->role, 'email' => $user->email]);
        $user->delete();

        if ($letterPath !== null) {
            Storage::disk('local')->delete($letterPath);
        }

        return back()->with('status', 'Account deleted.');
    }

    public function destroyInternship(Request $request, Internship $internship): RedirectResponse
    {
        $this->audit($request, 'internship_deleted', Internship::class, $internship->id, ['title' => $internship->title, 'organisation_id' => $internship->organisation_id]);
        $internship->delete();

        return back()->with('status', 'Internship listing deleted.');
    }

    public function destroyAssignment(Request $request, SupervisorAssignment $assignment): RedirectResponse
    {
        $this->audit($request, 'supervisor_unassigned', SupervisorAssignment::class, $assignment->id, [
            'student_id' => $assignment->student_id,
            'supervisor_id' => $assignment->supervisor_id,
        ]);
        $assignment->delete();

        return back()->with('status', 'Supervisor assignment removed.');
    }

    /**
     * @param  array<string, mixed>  $details
     */
    private function audit(Request $request, string $action, string $subjectType, int $subjectId, array $details = []): void
    {
        ActivityAudit::create([
            'actor_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'details' => $details,
        ]);
    }

    /**
     * Platform-wide performance statistics shown in the "Platform report" section.
     *
     * @return array<string, mixed>
     */
    private function platformReport(): array
    {
        $percent = fn (int $part, int $whole): int => $whole > 0 ? (int) round($part / $whole * 100) : 0;

        $roles = User::query()->selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');
        $approvals = User::query()
            ->whereIn('role', [User::ROLE_SUPERVISOR, User::ROLE_ORGANISATION])
            ->selectRaw('approval_status, count(*) as total')
            ->groupBy('approval_status')
            ->pluck('total', 'approval_status');
        $listings = Internship::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $applications = InternshipApplication::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $logbooks = LogbookEntry::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $visits = VisitRequest::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $students = (int) ($roles['student'] ?? 0);
        $totalApplications = (int) $applications->sum();
        $totalListings = (int) $listings->sum();
        $filledSlots = InternshipApplication::query()->whereIn('status', ['offered', 'placed'])->count();
        $totalSlots = (int) Internship::query()->where('status', '<>', 'rejected')->sum('slots_total');
        $placedStudents = InternshipApplication::query()->where('status', 'placed')->distinct()->count('student_id');
        $supervisedStudents = SupervisorAssignment::query()->distinct()->count('student_id');
        $totalLogbooks = (int) $logbooks->sum();

        $recentApplications = InternshipApplication::query()
            ->where('created_at', '>=', now()->startOfWeek()->subWeeks(7))
            ->get(['id', 'created_at']);
        $weekly = collect(range(7, 0))->map(function (int $weeksAgo) use ($recentApplications): array {
            $start = now()->startOfWeek()->subWeeks($weeksAgo);
            $end = $start->copy()->endOfWeek();

            return [
                'label' => $start->format('j M'),
                'total' => $recentApplications->filter(fn ($application) => $application->created_at->between($start, $end))->count(),
            ];
        });

        $topOrganisations = DB::table('internship_applications')
            ->join('internships', 'internships.id', '=', 'internship_applications.internship_id')
            ->join('users', 'users.id', '=', 'internships.organisation_id')
            ->selectRaw('users.name as name, count(*) as total')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $topUniversities = DB::table('internship_applications')
            ->join('users', 'users.id', '=', 'internship_applications.student_id')
            ->selectRaw("coalesce(users.university, 'Not specified') as name, count(*) as total")
            ->groupByRaw("coalesce(users.university, 'Not specified')")
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return [
            'users_total' => (int) $roles->sum(),
            'users_new_30_days' => User::query()->where('created_at', '>=', now()->subDays(30))->count(),
            'students' => $students,
            'supervisors' => (int) ($roles['supervisor'] ?? 0),
            'organisations' => (int) ($roles['organisation'] ?? 0),
            'approvals' => [
                'pending' => (int) ($approvals['pending'] ?? 0),
                'approved' => (int) ($approvals['approved'] ?? 0),
                'rejected' => (int) ($approvals['rejected'] ?? 0),
            ],
            'listings_total' => $totalListings,
            'listings' => [
                'open' => (int) ($listings['open'] ?? 0),
                'pending' => (int) ($listings['pending'] ?? 0),
                'closed' => (int) ($listings['closed'] ?? 0),
                'rejected' => (int) ($listings['rejected'] ?? 0),
            ],
            'applications_total' => $totalApplications,
            'applications_30_days' => InternshipApplication::query()->where('created_at', '>=', now()->subDays(30))->count(),
            'applications' => $applications,
            'avg_applications_per_listing' => $totalListings > 0 ? round($totalApplications / $totalListings, 1) : 0,
            'placed_students' => $placedStudents,
            'placement_rate' => $percent((int) ($applications['placed'] ?? 0), $totalApplications),
            'offer_rate' => $percent($filledSlots, $totalApplications),
            'interview_rate' => $percent((int) ($applications['interview'] ?? 0), $totalApplications),
            'rejection_rate' => $percent((int) ($applications['rejected'] ?? 0), $totalApplications),
            'slot_fill_rate' => $percent($filledSlots, $totalSlots),
            'slots_total' => $totalSlots,
            'slots_filled' => $filledSlots,
            'student_placement_rate' => $percent($placedStudents, $students),
            'supervision_coverage' => $percent($supervisedStudents, $students),
            'supervised_students' => $supervisedStudents,
            'logbooks_total' => $totalLogbooks,
            'logbook_approval_rate' => $percent((int) ($logbooks['approved'] ?? 0), $totalLogbooks),
            'logbooks' => [
                'approved' => (int) ($logbooks['approved'] ?? 0),
                'pending' => (int) ($logbooks['pending'] ?? 0),
                'changes_requested' => (int) ($logbooks['changes_requested'] ?? 0),
            ],
            'visits' => [
                'pending' => (int) ($visits['pending'] ?? 0),
                'approved' => (int) ($visits['approved'] ?? 0),
                'declined' => (int) ($visits['declined'] ?? 0),
            ],
            'messages_total' => PlacementMessage::query()->count(),
            'weekly' => $weekly,
            'weekly_max' => max(1, (int) $weekly->max('total')),
            'top_organisations' => $topOrganisations,
            'top_universities' => $topUniversities,
            'generated_at' => now(),
        ];
    }
}
