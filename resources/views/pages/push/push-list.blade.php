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
                    Push List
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

                            <li class="">
                                <a href="{{url('campaign/category/push/create')}}">
                                    <i class="fa fa-th-list"></i> Add Category wise Push
                                </a>
                            </li>
                            <li class="">
                                <a href="{{url('/custom/category/push/create')}}">
                                    <i class="fa fa-plus-square"></i> Add Category Wise Custom Push
                                </a>
                            </li>
                            <li class="">
                                <a href="{{url('/custom/push/create')}}">
                                    <i class="fa fa-plus-square"></i> Add Custom Push
                                </a>
                            </li>
                            <li class="active">
                                <a href="{{url('/push/list')}}">
                                    <i class="fa fa-th-list"></i> Push List
                                </a>
                            </li>

                        </ul>

                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-striped nopadding">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Message id</th>
                                <th>Type</th>
                                <th>Service</th>
                                <th>Content Details</th>
                                <th>Date</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(!empty($all_content) && count($all_content) > 0)
                                <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                @foreach($all_content as $key => $Participate)
                                    <tr>
                                        <td>{{($key+1+($perPage*$page))}}</td>
                                        <td>{{$Participate->push_message_id}}</td>
                                        <td>{{$Participate->push_type}}</td>
                                        <td>{{$Participate->push_service}}</td>
                                        <td>{{$Participate->push_content_detail}}</td>
                                        <td>{{$Participate->created_at}}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr class="text-center">
                                    <td colspan="12">No Data available</td>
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
        });
    </script>
@endsection