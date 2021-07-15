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

	@if(empty($report_detail_info))

	    <div class="row ">
	        <div class="col-sm-12">

	            <div class="tabbable">
	                <ul id="myTab" class="nav nav-tabs tab-bricky">
	                    <li class="active">
	                        <a>
	                            <i class="green fa fa-bell"></i>Question Details Report Genarate
	                        </a>
	                    </li>

	                </ul>
	                <div class="tab-content">
	                    <div class="tab-pane active">



						    <div class="row page_row">
						        <div class="col-md-12 alert alert-default dash_pad_0">

						            <div class="row page_row_dash">
						                <div class="col-md-12 text-center" style="color: #000000;">
						                	<strong>
						                		<a class="btn btn-teal question-report"  data-question-id="{{isset($_GET['question_id'])? $_GET['question_id'] : ''}}"  data-option-id="{{isset($_GET['option'])? $_GET['option'] : ''}}"> Generate Question Details Report </a>
						                	</strong>
						                </div>
						            </div>

						        </div>
						    </div>

						</div>
					</div>

				</div>

			</div>
		</div>

	@else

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
	                   	<li class="pull-right">
	                        <a class="btn btn-teal question-report"  data-question-id="{{isset($_GET['question_id'])? $_GET['question_id'] : ''}}"  data-option-id="{{isset($_GET['option'])? $_GET['option'] : ''}}"> Regenerate Question Details Report </a>
	                    </li>
	                </ul>
	                <div class="tab-content">


	                    <div id="age" class="tab-pane active">

						    <div class="row page_row">
						        <div class="col-md-12 alert alert-default dash_pad_0">

						            <div class="row page_row_dash">
						                <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($report_detail_info->option_details_question_title)? $report_detail_info->option_details_question_title : ''}}<br/> Option : {{isset($report_detail_info->option_details_option_title)? $report_detail_info->option_details_option_title : ''}}</a></strong></div>
						            </div>

	                                <div class="row">

	                                    <div class="col-md-12">
	                                        <div class="panel panel-default">
	                                            <div class="panel-heading">
	                                                <i class="fa fa-external-link-square"></i>
	                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Question : {{isset($report_detail_info->option_details_question_title)? $report_detail_info->option_details_question_title : ''}} &nbsp;&nbsp;&nbsp;&nbsp; Option : {{isset($report_detail_info->option_details_option_title)? $report_detail_info->option_details_option_title : ''}}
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
						                <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($report_detail_info->option_details_question_title)? $report_detail_info->option_details_question_title : ''}}<br/> Option : {{isset($report_detail_info->option_details_option_title)? $report_detail_info->option_details_option_title : ''}}</a></strong></div>
						            </div>

	                                <div class="row">

	                                    <div class="col-md-12">
	                                        <div class="panel panel-default">
	                                            <div class="panel-heading">
	                                                <i class="fa fa-external-link-square"></i>
	                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Question : {{isset($report_detail_info->option_details_question_title)? $report_detail_info->option_details_question_title : ''}} &nbsp;&nbsp;&nbsp;&nbsp; Option : {{isset($report_detail_info->option_details_option_title)? $report_detail_info->option_details_option_title : ''}}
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
	                                                            @foreach ($question_answer_option_by_profession as $key2 => $value)
	                                                                @php
	                                                                    $age_count=$value->total;
	                                                                    $category_percent2 = round((($age_count / $question_answer_count)*100), 2);
	                                                                @endphp
	                                                                <tr>
	                                                                    <td class="hidden-xs">{{$key2+1}}</td>
	                                                                    <td>Occupation : {{$value->participate_occupation}}</td>
	                                                                    <td>{{isset($category_percent2)? $category_percent2 : ''}}%</td>
	                                                                </tr>

	                                                            @endforeach
	                                                        @endif

	                                                        @if(!empty($question_answer_anonymous_count))

	                                                            <tr>
	                                                                @php
	                                                                    $category_percent2 = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
	                                                                @endphp
	                                                                <td class="hidden-xs">{{isset($key2)? $key2+2 : ''}}</td>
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
	                                    <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($report_detail_info->option_details_question_title)? $report_detail_info->option_details_question_title : ''}}<br/> Option : {{isset($report_detail_info->option_details_option_title)? $report_detail_info->option_details_option_title : ''}}</a></strong></div>
	                                </div>

	                                <div class="row">

	                                    <div class="col-md-12">
	                                        <div class="panel panel-default">
	                                            <div class="panel-heading">
	                                                <i class="fa fa-external-link-square"></i>
	                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Question : {{isset($report_detail_info->option_details_question_title)? $report_detail_info->option_details_question_title : ''}} &nbsp;&nbsp;&nbsp;&nbsp; Option : {{isset($report_detail_info->option_details_option_title)? $report_detail_info->option_details_option_title : ''}}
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
	                                                            @foreach ($question_answer_option_by_gender as $key3 => $value)
	                                                                @php
	                                                                    $age_count=$value->total;
	                                                                    $category_percent3 = round((($age_count / $question_answer_count)*100), 2);
	                                                                @endphp
	                                                                <tr>
	                                                                    <td class="hidden-xs">{{$key3+1}}</td>
	                                                                    <td>Gender : {{$value->participate_gender}}</td>
	                                                                    <td>{{isset($category_percent3)? $category_percent3 : ''}}%</td>
	                                                                </tr>

	                                                            @endforeach
	                                                        @endif

	                                                        @if(!empty($question_answer_anonymous_count))

	                                                            <tr>
	                                                                @php
	                                                                    $category_percent3 = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
	                                                                @endphp
	                                                                <td class="hidden-xs">{{isset($key3)? $key3+2 : ''}}</td>
	                                                                <td>Anonymous</td>
	                                                                <td>{{isset($category_percent3)? $category_percent3 : ''}}%</td>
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
	                                    <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> Question : {{isset($report_detail_info->option_details_question_title)? $report_detail_info->option_details_question_title : ''}}<br/> Option : {{isset($report_detail_info->option_details_option_title)? $report_detail_info->option_details_option_title : ''}}</a></strong></div>
	                                </div>

	                                <div class="row">

	                                    <div class="col-md-12">
	                                        <div class="panel panel-default">
	                                            <div class="panel-heading">
	                                                <i class="fa fa-external-link-square"></i>
	                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Question : {{isset($report_detail_info->option_details_question_title)? $report_detail_info->option_details_question_title : ''}} &nbsp;&nbsp;&nbsp;&nbsp; Option : {{isset($report_detail_info->option_details_option_title)? $report_detail_info->option_details_option_title : ''}}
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
	                                                            @foreach ($question_answer_option_by_district as $key4 => $value)
	                                                                @php
	                                                                    $age_count=$value->total;
	                                                                    $category_percent4 = round((($age_count / $question_answer_count)*100), 2);
	                                                                @endphp
	                                                                <tr>
	                                                                    <td class="hidden-xs">{{$key4+1}}</td>
	                                                                    <td>District : {{$value->participate_district}}</td>
	                                                                    <td>{{isset($category_percent4)? $category_percent4 : ''}}%</td>
	                                                                </tr>

	                                                            @endforeach
	                                                        @endif

	                                                        @if(!empty($question_answer_anonymous_count))

	                                                            <tr>
	                                                                @php
	                                                                    $category_percent4 = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
	                                                                @endphp
	                                                                <td class="hidden-xs">{{isset($key4)? $key4+2 : ''}}</td>
	                                                                <td>Anonymous</td>
	                                                                <td>{{isset($category_percent4)? $category_percent4 : ''}}%</td>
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

	@endif

@endsection

@section('JScript')
<script>
    $(function () {
        var site_url = $('.site_url').val();

        // campaign report
        $('.question-report').on('click', function (e) {
            e.preventDefault();
            var question_id = $(this).data('question-id');
            var option = $(this).data('option-id');
            bootbox.dialog({
                message: "Are you sure to genarate report question details report?",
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
                                url: site_url+'/question/details/report/genarate?question_id='+question_id+'&&option='+option,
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


    });
</script>
@endsection