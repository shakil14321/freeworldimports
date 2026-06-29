@extends('front_end.layouts.master')
@section('title','|User Registration')
@section('content')

<main class="main">
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('frontMain') }}" rel="nofollow">Main</a>
                <span></span> Pages
                <span></span> Login / Register
            </div>
        </div>
    </div>
    <section class="auth-page login-page-view">
        <div class="container">
            <div class="customer_login">
                <div class="row">
                    <div class="col-lg-3 col-md-3"></div>
                    <!--login area start-->
                    <div class="col-lg-6 col-md-6">
                        <div class="account_form login">
                            @if (Auth::user() != null)
                            <h4 class="login-box-msg" style="padding: 20px;">Log Out Before sign in</h4>
                            @else

                            @if(Session::has('error'))
                                <div class="alert alert-danger alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert"
                                        aria-hidden="true">&times;</button>
                                    <h4><i class="icon fa fa-ban"></i> Alert!</h4>
                                    {!! session('error') !!}
                                </div>
                            @endif
                            <h2 class="py-3">Sign in to start your session</h2>
                            <form method="post" action="{{url('/user-login')}}">
                                {{csrf_field()}}
                                <div class="form-group">
                                    <input type="email" name="email" placeholder="Your Email">
                                </div>
                                <div class="form-group">
                                    <input required="" type="password" name="password" placeholder="Password">
                                </div>
                                <div class="login_footer form-group">
                                    <div class="chek-form">
                                        <div class="custome-checkbox">
                                            <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox1" value="">
                                            <label class="form-check-label" for="exampleCheckbox1"><span>Remember me</span></label>
                                        </div>
                                    </div>
                                    <a href="{{ route('password.request') }}" style="padding: 0px 10px 0px 0px">I forgot my password</a>
                                    <a href="/login-register" class="text-center">Register a new membership</a>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-fill-out btn-block hover-up" name="login">Log in</button>
                                </div>
                            </form>
                            @endif
                        </div>
                        <!--login area start-->


                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


@endsection
