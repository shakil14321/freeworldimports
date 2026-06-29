@include('front_end.pages.partials.product-grid-items', ['product' => $product])

@if (method_exists($product, 'links') && $product->hasPages())
    <div class="catalog-pagination">
        {!! $product->links() !!}

        @if (method_exists($product, 'total'))
            <h5 class="text-primary p-2 mb-0"><strong>Total Products : {{ $product->total() }}</strong></h5>
        @endif
    </div>
@endif
