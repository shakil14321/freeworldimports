<?php

namespace App\Http\Controllers;

use App\Mail\OrderMail;
use App\Mail\OrderMailTwo;
use App\Mail\ShippingMail;
use App\Menu;
use App\ProductCategory;
use App\User;
use App\Order;
use App\Vpos;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Session;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    private $_header;
    private $_host;

    public $mode;
    public $merchantId;
    public $merchantPassword;
    public $pharmacy_id;
    public $customer_id;

    // public function __construct()
    // {


    //     $this->merchantId = "EPM53962246683";
    //     $this->merchantPassword = '$2y$10$z8c.3HobTEbvw9EwMk6Dz.eGdovmbsPxrtBQCU/dw0squKcnfDz7W';
    //     $this->mode = "test";
    // }

    public function __construct()
    {
        $this->_header = [
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Accept' => 'application/json',
        ];
        $this->_host = 'https://app.epaymaker.com/';

        $this->merchantId = env("EPAY_MERCHANT_ID");
        $this->merchantPassword = env("EPAY_MERCHANT_PASSWORD");
        $this->mode = env("EPAY_PAYMENT_MODE");
        // return response()->json($this->merchantId);
        // dd($this->merchantId);
    }

    public function delete_order($id)
    {
        DB::table('orders')->where('id', $id)->delete();
        Session::flash('success', 'Delete Successfully..');
        return redirect()->back()->with('message', "Thanks you operation completed!");
    }

    public function viewOrder(Request $request)
    {

        if (isset($_GET['verification']) && isset($_GET['_token'])) {
            $id = $request->id;
            $token = DB::table('orders')->where('id', $id)->select('order_verification')->first();
            if ($request->_token == $token->order_verification) {
                DB::table('orders')->where('id', $id)->update([
                    'status' => 2,
                    'order_verification' => Carbon::now(),
                ]);
                return 'Thank  you for your order';
            }
            return 'Your Order is Not Submited Please Login first';
        }

        if (isset($_GET['action'])) {
            if ($_GET['action'] == 'process') {
                $orderId = $request->order_id;
                $id = $request->id;
                $token_key = str_random(150);

                DB::table('orders')->where('id', $orderId)->update([
                    'status' => 3,
                    'order_verification' => $token_key,
                ]);

                $user = User::findOrFail($id);

                $data = array(
                    'name' => $user->first_name . ' ' . $user->last_name,
                    'email' => $user->email,
                    'message' => 'Your Shipping is on Processing',
                    'token' => $token_key,
                    'id' => $user->id,
                );

                Mail::to($data['email'])->send(new ShippingMail($data));
                return redirect()->route('verification-status')->with('message', "Thanks you operation completed!");
            } elseif ($_GET['action'] == 'deliver') {
                $orderId = $request->order_id;
                $id = $request->id;
                $token_key = str_random(150);

                DB::table('orders')->where('id', $orderId)->update(['status' => 2]);

                return redirect()->route('shipping-delivered')->with('message', "Thanks you operation completed!");
            }
        }

        $orders = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.first_name', 'users.last_name', 'users.cell_phone')
            ->orderBy('orders.id', 'DESC')->get();

        $vpos_order = DB::table('vpos')->orderBy('id', 'desc')->get();

        return view('admin.pages.order.viewOrder', compact('orders', 'vpos_order'));
    }

    public function verificationStatus(Request $request)
    {
        if (isset($_GET['action'])) {
            if ($_GET['action'] == 'deliver') {
                $id = $request->id;

                DB::table('orders')->where('id', $id)->update(['status' => 2]);

                return redirect('pages/shipping')->with('message', "Thanks you operation completed!");
            }
        }
        $orders = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.first_name', 'users.last_name', 'users.cell_phone')
            ->orderBy('orders.id', 'DESC')->get();

        return view('admin.pages.shipping.verification-status', compact('orders'));
    }

    public function shipping(Request $request)
    {
        if (isset($_GET['action'])) {
            if ($_GET['action'] == 'deliver') {
                $id = $request->id;

                DB::table('orders')->where('id', $id)->update(['status' => 2]);

                return redirect('pages/shipping')->with('message', "Thanks you operation completed!");
            }
        }
        $orders = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.first_name', 'users.last_name', 'users.cell_phone')
            ->orderBy('orders.id', 'DESC')->get();

        return view('admin.pages.shipping.shipping-list', compact('orders'));
    }

    public function shippingDelivered(Request $request)
    {

        $orders = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.first_name', 'users.last_name', 'users.cell_phone')
            ->orderBy('orders.id', 'DESC')->get();

        return view('admin.pages.shipping.shipping-delivered', compact('orders'));
    }

    public function vpos(Request $request)
    {

        if (isset($_GET['action'])) { //print_r($_GET); exit;
            if ($request->action == 'accept') {
                $id = $request->id;
                $O_info = DB::table('vpos')->where('id', $id)->first();
                DB::table('vpos')->where('id', $id)->update(['status' => 1]);

                $order_date = date("Y-m-d", strtotime($O_info->created_at));
                $O_data = array(
                    array('user_id' => $O_info->user_id, 'payment_type' => 'vpos', 'order_total' => $O_info->order_total, 'shipping_fee' => $O_info->shipping_amount, 'order_date' => $order_date),
                );
                DB::table('orders')->insert($O_data);
                $order_id = DB::table('orders')->select('id')->orderBy('id', "DESC")->first()->id;
                DB::table('order_details')->where('vpos_id', $id)->update(['order_id' => $order_id]);

                $data['action'] = 'success';
                $data['payment_type'] = 'VPOS';
                $data['full_name'] = $O_info->full_name;
                $data['order_total'] = $O_info->order_total;
                $data['email'] = $O_info->email;

                //dd($data);

                Mail::send('admin.mail.vpos', $data, function ($message) use ($data) {
                    $message->to($data['email']);
                    $message->subject('Payment Details!');
                });

                return redirect('pages/vpos')->with('message', "Thanks you operation completed!");
            } else if ($request->action == 'cancel') {

                $id = $request->id;

                DB::table('vpos')->where('id', $id)->update(['status' => 2]);
                $order_info = DB::table('vpos')->where('id', $id)->first();

                $data['action'] = 'cancel';
                $data['payment_type'] = 'VPOS';
                $data['full_name'] = $order_info->full_name;
                $data['order_total'] = $order_info->order_total;
                $data['email'] = $order_info->email;

                //dd($data);

                Mail::send('admin.mail.vpos', $data, function ($message) use ($data) {
                    $message->to($data['email']);
                    $message->subject('Bid Status!');
                });
                return redirect('pages/vpos')->with('message', "Thanks you operation completed!");
            }
        }

        $vpos = DB::table('vpos')->orderBy('id', 'DESC')->get();

        return view('admin.pages.order.vpos', compact('vpos'));
    }

    public function placeOrder()
    {
        $menu = Menu::all();

        $productCategory = ProductCategory::all();
        return view('front_end.pages.place-order', compact('menu', 'productCategory'));
    }

    public function place_order_vpos()
    {
        return view('front_end.pages.place-order-vpos');
    }

    private function resolveShippingAmount(Request $request): float
    {
        $selectedAmount = trim((string) $request->input('shipping_amount', '0'));
        $customAmount = trim((string) $request->input('shipping_amount_custom', ''));

        $rawAmount = $selectedAmount;

        if ($selectedAmount === 'custom' || $customAmount !== '') {
            $rawAmount = $customAmount;
        }

        if ($rawAmount === '' || strtolower($rawAmount) === 'tbd') {
            return 0.0;
        }

        $normalizedAmount = str_replace([',', '$', ' '], '', $rawAmount);

        if (! is_numeric($normalizedAmount)) {
            throw ValidationException::withMessages([
                'shipping_amount' => 'Shipping amount must be a valid number.',
            ]);
        }

        $shippingAmount = round((float) $normalizedAmount, 2);

        if ($shippingAmount < 0) {
            throw ValidationException::withMessages([
                'shipping_amount' => 'Shipping amount cannot be negative.',
            ]);
        }

        return $shippingAmount;
    }

    public function saveOrder(Request $request)
    {
        // if payment_type is not exist
        if (!isset($request->payment_type)) {
            $notification = array(
                'message' => 'Please select payment method!',
                'alert_type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        $total = 0;
        $user_id = Auth::user()->id;
        $session_id = Session::get('session_id');
        $userCart = DB::table('carts')->where(['session_id' => $session_id])->get();
        $time = Carbon::now();
        $data = array(
            'url' => 'www.google.com',
            'time' => '12:00am',
            'userType' => 'Admin',
        );

        if (isset($userCart[0])) {
            foreach ($userCart as $cart) {
                $bid_info = DB::table('all_bids')->where('product_id', $cart->product_id)->orderBy('id', "DESC")->first();
                // dd($bid_info);
                if (isset($bid_info->quantity)) {
                    $total += $bid_info->bid_price;
                }
            }
        }

        $vpos_id = 0;
        $order_id = 0;

        $authUser = Auth::user();
        $shippingAmount = $this->resolveShippingAmount($request);

        if ($request->payment_type == 'epaymaker' && $total > 0) {
            // return response()->json($request);

            //ePayMaker Payment
            $order_date = date("Y-m-d");
            $payment_type = $request->payment_type;
            $shipping_fee = $shippingAmount;
            $todayDate = Carbon::now();
            $InsertData = [
                'user_id' => $user_id,
                'payment_type' => $payment_type,
                'order_total' => $total,
                'shipping_fee' => $shipping_fee,
                'order_date' => $order_date,
            ];

            $order_id = DB::table('orders')->insertGetId($InsertData);

            $order = DB::table('orders')->where('id', $order_id)->first();

            foreach ($userCart as $cart) {
                $bid_info = DB::table('all_bids')->where('product_id', $cart->product_id)->orderBy('id', "DESC")->first();
                if (isset($bid_info->quantity)) {
                    $order_details = array(
                        array(
                            'order_id' => $order_id,
                            'vpos_id' => $vpos_id,
                            'user_id' => $user_id,
                            'product_id' => $bid_info->product_id,
                            'bid_price' => $bid_info->bid_price,
                            'quantity' => $bid_info->quantity,
                        ),
                    );
                    $ins = DB::table('order_details')->insert($order_details);
                    //    return response()->json($ins);
                }
            }

            $token = (string) Str::orderedUuid();
            $dataApi = array(
                array(
                    'order_total' => $total,
                    'shipping_fee' => $shipping_fee,
                    'order_date' => $order_date,
                    'email' => $authUser->email,
                    'telephone' => $authUser->cell_phone,
                    'first_name' => $authUser->first_name,
                    'last_name' => $authUser->last_name,
                    'fwi_order_id' => $order_id + 1000,
                    'token' => $token,
                    'status' => 'unpaid',
                    'api_type' => 'insert',
                ),
            );
            
            // dd(request()->all());
            $delivery_address = DB::table('delevery__addresses')->where('user_id', Auth::user()->id)->orderBy('id', 'DESC')->first();
            $client = new Client();
            $status = $client->request(
                'POST',
                $this->_host . 'api/v5/2d/purchase',
                [
                    'headers' => $this->_header,
                    'form_params' => [
                        "firstname"=> $authUser->first_name,
                        "lastname"=> $authUser->last_name,
                        "phone"=> $authUser->cell_phone,
                        "email"=> $authUser->email,
                        "address"=> $delivery_address->address,
                        "city"=> $delivery_address->states,
                        "state"=> $delivery_address->states,
                        "country"=> $delivery_address->country ?? 'usa',
                        "zip_code"=> $delivery_address->zip_code,
                        "amount"=> $total +  $shipping_fee,
                        "currency"=> "USD",
                        "cardName"=> $request->name_on_card ?? "John",
                        "cardNumber"=> $request->card_number,
                        "cardCVV"=> $request->cvc,
                        "expMonth"=> +$request->month,
                        "expYear"=> +$request->year,
                        "user_id" => auth()->user()->id,
                        "source" => 'free world imports',
                    ],
                ]
            );

            $status = json_decode($status->getBody());
            
            // dd($status);
            if ($status->status == 'success') {
                $data = array(
                    array(
                        'user_id' => $user_id,
                        'payment_type' => $payment_type,
                        'order_total' => $total,
                        'shipping_fee' => $shipping_fee,
                        'order_date' => $order_date,
                        'email' => $authUser->email,
                        'telephone' => $authUser->cell_phone,
                        'full_name' => $authUser->first_name . ' ' . $authUser->last_name,
                    ),
                );

                Mail::to('sumonahmed123@gmail.com')->send(new OrderMail($data));
                //Mail::to('iazharul351@gmail.com')->send(new OrderMail($data));
                Mail::to('bizdev@freeworldimports.com')->send(new OrderMailTwo($data));

                // $eUrl = 'https://epaymaker.com/fwi-payment/' . $token;
                // return redirect($eUrl);
                
                $card_info = [
                    "txnReferenceID" => Auth::user()->id . rand(1000000, 9999999),
                    "number" => $request->card_number,
                    "expirationMonth" => $request->month,
                    "expirationYear" => $request->year,
                    "securityCode" => $request->cvc,
                    "totalAmount" => $total,
                    "currency" => "USD",
                    "firstName" => $delivery_address->first_name,
                    "lastName" => $delivery_address->first_name,
                    "address1" => $delivery_address->address,
                    "locality" => $delivery_address->states,
                    "postalCode" => $delivery_address->zip_code,
                    "country" => $delivery_address->states,
                    "email" => auth()->user()->email,
                    
                ];
                // return response()->json($card_info);

                $response = $this->epay_customer_order_payment((object) $card_info);
                // return response()->json($response);
                // dd($response->json()['status']);



                if ($response->json()['status'] == 'Success') {
                    DB::table('orders')->where('id', $order_id)
                        ->update([
                            'payment_status' => 'paid',
                            'payment_id' => $response->json()['data']['transactionId'],
                        ]);
                    // $order->payment_status = 'paid';
                    // $order->payment_id = $response->json()['data']['transactionId'];
                    // $order->save();

                    $dataApi = array(
                        array(
                            'token' => $token,
                            'status' => 'paid',
                            'api_type' => 'update',
                        ),
                    );
                    $client = new Client();
                    $status = $client->request(
                        'POST',
                        $this->_host . 'api/payment-fwi',
                        [
                            'headers' => $this->_header,
                            'form_params' => $dataApi,
                        ]
                    );
                } else {
                    // Order::where('id', $order_id)->delete();
                    DB::table('orders')->where('id', $order_id)->delete();
                    DB::table('order_details')->where('order_id', $order_id)->delete();

                    if (isset($response->json()['errros']['message']['err_message'])) {
                        return redirect()->back()->with('error', $response->json()['errros']['message']['err_message']);
                    } else {
                        return redirect()->back()->with('error', 'payment unsuccessfull try again.');
                    }
                    // 
                    //dd($request, $delivery_address, $card_info, $response->json());
                }

                // dd($request, $delivery_address, $card_info, $response->json());
                DB::table('carts')->where('session_id', '=', $session_id)->delete();

                return redirect('/payment-success?order=' . $order_id);
            } else {
                return 'payment failed. something went wrong please try again';
            }
        }
        if ($request->payment_type == 'vpos' && $total > 0) {
            $full_name = $authUser->first_name . ' ' . $authUser->last_name;
            $telephone = $authUser->cell_phone;
            $email = $authUser->email;
            $comment = $request->comment;
            $shipping_amount = $shippingAmount;
            $data = array(
                array(
                    'user_id' => $user_id,
                    'order_total' => $total,
                    'shipping_amount' => $shipping_amount,
                    'full_name' => $full_name,
                    'telephone' => $telephone,
                    'email' => $email,
                    'comments' => $comment,
                ),
            );

            DB::table('vpos')->insert($data);
            $vpos_id = DB::table('vpos')->select('id')->orderBy('id', "DESC")->first()->id;

            $order_date = date("Y-m-d");
            $payment_type = 'vpos';
            $shipping_fee = $shippingAmount;
            $todayDate = Carbon::now();
            $data = array(
                array(
                    'user_id' => $user_id,
                    'payment_type' => $payment_type,
                    'order_total' => $total,
                    'shipping_fee' => $shipping_fee,
                    'order_date' => $order_date,
                ),
            );

            DB::table('orders')->insert($data);
            $order_id = DB::table('orders')->select('id')->orderBy('id', "DESC")->first()->id;

            foreach ($userCart as $cart) {
                $bid_info = DB::table('all_bids')->where('product_id', $cart->product_id)->orderBy('id', "DESC")->first();
                if (isset($bid_info->quantity)) {
                    $order_details = array(
                        array(
                            'order_id' => $order_id,
                            'vpos_id' => $vpos_id,
                            'user_id' => $user_id,
                            'product_id' => $bid_info->product_id,
                            'bid_price' => $bid_info->bid_price,
                            'quantity' => $bid_info->quantity,
                        ),
                    );
                    DB::table('order_details')->insert($order_details);
                    //$bid_info = DB::table('all_bids')->where('product_id',$cart->product_id)->orderBy('id',"DESC")->delete();
                }
            }
            $data = array(
                array(
                    'user_id' => $user_id,
                    'order_total' => $total,
                    'shipping_amount' => $shipping_amount,
                    'full_name' => $full_name,
                    'telephone' => $authUser->cell_phone,
                    'email' => $email,
                    'comments' => $comment,
                ),
            );
            Mail::to('sumonahmed123@gmail.com')->send(new OrderMail($data));
            Mail::to('bizdev@freeworldimports.com')->send(new OrderMailTwo($data));

            DB::table('carts')->where(['session_id' => $session_id])->delete();
            Session::flash('message', 'Thank You! A Virtual Point of Sale Operator (VPOS) will contact you to complete your order. ');
            return redirect('place-order-vpos');
        } else {

            //Bank Transfer
            $order_date = date("Y-m-d");
            $payment_type = $request->payment_type;
            $shipping_fee = $shippingAmount;
            $todayDate = Carbon::now();
            $InsertData = array(
                array(
                    'user_id' => $user_id,
                    'payment_type' => $payment_type,
                    'order_total' => $total,
                    'shipping_fee' => $shipping_fee,
                    'order_date' => $order_date,
                ),
            );

            DB::table('orders')->insert($InsertData);
            $order_id = DB::table('orders')->select('id')->orderBy('id', "DESC")->first()->id;

            $url = 'https://geniecashbox.com/pol/?cashbox=8002598076&amount=' . $total .
                '&orderid=100' . $order_id .
                '&cellphone=' . $authUser->cell_phone .
                '&email=' . $authUser->email .
                '&firstname=' . $authUser->first_name .
                '&lastname=' . $authUser->last_name .
                '&company=' .
                '&country=' . $authUser->country .
                '&address1=' . $authUser->address1 .
                '&address2=' . $authUser->address2 .
                '&city=' . $authUser->city .
                '&state=' . $authUser->states .
                '&zip=' . $authUser->zip_code .
                '&description=FreeWorldmports transsaction || ' . $todayDate .
                '&expiremin=10' .
                '&ReturnURL=https://geniecashbox.com/pol/result.php';

            foreach ($userCart as $cart) {
                $bid_info = DB::table('all_bids')->where('product_id', $cart->product_id)->orderBy('id', "DESC")->first();
                if (isset($bid_info->quantity)) {
                    $order_details = array(
                        array(
                            'order_id' => $order_id,
                            'vpos_id' => $vpos_id,
                            'user_id' => $user_id,
                            'product_id' => $bid_info->product_id,
                            'bid_price' => $bid_info->bid_price,
                            'quantity' => $bid_info->quantity,
                        ),
                    );
                    DB::table('order_details')->insert($order_details);
                    //$bid_info = DB::table('all_bids')->where('product_id',$cart->product_id)->orderBy('id',"DESC")->delete();
                }
            }

            $data = array(
                array(
                    'user_id' => $user_id,
                    'payment_type' => $payment_type,
                    'order_total' => $total,
                    'shipping_fee' => $shipping_fee,
                    // 'order_date' => $order_date,
                    'email' => $authUser->email,
                    'telephone' => $authUser->cell_phone,
                    'full_name' => $authUser->first_name . ' ' . $authUser->last_name,
                    // 'order_date' => $order_date,
                ),
            );

            Mail::to('sumonahmed123@gmail.com')->send(new OrderMail($data));
            // Mail::to('iazharul351@gmail.com')->send(new OrderMail($data));
            Mail::to('bizdev@freeworldimports.com')->send(new OrderMailTwo($data));
            // Mail::to('shifatnaznin11@gmail.com')->send(new OrderMailTwo($data));

            Session::flash('message', 'Thank You! Please complete payment process.');

            return redirect('place-order')->with('url', $url);
        }

        if ($order_id != 0 || $vpos_id != 0) {
            foreach ($userCart as $cart) {
                $bid_info = DB::table('all_bids')->where('product_id', $cart->product_id)->orderBy('id', "DESC")->first();
                if (isset($bid_info->quantity)) {
                    $order_details = array(
                        array(
                            'order_id' => $order_id,
                            'vpos_id' => $vpos_id,
                            'user_id' => $user_id,
                            'product_id' => $bid_info->product_id,
                            'bid_price' => $bid_info->bid_price,
                            'quantity' => $bid_info->quantity,
                        ),
                    );
                    DB::table('order_details')->insert($order_details);
                }
            }
        }

        DB::table('carts')->where('session_id', '=', $session_id)->delete();


        Mail::to('sumonahmed123@gmail.com')->send(new OrderMail($data));
        // Mail::to('iazharul351@gmail.com')->send(new OrderMail($data));
        Mail::to('bizdev@freeworldimports.com')->send(new OrderMailTwo($data));

        Session::flash('message', 'Thank You, Your order has been placed');
        return redirect('place-order')->with('url', $url);
    }

    public function epay_customer_order_payment($card_info)
    {
        $response = Http::post('https://epaymaker.com/api/check/purchase', [
            "txnReferenceID" => $card_info->txnReferenceID,
            "number" => $card_info->number,
            "expirationMonth" => $card_info->expirationMonth,
            "expirationYear" => $card_info->expirationYear,
            "securityCode" => $card_info->securityCode,
            "totalAmount" => $card_info->totalAmount,
            "currency" => $card_info->currency,
            "firstName" => $card_info->firstName,
            "lastName" => $card_info->lastName,
            "address1" => $card_info->address1,
            "locality" => $card_info->locality,
            "postalCode" => $card_info->postalCode,
            "country" => $card_info->country,
            "email" => $card_info->email,

            "mode" => $this->mode,
            "merchantId" => $this->merchantId,
            "merchantPassword" => $this->merchantPassword,
            // dd($card_info->number),
        ]);
        // return response()->json($response);
        // dd($response);
        // echo $response;

        return $response;
    }

    public function orderDetails($id)
    {

        $billingInfo = DB::table('payments')
            ->where('payments.id', $id)
            ->join('products', 'payments.p_id', '=', 'products.id')
            ->join('users', 'payments.user_id', '=', 'users.id')
            ->select('payments.*', 'users.*', 'products.product_id', 'products.model')
            ->first();

        //dd($billingInfo);
        return view('admin.pages.order.view-details', compact('billingInfo'));
    }
}
