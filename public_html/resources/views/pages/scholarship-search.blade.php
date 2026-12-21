<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<title>Scholarship Search | HS Consultants</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<meta name="description" content="Find universities and scholarships that match your country and program.">
<meta name="robots" content="index,follow">
<link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/alpha_responsive.css')}}" />
<link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/addons_responsive.css')}}" />
<script type="text/javascript" src="{{asset('assets/_ui/shared/js/analyticsmediator.js')}}"></script>
<style>
    body{
        font-family: inherit
    }
.ss-wrap{max-width:1240px;margin:0 auto;padding:0 16px}
.ss-hero{position:relative;background:linear-gradient(90deg,rgba(6,38,89,.85) 0%,rgba(6,38,89,.45) 55%,rgba(6,38,89,.12) 100%),url('{{ asset('assets/images/study-in-the-australia/study-in-the-australia-header.jpg') }}') center/cover no-repeat;color:#fff;padding:90px 84px}
.ss-hero h1{color:#fff;font-size:38px;line-height:1.2;margin:0 0 12px;font-weight:700}
/* .ss-hero h1 .ss-accent{display:block;color:#f6b93b} */
.ss-accent{color:#2ec4a6}
.ss-line{content:"";width:250px;height:6px;background:#2ec4a6;border-radius:30%}
.ss-hero p{max-width:440px;margin:0;font-size:14px;line-height:1.5;opacity:.92}
/* Spacing lives on the column: the site stylesheet zeroes the h2's own margin. */
.ss-results{min-width:0;padding:28px 0 12px}
.ss-btn.ss-btn-outline{background:#fff;color:#b4122b !important;border:1px solid #b4122b}
.ss-btn.ss-btn-outline:hover{background:#b4122b;color:#fff !important}
.ss-intro{padding:32px 24px;background:#f4f7fb;border:1px dashed #d5dbe4;border-radius:12px;color:#51607a;font-size:14px;text-align:center}
.ss-intro i.ss-intro-icon{display:block;font-size:26px;color:#0b4aa8;margin-bottom:10px}
.ss-intro p{margin:0 0 16px}
.ss-empty{padding:16px;background:#fff8e1;border:1px solid #f0e0a0;border-radius:6px;margin-bottom:18px}

/* Results header + expert guidance box */
/* White bar overlapping the bottom of the hero, like the search form. */
.ss-results-head{position:relative;z-index:2;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px 24px;margin:-84px 0 24px;background:#fff;border-radius:10px;box-shadow:0 10px 30px rgba(6,38,89,.15);padding:18px 20px}
.ss-results-title{min-width:0}
.ss-count-heading{margin:0;font-size:28px;font-weight:700;color:#0b2a5b}
.ss-results-title p{margin:6px 0 12px;color:#51607a;font-size:14px}
.ss-help{display:flex;align-items:center;flex-wrap:wrap;gap:14px;background:#eef3fb;border-radius:12px;padding:14px 16px;max-width:100%}
.ss-help-icon{flex:0 0 42px;width:42px;height:42px;border-radius:50%;background:#1f5fd6;color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px}
.ss-help-text{min-width:0;flex:1 1 200px}
.ss-help-text b{display:block;font-size:13px;color:#0b2a5b}
.ss-help-text small{display:block;font-size:12px;color:#51607a}
.ss-help .ss-help-btn{background:#b4122b;color:#fff !important;border:1px solid #b4122b;border-radius:8px;padding:10px 16px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap}
.ss-help .ss-help-btn:hover{background:#fff;color:#b4122b !important}

/* Two columns: matched scholarships | explore more */
.ss-layout{display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:24px;align-items:start}
.ss-layout.ss-layout-single{grid-template-columns:minmax(0,1fr)}
.ss-list{min-width:0}

/* Main scholarship card */
.ss-card{display:flex;align-items:flex-start;gap:20px;background:#fff;border:1px solid #e3e8ef;border-radius:12px;box-shadow:0 2px 10px rgba(6,38,89,.05);padding:20px;margin-bottom:18px}
.ss-avatar{flex:0 0 112px;width:112px;height:112px;border-radius:50%;background-color:#dde3ea;background-size:cover;background-position:center;border:3px solid #eef1f5}
.ss-main{flex:1 1 auto;min-width:0}
.ss-uni h3{margin:0;font-size:20px;color:#0b2a5b;font-weight:700}
.ss-loc{color:#8a94a6;font-size:13px;margin-top:4px}
.ss-loc i{margin-right:6px}
.ss-stats{display:inline-flex;flex-wrap:nowrap;align-items:center;max-width:100%;margin-top:12px;background:#f4f7fb;border-radius:8px;padding:10px 16px}
.ss-stat{display:flex;align-items:flex-start;gap:8px;padding:0 18px;border-left:1px solid #e3e8ef;min-width:0}
.ss-stat:first-child{padding-left:0;border-left:0}
.ss-stat i{color:#1f5fd6;font-size:13px;margin-top:2px}
.ss-stat small{display:block;font-size:10px;text-transform:uppercase;font-weight:700;color:#8a94a6;letter-spacing:.4px}
.ss-stat b{display:block;font-size:14px;color:#0b2a5b;overflow-wrap:anywhere}
/* Scholarship value: no label, larger, to stand out. */
.ss-card .ss-stat.ss-amount-stat{align-items:center}
.ss-card .ss-stat.ss-amount-stat b{color:#b4122b !important;font-size:26px;font-weight:800;line-height:1.1;white-space:nowrap}
/* Criteria: values and text are printed exactly as stored. */
.ss-criteria{margin-top:14px;background:#eefaf4;border-radius:10px;padding:12px 14px}
.ss-criterion{display:flex;align-items:flex-start;gap:10px;min-width:0}
.ss-criterion + .ss-criterion{border-top:1px solid #d6efe3;padding-top:10px;margin-top:10px}
.ss-criterion > i{flex-shrink:0;font-size:18px;margin-top:2px;color:#1fa37f}
.ss-criterion.ss-criterion-other > i{color:#1f5fd6}
.ss-criterion > div{min-width:0}
.ss-criterion b{display:block;font-size:13px;color:#1a8a6b;overflow-wrap:anywhere}
.ss-criterion.ss-criterion-other b{color:#0b2a5b}
.ss-criterion small{display:block;font-size:13px;color:#51607a;overflow-wrap:anywhere;white-space:pre-line;line-height:1.5}
.ss-tag{margin-top:14px;background:#fde8ec;color:#b4122b !important;font-size:12px;font-weight:700;border-radius:14px;padding:6px 14px;display:inline-flex;align-items:center;gap:6px;max-width:100%}
/* Own column, pinned to the top right: criteria length can't move the buttons. */
.ss-actions{flex:0 0 210px;width:210px;display:flex;flex-direction:column;align-items:stretch;gap:8px;align-self:flex-start;margin-top:8px;text-align:center}
.ss-actions small{font-size:12px;color:#51607a}
.ss-actions a{text-decoration:none}
.ss-actions .ss-contact{display:block;width:100%;border-radius:8px;padding:12px 10px;font-size:14px;font-weight:700;background:#b4122b;color:#fff !important;border:1px solid #b4122b;box-shadow:0 4px 12px rgba(180,18,43,.25)}
.ss-actions .ss-contact:hover{background:#fff;color:#b4122b !important}
.ss-actions a.ss-link{font-size:13px;font-weight:600;color:#b4122b !important;line-height:1.5}
.ss-actions a.ss-link:hover{text-decoration:underline}

/* Explore more: scholarships without a minimum academic requirement */
.ss-explore{background:#f4f7fb;border:1px solid #e3e8ef;border-radius:14px;padding:18px}
.ss-explore-head{display:flex;gap:12px;align-items:flex-start}
.ss-explore-icon{flex:0 0 40px;width:40px;height:40px;border-radius:50%;background:#5b4ce0;color:#fff;display:flex;align-items:center;justify-content:center;font-size:16px}
.ss-explore-head h3{margin:0;font-size:20px;font-weight:700;color:#0b2a5b}
.ss-explore-head p{margin:4px 0 0;font-size:13px;line-height:1.5;color:#51607a}
.ss-ex-card{display:flex;gap:12px;align-items:flex-start;background:#fff;border-radius:12px;padding:14px;margin-top:14px;box-shadow:0 1px 6px rgba(6,38,89,.04)}
.ss-ex-avatar{flex:0 0 64px;width:64px;height:64px;border-radius:50%;background-color:#dde3ea;background-size:cover;background-position:center}
.ss-ex-body{flex:1 1 auto;min-width:0}
.ss-ex-top{display:flex;justify-content:space-between;align-items:flex-start;gap:8px}
.ss-ex-top h4{margin:0;font-size:15px;font-weight:700;color:#0b2a5b;overflow-wrap:anywhere}
.ss-ex-badge{flex-shrink:0;background:#e6f6ee;color:#1a8a6b;border-radius:14px;font-size:11px;font-weight:700;padding:4px 10px;white-space:nowrap}
.ss-ex-body .ss-loc{font-size:12px}
.ss-ex-list{list-style:none;margin:10px 0 0;padding:0}
.ss-ex-list li{display:flex;gap:8px;font-size:12px;line-height:1.5;color:#51607a;margin-top:4px}
.ss-ex-list li i{color:#1f5fd6;margin-top:3px;flex-shrink:0}
.ss-ex-list li span{min-width:0;overflow-wrap:anywhere;white-space:pre-line}
.ss-ex-list li em{font-style:normal;color:#1f5fd6}
.ss-ex-btn{display:inline-block;margin-top:12px;background:#fff;border:1px solid #b4122b;color:#b4122b !important;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:700;text-decoration:none}
.ss-ex-btn:hover{background:#b4122b;color:#fff !important}

button[data-ss-contact]{font-family:inherit;cursor:pointer;line-height:normal}

/* Contact popup (nothing is stored yet; submit only shows the success message). */
.ss-modal{position:fixed;top:0;right:0;bottom:0;left:0;z-index:10000;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(6,20,45,.55)}
.ss-modal.is-open{display:flex}
.ss-modal-box{position:relative;width:100%;max-width:420px;max-height:calc(100vh - 32px);overflow-y:auto;background:#fff;border-radius:14px;box-shadow:0 20px 50px rgba(6,38,89,.3);padding:26px 24px 24px}
.ss-modal-close{position:absolute;top:10px;right:12px;background:none;border:0;font-size:24px;line-height:1;color:#8a94a6;cursor:pointer;padding:4px}
.ss-modal-close:hover{color:#b4122b}
.ss-modal h3{margin:0 0 4px;font-size:20px;font-weight:700;color:#0b2a5b}
.ss-modal p{margin:0 0 18px;font-size:13px;color:#51607a}
.ss-modal-field{margin-bottom:14px}
.ss-modal-field[hidden]{display:none}
.ss-modal-field label{display:block;margin-bottom:6px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#0b2a5b}
.ss-modal-field select{width:100%;height:42px;border:1px solid #d5dbe4;border-radius:8px;padding:0 10px;font-size:14px;font-family:inherit;color:#0b2a5b;background:#fff}
.ss-modal-field select:focus{outline:0;border-color:#b4122b}
.ss-modal-error{display:none;margin-top:4px;font-size:12px;color:#b4122b}
.ss-modal-field.has-error select{border-color:#b4122b}
.ss-modal-field.has-error .ss-modal-error{display:block}
.ss-modal-submit{width:100%;margin-top:6px;background:#b4122b;color:#fff;border:1px solid #b4122b;border-radius:8px;padding:12px;font-size:14px;font-weight:700;font-family:inherit;cursor:pointer}
.ss-modal-submit:hover{background:#fff;color:#b4122b}
.ss-modal form[hidden],.ss-modal-success[hidden]{display:none}
.ss-modal-success{text-align:center;padding:10px 0 4px}
.ss-modal-success i{font-size:46px;color:#1fa37f;margin-bottom:12px}
.ss-modal-success h3{margin-bottom:8px}
.ss-modal-success p{margin-bottom:18px}

@media(max-width:991px){
.ss-layout{grid-template-columns:minmax(0,1fr)}
}

@media(max-width:767px){
.ss-hero{padding:32px 0 76px}
.ss-hero h1{font-size:28px;margin: 0}
.ss-line{margin-top:8px}
.ss-count-heading{font-size:22px}
.ss-results-head{margin-top:-64px;padding:16px}
.ss-card{flex-wrap:wrap;gap:14px;padding:16px}
.ss-avatar{flex-basis:72px;width:72px;height:72px}
.ss-main{flex:1 1 calc(100% - 86px)}
.ss-stats{display:flex;flex-wrap:wrap;row-gap:10px}
.ss-stat{padding:0 12px}
.ss-card .ss-stat.ss-amount-stat{flex:1 1 100%;padding:0;border-left:0}
.ss-card .ss-stat.ss-amount-stat + .ss-stat{padding-left:0;border-left:0}
.ss-actions{flex:1 1 100%;width:100%;margin-top:0}
.ss-help .ss-help-btn{width:100%;text-align:center}
}
</style>
</head>

<body class="pageType-ContentPage language-en">

<main>
@include('partials.header')

<section class="ss-hero">
<div class="ss-wrap">
<h1>Find Your Perfect <span class="ss-accent">Scholarship</span></h1>
<div class="ss-line"></div>
</div>
</section>

<div class="ss-wrap">
<section class="ss-results">
@php
    // Campus photos are placeholders until real per-university images are added.
    $campusImages = collect(['sydneythumb', 'melbournethumb', 'brisbanethumb', 'adelaidethumb', 'perththumb', 'canberrathumb', 'hobartthumb'])
        ->map(function ($n) { return 'study-in-the-australia/citythumb/' . $n . '.jpg'; })
        ->shuffle()->values()->all();
    $avatarFor = function ($u, $i) use ($campusImages) {
        return $u['image'] ?? asset('assets/images/' . $campusImages[$i % count($campusImages)]);
    };
    // Display only (search results are unchanged): scholarships with a
    // min_cgpa + eligibility_type are listed on the left, the rest under
    // "Explore More Scholarships".
    $withRequirement = collect($scholarships)->filter(function ($u) { return $u['has_min_requirement']; });
    $exploreMore = collect($scholarships)->reject(function ($u) { return $u['has_min_requirement']; });
@endphp

{{-- Both buttons open the site-wide drawer (partials.scholarship-search-drawer). --}}
@if($searched)
<div class="ss-results-head">
<div class="ss-results-title">
<h2 class="ss-count-heading">Scholarship Search Results</h2>
<p>We found {{ count($scholarships) }} {{ count($scholarships) === 1 ? 'scholarship' : 'scholarships' }} based on your preferences. Explore the best options below.</p>
<button type="button" class="ss-btn ss-btn-outline" data-ss-open><i class="fas fa-redo"></i> Search Again</button>
</div>
<div class="ss-help">
<span class="ss-help-icon"><i class="fas fa-headset"></i></span>
<div class="ss-help-text"><b>Need help choosing the right scholarship?</b><small>Our experts can guide you based on your profile.</small></div>
<button type="button" class="ss-help-btn" data-ss-contact>Get Expert Guidance &rarr;</button>
</div>
</div>
@else
<div class="ss-intro">
<i class="fas fa-graduation-cap ss-intro-icon"></i>
<p>Tell us your country, program and academic details to see the scholarships you may be eligible for.</p>
<button type="button" class="ss-btn" data-ss-open><i class="fas fa-search"></i> Search Scholarships</button>
</div>
@endif

@if($searched && count($scholarships) === 0)
<div class="ss-empty">No scholarships match your search criteria yet. Please try a different combination or <a href="{{ route('contact') }}">contact our counselors</a>.</div>
@endif

@if(count($scholarships))
<div class="ss-layout {{ $exploreMore->isEmpty() ? 'ss-layout-single' : '' }}">
<div class="ss-list">
@if($withRequirement->isEmpty())
<div class="ss-empty">No scholarships with a minimum academic requirement matched your search. See the other options under Explore More Scholarships.</div>
@endif

@foreach($withRequirement as $i => $u)
<div class="ss-card">
<div class="ss-avatar" style="background-image:url('{{ $avatarFor($u, $i) }}')"></div>
<div class="ss-main">
<div class="ss-uni">
<h3>{{ $u['name'] }}</h3>
<div class="ss-loc"><i class="fas fa-map-marker-alt"></i>{{ $u['city'] }}</div>
</div>
<div class="ss-stats">
<div class="ss-stat ss-amount-stat">
<b>{{ $u['amount'] }}</b>
</div>
<div class="ss-stat">
<i class="fas fa-graduation-cap"></i>
<div><small>Min. Eligibility</small><b>{{ $u['eligibility'] }}</b></div>
</div>
<div class="ss-stat">
<i class="fas fa-list-alt"></i>
<div><small>Program</small><b>{{ $u['program'] }} &middot; {{ $u['field'] }}</b></div>
</div>
</div>

{{-- Criteria come from academic_criteria_2 / other_criteria; empty ones are skipped.
@if(count($u['academic_criteria']) || $u['other_criteria'] !== null)
<div class="ss-criteria">
@foreach($u['academic_criteria'] as $criterion)
<div class="ss-criterion">
<i class="fas fa-check-circle"></i>
<div><b>Academic Criteria</b><small>{{ $criterion }}</small></div>
</div>
@endforeach
@if($u['other_criteria'] !== null)
<div class="ss-criterion ss-criterion-other">
<i class="fas fa-info-circle"></i>
<div><b>Other Criteria</b><small>{{ $u['other_criteria'] }}</small></div>
</div>
@endif
</div>
@endif --}}

<span class="ss-tag"><i class="fas fa-award"></i> {{ $u['tag'] }}</span>
</div>

<div class="ss-actions">
<small>Get more info about it</small>
<button type="button" class="ss-contact" data-ss-contact>Contact Us &rarr;</button>
{{-- Links come from the scholarship's scholarship_link / website_link columns; hidden when empty. --}}
@if($u['scholarship_link'])
<a class="ss-link" href="{{ $u['scholarship_link'] }}" target="_blank" rel="noopener">View Scholarship Details &rarr;</a>
@endif
@if($u['website_link'])
<a class="ss-link" href="{{ $u['website_link'] }}" target="_blank" rel="noopener">Visit University Website &rarr;</a>
@endif
</div>
</div>
@endforeach
</div>

@if($exploreMore->isNotEmpty())
<aside class="ss-explore">
<div class="ss-explore-head">
<span class="ss-explore-icon"><i class="fas fa-compass"></i></span>
<div>
<h3>Explore More Scholarships</h3>
<p>These scholarships don't have a minimum academic requirement but may have other eligibility criteria.</p>
</div>
</div>

@foreach($exploreMore as $i => $u)
<div class="ss-ex-card">
<div class="ss-ex-avatar" style="background-image:url('{{ $avatarFor($u, $i) }}')"></div>
<div class="ss-ex-body">
<div class="ss-ex-top">
<h4>{{ $u['name'] }}</h4>
<span class="ss-ex-badge">No Min. Marks</span>
</div>
<div class="ss-loc"><i class="fas fa-map-marker-alt"></i>{{ $u['city'] }}</div>
<ul class="ss-ex-list">
<li><i class="fas fa-check-circle"></i><span><em>Scholarship:</em> {{ $u['tag'] }}</span></li>
<li><i class="fas fa-check-circle"></i><span><em>Scholarship Value:</em> {{ $u['amount'] }}</span></li>
<li><i class="fas fa-check-circle"></i><span><em>Program:</em> {{ $u['program'] }} &middot; {{ $u['field'] }}</span></li>
@foreach($u['academic_criteria'] as $criterion)
<li><i class="fas fa-check-circle"></i><span><em>Academic Criteria:</em> {{ $criterion }}</span></li>
@endforeach
@if($u['other_criteria'] !== null)
<li><i class="fas fa-check-circle"></i><span><em>Other Criteria:</em> {{ $u['other_criteria'] }}</span></li>
@endif
</ul>
<button type="button" class="ss-ex-btn" data-ss-contact>Get More Info About It &rarr;</button>
</div>
</div>
@endforeach
</aside>
@endif
</div>
@endif
</section>

</div>

<div style="display:none" id="populate_form"></div>

{{-- Popup opened by every [data-ss-contact] button. Nothing is sent to the
     server yet; submitting only shows the success message. --}}
<div class="ss-modal" id="ss-contact-modal" role="dialog" aria-modal="true" aria-labelledby="ss-contact-title" aria-hidden="true">
<div class="ss-modal-box">
<button type="button" class="ss-modal-close" data-ss-contact-close aria-label="Close">&times;</button>

<form id="ss-contact-form" novalidate>
<h3 id="ss-contact-title">Get Expert Guidance</h3>
<p>Choose your nearest HS Consultants office and a counselor will get in touch.</p>
<div class="ss-modal-field" data-ss-field="city">
<label for="ss-contact-city">City</label>
<select id="ss-contact-city" name="city">
<option value="">Select city</option>
<option value="Islamabad">Islamabad</option>
<option value="Lahore">Lahore</option>
<option value="Karachi">Karachi</option>
</select>
<div class="ss-modal-error">Please select a city.</div>
</div>
<div class="ss-modal-field" data-ss-field="branch" hidden>
<label for="ss-contact-branch">Branch</label>
<select id="ss-contact-branch" name="branch">
<option value="">Select branch</option>
</select>
<div class="ss-modal-error">Please select a branch.</div>
</div>
<button type="submit" class="ss-modal-submit">Submit</button>
</form>

<div class="ss-modal-success" id="ss-contact-success" hidden>
<i class="fas fa-check-circle"></i>
<h3>Thank You!</h3>
<p>Our counselor will contact you shortly.</p>
<button type="button" class="ss-modal-submit" data-ss-contact-close>Close</button>
</div>
</div>
</div>

@include('partials.footer')
</main>

@include('partials.search-box')
@include('partials.scripts')
<script>
(function () {
    // Branches per city; a city without branches (Islamabad) hides the dropdown.
    var BRANCHES = {
        Lahore: ['DHA Lahore', 'Lahore Main Branch'],
        Karachi: ['DHA Karachi', 'Gulshan Karachi']
    };
    var modal = document.getElementById('ss-contact-modal');
    if (!modal) return;
    var form = document.getElementById('ss-contact-form');
    var success = document.getElementById('ss-contact-success');
    var city = document.getElementById('ss-contact-city');
    var branch = document.getElementById('ss-contact-branch');
    var cityField = form.querySelector('[data-ss-field="city"]');
    var branchField = form.querySelector('[data-ss-field="branch"]');

    function fillBranches() {
        var list = BRANCHES[city.value] || [];
        branch.innerHTML = '<option value="">Select branch</option>';
        list.forEach(function (name) {
            var option = document.createElement('option');
            option.value = name;
            option.textContent = name;
            branch.appendChild(option);
        });
        branchField.hidden = list.length === 0;
        branchField.classList.remove('has-error');
    }

    function open() {
        form.reset();
        fillBranches();
        cityField.classList.remove('has-error');
        form.hidden = false;
        success.hidden = true;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        city.focus();
    }

    function close() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-ss-contact]')) {
            e.preventDefault();
            open();
        } else if (e.target.closest('[data-ss-contact-close]') || e.target === modal) {
            close();
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) close();
    });

    city.addEventListener('change', function () {
        cityField.classList.toggle('has-error', !city.value);
        fillBranches();
    });
    branch.addEventListener('change', function () {
        branchField.classList.toggle('has-error', !branch.value);
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var cityMissing = !city.value;
        var branchMissing = !branchField.hidden && !branch.value;
        cityField.classList.toggle('has-error', cityMissing);
        branchField.classList.toggle('has-error', branchMissing);
        if (cityMissing || branchMissing) return;

        // Nothing is stored yet - just confirm to the student.
        form.hidden = true;
        success.hidden = false;
    });
})();
</script>

</body>
</html>
