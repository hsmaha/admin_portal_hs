<?php

namespace App\Http\Controllers\Admin;

use Image;
use App\StaticContent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class StaticContentController extends Controller
{
    public function updateContent(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            StaticContent::firstWhere('key', $key)->update([
                'value' => $value,
            ]);
        }

        return response()->json(['status' => true, 'message' => 'Content sucessfuly updated']);
    }

    public function getContent(Request $request)
    {
        return StaticContent::where('section', $request->section)->get();
    }

    public function getSingleContent(Request $request)
    {
        return StaticContent::firstWhere('key', $request->key);
    }

    public function homeBannerUpdate(Request $request)
    {
        // dd($request->all());
        // foreach ($request->all() as $key => $value) {
        //     if ($key != 'banner_image') {
        //         $siteContent = StaticContent::firstWhere('key', $key)->update([
        //             'value' => $value,
        //         ]);
        //     }
        // }

        if ($request->hasFile('banner_image')) {
            if (!is_dir(public_path('/uploads/content'))) {
                mkdir(public_path('/uploads/content'), 0777);
            }

            $file = $request->file('banner_image');
            $fileName = $file->getClientOriginalName();
            $fileName = str_replace(' ', '', $fileName);
            $file->move(base_path('public/uploads/content'), $fileName);
            StaticContent::firstWhere('key', 'banner_image')->update([
                'value' => $fileName,
            ]);
        }

        return response()->json(['status' => true, 'message' => 'Content sucessfuly updated']);
    }

    public function homeReviewsUpdate(Request $request)
    {
        $reviews = [];
        foreach ($request->all() as $key => $value) {
            $reviews[$key] = [
                'id' => $key + 1,
                'name' => $value['name'],
                'review' => $value['review'],
                'image' => $this->uploadBaseImages($value['image'] ?? null),
            ];
        }

        $siteContent = StaticContent::firstWhere('key', 'reviews')->update([
            'value' => json_encode($reviews),
        ]);

        return response()->json(['status' => true, 'message' => 'Reviews sucessfuly updated']);
    }

    public function homeMainBoxesUpdate(Request $request)
    {
        StaticContent::firstWhere('key', 'main-boxes')->update([
            'value' => json_encode($request->all()),
        ]);

        return response()->json(['status' => true, 'message' => 'Reviews sucessfuly updated']);
    }

    public function uploadBaseImages($image)
    {
        if ($this->imageIsBase64($image)) {
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace('data:image/jpeg;base64,', '', $image);
            $image = str_replace('data:image/jpg;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $imageName = str_random(10).'.'.'jpg';
            $photo = Image::make(base64_decode($image))->encode();
            file_put_contents(base_path('public/uploads/content/').$imageName, $photo);
        } else {
            $imageName = $image;
        }

        return $imageName;
    }

    public function imageIsBase64($image)
    {
        if (strpos($image, 'data:image') !== false) {
            return true;
        }

        return false;
    }

    public function homeRankedUniversities(Request $request)
    {
        // dd($request->all());
        if (!is_dir(public_path('/uploads/ranked-universities'))) {
            mkdir(public_path('/uploads/ranked-universities'), 0777);
        }
        $data = StaticContent::firstWhere('key', 'ranked_universities')->toArray();

        foreach ($request->photos as $file) {
            $fileName = $file->getClientOriginalName();
            $filesNames[] = $fileName;
            $file->move(base_path('public/uploads/ranked-universities'), $fileName);
        }
        if (!empty($data['value'])) {
            $allFiles = array_merge($filesNames, json_decode($data['value'], true));
        } else {
            $allFiles = $filesNames;
        }

        StaticContent::firstWhere('key', 'ranked_universities')->update([
            'value' => json_encode($allFiles),
        ]);

        return response()->json(['status' => true, 'message' => 'Content sucessfuly updated']);
    }

    public function deleteRankedUniversity(Request $request){

        $files = StaticContent::firstWhere('key', 'ranked_universities')->toArray();

        $dbFiles = json_decode($files['value'], true);
        unset($dbFiles[$request->index]);
        StaticContent::firstWhere('key', 'ranked_universities')->update([
            'value' => json_encode($dbFiles),
        ]);

        $image_path = public_path('uploads/ranked-universities/' . $request->name);
        if (File::exists($image_path)) {
            File::delete($image_path);
        }

        return response()->json(['status' => true, 'message' => 'Ranked University sucessfuly deleted']);
      
    }

    public function homeTopEducation(Request $request)
    {
        // dd($request->all());
        if (!is_dir(public_path('/uploads/top-education'))) {
            mkdir(public_path('/uploads/top-education'), 0777);
        }
        $data = StaticContent::firstWhere('key', 'top_education')->toArray();

        foreach ($request->photos as $file) {
            $fileName = $file->getClientOriginalName();
            $filesNames[] = $fileName;
            $file->move(base_path('public/uploads/top-education'), $fileName);
        }
        if (!empty($data['value'])) {
            $allFiles = array_merge($filesNames, json_decode($data['value'], true));
        } else {
            $allFiles = $filesNames;
        }

        StaticContent::firstWhere('key', 'top_education')->update([
            'value' => json_encode($allFiles),
        ]);

        return response()->json(['status' => true, 'message' => 'Content sucessfuly updated']);
    }

    public function deleteTopEducation(Request $request){

        $files = StaticContent::firstWhere('key', 'top_education')->toArray();

        $dbFiles = json_decode($files['value'], true);
        unset($dbFiles[$request->index]);
        StaticContent::firstWhere('key', 'top_education')->update([
            'value' => json_encode($dbFiles),
        ]);

        $image_path = public_path('uploads/top-education/' . $request->name);
        if (File::exists($image_path)) {
            File::delete($image_path);
        }

        return response()->json(['status' => true, 'message' => 'Ranked University sucessfuly deleted']);
      
    }

}
