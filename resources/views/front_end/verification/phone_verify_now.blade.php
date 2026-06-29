@extends('front_end.layouts.master')
@section('title','|Product')
@section('stylesheet')
<link rel="stylesheet" href="{{asset('front_end/css/style.css')}}">
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>
@endsection
@section('content')
    @php
        $data = DB::table('verification')
            ->where('token', $_GET['token'])
            ->first();
    @endphp
<div class="breadcrumbs_area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb_content">
                    <ul>
                        <li><a href="{{ route('frontMain') }}">Main</a></li>
                        <li>Phone</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<section id="contact">
    <div class="contact-banner">
        <div class="text-center">
                <h3 class="p-3">We sent you a verification code</h3>
                <p>We sent a verification code to <strong>{{ $data->phone }}</strong></p>
                <p>Please check your phone for this code.</p>
        </div>
    </div>

</section>

</div>
<div class="container">

    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="contact-form mt-5">

                <form method="post" action="{{ route('phone_otp_submit') }}">
                    {{ csrf_field() }}
                    <input type="hidden" name="token" value="{{ $_GET['token'] }}">
                    <div class="form-group">
                        <input type="number" class="form-control custom-form-control" name="otp" placeholder="Verification Code * " required>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-info custom-btn-info" value="Submit" style="background-color: #1b5aa4;color:white">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')

@endsection
