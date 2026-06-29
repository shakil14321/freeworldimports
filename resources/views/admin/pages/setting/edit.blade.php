@extends('admin.layouts.master')
@section('title','|menus')
@section('stylesheet')
@endsection
@section('content')
<div class="row">
	<div class="col-md-12">
		<form method="POST" action="{{route('setting.update',$data->id)}}" id="add_data" enctype="multipart/form-data">
			@csrf
             @method('PATCH')
			<div class="card">
				<div class="card-header header-part">
					<div class="row">
						<div class="col-md-6 card_header_title">
							<h3><i class="fa fa-gg-circle"></i> Update Setting</h3>
						</div>
						<div class="col-md-6 text-right card_header_btn">
						<a href="{{url('pages/setting')}}" class="btn"><i class="fa fa-reply"
									aria-hidden="true"></i>
								Back</a>
						</div>
					</div>
				</div>
				<div class="card-body">
					@if(Session::has('success'))
					<script>
						swal({
							  title: "Successfully!",
							  text: "Updated Information.",
							  timer: 5000,
							  icon: "success",
						  });

					</script>
					@endif
					@if(Session::has('error'))
					<script>
						swal({
							  title: "Opps!",
							  text: "Updated Failed.",
							  timer: 5000,
							  icon: "warning",
						  });

					</script>
					@endif
                    <div class="modal-body text-left">
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Feature Name </label>
                            <div class="col-sm-8">
                                <input type="text" name="name" class="form-control" id="feature_title" value="{{ $data->name }}" required>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Feature Image</label>

                            <div class="col-sm-4">
                                <input type="file" name="logo" class="form-control"    value="{{ $data->logo }}" >
                            </div>
                            <div class="col-sm-4">
                                <img src="{{ (!empty($data->logo))? '/images/setting/'.$data->logo:'/images/no.jpg'}}" style="height: 100px;width: 120px;" alt="">
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Favicon</label>

                            <div class="col-sm-4">
                                <input type="file" name="favicon" class="form-control"    value="{{ $data->favicon }}" >
                            </div>
                            <div class="col-sm-4">
                                <img src="{{ (!empty($data->favicon))? '/images/setting/'.$data->favicon:'/images/no.jpg'}}" style="height: 100px;width: 120px;" alt="">
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Address</label>
                            <div class="col-sm-8">
                                <textarea name="address" id="my-editor" cols="30" rows="10">
                                    {{ $data->address }}
                                </textarea>
                                <script
								   src="{{asset('admin/assets/js/ckeditor/ckeditor.js')}}">
									</script>
									<script>
										var options = { width: "100%",};
                                              CKEDITOR.replace('my-editor', options);
									</script>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Phone</label>
                            <div class="col-sm-8">
                                <input type="text" name="phone" class="form-control" id="feature_title" value="{{ $data->phone }}" >
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Email</label>
                            <div class="col-sm-8">
                                <input type="email" name="email" class="form-control" id="feature_title" value="{{ $data->email }}" >
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Location</label>
                            <div class="col-sm-8">
                                <input type="text" name="location" class="form-control" id="feature_title" value="{{ $data->location }}" >
                            </div>
                        </div>



                    </div>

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
