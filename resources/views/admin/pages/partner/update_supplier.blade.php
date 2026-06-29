@extends('admin.layouts.master')
@section('title', '|menus')

@section('stylesheet')@endsection
@section('content')
    {{-- Update Supplier form --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Update Supplier</h4>
                </div>
                <div class="card-body">
                    <div class="toolbar">
                        <!--        Here you can write extra buttons/actions for the toolbar              -->
                    </div>
                    <form action="{{ url('update-supplier/' . $supplier->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">First Name</label>
                                    <input type="text" class="form-control" id="name" name="first_name"
                                        value="{{ $supplier->first_name }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Last Name</label>
                                    <input type="text" class="form-control" id="name" name="last_name"
                                        value="{{ $supplier->last_name }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ $supplier->email }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="text" class="form-control" id="phone" name="cell_phone"
                                        value="{{ $supplier->cell_phone }}">
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="country">Country</label>
                                <select class="form-control {{ $errors->has('states') ? ' is-invalid' : '' }}"
                                    name="country" id="country" required>
                                    <option>-- Select Country --</option>
                                    @php
                                        $countries = DB::table('countries')
                                            ->select('id', 'name')
                                            ->get();
                                    @endphp
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}" <?php if ($supplier->country == $country->name) {
                                            echo 'selected';
                                        } ?>>{{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('country'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('country') }}</strong>
                                    </span>
                                @endif
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="states">States</label>
                                <select class="form-control {{ $errors->has('states') ? ' is-invalid' : '' }}"
                                    name="states" id="states" required>
                                    <option>-- Select State --</option>
                                </select>
                                @if ($errors->has('states'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('states') }}</strong>
                                    </span>
                                @endif
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="state">Address</label>
                                    <input type="text" class="form-control" id="state" name="address"
                                        value="{{ $supplier->address }}">
                                </div>
                            </div>
                        </div>
                        {{-- Image --}}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="image">Image</label>
                                    <input type="file" id="img" name="supplier_logo" accept="image/*">
                                    {{-- <input type="image" class="form-control" name="supplier_logo"> --}}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="image">Current Image</label>
                                    <input type="hidden" name="old_image" value="{{ $supplier->supplier_logo }}">
                                    <img src="{{ asset('images/supplier/' . $supplier->supplier_logo) }}"
                                        alt="{{ $supplier->supplier_logo }}" width="100px" height="100px">
                                </div>
                            </div>
                        </div>
                        {{-- Submit Button --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-info btn-fill pull-right">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- end content-->
            </div>
            <!--  end card -->
        </div>
        <!-- end col-md-12 -->
    </div>


    @section('scripts') @endsection
    <script>
        $(document).ready(function() {

            $("#country").change(function() {
                var classId = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '/statesName',
                    data: {
                        id: classId,
                        _token: "{{ csrf_token() }}",
                    },
                    datatype: 'html',
                    success: function(response) {
                        //console.log(response);
                        $('#states').html(response);
                    }
                });

            });
            var classId = $('#country').val();
            $.ajax({
                type: 'POST',
                url: '/statesName',
                data: {
                    id: classId,
                    _token: "{{ csrf_token() }}",
                },
                datatype: 'html',
                success: function(response) {
                    //console.log(response);
                    $('#states').html(response);
                }
            });
            $('.confirm_close').on('click', function() {
                $('.confirmation_modal').hide();
            });
            $('#use_another_mail').on('click', function() {
                $('.confirmation_modal').hide();
            });
        });
    </script>
@endsection
