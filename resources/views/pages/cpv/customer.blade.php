@extends('layout.master')

@section('content')
    <div class="row">
        <div class="col-md-5">
            <div class="panel panel-default">
                <div class="panel-heading">Cpv Customer Register</div>
                <div class="panel-body">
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
            
            
                    <form role="form" class="form-horizontal" action="{{ url('/cpv/customer/save') }}" id="cpvCustomer" method="post" role="form" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">
            
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Customer Name</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="cpvCustomerName">
                            </div>
                        </div>
            
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Customer Email</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="email" class="form-control" name="email">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Customer Mobile</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="tel" class="form-control" name="cpvCustomerContactNumber">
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
                                        <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
            
                        <div class="form-group">
                            <div class="col-sm-4">
                            </div>
                            <div class="col-sm-4">
                                <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                                <input class="btn btn-success btn-squared" name="submit" value="Save" type="submit">
                            </div>
                            <div class="col-sm-4">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped nopadding">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Cpv Customer Name</th>
                        <th>Bank Name</th>
                        <th>Customer Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if(!empty($all_content) && count($all_content) > 0)
                        <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                        @foreach($all_content as $key => $customer)
                            <tr>
                                <td>{{($key+1+($perPage*$page))}}</td>
                                <td>{{$customer->cpvCustomerName}}</td>
                                <td>{{$customer->cpvBankName }}</td>
                                <td>
                                    @if($customer->cpv_customer_status == 1)
                                        <span class="label label-success">
                                            Published
                                        </span>
                                    @else
                                        <span class="label label-danger">
                                            Un-published
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-purple"><i class="fa fa-wrench"></i> Action</button><button data-toggle="dropdown" class="btn btn-purple dropdown-toggle"><span class="caret"></span></button><ul class="dropdown-menu" role="menu">
                                            <li><a href="{{url('/cpv/customer/edit/'.$customer->id)}}"><i class="fa fa-pencil"></i> Edit</a></li>
                                            <li>
                                                @if($customer->cpv_customer_status == 1)
                                                    <a class="status-change"
                                                       data-publish-status="0" data-customer-id="{{ $customer->id }}" title="Click for unpublish">
                                                        <i class="fa fa-unlock"></i> Un Publish
                                                    </a>
                                                @else
                                                    <a class="status-change" title="Click for publish"
                                                       data-publish-status="1" data-customer-id="{{ $customer->id }}">
                                                        <i class="fa fa-lock"></i> Publish
                                                    </a>
                                                @endif
                                            </li>
                                            <li>
                                                <a class="cpvCustomer-delete" data-customer-id="{{ $customer->id }}">
                                                    <i class="fa fa-trash-o" aria-hidden="true"></i> Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="text-center">
                            <td colspan="5">No Data available</td>
                        </tr>
                    @endif
                    </tbody>
                </table>
                {{isset($pagination)? $pagination:""}}
            </div>
        </div>
    </div>
@endsection

@section('JScript')
    <script>
        $(function(){
            var site_url = $('.site_url').val();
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

            //Change customer status
            $('.status-change').on('click', function(e){
                e.preventDefault();
                var status = $(this).data('publish-status');
                var id = $(this).data('customer-id');

                if(status == 0){
                    bootbox.dialog({
                        message: "Are you sure you want to unpublish this customer?",
                        title: "<i class='glyphicon glyphicon-eye-close'></i> Unpublish !",
                        buttons: {
                            danger: {
                                label: "No!",
                                className: "btn-danger btn-squered",
                                callback: function(){
                                    $('.bootbox').modal('hide');
                                }
                            },
                            success:{
                                label: "Yes!",
                                className: "btn-success btn-squared",
                                callback: function(){
                                    $.ajax({
                                        type: 'GET',
                                        url: site_url+'/cpv/customer/change/status/'+id+'/'+status
                                    }).done(function(response){
                                        bootbox.alert(response, 
                                            function(){
                                                location.reload(true);
                                            }
                                        );
                                    }).fail(function(response){
                                        bootbox.alert(response);
                                    })
                                }
                            }
                        }
                    });
                }else{
                    bootbox.dialog({
                        message: "Are you sure you want to publish this bank?",
                        title: "<i class='glyphicon glyphicon-eye-open'></i> Publish !",
                        buttons: {
                            danger: {
                                label: "No!",
                                className: "btn-danger btn-squared",
                                callback: function() {
                                    $('.bootbox').modal('hide');
                                }
                            },
                            success: {
                                label: "Yes!",
                                className: "btn-success btn-squared",
                                callback: function() {
                                    $.ajax({
                                        type: 'GET',
                                        url: site_url+'/cpv/customer/change/status/'+id+'/'+status
                                    }).done(function(response){
                                        bootbox.alert(response,
                                            function(){
                                                location.reload(true);
                                            }
                                        );
                                    }).fail(function(response){
                                        bootbox.alert(response);
                                    })
                                }
                            }
                        }
                    });
                }
            });

            //Delete customer
            $('.cpvCustomer-delete').on('click', function (e) {
                e.preventDefault();
                var id = $(this).data('customer-id');
                bootbox.dialog({
                    message: "Are you sure to delete this Customer ?",
                    title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
                    buttons: {
                        success: {
                            label: "No",
                            className: "btn-success btn-squared",
                            callback: function() {
                                $('.bootbox').modal('hide');
                            }
                        },
                        danger: {
                            label: "Delete!",
                            className: "btn-danger btn-squared",
                            callback: function() {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url+'/cpv/customer/delete/'+id,
                                }).done(function(response){
                                    bootbox.alert(response,
                                        function(){
                                            location.reload(true);
                                        }
                                    );
                                }).fail(function(response){
                                    bootbox.alert(response);
                                })
                            }
                        }
                    }
                });
            })
        });
    </script>
@endsection