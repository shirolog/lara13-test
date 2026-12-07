@extends('layouts.sns')

@section('title', 'Top')

@section('content')
    <h1>投稿一覧</h1>

    <div class="card">
        <h2>新しい投稿</h2>
        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
            <input type="text" name="title" placeholder="タイトル">
            <br><br>
            <textarea name="content" placeholder="投稿内容" id="" cols="30" rows="10"></textarea>
            <br><br>
            <button type="submit">投稿する</button>
        </form>
    </div>
    @if ($posts->isNotEmpty())
        @foreach ($posts as $post)
            <div class="card">
                <p>投稿者: {{ $post->user->name }}</p>
                <h3><a href="{{ route('posts.show', $post->id) }}">投稿タイトル: {{ $post->title }}</a></h3>

                <p>投稿内容: {{ $post->content }}</p>
                <div class="post-footer">
                    <div class="like-area">
                        @if ($post->user_id !== Auth::id())
                            <form action="{{ route('posts.like', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="like-btn {{ $post->likes->contains('user_id', Auth::id()) ? 'liked' : '' }}"><i
                                        class="{{ $post->likes->contains('user_id', Auth::id()) ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                                </button>
                            </form>
                        @else
                            <i class="fa-regular fa-heart"></i>
                        @endif
                        <span>いいね: {{ $post->likes_count }}件</span>
                    </div>
                    <p>コメント: {{ $post->comments_count }}件</p>
                </div>

                @if ($post->user_id === Auth::id())
                    <div class="post-actions">
                        <a href="{{ route('posts.edit', $post->id) }}" class="edit-btn">編集</a>

                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" onclick="return confirm('ポストを削除しますか？');">削除</button>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach
    @else
        <p>まだ投稿はありません</p>
    @endif


@endsection
