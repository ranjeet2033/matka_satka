@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-top:14px;padding-top:12px;border-top:1px solid rgba(212,175,55,0.22);">
        <div style="font-size:12px;color:#9ca3af;">
            Showing <strong style="color:#f8d866;">{{ $paginator->firstItem() }}</strong>
            to <strong style="color:#f8d866;">{{ $paginator->lastItem() }}</strong>
            of <strong style="color:#f8d866;">{{ $paginator->total() }}</strong> results
        </div>

        <div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;">
            @if ($paginator->onFirstPage())
                <span style="padding:6px 11px;border-radius:7px;border:1px solid rgba(255,255,255,0.1);color:#555;font-size:12px;font-weight:700;cursor:not-allowed;">← Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="padding:6px 11px;border-radius:7px;border:1px solid rgba(212,175,55,0.38);background:#16161f;color:#f8d866;font-size:12px;font-weight:700;text-decoration:none;">← Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span style="padding:6px 8px;color:#9ca3af;font-size:12px;">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" style="padding:6px 11px;border-radius:7px;background:linear-gradient(135deg,#f8d866,#c99a24);color:#111;font-size:12px;font-weight:800;">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" style="padding:6px 11px;border-radius:7px;border:1px solid rgba(212,175,55,0.3);background:#16161f;color:#e5e7eb;font-size:12px;font-weight:600;text-decoration:none;">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="padding:6px 11px;border-radius:7px;border:1px solid rgba(212,175,55,0.38);background:#16161f;color:#f8d866;font-size:12px;font-weight:700;text-decoration:none;">Next →</a>
            @else
                <span style="padding:6px 11px;border-radius:7px;border:1px solid rgba(255,255,255,0.1);color:#555;font-size:12px;font-weight:700;cursor:not-allowed;">Next →</span>
            @endif
        </div>
    </nav>
@endif
