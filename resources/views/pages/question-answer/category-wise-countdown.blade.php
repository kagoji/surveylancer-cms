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
                <ul class="nav nav-tabs tab-padding tab-space-3 tab-blue" id="myTab4">
                    <li class="active">
                        <a data-toggle="tab" href="#age">
                            Age Wise
                        </a>
                    </li>
                    <li>
                        <a data-toggle="tab" href="#profession">
                            Profession Wise
                        </a>
                    </li>
                    <li>
                        <a data-toggle="tab" href="#gender">
                            Gender
                        </a>
                    </li>
                    <li>
                        <a data-toggle="tab" href="#location">
                            Location
                        </a>
                    </li>
                </ul>
                <div class="tab-content">



                    <div id="age" class="tab-pane active">

					    <div class="row page_row">
					        <div class="col-md-12 alert alert-default dash_pad_0">

					            <div class="row page_row_dash">
					                <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($question_info->question_title)? $question_info->question_title : ''}}<br/> Option : {{isset($question_option)? $question_option : ''}}</a></strong></div>
					            </div>

					            <!-- <div class="row page_row_dash">

					                @if(!empty($question_answer_option_by_age))
								        @foreach ($question_answer_option_by_age as $key => $value)

						                    <div class="col-md-3" style="margin-top: 20px; padding-left: 50px;">
						                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">

						                            <p class="report_name"> 
						                                <a href="#">Age : {{$value->participate_age}}</a>
						                            </p><br>
						                            @php
						                            	$age_count=$value->total;
						                                $category_percent = round((($age_count / $question_answer_count)*100), 2);
						                            @endphp
						                            <p class="report_name"> 
						                                <a href="#">{{$category_percent}}%</a>
						                            </p>
						                        </div>
						                    </div>

					                    @endforeach
					                @endif


					                @if(!empty($question_answer_anonymous_count))

					                    <div class="col-md-3" style="margin-top: 20px; padding-left: 50px;">
					                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">

					                            <p class="report_name"> 
					                                <a href="#">Anonymous</a>
					                            </p><br>
					                            @php
					                                $category_percent = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
					                            @endphp
					                            <p class="report_name"> 
					                                <a href="#">{{$category_percent}}%</a>
					                            </p>
					                        </div>
					                    </div>

					                @endif

					            </div> -->


                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <i class="fa fa-external-link-square"></i>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Question : {{isset($question_info->question_title)? $question_info->question_title : ''}} &nbsp;&nbsp;&nbsp;&nbsp; Option : {{isset($question_option)? $question_option : ''}}
                                                <div class="panel-tools">
                                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
                                                    <a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
                                                </div>
                                            </div>
                                            <div class="panel-body">


                                                <table class="table table-striped table-bordered table-hover table-full-width" id="sample_4">
                                                    <thead>
                                                        <tr>
                                                            <th class="hidden-xs">Sl</th>
                                                            <th>Option</th>
                                                            <th>Answer Percantage</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @if(!empty($question_answer_option_by_age))
                                                            @foreach ($question_answer_option_by_age as $key => $value)
                                                                @php
                                                                    $age_count=$value->total;
                                                                    $category_percent = round((($age_count / $question_answer_count)*100), 2);
                                                                @endphp
                                                                <tr>
                                                                    <td class="hidden-xs">{{$key+1}}</td>
                                                                    <td>Age : {{$value->participate_age}}</td>
                                                                    <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                                </tr>

                                                            @endforeach
                                                        @endif

                                                        @if(!empty($question_answer_anonymous_count))

                                                            <tr>
                                                                @php
                                                                    $category_percent = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
                                                                @endphp
                                                                <td class="hidden-xs">{{isset($key)? $key+2 : ''}}</td>
                                                                <td>Anonymous</td>
                                                                <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                            </tr>

                                                        @endif

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- end: DYNAMIC TABLE PANEL -->
                                    </div>
                                </div>
					                

					        </div>
					    </div>

                    </div>




                    <div id="profession" class="tab-pane">

					    <div class="row page_row">
					        <div class="col-md-12 alert alert-default dash_pad_0">

					            <div class="row page_row_dash">
					                <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($question_info->question_title)? $question_info->question_title : ''}}<br/> Option : {{isset($question_option)? $question_option : ''}}</a></strong></div>
					            </div>

                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <i class="fa fa-external-link-square"></i>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Question : {{isset($question_info->question_title)? $question_info->question_title : ''}} &nbsp;&nbsp;&nbsp;&nbsp; Option : {{isset($question_option)? $question_option : ''}}
                                                <div class="panel-tools">
                                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
                                                    <a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
                                                </div>
                                            </div>
                                            <div class="panel-body">


                                                <table class="table table-striped table-bordered table-hover table-full-width" id="sample_5">
                                                    <thead>
                                                        <tr>
                                                            <th class="hidden-xs">Sl</th>
                                                            <th>Option</th>
                                                            <th>Answer Percantage</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @if(!empty($question_answer_option_by_profession))
                                                            @foreach ($question_answer_option_by_profession as $key => $value)
                                                                @php
                                                                    $age_count=$value->total;
                                                                    $category_percent = round((($age_count / $question_answer_count)*100), 2);
                                                                @endphp
                                                                <tr>
                                                                    <td class="hidden-xs">{{$key+1}}</td>
                                                                    <td>Occupation : {{$value->participate_occupation}}</td>
                                                                    <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                                </tr>

                                                            @endforeach
                                                        @endif

                                                        @if(!empty($question_answer_anonymous_count))

                                                            <tr>
                                                                @php
                                                                    $category_percent2 = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
                                                                @endphp
                                                                <td class="hidden-xs">{{isset($key)? $key+2 : ''}}</td>
                                                                <td>Anonymous</td>
                                                                <td>{{isset($category_percent2)? $category_percent2 : ''}}%</td>
                                                            </tr>

                                                        @endif

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- end: DYNAMIC TABLE PANEL -->
                                    </div>
                                </div>
                                    
					                

					        </div>
					    </div>

                    </div>



                    <div id="gender" class="tab-pane">

                        <div class="row page_row">
                            <div class="col-md-12 alert alert-default dash_pad_0">

                                <div class="row page_row_dash">
                                    <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($question_info->question_title)? $question_info->question_title : ''}}<br/> Option : {{isset($question_option)? $question_option : ''}}</a></strong></div>
                                </div>

                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <i class="fa fa-external-link-square"></i>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Question : {{isset($question_info->question_title)? $question_info->question_title : ''}} &nbsp;&nbsp;&nbsp;&nbsp; Option : {{isset($question_option)? $question_option : ''}}
                                                <div class="panel-tools">
                                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
                                                    <a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
                                                </div>
                                            </div>
                                            <div class="panel-body">


                                                <table class="table table-striped table-bordered table-hover table-full-width" id="sample_6">
                                                    <thead>
                                                        <tr>
                                                            <th class="hidden-xs">Sl</th>
                                                            <th>Option</th>
                                                            <th>Answer Percantage</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @if(!empty($question_answer_option_by_gender))
                                                            @foreach ($question_answer_option_by_gender as $key => $value)
                                                                @php
                                                                    $age_count=$value->total;
                                                                    $category_percent = round((($age_count / $question_answer_count)*100), 2);
                                                                @endphp
                                                                <tr>
                                                                    <td class="hidden-xs">{{$key+1}}</td>
                                                                    <td>Gender : {{$value->participate_gender}}</td>
                                                                    <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                                </tr>

                                                            @endforeach
                                                        @endif

                                                        @if(!empty($question_answer_anonymous_count))

                                                            <tr>
                                                                @php
                                                                    $category_percent = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
                                                                @endphp
                                                                <td class="hidden-xs">{{isset($key)? $key+2 : ''}}</td>
                                                                <td>Anonymous</td>
                                                                <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                            </tr>

                                                        @endif

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- end: DYNAMIC TABLE PANEL -->
                                    </div>
                                </div>
                                    

                            </div>
                        </div>

                    </div>


                    <div id="location" class="tab-pane">

                        <div class="row page_row">
                            <div class="col-md-12 alert alert-default dash_pad_0">

                                <div class="row page_row_dash">
                                    <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($question_info->question_title)? $question_info->question_title : ''}}<br/> Option : {{isset($question_option)? $question_option : ''}}</a></strong></div>
                                </div>

                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <i class="fa fa-external-link-square"></i>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Question : {{isset($question_info->question_title)? $question_info->question_title : ''}} &nbsp;&nbsp;&nbsp;&nbsp; Option : {{isset($question_option)? $question_option : ''}}
                                                <div class="panel-tools">
                                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
                                                    <a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
                                                </div>
                                            </div>
                                            <div class="panel-body">


                                                <table class="table table-striped table-bordered table-hover table-full-width" id="sample_7">
                                                    <thead>
                                                        <tr>
                                                            <th class="hidden-xs">Sl</th>
                                                            <th>Option</th>
                                                            <th>Answer Percantage</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @if(!empty($question_answer_option_by_district))
                                                            @foreach ($question_answer_option_by_district as $key => $value)
                                                                @php
                                                                    $age_count=$value->total;
                                                                    $category_percent = round((($age_count / $question_answer_count)*100), 2);
                                                                @endphp
                                                                <tr>
                                                                    <td class="hidden-xs">{{$key+1}}</td>
                                                                    <td>District : {{$value->participate_district}}</td>
                                                                    <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                                </tr>

                                                            @endforeach
                                                        @endif

                                                        @if(!empty($question_answer_anonymous_count))

                                                            <tr>
                                                                @php
                                                                    $category_percent = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
                                                                @endphp
                                                                <td class="hidden-xs">{{isset($key)? $key+2 : ''}}</td>
                                                                <td>Anonymous</td>
                                                                <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                            </tr>

                                                        @endif

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- end: DYNAMIC TABLE PANEL -->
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
<script>
    $(function () {
        var site_url = $('.site_url').val();
        $('#user-form').validate({
            rules: {
                name: {
                    required: true
                },
                email: {
                    required: true,
                    email: true
                },
                user_mobile: {
                    required: true
                },
                user_type: {
                    required:true
                },
                password : {
                    minlength : 4,
                    required : true
                },
                confirm_password : {
                    required : true,
                    minlength : 4,
                    equalTo : "#password"
                },
                user_role: {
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
        $('.user_status').on('click', function (e) {
            e.preventDefault();
            var id = $(this).data('user-id');
            var value = $(this).data('status');
            if(value == "active") {
                bootbox.dialog({
                    message: "Are you sure you want to Active this user ?",
                    title: "<i class='glyphicon glyphicon-eye-open'></i> Active !",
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
                                    url: site_url+'/admin/change/user/status/'+id+'/'+value,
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
                    message: "Are you sure you want to Deactivate this user ?",
                    title: "<i class='glyphicon glyphicon-eye-close'></i> Deactivate !",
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
                                    url: site_url+'/admin/change/user/status/'+id+'/'+value,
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
    });
</script>
@endsection