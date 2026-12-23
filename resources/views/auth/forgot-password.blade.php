<x-guest-layout>
    <div class="mb-3 text-secondary small">
        パスワードをお忘れですか？
        登録したメールアドレスを入力してください。
        パスワードを再設定するためのリンクをメールでお送りします。
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>

            <input
                id="email"
                class="form-control"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
            >

            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-end align-items-center mt-4">
            <a href="{{ route('login') }}" class="link-secondary small">
                ログイン画面に戻る
            </a>

            <button type="submit" class="btn btn-primary ms-3">
                パスワード再設定リンクを送信
            </button>
        </div>
    </form>
</x-guest-layout>