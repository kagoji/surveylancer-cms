@extends('layout.master')
@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/chartCustom.css') }}" type="text/css" />

<div class="campBody">
	<div class="campTabBody">
		<div class="container">
			<div class="row m-35 pc-40">
				<div class="col-sm-6 col-xs-12 p-35 pc-40">
					<div class="tabbable">
						<div class="panel-body">
							<form method="get" action="{{url('/campaign/final/report')}}">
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
									<div class="col-md-8">
										<div class="form-group has-feedback ">
											<label for="search_from">
												<strong>Search by Campaign : </strong>
											</label>
											<div class="selectWrap">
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
									</div>
									<div class="col-md-4" style="margin-top:25px;">
										<div class="form-group">
											<input type="submit" class="btn btn-primary btn-squared btnSubmit" value="Search">
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-xs-12 p-35 pc-40">
					<div class="panel-body campainTab">
						<div class="form-group">
							<label for="search_from">
								<strong> &nbsp; </strong>
							</label>
							@if(!empty($_GET['search_campaign_id']))
								<ul class="nav nav-tabs">
									<li role="presentation" class="active">
										<a href="{{url('campaign/final/report')}}">
											<span data-toggle="tooltip" title="Overall report of the survey.">General</span>
										</a>
									</li>
									<li role="presentation"><a href="{{url('/final/nps/report')}}">
										<span data-toggle="tooltip" title="Several analytical reports.">Analytical</span>
									</a></li>
								</ul>
							@endif
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	@if(!empty($_GET['search_campaign_id']))

	<!-- Tab panes -->
	<div class="tab-content surveyResultTabContent">
		<div role="tabpanel" class="tab-pane generalTabContent active" id="General">
			<div class="tabBodyWrap">


				<div class="surveyResultBody">
					<div class="container">
						<div class="row pc-40">
							<div class="col-xs-12 pc-40">
								<h2 class="Title">{{isset($report_info->report_campaign_title)? $report_info->report_campaign_title : ''}} </h1>
									<h3 class="secTitle">Survey Results </h3>
							</div>
						</div>
						<div class="row m-35 pc-40">
							<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
								<div class="row">
									<div class="col-md-6 col-sm-12 col-xs-12">
										<div class="singleBox bgGray br20 p20">
											<h1 class="singleBoxTitle">{{isset($report_info->completaion_status)? $report_info->completaion_status : 0}}%</h1>
											<h5 class="singleBoxSubTitle">Completation Status</h5>
											<div class="icon">
												<img src="{{asset('assets/images/sustainability.png')}}" alt="icon" class="img-responsive">
											</div>
										</div>
									</div>
									<div class="col-md-6 col-sm-12 col-xs-12">
										<div class="singleBox bgGray br20 p20">
											<h1 class="singleBoxTitle">{{isset($report_info->number_of_participant)? $report_info->number_of_participant : ''}}</h1>
											<h5 class="singleBoxSubTitle">Number of Participant</h5>
											<div class="icon">
												<img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon" class="img-responsive">
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
								<div class="singleBox bgGray br20 SurveyorCountBoxContent">
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($report_info->individual_participant)? $report_info->individual_participant : ''}}</h3>
										<p class="SurveyorType text-center">Individual Surveyor</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($report_info->surveyer_participant)? $report_info->surveyer_participant : ''}}</h3>
										<p class="SurveyorType text-center">Through Field Surveyor</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($report_info->anonymous_participant)? $report_info->anonymous_participant : ''}}</h3>
										<p class="SurveyorType text-center">Anonymous</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($report_info->hidden_participant)? $report_info->hidden_participant : ''}}</h3>
										<p class="SurveyorType text-center">Hidden Surveyor</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($report_info->valid_participant)? $report_info->valid_participant : ''}}</h3>
										<p class="SurveyorType text-center">Valid Surveyor</p>
									</div>
								</div>
							</div>
						</div>
						<div class="row m-35 pc-40">
							<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
								<div class="row">
									<div class="col-md-3 col-sm-6 col-xs-12">
										<div class="singleBox bgGray br20 SurveyorCountBoxContent">
											<div class="SurveyorCountBox">
												<h3 class="SurveyorTitle text-center">{{isset($ago)? $ago : ''}}</h3>
												<p class="SurveyorType text-center">Days ago <br> Survey Started</p>
											</div>
										</div>
									</div>
									<div class="col-md-3 col-sm-6 col-xs-12">
										<div class="singleBox bgGray br20 SurveyorCountBoxContent">
											<div class="SurveyorCountBox">
												<h3 class="SurveyorTitle text-center">{{isset($left)? $left : ''}}</h3>
												<p class="SurveyorType text-center">Days <br> Time Left</p>
											</div>
										</div>
									</div>
									<div class="col-md-6 col-sm-6 col-xs-12">
										<div class="singleBox bgGray br20 SurveyorCountBoxContent">
											<div class="SurveyorCountBox text-center">
												<h3 class="SurveyorTitle">{{isset($report_info->target_participant)? $report_info->target_participant : ''}}</h3>
												<p class="SurveyorType">Target Number of Survey</p>
												<p class="SurveyorType"> Assign Surveyer : {{isset($report_info->assign_surveyer)? $report_info->assign_surveyer : ''}}</p>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
								<div class="singleBox bgGray br20 SurveyorCountBoxContent">
									<div class="SurveyorCountBox reportDate">
										<h3 class="SurveyorTitle text-center">{{isset($report_info->updated_at)? date("d M", strtotime($report_info->updated_at)) : ''}}</h3>
										<p class="SurveyorType text-center"> <small>{{isset($report_info->updated_at)? date("Y", strtotime($report_info->updated_at)) : ''}}</small> <br> Report Date</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($report_info->survey_start_date)? date("d M", strtotime($report_info->survey_start_date)) : ''}}</h3>
										<p class="SurveyorType text-center"> <small>{{isset($report_info->survey_start_date)? date("Y", strtotime($report_info->survey_start_date)) : ''}}</small> <br> Survey Start Date</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($report_info->survey_end_date)? date("d M", strtotime($report_info->survey_end_date)) : ''}}</h3>
										<p class="SurveyorType text-center"> <small>{{isset($target_info->survey_end_date)? date("Y", strtotime($report_info->survey_end_date)) : ''}}</small> <br> Survey End Date</p>
									</div>
								</div>
							</div>
						</div>
						<div class="row m-35 pc-40">
							<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
								<h3 class="secTitle">Survey Report: Question pro: Sample Customer <br> Satisfaction Survey</h3>
							</div>
							<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
								<div class="graphTypeWrap">
									<h3 class="secTitle">Select Graph Type</h3>
									<div class="graphTabContent">
										<ul class="nav nav-tabs" role="tablist">
											<li role="presentation" class="active"><a href="#Pie" aria-controls="Pie" role="tab" data-toggle="tab">Pie</a></li>
											<li role="presentation"><a href="#Bar" aria-controls="Bar" role="tab" data-toggle="tab">Bar</a></li>
											<li role="presentation"><a href="#Line" aria-controls="Line" role="tab" data-toggle="tab">Line</a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>


				<!-- <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script> -->
    			<script src="{{asset('charts/loader.js')}}"></script>
				<div class="chartMainBody">
					<div class="container">
						<div class="row">
							<div class="col-xs-12 p-70">
								<div class="tab-content">

									<div role="tabpanel" class="tab-pane active" id="Pie">
										<div class="row mc-40">
											@if(!empty($report_details_info))
												@foreach($report_details_info as $key => $list)

													<!-- ####piechart###### -->
													<script type="text/javascript">
														google.charts.load('current', {
															'packages': ['corechart']
														});
														google.charts.setOnLoadCallback(drawChart<?php echo $key; ?>);

														function drawChart<?php echo $key; ?>() {

															var data = google.visualization.arrayToDataTable([
																['Option', 'Answer'],
																['<?php echo $list->report_question_option_1; ?>', <?php echo $list->report_answer_option_1_count; ?>],
																['<?php echo $list->report_question_option_2; ?>', <?php echo $list->report_answer_option_2_count; ?>],
																['<?php echo $list->report_question_option_3; ?>', <?php echo $list->report_answer_option_3_count; ?>],
																['<?php echo $list->report_question_option_4; ?>', <?php echo $list->report_answer_option_4_count; ?>],
																['<?php echo $list->report_question_option_5; ?>', <?php echo $list->report_answer_option_5_count; ?>],
																['<?php echo $list->report_question_option_6; ?>', <?php echo $list->report_answer_option_6_count; ?>],
																['<?php echo $list->report_question_option_7; ?>', <?php echo $list->report_answer_option_7_count; ?>],
																['<?php echo $list->report_question_option_8; ?>', <?php echo $list->report_answer_option_8_count; ?>],
																['<?php echo $list->report_question_option_9; ?>', <?php echo $list->report_answer_option_9_count; ?>],
																['<?php echo $list->report_question_option_10; ?>', <?php echo $list->report_answer_option_10_count; ?>],
																['<?php echo $list->report_question_option_11; ?>', <?php echo $list->report_answer_option_11_count; ?>]
															]);

															var options = {
																// title: '<?php echo $list->report_details_question_title; ?>',
																pieHole: 0.5,
															};

															var chart = new google.visualization.PieChart(document.getElementById('piechart<?php echo $key; ?>'));

															chart.draw(data, options);
														}
													</script>
													<!-- ####end piechart###### -->

													<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 pc-40 mb40">

														<div class="row">

															<div class="col-md-12">
																<div class="panel panel-default chartBody">
																	<div class="panel-heading">
																		<div class="qTitleWrap">
																			<div class="qnumber">Q<?php echo $key+1; ?></div>
																			<h3 class="qTitle">
																				{{$list->report_details_question_title}}
																			</h3>
																		</div>
																	</div>
																	<div class="panel-body">
																		<div id="piechart<?php echo $key; ?>" style="width: 100%; height: 350px; align-content: center;"></div>

																		<table class="table table-striped table-bordered table-hover table-full-width">
																			<thead>
																				<tr>
																					<th class="hidden-xs">Sl</th>
																					<th>Option</th>
																					<th>Answered</th>
																					<th>Answer Percantage</th>
																				</tr>
																			</thead>
																			<tbody>

																				@if(isset($list->report_question_option_1) && !empty($list->report_question_option_1))

																				<tr>
																					<td class="hidden-xs">1</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=1')}}" target="_blank">{{isset($list->report_question_option_1)? $list->report_question_option_1 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_1_count)? $list->report_answer_option_1_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_1_percentage)? $list->report_answer_1_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_1_percentage)? $list->report_answer_1_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif

																				@if(isset($list->report_question_option_2) && !empty($list->report_question_option_2))

																				<tr>
																					<td class="hidden-xs">2</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=2')}}" target="_blank">{{isset($list->report_question_option_2)? $list->report_question_option_2 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_2_count)? $list->report_answer_option_2_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_2_percentage)? $list->report_answer_2_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_2_percentage)? $list->report_answer_2_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif
																				@if(isset($list->report_question_option_3) && !empty($list->report_question_option_3))

																				<tr>
																					<td class="hidden-xs">3</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=3')}}" target="_blank">{{isset($list->report_question_option_3)? $list->report_question_option_3 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_3_count)? $list->report_answer_option_3_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_3_percentage)? $list->report_answer_3_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_3_percentage)? $list->report_answer_3_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif
																				@if(isset($list->report_question_option_4) && !empty($list->report_question_option_4))

																				<tr>
																					<td class="hidden-xs">4</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=4')}}" target="_blank">{{isset($list->report_question_option_4)? $list->report_question_option_4 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_4_count)? $list->report_answer_option_4_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_4_percentage)? $list->report_answer_4_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_4_percentage)? $list->report_answer_4_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif

																				@if(isset($list->report_question_option_5) && !empty($list->report_question_option_5))

																					<tr>
																						<td class="hidden-xs">5</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=5')}}" target="_blank">{{isset($list->report_question_option_5)? $list->report_question_option_5 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_5_count)? $list->report_answer_option_5_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_5_percentage)? $list->report_answer_5_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_5_percentage)? $list->report_answer_5_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif


																				@if(isset($list->report_question_option_6) && !empty($list->report_question_option_6))

																					<tr>
																						<td class="hidden-xs">6</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=6')}}" target="_blank">{{isset($list->report_question_option_6)? $list->report_question_option_6 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_6_count)? $list->report_answer_option_6_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_6_percentage)? $list->report_answer_6_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_6_percentage)? $list->report_answer_6_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif

																				@if(isset($list->report_question_option_7) && !empty($list->report_question_option_7))

																					<tr>
																						<td class="hidden-xs">7</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=7')}}" target="_blank">{{isset($list->report_question_option_7)? $list->report_question_option_7 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_7_count)? $list->report_answer_option_7_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_7_percentage)? $list->report_answer_7_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_7_percentage)? $list->report_answer_7_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif

																				@if(isset($list->report_question_option_8) && !empty($list->report_question_option_8))

																					<tr>
																						<td class="hidden-xs">8</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=8')}}" target="_blank">{{isset($list->report_question_option_8)? $list->report_question_option_8 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_8_count)? $list->report_answer_option_8_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_8_percentage)? $list->report_answer_8_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_8_percentage)? $list->report_answer_8_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif

																				@if(isset($list->report_question_option_9) && !empty($list->report_question_option_9))

																					<tr>
																						<td class="hidden-xs">9</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=9')}}" target="_blank">{{isset($list->report_question_option_9)? $list->report_question_option_9 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_9_count)? $list->report_answer_option_9_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_9_percentage)? $list->report_answer_9_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_9_percentage)? $list->report_answer_9_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif

																				@if(isset($list->report_question_option_10) && !empty($list->report_question_option_10))

																					<tr>
																						<td class="hidden-xs">10</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=10')}}" target="_blank">{{isset($list->report_question_option_10)? $list->report_question_option_10 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_10_count)? $list->report_answer_option_10_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_10_percentage)? $list->report_answer_10_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_10_percentage)? $list->report_answer_10_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif

																				@if(isset($list->report_question_option_11) && !empty($list->report_question_option_11))

																					<tr>
																						<td class="hidden-xs">11</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=11')}}" target="_blank">{{isset($list->report_question_option_11)? $list->report_question_option_11 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_11_count)? $list->report_answer_option_11_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_11_percentage)? $list->report_answer_11_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_11_percentage)? $list->report_answer_11_percentage : '0'}}%
																							</div>
																						</td>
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

												@endforeach
											@endif

										</div>
									</div>

									<div role="tabpanel" class="tab-pane" id="Bar">

										<div class="row m-35 mc-40">

											@if(!empty($report_details_info))
												@foreach($report_details_info as $key => $list)

													<!-- ####columnbarchart###### -->

													<script type="text/javascript">
														google.charts.load('current', {
															'packages': ['bar']
														});
														google.charts.setOnLoadCallback(drawStuff<?php echo $key; ?>);

														function drawStuff<?php echo $key; ?>() {
															var data = new google.visualization.arrayToDataTable([
																['Option', 'Answer', {
																	role: "style"
																}],
																["<?php echo $list->report_question_option_1; ?>", <?php echo $list->report_answer_option_1_count; ?>, "#b87333"],
																["<?php echo $list->report_question_option_2; ?>", <?php echo $list->report_answer_option_2_count; ?>, "silver"],

																<?php if (isset($list->report_question_option_3) && !empty($list->report_question_option_3)) { ?>
																["<?php echo $list->report_question_option_3; ?>", <?php echo $list->report_answer_option_3_count; ?>, "gold"],
																<?php } ?>
																<?php if (isset($list->report_question_option_4) && !empty($list->report_question_option_4)) { ?>
																["<?php echo $list->report_question_option_4; ?>", <?php echo $list->report_answer_option_4_count; ?>, "#b87333"],
																<?php } ?>
																<?php if (isset($list->report_question_option_5) && !empty($list->report_question_option_5)) { ?>
																["<?php echo $list->report_question_option_5; ?>", <?php echo $list->report_answer_option_5_count; ?>, "#b87333"],
																<?php } ?>
																<?php if (isset($list->report_question_option_6) && !empty($list->report_question_option_6)) { ?>
																["<?php echo $list->report_question_option_6; ?>", <?php echo $list->report_answer_option_6_count; ?>, "#b87333"],
																<?php } ?>
																<?php if (isset($list->report_question_option_7) && !empty($list->report_question_option_7)) { ?>
																["<?php echo $list->report_question_option_7; ?>", <?php echo $list->report_answer_option_7_count; ?>, "#b87333"],
																<?php } ?>
																<?php if (isset($list->report_question_option_8) && !empty($list->report_question_option_8)) { ?>
																["<?php echo $list->report_question_option_8; ?>", <?php echo $list->report_answer_option_8_count; ?>, "#b87333"],
																<?php } ?>
																<?php if (isset($list->report_question_option_9) && !empty($list->report_question_option_9)) { ?>
																["<?php echo $list->report_question_option_9; ?>", <?php echo $list->report_answer_option_9_count; ?>, "#b87333"],
																<?php } ?>
																<?php if (isset($list->report_question_option_10) && !empty($list->report_question_option_10)) { ?>
																["<?php echo $list->report_question_option_10; ?>", <?php echo $list->report_answer_option_10_count; ?>, "#b87333"],
																<?php } ?>
																<?php if (isset($list->report_question_option_11) && !empty($list->report_question_option_11)) { ?>
																["<?php echo $list->report_question_option_11; ?>", <?php echo $list->report_answer_option_11_count; ?>, "#b87333"]
																<?php } ?>

															]);


															var options = {
																width: 450,
																height: 400,
																legend: {
																	position: 'none'
																},
																chart: {
																	// title: '<?php echo $list->report_details_question_title; ?>'
																},
																axes: {
																	x: {
																		0: {
																			side: 'bottom',
																			label: 'Option'
																		}
																	}
																},
																bar: {
																	groupWidth: "30%"
																}
															};

															var chart = new google.charts.Bar(document.getElementById('top_x_div<?php echo $key; ?>'));
															chart.draw(data, google.charts.Bar.convertOptions(options));
														};
													</script>

													<!-- ####end columnbarchart###### -->


													<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40 mb40">

														<div class="row">

															<div class="col-md-12">
																<div class="panel panel-default chartBody">
																	<div class="panel-heading">
																		<div class="qTitleWrap">
																			<div class="qnumber">Q<?php echo $key+1; ?></div>
																			<h3 class="qTitle">
																				{{$list->report_details_question_title}}
																			</h3>
																		</div>

																	</div>
																	<div class="panel-body">
																		<div class="top_x_div_bar" id="top_x_div<?php echo $key; ?>" style="width: 100% !important; height: 400px; align-content: center;">barchart_values<?php echo $key; ?></div><br />
																		<table class="table table-striped table-bordered table-hover table-full-width">
																			<thead>
																				<tr>
																					<th class="hidden-xs">Sl</th>
																					<th>Option</th>
																					<th>Answered</th>
																					<th>Answer Percantage</th>
																				</tr>
																			</thead>
																			<tbody>

																				@if(isset($list->report_question_option_1) && !empty($list->report_question_option_1))

																				<tr>
																					<td class="hidden-xs">1</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=1')}}" target="_blank">{{isset($list->report_question_option_1)? $list->report_question_option_1 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_1_count)? $list->report_answer_option_1_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_1_percentage)? $list->report_answer_1_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_1_percentage)? $list->report_answer_1_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif
																				@if(isset($list->report_question_option_2) && !empty($list->report_question_option_2))

																				<tr>
																					<td class="hidden-xs">2</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=2')}}" target="_blank">{{isset($list->report_question_option_2)? $list->report_question_option_2 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_2_count)? $list->report_answer_option_2_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_2_percentage)? $list->report_answer_2_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_2_percentage)? $list->report_answer_2_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif
																				@if(isset($list->report_question_option_3) && !empty($list->report_question_option_3))

																				<tr>
																					<td class="hidden-xs">3</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=3')}}" target="_blank">{{isset($list->report_question_option_3)? $list->report_question_option_3 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_3_count)? $list->report_answer_option_3_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_3_percentage)? $list->report_answer_3_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_3_percentage)? $list->report_answer_3_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif

																				@if(isset($list->report_question_option_4) && !empty($list->report_question_option_4))

																				<tr>
																					<td class="hidden-xs">4</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=4')}}" target="_blank">{{isset($list->report_question_option_4)? $list->report_question_option_4 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_4_count)? $list->report_answer_option_4_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_4_percentage)? $list->report_answer_4_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_4_percentage)? $list->report_answer_4_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>
																				@endif

																				@if(isset($list->report_question_option_5) && !empty($list->report_question_option_5))

																				<tr>
																					<td class="hidden-xs">5</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=5')}}" target="_blank">{{isset($list->report_question_option_5)? $list->report_question_option_5 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_5_count)? $list->report_answer_option_5_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_5_percentage)? $list->report_answer_5_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_5_percentage)? $list->report_answer_5_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>
																				@endif

																				@if(isset($list->report_question_option_6) && !empty($list->report_question_option_6))

																				<tr>
																					<td class="hidden-xs">6</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=6')}}" target="_blank">{{isset($list->report_question_option_6)? $list->report_question_option_6 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_6_count)? $list->report_answer_option_6_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_6_percentage)? $list->report_answer_6_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_6_percentage)? $list->report_answer_6_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>
																				@endif

																				@if(isset($list->report_question_option_7) && !empty($list->report_question_option_7))

																				<tr>
																					<td class="hidden-xs">7</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=7')}}" target="_blank">{{isset($list->report_question_option_7)? $list->report_question_option_7 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_7_count)? $list->report_answer_option_7_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_7_percentage)? $list->report_answer_7_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_7_percentage)? $list->report_answer_7_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>
																				@endif

																				@if(isset($list->report_question_option_8) && !empty($list->report_question_option_8))

																				<tr>
																					<td class="hidden-xs">8</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=8')}}" target="_blank">{{isset($list->report_question_option_8)? $list->report_question_option_8 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_8_count)? $list->report_answer_option_8_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_8_percentage)? $list->report_answer_8_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_8_percentage)? $list->report_answer_8_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>
																				@endif

																				@if(isset($list->report_question_option_9) && !empty($list->report_question_option_9))

																				<tr>
																					<td class="hidden-xs">9</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=9')}}" target="_blank">{{isset($list->report_question_option_9)? $list->report_question_option_9 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_9_count)? $list->report_answer_option_9_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_9_percentage)? $list->report_answer_9_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_9_percentage)? $list->report_answer_9_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>
																				@endif

																				@if(isset($list->report_question_option_10) && !empty($list->report_question_option_10))

																				<tr>
																					<td class="hidden-xs">10</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=10')}}" target="_blank">{{isset($list->report_question_option_10)? $list->report_question_option_10 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_10_count)? $list->report_answer_option_10_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_10_percentage)? $list->report_answer_10_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_10_percentage)? $list->report_answer_10_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>
																				@endif

																				@if(isset($list->report_question_option_11) && !empty($list->report_question_option_11))

																				<tr>
																					<td class="hidden-xs">11</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=11')}}" target="_blank">{{isset($list->report_question_option_11)? $list->report_question_option_11 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_11_count)? $list->report_answer_option_11_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->option_11_percent)? $list->option_11_percent : '0'}}%;">&nbsp;</p> {{isset($list->option_11_percent)? $list->option_11_percent : '0'}}%
																						</div>
																					</td>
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

												@endforeach
											@endif

										</div>
									</div>

									<div role="tabpanel" class="tab-pane" id="Line">

										<div class="row m-35 mc-40">


											@if(!empty($report_details_info))
												@foreach($report_details_info as $key => $list)

													<!-- ####linechart###### -->
													<script type="text/javascript">
														google.charts.load('current', {
															'packages': ['corechart']
														});
														google.charts.setOnLoadCallback(drawChart<?php echo $key; ?>);

														function drawChart<?php echo $key; ?>() {
															var data = google.visualization.arrayToDataTable([
																['Option', 'Answer'],
																["<?php echo $list->report_question_option_1; ?>", <?php echo $list->report_answer_option_1_count; ?>],
																["<?php echo $list->report_question_option_2; ?>", <?php echo $list->report_answer_option_2_count; ?>],
																<?php if (isset($list->report_question_option_3) && !empty($list->report_question_option_3)) { ?>["<?php echo $list->report_question_option_3; ?>", <?php echo $list->report_answer_option_3_count; ?>],
																<?php } ?>
																<?php if (isset($list->report_question_option_4) && !empty($list->report_question_option_4)) { ?>["<?php echo $list->report_question_option_4; ?>", <?php echo $list->report_answer_option_4_count; ?>],
																<?php } ?>

																<?php if (isset($list->report_question_option_5) && !empty($list->report_question_option_5)) { ?>["<?php echo $list->report_question_option_5; ?>", <?php echo $list->report_answer_option_5_count; ?>],
																<?php } ?>

																<?php if (isset($list->report_question_option_6) && !empty($list->report_question_option_6)) { ?>["<?php echo $list->report_question_option_6; ?>", <?php echo $list->report_answer_option_6_count; ?>],
																<?php } ?>

																<?php if (isset($list->report_question_option_7) && !empty($list->report_question_option_7)) { ?>["<?php echo $list->report_question_option_7; ?>", <?php echo $list->report_answer_option_7_count; ?>],
																<?php } ?>

																<?php if (isset($list->report_question_option_8) && !empty($list->report_question_option_8)) { ?>["<?php echo $list->report_question_option_8; ?>", <?php echo $list->report_answer_option_8_count; ?>],
																<?php } ?>

																<?php if (isset($list->report_question_option_9) && !empty($list->report_question_option_9)) { ?>["<?php echo $list->report_question_option_9; ?>", <?php echo $list->report_answer_option_9_count; ?>],
																<?php } ?>

																<?php if (isset($list->report_question_option_10) && !empty($list->report_question_option_10)) { ?>["<?php echo $list->report_question_option_10; ?>", <?php echo $list->report_answer_option_10_count; ?>],
																<?php } ?>

																<?php if (isset($list->report_question_option_11) && !empty($list->report_question_option_11)) { ?>["<?php echo $list->report_question_option_11; ?>", <?php echo $list->report_answer_option_11_count; ?>]
																<?php } ?>
																
															]);

															var options = {
																// title: '<?php echo $list->report_details_question_title; ?>',
																curveType: 'function',
																legend: {
																	position: 'bottom'
																},
																pointSize: 10,
																width: '100%',
																height: 350
															};

															var chart = new google.visualization.LineChart(document.getElementById('curve_chart<?php echo $key; ?>'));

															chart.draw(data, options);
														}
													</script>
													<!-- ####end linechart###### -->


													<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40 mb40">

														<div class="row">

															<div class="col-md-12">
																<div class="panel panel-default chartBody">
																	<div class="panel-heading">
																		<div class="qTitleWrap">
																			<div class="qnumber">Q<?php echo $key; ?></div>
																			<h3 class="qTitle">
																				{{$list->report_details_question_title}}
																			</h3>
																		</div>

																	</div>
																	<div class="panel-body">
																		<div id="curve_chart<?php echo $key; ?>" style="width: 100%; height: 400px"></div>


																		<table class="table table-striped table-bordered table-hover table-full-width">
																			<thead>
																				<tr>
																					<th class="hidden-xs">Sl</th>
																					<th>Option</th>
																					<th>Answered</th>
																					<th>Answer Percantage</th>
																				</tr>
																			</thead>
																			<tbody>

																				@if(isset($list->report_question_option_1) && !empty($list->report_question_option_1))

																				<tr>
																					<td class="hidden-xs">1</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=1')}}" target="_blank">{{isset($list->report_question_option_1)? $list->report_question_option_1 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_1_count)? $list->report_answer_option_1_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_1_percentage)? $list->report_answer_1_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_1_percentage)? $list->report_answer_1_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif
																				@if(isset($list->report_question_option_2) && !empty($list->report_question_option_2))

																				<tr>
																					<td class="hidden-xs">2</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=2')}}" target="_blank">{{isset($list->report_question_option_2)? $list->report_question_option_2 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_2_count)? $list->report_answer_option_2_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_2_percentage)? $list->report_answer_2_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_2_percentage)? $list->report_answer_2_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif
																				@if(isset($list->report_question_option_3) && !empty($list->report_question_option_3))

																				<tr>
																					<td class="hidden-xs">3</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=3')}}" target="_blank">{{isset($list->report_question_option_3)? $list->report_question_option_3 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_3_count)? $list->report_answer_option_3_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_3_percentage)? $list->report_answer_3_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_3_percentage)? $list->report_answer_3_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif

																				@if(isset($list->report_question_option_4) && !empty($list->report_question_option_4))

																				<tr>
																					<td class="hidden-xs">4</td>
																					<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=4')}}" target="_blank">{{isset($list->report_question_option_4)? $list->report_question_option_4 : ''}}</a></td>
																					<td>{{isset($list->report_answer_option_4_count)? $list->report_answer_option_4_count : ''}}</td>
																					<td>
																						<div class="ansPercen">
																							<p style="width: {{isset($list->report_answer_4_percentage)? $list->report_answer_4_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_4_percentage)? $list->report_answer_4_percentage : '0'}}%
																						</div>
																					</td>
																				</tr>

																				@endif

																				@if(isset($list->report_question_option_5) && !empty($list->report_question_option_5))

																					<tr>
																						<td class="hidden-xs">5</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=5')}}" target="_blank">{{isset($list->report_question_option_5)? $list->report_question_option_5 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_5_count)? $list->report_answer_option_5_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_5_percentage)? $list->report_answer_5_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_5_percentage)? $list->report_answer_5_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif


																				@if(isset($list->report_question_option_6) && !empty($list->report_question_option_6))

																					<tr>
																						<td class="hidden-xs">6</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=6')}}" target="_blank">{{isset($list->report_question_option_6)? $list->report_question_option_6 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_6_count)? $list->report_answer_option_6_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_6_percentage)? $list->report_answer_6_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_6_percentage)? $list->report_answer_6_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif


																				@if(isset($list->report_question_option_7) && !empty($list->report_question_option_7))

																					<tr>
																						<td class="hidden-xs">7</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=7')}}" target="_blank">{{isset($list->report_question_option_7)? $list->report_question_option_7 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_7_count)? $list->report_answer_option_7_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_7_percentage)? $list->report_answer_7_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_7_percentage)? $list->report_answer_7_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif

																				@if(isset($list->report_question_option_8) && !empty($list->report_question_option_8))

																					<tr>
																						<td class="hidden-xs">8</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=8')}}" target="_blank">{{isset($list->report_question_option_8)? $list->report_question_option_8 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_8_count)? $list->report_answer_option_8_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_8_percentage)? $list->report_answer_8_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_8_percentage)? $list->report_answer_8_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif

																				@if(isset($list->report_question_option_9) && !empty($list->report_question_option_9))

																					<tr>
																						<td class="hidden-xs">9</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=9')}}" target="_blank">{{isset($list->report_question_option_9)? $list->report_question_option_9 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_9_count)? $list->report_answer_option_9_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_9_percentage)? $list->report_answer_9_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_9_percentage)? $list->report_answer_9_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif

																				@if(isset($list->report_question_option_10) && !empty($list->report_question_option_10))

																					<tr>
																						<td class="hidden-xs">10</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=10')}}" target="_blank">{{isset($list->report_question_option_10)? $list->report_question_option_10 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_10_count)? $list->report_answer_option_10_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_10_percentage)? $list->report_answer_10_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_10_percentage)? $list->report_answer_10_percentage : '0'}}%
																							</div>
																						</td>
																					</tr>

																				@endif

																			
																				@if(isset($list->report_question_option_11) && !empty($list->report_question_option_11))

																					<tr>
																						<td class="hidden-xs">11</td>
																						<td><a href="{{url('/question/details/info?question_id='.$list->report_details_question_id.'&option=11')}}" target="_blank">{{isset($list->report_question_option_11)? $list->report_question_option_11 : ''}}</a></td>
																						<td>{{isset($list->report_answer_option_11_count)? $list->report_answer_option_11_count : ''}}</td>
																						<td>
																							<div class="ansPercen">
																								<p style="width: {{isset($list->report_answer_11_percentage)? $list->report_answer_11_percentage : '0'}}%;">&nbsp;</p> {{isset($list->report_answer_11_percentage)? $list->report_answer_11_percentage : '0'}}%
																							</div>
																						</td>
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

												@endforeach
											@endif

										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
		<div role="tabpanel" class="tab-pane" id="Analytical">
			<script type="text/javascript">
				google.charts.load('current', {
					'packages': ['gauge']
				});
				google.charts.setOnLoadCallback(drawChart);

				function drawChart() {

					var data = google.visualization.arrayToDataTable([
						['Label', 'Value'],
						['Memory', 80],
						['CPU', 55],
						['Network', 68]
					]);

					var options = {
						width: 400,
						height: 120,
						redFrom: 90,
						redTo: 100,
						yellowFrom: 75,
						yellowTo: 90,
						minorTicks: 5
					};

					var chart = new google.visualization.Gauge(document.getElementById('chart_div'));

					chart.draw(data, options);

					setInterval(function() {
						data.setValue(0, 1, 40 + Math.round(60 * Math.random()));
						chart.draw(data, options);
					}, 13000);
					setInterval(function() {
						data.setValue(1, 1, 40 + Math.round(60 * Math.random()));
						chart.draw(data, options);
					}, 5000);
					setInterval(function() {
						data.setValue(2, 1, 60 + Math.round(20 * Math.random()));
						chart.draw(data, options);
					}, 26000);
				}
			</script>

			<div id="chart_div" style="width: 400px; height: 120px;"></div>
		</div>
	</div>

	@endif

</div>

@endsection
@section('JScript')
<script>

	$(function() {
		var site_url = $('.site_url').val();
	})

    $(document).ready(function(){
		$('[data-toggle="tooltip"]').tooltip();   
	});

</script>


<script>
	$(document).ready(function() {
		$('.graphTabItem').click(function() {
			$('.graphTabItem').removeClass('active');
			$(this).addClass('active');
		});
	});
</script>
@endsection