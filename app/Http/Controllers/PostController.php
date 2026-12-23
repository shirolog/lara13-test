<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index()
    {
        $keyword = request('keyword');

        $posts = Post::with('user')->withCount(['likes', 'comments']);

        if ($keyword) {
            $posts = $posts->where('title', 'like', '%' . $keyword . '%')->orWhere('content', 'like', '%' . $keyword . '%');
        }

        $posts = $posts->latest()->paginate(1, ['*'], 'post_page');

        return view('index', compact('posts'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $post = new Post();

        $post->user_id = Auth::id();
        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->save();

        return redirect()->route('posts.index')->with('success', 'ポストを投稿しました');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'ポストを削除しました！');
    }

    public function edit(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->save();

        if ($request->input('return_to') === 'show') {
            return redirect()
                ->route('posts.show', [
                    'post' => $post->id,
                    'post_page' => $request->input('post_page'),
                    'comment_page' => $request->input('comment_page'),
                ])
                ->with('success', 'ポストを更新しました');
        }

        return redirect()
            ->route('posts.index', [
                'post_page' => $request->input('post_page'),
            ])
            ->with('success', 'ポストを更新しました');
    }

    public function show(Post $post)
    {
        $post->loadCount(['likes', 'comments']);

        $comments = $post
            ->comments()
            ->with('user')
            ->latest()
            ->paginate(1, ['*'], 'comment_page');
        return view('posts.show', compact('post', 'comments'));
    }
}
