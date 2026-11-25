@extends('layouts.sns')

@section('title', '投稿編集')

@section('content')
    <div class="card">
        <h2>投稿編集</h2>
        <form action="{{ route('posts.update', $post->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">タイトル</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}">
                @error('title')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="content" id="content">本文</label>
                <textarea name="content" id="content" cols="30" rows="10">{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <p>{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit">更新する</button>
        </form>

        <br><a href="{{ route('posts.index') }}">戻る</a>
    </div>
@endsection
