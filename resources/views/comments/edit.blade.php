@extends('layouts.sns')

@section('title', 'コメント編集')

@section('content')
    <div class="card">
        <div class="card-body">
            <h2 class="card-title mb-4">コメント編集</h2>

            <form
                action="{{ route('comments.update', ['post' => $comment->post_id, 'comment' => $comment->id, 'post_page' => request('post_page'), 'comment_page' => request('comment_page')]) }}"
                method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="content" class="form-label">コメント</label>

                    <textarea name="content" id="content" class="form-control" rows="5">{{ old('content', $comment->content) }}</textarea>

                    @error('content')
                        <p class="text-danger small mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">更新</button>

                    <a href="{{ route('posts.show', [
                        'post' => $comment->post_id,
                        'comment' => $comment->id,
                        'post_page' => request('post_page'),
                        'comment_page' => request('comment_page'),
                    ]) }}"
                        class="btn btn-outline-secondary">
                        戻る
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
