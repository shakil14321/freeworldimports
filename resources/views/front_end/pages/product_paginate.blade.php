@if (Session::has('test'))
    <div class="catalog-empty-state">
        <div class="alert alert-danger mb-0">
            No Product Found. Please contact us via email: bizdev@freeworldimports.com and we will source the items on your behalf.
        </div>
    </div>
    @php
        Session::forget('test');
    @endphp
@endif

@if (Session::has('category'))
    <div class="catalog-empty-state">
        <div class="alert alert-danger mb-0">
            Please check back later. We are constantly updating our catalog.
        </div>
    </div>
    @php
        Session::forget('category');
    @endphp
@endif

@php
    Session::forget('section');
@endphp

@include('front_end.pages.partials.product-grid-items', ['product' => $product])

@if (method_exists($product, 'links') && $product->hasPages())
    <div class="catalog-pagination">
        {!! $product->links() !!}

        @if (method_exists($product, 'total'))
            <h5 class="text-primary p-2 mb-0"><strong>Total Products : {{ $product->total() }}</strong></h5>
        @endif
    </div>
@endif
