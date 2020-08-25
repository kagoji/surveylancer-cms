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
                </ul>
                <div class="tab-content">
                    <!-- PANEL FOR CREATE USER -->
                    <div id="age" class="tab-pane active">

					    <div class="row page_row">
					        <div class="col-md-12 alert alert-success dash_pad_0">

					            <div class="row page_row_dash">
					                <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($question_info->question_title)? $question_info->question_title : ''}}<br/> Option : {{isset($question_option)? $question_option : ''}}</a></strong></div>
					            </div>

					            <div class="row page_row_dash">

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

					            </div>
					                

					        </div>
					    </div>

                    </div>
                    <!-- END PANEL FOR CREATE USER -->
                    <!-- PANEL FOR ADMINS -->
                    <div id="profession" class="tab-pane">

					    <div class="row page_row">
					        <div class="col-md-12 alert alert-success dash_pad_0">

					            <div class="row page_row_dash">
					                <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($question_info->question_title)? $question_info->question_title : ''}}<br/> Option : {{isset($question_option)? $question_option : ''}}</a></strong></div>
					            </div>

					            <div class="row page_row_dash">

					                @if(!empty($question_answer_option_by_profession))
								        @foreach ($question_answer_option_by_profession as $key => $list)

						                    <div class="col-md-3">
						                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">

						                            <p class="report_name"> 
						                                <a href="#">Occupation : {{$list->participate_occupation}}</a>
						                            </p><br>
						                            @php
						                            	$occupation_count=$list->total;
						                                $category2_percent = round((($occupation_count / $question_answer_count)*100), 2);
						                            @endphp
						                            <p class="report_name"> 
						                                <a href="#">{{$category2_percent}}%</a>
						                            </p>
						                        </div>
						                    </div>
					                    
					                    @endforeach
					                @endif

					                @if(!empty($question_answer_anonymous_count))

					                    <div class="col-md-3">
					                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">

					                            <p class="report_name"> 
					                                <a href="#">Anonymous</a>
					                            </p><br>
					                            @php
					                                $category2_percent = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
					                            @endphp
					                            <p class="report_name"> 
					                                <a href="#">{{$category2_percent}}%</a>
					                            </p>
					                        </div>
					                    </div>

					                @endif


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