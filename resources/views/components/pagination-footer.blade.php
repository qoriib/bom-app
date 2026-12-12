@props(['paginator'])

@if ($paginator instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="card-footer small bg-white">
        @if ($paginator->hasPages())
            {{ $paginator->withQueryString()->links('pagination::bootstrap-5') }}
        @else
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                <div class="text-secondary">
                    @if ($paginator->total() > 0)
                        Menampilkan <span class="font-monospace fw-semibold">{{ $paginator->firstItem() }}</span>–<span class="font-monospace fw-semibold">{{ $paginator->lastItem() }}</span>
                        dari <span class="font-monospace fw-semibold">{{ $paginator->total() }}</span> data
                    @else
                        Menampilkan <span class="font-monospace fw-semibold">0</span> data
                    @endif
                </div>
                <nav aria-label="Pagination">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
                        <li class="page-item active"><span class="page-link font-monospace">1</span></li>
                        <li class="page-item disabled"><span class="page-link">&rsaquo;</span></li>
                    </ul>
                </nav>
            </div>
        @endif
    </div>
@endif
