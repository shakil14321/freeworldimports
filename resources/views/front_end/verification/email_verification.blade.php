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

    #contact {
        margin-top: 40px;
    }

    #contact .contact-banner h3 {
        margin-bottom: 18px;
        line-height: 1.25;
    }

    .contact-form.mt-5 {
        margin-top: 0 !important;
    }
</style>
@endsection
@section('content')
<div class="page-header breadcrumb-wrap">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('frontMain') }}">Main</a>
            <span>Email</span>
        </div>
    </div>
</div>
<section id="contact">
    <div class="contact-banner">
        <h3 class="text-center">Enter Your Email Address to Begin : </h3>
    </div>

</section>

<div class="container">

    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="contact-form mt-5">

                <form method="post" action="{{ route('email_otp_send') }}">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <input type="email" class="form-control custom-form-control" name="email" placeholder="Email * " required>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-info custom-btn-info" value="Submit" style="background-color: #1b5aa4;color:white;">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')

@endsection
