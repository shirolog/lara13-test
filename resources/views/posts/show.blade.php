@extends('layouts.sns')

@section('title', '投稿詳細')

@section('content')
    <div class="card">
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->content }}</p>
        <p>投稿者: {{ $post->user->name }}</p>
        <a href="{{ route('posts.index') }}">一覧に戻る</a>
    </div>

    <div class="card">
        <div class="comments">
            <h3>コメント一覧</h3>
            @if ($post->comments->isNotEmpty())
                @foreach ($post->comments as $comment)
                    <div class="comment">
                        <p>投稿者: {{ $comment->user->name }}</p>
                        <p>{{ $comment->content }}</p>
                        <small>{{ $comment->created_at->format('Y/m/d H:i') }}</small>
                    </div>
                @endforeach
            @else
                <p>コメントはありません</p>
            @endif
        </div>
    </div>

    <div class="card">
        <h3>コメントを投稿する</h3>

        <form action="{{ route('comments.store') }}" method="POST">
            <input type="hidden" name="post_id" value="{{ $post->id }}">
            @csrf
            <textarea name="content" placeholder="コメントを入力してください" cols="30" rows="10"></textarea>
            @error('content')
                <p class="text-danger">{{ $message }}</p>
            @enderror
            <button type="submit">コメントする</button>
        </form>
    </div>

@endsection
