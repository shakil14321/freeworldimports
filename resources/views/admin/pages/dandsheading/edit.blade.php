@extends('admin.layouts.master')
@section('title','|menus')
@section('stylesheet')
@endsection
@section('content')
<div class="row">
	<div class="col-md-12">
		<form method="post" action="{{ route('dealsandsteals_heading.update' )}}" id="" enctype="multipart/form-data">
			@csrf
			{{-- @method('PUT') --}}
			<div class="card">
				<div class="card-header header-part">
					<div class="row">
						<div class="col-md-6 card_header_title">
							<h3><i class="fa fa-gg-circle"></i> Update </h3>
						</div>
						<div class="col-md-6 text-right card_header_btn">
						<a href="{{route('dealsandsteals_heading')}}" class="btn"><i class="fa fa-reply"aria-hidden="true"></i>	Back </a>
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


					
					<div class="form-group row custom_form">
						<label class="col-sm-3 col-form-label">Title</label>
						<div class="col-sm-8">
						    <input type="text" name="name" class="form-control" id="unit" value="{{$data->name}}" required>
					    </div>
					</div>
				
						    <input type="hidden" name="id" class="form-control" value="{{$data->id}}" required>
					    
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
