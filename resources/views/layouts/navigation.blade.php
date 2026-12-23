<nav x-data="{ open: false }" class="navbar navbar-expand-sm navbar-light bg-white border-bottom">
    <div class="container-fluid">

        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('posts.index') }}">
            <x-application-logo style="width: 36px; height: 36px;" class="text-secondary" />
        </a>

        <!-- Hamburger -->
        <button class="navbar-toggler" type="button" @click="open = ! open" :aria-expanded="open.toString()"
            aria-label="メニューを開く">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" :class="{ 'show': open }">

            <!-- Left Navigation -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <x-nav-link :href="route('posts.index')" :active="request()->routeIs('posts.index')">
                        投稿一覧
                    </x-nav-link>
                </li>
            </ul>

            <!-- Right Navigation -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        {{ Auth::user()->name }}
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                プロフィール
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    ログアウト
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>
