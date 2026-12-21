{{--
    THE scholarship search form. Every entry point (floating button, Search
    Again, any inline placement) uses this partial; don't copy its markup.

    Usage: @include('partials.scholarship-search-form', ['ssId' => 'ss-home'])
    ssId prefixes element ids so the form can appear more than once on a page.
    Dropdown data ($ss*) comes from the view composer in AppServiceProvider.
--}}
@php
    $ssId = $ssId ?? 'ss';
    $ssErrors = isset($errors) ? $errors->getBag('scholarshipSearch') : null;
    $ssValue = function ($name) use ($ssCriteria) {
        return old($name, $ssCriteria[$name] ?? null);
    };
@endphp

@once
<style>
.ss-form .ss-search-row{display:flex;flex-direction:column;gap:14px}
.ss-form .ss-field{min-width:0}
.ss-form .ss-field[hidden]{display:none}
.ss-form .ss-field label{display:block;font-size:11px;font-weight:700;text-transform:uppercase;color:#333;margin-bottom:6px}
.ss-form .ss-field select,.ss-form .ss-field input{width:100%;height:42px;min-height:0;padding:0 12px;border:1px solid #d5dbe4;border-radius:6px;background:#fff;font-size:14px;color:#1d2a3d;box-sizing:border-box;margin:0}
.ss-form .ss-field option{font-size:14px}
.ss-form .ss-contact-note{font-size:12px;color:#8a94a6;margin:2px 0 -4px}
.ss-form .ss-field-error{font-size:12px;color:#b4122b;margin:-6px 0 0}
.ss-form .ss-field-error[hidden]{display:none}
.ss-btn{flex:0 0 auto;height:44px;background:#b4122b;color:#fff !important;border:0;border-radius:6px;padding:0 22px;font-weight:700;font-family:inherit;font-size:14px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;white-space:nowrap;text-decoration:none}
.ss-btn:hover{background:#96101f}
.ss-form .ss-btn{width:100%}
</style>
@endonce


<form method="POST" action="{{ route('scholarship_search.submit') }}" autocomplete="off" class="ss-form" data-ss-form novalidate>
@csrf
<div class="ss-search-row">
<div class="ss-field">
<label for="{{ $ssId }}-country_id">Country</label>
<select name="country_id" id="{{ $ssId }}-country_id" required data-ss-msg="Please select a country.">
<option value="">Select country</option>
@foreach($ssCountries as $c)
<option value="{{ $c->id }}" {{ $ssValue('country_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
@endforeach
</select>
</div>
<div class="ss-field">
<label for="{{ $ssId }}-program_level">Program</label>
<select name="program_level" id="{{ $ssId }}-program_level" required data-ss-msg="Please select a program.">
<option value="">Select program</option>
@foreach($ssLevels as $l)
<option value="{{ $l }}" {{ $ssValue('program_level') == $l ? 'selected' : '' }}>{{ $l }}</option>
@endforeach
</select>
</div>
<div class="ss-field">
<label for="{{ $ssId }}-field_of_study">Field of Study</label>
<select name="field_of_study" id="{{ $ssId }}-field_of_study" required data-ss-msg="Please select a field of study.">
<option value="">Select field of study</option>
@foreach($ssFields as $f)
<option value="{{ $f }}" {{ $ssValue('field_of_study') == $f ? 'selected' : '' }}>{{ $f }}</option>
@endforeach
</select>
</div>
<div class="ss-field">
<label for="{{ $ssId }}-grading_type">Academic Criteria Type</label>
<select name="grading_type" id="{{ $ssId }}-grading_type" data-ss-grading required data-ss-msg="Please select an academic criteria type.">
<option value="">Select criteria type</option>
@foreach($ssGradingTypes as $g)
<option value="{{ $g }}" {{ $ssValue('grading_type') == $g ? 'selected' : '' }}>{{ $g }}</option>
@endforeach
</select>
</div>
{{-- Options are filled by the script below for the selected criteria type. --}}
<div class="ss-field" data-ss-score-field hidden>
<label for="{{ $ssId }}-academic_score" data-ss-score-label>Academic Score</label>
<select name="academic_score" id="{{ $ssId }}-academic_score" data-ss-score data-ss-msg="Please select your academic score." data-selected="{{ $ssValue('academic_score') }}" disabled>
<option value="">Select score</option>
</select>
</div>
<p class="ss-contact-note">Provide a phone number, an email address, or both.</p>
<div class="ss-field">
<label for="{{ $ssId }}-email">Email Address</label>
<input type="email" name="email" id="{{ $ssId }}-email" data-ss-email placeholder="student@example.com" maxlength="191" value="{{ $ssValue('email') }}">
</div>
<div class="ss-field">
<label for="{{ $ssId }}-phone">Phone Number</label>
<input type="tel" name="phone" id="{{ $ssId }}-phone" data-ss-phone placeholder="e.g. 0300 1234567" value="{{ $ssValue('phone') }}">
</div>
{{-- Shows the client-side check's message, or the server's after a failed submit. --}}
<p class="ss-field-error" data-ss-error role="alert" @if(!$ssErrors || !$ssErrors->any()) hidden @endif>{{ $ssErrors ? $ssErrors->first() : '' }}</p>
<button type="submit" class="ss-btn"><i class="fas fa-search"></i> Search Scholarships</button>
</div>
</form>

@once
<script>
(function () {
    // Score bands per criteria type, from Scholarship::SCORE_BANDS.
    var scoreBands = @json($ssScoreBands);
    var CONTACT_MESSAGE = 'Please provide either a phone number or email address.';

    // All listeners are on document and registered right away (not on
    // DOMContentLoaded): the drawer can be opened while the rest of the page
    // is still loading, and the form must already be guarded then.
    function formOf(el) {
        return el && el.closest ? el.closest('form[data-ss-form]') : null;
    }

    function renderScores(form, keepValue) {
        var gradingType = form.querySelector('[data-ss-grading]');
        var scoreField = form.querySelector('[data-ss-score-field]');
        var scoreLabel = form.querySelector('[data-ss-score-label]');
        var score = form.querySelector('[data-ss-score]');
        var bands = scoreBands[gradingType.value] || [];
        score.options.length = 1; // keep the "Select score" placeholder
        bands.forEach(function (band) {
            score.add(new Option(band.label, band.value));
        });
        // Only keep a previous value if it belongs to the current type.
        score.value = keepValue && bands.some(function (b) { return b.value === keepValue; }) ? keepValue : '';

        var show = bands.length > 0;
        scoreField.hidden = !show;
        score.disabled = !show; // a disabled select isn't submitted
        score.required = show;
        scoreLabel.textContent = show ? gradingType.value + ' Score' : 'Academic Score';
    }

    function setError(form, message, field) {
        var error = form.querySelector('[data-ss-error]');
        error.textContent = message || '';
        error.hidden = !message;
        if (field) field.focus();
    }

    function validate(form) {
        var fields = form.querySelectorAll('select[required]:not([disabled])');
        for (var i = 0; i < fields.length; i++) {
            if (!fields[i].value) {
                return [fields[i].getAttribute('data-ss-msg'), fields[i]];
            }
        }
        var phone = form.querySelector('[data-ss-phone]');
        var email = form.querySelector('[data-ss-email]');
        if (phone.value.trim() === '' && email.value.trim() === '') {
            return [CONTACT_MESSAGE, email];
        }
        if (email.value.trim() !== '' && !email.checkValidity()) {
            return ['Please enter a valid email address.', email];
        }
        return null;
    }

    // Capture phase, so this runs before any other submit handler on the page.
    document.addEventListener('submit', function (e) {
        var form = formOf(e.target);
        if (!form) return;
        var problem = validate(form);
        if (problem) {
            e.preventDefault();
            e.stopImmediatePropagation();
            setError(form, problem[0], problem[1]);
        } else {
            setError(form, '');
        }
    }, true);

    document.addEventListener('change', function (e) {
        var form = formOf(e.target);
        if (!form) return;
        if (e.target.hasAttribute('data-ss-grading')) renderScores(form, '');
        setError(form, '');
    });

    document.addEventListener('input', function (e) {
        var form = formOf(e.target);
        if (form) setError(form, '');
    });

    // Fill the score dropdown for a criteria type that's already selected
    // (Search Again / failed submit). Forms rendered later on the page are
    // picked up on DOMContentLoaded; the flag stops a second run.
    function initScores() {
        Array.prototype.forEach.call(document.querySelectorAll('form[data-ss-form]:not([data-ss-ready])'), function (form) {
            form.setAttribute('data-ss-ready', '');
            renderScores(form, form.querySelector('[data-ss-score]').getAttribute('data-selected'));
        });
    }
    initScores();
    document.addEventListener('DOMContentLoaded', initScores);
})();
</script>
@endonce
