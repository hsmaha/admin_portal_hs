<?php

namespace App\Http\Controllers;

use App\Scholarship;
use App\ScholarshipLead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ScholarshipSearchController extends Controller
{
    public function index(Request $request)
    {
        // The search form's own data comes from the view composer in
        // AppServiceProvider; this action only builds the results.

        // Criteria are flashed by search(), so they survive only the redirect
        // right after submitting; a page refresh shows the empty state again.
        $criteria = $request->session()->get('scholarship_search');
        $searched = $criteria !== null;

        if (!$searched) {
            $scholarships = collect();
            return view('pages.scholarship-search', compact('scholarships', 'searched', 'criteria'));
        }

        $field = $criteria['field_of_study'] ?? null;
        $band = Scholarship::scoreBandsFor($criteria['grading_type'] ?? null)[$criteria['academic_score'] ?? ''] ?? null;

        $scholarships = Scholarship::with(['university', 'country'])
            // In SQL rather than after take(12), so rows whose university is
            // missing/deleted can't use up result slots.
            ->whereHas('university')
            ->where('is_active', 1)
            ->where('country_id', $criteria['country_id'])
            ->where('program_level', $criteria['program_level'])
            ->when($field, function ($query) use ($field) {
                // Scholarships without a field of study (NULL, '', or the
                // literal "All fields" that imported rows carry) are open to
                // every field, so they match whichever field the student picks.
                $query->where(function ($q) use ($field) {
                    $q->whereNull('field_of_study')
                        ->orWhereIn('field_of_study', ['', Scholarship::ALL_FIELDS, $field]);
                });
            })
            // Student score and scholarship threshold can be on different
            // scales (e.g. 82% vs 70 WAM), so both are compared as CGPA
            // equivalents: the student's via SCORE_BANDS, the scholarship's
            // via cgpaEquivalentSql(). Stored/displayed values are unchanged.
            ->when($band, function ($query) use ($band) {
                $query->whereRaw(Scholarship::cgpaEquivalentSql() . ' <= ?', [$band['cgpa']]);
            })
            ->orderByRaw(Scholarship::cgpaEquivalentSql() . ' DESC')
            ->take(12)
            ->get()
            ->map(function ($s) {
                return [
                    'name' => $s->university->title,
                    'city' => optional($s->country)->name,
                    'tag' => $s->scholarship_title ?: 'Scholarship Available',
                    'amount' => $s->scholarship_amount ?: 'Contact for details',
                    // Exactly as stored, e.g. "3.25+ CGPA", "75.5+ WAM".
                    'eligibility' => $s->eligibility ?: 'N/A',
                    // Display only: rows with no min_cgpa / eligibility_type go
                    // to the page's "Explore More Scholarships" column.
                    'has_min_requirement' => trim((string) $s->min_cgpa) !== '' && trim((string) $s->eligibility_type) !== '',
                    'program' => $s->program_level,
                    'field' => $s->field_of_study ?: 'All fields',
                    // Criteria exactly as stored ("85% + academic merit");
                    // blank ones are dropped so the card shows no empty block.
                    'academic_criteria' => array_values(array_filter(
                        [$s->academic_criteria_2],
                        function ($value) {
                            return trim((string) $value) !== '';
                        }
                    )),
                    'other_criteria' => trim((string) $s->other_criteria) !== '' ? $s->other_criteria : null,
                    'image' => $s->image ? asset('uploads/scholarships/' . $s->image) : null,
                    // Button links straight from the scholarship's own columns;
                    // null (button hidden) when empty or not a real URL.
                    'scholarship_link' => $this->url($s->scholarship_link),
                    'website_link' => $this->url($s->website_link),
                ];
            })
            ->values();

        return view('pages.scholarship-search', compact('scholarships', 'searched', 'criteria'));
    }

    // Only http(s) URLs become links (a column may hold text like
    // "no other requirement").
    private function url($value)
    {
        $value = trim((string) $value);

        return preg_match('#^https?://#i', $value) && filter_var($value, FILTER_VALIDATE_URL) ? $value : null;
    }

    public function search(Request $request)
    {
        $contactMessage = 'Please provide either a phone number or email address.';

        $validator = Validator::make($request->all(), [
            'country_id' => 'required|integer|exists:countries,id',
            'program_level' => 'required|in:' . implode(',', Scholarship::PROGRAM_LEVELS),
            'field_of_study' => ['required', Rule::in(Scholarship::FIELDS_OF_STUDY)],
            'grading_type' => ['required', Rule::in(array_keys(Scholarship::SCORE_BANDS))],
            'academic_score' => ['required',
                Rule::in(array_keys(Scholarship::scoreBandsFor($request->input('grading_type'))))],
            // At least one of phone/email; neither is required on its own.
            'phone' => ['nullable', 'required_without:email', 'regex:/^\+?[0-9\s\-]{7,20}$/'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:191'],
        ], [
            'country_id.required' => 'Please select a country.',
            'program_level.required' => 'Please select a program.',
            'field_of_study.required' => 'Please select a field of study.',
            'field_of_study.in' => 'Please select a valid field of study.',
            'grading_type.required' => 'Please select an academic criteria type.',
            'grading_type.in' => 'Please select a valid academic criteria type.',
            'academic_score.required' => 'Please select your academic score.',
            'academic_score.in' => 'Please select a valid academic score for the chosen grading type.',
            'phone.required_without' => $contactMessage,
            'email.required_without' => $contactMessage,
            'phone.regex' => 'Please enter a valid phone number.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        // The form can be submitted from any page (it lives in a site-wide
        // drawer), so errors always land on the search page, which reopens the
        // drawer. The named bag keeps them away from other forms' fields.
        if ($validator->fails()) {
            return redirect()->route('scholarship_search')
                ->withErrors($validator, 'scholarshipSearch')
                ->withInput();
        }

        $data = $validator->validated();

        ScholarshipLead::create([
            'country_id' => $data['country_id'],
            'program_level' => $data['program_level'],
            'field_of_study' => $data['field_of_study'],
            'test_result' => $data['grading_type'] . ' ' . $data['academic_score'],
            // The live table has phone as a NOT NULL bigint, so only digits
            // fit ("0300 1234567" would be rejected), and email as NOT NULL.
            'phone' => isset($data['phone']) ? preg_replace('/\D/', '', $data['phone']) : null,
            'email' => $data['email'] ?? '',
        ]);

        // Post/Redirect/Get: refreshing the results page won't resubmit the
        // form (or create duplicate leads), and the flash expires on refresh.
        return redirect()->route('scholarship_search')->with('scholarship_search', $data);
    }
}
