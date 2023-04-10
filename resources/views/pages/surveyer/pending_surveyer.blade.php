@extends('layout.master')
@section('content')
    <div class="row">
        <div class="col-md-12">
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
            <div class="panel panel-default btn-squared">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Surveyor
                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <div class="panel-body">


                    <div class="tabbable">


                        <ul id="myTab" class="nav nav-tabs tab-bricky">
                            {{--<li>
                                <a href="{{url('/surveyer/create')}}">
                                    <i class="green fa fa-bell"></i> Add Surveyor
                                </a>
                            </li>--}}
                            <li class="active">
                                <a href="{{url('/surveyer/pending/list')}}">
                                    <i class="green clip-feed"></i> Surveyor List
                                </a>
                            </li>
                        </ul>


                        <div class="tab-content">
                            <div id="create_surveyer" class="tab-pane active">
                                <div class="row">
                                    <div class="col-md-12">

                                        <form method="get"  action="{{url('/surveyer/pending/list')}}">
                                            
                                            {{--<div class="col-md-3">
                                                <div class="form-group has-feedback ">
                                                    <label for="search_from">
                                                        <strong>Search by status : </strong>
                                                    </label>
                                                    <select class="form-control search-select" name="surveyer_status">
                                                        <option {{(isset($_GET['surveyer_status']) && ($_GET['surveyer_status'] == 5)) ? 'selected' : ''}} value="5">All</option>
                                                        <option {{(isset($_GET['surveyer_status']) && ($_GET['surveyer_status']==1)) ? 'selected' : ''}} value="1">Publish</option>
                                                        <option {{(isset($_GET['surveyer_status']) && ($_GET['surveyer_status']==0)) ? 'selected' : ''}} value="0">Unpublish</option>
                                                    </select>
                                                </div>
                                            </div>--}}


                                            <div class="col-md-3">
                                                <div class="form-group has-feedback ">
                                                    <label for="search_from">
                                                        <strong>Search by District : </strong>
                                                    </label>
                                                    <select class="form-control search-select" name="surveyer_district">
                                                        <option {{(isset($_GET['surveyer_district']) && ($_GET['surveyer_district'] == 0)) ? 'selected' : ''}} value="0">All</option>
                                                        @if(!empty($all_district) && count($all_district) > 0)
                                                        @foreach($all_district as $key => $list)
                                                            <option {{(isset($_GET['surveyer_district']) && ($_GET['surveyer_district'] == $list)) ? 'selected' : ''}} value="{{$list}}">{{$list}}</option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group has-feedback ">
                                                    <label for="search_from">
                                                        <strong>Search By Name : </strong>
                                                    </label>
                                                    <input value="{{ (isset($_GET['surveyer_district']))?$_GET['surveyer_name']:'' }}" type="text" class="form-control" name="surveyer_name">
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="form-group has-feedback ">
                                                    <label for="search_from">
                                                        <strong>Search by Mobile : </strong>
                                                    </label>
                                                    <input value="{{ (isset($_GET['surveyer_district']))?$_GET['surveyer_mobile']:'' }}" type="text" class="form-control" name="surveyer_mobile">
                                                </div>
                                            </div>


                                            <div class="col-md-1" style="margin-top:22px;">
                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-primary btn-squared" value="Search">
                                                </div>
                                            </div>


                                        </form>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-striped nopadding">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Surveyor Name</th>
                                <th>Image</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Join date</th>
                                <th>District</th>
                                <th>NID</th>
                                <th>Zone</th>
                                <th>Earn</th>
                                <th>Paid</th>
                                <th>Address</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(!empty($all_content) && count($all_content) > 0)
                                <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                @foreach($all_content as $key => $surveyer)
                                    <tr>
                                        <td>{{($key+1+($perPage*$page))}}</td>
                                        <td>{{$surveyer->surveyer_name}}</td>
                                        <td><img width="35px" height="35px" src="{{$surveyer->surveyer_profile_image !='' ? $surveyer->surveyer_profile_image : 'http://cms.surveylancer.com/assets/images/default_image.jpg'}}"></td>
                                        <td>{{$surveyer->surveyer_email}}</td>
                                        <td>{{$surveyer->surveyer_mobile}}</td>
                                        <td>{{$surveyer->surveyer_join_date}}</td>
                                        <td>{{$surveyer->surveyer_district}}</td>
                                        <td>{{$surveyer->surveyer_nid}}</td>
                                        <td>{{$surveyer->surveyer_zone}}</td>
                                        <td>{{$surveyer->surveyer_total_earn}}</td>
                                        <td>{{$surveyer->surveyer_total_paid}}</td>
                                        <td>{{ str_limit($surveyer->surveyer_address, 15) }}</td>
                                        <td>
                                            {{--@if($surveyer->surveyer_status == 1)
                                                <span class="label label-success">
                                                    Active
                                                </span>
                                            @else--}}
                                                <span class="label label-danger">
                                                    Pending
                                                </span>
                                            {{--@endif--}}
                                        </td>
                                        <td style="width:14%">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-purple"><i class="fa fa-wrench"></i> Action</button><button data-toggle="dropdown" class="btn btn-purple dropdown-toggle"><span class="caret"></span></button><ul class="dropdown-menu" role="menu">
                                                    {{--<li><a href="{{url('/surveyer/edit/id-'.$surveyer->id)}}"><i class="fa fa-pencil"></i> Edit</a></li>--}}
                                                    <li>
                                                            <a class="status-change"
                                                               data-publish-status="-1" data-surveyer-id="{{ $surveyer->id}}" title="Click for block">
                                                                <i class="fa fa-lock"></i> Block
                                                            </a>

                                                    </li>
                                                    <li>

                                                            <a class="status-change " title="Click for Active"
                                                               data-publish-status="1" data-surveyer-id="{{ $surveyer->id}}">
                                                                <i class="fa fa-unlock"></i> Active
                                                            </a>
                                                    </li>
                                                    <!-- <li>
                                                        <a class="surveyer-delete" data-surveyer-id="{{ $surveyer->id}}">
                                                            <i class="fa fa-trash-o" aria-hidden="true"></i> Delete
                                                        </a>
                                                    </li> -->
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr class="text-center">
                                    <td colspan="13">No Data available</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                        {{isset($pagination)? $pagination:""}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style type="text/css">
        .table .tbl_image {
            width: 10%;
        }
        .table .tbl_image img {
            width: 50%;
        }
    </style>
@endsection

@section('JScript')
    <script>
        $(function () {
            var site_url = $('.site_url').val();

            //publish and unpublish
            $('.status-change').on('click', function (e) {
                e.preventDefault();
                var status = $(this).data('publish-status');
                var id = $(this).data('surveyer-id');
                if(status == 0) {
                    bootbox.dialog({
                        message: "Are you sure you want to active this surveyor ?",
                        title: "<i class='glyphicon glyphicon-eye-close'></i> Active !",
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
                                        url: site_url+'/surveyer/change/status/'+id+'/'+status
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
                } else {
                    bootbox.dialog({
                        message: "Are you sure to change  this surveyor status?",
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
                                        url: site_url+'/surveyer/change/status/'+id+'/'+status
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
            // surveyer delete
            $('.surveyer-delete').on('click', function (e) {
                e.preventDefault();
                var id = $(this).data('surveyer-id');
                bootbox.dialog({
                    message: "Are you sure to delete this surveyor ?",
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
                                    url: site_url+'/surveyer/delete/id-'+id,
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
            });
        });
    </script>
@endsection