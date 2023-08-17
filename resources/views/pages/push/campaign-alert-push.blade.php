@extends('layout.master')
@section('content')

    <style>
        .upazila-select .form-control.search-select {
            box-shadow: none;
            border: 1px solid #D5D5D5;
            padding: 5px 5px !important;
            position: relative;
        }
        .upazila-select{
            position: relative;
        }
        .upazila-select:after {
            content: '';
            position: absolute;
            right: 28px;
            bottom: 0;
            background: #d5d5d5;
            width: 1px;
            height: 34px;
        }

    </style>

    <div class="row">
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
    <div class="row">
        <div class="col-md-12">
            <div class="tabbable"> <!--Start Tab-->
                <ul id="myTab" class="nav nav-tabs tab-bricky">

                    <li class="active">
                        <a href="{{url('campaign/alert/push/send')}}">
                            <i class="fa fa-th-list"></i> Add Survey Alert Push
                        </a>
                    </li>
                    <li>
                        <a href="{{url('/link-open/push/send')}}">
                            <i class="fa fa-plus-square"></i> Add Link Open Push
                        </a>
                    </li>
                    <li>
                        <a href="{{url('/event-news/push/send')}}">
                            <i class="fa fa-plus-square"></i> Add Event or News Push
                        </a>
                    </li>
                    <li class="">
                        <a href="{{url('/user-profile/push/list')}}">
                            <i class="fa fa-th-list"></i> User Profile Push List
                        </a>
                    </li>
                    <li class="">
                        <a href="{{url('/all-notification/push/list')}}">
                            <i class="fa fa-th-list"></i> All Notification List
                        </a>
                    </li>
                    
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="add_push">

                        <form action="{{url('/campaign/alert/push/send')}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <div class="row">

                                <div class="col-md-1"></div>
                                
                                <div class="col-md-8">
                                    <div class="loading_icon">
                                        <!--Loading Icon-->
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label">
                                            <strong>Campaign</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <select id="form-field-select-3" class="form-control search-select"
                                                name="campaign">
                                            <option value="">&nbsp;Please Select a Type</option>

                                            @if(!empty($all_campaign))
                                            @foreach($all_campaign as $key =>$value)
                                                <option value="{{$value->id}}">{{$value->campaign_title}}</option>
                                            @endforeach
                                            @endif

                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label">
                                            <strong>Participate Gender</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <select id="form-field-select-3" class="form-control search-select"
                                                name="gender">
                                            <option value="all">&nbsp;All</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="common">Common</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label">
                                            <strong>Participate Age</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <select id="form-field-select-3" class="form-control search-select" name="age">
                                            <option value="all">&nbsp;All</option>
                                            <option value="0-18">0-18</option>
                                            <option value="19-25">19-25</option>
                                            <option value="26-35">26-35</option>
                                            <option value="36-50">36-50</option>
                                            <option value="51-100">51-100</option>
                                        </select>
                                    </div>


                                    <div class="form-group">
                                        <label class="control-label">
                                            <strong>Participate District</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <select id="form-field-select-3" onclick="getUpazilla(this.value)" class="form-control search-select"
                                                name="district">
                                            <option value="all">&nbsp;All</option>

                                            @if(!empty($all_district))
                                                @foreach($all_district as $key =>$list)
                                                    <option value="{{$list->id}}">{{$list->district_name}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>

                                    <div id="upazila_div" class="upazila-select">

                                    </div>

                                    <span class="btn btn-default send_push_content_cancel">Cancel</span>
                                    <input type="submit" class="btn btn-info" name="send_push_save" value="SEND">
                                </div>

                                <div class="col-md-3"></div>

                            </div>
                        </form>
                    </div>
                </div>
            </div><!--End of  Tab-->
        </div>
    </div>
    <!-- end: PAGE CONTENT-->
@endsection
@section('JScript')

    <script>
        function getUpazilla(id) {
            // alert(id);
            var site_url = $('.site_url').val();
            var request_url = site_url+'/campaign/alert/push/district-'+id;
            $.ajax({
                type:'GET',
                // url:'/getsms',
                url:request_url,
                /*data:{
                    id: q_id,
                    sms: 'send data'
                },*/
                success:function(data) {
                   $("#upazila_div").html(data);
                    console.log(data);
                }
            });
        };
    </script>
@endsection