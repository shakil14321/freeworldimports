@extends('admin.layouts.master')
@section('title', '|Reviews')
@section('stylesheet')
@endsection
@section('content')
    <div class="row">
        @php
            $prefix = Request::route()->getPrefix();
        @endphp
        <div class="col-md-12">
            <div class="card">
                <div class="card-header header-part">
                    <div class="row">
                        <div class="col-md-10 card_header_title">
                            <h3><i class="fa fa-gg-circle"></i> All Reviews </h3>
                        </div>
                        <div class="col-md-2 d-flex">
                            <button type="button" class="btn btn-danger btn-sm deleteAll" data-toggle="modal"
                                data-target="#deleteAllModal">
                                Delete Selected
                            </button>
                        </div>
                    </div>
                </div>
                <div id="printableTable" class="card-body table-responsive">
                    <table cellspacing="0" bordercolor="gray" id="allTable"
                        class=" table table-bordered custom_table custom_table_btn">
                        <thead>
                            <tr>
                                <th>
                                    <input class="form-check-input m-0 position-static fs-1 selectAll" type="checkbox">
                                    <label for="check-all">Check All</label>
                                </th>
                                <th>Product Name</th>
                                <th>Author Name</th>
                                <th>Comment</th>
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reviews as $review)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="reviewId" name="reviewId[]"
                                            value="{{ $review->id }}">
                                    </td>
                                    <td>{{ $review->productName }}</td>
                                    <td>{{ $review->author_name }}</td>
                                    <td>{{ $review->comment }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="#" class="btn btn-sm btn-danger singleDelete" data-toggle="modal"
                                                data-target="#singleDeleteModal" data-id={{ $review->id }}>
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </div>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- SINGLE DELETE MODAL --}}
    <div class="modal fade" id="singleDeleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST" action="{{ route('customer_review.delete') }}">
                    @csrf
                    <input type="hidden" class="deleteId" name="deleteId">
                    <div class="modal-body">
                        <p>Are you sure to delete this review?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- BULK DELETE MODAL --}}
    <div class="modal fade" id="deleteAllModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST" action="{{ route('customer_review.bulk_delete') }}">
                    @csrf
                    <input type="hidden" class="allReviewId" name="allReviewId[]">
                    <div class="modal-body">
                        <h4>Are you sure to delete selected reviews?</h4>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script type="text/javascript">
        $(document).on('click', '.selectAll', function() {
            if (this.checked) {
                $('.reviewId').each(function() {
                    this.checked = true;
                });
            } else {
                $('.reviewId').each(function() {
                    this.checked = false;
                });
            }
        });

        $('.deleteAll').on('click', function() {
            var reviewId = [];
            $('.reviewId:checked').each(function() {
                reviewId.push($(this).val());
            });
            console.log(reviewId);

            if (reviewId.length === 0) {
                notify('error', 'Please select at least one donor');
                return false;
            }
            $('.allReviewId').val(reviewId);
        });

        //onclick single delete button
        $(document).on('click', '.singleDelete', function() {
            var id = $(this).data('id');
            $('.deleteId').val(id);
        });
    </script>
@endsection
