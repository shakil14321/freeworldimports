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
                            <h3><i class="fa fa-gg-circle"></i>Counting Offer Product Bid List</h3>
                        </div>
                    </div>
                </div>
                <div id="printableTable" class="card-body table-responsive">
                    <table cellspacing="0" bordercolor="gray" id="allTable"
                        class=" table table-bordered custom_table custom_table_btn">
                        <thead>
                            <tr>
                                <th style="">#</th>
                                <th>User Name</th>
                                <th>User Phone</th>
                                <th>User Email</th>
                                <th>Product Name</th>
                                <th>Product Price</th>
                                <th>Bid Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; ?>
                            @foreach ($biddingList as $data)
                                <?php $i++; ?>

                                <tr>
                                    <td> {{ $i }} </td>
                                    <td> {{ $data->user->first_name }} {{ $data->user->last_name }} </td>
                                    <td> {{ $data->user->cell_phone }} </td>
                                    <td> {{ $data->user->email }} </td>
                                    <td> {{ $data->product->p_name }} </td>
                                    <td> {{ $data->product->bundle_price }} </td>
                                    <td> {{ $data->bid_price }} </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>
                    <div style="float: right">
                        {{ $biddingList->links() }}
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
