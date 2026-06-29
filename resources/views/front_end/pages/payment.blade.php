@extends('front_end.layouts.master')
@section('title', '|About')
@section('stylesheet')
@endsection
@section('content')
    <br><br>
    <div class="container">
        <div class="row">
            @if (session('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="col-md-6 offset-md-3">
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                </div>
            @endif
            <div class="col-md-6 offset-md-3">
                <h3 class="text-center">Payment Method</h3> <br>
                <table class="table">
                    <tbody>
                        <tr>
                            <td style="text-align:center;">Biding Amount</td>
                            <td style="text-align:center;">
                                @php
                                    $total = 0;
                                    $session_id = Session::get('session_id');
                                    $userCart = DB::table('carts')
                                        ->where(['session_id' => $session_id])
                                        ->get();
                                    foreach ($userCart as $cart) {
                                        $bid_info = DB::table('all_bids')
                                            ->where('product_id', $cart->product_id)
                                            ->select('bid_price', 'quantity', 'discount_price')
                                            ->orderBy('id', 'DESC')
                                            ->first();
                                        // dd($bid_info);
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
                                    }
                                    
                                @endphp
                                ${!! number_format($total, 2) !!}
                            </td>
                        </tr>

                    </tbody>
                </table>
            <hr>
            <form action="{{url('place-order')}}" class="form_1 mb-2" method="post">
					{{ csrf_field() }}
					<div class=" row">
						<label class="col-sm-4 col-form-label">Shipping Amount</label>
						<div class="col-sm-8">
							<div class="custom-control custom-radio">
								<input type="radio" checked id="freeAmount" name="shipping_amount" class="custom_control_input" value="0">
								<label class="custom_control_label" for="freeAmount">Delivery Charges TBD</label>
							</div>
							<div class="custom-control custom-radio">
								<input type="radio" id="customRadioAmount" name="shipping_amount" class="custom_control_input" value="custom">
								<label class="custom_control_label" for="customRadioAmount">
								    <input
								        id="shippingAmount"
								        type="text"
								        name="shipping_amount_custom"
								        class="form-control"
								        placeholder="Amount"
								        value="{{ old('shipping_amount_custom') }}"
								        inputmode="decimal"
								        disabled
								    >
								</label>
							</div>
						</div>
					</div>
					<div class=" row">
						<label class="col-sm-4 col-form-label">Payment Method</label>
						<div class="col-sm-8">
						    {{--
							<div class="custom-control custom-radio">
								<input type="radio" id="customRadio1" name="payment_type" class="custom_control_input" value="Direct Bank Transfer" required>
								<label class="custom_control_label" for="customRadio1">Direct Bank Transfer
								</label>
							</div>
							--}}
							{{--
							<div class="custom-control custom-radio">
								<input type="radio" id="customRadio2" name="payment_type" class="custom_control_input" value="Cheque Payments">
								<label class="custom_control_label" for="customRadio2">Cheque Payments</label>
							</div>
							--}}
							<div class="custom-control custom-radio">
								<input type="radio" id="customRadio3" name="payment_type" class="custom_control_input track-order-change" value="vpos">
								<label class="custom_control_label" for="customRadio3">Virtual Point of Sale Operator (VPOS)</label>
							</div>
							<div class="custom-control custom-radio">
                                <input type="radio" id="customRadio4" name="payment_type" class="custom_control_input track-order-change" value="epaymaker">
                                <label class="custom-control-label" for="customRadio4">ePayMaker Online Payment</label>
                            </div>
						</div>
					</div>
					<br/>
					<div class="col-xs-12 panel-collapse collapse" id="firstAccordion">
						<div class="Custom-VPOS-form">
							<div class="form-group row">
								<label for="inputPassword" class="col-sm-4 col-form-label"></label>
								<!-- <div class="col-sm-8" style="padding-left: 33px;display:flex">
									<input type="checkbox" class="form-check-input" id="billToship">
									<label class="custom_control_label" for="billToship" style="width:100%">Use information that is associated with my account</label>
								</div> -->
                                            <div class="custome-checkbox col-sm-8">
                                                <input class="form-check-input" type="checkbox" name="checkbox" id="billToship" value="">
                                                <label class="form-check-label" for="billToship"><span>Use information that is associated with my account</span></label>
                                            </div>
                                
							</div>
							<div class="form-group row">
								<label for="inputPassword" class="col-sm-4 col-form-label">Full Name</label>
								<div class="col-sm-8">
									<input type="text" name="full_name" id="full_name" class="form-control" id="inputPassword">
								</div>
							</div>
							<div class=" form-group row">
								<label for="inputPassword" class="col-sm-4 col-form-label">Telephone Number</label>
								<div class="col-sm-8">
									<input type="text" name="telephone" id="telephone" class="form-control" id="inputPassword">
								</div>
							</div>
							<div class="form-group row">
								<label for="inputPassword" class="col-sm-4 col-form-label">Email Address *</label>
								<div class="col-sm-8">
									<input type="email" name="email" id="email" class="form-control" id="inputPassword" >
								</div>
							</div>
							<div class="form-group row">
								<label for="inputPassword" class="col-sm-4 col-form-label">Comments *</label>
								<div class="col-sm-8">
									<textarea  name="comment" class="form-control comment" maxlength="1000" cols="25" rows="6" placeholder="This transaction will be completed by a Virtual Point of Sale Operator (VPOS) – Please provide any additional information related to your order that you would like to share with the VPOS who will help you complete your order"></textarea>
								    <style>
								        .comment::-webkit-input-placeholder { /* Edge */
                                          color: rgba(0,0,0,.6);
                                        }
								    </style>
								</div>
							</div>
						</div>
					</div>
					<br>
					<div class="col-xs-12 panel-collapse collapse" id="firstAccordion2">
						<div class="Custom-VPOS-form">
						    <div class="form-group row">
								<label for="name_on_card" class="col-sm-4 col-form-label">Name on card *</label>
								<div class="col-sm-8">
									<input type="text" name="name_on_card"  id="name_on_card" class="form-control" id="name_on_card" >
								</div>
							</div>
							<div class="form-group row">
								<label for="card_number" class="col-sm-4 col-form-label">Card Number *</label>
								<div class="col-sm-8">
									<input type="text" name="card_number"  id="card_number" class="form-control" id="card_number" >
								</div>
							</div>
							<div class="form-group row">
								<label for="month" class="col-sm-4 col-form-label">Expire Month *</label>
								<div class="col-sm-8">
									<input type="text" name="month"  id="month" class="form-control" id="month" >
								</div>
							</div>
							<div class="form-group row">
								<label for="year" class="col-sm-4 col-form-label">Expire Year *</label>
								<div class="col-sm-8">
									<input type="year" name="year"  id="year" class="form-control" id="year" >
								</div>
							</div>
							<div class="form-group row">
								<label for="cvc" class="col-sm-4 col-form-label">cvc *</label>
								<div class="col-sm-8">
									<input type="cvc" name="cvc"  id="cvc" class="form-control" id="cvc"  >
								</div>
							</div>
						</div>
					</div>
					<br>
					<div class="form-group row">
						<button type="submit" class="btn btn-outline-info custom-btn">
							PLACE ORDER
						</button>
					</div>
				</form>
            </div>
        </div>
    </div>
    @php
    $user = \Auth::user();
    @endphp
    <input type="hidden" name="user_name" id="user_name" value="{{ $user->first_name }} {{ $user->last_name }}">
    <input type="hidden" name="user_email" id="user_email" value="{{ $user->email }}">
    <input type="hidden" name="user_cell_phone" id="user_cell_phone" value="{{ $user->cell_phone }}">
@endsection

@section('scripts')
    <script>
        function validateForm() {
            var payment_type = $('#payment_type').val();

            //if(payment_type=='vpos')
            if ($('#customRadio3').is(":checked")) {
                return true;
            } else {
                //window.open("https://geniecashbox.com/pol/?cashbox=8002598076&paytype=check", "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=500,left=500,width=400,height=400");
                return true;
            }

        }

        $('input[name="payment_type"]').change(function() {

            if ($('#customRadio3').is(":checked")) {

                $('#firstAccordion').show('show');

            } else {

                $('#firstAccordion').hide('hide');
            }
        });
		
	$('input[name="payment_type"]').change( function() {

         if ($('#customRadio4').is(":checked")){

	$('#firstAccordion2').show('show');

      } else {

	$('#firstAccordion2').hide('hide');
    }
    });

        $(document).ready(function() {
            var name = $('#user_name').val();
            var email = $('#user_email').val();
            var phone = $('#user_cell_phone').val();
            var shippingAmountInput = $('#shippingAmount');
            var customShippingRadio = $('#customRadioAmount');
            var defaultShippingRadio = $('#freeAmount');

            function syncShippingAmountState() {
                var useCustomShipping = customShippingRadio.is(':checked');

                shippingAmountInput.prop('disabled', !useCustomShipping);

                if (!useCustomShipping) {
                    shippingAmountInput.val('');
                }
            }

            $('input[name="shipping_amount"]').on('change', syncShippingAmountState);

            shippingAmountInput.on('focus input', function() {
                customShippingRadio.prop('checked', true);
                syncShippingAmountState();
            });

            $("#billToship").click(function() {
                if (this.checked) {
                    $('#full_name').val(name);
                    $('#telephone').val(phone);
                    $('#email').val(email);
                } else {
                    $('#full_name').val('');
                    $('#telephone').val('');
                    $('#email').val('');
                }
            });

            if (shippingAmountInput.val().trim() !== '') {
                customShippingRadio.prop('checked', true);
            } else if (!customShippingRadio.is(':checked')) {
                defaultShippingRadio.prop('checked', true);
            }

            syncShippingAmountState();
        });
    </script>
@endsection

