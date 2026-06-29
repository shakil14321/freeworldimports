@extends('front_end.layouts.master')
@section('title', '|Product')
@section('stylesheet')
    <style>
        .nav-tabs {
            border: none;
        }

        .bit-custom-text-field {
            border-radius: 20px;
            background: #F3F6FD;
        }

    </style>
@endsection
@section('content')
    <main class="main checkout-page">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontMain') }}">Main</a>
                    <span>Checkout</span>
                </div>
            </div>
        </div>


        @if (Session::has('flash_message_error'))
            <!-- /.box-header -->
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                {!! session('flash_message_error') !!}
            </div>
        @endif
        @if (Session::has('success_submit'))
            <!-- /.box-header -->
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> Success</h4>
                {!! session('success_submit') !!}
            </div>
        @endif
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="toggle_info">
                            <span><i class="fi-rs-label mr-10"></i><span class="text-muted">Have a coupon?</span> <a
                                    href="#coupon" data-bs-toggle="collapse" class="collapsed"
                                    aria-expanded="false">Click here to enter your code</a></span>
                        </div>
                        <div class="panel-collapse collapse coupon_form " id="coupon">
                            <div class="panel-body">
                                <p class="mb-30 font-sm">If you have a coupon code, please apply it below.</p>
                                <form method="post">
                                    <div class="form-group">
                                        <input type="text" placeholder="Enter Coupon Code...">
                                    </div>
                                    <div class="form-group">
                                        <button class="btn  btn-md" name="login">Apply Coupon</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="divider mt-50 mb-50"></div>
                    </div>
                </div>
                <form action="{{ url('/checkout') }}" method="post">
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-md-5 order_review m-auto">
                            <div class="mb-25">
                                <h4>Bill To</h4>
                            </div>

                            <div class="form-group">
                                <label for="">Billing Name</label>
                                <input type="text" id="billing_name" class="form-control bit-custom-text-field" required=""
                                    name="billing_name" value="{{ $userDetails->first_name }}">
                            </div>
                            <div class="form-group">
                                <label for="">Billing Address</label>
                                <input type="text" id="billing_address" class="form-control bit-custom-text-field"
                                    required="" name="billing_address" value="{{ $userDetails->address }}">
                            </div>
                            <div class="form-group">
                                <label for="">Billing City</label>
                                <input type="text" id="billing_city" class="form-control bit-custom-text-field" required=""
                                    name="billing_city" value="{{ $userDetails->city }}">
                            </div>
                            <div class="form-group">
                                <label for="">Billing State</label>
                                <input type="text" id="billing_state" class="form-control bit-custom-text-field" required=""
                                    name="billing_state" value="{{ $userDetails->states }}">
                            </div>
                            <div class="form-group">
                                <label for="">Billing Postcode</label>
                                <input type="text" id="billing_zipcode" class="form-control bit-custom-text-field"
                                    required="" name="billing_postcode" value="{{ $userDetails->zip_code }}">
                            </div>
                            <div class="form-group">
                                <label for="">Billing Mobile</label>
                                <input type="text" id="billing_mobile" class="form-control bit-custom-text-field"
                                    required="" name="billing_mobile" value="{{ $userDetails->cell_phone }}">
                            </div>

                        </div>

                        <div class="col-md-5 order_review m-auto">
                            <div class="mb-25">
                                <h4>Shipping To</h4>
                            </div>

                            <div class="form-group">
                                <div class="chek-form">
                                    <div class="custome-checkbox">
                                        <input class="form-check-input" type="checkbox" name="checkbox" id="billToship">
                                        <label class="form-check-label label_info" data-bs-toggle="collapse"
                                            data-target="#collapseAddress" href="#collapseAddress"
                                            aria-controls="collapseAddress" for="billToship"><span>Shipping address same
                                                as billing address</span></label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Shipping Name</label>
                                <input type="text" id="shipping_name" class="form-control bit-custom-text-field" required=""
                                    name="shipping_name" value="">
                            </div>
                            <div class="form-group">
                                <label for="">Shipping Address</label>
                                <input type="text" id="shipping_address" class="form-control bit-custom-text-field"
                                    required="" name="shipping_address" value="">
                            </div>
                            <div class="form-group">
                                <label for="">Shipping City</label>
                                <input type="text" id="shipping_city" class="form-control bit-custom-text-field" required=""
                                    name="shipping_city" value="">
                            </div>
                            <div class="form-group">
                                <label for="">Shipping State</label>
                                <input type="text" id="shipping_state" class="form-control bit-custom-text-field"
                                    required="" name="shipping_state" value="">
                            </div>
                            <div class="form-group">
                                <label for="">Shipping Postcode</label>
                                <input type="text" id="shipping_postcode" class="form-control bit-custom-text-field"
                                    required="" name="shipping_postcode" value="">
                            </div>
                            <div class="form-group">
                                <label for="">Shipping Mobile</label>
                                <input type="text" id="shipping_mobile" class="form-control bit-custom-text-field"
                                    required="" name="shipping_mobile" value="">
                            </div>

                        </div>



                    </div>
                    <br>
                    <div class="col-md-6 m-auto">
                        <div class="order_review">
                            <div class="mb-20">
                                <h4>Your Orders</h4>
                            </div>
                            <div class="table-responsive order_table text-center">

                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product Image</th>
                                            <th>Product Name</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total = 0;
                                            $session_id = Session::get('session_id');
                                            $userCart = DB::table('carts')
                                                ->where(['session_id' => $session_id])
                                                ->get();
                                        @endphp
                                        @foreach ($userCart as $cart)
                                            <?php
                                            $bid_info = DB::table('all_bids')
                                                ->where('product_id', $cart->product_id)
                                                ->select('bid_price', 'quantity', 'discount_price')
                                                ->orderBy('id', 'DESC')
                                                ->first();
                                            // dd($bid_info);
                                            
                                            // product Details
                                            $products = DB::table('products')
                                                ->where('id', $cart->product_id)
                                                ->get();
                                            foreach ($products as $pro) {
                                                $val = $pro->image;
                                                $v = json_decode($val);
                                            }
                                            // $val=$products['image'];
                                            // $v=json_decode($val);
                                            
                                            if (isset($bid_info->quantity)) {
                                                $quantity = $bid_info->quantity;
                                                // $price = $bid_info->bid_price-$bid_info->discount_price;
                                                // $price = $bid_info->bid_price;
                                                $price = $bid_info->discount_price;
                                            } else {
                                                $quantity = 1;
                                                $price = 0;
                                            }
                                            
                                            $total += $price;
                                            // dd($total);
                                            ?>
                                            <tr>
                                                <td><img class="default-img" style="height:50px;width:50px"
                                                        src="{{ URL::to('/') }}/images/product/{{ $v['0'] }}"
                                                        alt="">
                                                </td>
                                                <td>{{ $pro->p_name }}</td>
                                                <td>${!! number_format($price, 2) !!}</td>
                                            </tr>
                                        @endforeach

                                        {{-- @endphp --}}

                                        <tr>
                                            <td colspan="2">Total</td>
                                            <td>${!! number_format($total, 2) !!}</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                            <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                            <input type="submit" class="btn  push-right" value="Checkout" style="background-color:#133663">

                        </div>
                    </div>
                </form>
            </div>
        </section>

    </main> @endsection @section('scripts')
    <script>
        $(document).ready(function() {
            $('#billToship').on('click', function() {
                if (this.checked) {
                    $('#shipping_name').val($('#billing_name').val());
                    $('#shipping_address').val($('#billing_address').val());
                    $('#shipping_city').val($('#billing_city').val());
                    $('#shipping_state').val($('#billing_state').val());
                    $('#shipping_postcode').val($('#billing_zipcode').val());
                    $('#shipping_mobile').val($('#billing_mobile').val());
                } else {
                    $('#shipping_name').val('');
                    $('#shipping_address').val('');
                    $('#shipping_city').val('');
                    $('#shipping_state').val('');
                    $('#shipping_postcode').val('');
                    $('#shipping_mobile').val('');
                }
            });
        });
    </script>
@endsection
