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


    <style type="text/css">

    </style>

    <div class="row ">
        <div class="col-sm-12">
            <div class="tabbable">

                <div class="panel-body">
                    <form method="get"  action="{{url('/question/campaign/participate/countdown')}}">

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

        <div class="row page_row">
    		<div class="col-md-12">
    			<div class="col-md-12 alert alert-success dash_pad_0">
    				<div class="row page_row_dash">

                        <div class="col-md-10 text-center" style="color: #000000;">
                        	<strong>
                        		<!-- <a class="btn btn-purple"> -->
	                        		<h4>Survey result</h4>
	                        	<!-- </a> -->
                        	<strong>
                        </div>
                        <div class="col-md-2 text-center">
                            <a href="{{url('question/campaign/participate/countdown?search_campaign_id='.$_GET['search_campaign_id'].'&chart=piechart')}}" class="btn btn-purple">
                                <i class="fas fa-chart-pie"></i>Pie
                            </a>
                            <a href="{{url('question/campaign/participate/countdown?search_campaign_id='.$_GET['search_campaign_id'].'&chart=barchart')}}" class="btn btn-purple">
                                <i class="fas fa-chart-bar"></i>Bar
                            </a>
                            <a href="{{url('question/campaign/participate/countdown?search_campaign_id='.$_GET['search_campaign_id'].'&chart=linechart')}}" class="btn btn-purple">
                                <i class="fal fa-chart-line"></i> Line
                            </a>
                            <a href="{{url('/admin/campaign/excel/'.$_GET['search_campaign_id'])}}" class="btn btn-purple">
                                <!-- <i class="fa fa-file-excel-o" aria-hidden="true"></i>  -->
                                Excel
                            </a>
                        </div>


                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">Target</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($target_info->campaign_target_user)? $target_info->campaign_target_user : ''}}</a>
                                </p>
                            </div>
                        </div>

    					<div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
    						<div class="report_view reprt_color_1 cursor dashborad_menus centered">
    							<p class="report_name">	
    								<a href="#">Total Response Participate</a>
    							</p><br>
    							<p class="report_name">	
    								<a href="#">{{isset($total_participate)? $total_participate : 0}}</a>
    							</p>
    						</div>
    					</div>




                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">Response Rate</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($response_rate)? $response_rate : 0}}%</a>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">Total Assign Surveyor</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($total_assign_surveyer)? $total_assign_surveyer : '0'}}</a>
                                </p>
                            </div>
                        </div>

                    </div>

    			</div>
    		</div>
    	</div>

    	<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    	<div class="row page_row">
    		<!-- <div class="col-md-6">
   				<div id="piechart" style="width: 900px; height: 500px;"></div>
    		</div> -->

			@if(!empty($question_summery))
			@foreach($question_summery as $key => $list)

			    <!-- ####piechart###### -->
			    <script type="text/javascript">
			      google.charts.load('current', {'packages':['corechart']});
			      google.charts.setOnLoadCallback(drawChart<?php echo $key; ?>);

			      function drawChart<?php echo $key; ?>() {

			        var data = google.visualization.arrayToDataTable([
			          ['Option', 'Answer'],
			          ['<?php echo $list['question_option_1']; ?>', <?php echo $list['question_answer_option_1']; ?>],
			          ['<?php echo $list['question_option_2']; ?>', <?php echo $list['question_answer_option_2']; ?>],
			          ['<?php echo $list['question_option_3']; ?>', <?php echo $list['question_answer_option_3']; ?>],
			          ['<?php echo $list['question_option_4']; ?>', <?php echo $list['question_answer_option_4']; ?>]
			          // ['<?php echo $list['question_option_new']; ?>',    <?php echo $list['question_answer_text_value']; ?>],
			        ]);

			        var options = {
			          // title: '<?php echo $list['question_title']; ?>'
			        };

			        var chart = new google.visualization.PieChart(document.getElementById('piechart<?php echo $key; ?>'));

			        chart.draw(data, options);
			      }
			    </script>
			    <!-- ####end piechart###### -->


				<!-- ####columnbarchart###### -->

			    <script type="text/javascript">
			      google.charts.load('current', {'packages':['bar']});
			      google.charts.setOnLoadCallback(drawStuff<?php echo $key; ?>);

			      function drawStuff<?php echo $key; ?>() {
			        var data = new google.visualization.arrayToDataTable([
			          ['Option', 'Answer', { role: "style" } ],
			          ["<?php echo $list['question_option_1']; ?>", <?php echo $list['question_answer_option_1']; ?>, "#b87333"],
			          ["<?php echo $list['question_option_2']; ?>", <?php echo $list['question_answer_option_2']; ?>, "silver"],
			          ["<?php echo $list['question_option_3']; ?>", <?php echo $list['question_answer_option_3']; ?>, "gold"],
			          ["<?php echo $list['question_option_4']; ?>", <?php echo $list['question_answer_option_4']; ?>, "#b87333"]
			          // ['<?php echo $list['question_option_new']; ?>', <?php echo $list['question_answer_text_value']; ?>, "#b87333"]
			        ]);


			        var options = {
			          width: 600,
			          legend: { position: 'none' },
			          chart: {
			            // title: '<?php echo $list['question_title']; ?>'
			           },
			          axes: {
			            x: {
			              0: { 
			              	side: 'top', 
			              	label: 'Option'
			              }
			            }
			          },
			          bar: { groupWidth: "90%" }
			        };

			        var chart = new google.charts.Bar(document.getElementById('top_x_div<?php echo $key; ?>'));
			        chart.draw(data, google.charts.Bar.convertOptions(options));
			      };
			    </script>

				<!-- ####end columnbarchart###### -->

				<!-- ####linechart###### -->
			    <script type="text/javascript">
			      google.charts.load('current', {'packages':['corechart']});
			      google.charts.setOnLoadCallback(drawChart<?php echo $key; ?>);

			      function drawChart<?php echo $key; ?>() {
			        var data = google.visualization.arrayToDataTable([
			          ['Option', 'Answer'],
			          ["<?php echo $list['question_option_1']; ?>", <?php echo $list['question_answer_option_1']; ?>],
			          ["<?php echo $list['question_option_2']; ?>", <?php echo $list['question_answer_option_2']; ?>],
			          ["<?php echo $list['question_option_3']; ?>", <?php echo $list['question_answer_option_3']; ?>],
			          ["<?php echo $list['question_option_4']; ?>", <?php echo $list['question_answer_option_4']; ?>]
			          // ["<?php echo $list['question_option_new']; ?>", <?php echo $list['question_answer_text_value']; ?>]
			        ]);

			        var options = {
			          // title: '<?php echo $list['question_title']; ?>',
			          curveType: 'function',
			          legend: { position: 'bottom' }
			        };

			        var chart = new google.visualization.LineChart(document.getElementById('curve_chart<?php echo $key; ?>'));

			        chart.draw(data, options);
			      }
			    </script>
				<!-- ####end linechart###### -->


	    		<div class="col-md-6">

						<div class="row">

							<div class="col-md-12">
								<div class="panel panel-default">
									<div class="panel-heading">
										<i class="fa fa-external-link-square"></i>
										&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{$list['question_title']}}
										<div class="panel-tools">
											<a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
											<a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
										</div>
									</div>
									<div class="panel-body">

    									@if(!empty($_GET['chart']) && ($_GET['chart'] == 'barchart'))
	   										<div id="top_x_div<?php echo $key; ?>" style="width: 100% !important; height: 500px; align-content: center;">barchart_values<?php echo $key; ?></div><br/>
    									@elseif(!empty($_GET['chart']) && ($_GET['chart'] == 'linechart'))
	   										<div id="curve_chart<?php echo $key; ?>" style="width: 100%; height: 500px"></div>
    									@elseif(!empty($_GET['chart']) && ($_GET['chart'] == 'piechart'))
	   										<div id="piechart<?php echo $key; ?>" style="width: 100%; height: 500px; align-content: center;"></div>
    									@else
	   										<div id="piechart<?php echo $key; ?>" style="width: 100%; height: 500px; align-content: center;"></div>
    									@endif



										<!-- <table class="table table-striped table-bordered table-hover table-full-width" id="sample_<?php echo $key+3; ?>"> -->
										<table class="table table-striped table-bordered table-hover table-full-width">
											<thead>
												<tr>
													<th class="hidden-xs">Sl</th>
													<th>Option</th>
													<th>Answer</th>
													<th>Answer Percantage</th>
												</tr>
											</thead>
											<tbody>

    										@if(isset($list['question_option_1']) && !empty($list['question_option_1']))
												
												<tr>
													<td class="hidden-xs">1</td>
													<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_1'])? $list['question_option_1'] : ''}}</a></td>
													<td>{{isset($list['question_answer_option_1'])? $list['question_answer_option_1'] : ''}}</td>
													<td>{{isset($list['option_1_percent'])? $list['option_1_percent'] : '0'}}%</td>
												</tr>

											@endif
    										@if(isset($list['question_option_2']) && !empty($list['question_option_2']))

												<tr>
													<td class="hidden-xs">2</td>
													<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_2'])? $list['question_option_2'] : ''}}</a></td>
													<td>{{isset($list['question_answer_option_2'])? $list['question_answer_option_2'] : ''}}</td>
													<td>{{isset($list['option_2_percent'])? $list['option_2_percent'] : '0'}}%</td>
												</tr>

											@endif
    										@if(isset($list['question_option_3']) && !empty($list['question_option_3']))

												<tr>
													<td class="hidden-xs">3</td>
													<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_3'])? $list['question_option_3'] : ''}}</a></td>
													<td>{{isset($list['question_answer_option_3'])? $list['question_answer_option_3'] : ''}}</td>
													<td>{{isset($list['option_3_percent'])? $list['option_3_percent'] : '0'}}%</td>
												</tr>

											@endif
    										@if(isset($list['question_option_4']) && !empty($list['question_option_4']))
    										
												<tr>
													<td class="hidden-xs">4</td>
													<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_4'])? $list['question_option_4'] : ''}}</a></td>
													<td>{{isset($list['question_answer_option_4'])? $list['question_answer_option_4'] : ''}}</td>
													<td>{{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%</td>
												</tr>

											@endif
    										@if(isset($list['question_option_new']) && !empty($list['question_option_new']))
												<!-- <tr>
													<td class="hidden-xs">5</td>
													<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_new'])? $list['question_option_new'] : ''}}</a></td>
													<td>{{isset($list['question_answer_text_value'])? $list['question_answer_text_value'] : ''}}</td>
													<td>{{isset($list['optional_percent'])? $list['optional_percent'] : '0'}}%</td>
												</tr> -->
											@endif

											</tbody>
										</table>
									</div>
								</div>
								<!-- end: DYNAMIC TABLE PANEL -->
							</div>
						</div>

	    		</div>




    		@endforeach
    		@endif

    	</div>


    	<div class="row page_row">
    		<div class="col-md-12">
    			<div class="col-md-12 alert alert-success dash_pad_0">
    				<div class="row page_row_dash">


                        <div class="col-md-10 text-center" style="color: #000000;"><strong><a class="btn btn-purple">Target : {{isset($target_info->campaign_target_user)? $target_info->campaign_target_user : ''}}</a><strong></div>
                        <div class="col-md-2 text-center">
                            <a href="{{url('/admin/campaign/excel/'.$_GET['search_campaign_id'])}}" class="btn btn-purple">
                                <i class="fa fa-file-excel-o" aria-hidden="true"></i> Excel
                            </a>
                        </div>
    					<div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
    						<div class="report_view reprt_color_1 cursor dashborad_menus centered">
    							<p class="report_name">	
    								<a href="#">Total Participate</a>
    							</p><br>
    							<p class="report_name">	
    								<a href="#">{{isset($total_participate)? $total_participate : 0}} ({{isset($total_assign_surveyer)? $total_assign_surveyer : '0'}})</a>
    							</p>
    						</div>
    					</div>



                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">Total Valid Participate</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($total_valid_participate)? $total_valid_participate : '0'}}</a>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">Total Field Participate</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($total_field_participate)? $total_field_participate : 0}}</a>
                                </p>
                            </div>
                        </div>


                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">Total Individual Participate</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{(isset($total_participate)? $total_participate : 0) - (isset($total_field_participate)? $total_field_participate : 0)}}</a>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">Total Anonymous Participate</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($total_anonymous_participate)? $total_anonymous_participate : 0}}</a>
                                </p>
                            </div>
                        </div>


                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">Total Hidden Participate</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($total_hidden_participate)? $total_hidden_participate : '0'}}</a>
                                </p>
                            </div>
                        </div>


                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">Total Assign Surveyor</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($total_assign_surveyer)? $total_assign_surveyer : '0'}}</a>
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="row page_row_dash" style="margin-top: 50px;">

    					@if(!empty($numberOfQuestions))
    					@foreach($numberOfQuestions as $key => $list)

    						<div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                                <a href="{{url('/admin/campaign/participate/question-'.$list->answer_question_id)}}" class="btn">
        							<div class="report_view reprt_color_1 cursor dashborad_menus centered">
        								<p class="report_name">	
        									{{$list->question_answer_title}} 
        								</p><br>

        								<p class="report_name">	
        									<a href="#">{{$list->num}}</a>
        								</p>
        							</div>
                                </a>
    						</div>

    					@endforeach
    					@endif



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
        })
    </script>
@endsection