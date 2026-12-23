@extends('layouts.sns')

@section('title', 'Top')

@section('content')
    <h1>投稿一覧</h1>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="card-title mb-3">新しい投稿</h2>

            <form action="{{ route('posts.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <input type="text" name="title" class="form-control" placeholder="タイトル">
                </div>

                <div class="mb-3">
                    <textarea name="content" class="form-control" rows="5" placeholder="投稿内容"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">投稿する</button>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('posts.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="タイトル・本文で検索"
                        value="{{ request('keyword') }}">

                    <button type="submit" class="btn btn-primary">
                        検索
                    </button>

                    <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
                        クリア
                    </a>
                </div>
            </form>
        </div>
    </div>

    @if ($posts->isNotEmpty())
        @foreach ($posts as $post)
            <div class="card mb-4">
                <div class="card-body">
                    <p class="text-muted small mb-2">投稿者: {{ $post->user->name }}</p>
                    <h3 class="card-title"><a class="text-decoration-none"
                            href="{{ route('posts.show', ['post' => $post->id, 'post_page' => request('post_page')]) }}">投稿タイトル:
                            {{ $post->title }}</a>
                    </h3>

                    <p class="card-text">投稿内容: {{ $post->content }}</p>

                    <div class="d-flex align-items-center gap-4 mt-3">

                        <div class="d-flex align-items-center gap-2">
                            @if ($post->user_id !== Auth::id())
                                <form action="{{ route('posts.like', $post->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-link p-0 {{ $post->likes->contains('user_id', Auth::id()) ? 'text-danger' : 'text-secondary' }}">
                                        <i
                                            class="{{ $post->likes->contains('user_id', Auth::id()) ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                                    </button>
                                </form>
                            @else
                                <i class="fa-regular fa-heart text-secondary"></i>
                            @endif

                            <span>いいね: {{ $post->likes_count }}件</span>
                        </div>

                        <span>コメント: {{ $post->comments_count }}件</span>

                    </div>

                    @if ($post->user_id === Auth::id())
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ route('posts.edit', ['post' => $post->id, 'post_page' => request('post_page'), 'return_to' => 'index']) }}"
                                class="btn btn-primary btn-sm">
                                編集
                            </a>

                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('ポストを削除しますか？');">
                                    削除
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
        {{ $posts->onEachSide(1)->withQueryString()->links('vendor.pagination.custom-bootstrap') }}
    @else
        <p>まだ投稿はありません</p>
    @endif

@endsection
