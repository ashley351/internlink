@extends('layouts.internlink')
@section('title', $internship->title.' · InternLink')
@push('head')
<style>
    .internship-detail-page{padding:34px 0 64px}
    .detail-back{display:inline-flex;align-items:center;gap:8px;margin-bottom:18px;color:var(--green);font-weight:700}
    .detail-layout{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(270px,.7fr);gap:20px;align-items:start}
    .detail-main,.detail-aside{padding:clamp(21px,4vw,34px)}
    .detail-title{margin:13px 0 8px;font-size:clamp(30px,4.5vw,43px);line-height:1.15}
    .detail-company{margin:0;color:var(--muted);font-size:16px}
    .detail-facts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:25px 0;padding:19px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
    .detail-fact span{display:block;color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:.06em}
    .detail-fact strong{display:block;margin-top:5px;font-size:14px}
    .detail-section{padding:20px 0;border-bottom:1px solid var(--line)}
    .detail-section:last-child{border-bottom:0;padding-bottom:0}
    .detail-section h2{margin:0 0 10px;font-size:19px}
    .detail-copy{margin:0;color:var(--muted);line-height:1.8;white-space:pre-line;overflow-wrap:anywhere}
    .detail-contact{display:grid;gap:8px;margin-top:16px;padding:15px;border-radius:12px;background:var(--surface-2)}
    .detail-contact a{color:var(--green);font-weight:700;overflow-wrap:anywhere}
    .detail-application-letter{display:grid;gap:7px;margin:16px 0;padding:14px;border:1px solid var(--line);border-radius:12px;background:var(--surface-2)}
    .detail-application-letter p{margin:0;color:var(--muted);font-size:13px;line-height:1.6}
    .detail-application-letter a{color:var(--green);font-weight:700}
    .detail-aside{position:sticky;top:20px}
    .detail-aside h2{margin:0 0 10px;font-size:21px}
    .detail-aside>p{color:var(--muted);line-height:1.65}
    .detail-slots{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:13px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line);margin:16px 0}
    .detail-slots strong{color:var(--green)}
    .detail-match{display:grid;gap:7px;margin:16px 0;padding:14px;border:1px solid var(--line);border-radius:12px;background:var(--surface-2)}
    .detail-match strong{font-size:20px;color:var(--green)}
    .detail-match p{margin:0;color:var(--muted);font-size:13px}
    .detail-aside .button{width:100%;margin-top:8px}
    @media(max-width:800px){.detail-layout{grid-template-columns:1fr}.detail-aside{position:static}}
    @media(max-width:520px){.internship-detail-page{padding:23px 0 44px}.detail-facts{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>
@endpush
@section('content')
<div class="wrap internship-detail-page">
    <a class="detail-back" href="{{ route('internships.index') }}">← All internship opportunities</a>
    <div class="detail-layout">
        <article class="card detail-main">
            <span class="tag">{{ $internship->field }}</span>
            <h1 class="detail-title">{{ $internship->title }}</h1>
            <p class="detail-company">{{ $internship->organisation->name }}</p>
            <div class="detail-facts">
                <div class="detail-fact"><span>Location</span><strong>{{ $internship->location }}</strong></div>
                <div class="detail-fact"><span>Duration</span><strong>{{ $internship->duration_weeks }} weeks</strong></div>
                <div class="detail-fact"><span>Field</span><strong>{{ $internship->field }}</strong></div>
                <div class="detail-fact"><span>Positions available</span><strong>{{ max(0, $internship->slots_total - $internship->filled_slots) }} of {{ $internship->slots_total }}</strong></div>
                <div class="detail-fact"><span>Application deadline</span><strong>{{ $internship->closes_at->format('j M Y') }}</strong></div>
                <div class="detail-fact"><span>Date posted</span><strong>{{ $internship->created_at->format('j M Y') }}</strong></div>
            </div>

            <section class="detail-section"><h2>About this internship</h2><p class="detail-copy">{{ $internship->description }}</p></section>
            <section class="detail-section"><h2>Responsibilities and duties</h2><p class="detail-copy">{{ filled($internship->responsibilities) ? $internship->responsibilities : 'The organisation has not provided separate responsibilities for this listing.' }}</p></section>
            <section class="detail-section"><h2>Qualifications and skills</h2>
                @if(filled($internship->required_qualifications))
                    <p class="detail-copy">{{ $internship->required_qualifications }}</p>
                @elseif($internship->eligible_courses)
                    <p class="detail-copy">Eligible courses: {{ implode(', ', $internship->eligible_courses) }}.</p>
                @else
                    <p class="detail-copy">The organisation has not provided specific qualifications or eligible-course restrictions for this listing.</p>
                @endif
            </section>
            <section class="detail-section"><h2>Payment information</h2><p class="detail-copy">{{ filled($internship->payment_information) ? $internship->payment_information : 'Payment information has not been provided by the organisation.' }}</p></section>
            <section class="detail-section"><h2>Application requirements</h2><p class="detail-copy">{{ filled($internship->application_requirements) ? $internship->application_requirements : 'No additional application-document instructions have been provided.' }}</p></section>
            <section class="detail-section"><h2>Organisation</h2><p class="detail-copy">{{ $internship->organisation->name }}</p>
                @if(filled($internship->organisation->organisation_description))<p class="detail-copy" style="margin-top:8px">{{ $internship->organisation->organisation_description }}</p>@endif
                @if(filled($internship->organisation->organisation_website))
                    <div class="detail-contact"><span class="muted">Organisation website</span><a href="{{ $internship->organisation->organisation_website }}" target="_blank" rel="noopener noreferrer">{{ $internship->organisation->organisation_website }}</a></div>
                @endif
                @if(filled($internship->organisation->organisation_phone))
                    <div class="detail-contact"><span class="muted">Organisation telephone</span><a href="tel:{{ $internship->organisation->organisation_phone }}">{{ $internship->organisation->organisation_phone }}</a></div>
                @endif
                @if(filled($internship->organisation->email))
                    <div class="detail-contact"><span class="muted">Organisation contact</span><a href="mailto:{{ $internship->organisation->email }}">{{ $internship->organisation->email }}</a></div>
                @endif
            </section>
        </article>

        <aside class="card detail-aside">
            <span class="eyebrow">Application</span><h2>Interested in this placement?</h2>
            <p>Review the organisation’s requirements above before applying. Applications require a student account.</p>
            @if($matchScore !== null)
                <div class="detail-match">
                    <span class="eyebrow">Match score</span>
                    <strong>{{ $matchScore }}%</strong>
                    <p>{{ $matchScore >= 80 ? 'Strong match for your course and profile.' : ($matchScore >= 50 ? 'Partial match for this opportunity.' : 'Low match based on your course and profile.') }}</p>
                </div>
            @endif
            <div class="detail-slots"><span>Remaining positions</span><strong>{{ max(0, $internship->slots_total - $internship->filled_slots) }}</strong></div>
            @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
            @if($errors->any())<div class="notice" role="alert">{{ $errors->first() }}</div>@endif
            @guest
                <p class="muted">Sign in with your student account to continue.</p>
                <a class="button" href="{{ route('login') }}">Sign in</a>
                <a class="button light" href="{{ route('register') }}">Create account</a>
            @else
                @if(! auth()->user()->hasRole('student'))
                    <p class="muted">Only student accounts can apply to internship opportunities.</p>
                @elseif($alreadyApplied)
                    <p class="notice">You have already applied to this internship.</p>
                @elseif($internship->slots_total - $internship->filled_slots < 1)
                    <p class="notice">This internship has filled all its positions.</p>
                @elseif(! $applicationLetterAvailable)
                    <p class="notice">Add your application letter to your student profile before applying.</p>
                    <a class="button" href="{{ route('student.profile') }}">Manage student profile</a>
                @else
                    <div class="detail-application-letter">
                        <strong>Application letter for {{ $internship->organisation->name }}</strong>
                        <p>Your saved letter will be included with this application. Review it before submitting.</p>
                        <a href="{{ route('student.profile.application-letter') }}">Review your saved application letter</a>
                        <a href="{{ route('student.profile') }}">Replace application letter</a>
                    </div>
                    <form method="POST" action="{{ route('internships.apply', $internship, false) }}">
                        @csrf
                        <div class="field"><label for="cover_letter">Introductory letter to {{ $internship->organisation->name }}</label><textarea class="input" id="cover_letter" name="cover_letter" rows="8" minlength="40" maxlength="5000" required>{{ old('cover_letter') }}</textarea><small class="muted">Explain why you are interested in this specific placement.</small>@error('cover_letter')<small style="color:var(--danger)">{{ $message }}</small>@enderror</div>
                        <h3>Academic information</h3>
                        <p class="muted">Enter the academic details you want this organisation to review with your application.</p>
                        <div class="field"><label for="university">University or institution</label><input class="input" id="university" name="university" value="{{ old('university') }}" maxlength="255" required>@error('university')<small style="color:var(--danger)">{{ $message }}</small>@enderror</div>
                        <div class="field"><label for="campus">Campus</label><input class="input" id="campus" name="campus" value="{{ old('campus') }}" maxlength="120" required>@error('campus')<small style="color:var(--danger)">{{ $message }}</small>@enderror</div>
                        <div class="field"><label for="faculty">Faculty</label><input class="input" id="faculty" name="faculty" value="{{ old('faculty') }}" maxlength="160" required>@error('faculty')<small style="color:var(--danger)">{{ $message }}</small>@enderror</div>
                        <div class="field"><label for="course">Course or programme</label><input class="input" id="course" name="course" value="{{ old('course') }}" maxlength="120" required>@error('course')<small style="color:var(--danger)">{{ $message }}</small>@enderror</div>
                        <div class="field"><label for="year_of_study">Year of study</label><select class="input" id="year_of_study" name="year_of_study" required><option value="">Choose your year</option>@foreach(range(1, 4) as $year)<option value="{{ $year }}" @selected((string) old('year_of_study') === (string) $year)>Year {{ $year }}</option>@endforeach</select>@error('year_of_study')<small style="color:var(--danger)">{{ $message }}</small>@enderror</div>
                        <div class="field"><label for="student_registration_number">Student registration number</label><input class="input" id="student_registration_number" name="student_registration_number" value="{{ old('student_registration_number') }}" maxlength="100" required>@error('student_registration_number')<small style="color:var(--danger)">{{ $message }}</small>@enderror</div>
                        <div class="field"><label for="academic_interests">Academic interests</label><textarea class="input" id="academic_interests" name="academic_interests" rows="4" maxlength="2000" required>{{ old('academic_interests') }}</textarea>@error('academic_interests')<small style="color:var(--danger)">{{ $message }}</small>@enderror</div>
                @endif
            @endguest
        </aside>
    </div>
</div>
@endsection
