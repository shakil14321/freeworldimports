@extends('admin.layouts.master')
@section('title', '|Blog')
@section('stylesheet')
    <style>

    </style>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            @if (Session::has('success'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>Added Successfully</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if (Session::has('success-u'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>Update Successfully</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if (Session::has('success-two'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Delete Successfully</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if (Session::has('error'))
                <div class="alert alert-danger">{{ Session::get('error') }}</div>
            @endif
            <div class="card">
                <div class="card-header header-part">
                    <div class="row">
                        <div class="col-md-6 card_header_title">
                            <h3><i class="fa fa-gg-circle"></i> Featured Supplier Product</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="javascript:void(0)" class="btn" data-toggle="modal" data-target="#bd-example-modal-lg"><i
                                    class="fa fa-plus-circle"></i> Add Featured Supplier product</a>
                            <div class="modal fade bd-example-modal-lg" id="bd-example-modal-lg">
                                <form action="{{ route('featured-supplier-products.store') }}" method="post"
                                    id="add_data" enctype="multipart/form-data" name="ddadd_data">
                                    @csrf
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header modal-header-color">
                                                <h5 class="modal-title">Featured Supplier Product</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span></button>


                                            </div>
                                            <div class="modal-body text-left">

                                                <div class="form-group">
                                                    <label for="">Select Supplier</label>
                                                    <select class="js-example-basic-single form-control" name="supplier_id"
                                                        style="border: 1px solid rgba(0, 0, 0, 0.281);
                                                            border-radius: 3px;"
                                                        required>
                                                        <option value=""> -- Select Supplier -- </option>
                                                        @foreach ($suppliers as $supplier)
                                                            <option value="{{ $supplier->id }}">
                                                                {{ $supplier->first_name }}</option>
                                                        @endforeach

                                                    </select>
                                                </div>
                                                <div class="product">
                                                    <h5 class="text-bg-primary">Select Product</h5>
                                                    <div id="printableTable" class="card-body table-responsive">
                                                        <table cellspacing="0" bordercolor="gray" id="ddallTable"
                                                            class=" table table-bordered custom_table custom_table_btn"
                                                            style="width:100%">
                                                            <thead>
                                                                <tr style="width: 100%">
                                                                    <th style="5%">#</th>
                                                                    <th style="width:30%">image</th>
                                                                    <th style="width:30%">Product Name</th>
                                                                    <th style="width:10%">Brand</th>
                                                                    <th style="width:20%">Product Price</th>
                                                                    {{-- <th style="width:20%">Creator</th> --}}
                                                                </tr>
                                                            </thead>
                                                            <br>
                                                            <tbody>

                                                                @foreach ($products as $product)
                                                                    @php
                                                                        $brands = DB::table('brands')
                                                                            ->where('id', $product->brand)
                                                                            ->select('brand')
                                                                            ->first();
                                                                        
                                                                        $val = $product->image;
                                                                        $v = json_decode($val);
                                                                    @endphp
                                                                    <tr>
                                                                        <td> <input tabindex="1" type="checkbox"
                                                                                value="{{ $product->id }}"
                                                                                name="checkbox[]">
                                                                        </td>
                                                                        <td><img src="{{ asset('images/product') }}/{{ $v['0'] }}"
                                                                                width="50"height="50"></td>

                                                                        <td>{{ $product->p_name }}</td>

                                                                        @if ($brands)
                                                                            <td>{{ $brands->brand }}</td>
                                                                        @else
                                                                            <td>N/A</td>
                                                                        @endif

                                                                        <td>{{ $product->bundle_price }}</td>
                                                                        {{-- <td>{{ $product->first_name . ' ' . $product->last_name }}
                                                                        </td> --}}

                                                                    </tr>
                                                                @endforeach


                                                            </tbody>
                                                        </table>
                                                        <div id="editor"></div>
                                                        <iframe name="print_frame" width="0" height="0"
                                                            frameborder="0" src="about:blank"></iframe>
                                                    </div>
                                                </div>


                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-secondary modal-close-btn"
                                                    data-dismiss="modal">Close</button>
                                                <button type="submit" id="submit_id"
                                                    class="btn btn-primary modal-delete-btn">Save
                                                    changes</button>
                                            </div>

                                        </div>
                                        <!-- /.modal-content -->
                                    </div>
                                </form>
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
                                <th>Supplier logo </th>
                                <th>Supplier Name</th>
                                <th>Product</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $k = 0;
                                $p = DB::table('fetured_supplier_product')
                                    ->orderBy('id', 'DESC')
                                    ->get();
                            @endphp
                            @foreach ($p as $item)
                                @php
                                    $k++;
                                    $user = DB::table('users')
                                        ->where('id', $item->supplier_id)
                                        ->first();
                                    $pro = $item->fs_product;
                                    $pro1 = json_decode($pro);
                                @endphp
                                @if($user)
                                    <tr>
                                        <td>{{ $k }}</td>
                                        <td><img src="{{ asset('images/supplier') }}/{{ $user->supplier_logo }}"
                                                width="50" height="50">
                                        </td>
                                        <td>{{ $user->first_name . ' ' . $user->last_name }}</td>
    
                                        <td>
                                            @if (isset($pro1))
                                                <?php
                                                    $j=1;
                                            for ($x=0; $x < count($pro1) ; $x++) {
                                                ?>
                                                @php
                                                    $product = DB::table('products')
                                                        ->where('id', $pro1[$x])
                                                        ->first();
                                                @endphp
    
                                                <div>{{ $j }}. {{ $product->p_name ?? null }}</div> <br>
                                                @php
                                                    $j++;
                                                @endphp
                                                <?php } ?>
                                            @endif
    
                                        </td>
                                        <td>
                                            <a href="{{ route('featured-supplier-products.edit', $item->id) }}"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            <a href="{{ route('featured-supplier-products.delete', $item->id) }}"
                                                class="btn btn-danger btn-sm">Delete</a>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach

                        </tbody>
                    </table>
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
@section('scripts')

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style media="screen">
        .select2-container .select2-selection--multiple {
            overflow: auto;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            color: black;
        }

        .select2-container--default .select2-results>.select2-results__options {
            max-height: 40vh;
        }
    </style>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
        });
    </script>
    <script>
        $(document).ready(function() {
            var table = $('#ddallTable').DataTable({
                paging: false,
                scrollY: '400px',



            });

            // Handle form submission event
            // $('#add_data').on('submit', function(e) {
            //     var form = this;

            //     // Encode a set of form elements from all pages as an array of names and values
            //     var params = table.$('input').serializeArray();

            //     // Iterate over all form elements
            //     $.each(params, function() {
            //         // If element doesn't exist in DOM
            //         if (!$.contains(document, form[this.name])) {
            //             // Create a hidden element
            //             $(form).append(
            //                 $('<input>')
            //                 .attr('type', 'hidden')
            //                 .attr('name', this.name)
            //                 .val(this.value)
            //             );
            //         }
            //     });
            // });
        });
    </script>


@endsection
@endsection
