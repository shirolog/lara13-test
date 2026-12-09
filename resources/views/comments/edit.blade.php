@extends('layouts.sns')

@section('title', 'コメント編集')

@section('content')
    <div class="card">
        <h2>コメント編集</h2>
        <form action="{{ route('comments.update', $comment->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="content">コメント</label>
                <textarea name="content" id="content">{{ old('content', $comment->content) }}</textarea>

                @error('content')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="edit-btn">更新</button>
            <a href="{{ route('posts.show', $comment->post_id) }}">戻る</a>
        </form>
    </div>




@endsection
