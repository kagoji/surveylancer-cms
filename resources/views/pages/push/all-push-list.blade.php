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
                    User Profile Push List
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
                                <a href="{{url('campaign/alert/push/send')}}">
                                    <i class="fa fa-th-list"></i> Add Campaign Alert Push
                                </a>
                            </li>
                            <li class="">
                                <a href="{{url('/link-open/push/send')}}">
                                    <i class="fa fa-plus-square"></i> Add Link Open Push
                                </a>
                            </li>
                            <li class="">
                                <a href="{{url('/event-news/push/send')}}">
                                    <i class="fa fa-plus-square"></i> Add Event or News Push
                                </a>
                            </li>
                            <li class="">
                                <a href="{{url('/user-profile/push/list')}}">
                                    <i class="fa fa-th-list"></i> User Profile Push List
                                </a>
                            </li>
                            <li class="active">
                                <a href="{{url('/all-notification/push/list')}}">
                                    <i class="fa fa-th-list"></i> All Notification List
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
                                <th>Content Title</th>
                                <th>Content Details</th>
                                <th>Status</th>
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
                                        @php
                                            $content = !empty($Participate->push_content_detail)?json_decode($Participate->push_content_detail):'';
                                            $content_title = isset($content->data->title)?$content->data->title:'';
                                            
                                        @endphp
                                        <td>{{$content_title}}</td>
                                        <td>{{$Participate->push_content_detail}}</td>
                                        <td>
                                            @if($Participate->push_status == 1)
                                                <span class="label label-success btn-squared">Sent</span>
                                            @else
                                                <span class="label label-danger btn-squared">Failed</span>
                                            @endif
                                        </td>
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