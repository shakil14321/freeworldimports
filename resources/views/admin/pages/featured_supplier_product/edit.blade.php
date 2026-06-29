@extends('admin.layouts.master')
@section('title', '|Blog')
@section('stylesheet')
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
                            <h3><i class="fa fa-gg-circle"></i> Edit Featured Supplier Product</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="{{ route('featured-supplier-products') }}" class="btn btn-sm btn-primary"><i
                                    class="fa fa-list"></i> All Featured Supplier Product</a>

                        </div>
                    </div>
                </div>
                <div class="">
                    <form action="{{ route('featured-supplier-products.update', $feature_supplier->id) }}" method="POST">
                        @csrf
                        <div class="">
                            <div class="text-center">
                                <input type="hidden" name="featured_id" value="{{ $feature_supplier->id }}">
                                <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                                <img src="{{ asset('images/supplier') }}/{{ $supplier->supplier_logo }}"width="50"
                                    height="50">
                                <br>
                                <h5>{{ $supplier->first_name . ' ' . $supplier->last_name }}</h5>
                            </div>
                            <div class="">
                                <div class="product">

                                    <div id="printableTable" class="card-body table-responsive">
                                        <table cellspacing="0" bordercolor="gray" id="ddallTable"
                                            class=" table table-bordered custom_table custom_table_btn">
                                            <thead>
                                                <tr>
                                                    <th style="5%">#</th>
                                                    <th>image</th>
                                                    <th style="width:30%">Product Name</th>
                                                    <th>Brand</th>
                                                    <th>Product Price</th>
                                                    {{-- <th>Creator</th> --}}
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach ($products as $product)
                                                    @php
                                                        $val = $product->image;
                                                        $v = json_decode($val);
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            {{-- @dd($products) --}}
                                                            <input type="checkbox" name="checkbox[]"
                                                                value="{{ $product->id }}" <?php if (in_array($product->id, $check_product)) {
                                                                    echo 'checked';
                                                                } else {
                                                                    echo '';
                                                                } ?>>

                                                        </td>
                                                        <td><img src="{{ asset('images/product') }}/{{ $v['0'] }}"
                                                                width="50"height="50"></td>

                                                        <td>{{ $product->p_name }}</td>
                                                        @php
                                                            $brands = DB::table('brands')
                                                                ->where('id', $product->brand)
                                                                ->select('brand')
                                                                ->first();
                                                            
                                                        @endphp
                                                        @if ($brands)
                                                            <td>{{ $brands->brand }}</td>
                                                        @else
                                                            <td>N/A</td>
                                                        @endif
                                                        <td>{{ $product->bundle_price }}</td>


                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <div id="editor"></div>
                                        <iframe name="print_frame" width="0" height="0" frameborder="0"
                                            src="about:blank"></iframe>
                                    </div>
                                </div>


                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-secondary modal-close-btn"
                                    data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary modal-delete-btn">Save
                                    changes</button>
                            </div>

                        </div>

                    </form>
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
        });
    </script>
@endsection
@endsection
