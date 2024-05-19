@extends('layout.master')
@section('content')
    <link rel="stylesheet" href="{{asset('assets/multiselect/jquery.multiselect.css')}}">
    <style>
        #framework button {
            width: inherit!important;
        }

        .campaign_zone_div .dropdown-menu.show {
            display: block;
            height: 250px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .campaign_zone_div .btn-group {
            width: 100%;

        }
        .campaign_zone_div .btn-group button {
            width: 100%;
            overflow: hidden;
        }
        .ms-options-wrap > .ms-options > ul{
            list-style: none;
            padding: 0;
        }
        .ms-options-wrap > .ms-options > ul label {
            padding: 0px 4px;
        }
        .ms-options-wrap > .ms-options > ul input[type="checkbox"] {
            margin-right: 5px;
            position: absolute;
            left: 4px;
            top: 0px;
        }

    </style>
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
                    <li class="active">
                        <a href="{{url('/campaign/create')}}">
                            <i class="green fa fa-bell"></i> Add Campaign
                        </a>
                    </li>
                    <li class="">
                        <a href="{{url('/campaign/list')}}">
                            <i class="green clip-feed"></i> Campaign List
                        </a>
                    </li>
                    <!-- <li class="">
                        <a href="{{url('/demo/campaign/create')}}">
                            <i class="green fa fa-bell"></i> Add Campaign From Demo
                        </a>
                    </li> -->
                </ul>
                <div class="tab-content">
                    <!-- PANEL FOR CREATE Blog -->
                    <div id="create_campaign" class="tab-pane active">
                        <div class="row">

                            <div class="col-md-3">

                                <div class="panel panel-default btn-squared">

                                    <div class="panel-body">

                                        <div class="row" style="height: 1360px; overflow: auto;">
                                            <div class="col-md-12">
                                                <table>

                                                    <tr><td colspan="2" class="text-center"><h4 class="text-left">You can create your campaign from below templates.</h4></td></tr>

                                                        @if(!empty($template_category))
                                                            @foreach ($template_category as $key2 => $list)
                                                                <tr>
                                                                    <td>
                                                                        <h5><a href="{{url('/demo/campaign/create?category='.$list->id)}}">{{isset($list->template_category_name)? $list->template_category_name : ''}}</a></h5>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endif

                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="col-md-9">

                                <div class="panel panel-default btn-squared">

                                    <div class="panel-body">   
                                        <form role="form" class="form-horizontal" action="{{ url('/campaign/save') }}"
                                              id="campaign" method="post" role="form" enctype="multipart/form-data">
                                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Name</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="campaign_name">
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Title</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="campaign_title">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Requster Select</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="campaign_requester_id">
                                                        <option value="">&nbsp;Please Select a Requster</option>

                                                        @if(!empty($all_requester))
                                                        @foreach($all_requester as $key =>$list)
                                                            <option value="{{$list->id}}">{{$list->name}}  {{$list->user_mobile}}</option>
                                                            <!-- <input type="hidden" class="form-control" name="campaign_requester_name" value="{{$list->requester_name}}">
                                                            <input type="hidden" class="form-control" name="campaign_requester_mobile" value="{{$list->requester_mobile}}"> -->
                                                        @endforeach
                                                        @endif

                                                    </select>
                                                </div>
                                            </div>

                                            
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Category </strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="campaign_category">
                                                        <option value="">&nbsp;Please Select a Type</option>
                                                        @if(!empty($all_category))
                                                        @foreach($all_category as $key =>$value)
                                                            <option value="{{$value->id}}">{{$value->category_name}}</option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>

                                            
                                            <!-- <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong> Create Date</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="campaign_create_date" value="{{date("m-d-Y")}}" readonly="">
                                                </div>
                                            </div> -->

                                            <input type="hidden" class="form-control" name="campaign_create_date" value="{{date("m-d-Y")}}" readonly="">

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong> Start Date</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="date" id="campaign_start_date" class="form-control campaign_start_date" name="campaign_start_date">
                                                </div>
                                            </div>

                                            <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
                                            <script type="text/javascript" >
                                                campaign_start_date.min = new Date().toISOString().split("T")[0];

                                                $(document).ready(function() {
                                                $("#campaign_start_date").change(function() {
                                                    var campaign_start_date = $("#campaign_start_date").val();
                                                    $("#campaign_end_date").prop('disabled', false);
                                                    $("#campaign_end_date").attr("min", campaign_start_date);
                                                });

                                                    $("#campaign_end_date").change(function() {
                                                        let start_date = $('#campaign_start_date').val();
                                                        let end_date = $('#campaign_end_date').val();
                                                        const date1 = new Date(start_date);
                                                        const date2 = new Date(end_date);
                                                        const diffInMs = Math.abs(date2 - date1);
                                                        const result = diffInMs / (1000 * 60 * 60 * 24)+1;
                                                        $("#campaign_num_of_days").val(result);
                                                    });

                                                });
                                            </script>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong> End Date</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="date" disabled id="campaign_end_date" disabled class="form-control" name="campaign_end_date">
                                                </div>
                                            </div>
                                            <script>

                                            </script>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Num of days</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input id="campaign_num_of_days" type="number" min="0" class="form-control" name="campaign_num_of_days">
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Total Cost</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="number" min="0" class="form-control" name="campaign_total_cost">
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign For</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="campaign_for">
                                                        <option value="both">Both</option>
                                                        <option value="surveyer">Surveyor</option>
                                                        <option value="individual">Individual</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Target User Type </strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="target_user_type">
                                                        <option value="all">All</option>
                                                        <option value="msisdn">Msisdn</option>
                                                        <option value="verified-msisdn">Verified Msisdn</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Target User</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input min="1" type="number" class="form-control" name="campaign_target_user">
                                                </div>
                                            </div>



                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Physical Prize</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input min="0" type="text" class="form-control" name="campaign_physical_prize">
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Zone List</strong>
                                                </label>
                                                <div class="formInput col-sm-6 campaign_zone_div">
                                                    {{--<input type="text" class="form-control" name="campaign_zone">--}}
                                                    <select id="campaign_zone" name="campaign_zone[]" onchange="getSubDistrictCodeForProfile()" required="true" multiple class="form-control" >
                                                        {{--<option value="all">All</option>--}}
                                                        @forelse($districts as $key=>$district)
                                                            {{--<option value="{{$district->id}}">{{$district->district_name}}</option>--}}
                                                            <option value="{{$district->district_name}}">{{$district->district_name}}</option>
                                                        @empty
                                                            <option value="">Empty</option>
                                                        @endforelse
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Police Station</strong>
                                                </label>
                                                <div class="formInput col-sm-6" id="campaign_postcode_div">
                                                   
                                                    <select name="campaign_postcode[]" id="campaign_postcode"  class="form-control" multiple>
                                                        
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Number Of Zone</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="number" class="form-control" name="campaign_total_num_of_zone">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Login status required </strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select class="form-control search-select" name="is_login_required" id="is_login_required" required>
                                                        <option value="0">Login not required</option>
                                                        <option value="1">Login required</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Description</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <textarea name="campaign_description" class="form-control" cols="10" rows="7"></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">
                                                    <strong>Campaign Image </strong>(Ratio: 480x270)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 150px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
                                                        </div>
                                                        <div class="fileupload-preview fileupload-exists"
                                                             style="max-width: 150px; max-height: 150px; line-height: 20px;">
                                                        </div>
                                                        <div class="user-edit-image-buttons">
                                                            <span class="btn btn-light-grey btn-file">
                                                                <span class="fileupload-new"><i class="fa fa-picture"></i>
                                                                    Select image
                                                                </span>
                                                                <span class="fileupload-exists"><i class="fa fa-picture"></i>
                                                                    Change
                                                                </span>
                                                                <input type="file" name="campaign_image">
                                                            </span>
                                                            <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                                <i class="fa fa-times"></i> Remove
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-2">
                                                </div>
                                                <label class="checkbox-inline col-sm-9">
                                                    <input type="checkbox" value="1" class="grey" name="is_conditional_question">
                                                    <strong>Is conditional? </strong>
                                                </label>
                                            </div>
                                            
                                            <div class="form-group">
                                                <div class="col-sm-2">
                                                </div>
                                                <label class="checkbox-inline col-sm-9">
                                                    <input type="checkbox" value="1" class="grey" name="is_paid_campaign">
                                                    <strong>Is paid campaign? </strong>
                                                </label>
                                            </div>
                                                                                        
                                            <div class="form-group">
                                                <div class="col-sm-2">
                                                </div>
                                                <label class="checkbox-inline col-sm-9">
                                                    <input type="checkbox" value="1" class="grey" name="is_hidden_campaign">
                                                    <strong>Is hidden campaign? </strong>
                                                </label>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-2">
                                                </div>
                                                <label class="checkbox-inline col-sm-9">
                                                    <input type="checkbox" value="1" class="grey" name="campaign_is_in_general">
                                                    <strong>Is in general? </strong>
                                                </label>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-2">
                                                </div>
                                                <label class="checkbox-inline col-sm-9">
                                                    <input type="checkbox" value="1" class="grey" name="is_disclose">
                                                    <strong>Is anonymous? </strong>
                                                </label>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-2">
                                                </div>
                                                <label class="checkbox-inline col-sm-9">
                                                    <input type="checkbox" value="1" class="grey" name="is_kiosk">
                                                    <strong>For Kiosk? </strong>
                                                </label>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-6">
                                                </div>
                                                <div class="col-sm-3">
                                                    <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                                                    <input class="btn btn-success btn-squared" name="submit" value="Save" type="submit">
                                                </div>
                                                <div class="col-sm-2">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('JScript')
    <script src="{{asset('plugins/select2/js/select2.full.min.js')}}"></script>
    {{--multiselect--}}
    <script src="{{asset('assets/multiselect/jquery.multiselect.js')}}"></script>
    <script src="<?php echo e(asset('assets/multiselect/jquery.multiselect.js')); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
    <script>
        $(function () {
            $('#campaign').validate({
                rules: {
                    campaign_name: {
                        required: true
                    },
                    campaign_category: {
                        required: true
                    },
                    campaign_requester_id:{
                        required: true
                    },
                    campaign_start_date:{
                        required: true
                    },
                    campaign_end_date:{
                        required: true
                    },
                    campaign_target_user:{
                        required: true
                    },
                    campaign_num_of_days:{
                        required: true
                    },
                    campaign_total_cost:{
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

        $('#campaign_zone').multiselect({
            columns: 1,
            placeholder: 'Select Zone',
            search: true,
            selectAll: true
        });

        $('#campaign_postcode').multiselect({
            columns: 1,
            placeholder: 'Select Police station',
            search: true,
            selectAll: true
        });

        function getSubDistrictCodeForProfile() {

            var options = document.getElementById('campaign_zone').selectedOptions;
            var postCode = Array.from(options).map(({ value }) => value);
            console.log(postCode.toLocaleString());

            var site_url = '{{url('/')}}';
            console.log(site_url);

            if(postCode.toLocaleString()){
                console.log('Ajax load');
                $.ajax({
                    url: site_url+'/get-zip-code-by-district/'+postCode.toLocaleString(),
                    type: "GET",
                    success: function(response) {
                        //console.log(response);
                        if(response){
                            document.getElementById('campaign_postcode_div').innerHTML = response;
                            $('#campaign_postcode').multiselect({
                                columns: 1,
                                placeholder: 'Select Police station',
                                search: true,
                                selectAll: true
                            });
                        }
                    },

                });
            }
        }
    </script>
@endsection