@extends('layouts.sns')

@section('title', '投稿編集')

@section('content')
    <div class="card">
        <div class="card-body">
            <h2 class="card-title mb-4">投稿編集</h2>

            <form action="{{ route('posts.update', ['post' => $post->id, 'post_page' => request('post_page'), 'comment_page' => request('comment_page')]) }}"
                method="POST">
                <input type="hidden" name="return_to" value="{{ request('return_to') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">タイトル</label>
                    <input type="text" id="title" name="title" class="form-control"
                        value="{{ old('title', $post->title) }}">

                    @error('title')
                        <p class="text-danger small mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">本文</label>
                    <textarea name="content" id="content" class="form-control" rows="5">{{ old('content', $post->content) }}</textarea>

                    @error('content')
                        <p class="text-danger small mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        更新する
                    </button>

                    <a href="{{ route('posts.index', [
                        'post_page' => request('post_page'),
                    ]) }}"
                        class="btn btn-outline-secondary">
                        戻る
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
