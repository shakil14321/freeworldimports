@extends('front_end.layouts.master')
@section('title', '|Product')
@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontMain') }}">Main</a>
                    <span>Contact us</span>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3058.8551687888175!2d-74.9547577845686!3d39.94462917942278!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c1353bae3eb205%3A0xd31e60a0b11c0e51!2s309+Fellowship+Rd+%23200%2C+Mt+Laurel%2C+NJ+08054%2C+USA!5e0!3m2!1sen!2sbd!4v1543872355896"
                    width="100" height="420" style="border:0" allowfullscreen loading="lazy"></iframe>

            </div>
        </div>

        <div class="container">
            <div class="contact_area py-5">
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        @foreach ($contact as $data)
                            <div class="contact_message content">
                                <div class="contact-info ">
                                    <h3 style="padding: 0px 0px 20px 0px;">{{ $data->title }}</h3>

                                </div>
                                <ul>
                                    <li style="font-size: 18px;line-height:35px;"><i class="fa fa-fax"
                                            aria-hidden="true"></i>
                                        Address : {!! $data->address1 !!}{!! $data->address2 !!} </li>
                                    <li style="font-size: 18px;line-height:35px;"><i class="fa fa-phone"></i>Email: <a
                                            href="#">{{ $data->email1 }} <br>{{ $data->email2 }} </a></li>
                                    <li style="font-size: 18px;line-height:35px;"><i class="fa fa-envelope-o"></i>Phone:
                                        {{ $data->phone1 }} <br>{{ $data->phone2 }}</li>
                                    <li style="font-size: 18px;line-height:35px;"><i class="fa fa-globe"
                                            aria-hidden="true"></i>Website: {{ $data->website1 }}
                                        <br>{{ $data->website2 }}
                                    </li>
                                </ul>
                            </div>
                        @endforeach
                    </div>

                    <div class="col-md-6">

                        <div class="contact-info ">
                            <h3>Send Message</h3>
                        </div>

                        <div class="contact-form mt-5">
                            @if (Session::has('success'))
                                <div class="alert alert-success alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                    {{ Session::get('success') }}
                                </div>
                            @elseif (Session::has('error'))
                                <div class="alert alert-danger alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                    {{ Session::get('error') }}
                                </div>
                            @endif
                        </div>

                        <div class="form-group">
                            <input type="text" id="contact_fullname" class="form-control custom-form-control"
                                name="full_name" placeholder="Full Name * " required>
                        </div>
                        <div class="form-group">
                            <input type="text" id="contact_email" class="form-control custom-form-control" name="email"
                                placeholder="Your Email *" required>
                        </div>
                        <div class="form-group">
                            <select class="form-control" name="country_name" id="country_name">
                                <option value="">Select Country</option>
                                @foreach ($countryList as $item)
                                    <option value="{{ $item->phonecode }}">{{ $item->nicename }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="input-group mb-3">
                            <div class="input-group-prepend ">
                                <span class="input-group-text" style="padding: 11px 11px;" id="basic-addon1">+93</span>
                            </div>
                            <input type="number" class="form-control custom-form-control" name="phone" id="phone"
                                placeholder="Phone Number * " required>
                        </div>

                        <div class="form-group">
                            <textarea class="form-control custom-form-control" id="contact_message" name="message" rows="5" cols="10"
                                placeholder="message" required></textarea>
                        </div>

                        <div class="form-group">
                            <input type="button" id="opt_send" style="background-color:#133663;color:white"
                                value="Send Message">
                        </div>
                         {{-- Email otp check modal --}}
                        <div class="modal fade" id="phone_otp_check_modal" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">We have sent an email to your email box for the email address which you provided. Please  enter the code provided in the sent email to continue.</h5>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <input type="text" id="otp_code_contact" class="form-control custom-form-control"
                                                name="phone_otp_check" placeholder="Enter OTP *" required>
                                            <input type="hidden" id="hide_email_number" value="">

                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-primary"
                                            id="phone_otp_check_btn">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                         {{-- Email otp check modal --}}
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $("#country_name").on("change", "", function(e) {
                var value_type = '+' + $(this).val();
                $('#basic-addon1').html(value_type);
            });
        });
    </script>

@endsection
