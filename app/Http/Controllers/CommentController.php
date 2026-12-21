<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required|max:255',
            'post_id' => 'required|exists:posts,id',
        ]);

        if ($validator->fails()) {
            return redirect()->route('posts.show', $request->input('post_id'))->withInput()->withErrors($validator);
        }

        $comment = new Comment();

        $comment->post_id = $request->input('post_id');
        $comment->user_id = Auth::id();
        $comment->content = $request->input('content');
        $comment->save();

        return redirect()->route('posts.show', $request->input('post_id'))->with('success', 'コメントを投稿しました!');
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }

        $postId = $comment->post_id;

        $comment->delete();

        return redirect()->route('posts.show', $postId)->with('success', 'コメントを削除しました!');
    }

    public function edit(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }

        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'content' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        }

        $comment->content = $request->input('content');
        $comment->save();

        return redirect()
            ->route('posts.show', ['post' => $comment->post_id, 'comment' => $comment->id, 'post_page' => request('post_page'), 'comment_page' => request('comment_page')])
            ->with('success', 'コメントを更新しました!');
    }
}
