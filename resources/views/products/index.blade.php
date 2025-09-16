@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header bg-white border-bottom-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">Product Management</h5>
            <div class="d-flex">
                <form action="{{ route('products.index') }}" method="GET" class="me-3" id="searchForm">
                    <div class="search-container position-relative" style="width: 300px;">
                        <input type="text" 
                               name="search"
                               id="productSearch" 
                               class="form-control search-input" 
                               placeholder="Search products..." 
                               autocomplete="off"
                               value="{{ request('search') }}">
                        <i class="bi bi-search search-icon"></i>
                        @if(request('search'))
                        <i class="bi bi-x-lg clear-search" id="clearSearch"></i>
                        @endif
                        <div class="spinner-border spinner-border-sm text-primary search-loading" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </form>
                <a href="{{ route('products.create') }}" class="btn btn-primary add-product-btn">
                    <i class="bi bi-plus-circle me-2"></i>Add Product
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" width="60">#</th>
                            <th>Product</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Image</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productTableBody">
                        @if($products->count())
                            @include('products.partials.products_rows', ['products' => $products])
                        @else
                            <tr>
                                <td colspan="7">
                                    <div class="no-results-wrapper text-center py-5">
                                        <h5 class="text-muted">No products found</h5>
                                        <p class="text-muted">Try adjusting your search to find more products.</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($products->hasPages())
        <div class="card-footer bg-white border-top-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} results
                </div>
                <div>
                    {{ $products->withQueryString()->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .table tbody tr {
        min-height: 100px;
    }

    .product-image-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100px;
    }

    .product-image-wrapper img {
        height: 80px;
        width: 80px;
        object-fit: cover;
        border-radius: 0.375rem;
    }

    .table td {
        vertical-align: middle !important;
    }

    .search-container {
        position: relative;
    }

    .search-input {
        padding-left: 40px;
        padding-right: 40px;
        border-radius: 20px;
        border: 1px solid #dee2e6;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }

    .clear-search {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        cursor: pointer;
        display: none;
    }

    .search-input:not(:placeholder-shown) + .clear-search {
        display: block;
    }

    .search-loading {
        display: none;
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        width: 1.2rem;
        height: 1.2rem;
        border-width: 0.15em;
    }

    .searching .search-loading {
        display: block;
    }

    .searching .search-icon {
        display: none;
    }

    .no-results-wrapper {
        text-align: center;
    }

    .card-header.searching .add-product-btn {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }
    /* Pagination Styles */
    .pagination {
        margin: 0;
        flex-wrap: wrap;
    }

    .page-item {
        margin: 2px;
    }

    .page-item.active .page-link {
        background-color: #4e73df;
        border-color: #4e73df;
        color: white;
    }

    .page-link {
        color: #4e73df;
        border-radius: 4px;
        min-width: 40px;
        text-align: center;
        border: 1px solid #dee2e6;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }

    .page-link:hover {
        color: #2e59d9;
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }

    .page-item.disabled .page-link {
        color: #adb5bd;
        pointer-events: none;
        background-color: #fff;
        border-color: #dee2e6;
    }

    /* Results counter */
    .text-muted.small {
        font-size: 0.875rem;
        color: #6c757d;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
    const searchInput = $('#productSearch');
    const clearSearch = $('#clearSearch');
    const searchLoading = $('.search-loading');
    let searchTimeout;

    // Initialize tooltips
    const initTooltips = () => {
        $('[data-bs-toggle="tooltip"]').tooltip();
    };
    initTooltips();

    // Show/hide clear button
    function toggleClearButton() {
        clearSearch.toggle(searchInput.val().length > 0);
    }

    // Perform search (called on every keyup)
    function performSearch() {
        const searchTerm = searchInput.val().trim();
        
        // Show loading spinner
        searchLoading.show();
        clearSearch.hide();

        $.ajax({
            url: "{{ route('products.index') }}",
            type: "GET",
            data: { 
                search: searchTerm,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#productTableBody').html(response.table);
                $('.card-footer').html(response.pagination);
                initTooltips();
            },
            complete: function() {
                searchLoading.hide();
                toggleClearButton();
            },
            error: function(xhr) {
                console.error('Search error:', xhr.responseText);
            }
        });
    }

    // Initialize clear button
    toggleClearButton();

    // Real-time search on keyup (no delay)
    searchInput.on('keyup', function() {
        clearTimeout(searchTimeout);
        toggleClearButton();
        performSearch(); // Immediate search on every keystroke
    });

    // Clear search
    clearSearch.on('click', function() {
        searchInput.val('');
        performSearch();
    });

    // Pagination handling
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        searchLoading.show();
        
        $.ajax({
            url: url,
            type: "GET",
            data: { 
                search: searchInput.val().trim(),
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#productTableBody').html(response.table);
                $('.card-footer').html(response.pagination);
                initTooltips();
            },
            complete: function() {
                searchLoading.hide();
            }
        });
    });
});

</script>
@endpush