<?php

namespace App\Http\Controllers\Admin;

use App\CentralLibrary;
use App\Http\Controllers\Controller;
use App\Http\Resources\CentralLibraryResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

class CentralLibraryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $library = CentralLibrary::query()
        ->when($request->category_id, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->with(['university:id,title', 'country'])
        ->paginate(8)
        ->withQueryString();

        return  CentralLibraryResource::collection($library);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $centralLibrary = json_decode($request->data, true);

        $data = $request->all();
       
        $validator = Validator::make($centralLibrary, [
            'category_id' => ['required'],
        ]);

        if (!$validator->passes()) {
            return response()->json(['message' => 'Validation Errors', 'errors' => $validator->errors()], 422);
        }
        $validator2 = Validator::make($data, [
            'picture' => 'image|nullable',
        ]);

        if (!$validator2->passes()) {
            return response()->json(['message' => 'Invalid Image upload.', 'errors' => $validator2->errors()], 422);
        }

        if (isset($data['files']) && $data['files'] > 0) {
            $centralLibrary['attachments'] = $this->uploadMultipleFiles($data['files']);
        }

        if ($request->file('picture') != null) {
            $centralLibrary['picture'] = $this->imageUpload($request);
        }
        CentralLibrary::create($centralLibrary);

        return response()->json(['status' => true, 'message' => 'Library Entry successfully saved.']);
    }

    public function uploadMultipleFiles($files)
    {
        $paths = [];
        for ($i = 0; $i < count($files); ++$i) {
            $file = $files[$i];
            $path = $file->storeAs('library', $file->getClientOriginalName(), 'public_uploads');
            $paths[$i] = $path;
        }
        return $paths;
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($centralLibraryId)
    {
        $library = CentralLibrary::with(['university:id,title', 'country'])->where('id', $centralLibraryId)->first();

        return new CentralLibraryResource($library);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $centralLibraryId)
    {
        $library = CentralLibrary::find($centralLibraryId);
        $centralLibrary = json_decode($request->data, true);

        $validator = Validator::make($centralLibrary, [
            'category_id' => ['required'],
        ]);

        if (!$validator->passes()) {
            return response()->json(['message' => 'Validation Errors', 'errors' => $validator->errors()], 422);
        }
        $validator2 = Validator::make($request->all(), [
            'picture' => 'image|nullable',
        ]);

        if (!$validator2->passes()) {
            return response()->json(['message' => 'Invalid Image upload.', 'errors' => $validator2->errors()], 422);
        }

        if (isset($data['files']) && $data['files'] > 0) {
            $centralLibrary['attachments'] = $this->uploadMultipleFiles($data['files']);
        }

        if ($request->file('picture') != null) {
            $centralLibrary['picture'] = $this->imageUpload($request);
        }
        $library->update($centralLibrary);

        return response()->json(['status' => true, 'message' => 'Library Entry successfully updated.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($centralLibraryId)
    {
        $library = CentralLibrary::find($centralLibraryId);
        if (!empty($library->picture)) {
            $picture_path = public_path('uploads/library/'.$library->picture);
            if (File::exists($picture_path)) {
                File::delete($picture_path);
            }
        }
        $library->delete();

        return response()->json(['status' => true, 'message' => 'Library record successfully removed.']);
    }

    public function imageUpload(Request $request, $library = null)
    {
        $picture = $request->file('picture');
        if ($picture !== null) {
            $name = sha1(date('YmdHis').str_random(30));
            $save_name = $name.'.'.$picture->getClientOriginalExtension();
            if (!is_dir(public_path('/uploads'))) {
                mkdir(public_path('/uploads'), 0777);
            }
            if (!is_dir(public_path('/uploads/library'))) {
                mkdir(public_path('/uploads/library'), 0777);
            }

            if (!empty($library->picture)) {
                $picture_path = public_path('uploads/library/'.$library->picture);
                if (File::exists($picture_path)) {
                    File::delete($picture_path);
                }
            }
            Image::make($picture)->save(public_path('/uploads/library').'/'.$save_name);

            return $save_name;
        }
    }

    public function removeImage(Request $request)
    {
        $library = CentralLibrary::where('id', $request->id)->first();
        if (!empty($library->picture)) {
            $picture_path = public_path('uploads/library/'.$library->picture);
            if (File::exists($picture_path)) {
                File::delete($picture_path);
            }
        }
        $library->picture = null;
        $library->save();

        return response()->json(['status' => true, 'message' => 'The university logo successfully removed.']);
    }
}
