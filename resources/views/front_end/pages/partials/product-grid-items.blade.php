@forelse ($product as $p)
    <div class="catalog-product-item">
        <div class="product-cart-wrap catalog-product-card">
            @if ($p->status == 2)
                <div class="product-badges product-badges-position product-badges-mrg">
                    <span class="btn btn-small" style="border:1px solid #ff0000; background-color:#ff0000 !important;">SOLD OUT</span>
                </div>
            @endif

            <div class="product-img-action-wrap">
                <div class="product-img product-img-zoom catalog-product-media">
                    <a href="{{ url('/product-details/' . $p->id . '/' . $p->slug) }}">
                        <img
                            class="default-img catalog-product-image"
                            src="{{ image_url($p->image, 'medium') }}"
                            alt="{{ $p->p_name }}"
                            loading="lazy"
                            decoding="async"
                        >
                    </a>
                </div>
                <div class="product-action-1">
                    <a aria-label="Quick view" class="action-btn hover-up" href="{{ url('/product-details/' . $p->id . '/' . $p->slug) }}"><i class="fi-rs-eye"></i></a>

                    <a aria-label="Add To Wishlist" href="javascript:void(0)" class="add_towishlist action-btn hover-up" title="Add to Wishlist">
                        <input type="hidden" value="{{ $p->id }}">
                        <i class="fi-rs-heart"></i>
                    </a>
                </div>
            </div>

            <div class="product-content-wrap catalog-product-content">
                <div class="product-category">
                    <a href="{{ url('/product-brand/' . $p->brand) }}">{{ $p->brandRelation->brand ?? 'Brand' }}</a>
                </div>

                <h2>
                    <a href="{{ url('/product-details/' . $p->id . '/' . $p->slug) }}">{{ $p->p_name }}</a>
                </h2>

                <div class="product-price">
                    <span class="current_price">Unit Price: ${{ number_format($p->price, 2) }}</span>
                    <p class="catalog-lot-price">Lot Price: ${{ number_format($p->bundle_price, 2) }} | {{ $p->unitRelation->unit ?? 'Lot' }}</p>
                </div>

                <div class="product-action-1 show">
                    <a aria-label="Add To Cart" href="javascript:void(0)" class="action-btn hover-up add_to_cart" style="color:black">
                        <input type="hidden" class="p_id" value="{{ $p->id }}">
                        <input type="hidden" class="p_name" value="{{ $p->p_name }}">
                        <input type="hidden" class="bundle_price" value="{{ $p->bundle_price }}">
                        <input type="hidden" class="quantites" value="1">
                        <i class="fi-rs-shopping-bag-add"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="catalog-empty-state">
        <div class="alert alert-warning mb-0">
            No products matched this selection. Please adjust the filters and try again.
        </div>
    </div>
@endforelse
