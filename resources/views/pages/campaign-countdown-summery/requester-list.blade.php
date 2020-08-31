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


    <div class="row ">
        <div class="col-sm-12">
            <div class="tabbable">

                <div class="panel-body">
                    <form method="get"  action="{{url('/requester/date/wise/survey/countdown')}}">

                        <div class="col-md-3">
                            <div class="form-group has-feedback ">
                                <label for="search_from">
                                    <strong>Search by Campaign : </strong>
                                </label>
                                <select class="form-control search-select" name="search_campaign_id">
                                    <option {{(isset($_GET['search_campaign_id']) && ($_GET['search_campaign_id']==0)) ? 'selected' : ''}} value="0">Select Campaign</option>

                                    @if(!empty($all_campaign) && count($all_campaign) > 0)
                                    @foreach($all_campaign as $key => $list)
                                        <option {{(isset($_GET['search_campaign_id']) && ($_GET['search_campaign_id'] == $list->id)) ? 'selected' : ''}} value="{{$list->id}}">{{$list->campaign_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-md-1" style="margin-top:25px;">
                            <div class="form-group">
                                <input type="submit" class="btn btn-primary btn-squared" value="Search">
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    @if(!empty($_GET['search_campaign_id']))
	    <div class="row ">
	        <div class="col-sm-12">

	            <div class="panel panel-default">
	                <div class="panel-heading">
	                    <i class="fa fa-external-link-square"></i>Campaign Countdown Summery
	                    <div class="panel-tools">
	                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
	                        <a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
	                    </div>
	                </div>
	                <div class="panel-body">
	                	<table class="table table-striped table-bordered table-hover table-full-width">
	                		<tr>
	                			<td>Campaign name: {{isset($campaign_info->campaign_title)? $campaign_info->campaign_title : ''}}</td>
	                			<td class="text-center">Start Date: {{isset($campaign_info->campaign_start_date)? $campaign_info->campaign_start_date : ''}}</td>
	                			<td class="text-center">End Date: {{isset($campaign_info->campaign_end_date)? $campaign_info->campaign_end_date : ''}}</td>
	                			<th class="text-center"><a href="{{url('/requester/add/date/wise/survey/countdown?search_campaign_id='.$_GET['search_campaign_id'])}}" class=" btn btn-primary">Process Data</a></th>
	                		</tr>
	                	</table>
	                </div>
	                <div class="panel-body">


	                    <table class="table table-striped table-bordered table-hover table-full-width" id="sample_4">
	                        <thead>
	                            <tr>
	                                <th class="hidden-xs">Sl</th>
	                                <th>Date</th>
	                                <th>Total Participate</th>
	                                <th>Total Field Participate</th>
	                                <th>Total Anonymous Participate</th>
	                            </tr>
	                        </thead>
	                        <tbody>

	                            @if(!empty($campaign_countdown_info))
	                                @foreach ($campaign_countdown_info as $key => $value)
	                                    <tr>
	                                        <td class="hidden-xs">{{$key+1}}</td>
	                                        <td>{{$value->countdown_date}}</td>
	                                        <td>{{isset($value->total_participate)? $value->total_participate : ''}}</td>
	                                        <td>{{isset($value->total_field_participate)? $value->total_field_participate : ''}}</td>
	                                        <td>{{isset($value->total_anonymous_participate)? $value->total_anonymous_participate : ''}}</td>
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

	        </div>
	    </div>
    @endif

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