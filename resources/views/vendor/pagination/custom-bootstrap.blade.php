@if ($paginator->hasPages())
    <nav aria-label="ページネーション" class="d-dlex justify-content-center">
        <ul class="pagination justify-content-center mt-4">

            {{-- 前へ --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">前へ</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}">前へ</a>
                </li>
            @endif

            {{-- ページ番号 --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- 次へ --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}">次へ</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">次へ</span>
                </li>
            @endif

        </ul>
    </nav>
@endif
