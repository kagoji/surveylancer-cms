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
                        <a href="{{url('/demo/campaign/create')}}">
                            <i class="green fa fa-bell"></i> Add Campaign From Demo
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <!-- PANEL FOR CREATE Blog -->
                    <div id="create_campaign" class="tab-pane active">
                        <div class="row">
                            <form role="form" class="form-horizontal" action="{{ url('/demo/campaign/save') }}" id="campaign" method="post" role="form" enctype="multipart/form-data">
                                <input type="hidden" name="_token" value="{{csrf_token()}}">
                                <div class="col-md-8">

                                    <div class="panel panel-default btn-squared">

                                        <div class="panel-body">

                                            <div class="col-md-6">

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Name</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" name="campaign_name">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Title</strong>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" name="campaign_title">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Requster Select</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <select id="form-field-select-3" class="form-control search-select" name="campaign_requester_id">
                                                            <option value="">&nbsp;Please Select a Requster</option>

                                                            @if(!empty($all_requester))
                                                            @foreach($all_requester as $key =>$list)
                                                                <option value="{{$list->id}}">{{$list->requester_name}}  {{$list->requester_mobile}}</option>
                                                            @endforeach
                                                            @endif

                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Category </strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <select id="form-field-select-3" class="form-control search-select" name="campaign_category">
                                                            <!-- <option value="">&nbsp;Please Select a Type</option> -->
                                                            @if(!empty($all_category))
                                                            @foreach($all_category as $key =>$value)
                                                                <option value="{{$value->id}}">{{$value->category_name}}</option>
                                                            @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>
 
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong> Create Date</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" name="campaign_create_date" value="{{date("m-d-y")}}" readonly="">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong> Start Date</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="date" class="form-control" name="campaign_start_date">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong> End Date</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="date" class="form-control" name="campaign_end_date">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Num of days</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="number" class="form-control" name="campaign_num_of_days">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <div class="col-sm-4">
                                                    </div>
                                                    <label class="checkbox-inline col-sm-7">
                                                        <input type="checkbox" value="1" class="grey" name="is_conditional_question">
                                                        <strong>Is conditional campaign? </strong>
                                                    </label>
                                                </div>

                                                <div class="form-group">
                                                    <div class="col-sm-4">
                                                    </div>
                                                    <label class="checkbox-inline col-sm-7">
                                                        <input type="checkbox" value="1" class="grey" name="is_paid_campaign">
                                                        <strong>Is paid campaign? </strong>
                                                    </label>
                                                </div>
                                                                                                                                        
                                                <div class="form-group">
                                                    <div class="col-sm-4">
                                                    </div>
                                                    <label class="checkbox-inline col-sm-7">
                                                        <input type="checkbox" value="1" class="grey" name="is_hidden_campaign">
                                                        <strong>Is hidden campaign? </strong>
                                                    </label>
                                                </div>

                                                <div class="form-group">
                                                    <div class="col-sm-4">
                                                    </div>
                                                    <label class="checkbox-inline col-sm-7">
                                                        <input type="checkbox" value="1" class="grey" name="campaign_is_in_general">
                                                        <strong>Is in general? </strong>
                                                    </label>
                                                </div>

                                                <div class="form-group">
                                                    <div class="col-sm-4">
                                                    </div>
                                                    <label class="checkbox-inline col-sm-7">
                                                        <input type="checkbox" value="1" class="grey" name="is_disclose">
                                                        <strong>Is anonymous? </strong>
                                                    </label>
                                                </div>

                                                <div class="form-group">
                                                    <div class="col-sm-4">
                                                    </div>
                                                    <label class="checkbox-inline col-sm-7">
                                                        <input type="checkbox" value="1" class="grey" name="is_kiosk">
                                                        <strong>For Kiosk? </strong>
                                                    </label>
                                                </div>

                                            </div>

                                            <div class="col-md-6">
                                                    
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign For</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <select id="form-field-select-3" class="form-control search-select" name="campaign_for">
                                                            <option value="both">Both</option>
                                                            <option value="surveyer">Surveyor</option>
                                                            <option value="individual">Individual</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Target User Type </strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <select id="form-field-select-3" class="form-control search-select" name="target_user_type">
                                                            <option value="all">All</option>
                                                            <option value="msisdn">Msisdn</option>
                                                            <option value="verified-msisdn">Verified Msisdn</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Cost</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="number" class="form-control" name="campaign_total_cost">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Target User</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="number" class="form-control" name="campaign_target_user">
                                                    </div>
                                                </div>


                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Physical Prize</strong>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" name="campaign_physical_prize">
                                                    </div>
                                                </div>


                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Zone Dertails</strong>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" name="campaign_zone">
                                                    </div>
                                                </div>


                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Number Of Zone</strong>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="number" class="form-control" name="campaign_total_num_of_zone">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Description</strong>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <textarea name="campaign_description" class="form-control" cols="10" rows="5"></textarea>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">
                                                        <strong>Campaign Image </strong>(Ratio: 480x270)
                                                    </label>
                                                    <div class="col-sm-8">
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

                                            </div>

                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="panel panel-default btn-squared">

                                        <div class="panel-body">

                                            <div class="row" style="padding-left:20px; height: 685px; overflow: auto;">
                                                <div class="col-md-12">
                                                    <table>

                                                        <tr>
                                                            <td colspan="2" class="text-center"><h4>{{isset($category_info->template_category_name)? $category_info->template_category_name." Category Demo Question List" : 'Please Select Valid Category For Question'}}</h4></td>
                                                        </tr>

                                                        @if(!empty($all_demo_question))
                                                            @foreach ($all_demo_question as $key => $value)
                                                            <tr>
                                                                <td><input type="checkbox" value="{{isset($value->id)? $value->id : ''}}" class="grey" name="all_question_id[]"></td>
                                                                <td style="padding-left: 20px;">
                                                                    <span> Question No : {{$key+1}} <input type="text" value="{{isset($value->question_title)? $value->question_title : ''}}" class="grey form-control" name="question_title[{{$value->id}}]"></span><br/>
                                                                    <span>Options : </span>
                                                                    @if(isset($value->question_option_1) && !empty($value->question_option_1))
                                                                        <input type="text" value="{{isset($value->question_option_1)? $value->question_option_1 : ''}}" class="grey form-control" style="align-content: left;" name="question_option_1[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_2) && !empty($value->question_option_2))
                                                                        <input type="text" value="{{isset($value->question_option_2)? $value->question_option_2 : ''}}" class="grey form-control" name="question_option_2[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_3) && !empty($value->question_option_3))
                                                                        <input type="text" value="{{isset($value->question_option_3)? $value->question_option_3 : ''}}" class="grey form-control" name="question_option_3[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_4) && !empty($value->question_option_4))
                                                                        <input type="text" value="{{isset($value->question_option_4)? $value->question_option_4 : ''}}" class="grey form-control" name="question_option_4[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_5) && !empty($value->question_option_5))
                                                                        <input type="text" value="{{isset($value->question_option_5)? $value->question_option_5 : ''}}" class="grey form-control" name="question_option_5[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_6) && !empty($value->question_option_6))
                                                                        <input type="text" value="{{isset($value->question_option_6)? $value->question_option_6 : ''}}" class="grey form-control" name="question_option_6[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_7) && !empty($value->question_option_7))
                                                                        <input type="text" value="{{isset($value->question_option_7)? $value->question_option_7 : ''}}" class="grey form-control" name="question_option_7[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_8) && !empty($value->question_option_8))
                                                                        <input type="text" value="{{isset($value->question_option_8)? $value->question_option_8 : ''}}" class="grey form-control" name="question_option_8[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_9) && !empty($value->question_option_9))
                                                                        <input type="text" value="{{isset($value->question_option_9)? $value->question_option_9 : ''}}" class="grey form-control" name="question_option_9[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_10) && !empty($value->question_option_10))
                                                                        <input type="text" value="{{isset($value->question_option_10)? $value->question_option_10 : ''}}" class="grey form-control" name="question_option_10[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    @if(isset($value->question_option_11) && !empty($value->question_option_11))
                                                                        <input type="text" value="{{isset($value->question_option_11)? $value->question_option_11 : ''}}" class="grey form-control" name="question_option_11[{{$value->id}}]"><br/>
                                                                    @endif
                                                                    <br/>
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


                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="col-sm-8">
                                        </div>
                                        <div class="col-sm-4 text-right">
                                            <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                                            <input class="btn btn-success btn-squared" name="submit" value="Save" type="submit">
                                        </div>
                                    </div>
                                </div>


                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('JScript')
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
                    },
                    all_question_id:{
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
@endsection