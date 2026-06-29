@extends('front_end.layouts.master')
@section('title','|Product')
@section('stylesheet')
<style>
    .my-orders-page {
        padding: 28px 0 40px;
        color: #20252b;
    }

    .my-orders-page .card {
        width: 100%;
    }

    .my-orders-page .orders-table {
        min-width: 980px;
        margin-bottom: 0;
    }

    .my-orders-page .orders-table th,
    .my-orders-page .orders-table td {
        padding: 12px 14px;
        vertical-align: middle;
    }

    .my-orders-page .orders-table th {
        background: #f4f7fb;
        color: #0f3966;
        font-weight: 600;
        white-space: nowrap;
    }

    .my-orders-page .modal-dialog {
        width: calc(100vw - 32px) !important;
        max-width: 1200px;
        margin: 24px auto;
    }

    .my-orders-page .modal-content {
        border: 0;
        border-radius: 8px;
        box-shadow: 0 18px 55px rgba(15, 35, 55, 0.24);
        overflow: hidden;
    }

    .my-orders-page .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        border-bottom: 1px solid #e5edf5;
        background: #fff;
    }

    .my-orders-page .modal-title {
        margin: 0;
        color: #20252b;
        font-size: 28px;
        font-weight: 600;
        line-height: 1.2;
        text-align: left !important;
    }

    .my-orders-page .modal-header .close {
        width: 34px;
        height: 34px;
        margin: 0;
        padding: 0;
        border: 1px solid #9aa7b5;
        border-radius: 4px;
        background: #fff;
        color: #1f2933;
        font-size: 24px;
        line-height: 30px;
        opacity: 1;
        text-shadow: none;
    }

    .my-orders-page .modal-body {
        max-height: calc(100vh - 150px);
        padding: 22px;
        overflow-x: hidden;
        overflow-y: auto;
        background: #fff;
    }

    .my-orders-page .modal-body .panel,
    .my-orders-page .modal-body .panel-body {
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .my-orders-page .panel-body > .row:first-of-type {
        display: flex;
        flex-wrap: wrap;
        row-gap: 20px;
        margin-right: -10px;
        margin-bottom: 22px;
        margin-left: -10px;
    }

    .my-orders-page .panel-body > .row:first-of-type > [class*="col-"] {
        padding-right: 10px;
        padding-left: 10px;
    }

    .my-orders-page .panel-body > .row:first-of-type + br {
        display: none;
    }

    .my-orders-page .panel-body > .row:first-of-type h4 {
        margin: 0;
        padding: 13px 16px;
        border: 1px solid #e5edf5;
        border-bottom: 0;
        border-radius: 8px 8px 0 0;
        background: #f5f8fc;
        color: #0f3966;
        font-size: 17px;
        line-height: 1.3;
        text-align: left !important;
    }

    .my-orders-page .order-info-table {
        width: 100%;
        margin: 0;
        border: 1px solid #e5edf5;
        border-radius: 0 0 8px 8px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: auto;
        overflow: hidden;
        background: #fff;
    }

    .my-orders-page .order-info-table th,
    .my-orders-page .order-info-table td {
        padding: 11px 13px !important;
        border: 0 !important;
        border-bottom: 1px solid #edf2f7 !important;
        color: #20252b;
        font-size: 14px;
        line-height: 1.45;
        text-align: left;
        vertical-align: top;
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .my-orders-page .order-info-table th {
        width: 150px;
        background: #f9fbfd;
        color: #103968;
        font-weight: 600;
    }

    .my-orders-page .order-info-table td:nth-child(2) {
        width: 16px;
        padding-right: 0 !important;
        padding-left: 0 !important;
        color: #8090a3;
        text-align: center;
    }

    .my-orders-page .order-info-table tr:last-child th,
    .my-orders-page .order-info-table tr:last-child td {
        border-bottom: 0 !important;
    }

    .my-orders-page .table-responsive {
        margin-top: 0;
        border: 0;
    }

    .my-orders-page .order-details-table {
        min-width: 880px;
        margin-bottom: 0;
        border: 1px solid #e5eaf1;
        border-radius: 6px;
        overflow: hidden;
    }

    .my-orders-page .order-details-table th {
        padding: 12px 14px;
        border-color: #e1e8f0;
        background: #edf3f8;
        color: #0f3966;
        font-weight: 600;
        white-space: nowrap;
    }

    .my-orders-page .order-details-table td {
        padding: 12px 14px;
        border-color: #e8edf3;
        color: #242b33;
        vertical-align: middle;
    }

    .my-orders-page .order-details-table td:nth-child(3),
    .my-orders-page .order-details-table td:nth-child(4) {
        min-width: 220px;
    }

    .my-orders-page .pull-right {
        float: none !important;
        width: 100%;
        max-width: 420px;
        margin: 16px 0 0 auto;
        padding: 12px 14px;
        border: 1px solid #e5edf5;
        border-radius: 8px;
        background: #f8fafc;
    }

    .my-orders-page .pull-right .table {
        margin-bottom: 0;
    }

    .my-orders-page .pull-right .table th,
    .my-orders-page .pull-right .table td {
        padding: 7px 8px !important;
        border: 0 !important;
        color: #1f2933;
        vertical-align: middle;
    }

    .my-orders-page .pull-right .table th {
        color: #0f3966;
        font-weight: 600;
        white-space: nowrap;
    }

    .my-orders-page .pull-right .table td:nth-child(2) {
        width: 14px;
        color: #8090a3;
        text-align: center;
    }

    .my-orders-page .pull-right .table td:last-child {
        font-weight: 600;
        text-align: right;
    }

    .my-orders-page .modal-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
        padding: 16px 0 0;
        border-top: 1px solid #e5edf5;
    }

    .my-orders-page .modal-footer .btn {
        min-width: 96px;
        padding: 8px 18px;
        border-radius: 4px;
    }

    @media (max-width: 767.98px) {
        .my-orders-page {
            padding-top: 18px;
        }

        .my-orders-page .card-header {
            font-size: 18px;
            font-weight: 600;
        }

        .my-orders-page .modal-dialog {
            width: calc(100vw - 16px) !important;
            margin-top: 8px;
            margin-bottom: 8px;
        }

        .my-orders-page .modal-header {
            padding: 14px;
        }

        .my-orders-page .modal-title {
            font-size: 22px;
        }

        .my-orders-page .modal-body {
            max-height: calc(100vh - 96px);
            padding: 14px;
        }

        .my-orders-page .panel-body > .row:first-of-type {
            display: block;
            margin-right: 0;
            margin-bottom: 16px;
            margin-left: 0;
        }

        .my-orders-page .panel-body > .row:first-of-type > [class*="col-"] {
            padding-right: 0;
            padding-left: 0;
            margin-bottom: 14px;
        }

        .my-orders-page .order-info-table th {
            width: 42%;
        }

        .my-orders-page .order-info-table th,
        .my-orders-page .order-info-table td {
            padding: 9px 10px !important;
            font-size: 13px;
        }

        .my-orders-page .order-details-table {
            min-width: 760px;
        }

        .my-orders-page .pull-right {
            max-width: none;
            margin-top: 14px;
        }
    }
</style>
@endsection
@section('content')
    @include('front_end.pages.ourJs')
    <div class="container-fluid px-3 px-lg-5 my-orders-page">
        <div class="col-12">
            <div class="card text-center">
                <div class="card-header">
                    My Orders
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover orders-table">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Payment Type</th>
                            <th>Order Date</th>
                            <th>Order Total</th>
                            <th>Shipping Fee</th>
                            <th>Grand Total</th>
                            <th>Order Status</th>
                            <th>Action</th>
                        </tr>
                        @foreach( $orders as $row )
                            <tr>
                                @php
                                    $orderId = $row->id;
                                    $pre = "";
                                    for($i=1; $i<=5-strlen($orderId); $i++)
                                        $pre .="0";

                                @endphp
                                <td>{{ $row->id+1000 }}</td>
                                <td>{{ $row->first_name." ".$row->last_name }}</td>
                                <td>{{ $row->payment_type }}</td>
                                <td>{{ $row->order_date }}</td>
                                <td>{{ number_format($row->order_total,2) }}</td>
                                <td>{{ number_format($row->shipping_fee,2) }}</td>

                                <td>
                                    @php
                                        $sp = $row->shipping_fee;
                                        $pp = $row->order_total;
                                        $total = $sp+$pp;
                                    @endphp
                                    {{ number_format($total,2) }}
                                </td>
                                <td>
                                    @if($row->status==0)
                                        Pending
                                    @elseif($row->status==1)
                                        Processing
                                    @else
                                        Delivered
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-primary view" data-target="#_{{ $row->id }}" data-toggle="modal" href="#"> View </a>

                                    <!-- Modal -->
                                    <div class="modal fade" id="_{{ $row->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="width: 1200px">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h2 class="modal-title text-center" id="exampleModalLongTitle">Order details</h2>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="panel panel-default">
                                                                <div class="panel-body">
                                                                    @php
                                                                        $id = $row->user_id;
                                                                        $orderId = $row->id;
                                                                        $user = DB::table('users')
                                                                            ->where('id',$id)
                                                                            ->first();
                                                                        $details = DB::table('order_details')
                                                                            ->join('products','order_details.product_id','=','products.id')
                                                                            ->select('order_details.*','products.*')
                                                                            ->where('order_id',$orderId)
                                                                            ->get();
                                                                        $shipping = DB::table('order_details')
                                                                            ->join('delevery__addresses','order_details.user_id','=','delevery__addresses.user_id')
                                                                            ->select('order_details.user_id','delevery__addresses.*')
                                                                            ->where('delevery__addresses.user_id',$id)
                                                                            ->first();

                                                                    @endphp
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <h4 class="text-center"><strong>Billing Info</strong></h4>
                                                                            <table class="table2 order-info-table" >
                                                                                <tr>
                                                                                    <th style="border: 0;">Billing Name</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $user->first_name." ".$user->last_name }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Email</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $user->email }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Billing Address</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $user->address }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Billing City</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $user->city }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Billing State</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $user->states }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Zip Code</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $user->zip_code }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Phone Number</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $user->cell_phone }}</td>
                                                                                </tr>

                                                                            </table>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <h4 class="text-center"><strong>Shipping Info</strong></h4>
                                                                            <table class="table2 order-info-table" >
                                                                                <tr>
                                                                                    <th style="border: 0;">Shipping Name</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $shipping->first_name }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Shipping Email</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $shipping->user_email }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Shipping Address</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $shipping->address }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Shipping City</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $shipping->city }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Shipping State</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $shipping->states }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Zip Code</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $shipping->zip_code }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th style="border: 0;">Phone Number</th>
                                                                                    <td style="border: 0;">:</td>
                                                                                    <td style="border: 0;">{{ $shipping->cell_phone }}</td>
                                                                                </tr>

                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <br>
                                                                    <div class="table-responsive">
                                                                    <table class="table table-bordered order-details-table">
                                                                        <tr>
                                                                            <th>Order ID</th>
                                                                            <th>Product ID</th>
                                                                            <th>Product Name</th>
                                                                            <th>Model</th>
                                                                            <th>Order Unit</th>
                                                                            <th>Unit Price</th>
                                                                            <th>Total Price</th>
                                                                        </tr>
                                                                        @foreach($details as $detail)
                                                                            <tr>
                                                                                <td>{{ $detail->order_id+1000 }}</td>
                                                                                <td>{{ $detail->product_id }}</td>
                                                                                <td>{{ $detail->p_name }}</td>
                                                                                <td>{{ $detail->model }}</td>
                                                                                <td>{{ $detail->quantity }}</td>
                                                                                <td>{{ number_format($detail->bid_price,2) }}</td>
                                                                                <td>
                                                                                    @php
                                                                                        $qty = $detail->quantity;
                                                                                        $price = $detail->bid_price;
                                                                                        $total = $price*$qty;
                                                                                    @endphp
                                                                                    {{ number_format($total,2) }}
                                                                                </td>
                                                                            </tr>

                                                                        @endforeach
                                                                    </table>
                                                                </div>
                                                                <div class="pull-right">
                                                                    <table class="table">
                                                                        <tr>
                                                                            <th style="border: 0;">Total Bidding Amount</th>
                                                                            <td style="border: 0;">:</td>
                                                                            <td style="border: 0;">{{ number_format($row->order_total,2) }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th style="border: 0;">Shipping Charge</th>
                                                                            <td style="border: 0;">:</td>
                                                                            <td style="border: 0;">{{ number_format($row->shipping_fee,2) }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th style="border: 0;">Net Amounts</th>
                                                                            <td style="border: 0;">:</td>
                                                                            <td style="border: 0;">
                                                                                @php
                                                                                    $sf= $row->shipping_fee;
                                                                                    $ot= $row->order_total;
                                                                                  $grand_total = $sf+$ot;

                                                                                @endphp
                                                                                {{ number_format($grand_total,2) }}
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </table>
                </div>

            </div>
        </div>
        <br>
    </div>


@endsection
