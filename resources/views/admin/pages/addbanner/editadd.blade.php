@extends('admin.layouts.master')
@section('title','|menus')
@section('stylesheet')
@endsection
@section('content')
<div class="row">
	<div class="col-md-12">
		<form action="{{ route('update.add', $editadd->id) }}" method="post" id="add_data"
			enctype="multipart/form-data">
			@csrf
			@method('PUT')

			<div class="card">
				<div class="card-header header-part">
					<div class="row">
						<div class="col-md-6 card_header_title">
							<h3><i class="fa fa-gg-circle"></i> Update Your Add </h3>
							<!--@if($editadd->id == 1)-->
							<!--     <strong>Product Details page add banner size ( 1500 X 120 )</strong> -->
							<!--    @else -->
							<!--     <strong>Products page add banner size ( 1024 X 99 )</strong> -->
							    
							<!--@endif-->
						</div>
						<div class="col-md-6 text-right card_header_btn">
							<a href="{{ route('addbanner') }}" class="btn"><i class="fa fa-reply"
									aria-hidden="true"></i>
								Back</a>
						</div>
					</div>
				</div>
				<div class="card-body">
                   
				
					<div class="form-group row custom_form">
                        <label class="col-sm-3 col-form-label" for="url">Url</label>
                        <div  class="col-sm-8">
                            <input type="text" name="url" class="form-control" id="url" value={{ $editadd->add_url }}>
                        </div>
                        
                    </div>
                    
                <div class="form-group row custom_form">
						<label class="col-sm-3 col-form-label">Page Add</label>
						<div class="col-sm-8">
						    <select name="type" id="type" class="form-control">
    						    <option>Select Page</option>
    							<option value="home" {{ ($editadd->type === 'home') ? 'selected' : '' }}>Home</option>
    							<option value="about" {{ ($editadd->type === 'about') ? 'selected' : '' }}>About Us</option>
    							<option value="products" {{ ($editadd->type === 'products') ? 'selected' : '' }}>Products</option>
    							<option value="product_details" {{ ($editadd->type === 'product_details') ? 'selected' : '' }}>Product Details</option>
    							<option value="faq" {{ ($editadd->type === 'faq') ? 'selected' : '' }}>FAQ</option>
    							<option value="partners" {{ ($editadd->type === 'partners') ? 'selected' : '' }}>Partners</option>
    							<option value="auction_deals" {{ ($editadd->type === 'auction_deals') ? 'selected' : '' }}>Auction Deals</option>
    							<option value="non_auction_deals" {{ ($editadd->type === 'non_auction_deals') ? 'selected' : '' }}>Non Auction Deals</option>
    							<option value="contact" {{ ($editadd->type === 'contact') ? 'selected' : '' }}>Contact</option>
    							<option value="logout" {{ ($editadd->type === 'logout') ? 'selected' : '' }}>Logout</option>
					    	</select>
						</div>
				</div>
				<div class="form-group row custom_form">
					<label class="col-sm-3 col-form-label">Add Position</label>
					<div class="col-sm-8">
						<select name="size" id="size" class="form-control" required>
							<option disabled selected>Select Position</option>
							<option value="main" {{ ($editadd->size==='main') ? 'selected' : ''}}>Large Banner </option>
							<option value="side" {{ ($editadd->size==='side') ? 'selected' : ''}}>Side Bander </option>
							<option value="h_blog" {{ ($editadd->size==='h_blog') ? 'selected' : ''}}> home page Blog </option>
							<option value="small" {{ ($editadd->size==='small') ? 'selected' : ''}}>Small Banner</option>
						</select>

					</div>
			 </div>

					
					
					<div class="form-group row custom_form">
					    	<label class="col-form-label col-md-3">Target Page</label>
						<div class="col-sm-8">
					    	<div class="form-group">
        						<select name="target" id="target" class="form-control" required>
        						     <option>Select target/self</option>
        						     <option value="_self" {{ ($editadd->target === '_self') ? 'selected' : '' }}>This Window</option>
        							<option value="_target" {{ ($editadd->target === '_blank') ? 'selected' : '' }}>New Window</option>
        							
        						</select>
        					</div>
						</div>
					</div>
					
				
					
					<div class="form-group row custom_form">
						<label class="col-sm-3 col-form-label">Status</label>
						<div class="col-sm-8">
							<select name="status" id="status" class="form-control">
								<option value="1" {{ ($editadd->status == 1) ? 'selected' : '' }}>Publish
								</option>
								<option value="0" {{ ($editadd->status == 0) ? 'selected' : '' }}>Unpublish
								</option>
							</select>
						</div>
					</div>
					
					<div class="form-group row custom_form">
						<label class="col-sm-3 col-form-label">Add Image</label>
						<div class="col-sm-8">
							<input type="file" name="addbanner_image" class="form-control" id="addbanner_image">
                            <td class="mt-2">
                                <img src="{{URL::to('/')}}/images/add/{{$editadd->addbanner_image}}" alt="LOGO" style="width: 250px; height: 60px; margin-top:10px;">
                            </td>
						</div>
					</div>





				</div>
				<div class="card-footer header-part text-center">
					<button type="submit" class="btn btn-info">Update</button>
				</div>
			</div>
		</form>
	</div>
</div>

@endsection
@section('scripts')

@endsection