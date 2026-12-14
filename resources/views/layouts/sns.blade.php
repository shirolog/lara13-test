<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- font family cdn --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    {{-- font-awesome cdn --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <title>@yield('title', 'Default Title')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            outline: 0;
            list-style: none;
            text-decoration: none;
        }

        body {
            background: #f5f5f5;
            font-family: sans-serif;
        }

        header {
            background: #fff;
            padding: 15px 30px;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        nav form {
            margin: 0;
        }

        nav button {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            background: #e74c3c;
            color: #fff;
            cursor: pointer;
        }

        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
        }


        .card {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .alert {
            padding: 12px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert button {
            background: none;
            border: none;
            color: inherit;
            font-size: 22px;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .form-group textarea {
            resize: vertical;
        }

        .error {
            color: #e74c3c;
            margin-top: 5px;
            font-size: 14px;
        }

        .post-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
        }

        .edit-btn,
        .delete-btn {
            display: inline-block;
            padding: 6px 16px;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
        }

        .edit-btn {
            background: #3498db;
        }

        .delete-btn {
            background: #e74c3c;
        }

        .post-footer {
            align-items: center;
            gap: 20px;
            margin-top: 15px;

        }

        .like-btn {
            border: none;
            background: none;
            color: #999;
            font-size: 20px;
            cursor: pointer;
        }


        .like-btn.liked {
            color: #e74c3c;
        }

        .post-footer form {
            margin: 0;
        }

        .comment-count {
            color: #666;
            font-size: 14px;
        }

        .like-area {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .like-area form {
            margin: 0;
        }

        .post-detail h2 {
            font-size: 24px;
            margin-bottom: 25px;
        }

        .post-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .post-title h2 {
            margin: 0;
        }

        .post-content {
            min-height: 100px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .post-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #777;
            font-size: 14px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }



        .post-back {
            margin-top: 15px;
        }

        .comment {
            padding: 15px;
            margin-bottom: 15px;
            background: #f8f9fa;
            border-radius: 6px;
        }

        .comment p {
            margin-bottom: 8px;
        }

        .comment small {
            color: #888;
        }

        .comments textarea,
        .card textarea {
            width: 100%;
            min-height: 100px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            resize: vertical;
        }

        .comment-actions {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .comment-actions form {
            display: inline-flex;
            margin: 0;
        }

        .comment-actions .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .comment-actions .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 16px;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
        }

        .comment-actions form button {
            background: #e74c3c;
        }

        .comment-actions a {
            background: #3498db;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('posts.index') }}">My SNS</a>

            <div class="d-flex align-items-center gap-3">
                <a class="nav-link text-white" href="{{ route('posts.index') }}">トップ</a>

                <a class="nav-link text-white" href="{{ route('profile.edit') }}">
                    {{ Auth::user()->name }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">ログアウト</button>
                </form>
            </div>
        </div>
    </nav>
    <div class="container my-4">
        @include('components.alert')
        @yield('content')
    </div>
</body>

</html>
