@if ($paginator->hasPages())
    <div class="block-27">
        <ul>
            {{-- Nút Previous --}}
            @if ($paginator->onFirstPage())
                <li><span>&lt;</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">&lt;</a></li>
            @endif

            {{-- Các số trang --}}
            @foreach ($elements as $element)
                {{-- Dấu ba chấm --}}
                @if (is_string($element))
                    <li><span>{{ $element }}</span></li>
                @endif

                {{-- Link đến các trang --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Nút Next --}}
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">&gt;</a></li>
            @else
                <li><span>&gt;</span></li>
            @endif
        </ul>
    </div>
@endif
