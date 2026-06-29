@extends('admin.layouts.master')
@section('title','|menus')
@section('stylesheet')
@endsection
@section('content')
<div class="row">
	<div class="col-md-12">
		<form method="POST" action="{{route('feature_update',$data->id)}}" id="add_data" enctype="multipart/form-data">
			@csrf
                        @method('POST')
			<div class="card">
				<div class="card-header header-part">
					<div class="row">
						<div class="col-md-6 card_header_title">
							<h3><i class="fa fa-gg-circle"></i> Update Feature</h3>
						</div>
						<div class="col-md-6 text-right card_header_btn">
						<a href="{{route('feature')}}" class="btn"><i class="fa fa-reply"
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


					{{-- <input type="hidden" name="id" value="{{$data->id}}"> --}}
					<div class="form-group row custom_form">
						<label class="col-sm-3 col-form-label">Feature Name </label>
						<div class="col-sm-8">
						    <input type="text" name="feature_title" class="form-control" id="feature_title" value="{{ $data->feature_title }}" required>
					    </div>
					</div>
                    <div class="form-group row custom_form">
						<label class="col-sm-3 col-form-label">Feature url</label>
						<div class="col-sm-8">
						    <input type="text" name="feature_url" class="form-control" id="feature_url" value="{{ $data->feature_url }}" required>
					    </div>
					</div>
                    <div class="form-group row custom_form">
						<label class="col-sm-3 col-form-label">Feature Image</label>

						<div class="col-sm-4">
						    <input type="file" name="feature_image" class="form-control"    value="{{ $data->feature_image }}" >
					    </div>
                        <div class="col-sm-4">
                            <img src="{{ (!empty($data->feature_image))? '/images/Feature/'.$data->feature_image:'/images/no.jpg'}}" style="height: 100px;width: 120px;" alt="">
                        </div>
					</div>
					<div class="form-group row custom_form">
						<label class="col-sm-3 col-form-label"></label>
						<div class="col-sm-8">
							<select name="status" id="status" class="form-control">
								<option value="{{$data->status}}">
									@if($data->status==0)
									{{"Unpulish"}}
									@else
									{{"Publish"}}
									@endif
								</option>
								<option>----------------</option>
								<option value="0">Unpublish</option>
								<option value="1">Publish</option>
							</select>
						</div>
					</div>

				</div>

			</div>
			<div class="card-footer header-part text-center">
				<button type="submit" class="btn btn-info">Update</button>
			</div>
	</div>
	</form>
</div> -

@endsection
@section('scripts')

@endsection
