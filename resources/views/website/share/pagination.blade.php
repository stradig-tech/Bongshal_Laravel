@if ($paginator->hasPages())
    <nav class="mt-4 d-flex justify-content-center" aria-label="Pagination">
        <ul class="pagination" style="gap:4px;margin:0;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" style="border:none;background:#e9ecef;border-radius:10px;padding:8px 14px;color:#b2bec3;font-size:0.88rem;">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                       style="border:none;background:#fff;border-radius:10px;padding:8px 14px;color:#636e72;font-size:0.88rem;transition:all 0.3s;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link" style="border:none;background:transparent;padding:8px 4px;color:#b2bec3;font-size:0.88rem;">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link"
                                      style="border:none;background:linear-gradient(135deg,#fa4c06,#ff6a2e);border-radius:10px;padding:8px 14px;color:#fff;font-weight:700;font-size:0.88rem;box-shadow:0 4px 12px rgba(250,76,6,0.3);min-width:38px;text-align:center;">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}"
                                   style="border:none;background:#fff;border-radius:10px;padding:8px 14px;color:#636e72;font-weight:600;font-size:0.88rem;transition:all 0.3s;box-shadow:0 1px 4px rgba(0,0,0,0.06);min-width:38px;text-align:center;">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                       style="border:none;background:#fff;border-radius:10px;padding:8px 14px;color:#636e72;font-size:0.88rem;transition:all 0.3s;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" style="border:none;background:#e9ecef;border-radius:10px;padding:8px 14px;color:#b2bec3;font-size:0.88rem;">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
