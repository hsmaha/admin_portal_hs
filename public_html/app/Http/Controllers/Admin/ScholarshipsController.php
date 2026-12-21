<?php

namespace App\Http\Controllers\Admin;

use File;
use Image;
use Validator;
use App\Country;
use App\University;
use App\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class ScholarshipsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Scholarship::with(['country', 'university'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        return [
            'countries' => Country::orderBy('name')->get(),
            'universities' => University::orderBy('title')->get(['id', 'title', 'country_id']),
            'levels' => Scholarship::PROGRAM_LEVELS,
            'fields' => Scholarship::FIELDS_OF_STUDY,
            'eligibility_types' => Scholarship::ELIGIBILITY_MAX,
        ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $scholarshipData = json_decode($request->data, true);

        $validator = Validator::make($scholarshipData, $this->rules($scholarshipData), $this->messages());

        if (!$validator->passes()) {
            return response()->json(['message' => 'Validation Errors', 'errors' => $validator->errors()], 422);
        }

        $imageValidator = Validator::make($request->all(), ['image' => 'image|nullable']);

        if (!$imageValidator->passes()) {
            return response()->json(['message' => 'Invalid Image upload.', 'errors' => $imageValidator->errors()], 422);
        }

        if ($request->file('image') != null) {
            $scholarshipData['image'] = $this->imageUpload($request);
        }

        $scholarship = Scholarship::create($this->prepare($validator->validated()) + ['image' => $scholarshipData['image'] ?? '']);

        return response()->json(['status' => true, 'message' => 'Scholarship successfully saved.', 'id' => $scholarship->getKey()]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Scholarship  $scholarship
     * @return \Illuminate\Http\Response
     */
    public function show(Scholarship $scholarship)
    {
        return $scholarship->load(['country', 'university']);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        return [
            'scholarship' => Scholarship::findOrFail($id),
            'countries' => Country::orderBy('name')->get(),
            'universities' => University::orderBy('title')->get(['id', 'title', 'country_id']),
            'levels' => Scholarship::PROGRAM_LEVELS,
            'fields' => Scholarship::FIELDS_OF_STUDY,
            'eligibility_types' => Scholarship::ELIGIBILITY_MAX,
        ];
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Scholarship  $scholarship
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Scholarship $scholarship)
    {
        $scholarshipData = json_decode($request->data, true);

        $validator = Validator::make($scholarshipData, $this->rules($scholarshipData), $this->messages());

        if (!$validator->passes()) {
            return response()->json(['message' => 'Validation Errors', 'errors' => $validator->errors()], 422);
        }

        $imageValidator = Validator::make($request->all(), ['image' => 'image|nullable']);

        if (!$imageValidator->passes()) {
            return response()->json(['message' => 'Invalid Image upload.', 'errors' => $imageValidator->errors()], 422);
        }

        $updateData = $this->prepare($validator->validated());

        if ($request->file('image') != null) {
            $updateData['image'] = $this->imageUpload($request, $scholarship);
        }

        $scholarship->update($updateData);

        return response()->json(['status' => true, 'message' => 'Scholarship successfully updated.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Scholarship  $scholarship
     * @return \Illuminate\Http\Response
     */
    public function destroy(Scholarship $scholarship)
    {
        $scholarship->delete();

        return response()->json(['status' => true, 'message' => 'The selected scholarship was successfully deleted']);
    }

    public function imageUpload(Request $request, $scholarship = null)
    {
        $image = $request->file('image');
        if ($image !== null) {
            $name = sha1(date('YmdHis').str_random(30));
            $save_name = $name.'.'.$image->getClientOriginalExtension();
            if (!is_dir(public_path('/uploads'))) {
                mkdir(public_path('/uploads'), 0777);
            }
            if (!is_dir(public_path('/uploads/scholarships'))) {
                mkdir(public_path('/uploads/scholarships'), 0777);
            }

            if (!empty($scholarship->image)) {
                $old_path = public_path('uploads/scholarships/'.$scholarship->image);
                if (File::exists($old_path)) {
                    File::delete($old_path);
                }
            }
            Image::make($image)->save(public_path('/uploads/scholarships').'/'.$save_name);
            return $save_name;
        }
    }

    protected function rules(array $data)
    {
        $type = $data['eligibility_type'] ?? null;
        $max = is_string($type) && isset(Scholarship::ELIGIBILITY_MAX[$type]) ? Scholarship::ELIGIBILITY_MAX[$type] : 100;

        return [
            'country_id' => 'required|integer|exists:countries,id',
            'university_id' => 'required|integer|exists:universities,id',
            'program_level' => 'required|in:' . implode(',', Scholarship::PROGRAM_LEVELS),
            'field_of_study' => ['nullable', Rule::in(Scholarship::FIELDS_OF_STUDY)],
            'eligibility_type' => ['required', Rule::in(array_keys(Scholarship::ELIGIBILITY_MAX))],
            // Threshold on the scholarship's own scale: 3.25 CGPA, 75.5 WAM...
            'min_cgpa' => 'required|numeric|min:0|max:' . $max,
            'scholarship_title' => 'nullable|string|max:200',
            'scholarship_amount' => 'nullable|string|max:200',
            // Free text, shown on the public search card exactly as entered.
            'academic_criteria_2' => 'nullable|string|max:200',
            'other_criteria' => 'nullable|string|max:1000',
            'website_link' => 'nullable|url|max:200',
            'scholarship_link' => 'nullable|url|max:200',
            'details' => 'nullable|string',
            'other_requirements' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ];
    }

    protected function messages()
    {
        return [
            'min_cgpa.required' => 'Please enter the minimum eligibility value.',
            'min_cgpa.max' => 'The minimum eligibility cannot be more than :max for the selected type.',
            'scholarship_link.url' => 'The scholarship link must be a valid URL (starting with http:// or https://).',
        ];
    }

    // The live scholarships table has NOT NULL text columns with no default,
    // so a cleared optional field is stored as '' (a blank field of study
    // means the scholarship is open to every field). The threshold is kept
    // exactly as entered: "3.25" stays "3.25", "75.5" stays "75.5".
    protected function prepare(array $data)
    {
        foreach (['field_of_study', 'scholarship_title', 'scholarship_amount', 'website_link', 'scholarship_link'] as $column) {
            if (array_key_exists($column, $data) && $data[$column] === null) {
                $data[$column] = '';
            }
        }
        if (array_key_exists('min_cgpa', $data)) {
            $data['min_cgpa'] = trim((string) $data['min_cgpa']);
        }

        return $data;
    }
}
