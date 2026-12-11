@if ($paginator->hasPages())
<style>
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 3.5rem;
        margin-bottom: 2.5rem;
    }

    .pagination-wrapper {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }

    .pagination-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .pagination-btn.prev,
    .pagination-btn.next {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .pagination-btn.prev:hover,
    .pagination-btn.next:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .pagination-btn.disabled {
        background: #f1f5f9;
        color: #94a3b8;
        cursor: not-allowed;
        box-shadow: none;
    }

    .pagination-btn.disabled:hover {
        transform: none;
    }

    .pagination-number {
        min-width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #64748b;
    }

    .pagination-number:hover {
        background: #f1f5f9;
        color: #667eea;
        transform: scale(1.1);
    }

    .pagination-number.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        transform: scale(1.1);
    }

    .pagination-number.active:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    .pagination-dots {
        padding: 0 0.5rem;
        color: #94a3b8;
        font-weight: 600;
    }

    .pagination-info {
        display: flex;
        justify-content: center;
        margin-top: 1rem;
        font-size: 0.85rem;
        color: #64748b;
    }

    @media (max-width: 768px) {
        .pagination-wrapper {
            padding: 0.5rem 1rem;
            gap: 0.25rem;
            flex-wrap: wrap;
        }

        .pagination-btn {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }

        .pagination-number {
            min-width: 36px;
            height: 36px;
            font-size: 0.85rem;
        }

        .pagination-btn .btn-text {
            display: none;
        }
    }
</style>

<div class="pagination-container">
    <nav class="pagination-wrapper" aria-label="Pagination">
        {{-- Previous Button --}}
        @if ($paginator->onFirstPage())
            <span class="pagination-btn disabled">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                </svg>
                <span class="btn-text">Trước</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pagination-btn prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                </svg>
                <span class="btn-text">Trước</span>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="pagination-dots">...</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pagination-number active" aria-current="page">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" class="pagination-number">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Button --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pagination-btn next">
                <span class="btn-text">Sau</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                </svg>
            </a>
        @else
            <span class="pagination-btn disabled">
                <span class="btn-text">Sau</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                </svg>
            </span>
        @endif
    </nav>
</div>

{{-- Optional: Pagination Info --}}
<div class="pagination-info">
    Hiển thị {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} 
    trong tổng số <strong>{{ $paginator->total() }}</strong> kết quả
</div>
@endif