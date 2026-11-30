<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class LikeController extends Controller
{
    public function like(Post $post)
    {
        if ($post->user_id === Auth::id()) {
            abort(403);
        }

        $liked = Like::where('post_id', $post->id)->where('user_id', Auth::id())->first();

        if ($liked) {
            $liked->delete();

            $message = 'いいねを解除しました！';
        } else {
            $like = new Like();
            $like->post_id = $post->id;
            $like->user_id = Auth::id();
            $like->save();

            $message = 'いいねしました!';
        }

        return redirect()->route('posts.index')->with('success', $message);
    }
}
