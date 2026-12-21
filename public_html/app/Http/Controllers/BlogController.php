<?php

namespace App\Http\Controllers;

use SEO;
use SEOMeta;
use OpenGraph;
use App\WinkTag;
use App\Province;
use App\WinkPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function blogs(Request $request)
    {
        $posts = WinkPost::live()->when(request()->has('search'), function ($q) {
            $q->where('title', 'LIKE', '%'.request('search').'%');
            $q->orWhere('excerpt', 'LIKE', '%'.request('search').'%');
            $q->orWhere('body', 'LIKE', '%'.request('search').'%');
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
            ->paginate(8);

        $ipData = $this->ipInfo();
        $provinces = Province::orderBy('name', 'DESC')->get();
        $tags = WinkTag::withCount('posts')->get();
        SEOMeta::setTitle('Blog | '.config('app.name'))
            ->setKeywords('Blogs')
            ->setDescription('Blogs');
        OpenGraph::setDescription('Blogs')
            ->setTitle('Blogs');
        OpenGraph::setUrl(request()->url());
        OpenGraph::addProperty('type', 'page');
        OpenGraph::setSiteName(config('app.name'));
        SEO::twitter()->setSite('@hsconsultants0');

        return view('blog.index', compact('posts', 'tags', 'provinces'));
    }

    public function details($slug)
    {
        $post = WinkPost::live()->with('tags')->whereSlug($slug)->firstOrFail();
        // $post->views = $post->views + 1;
        // $post->save();
        $ipData = $this->ipInfo();
        $provinces = Province::orderBy('name', 'DESC')->get();
        SEOMeta::setTitle($post->title)
            ->setDescription($post->excerpt)
            ->addMeta('article:published_time', $post->publish_date->toW3CString(), 'property');

        OpenGraph::setTitle('Article')
            ->setDescription($post->excerpt)
            ->setType('article')
            ->setArticle([
                'published_time' => $post->publish_date->toW3CString(),
                'modified_time' => $post->updated_at,
                'author' => $post->author->name,
            ]);
        $tags = WinkTag::withCount('posts')->get();

        return view('blog.details', compact('post', 'tags', 'provinces'));
    }

    public function tagBlog(Request $request)
    {
        $tag = WinkTag::whereSlug($request->tag)
            ->firstOrFail();

        $posts = $tag->posts()->live()
            ->orderBy('publish_date', 'DESC')
            ->paginate(8);

        $recentPosts = WinkPost::live()
            ->latest()
            ->limit(5)
            ->get();

        $tags = WinkTag::withCount('posts')->get();
        $ipData = $this->ipInfo();
        $provinces = Province::orderBy('name', 'DESC')->get();

        return view('pages.tag_blogs', compact('tag', 'posts', 'tags', 'recentPosts', 'provinces'));
    }

    public function ipInfo()
    {
        $client = new \GuzzleHttp\Client();
        $res = $client->get('https://ipinfo.io/'.$this->getClientIP().'/?token=bad6206ba753ad', [
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
                ],
            ]);

        if ($res->getStatusCode() === 200) {
            return \json_decode($res->getBody()->getContents(), true);
        }
    }

    public function getClientIP()
    {
        if (isset($_SERVER)) {
            if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
                return $_SERVER['HTTP_CF_CONNECTING_IP'];
            }
            if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                return $_SERVER['HTTP_X_FORWARDED_FOR'];
            }
            if (isset($_SERVER['HTTP_CLIENT_IP'])) {
                return $_SERVER['HTTP_CLIENT_IP'];
            }

            return $_SERVER['REMOTE_ADDR'];
        }

        if (getenv('HTTP_X_FORWARDED_FOR')) {
            return getenv('HTTP_X_FORWARDED_FOR');
        }

        if (getenv('HTTP_CLIENT_IP')) {
            return getenv('HTTP_CLIENT_IP');
        }

        return getenv('REMOTE_ADDR');
    }
}
