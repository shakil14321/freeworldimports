@extends('front_end.layouts.master')
@section('title','| My Profile')
@section('stylesheet')
    <style>
        .profile-page {
            padding: 32px 0 52px;
            color: #1f2933;
            background: #f6f8fb;
        }

        .profile-page .profile-shell {
            max-width: 1040px;
            margin: 0 auto;
        }

        .profile-page .profile-card {
            overflow: hidden;
            border: 1px solid #e3ebf4;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 14px 35px rgba(16, 42, 67, 0.08);
        }

        .profile-page .profile-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            padding: 28px 30px;
            background: linear-gradient(135deg, #0f3b68 0%, #176a8f 100%);
            color: #fff;
        }

        .profile-page .profile-identity {
            display: flex;
            align-items: center;
            min-width: 0;
            gap: 18px;
        }

        .profile-page .profile-avatar {
            display: flex;
            flex: 0 0 74px;
            width: 74px;
            height: 74px;
            align-items: center;
            justify-content: center;
            border: 3px solid rgba(255, 255, 255, 0.55);
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            font-size: 28px;
            font-weight: 700;
            line-height: 1;
            text-transform: uppercase;
        }

        .profile-page .profile-title {
            min-width: 0;
        }

        .profile-page .profile-title span {
            display: block;
            margin-bottom: 5px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .profile-page .profile-title h2 {
            margin: 0 0 6px;
            color: #fff;
            font-size: 30px;
            font-weight: 700;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .profile-page .profile-title p {
            margin: 0;
            color: rgba(255, 255, 255, 0.86);
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .profile-page .profile-actions {
            display: flex;
            flex: 0 0 auto;
            gap: 10px;
        }

        .profile-page .profile-actions .btn {
            border-radius: 4px;
            padding: 9px 16px;
            font-weight: 600;
            white-space: nowrap;
        }

        .profile-page .profile-actions .btn-light-profile {
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: #fff;
            color: #103968;
        }

        .profile-page .profile-actions .btn-outline-profile {
            border: 1px solid rgba(255, 255, 255, 0.55);
            background: transparent;
            color: #fff;
        }

        .profile-page .profile-body {
            padding: 28px 30px 30px;
        }

        .profile-page .alert {
            margin-bottom: 18px;
            border-radius: 6px;
            text-align: left;
        }

        .profile-page .profile-section-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .profile-page .profile-section {
            border: 1px solid #e5edf5;
            border-radius: 8px;
            background: #fff;
        }

        .profile-page .profile-section.profile-section-wide {
            grid-column: 1 / -1;
        }

        .profile-page .profile-section-title {
            margin: 0;
            padding: 15px 18px;
            border-bottom: 1px solid #e5edf5;
            background: #f5f8fc;
            color: #103968;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.25;
        }

        .profile-page .profile-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0;
        }

        .profile-page .profile-section:not(.profile-section-wide) .profile-fields {
            grid-template-columns: 1fr;
        }

        .profile-page .profile-field {
            min-width: 0;
            padding: 15px 18px;
            border-bottom: 1px solid #edf2f7;
        }

        .profile-page .profile-field:nth-last-child(-n+2) {
            border-bottom: 0;
        }

        .profile-page .profile-section:not(.profile-section-wide) .profile-field:last-child {
            border-bottom: 0;
        }

        .profile-page .profile-field-label {
            display: block;
            margin-bottom: 5px;
            color: #65758a;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        .profile-page .profile-field-value {
            display: block;
            color: #1f2933;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .profile-page .profile-field-value.is-empty {
            color: #94a3b8;
            font-weight: 500;
        }

        .profile-page .profile-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid #e5edf5;
        }

        .profile-page .profile-footer .btn {
            min-width: 132px;
            padding: 10px 18px;
            border-radius: 4px;
            font-weight: 600;
        }

        @media (max-width: 991.98px) {
            .profile-page .profile-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .profile-page .profile-actions {
                width: 100%;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 767.98px) {
            .profile-page {
                padding: 20px 0 36px;
            }

            .profile-page .profile-header,
            .profile-page .profile-body {
                padding: 20px 16px;
            }

            .profile-page .profile-identity {
                align-items: flex-start;
                gap: 14px;
            }

            .profile-page .profile-avatar {
                flex-basis: 58px;
                width: 58px;
                height: 58px;
                font-size: 22px;
            }

            .profile-page .profile-title h2 {
                font-size: 24px;
            }

            .profile-page .profile-actions .btn {
                flex: 1 1 150px;
                text-align: center;
            }

            .profile-page .profile-section-grid,
            .profile-page .profile-fields {
                grid-template-columns: 1fr;
            }

            .profile-page .profile-field:nth-last-child(-n+2) {
                border-bottom: 1px solid #edf2f7;
            }

            .profile-page .profile-field:last-child {
                border-bottom: 0;
            }

            .profile-page .profile-footer {
                display: block;
            }

            .profile-page .profile-footer .btn {
                width: 100%;
            }
        }
    </style>
@endsection
@section('content')
    @include('front_end.pages.ourJs')
    @php
        $fullName = trim(($details->first_name ?? '').' '.($details->last_name ?? '')) ?: 'Customer';
        $initials = strtoupper(substr($details->first_name ?? '', 0, 1).substr($details->last_name ?? '', 0, 1)) ?: strtoupper(substr($fullName, 0, 1));
        $profileFields = [
            'Personal Information' => [
                'First Name' => $details->first_name,
                'Last Name' => $details->last_name,
                'Date of Birth' => $details->dop,
            ],
            'Contact Information' => [
                'Email' => $details->email,
                'Cell Phone' => $details->cell_phone,
                'Alternate Phone' => $details->home_phone,
            ],
            'Address Information' => [
                'Address' => $details->address,
                'City' => $details->city,
                'State' => $details->states,
                'Zip Code' => $details->zip_code,
            ],
        ];
    @endphp

    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('frontMain') }}">Main</a>
                <span>Profile</span>
            </div>
        </div>
    </div>

    <div class="profile-page">
        <div class="container">
            <div class="profile-shell">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-identity">
                            <div class="profile-avatar">{{ $initials }}</div>
                            <div class="profile-title">
                                <span>My Profile</span>
                                <h2>{{ $fullName }}</h2>
                                <p>{{ $details->email ?: 'No email added' }}</p>
                            </div>
                        </div>
                        <div class="profile-actions">
                            <a class="btn btn-light-profile" href="{{ route('update-profile') }}">Edit Profile</a>
                            <a class="btn btn-outline-profile" href="{{ route('my-order') }}">My Orders</a>
                        </div>
                    </div>

                    <div class="profile-body">
                        <div class="profile-section-grid">
                            @foreach($profileFields as $sectionTitle => $fields)
                                <div class="profile-section {{ $sectionTitle === 'Address Information' ? 'profile-section-wide' : '' }}">
                                    <h3 class="profile-section-title">{{ $sectionTitle }}</h3>
                                    <div class="profile-fields">
                                        @foreach($fields as $label => $value)
                                            @php
                                                $displayValue = trim((string) $value);
                                            @endphp
                                            <div class="profile-field">
                                                <span class="profile-field-label">{{ $label }}</span>
                                                <span class="profile-field-value {{ $displayValue === '' ? 'is-empty' : '' }}">
                                                    {{ $displayValue !== '' ? $displayValue : 'Not provided' }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="profile-footer">
                            <a class="btn btn-primary" href="{{ route('update-profile') }}">Edit Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
