@extends('layouts.internlink')
@section('title', 'Platform administration')
@push('head')
<style>
    .jump-nav{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 20px}
    .admin-section{margin-top:18px;scroll-margin-top:16px}
    .admin-details{margin-top:10px;padding:12px;border:1px solid var(--line);border-radius:12px;background:var(--surface-2)}
    .admin-details summary{cursor:pointer;color:var(--green);font-weight:700}
    .admin-details form{margin-top:12px}
    .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 14px}
    .form-grid .full{grid-column:1/-1}
    .report-card{min-width:0}
    .report-card h3{margin:0 0 6px;font-size:16px}
    .mini-bars{display:flex;align-items:flex-end;gap:8px;height:170px;margin-top:14px}
    .mini-bars .col{flex:1;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:6px;height:100%;min-width:0}
    .mini-bars .col i{display:block;width:100%;border-radius:6px 6px 0 0;background:var(--btn);min-height:3px}
    .mini-bars .col b{font-size:12px}
    .mini-bars .col span{font-size:11px;color:var(--muted);white-space:nowrap}
    @media(max-width:700px){.form-grid{grid-template-columns:1fr}}
</style>
@endpush
@section('content')
<div class="wrap dash">
    <div class="dash-head"><span class="eyebrow">Platform administration</span><h1>InternLink oversight</h1><p class="muted">Review registrations, manage accounts and listings, and track how the platform is performing.</p></div>
    @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif

    <datalist id="admin-institutions">@foreach($institutionNames as $institutionName)<option value="{{ $institutionName }}"></option>@endforeach</datalist>

    <nav class="jump-nav" aria-label="Dashboard sections">
        <a class="button light small" href="#platform-report">Platform report</a>
        <a class="button light small" href="#registrations">Registrations</a>
        <a class="button light small" href="#accounts">Accounts</a>
        <a class="button light small" href="#listings">Listings</a>
        <a class="button light small" href="#supervision">Supervision</a>
        <a class="button light small" href="#records">Records</a>
        <a class="button light small" href="#audit">Audit trail</a>
        <a class="button light small" href="{{ route('admin.institutions.index') }}">Institutions</a>
    </nav>

    <div class="stats"><div class="stat"><strong>{{ $counts['students'] }}</strong><span>Student accounts</span></div><div class="stat"><strong>{{ $counts['pending_organisations'] + $counts['pending_supervisors'] }}</strong><span>Pending registrations</span></div><div class="stat"><strong>{{ $counts['pending_listings'] }}</strong><span>Listings pending review</span></div><div class="stat"><strong>{{ $counts['organisations'] }}</strong><span>Organisations</span></div></div>

    {{-- ===================== PLATFORM REPORT ===================== --}}
    <section class="card admin-section" id="platform-report">
        <div class="row" style="align-items:flex-start;flex-wrap:wrap"><div><span class="eyebrow">Performance statistics</span><h2 style="margin:7px 0 0">Platform report</h2></div><span class="muted">Generated {{ $report['generated_at']->format('j M Y, g:i a') }}</span></div>

        <div class="report-grid">
            <div class="stat"><strong>{{ $report['users_total'] }}</strong><span>Total accounts</span><p class="report-note">{{ $report['users_new_30_days'] }} new in the last 30 days</p></div>
            <div class="stat"><strong>{{ $report['listings']['open'] }}</strong><span>Open listings</span><p class="report-note">{{ $report['listings_total'] }} listings in total</p></div>
            <div class="stat"><strong>{{ $report['applications_total'] }}</strong><span>Applications</span><p class="report-note">{{ $report['applications_30_days'] }} in the last 30 days · {{ $report['avg_applications_per_listing'] }} per listing</p></div>
            <div class="stat"><strong>{{ $report['placement_rate'] }}%</strong><span>Placement rate</span><p class="report-note">{{ $report['placed_students'] }} {{ \Illuminate\Support\Str::plural('student', $report['placed_students']) }} placed</p></div>
        </div>

        <div class="grid two">
            <div class="card report-card">
                <h3>Performance rates</h3>
                @foreach([
                    ['Slot fill', $report['slot_fill_rate'], $report['slots_filled'].' of '.$report['slots_total'].' positions'],
                    ['Offer / placed', $report['offer_rate'], 'of all applications'],
                    ['Interview', $report['interview_rate'], 'applications at interview stage'],
                    ['Rejected', $report['rejection_rate'], 'of all applications'],
                    ['Students placed', $report['student_placement_rate'], $report['placed_students'].' of '.$report['students'].' students'],
                    ['Supervised', $report['supervision_coverage'], $report['supervised_students'].' of '.$report['students'].' students have a supervisor'],
                    ['Logbooks approved', $report['logbook_approval_rate'], $report['logbooks']['approved'].' of '.$report['logbooks_total'].' entries'],
                ] as $rate)
                    <div class="bar-row wide" title="{{ $rate[2] }}"><span>{{ $rate[0] }}</span><div class="bar"><i style="width:{{ $rate[1] }}%"></i></div><b>{{ $rate[1] }}%</b></div>
                    <p class="report-note" style="margin:-8px 0 10px">{{ $rate[2] }}</p>
                @endforeach
            </div>

            <div class="card report-card">
                <h3>Applications per week</h3>
                <p class="report-note">Last 8 weeks, by week starting</p>
                <div class="mini-bars" role="img" aria-label="Applications submitted per week over the last eight weeks">
                    @foreach($report['weekly'] as $week)
                        <div class="col"><b>{{ $week['total'] }}</b><i style="height:{{ max(2, (int) round($week['total'] / $report['weekly_max'] * 70)) }}%"></i><span>{{ $week['label'] }}</span></div>
                    @endforeach
                </div>
            </div>

            <div class="card report-card">
                <h3>Applications by status</h3>
                @php($statusTotal = max(1, $report['applications_total']))
                @forelse($report['applications'] as $status => $total)
                    <div class="bar-row wide"><span>{{ ucfirst(str_replace('_', ' ', $status)) }}</span><div class="bar"><i class="alt" style="width:{{ (int) round($total / $statusTotal * 100) }}%"></i></div><b>{{ $total }}</b></div>
                @empty
                    <p class="muted">No applications submitted yet.</p>
                @endforelse
            </div>

            <div class="card report-card">
                <h3>Listings and registrations</h3>
                <table class="table"><tbody>
                    <tr><td>Open listings</td><td><b>{{ $report['listings']['open'] }}</b></td></tr>
                    <tr><td>Pending review</td><td><b>{{ $report['listings']['pending'] }}</b></td></tr>
                    <tr><td>Closed</td><td><b>{{ $report['listings']['closed'] }}</b></td></tr>
                    <tr><td>Rejected</td><td><b>{{ $report['listings']['rejected'] }}</b></td></tr>
                    <tr><td>Lecturer / organisation accounts approved</td><td><b>{{ $report['approvals']['approved'] }}</b></td></tr>
                    <tr><td>Awaiting a decision</td><td><b>{{ $report['approvals']['pending'] }}</b></td></tr>
                    <tr><td>Registrations rejected</td><td><b>{{ $report['approvals']['rejected'] }}</b></td></tr>
                </tbody></table>
            </div>

            <div class="card report-card">
                <h3>Most popular organisations</h3>
                @forelse($report['top_organisations'] as $row)
                    <div class="bar-row wide"><span title="{{ $row->name }}" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $row->name }}</span><div class="bar"><i style="width:{{ (int) round($row->total / max(1, $report['top_organisations']->first()->total) * 100) }}%"></i></div><b>{{ $row->total }}</b></div>
                @empty
                    <p class="muted">No applications have been received yet.</p>
                @endforelse
            </div>

            <div class="card report-card">
                <h3>Applications by university</h3>
                @forelse($report['top_universities'] as $row)
                    <div class="bar-row wide"><span title="{{ $row->name }}" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $row->name }}</span><div class="bar"><i class="alt" style="width:{{ (int) round($row->total / max(1, $report['top_universities']->first()->total) * 100) }}%"></i></div><b>{{ $row->total }}</b></div>
                @empty
                    <p class="muted">No applications have been received yet.</p>
                @endforelse
            </div>

            <div class="card report-card" style="grid-column:1/-1">
                <h3>Supervision and activity</h3>
                <div class="report-grid" style="margin-bottom:0">
                    <div class="stat"><strong>{{ $report['logbooks_total'] }}</strong><span>Logbook entries</span><p class="report-note">{{ $report['logbooks']['pending'] }} pending · {{ $report['logbooks']['changes_requested'] }} need changes</p></div>
                    <div class="stat"><strong>{{ $report['visits']['approved'] + $report['visits']['pending'] + $report['visits']['declined'] }}</strong><span>Visit requests</span><p class="report-note">{{ $report['visits']['approved'] }} approved · {{ $report['visits']['pending'] }} pending · {{ $report['visits']['declined'] }} declined</p></div>
                    <div class="stat"><strong>{{ $report['messages_total'] }}</strong><span>Supervision messages</span></div>
                    <div class="stat"><strong>{{ $report['students'] }} / {{ $report['supervisors'] }} / {{ $report['organisations'] }}</strong><span>Students / lecturers / organisations</span></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== REGISTRATIONS ===================== --}}
    <section class="card admin-section" id="registrations"><span class="eyebrow">Registration review</span><h2>Pending registrations</h2><div class="table-wrap"><table class="table"><thead><tr><th>Account</th><th>Details</th><th>Registered</th><th>Decision</th></tr></thead><tbody>
    @forelse($pendingRegistrations as $account)
        <tr>
            <td><b>{{ $account->name }}</b><br>{{ $account->email }}<br><span class="tag warn">Pending</span> <span class="tag">{{ $account->role === \App\Models\User::ROLE_ORGANISATION ? 'Organisation' : 'Lecturer' }}</span></td>
            <td>@if($account->role === \App\Models\User::ROLE_ORGANISATION){{ $account->organisation_phone ?: 'Phone not provided' }}@if($account->organisation_website)<br><a href="{{ $account->organisation_website }}" target="_blank" rel="noopener noreferrer">{{ $account->organisation_website }}</a>@endif<br>{{ $account->organisation_description ?: 'No organisation description provided.' }}@else{{ $account->university ?: 'University not provided' }}@endif</td>
            <td>{{ $account->created_at->format('j M Y') }}</td>
            <td><div class="actions">
                <form method="POST" action="{{ route('admin.users.approve', $account, false) }}">@csrf @method('PATCH')<button class="button small">Approve</button></form>
                <form method="POST" action="{{ route('admin.users.reject', $account, false) }}">@csrf @method('PATCH')<button class="button light small">Reject</button></form>
                <form method="POST" action="{{ route('admin.users.destroy', $account, false) }}" onsubmit="return confirm('Delete this registration permanently?')">@csrf @method('DELETE')<button class="button outline-danger small">Delete</button></form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="4">No registrations are awaiting review.</td></tr>
    @endforelse
    </tbody></table></div>{{ $pendingRegistrations->links() }}</section>

    <section class="card admin-section"><span class="eyebrow">Registration history</span><h2>Approved and rejected accounts</h2><div class="table-wrap"><table class="table"><thead><tr><th>Account</th><th>Organisation / university</th><th>Status</th><th>Decision by</th><th>Decision date</th></tr></thead><tbody>@forelse($registrationHistory as $account)<tr><td>{{ $account->name }}<br>{{ $account->email }}</td><td>{{ $account->role === \App\Models\User::ROLE_ORGANISATION ? ($account->organisation_website ?: 'Organisation') : ($account->university ?: 'University not provided') }}</td><td><span class="tag {{ $account->approval_status === 'rejected' ? 'warn' : '' }}">{{ ucfirst($account->approval_status) }}</span></td><td>{{ $account->approvalDecider?->name ?? 'Not recorded' }}</td><td>{{ $account->approval_decided_at?->format('j M Y, g:i a') ?? 'Not recorded' }}</td></tr>@empty<tr><td colspan="5">No reviewed registrations yet.</td></tr>@endforelse</tbody></table></div>{{ $registrationHistory->links() }}</section>

    {{-- ===================== ACCOUNTS (CRUD) ===================== --}}
    <section class="card admin-section" id="accounts"><span class="eyebrow">Access management</span><h2>Accounts</h2>
        <details class="admin-details"><summary>Add a new account</summary>
            <form method="POST" action="{{ route('admin.users.store', [], false) }}">@csrf
                <div class="form-grid">
                    <div class="field"><label for="new-user-name">Full / organisation name</label><input class="input" id="new-user-name" name="name" required maxlength="120"></div>
                    <div class="field"><label for="new-user-email">Email address</label><input class="input" id="new-user-email" name="email" type="email" required maxlength="255"></div>
                    <div class="field"><label for="new-user-role">Role</label><select class="input" id="new-user-role" name="role" required><option value="student">Student</option><option value="supervisor">Lecturer</option><option value="organisation">Organisation</option></select></div>
                    <div class="field"><label for="new-user-university">University <span class="muted">(students and lecturers)</span></label><input class="input" id="new-user-university" name="university" list="admin-institutions" autocomplete="off" maxlength="180"></div>
                    <div class="field full"><label for="new-user-password">Temporary password (at least 8 characters)</label><input class="input" id="new-user-password" name="password" type="password" required minlength="8" autocomplete="new-password"></div>
                </div>
                <button class="button small" type="submit">Create account</button>
            </form>
        </details>
        <div class="table-wrap" style="margin-top:14px"><table class="table"><thead><tr><th>Name / email</th><th>University</th><th>Role</th><th>Access status</th><th>Manage</th></tr></thead><tbody>@foreach($users as $account)<tr><td>{{ $account->name }}<br>{{ $account->email }}</td><td>{{ $account->university ?? '—' }}</td><td>{{ ucfirst($account->role) }}</td><td><span class="tag {{ $account->approval_status === 'rejected' ? 'warn' : '' }}">{{ ucfirst($account->approval_status ?? ($account->is_approved ? 'approved' : 'pending')) }}</span></td><td>
        @if($account->id !== auth()->id() && $account->role !== \App\Models\User::ROLE_ADMIN)
            <form method="POST" action="{{ route('admin.users.role', $account, false) }}" class="actions">@csrf @method('PATCH')<select class="input" name="role" aria-label="Role for {{ $account->name }}" style="width:auto"><option value="student" @selected($account->role === 'student')>Student</option><option value="supervisor" @selected($account->role === 'supervisor')>Lecturer</option><option value="organisation" @selected($account->role === 'organisation')>Organisation</option></select><button class="button small">Save</button></form>
            <details class="admin-details"><summary>Edit details</summary>
                <form method="POST" action="{{ route('admin.users.update', $account, false) }}">@csrf @method('PATCH')
                    <div class="field"><label for="edit-name-{{ $account->id }}">Name</label><input class="input" id="edit-name-{{ $account->id }}" name="name" value="{{ $account->name }}" required maxlength="120"></div>
                    <div class="field"><label for="edit-email-{{ $account->id }}">Email</label><input class="input" id="edit-email-{{ $account->id }}" name="email" type="email" value="{{ $account->email }}" required maxlength="255"></div>
                    @if($account->role !== \App\Models\User::ROLE_ORGANISATION)<div class="field"><label for="edit-university-{{ $account->id }}">University</label><input class="input" id="edit-university-{{ $account->id }}" name="university" list="admin-institutions" value="{{ $account->university }}" autocomplete="off" maxlength="180"></div>@endif
                    <div class="field"><label for="edit-password-{{ $account->id }}">New password <span class="muted">(optional)</span></label><input class="input" id="edit-password-{{ $account->id }}" name="password" type="password" minlength="8" autocomplete="new-password"></div>
                    <button class="button small" type="submit">Save</button>
                </form>
            </details>
            <div class="actions" style="margin-top:10px"><form method="POST" action="{{ route('admin.users.destroy', $account, false) }}" onsubmit="return confirm('Delete this account and everything linked to it? This cannot be undone.')">@csrf @method('DELETE')<button class="button outline-danger small">Delete</button></form></div>
        @else Protected administrator account @endif
        </td></tr>@endforeach</tbody></table></div>{{ $users->links() }}</section>

    {{-- ===================== LISTINGS: SAVE / REJECT / DELETE ===================== --}}
    <section class="card admin-section" id="listings"><span class="eyebrow">Listing review</span><h2>Kampala internship listings</h2><div class="table-wrap"><table class="table"><thead><tr><th>Role</th><th>Organisation</th><th>Slots / deadline</th><th>Status</th><th>Moderation</th></tr></thead><tbody>@forelse($internships as $internship)<tr><td><b>{{ $internship->title }}</b><br>{{ $internship->field }}</td><td>{{ $internship->organisation->name }}</td><td>{{ $internship->slots_total }} · {{ $internship->closes_at->format('j M Y') }}</td><td><span class="tag {{ in_array($internship->status, ['pending', 'rejected', 'closed'], true) ? 'warn' : '' }}">{{ ucfirst($internship->status) }}</span></td><td>
        <div class="actions">
            <form method="POST" action="{{ route('admin.internships.moderate', $internship, false) }}" class="actions">@csrf @method('PATCH')<select class="input" name="status" aria-label="Status for {{ $internship->title }}" style="width:auto"><option value="open" @selected($internship->status !== 'closed')>Approve / publish</option><option value="closed" @selected($internship->status === 'closed')>Close</option></select><button class="button small">Save</button></form>
            <form method="POST" action="{{ route('admin.internships.moderate', $internship, false) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="button light small" @disabled($internship->status === 'rejected')>Reject</button></form>
            <form method="POST" action="{{ route('admin.internships.destroy', $internship, false) }}" onsubmit="return confirm('Delete this listing and all of its applications? This cannot be undone.')">@csrf @method('DELETE')<button class="button outline-danger small">Delete</button></form>
        </div>
    </td></tr>@empty<tr><td colspan="5">No listings to review.</td></tr>@endforelse</tbody></table></div>{{ $internships->links() }}</section>

    {{-- ===================== SUPERVISION ===================== --}}
    <section class="card admin-section" id="supervision"><span class="eyebrow">Student support setup</span><h2>Assign a university supervisor</h2>@if($students->isEmpty() || $supervisors->isEmpty())<p class="muted">Create student and supervisor accounts first.</p>@else<form method="POST" action="{{ route('admin.supervisors.assign', [], false) }}" class="grid three">@csrf<div class="field"><label for="student_id">Student</label><select class="input" id="student_id" name="student_id" required>@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->name }} · {{ $student->university }}</option>@endforeach</select></div><div class="field"><label for="supervisor_id">Supervisor</label><select class="input" id="supervisor_id" name="supervisor_id" required>@foreach($supervisors as $supervisor)<option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>@endforeach</select></div><button class="button" style="align-self:end">Save assignment</button></form>@endif
        <h3 style="margin-top:22px">Current assignments</h3>
        <div class="table-wrap"><table class="table"><thead><tr><th>Student</th><th>University</th><th>Lecturer</th><th>Action</th></tr></thead><tbody>@forelse($assignments as $assignment)<tr><td>{{ $assignment->student->name }}<br>{{ $assignment->student->email }}</td><td>{{ $assignment->student->university }}</td><td>{{ $assignment->supervisor->name }}<br>{{ $assignment->supervisor->email }}</td><td><form method="POST" action="{{ route('admin.supervisors.destroy', $assignment, false) }}" onsubmit="return confirm('Remove this supervisor assignment?')">@csrf @method('DELETE')<button class="button outline-danger small">Remove</button></form></td></tr>@empty<tr><td colspan="4">No supervision assignments.</td></tr>@endforelse</tbody></table></div>{{ $assignments->links() }}
    </section>

    {{-- ===================== PLATFORM-WIDE RECORDS ===================== --}}
    <section class="card admin-section" id="records"><span class="eyebrow">Platform-wide records</span><h2>All internship applications</h2><div class="table-wrap"><table class="table"><thead><tr><th>Student</th><th>Organisation / internship</th><th>Status</th><th>Applied</th><th>Cover letter</th></tr></thead><tbody>@forelse($applications as $application)<tr><td>{{ $application->student->name }}<br>{{ $application->student->email }}<br>{{ $application->student->university }} · {{ $application->student->course }}</td><td>{{ $application->internship->organisation->name }}<br>{{ $application->internship->title }}</td><td>{{ ucfirst(str_replace('_', ' ', $application->status)) }}</td><td>{{ $application->created_at->format('j M Y') }}</td><td>{{ $application->cover_letter }}</td></tr>@empty<tr><td colspan="5">No applications submitted.</td></tr>@endforelse</tbody></table></div>{{ $applications->links() }}</section>
    <section class="card admin-section"><span class="eyebrow">Platform-wide records</span><h2>All student logbooks</h2><div class="table-wrap"><table class="table"><thead><tr><th>Student</th><th>Week / hours</th><th>Work summary</th><th>Learnings</th><th>Status / reviewer</th></tr></thead><tbody>@forelse($logbooks as $entry)<tr><td>{{ $entry->student->name }}<br>{{ $entry->student->university }}</td><td>Week {{ $entry->week_number }}<br>{{ $entry->hours_worked }} hours</td><td>{{ $entry->work_summary }}</td><td>{{ $entry->learnings }}</td><td>{{ ucfirst(str_replace('_', ' ', $entry->status)) }}<br>{{ $entry->reviewer?->name ?? 'Not reviewed' }}@if($entry->supervisor_feedback)<br>{{ $entry->supervisor_feedback }}@endif</td></tr>@empty<tr><td colspan="5">No logbook entries submitted.</td></tr>@endforelse</tbody></table></div>{{ $logbooks->links() }}</section>
    <section class="card admin-section"><span class="eyebrow">Platform-wide records</span><h2>All supervision visits</h2><div class="table-wrap"><table class="table"><thead><tr><th>Student</th><th>Lecturer</th><th>Requested for</th><th>Location</th><th>Status / notes</th></tr></thead><tbody>@forelse($visits as $visit)<tr><td>{{ $visit->student->name }}<br>{{ $visit->student->university }}</td><td>{{ $visit->supervisor->name }}</td><td>{{ $visit->requested_for->format('j M Y, g:i a') }}</td><td>{{ $visit->location }}</td><td>{{ ucfirst($visit->status) }}<br>{{ $visit->notes }}</td></tr>@empty<tr><td colspan="5">No supervision visits requested.</td></tr>@endforelse</tbody></table></div>{{ $visits->links() }}</section>
    <section class="card admin-section"><span class="eyebrow">Platform-wide records</span><h2>All supervision messages</h2><div class="table-wrap"><table class="table"><thead><tr><th>Student</th><th>Lecturer</th><th>Sender</th><th>Message</th><th>Sent</th></tr></thead><tbody>@forelse($messages as $message)<tr><td>{{ $message->student->name }}</td><td>{{ $message->supervisor->name }}</td><td>{{ $message->sender->name }}</td><td>{{ $message->body }}</td><td>{{ $message->created_at->format('j M Y, g:i a') }}</td></tr>@empty<tr><td colspan="5">No supervision messages.</td></tr>@endforelse</tbody></table></div>{{ $messages->links() }}</section>

    <section class="card admin-section" id="audit" style="margin-bottom:18px"><span class="eyebrow">Audit trail</span><h2>Recent administrator actions</h2><div class="list">@forelse($audits as $audit)<div class="item"><div class="row"><b>{{ str_replace('_', ' ', ucfirst($audit->action)) }}</b><span class="muted">{{ $audit->created_at->format('j M Y, g:i a') }}</span></div><p>{{ $audit->actor?->name ?? 'Former account' }} · {{ class_basename($audit->subject_type) }} #{{ $audit->subject_id }} · {{ json_encode($audit->details) }}</p></div>@empty<p class="muted">No administrator actions recorded yet.</p>@endforelse</div></section>
</div>
@endsection
