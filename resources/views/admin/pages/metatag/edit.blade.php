@extends('admin.layouts.master')
@section('title', '|menus')
@section('stylesheet')
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <form method="post" action="{{ route('meta-tag-update', 1) }}" id="add_data" enctype="multipart/form-data">
                @csrf
                {{-- @method('PUT') --}}
                <div class="card">
                    <div class="card-header header-part">
                        <div class="row">
                            <div class="col-md-6 card_header_title">
                                <h3><i class="fa fa-gg-circle"></i> Update Meta tag</h3>
                            </div>
                            <div class="col-md-6 text-right card_header_btn">
                                {{-- <a href="javascript:void(0)" class="btn"><i class="fa fa-reply"
									aria-hidden="true"></i>
								Back</a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (Session::has('success'))
                            <script>
                                swal({
                                    title: "Successfully!",
                                    text: "Updated Information.",
                                    timer: 5000,
                                    icon: "success",
                                });
                            </script>
                        @endif
                        @if (Session::has('error'))
                            <script>
                                swal({
                                    title: "Opps!",
                                    text: "Updated Failed.",
                                    timer: 5000,
                                    icon: "warning",
                                });
                            </script>
                        @endif
                        <input type="hidden" name="id" value="">
                        {{-- <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Meta title</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control " name="title" value="{{ $data->title }}">
                            </div>
                        </div> --}}
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Keywords</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="keywords" value="{{ $data->keywords }}">
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label ">Description</label>
                            <div class="col-sm-8">
                                <textarea name="description" style="resize: none;" id="" class="form-control resize-none">
                                {{ $data->description }}
                            </textarea>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Author</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="author" value="{{ $data->author }}">
                            </div>
                        </div>
                        {{-- <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Google Analytics</label>
                            <div class="col-sm-8">
                                <textarea name="google_analytics" class="form-control" style="resize: none;">
                                {{ $data->google_analytics }}
                            </textarea>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label"> Google site verification</label>
                            <div class="col-sm-8">
                                <textarea name="google_site_verification" class="form-control" style="resize: none;">
                                {{ $data->google_site_verification }}
                            </textarea>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Alexaa Analytics</label>
                            <div class="col-sm-8">
                                <textarea name="alexa_analytics" class="form-control" style="resize: none;">
                                {{ $data->alexa_analytics }}
                            </textarea>
                            </div>
                        </div> --}}
                    </div>

                </div>
                <div class="card-footer header-part text-center">
                    <button type="submit" class="btn btn-info">Update</button>
                </div>
        </div>
        </form>
    </div>


@endsection
@section('scripts')

@endsection
