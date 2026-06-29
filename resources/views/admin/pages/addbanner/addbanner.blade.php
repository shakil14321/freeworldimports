@extends('admin.layouts.master')
@section('title','|menus')
@section('stylesheet')
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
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

    @if(Session::has('danger'))

        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h4><i class="icon fa fa-check"></i> Alert!</h4>
            {{ Session::get('danger') }}
        </div>

    @endif
		<div class="card">
			<div class="card-header header-part">
				<div class="row">
					<div class="col-md-6 card_header_title">
                        <h3><i class="fa fa-gg-circle"></i> All Add Banners   <span class="badge badge-info">{{$addBanners->count()}}</span> </h3>

					</div>
					<div class="col-md-6 text-right card_header_btn">
						<a href="javascript:void(0)" class="btn" data-toggle="modal" data-target="#addbanner-example-modal-lg"><i
								class="fa fa-plus-circle"></i> create
							Add</a>

						<div class="modal fade addbanner-example-modal-lg" id="addbanner-example-modal-lg">
                            <form action="{{route('store.add')}}" method="post" id="add_data" enctype="multipart/form-data">
                                @csrf
								<div class="modal-dialog modal-lg">
									<div class="modal-content">
										<div class="modal-header modal-header-color">
											<h5 class="modal-title">Add Banner</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span></button>

										</div>
										<div class="modal-body text-left">

                                            <div class="form-group">
                                                <label for="">Add Banner Image</label>
                                                <input type="file" name="addbanner_image" class="form-control" id="image" required>
                                            </div>

                                             <div class="form-group">
                                                <label for=url"">Url</label>
                                                <input type="text" name="url" class="form-control" id="url" required>
                                            </div>

                                        	<div class="form-group">
                        						<label class="col-form-label">Page Add</label>
                    							<select name="type" id="type" class="form-control" required>
                    							    <option disabled selected>Select Page</option>
                    								<option value="home">Home</option>
                    								<option value="about">About Us</option>
                    								<option value="products">Products</option>
                    								<option value="product_details">Product Details</option>
                    								<option value="faq">FAQ</option>
                    								<option value="partners">Partners</option>
                    								<option value="about">About Us</option>
                    								<option value="auction_deals">Auction Deals</option>
                    								<option value="non_auction_deals">Non Auction Deals</option>
                    								<option value="big_sale_discount">Big Sale Discount</option>
                    								<option value="contact">Contact</option>
                    								<option value="logout">Logout</option>
                    							</select>
                        					</div>
                                            <div class="form-group">
                        						<label class="col-form-label">Add Position</label>
                    							<select name="size" id="size" class="form-control" required>
                    							    <option disabled selected>Select Position</option>
                    								<option value="main">Large Banner </option>
                    								<option value="side">Side Bander </option>
													<option value="h_blog"> home page Blog </option>
                    								<option value="small">Small Banner</option>
                    							</select>
                        					</div>

                        					<div class="form-group">
                        						<label class="col-form-label">Target Page</label>
                    							<select name="target" id="target" class="form-control" required>
                    							     <option>Select target/self</option>
                    							     <option value="_self">This Window
                    								</option>
                    								<option value="_blank">New Window
                    								</option>

                    							</select>
                        					</div>

                        					<div class="form-group">
                        						<label class="col-form-label">Status</label>
                    							<select name="status" id="status" class="form-control">
                    								<option value="1">Publish
                    								</option>
                    								<option value="0">Unpublish
                    								</option>
                    							</select>
                        					</div>


										</div>
										<div class="modal-footer">

											<button type="submit" class="btn btn-secondary modal-close-btn"
												data-dismiss="modal">Close</button>
											<button type="submit" class="btn btn-primary modal-delete-btn">Save
												changes</button>
										</div>
									</div>
									<!-- /.modal-content -->

								</div>
							</form>
							<!-- /.modal-dialog -->
						</div>



					</div>
				</div>
			</div>
			<div id="printableTable" class="card-body table-responsive">
				<table cellspacing="0" bordercolor="gray" id="allTable"
					class=" table table-bordered custom_table custom_table_btn">
					<thead>
						<tr>

                            <th style="">#</th>
                            <th>Add Image</th>
                            <th>Page Type</th>
                            <th>url</th>
                             <th>Target Page</th>
                            <th>Status</th>
                            <th>Created At</th>

							<th>Manage</th>
						</tr>
					</thead>
					<tbody>
                        <?php $i=0; ?>
                        @forelse ($addBanners as $addBanner)
                            <?php $i++; ?>
                            <tr>
                                <td>{{ $i }}</td>
                                <td>
                                    <img src="{{URL::to('/')}}/images/add/{{$addBanner->addbanner_image}}" alt="LOGO" style="width: 200px; height: 50px;">
                                </td>
                                <td>
                                    {{ $addBanner->type }}
                                </td>
                                 <td>
                                    {{ \Illuminate\Support\Str::limit($addBanner->add_url,30) }}
                                </td>
                                 <td>
                                     {{ $addBanner->target == '_self' ? 'This Window': 'New Window' }}
                                </td>
                                <td>
                                    @if($addBanner->status == 1)
                                    <span class="badge badge-success">Publish</span>
                                    @else
                                    <span class="badge badge-danger">Unpublish</span>
                                    @endif


                                </td>
                                <td>{{ $addBanner->created_at->diffForHumans() }}</td>



							<td>
								<div class="btn-group btn-group-sm btn-color-ceate">

									<a href="{{ route('edit.add', $addBanner->id) }}" class="btn btn-info view-btn">Edit</a>
									<a class="btn btn-danger delete-btn">
										<form action="{{ route('delete.add', $addBanner->id) }}" method="POST">
											@method('DELETE')
											{{csrf_field()}} <button class="" style="
											background: none;
											border: none;
											color: #ffffff;
											text-align: center;

										">Delete</button>
										</form>
									</a>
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
@endsection
@section('scripts')


@endsection

