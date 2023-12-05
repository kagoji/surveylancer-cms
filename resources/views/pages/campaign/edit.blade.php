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
    <div class="row">
        <div class="col-md-12">
            <!-- start: FORM VALIDATION 2 PANEL -->
            <div class="panel panel-default btn-squared">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Edit Campaign
                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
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


                    <form role="form" class="form-horizontal" action="{{ url('/campaign/update/id-'.$edit->id) }}"
                          id="campaign" method="post" role="form" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">

                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Name</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" value="{{isset($edit->campaign_name)? $edit->campaign_name:''}}" name="campaign_name">
                            </div>
                        </div>
            
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Title</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="campaign_title" value="{{isset($edit->campaign_title)? $edit->campaign_title:''}}">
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
                                            <option {{($edit->campaign_category == $value->id) ? 'selected' : ''}} value="{{$value->id}}">{{$value->category_name}}</option>
                                        @endforeach
                                        @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Requster Select</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <select id="form-field-select-3" class="form-control search-select"
                                        name="campaign_requester_id">
                                    <option value="">&nbsp;Please Select a Type</option>

                                    @if(!empty($all_requester))
                                    @foreach($all_requester as $key =>$list)
                                        <option {{($edit->campaign_requester_id == $list->id) ? 'selected' : ''}} value="{{$list->id}}">{{$list->name}}  {{$list->user_mobile}}</option>
                                        <!-- <input type="hidden" class="form-control" name="campaign_requester_name" value="{{$list->requester_name}}">
                                        <input type="hidden" class="form-control" name="campaign_requester_mobile" value="{{$list->requester_mobile}}"> -->
                                    @endforeach
                                    @endif

                                </select>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Start Date</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-4">
                                <input type="date" class="form-control" value="{{isset($edit->campaign_start_date)? $edit->campaign_start_date:''}}" name="campaign_start_date">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign End Date</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-4">
                                <input type="date" class="form-control" value="{{isset($edit->campaign_end_date)? $edit->campaign_end_date:''}}" name="campaign_end_date">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Num of days</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-4">
                                <input type="number" class="form-control" value="{{isset($edit->campaign_num_of_days)? $edit->campaign_num_of_days:''}}" name="campaign_num_of_days">
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Total Cost</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-4">
                                <input type="number" class="form-control" value="{{isset($edit->campaign_total_cost)? $edit->campaign_total_cost:''}}" name="campaign_total_cost">
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign For</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-4">
                                <select id="form-field-select-3" class="form-control search-select" name="campaign_for">
                                    <option {{($edit->campaign_for == 'both')? 'selected' :''}} value="both">Both</option>
                                    <option {{($edit->campaign_for == 'surveyer')? 'selected' :''}} value="surveyer">Surveyor</option>
                                    <option {{($edit->campaign_for == 'individual')? 'selected' :''}} value="individual">Individual</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Target User Type </strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-4">
                                <select id="form-field-select-3" class="form-control search-select" name="target_user_type">
                                    <option {{($edit->target_user_type == 'all') ? 'selected' : ''}} value="all">All</option>
                                    <option {{($edit->target_user_type == 'msisdn') ? 'selected' : ''}} value="msisdn">Msisdn</option>
                                    <option {{($edit->target_user_type == 'verified-msisdn') ? 'selected' : ''}} value="verified-msisdn">Verified Msisdn</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Target User</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-4">
                                <input type="number" class="form-control" value="{{isset($edit->campaign_target_user)? $edit->campaign_target_user:''}}"  name="campaign_target_user">
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Physical Prize</strong>
                            </label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="campaign_physical_prize" value="{{isset($edit->campaign_physical_prize)? $edit->campaign_physical_prize:''}}">
                            </div>
                        </div>



                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Zone List</strong>
                            </label>
                            <div class="col-sm-4">
                                @php
                                    $zone_array = explode(",", $edit->campaign_zone);
                                    array_unshift($zone_array, "0");
                                @endphp
                                <select id="campaign_zone" onchange="getSubDistrictCodeForProfile()" name="campaign_zone[]" required multiple class="form-control">
                                    @forelse($districts as $key => $district)
                                        @php
                                            $selected = (in_array($district->district_name, $zone_array) ? 'selected' : '');
                                        @endphp
                                        <option value="{{ $district->district_name }}" {{ $selected }}>{{ $district->district_name }}</option>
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
                            
                            @php
                                $postcode_array = explode(",", $edit->campaign_postcode);
                                array_unshift($postcode_array, "0");
                            @endphp
                            
                            <div class="formInput col-sm-6" id="campaign_postcode_div">
                                <select name="campaign_postcode[]" id="campaign_postcode" class="form-control" multiple>
                                    @forelse($postcodes as $key => $postcode)
                                        @php
                                            $selected = (in_array($postcode->postCode, $postcode_array) ? 'selected' : '');
                                        @endphp
                                        <option value="{{ $postcode->postCode }}" {{ $selected }}>
                                            {{ ucfirst($postcode->postOffice) }} ({{ $postcode->postCode }})
                                        </option>
                                    @empty
                                        <option value="">Empty</option>
                                    @endforelse
                                </select>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Number Of Zone</strong>
                            </label>
                            <div class="col-sm-4">
                                <input type="number" class="form-control" value="{{isset($edit->campaign_total_num_of_zone)? $edit->campaign_total_num_of_zone:''}}" name="campaign_total_num_of_zone">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Login status required</strong>
                            </label>
                            <div class="col-sm-4">
                                <select class="form-control search-select" name="is_login_required" id="is_login_required" required>
                                    <option {{($edit->is_login_required == 0) ? 'selected' : ''}} value="0">Login not required</option>
                                    <option {{($edit->is_login_required == 1) ? 'selected' : ''}} value="1">Login required</option>
                                </select>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Description</strong>
                            </label>
                            <div class="col-sm-6">
                                <textarea name="campaign_description" class="form-control" cols="10" rows="7">{{isset($edit->campaign_description)? $edit->campaign_description:''}}</textarea>
                            </div>
                        </div>



                    
                        <div class="form-group">
                            <label class="col-sm-2 control-label">
                                <strong>Campaign Image</strong>(Ratio: 480x270)
                            </label>
                            <div class="col-sm-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    @php 
                                    if ($edit->campaign_image != '') {
                                        $campaign_image = $edit->campaign_image;
                                    } else {
                                        $campaign_image = '/images/default.jpg';
                                    }
                                    @endphp
                                    <div class="fileupload-new thumbnail" style="width: 150px; height: 150px;">
                                        <img width="150px" height="150px" src="{{asset($campaign_image)}}" alt="">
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
                                            <input type="file" name="campaign_image" value="{{ $edit->campaign_image }}">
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
                                <input type="checkbox" value="1" class="grey" name="is_conditional_question" {{!empty($edit->is_conditional_question) && ($edit->is_conditional_question == 1 )? 'checked':''}}>
                                <strong>Is conditional? </strong>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <div class="col-sm-2">
                            </div>
                            <label class="checkbox-inline col-sm-9">
                                <input type="checkbox" value="1" class="grey" name="is_paid_campaign" {{!empty($edit->is_paid_campaign) && ($edit->is_paid_campaign == 1 )? 'checked':''}}>
                                <strong>Is paid campaign? </strong>
                            </label>
                        </div>
                                                                                            
                        <div class="form-group">
                            <div class="col-sm-2">
                            </div>
                            <label class="checkbox-inline col-sm-9">
                                <input type="checkbox" value="1" class="grey" name="is_hidden_campaign" {{!empty($edit->is_hidden_campaign) && ($edit->is_hidden_campaign == 1 )? 'checked':''}}>
                                <strong>Is hidden campaign? </strong>
                            </label>
                        </div>
                                            
                        <div class="form-group">
                            <div class="col-sm-2">
                            </div>
                            <label class="checkbox-inline col-sm-9">
                                <input type="checkbox" value="1" class="grey" name="campaign_is_in_general" {{!empty($edit->campaign_is_in_general) && ($edit->campaign_is_in_general == 1 )? 'checked':''}}>
                                <strong>Is in general? </strong>
                            </label>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-2">
                            </div>
                            <label class="checkbox-inline col-sm-9">
                                <input type="checkbox" value="1" class="grey" name="is_disclose" {{!empty($edit->is_disclose) && ($edit->is_disclose == 1 )? 'checked':''}}>
                                <strong>Is anonymous? </strong>
                            </label>
                        </div>

                        
                        <div class="form-group">
                            <div class="col-sm-2">
                            </div>
                            <label class="checkbox-inline col-sm-9">
                                <input type="checkbox" value="1" class="grey" name="is_kiosk" {{!empty($edit->is_kiosk) && ($edit->is_kiosk == 1 )? 'checked':''}}>
                                <strong>For Kiosk? </strong>
                            </label>
                        </div>
           
                        <div class="form-group">
                            <div class="col-sm-5">
                            </div>
                            <div class="col-sm-4">
                                <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                                <input class="btn btn-success btn-squared" name="submit" value="Update" type="submit">
                            </div>
                        </div>

                    </form>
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
                    campaign_num_of_days:{
                        required: true
                    },
                    campaign_target_user:{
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