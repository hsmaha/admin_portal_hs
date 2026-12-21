<?php

namespace App\Http\Controllers\Admin;

use File;
use Image;
use Validator;
use App\Course;
use App\Country;
use App\Category;
use App\StudyLevel;
use App\University;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $courses = Course::with('university')->where('university_id', $request->university)
        // ->whereDate('start_date', '>=', date('Y-m-d'))
        ->latest()
        ->get();
        $study_levels = StudyLevel::all();
        $categories = Category::where('parent_id', null)->get();
        return [
            'courses' => $courses,
            'study_levels' => $study_levels,
            'countries' => Country::all(),
            'universities' => University::latest()->get(),
            'categories' => $categories,
            'university' => University::with(['country'])
            ->where(['id' => $request->university])
            ->first(),
        ];
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = json_decode($request->data);
        // dd($data);
        $validator = Validator::make(json_decode($request->data, true), [
            'title' => ['required', 'string', 'max:255', Rule::unique('courses')->where(function ($query) use ($data) {
                return $query->where('university_id', $data->university_id);
            })],
        ]);

        if (!$validator->passes()) {
            return response()->json(['message' => 'Validation Errors', 'errors' => $validator->errors()], 422);
        }
        $validator2 = Validator::make($request->all(), [
            'image' => 'image|nullable',
        ]);

        if (!$validator2->passes()) {
            return response()->json(['message' => 'Invalid Image upload.', 'errors' => $validator2->errors()], 422);
        }

        $course = new Course;
        $course->title = $data->title;
        $course->user_id = 1;
        $course->start_date = $data->start_date;
        $course->subject = $data->subject;
        $course->country_id = $data->country_id;
        $course->study_level_id = $data->study_level_id;
        $course->category_id = $data->category_id;
        $course->subcategory_id = $data->subcategory_id;
        $course->university_id = $data->university_id;
        $course->national_rank = $data->national_rank;
        $course->ielts_score = $data->ielts_score;
        $course->world_ranking = $data->world_ranking;
        $course->national_ranking_source = $data->national_ranking_source;
        $course->world_ranking_source = $data->world_ranking_source;
        $course->qualification = $data->qualification;
        $course->english_requirements = $data->english_requirements;
        $course->next_intake_details = $data->next_intake_details;
        $course->cricos_code = $data->cricos_code;
        $course->is_scholarship_available = $data->is_scholarship_available == "scholarship_1" ? 1 : 0;
        $course->is_internship_available = $data->is_internship_available == "internship_1" ? 1 : 0;
        $course->course_for_you = $data->course_for_you;
        if ($request->file('image') != null) {
            $course->image = $this->imageUpload($request);
        }
        $course->save();

        return response()->json(['status' => true, 'message' => 'Coursed successfully saved.']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function edit(Course $course)
    {
        //
        $categories = Category::where('parent_id', null)->get();
        return [
            'course' => $course,
            'study_levels' => StudyLevel::all(),
            'countries' => Country::all(),
            'universities' => University::all(),
            'categories' => $categories,
            'subcategory' => $course->subcategory,
        ];
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Course $course)
    {
        $validator = Validator::make(json_decode($request->data, true), [
            'title' => 'required|unique:courses,id,' . $course->id . ',id,university_id,' . $course->university_id,
        ]);

        if (!$validator->passes()) {
            return response()->json(['message' => 'Validation Errors', 'errors' => $validator->errors()], 422);
        }
        $validator2 = Validator::make($request->all(), [
            'image' => 'image|nullable',
        ]);

        if (!$validator2->passes()) {
            return response()->json(['message' => 'Invalid Image upload.', 'errors' => $validator2->errors()], 422);
        }

        $data = json_decode($request->data);
        $course->title = $data->title;
        $course->user_id = 1;
        $course->start_date = $data->start_date;
        $course->subject = $data->subject;
        $course->country_id = $data->country_id;
        $course->study_level_id = $data->study_level_id;
        $course->category_id = $data->category_id;
        $course->subcategory_id = $data->subcategory_id;
        $course->university_id = $data->university_id;
        $course->ielts_score = $data->ielts_score;
        $course->national_rank = $data->national_rank;
        $course->world_ranking = $data->world_ranking;
        $course->national_ranking_source = $data->national_ranking_source;
        $course->world_ranking_source = $data->world_ranking_source;
        $course->qualification = $data->qualification;
        $course->english_requirements = $data->english_requirements;
        $course->next_intake_details = $data->next_intake_details;
        $course->cricos_code = $data->cricos_code;
        $course->is_scholarship_available = $data->is_scholarship_available == "scholarship_1" ? 1 : 0;
        $course->is_internship_available = $data->is_internship_available == "internship_1" ? 1 : 0;
        $course->course_for_you = $data->course_for_you;
        if ($request->file('image') != null) {
            $course->image = $this->imageUpload($request, $course);
        }
        $course->save();

        return response()->json(['status' => true, 'message' => 'Coursed successfully updated.', 'image' => $course->image]);
    }

    public function coursesExpired()
    {
        $courses = Course::with('university', 'country')
            // ->whereDate('start_date', '<', date('Y-m-d'))
            ->latest()
           ->get();
        return [
            'courses' => $courses,
            'countries' => Country::all(),
        ];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json(['status' => true, 'message' => 'The selected course was successfully deleted']);
    }

    public function imageUpload(Request $request, $course = null)
    {
        $image = $request->file('image');
        if ($image !== null) {
            $name = sha1(date('YmdHis') . str_random(30));
            $save_name = $name . '.' . $image->getClientOriginalExtension();
            if (!is_dir(public_path('/uploads'))) {
                mkdir(public_path('/uploads'), 0777);
            }
            if (!is_dir(public_path('/uploads/courses'))) {
                mkdir(public_path('/uploads/courses'), 0777);
            }

            if (!empty($course->image)) {
                $image_path = public_path('uploads/courses/' . $course->image);
                if (File::exists($image_path)) {
                    File::delete($image_path);
                }
            }
            Image::make($image)->save(public_path('/uploads/courses') . '/' . $save_name);
            return $save_name;
        }
    }
    public function removeImage(Request $request)
    {
        $course = Course::where('id', $request->id)->first();
        if (!empty($course->image)) {
            $image_path = public_path('uploads/courses/' . $course->image);
            if (File::exists($image_path)) {
                File::delete($image_path);
            }
        }
        $course->image = null;
        $course->save();
        return response()->json(['status' => true, 'message' => 'The course image successfully removed.']);
    }

    public function changeNextDate(Request $request)
    {
        $request->validate([
            'starting_date' => ['required'],
            'selected_countries' => ['required']
        ]);
        $courses = Course::Query();
        if ($request->type == "expired_list") {
            $courses->whereDate('start_date', '<', date('Y-m-d'));
        }
        $courses->whereIn('country_id', $request->selected_countries)
        ->update(['start_date' => $request->starting_date]);

        return response()->json(['status' => true, 'message' => 'Starting date successfully updated for selected countries.']);
    }

    public function countries()
    {
        return Country::all();
    }

    public function subcategories(Request $request)
    {
        return Category::where('parent_id', $request->id)->get();
    }
}
