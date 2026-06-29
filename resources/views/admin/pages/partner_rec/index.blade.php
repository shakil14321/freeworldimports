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
                            <h3><i class="fa fa-gg-circle"></i>Partners Recommendations</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="javascript:void(0)" class="btn" data-toggle="modal" data-target="#bd-example-modal-lg"><i
                                    class="fa fa-plus-circle"></i> Add Recommendations Pruducts</a>

                            <div class="modal fade bd-example-modal-lg" id="bd-example-modal-lg">
                                <form action="{{ route('partnerRecs.store') }}" method="post" id="add_data"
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
                                                                <th>Product Price</th>
                                                                {{-- <th>Product Quantity</th> --}}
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
                                                                        {{ $i }} </td>

                                                                    <td>{{ $sp->p_name }}</td>
                                                                    <td>{{ $sp->Category->cat_name ?? null }}</td>
                                                                    {{-- <td>{{ $sp->Unit->unit ?? null }}</td> --}}
                                                                    <td>{{ $sp->bundle_price }}</td>
                                                                    {{-- <td>{{ $sp->p_quientity }}</td> --}}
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
                                                <button type="submit" class="btn btn-primary modal-delete-btn">Save</button>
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
                                
                                {{-- <th>Category</th> --}}
                                <th>Product Price</th>
                                <th>Product Quantity</th>
                                <th>Status</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; ?>
                            @foreach ($partner_recs as $data)
                                <?php $i++; ?>

                                <tr>
                                    <td> {{ $i }} </td>

                                    <td>{{ $data->p_name }}</td>
                                    
                                    {{-- <td>{{ $data->cat_name ?? null }}</td> --}}
                                    <td>{{ $data->price }}</td>
                                    <td>{{ $data->p_quientity }}</td>
                                    {{-- <td>{{Carbon\Carbon::now()->diffForHumans()}}</td> --}}

                                    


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
                                            <a class="btn btn-danger delete-btn">
                                                <form action="{{ url('/pages/partner_recs_delete', $data->id) }}"
                                                    method="POST">
                                                    @method('DELETE')
                                                    {{ csrf_field() }} <button class="" style=" background: none;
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
                        {{ $partner_recs->links() }}
                    </div>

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
