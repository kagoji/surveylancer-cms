@extends('layout.master')
@section('content')
    <!--SHOW ERROR MESSAGE DIV-->
    <div class="row page_row">
        <div class="col-md-12">
            @if ($errors->count() > 0 )
                <div class="alert alert-danger">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <h6>The following errors have occurred:</h6>
                    <ul>
                        @foreach( $errors->all() as $message )
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (Session::has('message'))
                <div class="alert alert-success" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    {{ Session::get('message') }}
                </div>
            @endif
            @if (Session::has('errormessage'))
                <div class="alert alert-danger" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    {{ Session::get('errormessage') }}
                </div>
            @endif
        </div>
    </div>
    <!--END ERROR MESSAGE DIV-->
    <div class="row ">
        <div class="col-sm-12">
            <div class="tabbable">
                <ul id="myTab" class="nav nav-tabs tab-bricky">
                    <li class="">
                        <a href="{{url('/requester/campaign/create')}}">
                            <i class="green fa fa-bell"></i> Add Campaign
                        </a>
                    </li>
                    <li class="active">
                        <a href="{{url('/requester/campaign/list')}}">
                            <i class="green clip-feed"></i> Campaign List
                        </a>
                    </li>
                    <!-- <li class="">
                        <a href="{{url('/requester/demo/campaign/create')}}">
                            <i class="green fa fa-bell"></i> Add Campaign From Demo
                        </a>
                    </li> -->
                </ul>
                <!-- <div class="panel-body">
                    <form method="get"  action="{{url('/requester/campaign/list')}}">
                    
                        <div class="col-md-2">
                            <div class="form-group has-feedback ">
                                <label for="search_from">
                                    <strong>Search by status : </strong>
                                </label>
                                <select class="form-control search-select" name="campaign_status">
                                    <option {{(isset($_GET['campaign_status']) && ($_GET['campaign_status']==1)) ? 'selected' : ''}} value="1">Publish</option>
                                    <option {{(isset($_GET['campaign_status']) && ($_GET['campaign_status']==0)) ? 'selected' : ''}} value="0">Unpublish</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1" style="margin-top:22px;">
                            <div class="form-group">
                                <input type="submit" class="btn btn-primary btn-squared" value="Search">
                            </div>
                        </div>
                    </form>
                </div> -->
                <div class="tab-content">
                    <!-- PANEL FOR Album LIST -->
                    <div id="album_list" class="tab-pane active">
                        <div class="row">
                            <div class="col-md-12">
                                <div>
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Campaign Name</th>
                                            <th>Campaign Title</th>
                                            <th>Requester Number</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Total Days</th>
                                            <th>Total Cost</th>
                                            <th>Cost Paid</th>
                                            <th>Target User</th>
                                            <th>Description</th>
                                            <th>View</th>
                                            <th>Report Generate</th>
                                            <th>Campaign Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if (isset($all_content)&& count($all_content)>0)
                                            <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                            @foreach ($all_content as $key => $list)
                                                <tr>
                                                    <td>{{($key+1+($perPage*$page))}}</td>
                                                    <td>{{ $list->campaign_name }}</td>
                                                    <td>{{ $list->campaign_title }}</td>
                                                    <td>{{ $list->campaign_requester_mobile }}</td>
                                                    <td>{{ $list->campaign_start_date }}</td>
                                                    <td>{{ $list->campaign_end_date }}</td>
                                                    <td>{{ $list->campaign_num_of_days }}</td>
                                                    <td>{{ $list->campaign_total_cost }}</td>
                                                    <td>{{ $list->campaign_total_cost_paid }}</td>
                                                    <td>{{ $list->campaign_target_user }}</td>
                                                    <td>{{ str_limit($list->campaign_description, 15)  }}</td>

                                                    <td>
                                                        <a href="#campaigndetails" data-toggle="modal" class="demo btn btn-success select_campaign" data-id={{$list->id}}>
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>

                                                    <td>
                                                        @if($list->campaign_status == 5)
                                                            <a class="campaign-report btn btn-success" data-campaign-id="{{$list->id}}" title="Click for Report Generate">
                                                                Generate
                                                            </a>
                                                        @else
                                                            <span class="label label-success btn-squared">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($list->campaign_status == 1)
                                                            <span class="label label-success btn-squared">Published</span>
                                                        @elseif($list->campaign_status == 5)
                                                            <span class="label label-success btn-squared">Complete</span>
                                                        @else
                                                            <span class="label label-danger btn-squared">Unpublished</span>
                                                        @endif
                                                    </td>

                                                    <td style="width:14%">
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-purple"><i class="fa fa-wrench"></i> Action</button><button data-toggle="dropdown" class="btn btn-purple dropdown-toggle"><span class="caret"></span></button><ul class="dropdown-menu" role="menu">

                                                                @if(($list->campaign_status == 2) || (($list->campaign_status == 0) && ($list->is_hidden_campaign == 1)))
                                                                    <li>
                                                                        <a href="{{url('/requester/campaign/edit/id-'.$list->id)}}">
                                                                            <i class="fa fa-pencil"></i> Edit
                                                                        </a>
                                                                    </li>
                                                                @else
                                                                    <li>
                                                                        <a href="#" title="You can not edit these.">
                                                                            <i class="fa fa-pencil"></i> Active
                                                                        </a>
                                                                    </li>
                                                                @endif

                                                                <li>
                                                                    @if($list->campaign_status == 1)
                                                                        <a class="status-change" data-campaign-publish-status="0" data-campaign-id="{{ $list->id}}" title="Click for unpublish">
                                                                            <i class="fa fa-lock"></i> Unpublish
                                                                        </a>
                                                                    @elseif($list->campaign_status == 5)
                                                                        <a class="status-change" data-campaign-publish-status="1" data-campaign-id="{{ $list->id}}" title="Click for unpublish">
                                                                            <i class="fa fa-lock"></i> Republish
                                                                        </a>
                                                                    @elseif($list->campaign_status == 2)
                                                                        <a href="{{url('#')}}" title="Waiting for admin">
                                                                            <i class="fa fa-lock"></i> Pending
                                                                        </a>
                                                                    @else
                                                                        <a class="status-change " title="Click for publish" data-campaign-publish-status="1" data-campaign-id="{{ $list->id}}">
                                                                            <i class="fa fa-unlock"></i> Publish
                                                                        </a>
                                                                    @endif
                                                                </li>

                                                                <li>
                                                                    @if($list->campaign_status == 1)
                                                                        <a class="status-change" data-campaign-publish-status="5" data-campaign-id="{{ $list->id}}" title="Click for unpublish">
                                                                            <i class="fa fa-lock"></i> Complete
                                                                        </a>
                                                                    @endif
                                                                </li>

                                                        </div>
                                                    </td>

                                                </tr>


                                                <div id="campaigndetails" class="modal fade campaign_details" tabindex="-1" data-width="760" style="display: none;">


                                                </div>


                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="14">
                                                    <div class="alert alert-success" role="alert">
                                                        <h4>No Data Available !</h4>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                                {{isset($pagination)?$pagination:''}}
                            </div>
                        </div>
                    </div>
                    {{--<div class="text-center">
                        {!!$content_all->links()!!}
                    </div>--}}


                </div>
            </div>
        </div>
    </div>
@endsection
@section('JScript')
    <script>
        $(function () {
            var site_url = $('.site_url').val();

            //publish and unpublish
            $('.status-change').on('click', function (e) {
                e.preventDefault();
                var campaign_publish_status = $(this).data('campaign-publish-status');
                var id = $(this).data('campaign-id');
                if(campaign_publish_status == 0) {
                    bootbox.dialog({
                        message: "Are you sure you want to unpublish ?",
                        title: "<i class='glyphicon glyphicon-eye-close'></i> Unpublish !",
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
                                        url: site_url+'/requester/campaign/change/status/'+id+'/'+campaign_publish_status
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

                } else if(campaign_publish_status == 5) {
                    bootbox.dialog({
                        message: "Are you sure you want to complete ?",
                        title: "<i class='glyphicon glyphicon-eye-close'></i> Unpublish !",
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
                                        url: site_url+'/requester/campaign/change/status/'+id+'/'+campaign_publish_status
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
                        message: "Are you sure you want to publish ?",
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
                                        url: site_url+'/requester/campaign/change/status/'+id+'/'+campaign_publish_status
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


            // campaign report
            $('.campaign-report').on('click', function (e) {
                e.preventDefault();
                var campaign_id = $(this).data('campaign-id');

                // alert(campaign_id);

                bootbox.dialog({
                    message: "Are you sure to complete & genarate report of this campaign?",
                    title: "<i class='glyphicon glyphicon-eye-open'></i> Report Genarate !",
                    buttons: {
                        success: {
                            label: "No",
                            className: "btn-success btn-squared",
                            callback: function() {
                                $('.bootbox').modal('hide');
                            }
                        },
                        danger: {
                            label: "Yes!",
                            className: "btn-danger btn-squared",
                            callback: function() {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url+'/requester/campaign/report/genarate?search_campaign_id='+campaign_id,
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


            /* ===============================
                Ajax campaign  details
           * ============================= */

            jQuery('.select_campaign').on('click',function(){

                var campaign = jQuery(this).data('id');
                var site_url = jQuery('.site_url').val();

                    var request_url = site_url+'/ajax/get/campaign/details/'+campaign;

                    jQuery.ajax({
                        url: request_url,
                        type: "get",
                        success:function(data){

                            jQuery('.campaign_details').html(data);
                        }
                    });


            });


            
        })
    </script>
@endsection