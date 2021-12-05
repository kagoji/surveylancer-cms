@extends('layout.master')

@section('content')
<div class="row">
    <div class="col-md-12">
        @if($errors->count() > 0 )
            <div class="alert alert-danger btn-squared">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                <h6>The following errors have occurred:</h6>
                <ul>
                    @foreach( $errors->all() as $message )
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if(Session::has('message'))
            <div class="alert alert-success btn-squared" role="alert">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                {{ Session::get('message') }}
            </div>
        @endif
        @if(Session::has('errormessage'))
            <div class="alert alert-danger btn-squared" role="alert">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                {{ Session::get('errormessage') }}
            </div>
        @endif


        <form role="form" class="form-horizontal" action="{{ url('/cpv/customer/update',$edit->id) }}" id="cpvCustomer" method="post" role="form" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{{csrf_token()}}">

            <div class="form-group">
                <label class="col-sm-3 control-label">
                    <strong>Customer Name</strong>
                    <span class="symbol required" aria-required="true"></span>
                </label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="cpvCustomerName" value="{{ $edit->cpvCustomerName }}">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 control-label">
                    <strong>Customer Email</strong>
                    <span class="symbol required" aria-required="true"></span>
                </label>
                <div class="col-sm-6">
                    <input type="email" class="form-control" name="email" value="{{ $edit->email }}">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 control-label">
                    <strong>Customer Mobile</strong>
                    <span class="symbol required" aria-required="true"></span>
                </label>
                <div class="col-sm-6">
                    <input type="tel" class="form-control" name="cpvCustomerContactNumber" value="{{ $edit->cpvCustomerContactNumber }}">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 control-label">
                    <strong>Customer Status</strong>
                    <span class="symbol required" aria-required="true"></span>
                </label>
                <div class="col-sm-6">
                    <input type="tel" class="form-control" name="cpv_customer_status" value="{{ $edit->cpv_customer_status }}">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 control-label">
                    <strong>Cpv Banks</strong>
                    <span class="symbol required" aria-required="true"></span>
                </label>
                <div class="col-sm-6">
                    <select name="cpvBankName" id="" class="form-control">
                        <option selected="">Select Bank</option>
                        @foreach ($banks as $bank)
                            <option value="{{ $bank->id }}" @if($bank->id == $edit->cpvBankId) selected @endif>
                                {{ $bank->bank_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-4">
                </div>
                <div class="col-sm-4">
                    <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                    <input class="btn btn-success btn-squared" name="submit" value="Update" type="submit">
                </div>
                <div class="col-sm-4">
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- @section('JScript')
    <script>
        $(function () {
            $('#cpvCustomer').validate({
                rules: {
                    cpvBankName:{
                        required: true,
                    },
                    cpvCustomerName: {
                        required: true
                    },
                    cpvCustomerContactNumber: {
                        required: true
                    },
                    email: {
                        required: true
                    }
                },
                highlight: function (element) {
                    $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
                },
                unhighlight: function (element) {
                    $(element).closest('.form-group').removeClass('has-error').addClass('has-success');
                },
                errorElement: 'span',
                errorClass: 'help-block',
                errorPlacement: function (error, element) {
                    if (element.parent('.input-group').length) {
                        error.insertAfter(element.parent());
                    } else {
                        error.insertAfter(element);
                        element.attr("placeholder",error.text());
                    }
                }
            });

        })
    </script>
@endsection --}}