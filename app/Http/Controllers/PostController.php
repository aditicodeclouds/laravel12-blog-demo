<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;


class PostController extends Controller
{
    
    public function index()
    {
        $posts = Post::latest()->paginate(6);
        return view('posts.index', compact('posts'));
    }


    public function show(Post $post)
    {
        return view('posts.view', compact('post'));
    }

    public function load(Request $request)
    {
        $posts = Post::latest()->paginate(6);

        if ($request->ajax() && $posts->count() === 0) {
            return response()->noContent();
        }

        return view('posts.partials.post-cards', compact('posts'));
    }




}



