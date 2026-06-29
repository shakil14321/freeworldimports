@extends('admin.layouts.master')
@section('title', '|Blog')
@section('stylesheet')
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header header-part">
                    <div class="row">
                        <div class="col-md-6 card_header_title">
                            <h3><i class="fa fa-gg-circle"></i> Blog</h3>
                        </div>
                    </div>
                </div>
                <div id="printableTable" class="card-body table-responsive">
                    <table cellspacing="0" bordercolor="gray" id="blogTable"
                        class=" table table-bordered custom_table custom_table_btn">
                        <thead>
                            <tr class="text-center">
                                <th style="">#</th>
                                <th>Blog ID</th>
                                <th>Blog Title</th>
                                <th>Image</th>
                                <th>Add Marketplace News</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->title }}</td>
                                    <td>
                                        <img src="{{ asset('images/blog/' . $data->image) }}" alt=""
                                            style="width: 100px;">
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" data-toggle="toggle" class="add_marketplace_news"
                                            {{ $data->marketplace_news == 1 ? 'checked' : '' }} data-on="Active"
                                            data-off="Inactive" data-onstyle="info" data-offstyle="danger"
                                            data-id="{{ $data->id }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- <div class="float-right">
                        {{ $blogs->links() }}
                    </div> --}}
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
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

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

            //#allTable
            $('#blogTable').DataTable({
                // "paging": false,
            });
        });
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
        });
    </script>
    <script>
        $('.add_marketplace_news').change(function() {
            var id = $(this).data('id');
            var status = $(this).prop('checked') == true ? 1 : 0;
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '{{ route('marketplaceNewsChange') }}',
                data: {
                    '_token': '{{ csrf_token() }}',
                    'status': status,
                    'id': id,
                },
                success: function(data) {
                    toastr.success(data.message);

                }
            });
        });
    </script>
@endsection
@endsection
