@extends('layouts.sns')

@section('title', '投稿詳細')

@section('content')
    <div class="card">
        <div class="post-detail">
            <div class="post-title">
                <h2>{{ $post->title }}</h2>
                <span>投稿詳細</span>
            </div>


            <div class="post-content">
                <p>{{ $post->content }}</p>
            </div>

            <div class="post-info">
                <span>投稿者：{{ $post->user->name }}</span>
                <span>{{ $post->created_at->format('Y/m/d H:i') }}</span>
            </div>
        </div>

        <div class="post-footer">
            <p>コメント: {{ $post->comments_count }}件</span>
            <p>
                <i class="fa-regular fa-heart"></i>
                いいね：{{ $post->likes_count }}件
            </p>
        </div>

        @if ($post->user_id === Auth::id())
            <div class="post-actions">
                <a href="{{ route('posts.edit', $post->id) }}" class="edit-btn">編集</a>

                <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn" onclick="return confirm('ポストを削除しますか？')">
                        削除
                    </button>
                </form>
            </div>
        @endif

        <div class="post-back">
            <a href="{{ route('posts.index') }}">一覧に戻る</a>
        </div>
    </div>

    <div class="card">
        <div class="comments">
            <h3>コメント一覧</h3>
            @if ($post->comments->isNotEmpty())
                @foreach ($post->comments as $comment)
                    <div class="comment">
                        <p><strong>{{ $comment->user->name }}</strong></p>
                        <p>{{ $comment->content }}</p>
                        <small>{{ $comment->created_at->format('Y/m/d H:i') }}</small>
                        @if ($comment->user_id === Auth::id())
                            <div class="comment-actions">
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('コメントを削除しますか？');"
                                        class="btn">削除</button>
                                </form>

                                <a href="{{ route('comments.edit', ['comment' => $comment->id, 'post' => $post->id]) }}" class="btn">編集</a>

                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <p>コメントはありません</p>
            @endif
        </div>


        <h3>コメントを投稿する</h3>

        <form action="{{ route('comments.store') }}" method="POST">
            <input type="hidden" name="post_id" value="{{ $post->id }}">
            @csrf
            <textarea name="content" placeholder="コメントを入力してください" cols="30" rows="10"></textarea>
            @error('content')
                <p class="error">{{ $message }}</p>
            @enderror
            <button type="submit">コメントする</button>
        </form>
    </div>




@endsection
