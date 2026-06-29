@extends('front_end.layouts.master')
@section('title','| Edit Profile')
@section('stylesheet')
    <style>
        .profile-edit-page {
            padding: 32px 0 52px;
            background: #f6f8fb;
            color: #1f2933;
        }

        .profile-edit-page .profile-edit-shell {
            max-width: 1040px;
            margin: 0 auto;
        }

        .profile-edit-page .profile-edit-card {
            overflow: hidden;
            border: 1px solid #e3ebf4;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 14px 35px rgba(16, 42, 67, 0.08);
        }

        .profile-edit-page .profile-edit-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            padding: 28px 30px;
            background: linear-gradient(135deg, #0f3b68 0%, #176a8f 100%);
            color: #fff;
        }

        .profile-edit-page .profile-edit-heading {
            min-width: 0;
        }

        .profile-edit-page .profile-edit-heading span {
            display: block;
            margin-bottom: 5px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .profile-edit-page .profile-edit-heading h2 {
            margin: 0 0 6px;
            color: #fff;
            font-size: 30px;
            font-weight: 700;
            line-height: 1.2;
        }

        .profile-edit-page .profile-edit-heading p {
            margin: 0;
            color: rgba(255, 255, 255, 0.86);
            font-size: 15px;
        }

        .profile-edit-page .profile-edit-actions {
            display: flex;
            flex: 0 0 auto;
            gap: 10px;
        }

        .profile-edit-page .profile-edit-actions .btn {
            border-radius: 4px;
            padding: 9px 16px;
            font-weight: 600;
            white-space: nowrap;
        }

        .profile-edit-page .btn-light-profile {
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: #fff;
            color: #103968;
        }

        .profile-edit-page .profile-edit-body {
            padding: 28px 30px 30px;
        }

        .profile-edit-page .alert {
            margin-bottom: 18px;
            border-radius: 6px;
            text-align: left;
        }

        .profile-edit-page .form-section {
            margin-bottom: 18px;
            border: 1px solid #e5edf5;
            border-radius: 8px;
            background: #fff;
        }

        .profile-edit-page .form-section-title {
            margin: 0;
            padding: 15px 18px;
            border-bottom: 1px solid #e5edf5;
            background: #f5f8fc;
            color: #103968;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.25;
        }

        .profile-edit-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            padding: 18px;
        }

        .profile-edit-page .form-field {
            min-width: 0;
        }

        .profile-edit-page .form-field.form-field-wide {
            grid-column: 1 / -1;
        }

        .profile-edit-page label {
            display: block;
            margin: 0 0 7px;
            color: #4f6175;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.25;
        }

        .profile-edit-page input,
        .profile-edit-page textarea {
            width: 100%;
            min-height: 44px;
            border: 1px solid #d8e2ee;
            border-radius: 6px;
            background: #fff;
            color: #1f2933;
            font-size: 15px;
            line-height: 1.45;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .profile-edit-page input {
            padding: 10px 12px;
        }

        .profile-edit-page textarea {
            min-height: 112px;
            padding: 11px 12px;
            resize: vertical;
        }

        .profile-edit-page input:focus,
        .profile-edit-page textarea:focus {
            border-color: #176a8f;
            box-shadow: 0 0 0 3px rgba(23, 106, 143, 0.14);
        }

        .profile-edit-page input.is-invalid,
        .profile-edit-page textarea.is-invalid {
            border-color: #d64545;
        }

        .profile-edit-page .invalid-feedback {
            display: block;
            margin-top: 6px;
            color: #c53030;
            font-size: 13px;
            line-height: 1.35;
        }

        .profile-edit-page .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid #e5edf5;
        }

        .profile-edit-page .form-actions .btn,
        .profile-edit-page .form-actions button {
            min-width: 132px;
            padding: 10px 18px;
            border-radius: 4px;
            font-weight: 600;
        }

        .profile-edit-page .form-actions button {
            border: 1px solid #133663;
            background: #133663;
            color: #fff;
        }

        .profile-edit-page .form-actions .btn-cancel {
            border: 1px solid #c9d5e2;
            background: #fff;
            color: #1f2933;
        }

        @media (max-width: 991.98px) {
            .profile-edit-page .profile-edit-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .profile-edit-page .profile-edit-actions {
                width: 100%;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 767.98px) {
            .profile-edit-page {
                padding: 20px 0 36px;
            }

            .profile-edit-page .profile-edit-header,
            .profile-edit-page .profile-edit-body {
                padding: 20px 16px;
            }

            .profile-edit-page .profile-edit-heading h2 {
                font-size: 24px;
            }

            .profile-edit-page .profile-edit-actions .btn {
                flex: 1 1 150px;
                text-align: center;
            }

            .profile-edit-page .form-grid {
                grid-template-columns: 1fr;
                gap: 14px;
                padding: 16px;
            }

            .profile-edit-page .form-actions {
                display: block;
            }

            .profile-edit-page .form-actions .btn,
            .profile-edit-page .form-actions button {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
@endsection
@section('content')
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontMain') }}">Main</a>
                    <a href="{{ route('my-profile') }}">Profile</a>
                    <span>Edit Profile</span>
                </div>
            </div>
        </div>

        <section class="profile-edit-page">
            <div class="container">
                <div class="profile-edit-shell">
                    <div class="profile-edit-card">
                        <div class="profile-edit-header">
                            <div class="profile-edit-heading">
                                <span>Profile Settings</span>
                                <h2>Update Profile</h2>
                                <p>Keep your contact and shipping information current.</p>
                            </div>
                            <div class="profile-edit-actions">
                                <a class="btn btn-light-profile" href="{{ route('my-profile') }}">Back to Profile</a>
                            </div>
                        </div>

                        <div class="profile-edit-body">
                            @if(Session::has('error'))
                                <div class="alert alert-danger alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                    <strong>Alert!</strong> {!! session('error') !!}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('update-profile.update') }}">
                                {{ csrf_field() }}

                                <div class="form-section">
                                    <h3 class="form-section-title">Personal Information</h3>
                                    <div class="form-grid">
                                        <div class="form-field">
                                            <label for="first_name">First Name</label>
                                            <input id="first_name" name="first_name" class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}" value="{{ old('first_name', $details->first_name) }}" placeholder="First Name" type="text">
                                            @if ($errors->has('first_name'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('first_name') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="form-field">
                                            <label for="last_name">Last Name</label>
                                            <input id="last_name" name="last_name" class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}" value="{{ old('last_name', $details->last_name) }}" placeholder="Last Name" type="text">
                                            @if ($errors->has('last_name'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('last_name') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="form-field">
                                            <label for="dop">Date of Birth</label>
                                            <input id="dop" name="dop" class="{{ $errors->has('dop') ? 'is-invalid' : '' }}" value="{{ old('dop', $details->dop) }}" placeholder="Date of Birth" type="date">
                                            @if ($errors->has('dop'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('dop') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="form-section">
                                    <h3 class="form-section-title">Contact Information</h3>
                                    <div class="form-grid">
                                        <div class="form-field">
                                            <label for="home_phone">Alternative Phone</label>
                                            <input id="home_phone" name="home_phone" class="{{ $errors->has('home_phone') ? 'is-invalid' : '' }}" value="{{ old('home_phone', $details->home_phone) }}" placeholder="Alternative Phone" type="tel">
                                            @if ($errors->has('home_phone'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('home_phone') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="form-section">
                                    <h3 class="form-section-title">Address Information</h3>
                                    <div class="form-grid">
                                        <div class="form-field">
                                            <label for="apts">Apt/Suite</label>
                                            <input id="apts" name="apts" class="{{ $errors->has('apts') ? 'is-invalid' : '' }}" value="{{ old('apts', $details->apts) }}" placeholder="Apt/Suite" type="text">
                                            @if ($errors->has('apts'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('apts') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="form-field">
                                            <label for="city">City</label>
                                            <input id="city" name="city" class="{{ $errors->has('city') ? 'is-invalid' : '' }}" value="{{ old('city', $details->city) }}" placeholder="City" type="text">
                                            @if ($errors->has('city'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('city') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="form-field">
                                            <label for="states">State</label>
                                            <input id="states" name="states" class="{{ $errors->has('states') ? 'is-invalid' : '' }}" value="{{ old('states', $details->states) }}" placeholder="State" type="text">
                                            @if ($errors->has('states'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('states') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="form-field">
                                            <label for="zip_code">Zip Code</label>
                                            <input id="zip_code" name="zip_code" class="{{ $errors->has('zip_code') ? 'is-invalid' : '' }}" value="{{ old('zip_code', $details->zip_code) }}" placeholder="Zip Code" type="text">
                                            @if ($errors->has('zip_code'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('zip_code') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="form-field form-field-wide">
                                            <label for="street_address">Street Address</label>
                                            <textarea id="street_address" name="address" class="{{ $errors->has('address') ? 'is-invalid' : '' }}" placeholder="Street Address">{{ old('address', trim($details->address)) }}</textarea>
                                            @if ($errors->has('address'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('address') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <a class="btn btn-cancel" href="{{ route('my-profile') }}">Cancel</a>
                                    <button type="submit">Update Profile</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
