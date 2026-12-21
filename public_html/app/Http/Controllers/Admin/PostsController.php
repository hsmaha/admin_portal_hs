<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostsResource;
use App\WinkPost;
use App\WinkTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Validator;

class PostsController extends Controller
{
    /**
     * Return posts.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $entries = WinkPost::when(request()->has('search'), function ($q) {
            $q->where('title', 'LIKE', '%'.request('search').'%');
        })->when(request('status'), function ($q, $value) {
            $q->$value();
        })->when(request('author_id'), function ($q, $value) {
            $q->whereAuthorId($value);
        })->when(request('tag_id'), function ($q, $value) {
            $q->whereHas('tags', function ($query) use ($value) {
                $query->where('id', $value);
            });
        })
            ->orderBy('created_at', 'DESC')
            ->with('tags')
            ->get();

        return PostsResource::collection($entries);
    }

    /**
     * Return a single post.
     *
     * @param string $id
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        return WinkPost::with('tags')->findOrFail($id);
    }

    /**
     * Store a single post.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $requestData = json_decode($request->data, true);
        $validator = Validator::make($requestData, [
            'title' => ['required', 'string', 'max:255', '', ':wink_posts'],
            'excerpt' => ['required', 'string'],
            'body' => ['required'],
            'published' => ['required'],
        ]);

        if (!$validator->passes()) {
            return response()->json(['message' => 'Validation Errors', 'errors' => $validator->errors()], 422);
        }
        if ($request->hasFile('featured_image')) {
            $validator = Validator::make($request->all(), [
                'featured_image' => 'image',
            ]);

            if (!$validator->passes()) {
                return response()->json(['message' => 'Invalid Featured Image.', 'errors' => $validator->errors()], 422);
            }
        }

        $post = new WinkPost();
        $post->title = $requestData['title'];
        $post->slug = Str::slug($requestData['title']);
        $post->excerpt = $requestData['excerpt'];
        $post->body = $requestData['body'];
        $post->author_id = auth()->user()->id;
        $post->publish_date = now();
        $post->published = $requestData['published'] == true ? 1 : 0;
        $post->meta = $requestData['meta'];
        if ($request->hasFile('featured_image')) {
            $path = Storage::disk('public')->put('wink/images', $request->featured_image);
            $post->featured_image = $path;
        }
        $post->save();
        $post->tags()->sync(
            $this->collectTags($requestData['tags'])
        );

        return response()->json(['status' => true, 'message' => 'Post successfully saved']);
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $requestData = json_decode($request->data, true);
        $validator = Validator::make($requestData, [
            'title' => ['required', 'unique:wink_posts,title,'.$id],
            'excerpt' => ['required', 'string'],
            'body' => ['required'],
            'published' => ['required'],
        ]);
        if (!$validator->passes()) {
            return response()->json(['message' => 'Validation Errors', 'errors' => $validator->errors()], 422);
        }
        if ($request->hasFile('featured_image')) {
            $validator = Validator::make($request->all(), [
                'featured_image' => 'image',
            ]);

            if (!$validator->passes()) {
                return response()->json(['message' => 'Invalid Featured Image.', 'errors' => $validator->errors()], 422);
            }
        }
        $post = WinkPost::with('tags')->findOrFail($id);
        $post->title = $requestData['title'];
        $post->slug = Str::slug($requestData['title']);
        $post->excerpt = $requestData['excerpt'];
        $post->body = $requestData['body'];
        $post->author_id = auth()->user()->id;
        $post->published = $requestData['published'] == true ? 1 : 0;
        $post->meta = $requestData['meta'];
        if ($request->hasFile('featured_image')) {
            Storage::disk('public')->delete($post->featured_image);
            $path = Storage::disk('public')->put('wink/images', $request->featured_image);
            $post->featured_image = $path;
        }
        $post->save();
        $post->tags()->sync(
            $this->collectTags($requestData['tags'])
        );

        return response()->json(['status' => true, 'message' => 'Post successfully updated', 'post' => $post]);
    }

    /**
     * Tags incoming from the request.
     *
     * @param array $incomingTags
     *
     * @return array
     */
    private function collectTags($incomingTags)
    {
        $allTags = WinkTag::all();

        return collect($incomingTags)->map(function ($incomingTag) use ($allTags) {
            $tag = $allTags->where('id', $incomingTag['id'])->first();
            if (!$tag) {
                $tag = WinkTag::create([
                    'id' => $id = Str::uuid(),
                    'name' => $incomingTag['name'],
                    'slug' => Str::slug($incomingTag['name']),
                ]);
            }

            return (string) $tag->id;
        })->toArray();
    }

    /**
     * Return a single post.
     *
     * @param string $id
     *
     * @return void
     */
    public function destroy($id)
    {
        $post = WinkPost::findOrFail($id);
        if ($post->featured_image != null) {
            Storage::disk('public')->delete($post->featured_image);
        }
        $post->delete();

        return response()->json(['status' => true, 'message' => 'Post successfully deleted']);
    }
}
