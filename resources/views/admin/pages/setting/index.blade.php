@extends('admin.layouts.master')
@section('title','|menus')
@section('stylesheet')
@endsection
@section('content')
<div class="row">
	<div class="col-md-12">
		@if(Session::has('success'))

		<div class="alert alert-success alert-dismissible">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			<h4><i class="icon fa fa-check"></i> Alert!</h4>
			{{ Session::get('success') }}
		</div>

		@endif
		<div class="card">
			<div class="card-header header-part">
				<div class="row">
					<div class="col-md-6 card_header_title">
						<h3><i class="fa fa-gg-circle"></i> All Site Settings</h3>
					</div>
					{{-- <div class="col-md-6 text-right card_header_btn">
						<a href="javascript:void(0)" class="btn" data-toggle="modal" data-target="#bd-example-modal-lg"></a>

						<div class="modal fade bd-example-modal-lg" id="bd-example-modal-lg">

							<!-- /.modal-dialog -->
						</div>
					</div> --}}
				</div>
			</div>
			<div id="printableTable" class="card-body table-responsive">
				<table cellspacing="0" bordercolor="gray" id="allTable"
					class=" table table-bordered custom_table custom_table_btn ">
					<thead>
						<tr>

							<th>Company Name</th>
							<th>Logo</th>
							<th>Favicon</th>
							<th>Address</th>
							<th>Phone</th>
							<th>Email</th>
							<th>Location</th>
							<th>Manage</th>
						</tr>
					</thead>
					<tbody>

                        @foreach ($setting as  $data)
						<tr>

                            {{-- <td>{{ $data->id }}</td> --}}
							<td>{{ $data->name }}</td>
							<td><img src="{{ (!empty($data->logo))? '/images/setting/'.$data->logo:'/images/no.jpg'}}" style="height: 70px;width:70px;"></td>
							<td><img src="{{ (!empty($data->favicon))? '/images/setting/'.$data->favicon:'/images/no.jpg'}}" style="height: 70px;width:70px;"></td>
							<td>{{ $data->address }}</td>
							<td>{{ $data->phone }}</td>
							<td>{{ $data->email }}</td>
							<td>{{ $data->location }}</td>

							<td>
								<div class="btn-group btn-group-sm btn-color-ceate">

									<a href="{{route('setting.edit',$data->id)}}"
										class="btn btn-info view-btn" >Edit</a>
										{{-- <a href="javascript:void(0)" class="btn btn-success">View</a>
										<a href="javascript:void(0)" class="btn btn-danger">Delete</a>
										<a href="javascript:void(0)" class="btn btn-warning">Publish</a>
										<a href="javascript:void(0)" class="btn btn-primary">Unpublish</a> --}}
								</div>
							</td>
						</tr>
                        @endforeach


					</tbody>
				</table>
				<div id="editor"></div>
				<iframe name="print_frame" width="0" height="0" frameborder="0" src="about:blank"></iframe>
			</div>
			<div class="card-footer header-part">
				<button onclick="generatePDF()" class="btn btn-sm btn-danger">PDF</button>
				<button onclick="$('table').tblToExcel();" class="btn btn-sm btn-success">EXCEL</button>
				<button id="csv" class="btn btn-sm btn-info">CSV</button>
				<button id="json" class="btn btn-sm btn-warning">JSON</button>
				<button onclick="printDiv()" class="btn btn-sm btn-primary">PRINT</button>
			</div>
		</div>
	</div>
</div>
@section('scripts')
@endsection
@endsection
