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
                        <a href="{{url('/campaign/create')}}">
                            <i class="green fa fa-bell"></i> Add Campaign
                        </a>
                    </li>
                    <li class="">
                        <a href="{{url('/campaign/list')}}">
                            <i class="green clip-feed"></i> Campaign List
                        </a>
                    </li>
                    <li class="active">
                        <a href="{{url('/all/report/list')}}">
                            <i class="green clip-feed"></i> All Report List
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div id="album_list" class="tab-pane active">
                        <div class="row">
                            <div class="col-md-12">
                                <div style="min-height:100px;overflow-x:auto;">
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Campaign Title</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Total Surveyer</th>
                                            <th>Assign Surveyer</th>
                                            <th>Target Participant</th>
                                            <th>Number Of Participant</th>
                                            <th>Completaion status</th>
                                            <th>Individual Participant</th>
                                            <th>Anonymous Participant</th>
                                            <th>Hidden Participant</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if (isset($all_content)&& count($all_content)>0)
                                            <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                            @foreach ($all_content as $key => $list)
                                                <tr>
                                                    <td>{{($key+1+($perPage*$page))}}</td>
                                                    <td>{{ $list->report_campaign_title }}</td>
                                                    <td>{{ $list->survey_start_date }}</td>
                                                    <td>{{ $list->survey_end_date }}</td>
                                                    <td>{{ $list->total_surveyer }}</td>
                                                    <td>{{ $list->assign_surveyer }}</td>
                                                    <td>{{ $list->target_participant }}</td>
                                                    <td>{{ $list->number_of_participant }}</td>
                                                    <td>{{ $list->completaion_status }}</td>
                                                    <td>{{ $list->individual_participant }}</td>
                                                    <td>{{ $list->anonymous_participant }}</td>
                                                    <td>{{ $list->hidden_participant }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="12">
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
                    <!-- END PANEL FOR Album LIST -->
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
        })
    </script>
@endsection