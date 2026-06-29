@extends('front_end.layouts.master')
@section('title', '|Product')
@section('stylesheet')

@endsection
@section('content')
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('frontMain') }}">Main</a>
                <span>Wishlist</span>
            </div>
        </div>
    </div>

    <section class="mt-50 mb-50">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table shopping-summery text-center">
                            <thead>
                                <tr class="main-heading">
                                    <th scope="col">Image</th>
                                    <th scope="col">Product</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Bundle Price</th>
                                    <th scope="col">Action</th>
                                    <th scope="col">Remove</th>
                                </tr>
                            </thead>
                            <tbody id="wishlist_remove">
                                @php
                                    $auth_user = Auth::user();
                                    
                                @endphp
                                @if (isset($auth_user))
                                    @php
                                        $wishlist = DB::table('wish_lists')
                                            ->where('user_id', $auth_user->id)
                                            ->get();
                                        
                                    @endphp
                                    @foreach ($wishlist as $data)
                                        @php
                                            $sp = DB::table('products')
                                                ->where('id', $data->product_id)
                                                ->first();
                                        @endphp
                                        @php
                                            $val = $sp->image;
                                            $v = json_decode($val);
                                        @endphp
                                        <tr>
                                            <td class="image product-thumbnail"><img
                                                    src="{{ asset('images/product') }}/{{ $v[0] }}" alt="#"></td>
                                            <td class="product-des product-name">
                                                <h5 class="product-name"><a
                                                        href="/product-details/{{ $sp->id }}/{{ $sp->slug }}">{{ $sp->p_name }}</a>
                                                </h5>
                                            </td>
                                            <td class="price" data-title="Price"><span>$ {{ $sp->price }}</span>
                                            </td>
                                            <td class="price" data-title="Price"><span>$ {{ $sp->bundle_price }}
                                                </span></td>
                                            <td class="text-right" data-title="Cart">
                                                <a href="javascript:void(0)"
                                                    class="btn btn-sm btn-outline-primary text-uppercase add_to_cart">

                                                    <input type="hidden" class="p_id" value="{{ $sp->id }}" >
                                                    <input type="hidden" class="p_name" value="{{ $sp->p_name }}" >
                                                    <input type="hidden" class="bundle_price"
                                                        value="{{ $sp->bundle_price }}" >
                                                    <input type="hidden" class="quantites" value="1">
                                                    <i class="fi-rs-shopping-bag-add"></i> Add to cart
                                                </a>
                                            </td>
                                            <td class="action product_remove" data-title="Remove"><a type="submit"
                                                    class="btn-lg remove_wishlist">
                                                    <input type="hidden" value={{ $data->id }}>
                                                    <i class="fi-rs-trash"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                @endif


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
