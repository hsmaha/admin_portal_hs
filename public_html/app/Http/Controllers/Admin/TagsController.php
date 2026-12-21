<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagsResource;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\WinkTag;

class TagsController extends Controller
{
    /**
     * Return posts.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $entries = WinkTag::when(request()->has('search'), function ($q) {
            $q->where('name', 'LIKE', '%' . request('search') . '%');
        })
            ->orderBy('created_at', 'DESC')
            ->withCount('posts')
            ->get();

        return TagsResource::collection($entries);
    }

    /**
     * Return a single post.
     *
     * @param  string  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id = null)
    {
        $entry = WinkTag::findOrFail($id);

        return $entry;
    }

    /**
     * Store a single category.
     *
     * @param  string  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:wink_tags',
        ]);
        $tag = new WinkTag;
        $tag->name = $request->name;
        $tag->slug = $request->slug;
        $tag->save();

        return response()->json(['status' => true, 'message' => 'Tag successfully added.']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:wink_tags,slug,' . $id,
        ]);
        $tag = WinkTag::findOrFail($id);
        $tag->name = $request->name;
        $tag->slug = $request->slug;
        $tag->save();

        return response()->json(['status' => true, 'message' => 'Tag successfully updated.']);
    }

    /**
     * Return a single tag.
     *
     * @param  string  $id
     * @return void
     */
    public function destroy($id)
    {
        $entry = WinkTag::findOrFail($id);

        $entry->delete();

        return response()->json(['status' => true, 'message' => 'Tag successfully deleted.']);
    }
}
