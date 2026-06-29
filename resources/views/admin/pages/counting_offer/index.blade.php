@extends('admin.layouts.master')
@section('title', '|menus')
@section('content')
    <div class="row">
        <div class="col-md-12">
            @if (Session::has('success'))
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
                            <h3><i class="fa fa-gg-circle"></i>Counting Offer Product</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="javascript:void(0)" class="btn" data-toggle="modal"
                                data-target="#bd-example-modal-lg"><i class="fa fa-plus-circle"></i> Add Counting Offer
                                Pruducts</a>

                            <div class="modal fade bd-example-modal-lg" id="bd-example-modal-lg">
                                <form action="{{ route('countingOfferProduct.store') }}" method="post" id="add_data"
                                    enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header modal-header-color">
                                                <h5 class="modal-title">All Products</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span></button>

                                            </div>
                                            <div class="modal-body text-left">
                                                <div id="printableTable" class="card-body table-responsive">
                                                    <table cellspacing="0" bordercolor="gray" id="allTable"
                                                        class=" table table-bordered custom_table custom_table_btn">
                                                        <thead>
                                                            <tr>
                                                                <th style="">#</th>
                                                                <th>Product Name</th>
                                                                <th>Category</th>
                                                                {{-- <th>Product Unit</th> --}}
                                                                <th>Product Price</th>
                                                                <th>Product Quantity</th>
                                                                <th>Status</th>
                                                                {{-- <th>Manage</th> --}}
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $i = 0; ?>
                                                            @foreach ($product as $sp)
                                                                <?php $i++; ?>

                                                                <tr>
                                                                    <td> <input tabindex="1" type="checkbox"
                                                                            value="{{ $sp->id }}" name="checkbox[]">
                                                                    </td>

                                                                    <td>{{ $sp->p_name }}</td>
                                                                    <td>{{ $sp->Category->cat_name ?? null }}</td>
                                                                    {{-- <td>{{ $sp->Unit->unit ?? null }}</td> --}}
                                                                    <td>{{ $sp->bundle_price }}</td>
                                                                    <td>{{ $sp->p_quientity }}</td>
                                                                    <td>
                                                                        @if ($sp->status == 1)
                                                                            Publish
                                                                        @elseif ($sp->status == 0)
                                                                            Unpublish
                                                                        @elseif ($sp->status == 2)
                                                                            Sold Out
                                                                        @endif
                                                                    </td>

                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    <div id="editor"></div>
                                                    <iframe name="print_frame" width="0" height="0" frameborder="0"
                                                        src="about:blank"></iframe>
                                                </div>

                                            </div>
                                            <div class="modal-footer">

                                                <button type="submit" class="btn btn-secondary modal-close-btn"
                                                    data-dismiss="modal">Close</button>
                                                <button type="submit"
                                                    class="btn btn-primary modal-delete-btn">Save</button>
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
                                <th>Product Name</th>
                                <th>Offer Title</th>
                                <th>Offer Sub Title</th>
                                {{-- <th>Category</th> --}}
                                <th>Product Price</th>
                                <th>Product Quantity</th>
                                <th>Counting Status</th>
                                <th>Status</th>
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; ?>
                            @foreach ($counting_offer_product as $data)
                                <?php $i++; ?>

                                <tr>
                                    <td> {{ $i }} </td>

                                    <td>{{ $data->p_name }}</td>
                                    <td>{{ $data->offer_title ?? null }}</td>
                                    <td>{{ $data->offer_sub_title ?? null }}</td>
                                    {{-- <td>{{ $data->cat_name ?? null }}</td> --}}
                                    <td>{{ $data->price }}</td>
                                    <td>{{ $data->p_quientity }}</td>
                                    {{-- <td>{{Carbon\Carbon::now()->diffForHumans()}}</td> --}}

                                    <td>
                                        @php
                                            $current_time = Carbon\Carbon::now();
                                        @endphp
                                        @if ($data->start == null || $data->end == null)
                                            <b>Not Set</b>
                                        @elseif($current_time > $data->end)
                                            <b>Expired</b>
                                        @elseif($current_time >= $data->start && $current_time <= $data->end)
                                            <b>Running</b>
                                        @else
                                            <b>Coming Soon</b>
                                        @endif
                                    </td>


                                    <td>
                                        @if ($data->status == 1)
                                            Publish
                                        @elseif ($data->status == 0)
                                            Unpublish
                                        @elseif ($data->status == 2)
                                            Sold Out
                                        @endif
                                    </td>

                                    <td>
                                        <div class="btn-group btn-group-sm btn-color-ceate">

                                            {{-- <a href="{{route('product.edit',$data->id)}}" class="btn btn-info view-btn">SET TIME</a> --}}

                                            <a href="javascript:void(0)" class="btn btn-info view-btn" data-toggle="modal"
                                                data-target="#bd-example-modal-lg-set-time{{ $data->id }}">SET
                                                OFFER</a>

                                            <div class="modal fade bd-example-modal-lg"
                                                id="bd-example-modal-lg-set-time{{ $data->id }}">
                                                <form action="{{ route('countingOfferTime.set') }}" method="post"
                                                    id="add_data" enctype="multipart/form-data">
                                                    {{ csrf_field() }}
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header modal-header-color">
                                                                <h5 class="modal-title">Counting Offer Set</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span></button>

                                                            </div>

                                                            <div class="modal-body text-left">
                                                                <div class="form-group row custom_form">
                                                                    <label class="col-sm-3 col-form-label">Offer Title :
                                                                    </label>
                                                                    <div class="col-sm-8">
                                                                        <input type="text" name="offer_title"
                                                                            class="form-control"
                                                                            value="{{ $data->offer_title }}"
                                                                            placeholder="Enter Offer Title" required>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row custom_form">
                                                                    <label class="col-sm-3 col-form-label">Offer Sub Title :
                                                                    </label>
                                                                    <div class="col-sm-8">
                                                                        <input type="text" name="offer_sub_title"
                                                                            class="form-control"
                                                                            value="{{ $data->offer_sub_title }}"
                                                                            placeholder="Enter Offer Title">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group row custom_form">
                                                                    <label class="col-sm-3 col-form-label">Start Time :
                                                                    </label>
                                                                    <div class="col-sm-8">
                                                                        @php
                                                                            $start = $data->start;
                                                                            if ($start != null) {
                                                                                //get the date
                                                                                $start_date = date('Y-m-d', strtotime($start));
                                                                                //get the time
                                                                                $start_time = date('H:i', strtotime($start));
                                                                            }
                                                                        @endphp
                                                                        <input type="date"
                                                                            min="{{ $start_date ?? Carbon\Carbon::now()->format('Y-m-d') }}"
                                                                            value="{{ $start_date ?? null }}"
                                                                            name="start_date">
                                                                        <input type="time"
                                                                            min="{{ Carbon\Carbon::now() }}"
                                                                            value="{{ $start_time ?? null }}"
                                                                            name="start_time">
                                                                    </div>

                                                                </div>
                                                                <div class="form-group row custom_form">
                                                                    <label class="col-sm-3 col-form-label"
                                                                        for="counting-offer">End Time : </label>
                                                                    <div class="col-sm-8">
                                                                        @php
                                                                            $end = $data->end;
                                                                            if ($end != null) {
                                                                                //get the date
                                                                                $end_date = date('Y-m-d', strtotime($end));
                                                                                //get the time
                                                                                $end_time = date('H:i', strtotime($end));
                                                                            }
                                                                        @endphp
                                                                        <input type="date"
                                                                            min="{{ Carbon\Carbon::now()->format('Y-m-d') }}"
                                                                            value="{{ $end_date ?? null }}"
                                                                            name="end_date">
                                                                        <input type="time"
                                                                            min="{{ Carbon\Carbon::now() }}"
                                                                            value="{{ $end_time ?? null }}"
                                                                            name="end_time">
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="id"
                                                                    value="{{ $data->id }}">
                                                            </div>

                                                            <div class="modal-footer">

                                                                <button type="submit"
                                                                    class="btn btn-secondary modal-close-btn"
                                                                    data-dismiss="modal">Close</button>
                                                                <button type="submit"
                                                                    class="btn btn-primary modal-delete-btn">Save</button>
                                                            </div>
                                                        </div>
                                                        <!-- /.modal-content -->

                                                    </div>
                                                </form>
                                                <!-- /.modal-dialog -->
                                            </div>

                                            <a class="btn btn-danger delete-btn">
                                                <form
                                                    action="{{ url('/pages/counting_offer_product_delete', $data->id) }}"
                                                    method="POST">
                                                    @method('DELETE')
                                                    {{ csrf_field() }} <button class=""
                                                        style=" background: none;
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
                    <div style="float: right">
                        {{ $counting_offer_product->links() }}
                    </div>

                    <div id="editor"></div>
                    <iframe name="print_frame" width="0" height="0" frameborder="0"
                        src="about:blank"></iframe>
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
    <script type="text/javascript">
        $(document).ready(function() {

            $(".btn-info").click(function() {
                var html = $(".clone").html();
                $(".increment").after(html);
            });

            $("body").on("click", ".btn-danger", function() {
                $(this).parents(".control-group").remove();
            });

            // Summernote Editor
            // $('#p_description').summernote({
            // 	height: 200,
            // });

            $("#min_quientity, #price").keyup(function() {
                // console.log('ok');
                var minQuientity = $('#min_quientity').val();
                var unitPrice = $('#price').val();
                var bundlePrice = minQuientity * unitPrice
                $('#bundle_price').val(bundlePrice);

            });

        });
    </script>
@endsection
