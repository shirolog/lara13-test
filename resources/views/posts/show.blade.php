@extends('layouts.sns')

@section('title', '投稿詳細')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="card-title mb-0">{{ $post->title }}</h2>
                <span class="badge bg-secondary">投稿詳細</span>
            </div>

            <p class="card-text">{{ $post->content }}</p>

            <div class="text-muted small mb-3">
                <span>投稿者：{{ $post->user->name }}</span>
                <span class="ms-3">{{ $post->created_at->format('Y/m/d H:i') }}</span>
            </div>

            <hr>

            <div class="d-flex gap-4 mb-3">
                <span>コメント：{{ $post->comments_count }}件</span>
                <span>
                    <i class="fa-regular fa-heart"></i>
                    いいね：{{ $post->likes_count }}件
                </span>
            </div>

            @if ($post->user_id === Auth::id())
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('posts.edit', ['post' => $post->id, 'post_page' => request('post_page'), 'comment_page' => request('comment_page'), 'return_to' => 'show']) }}"
                        class="btn btn-primary btn-sm">
                        編集
                    </a>

                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('ポストを削除しますか？')">
                            削除
                        </button>
                    </form>
                </div>
            @endif

            <div class="mt-3">
                <a href="{{ route('posts.index', ['post_page' => request('post_page')]) }}"
                    class="btn btn-outline-secondary btn-sm">
                    一覧に戻る
                </a>
            </div>
        </div>
    </div>


    <div class="card mb-4">
        <div class="card-body">
            <h3 class="card-title mb-3">コメント一覧</h3>

            @if ($comments->isNotEmpty())
                @foreach ($comments as $comment)
                    <div class="border-bottom py-3">
                        <p class="fw-bold mb-1">{{ $comment->user->name }}</p>
                        <p class="mb-1">{{ $comment->content }}</p>
                        <small class="text-muted">
                            {{ $comment->created_at->format('Y/m/d H:i') }}
                        </small>

                        @if ($comment->user_id === Auth::id())
                            <div class="d-flex justify-content-end gap-2 mt-2">
                                <a href="{{ route('comments.edit', ['comment' => $comment->id, 'post' => $post->id, 'post_page' => request('post_page'), 'comment_page' => request('comment_page')]) }}"
                                    class="btn btn-primary btn-sm">
                                    編集
                                </a>

                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('コメントを削除しますか？')">
                                        削除
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
                {{ $comments->onEachSide(1)->withQueryString()->links('vendor.pagination.custom-bootstrap') }}
            @else
                <p class="text-muted">コメントはありません</p>
            @endif

            <hr>

            <h3 class="card-title mb-3">コメントを投稿する</h3>

            <form action="{{ route('comments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">

                <div class="mb-3">
                    <textarea name="content" class="form-control" rows="4" placeholder="コメントを入力してください">{{ old('content') }}</textarea>

                    @error('content')
                        <p class="text-danger small mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    コメントする
                </button>
            </form>
        </div>
    </div>
@endsection
