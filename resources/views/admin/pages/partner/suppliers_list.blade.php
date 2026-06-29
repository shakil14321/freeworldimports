@extends('admin.layouts.master')
@section('title','|menus')
@section('stylesheet')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
@endsection
@section('content')

<div class="row">
    <div class="col-md-12">
        @if (Session::has('success'))
        <div class="alert alert-info">{{ Session::get('success') }}</div>
        @endif
        <div class="card">
            <div class="card-header header-part">
                <div class="row">
                    <div class="col-md-6 card_header_title">
                        <h3><i class="fa fa-gg-circle"></i> Suppliers List</h3>
                    </div>
                    <div class="col-md-6 text-right card_header_btn">


                    </div>
                </div>
            </div>
            <div id="printableTable" class="card-body table-responsive">
                <table cellspacing="0" bordercolor="gray" id="allTable"
                    class=" table table-bordered custom_table custom_table_btn">
                    <thead>
                        <tr>
                            <th> S.N.</th>
                            <th> Type </th>
                            <th> Name </th>
                            <th> Email </th>
                            <th> Phone </th>
                            <th> Country </th>
                            <th> Featured Supplier </th>
                            <th> Status </th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i=0; @endphp

                        @foreach($suppliers as $row)
                            @php $i++; @endphp
                            <tr>
                                <td>{{$i}}</td>
                                <td>{{$row->user_type}}</td>
                                <td><b>{{$row->first_name}} {{$row->last_name}}</b></td>
                                <td>{{$row->email}}</td>
                                <td>{{$row->cell_phone}}</td>
                                <td>{{$row->country}}</td>
                                <td>
                                        <div class="switch">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="featured_supplier"
                                                    data-id="{{ $row->id }}"
                                                    {{ $row->supplier_status == 1 ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </td>
                                <td>Active</td>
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
<script>
        $(document).ready(function() {
            $('input[type="checkbox"]').click(function() {

                var user_id = $(this).data('id');
                var status = $(this).is(':checked');
                // console.log(user_id);
                // console.log(status);
                $.ajax({
                    url: "{{ route('admin.supplier.featured') }}",
                    type: "POST",
                    data: {
                        user_id: user_id,
                        status: status,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        // console.log(data);
                        toastr.success(data.message);
                    }
                });
            });
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
@section('scripts') @endsection
@endsection
