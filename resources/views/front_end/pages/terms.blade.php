@extends('front_end.layouts.master')
@section('title','|Terms And Conditions')
@section('stylesheet')
<style>
    .legal-page {
        padding: 30px 0 50px;
    }

    .legal-page .card {
        width: 100%;
    }

    .legal-page .card + .card {
        margin-top: 20px;
    }

    .legal-content {
        width: 100%;
        max-width: 100%;
        overflow-wrap: anywhere;
        word-break: normal;
        line-height: 1.7;
    }

    .legal-content img,
    .legal-content iframe,
    .legal-content video {
        max-width: 100% !important;
        height: auto !important;
    }

    .legal-content table {
        width: 100% !important;
        max-width: 100%;
    }

    @media (max-width: 767.98px) {
        .legal-page {
            padding-top: 18px;
        }

        .legal-page h3 {
            font-size: 22px;
            line-height: 1.3;
        }
    }
</style>
@endsection
@section('content')
<div class="legal-page">
    <div class="container-fluid px-3 px-lg-5">
        @foreach($terms as $data)
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">{{$data->title}}</h3>
                    <div class="card-text legal-content">{!! $data->description !!}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
