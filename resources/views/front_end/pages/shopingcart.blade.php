@extends('front_end.layouts.master')
@section('title', '|Product')
@section('stylesheet')

@endsection
@section('content')

    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontMain') }}" rel="nofollow">Main</a>
                    <span></span> Shop
                    <span></span> Your Cart
                </div>
            </div>
        </div>
        @if (Session::has('delete_product_cart'))
            <!-- /.box-header -->
            <div class="box-body">
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-ban"></i> Alert!</h4>
                    {!! session('delete_product_cart') !!}
                </div>
            </div>
        @endif
        {{-- @if (Session::has('bidMessage'))
<!-- /.box-header -->
<div class="box-body">
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h4><i class="icon fa fa-ban"></i> Alert!</h4>
        {!! session('bidMessage') !!}
    </div>
</div>
@endif
@if (Session::has('bidMessageSuccess'))

<!-- /.box-header -->
<div class="box-body">
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h4><i class="icon fa fa-ban"></i> Alert!</h4>
        {!! session('bidMessageSuccess') !!}
    </div>
</div>
@endif --}}

        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <form action="{{ url('/shopping-cart-bid') }}" method="post">
                            {{ csrf_field() }}
                            <div class="table-responsive">
                                <table class="table shopping-summery text-center clean">
                                    <thead>
                                        <tr class="main-heading">
                                            <th scope="col">Product</th>
                                            <th scope="col">Unit Price</th>
                                            <th scope="col">Min Quientity</th>
                                            {{-- <th scope="col">Starting Price</th>
                                            <th scope="col">Current Amount</th>
                                            <th scope="col">Your Bid</th> --}}
                                            <th scope="col">Bundle</th>
                                            <th scope="col">Sub Total</th>
                                            <th scope="col">Discount</th>
                                            <th scope="col">Total Amount</th>
                                            <th scope="col">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 0;
                                            $user_id = Auth::user()->id;
                                        @endphp
                                        @foreach ($userCart as $cart)
                                            @php
                                                $i++;
                                                $val = $cart->image;
                                                $v = json_decode($val);
                                                $product = DB::table('products')
                                                    ->where('id', $cart->product_id)
                                                    ->first();
                                                $dis_rate = DB::table('discount_products')
                                                    ->where('pro_id', $cart->product_id)
                                                    ->first();
                                                if (isset($dis_rate)) {
                                                    $dis = $dis_rate->discount_rate;
                                                } else {
                                                    $dis = 0;
                                                }
                                                DB::table('all_bids')
                                                    ->where('product_id', $cart->product_id)
                                                    ->orderBy('id', 'DESC')
                                                    ->first();
                                                
                                                $start_time = DB::table('bid_resets')
                                                    ->latest()
                                                    ->first()->reset_at;
                                                $start_time = Carbon\Carbon::parse($start_time)->subdays(1);
                                                $end_time = Carbon\Carbon::parse(
                                                    DB::table('bid_resets')
                                                        ->latest()
                                                        ->first()->reset_at,
                                                );
                                                if (
                                                    DB::table('all_bids')
                                                        ->where('product_id', $cart->product_id)
                                                        ->whereBetween('created_at', [$start_time, $end_time])
                                                        ->orderBy('id', 'DESC')
                                                        ->exists()
                                                ) {
                                                    $all_bids = DB::table('all_bids')
                                                        ->where('product_id', $cart->product_id)
                                                        ->whereBetween('created_at', [$start_time, $end_time])
                                                        ->orderBy('id', 'DESC')
                                                        ->first();
                                                    // dd($all_bids);
                                                } else {
                                                    $all_bids = new App\AllBid();
                                                    $all_bids->your_bid = 0;
                                                }
                                                // dd($all_bids);
                                            @endphp
                                            <input type="hidden" value="{{ Auth::user()->id }}" name="user_id">

                                            <input type="hidden" value="{{ $cart->product_id }}" name="product_id[]">

                                            <input type="hidden" value="1" name="status">

                                            <tr>
                                                <!-- Product Image -->
                                                <td class="image product-thumbnail"><img
                                                        src="{{ asset('images/product') }}/{{ $v[0] }}   "
                                                        alt="#">
                                                </td>
                                                <!-- Unit Price -->
                                                <td class="price" data-title="Price">
                                                    <span>${{ $product->price }}</span>
                                                    <input type="hidden" name="unit_price" class="unit_price"
                                                        value="{{ $product->price }}">
                                                </td>
                                                <!-- Min Order -->
                                                <td class="price" data-title="Price">
                                                    <span>
                                                        {{ $product->min_quientity }}
                                                        <input type="hidden" class="min_order"
                                                            value="{{ $product->min_quientity }}">
                                                    </span>
                                                </td>
                                                <!-- Starting Price -->
                                                {{-- <td class="price" data-title="Price"><span>
                                                        ${{ $all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1 }}
                                                        <input type="hidden" class="start_price" id="new_start_price"
                                                            name="start_price[]"
                                                            value="{{ $all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1 }}">
                                                    </span>
                                                </td> --}}
                                                <!-- Current Amount -->
                                                {{-- <td class="price" id="currentBid" data-title="Price"><span>$</span>
                                                    <span>{{ $all_bids->your_bid }}</span>

                                                    <input type="hidden" name="bid_price[]"
                                                        value="{{ $all_bids->your_bid }}" class="max_bid_price">
                                                </td> --}}
                                                <!-- Your Bid -->
                                                {{-- <td class="price" data-title="Price">

                                                    <input type="number" name="your_bid[]" class="form-control yourBid"
                                                        pleaseholder="Enter you bid"
                                                        value="{{ $all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1 }}"
                                                        min="{{ isset($all_bids) ? $all_bids->your_bid + 1 : $product->price + 1 }}">
                                                    @foreach ($errors->all() as $error)
                                                        <p class="text-danger">{{ $error }}</p>
                                                    @endforeach

                                                </td> --}}
                                                <!-- Bundle -->
                                                <td class="price" data-title="Price">
                                                    <input type="number" class="form-control quantity" name="quantity[]"
                                                        pleaseholder="Enter quantity" min="1"
                                                        value="{{ $cart->quantity }}">
                                                    @foreach ($errors->all() as $error)
                                                        <p class="text-danger">{{ $error }}</p>
                                                    @endforeach

                                                    </span>
                                                </td>
                                                {{-- subtotal --}}
                                                <td class="price" data-title="Price"><span>$ </span>
                                                    {{-- <span class="currentAmount">
                                                      errer  {{ $cart->quantity *$product->min_quientity *($all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1) }}
                                                    </span> --}}

                                                    {{-- added by rabbil hasaan --}}
                                                    <span class="currentAmount">
                                                        {{ $product->price * ($cart->quantity * $product->min_quientity) }}
                                                    </span>

                                                </td>
                                                @if (isset($dis))
                                                    <td class="price" data-title="Price"><span>$ </span>

                                                        {{ $dis }} %
                                                    </td>
                                                @else
                                                    <td>0 %</td>
                                                @endif

                                                <td class="price" data-title="Price"><span class="discounttotal-list">$
                                                        {{ $product->price * ($cart->quantity * $product->min_quientity) }}
                                                    </span>


                                                    {{-- <span class="discounttotal-list">
                                                        {{ $cart->discount_price +$cart->quantity * $product->min_quientity *($all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1) - $cart->quantity * $product->min_quientity *($all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1) *($dis / 100) }}
                                                    </span> --}}

                                                    {{-- <span class="discounttotal-list">
                                                        {{ $cart->discount_price +$cart->quantity * $product->min_quientity *($all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1) -$cart->quantity *$product->min_quientity *($all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1) *($dis / 100) }}
                                                    </span> --}}

                                                    @if (isset($dis))
                                                        <input type="hidden" id="dtotal" value="{{ $dis }}">
                                                    @else
                                                        <input type="hidden" id="dtotal" name="discount_price[]"
                                                            value="0">
                                                    @endif

                                                    <input type="hidden" class="discout-rate" name="discount[]"
                                                        value="{{ $dis }}">

                                                    <input type="hidden" class="max_dis_price" name="discount_price[]"
                                                        value=" {{ $cart->discount_price + $cart->quantity * $product->min_quientity * ($all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1) - $cart->quantity * $product->min_quientity * ($all_bids->your_bid > 0 ? $all_bids->your_bid + 1 : $product->price + 1) * ($dis / 100) }}">


                                                </td>
                                                <td class="action" data-title="Remove">
                                                    <a class="btn-lg text-muted delete_cart" type="submit">
                                                        <input type="hidden" id="cart_id" value="{{ $cart->id }}">
                                                        <i class="fi-rs-trash"></i>
                                                    </a>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <button type="submit" class="btn  pull-left" style="float:right" onclick="minMaxId();">
                                    <i class="fi-rs-box-alt mr-10"></i>Proceed To CheckOut</button>


                        </form>
                    </div>





                </div>
            </div>
            </div>
            </div>
            </div>
            </div>
        </section>
    </main>


@endsection
@section('scripts')
    <script>
        var $totalprice = $('#totalprice');
        var price = parseInt($.trim($totalprice.text()).replace(',', '.'));
        $totalprice.data('totalprice', price);
        $('#quantity').keyup(function() {
            var qty = this.value;
            var price = $totalprice.data('totalprice');
            var total = price * qty;

            $totalprice.html(total ? total : price);
        });
    </script>
    <script>
        $(document).ready(function() {

            /* Set rates + misc */
            var taxRate = 0.05;
            var shippingRate = 15.00;
            var fadeTime = 300;


            /* Assign actions */
            $('.product-quantity input').change(function() {
                updateQuantity(this);
            });

            $('.product-removal button').click(function() {
                removeItem(this);
            });


            /* Recalculate cart */
            function recalculateCart() {
                var subtotal = 0;

                /* Sum up row totals */
                $('.product').each(function() {
                    subtotal += parseFloat($(this).children('.product-line-price').text());
                });

                /* Calculate totals */
                var tax = subtotal * taxRate;
                var shipping = (subtotal > 0 ? shippingRate : 0);
                var total = subtotal + tax + shipping;

                /* Update totals display */
                $('.totals-value').fadeOut(fadeTime, function() {
                    $('#cart-subtotal').html(subtotal.toFixed(2));
                    $('#cart-tax').html(tax.toFixed(2));
                    $('#cart-shipping').html(shipping.toFixed(2));
                    $('#cart-total').html(total.toFixed(2));
                    if (total == 0) {
                        $('.checkout').fadeOut(fadeTime);
                    } else {
                        $('.checkout').fadeIn(fadeTime);
                    }
                    $('.totals-value').fadeIn(fadeTime);
                });
            }


            /* Update quantity */
            function updateQuantity(quantityInput) {
                /* Calculate line price */
                var productRow = $(quantityInput).parent().parent();
                var price = parseFloat(productRow.children('.product-price').text());
                var quantity = $(quantityInput).val();
                var linePrice = price * quantity;

                /* Update line price display and recalc cart totals */
                productRow.children('.product-line-price').each(function() {
                    $(this).fadeOut(fadeTime, function() {
                        $(this).text(linePrice.toFixed(2));
                        recalculateCart();
                        $(this).fadeIn(fadeTime);
                    });
                });
            }


            /* Remove item from cart */
            // function removeItem(removeButton) {
            //     /* Remove row from DOM and recalc cart total */
            //     var productRow = $(removeButton).parent().parent().find('.');
            //     productRow.slideUp(fadeTime, function () {
            //         productRow.remove();
            //         recalculateCart();
            //     });
            // }

            //hasnat work
            $(document).on('change', '.yourBid', function() {
                var bid_price = $(this).val();
                var current_bid = $(this).parents('tr').find('.start_price').val();

                if (current_bid > bid_price) {
                    alert('Your bid price is lower than current bid price ?');
                    $(this).val(parseFloat(current_bid) + 1);

                }
            });


        });
    </script>


    <script>
        $(document).ready(function() {
            $(".quantity").on('keyup click', function() {
                var quantity = $(this).parents('tr').find('.quantity').val();
                // var startPrice = $(this).parents('tr').find('.start_price_show').find('input').val();
                // var yourBid = $(this).parents('tr').find('.yourBid').val();
                var unit_price = $(this).parents('tr').find('.unit_price').val();
                var minOrder = $(this).parents('tr').find('.min_order').val();
                var dt = parseInt($(this).parents('tr').find('#dtotal').val());
                var dt = parseInt($(this).parents('tr').find('#dtotal').val());
                // console.log([quantity, unit_price, minOrder, dt]);

                //console.log(startPrice);
                var dis = dt / 100;
                // var discountrate = quantity * yourBid * minOrder * dis;
                // var newStartPrice = quantity * yourBid * minOrder;

                // added by rabbil
                var discountrate = quantity * minOrder * unit_price * dis;
                var newStartPrice = quantity * minOrder * unit_price;

                var discounttotalPrice = newStartPrice - discountrate;
                // console.log(discounttotalPrice);
                //console.log(newStartPrice);
                // $(this).parents('tr').find('.discounttotal').html(discounttotalPrice);
                $(this).parents('tr').find('.currentAmount').html(newStartPrice);
                $(this).parents('tr').find('.discounttotal-list').html(discounttotalPrice);

                $(this).parents('tr').find('.max_bid_price').val(newStartPrice);
                $(this).parents('tr').find('.discout-rate').val(dt);
                $(this).parents('tr').find('.max_dis_price').val(discounttotalPrice);
            });

            // $(".quantity").click(function() {
            //     var quantity = $(this).parents('tr').find('.quantity').val();
            //     // var startPrice = $(this).parents('tr').find('.start_price_show').find('input').val();
            //     // var yourBid = $(this).parents('tr').find('.yourBid').val();
            //     var unit_price = $(this).parents('tr').find('.unit_price').val();
            //     var minOrder = $(this).parents('tr').find('.min_order').val();
            //     var dt = parseInt($(this).parents('tr').find('#dtotal').val());
            //     var dt = parseInt($(this).parents('tr').find('#dtotal').val());
            //     console.log([quantity, unit_price, minOrder, dt]);

            //     //console.log(startPrice);
            //     var dis = dt / 100;
            //     // var discountrate = quantity * yourBid * minOrder * dis;
            //     // var newStartPrice = quantity * yourBid * minOrder;

            //     // added by rabbil
            //     var discountrate = quantity * minOrder * unit_price * dis;
            //     var newStartPrice = quantity * minOrder * unit_price;

            //     var discounttotalPrice = newStartPrice - discountrate;
            //     console.log(discounttotalPrice);
            //     //console.log(newStartPrice);
            //     // $(this).parents('tr').find('.discounttotal').html(discounttotalPrice);
            //     $(this).parents('tr').find('.currentAmount').html(newStartPrice);
            //     $(this).parents('tr').find('.discounttotal-list').html(discounttotalPrice);

            //     $(this).parents('tr').find('.max_bid_price').val(newStartPrice);
            //     $(this).parents('tr').find('.discout-rate').val(dt);
            //     $(this).parents('tr').find('.max_dis_price').val(discounttotalPrice);
            //     // alert(dt);
            // });

            $(".yourBid").keyup(function() {
                var quantity = $(this).parents('tr').find('.quantity').val();
                var startPrice = $(this).parents('tr').find('.start_price_show').find('input').val();
                var yourBid = $(this).parents('tr').find('.yourBid').val();
                var minOrder = $(this).parents('tr').find('.min_order').val();
                var dt = parseInt($(this).parents('tr').find('#dtotal').val());
                var dis = dt / 100;
                var discountrate = quantity * yourBid * minOrder * dis;
                // alert(discounttotalPrice);
                var newStartPrice = quantity * yourBid * minOrder;

                var discounttotalPrice = newStartPrice - discountrate;
                // document.getElementById("total").innerHTML = discounttotalPrice;
                $(this).parents('tr').find('.currentAmount').html(newStartPrice);
                $(this).parents('tr').find('.discounttotal-list').html(discounttotalPrice);
                $(this).parents('tr').find('.max_bid_price').val(newStartPrice);
                $(this).parents('tr').find('.discout-rate').val(dt);
                $(this).parents('tr').find('.max_dis_price').val(discounttotalPrice);
            });

            $(".yourBid").click(function() {
                var quantity = $(this).parents('tr').find('.quantity').val();
                var startPrice = $(this).parents('tr').find('.start_price_show').find('input').val();
                var yourBid = $(this).parents('tr').find('.yourBid').val();
                var minOrder = $(this).parents('tr').find('.min_order').val();
                var dt = parseInt($(this).parents('tr').find('#dtotal').val());
                var dis = dt / 100;
                var discountrate = quantity * yourBid * minOrder * dis;
                // alert(discounttotalPrice);
                var newStartPrice = quantity * yourBid * minOrder;

                var discounttotalPrice = newStartPrice - discountrate;
                // document.getElementById("total").innerHTML = discounttotalPrice;
                $(this).parents('tr').find('.currentAmount').html(newStartPrice);
                $(this).parents('tr').find('.discounttotal-list').html(discounttotalPrice);
                $(this).parents('tr').find('.max_bid_price').val(newStartPrice);
                $(this).parents('tr').find('.discout-rate').val(dt);
                $(this).parents('tr').find('.max_dis_price').val(discounttotalPrice);
            });
        });
    </script>
@endsection
