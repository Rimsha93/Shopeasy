@forelse ($products as $product)
<tr>
    <td class="ps-4">{{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}</td>
    <td>
        <div class="d-flex align-items-center">
            @if($product->image)
            <img src="{{ asset('uploads/'.$product->image) }}" 
                 class="rounded me-3"
                 width="40"
                 height="40"
                 alt="{{ $product->name }}">
            @endif
            <div>
                <h6 class="mb-0">{{ $product->name }}</h6>
                <small class="text-muted">ID: PROD{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</small>
            </div>
        </div>
    </td>
    <td>
        <p class="mb-0 text-muted" style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
            {{ $product->description }}
        </p>
    </td>
    <td>
        <span class="badge bg-light text-dark fs-6">${{ number_format($product->price, 2) }}</span>
    </td>
    <td>
        @if($product->category)
            <span class="badge bg-primary">{{ $product->category->name }}</span>
        @else
            <span class="badge bg-secondary">No Category</span>
        @endif
    </td>
    <td>
        <div class="product-image-wrapper">
            @if($product->image)
            <img src="{{ asset('uploads/'.$product->image) }}" 
                 alt="{{ $product->name }}">
            @else
            <span class="badge bg-secondary">No Image</span>
            @endif
        </div>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('products.show', $product->id) }}" 
               class="btn btn-sm btn-outline-secondary"
               data-bs-toggle="tooltip" 
               title="View">
                <i class="bi bi-eye"></i>
            </a>
            <a href="{{ route('products.edit', $product->id) }}" 
               class="btn btn-sm btn-outline-primary"
               data-bs-toggle="tooltip" 
               title="Edit">
                <i class="bi bi-pencil"></i>
            </a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="btn btn-sm btn-outline-danger"
                        data-bs-toggle="tooltip" 
                        title="Delete"
                        onclick="return confirm('Delete this product?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center py-5">
        <div class="d-flex flex-column align-items-center">
            <i class="bi bi-search fs-1 text-muted mb-3"></i>
            <h5 class="text-muted mb-3">No products found</h5>
            <p class="text-muted">Try a different search term</p>
            @if(request()->has('search') && request()->search)
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary me-2">
                    Clear Search
                </a>
            @endif
        </div>
    </td>
</tr>
@endforelse