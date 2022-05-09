@extends('layout.master')
@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/chartCustom.css') }}" type="text/css" />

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


<div class="campBody">
	<div class="campTabBody">
		<div class="container">
			<div class="row m-35 pc-40">
				<div class="col-sm-6 col-xs-12 p-35 pc-40">
					<div class="tabbable">
						<div class="panel-body">
							<form method="get" action="{{url('/question/campaign/participate/countdown')}}">
								<div class="row">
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
										<a href="{{url('question/campaign/participate/countdown')}}">
											<span data-toggle="tooltip" title="Overall report of the survey.">General</span>
										</a>
									</li>
									<li role="presentation"><a href="{{url('corelation/report?search_campaign_id='.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}">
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
								<h1 class="Title">{{isset($target_info->campaign_title)? $target_info->campaign_title : ''}} </h1>
								<div class="col-xs-4 pc-40">
									<h3 class="secTitle">Survey Results </h3>
								</div>
								<div class="col-xs-8 pc-40 float-right" >
									<a style="margin-right: 1px; float: right" href="{{url('/campaign/excel/'.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}"><button style="width:inherit !important;" class="btn btn-primary btn-squared btnSubmit"><i class="fa fa-file-excel"></i>   Export This Report To Excel</button></a>
								</div>
							</div>

						</div>
						<div class="row m-35 pc-40">
							<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
								<div class="row">
									<div class="col-md-6 col-sm-12 col-xs-12">
										<div class="singleBox bgGray br20 p20">
											<h1 class="singleBoxTitle">{{isset($response_rate)? $response_rate : 0}}%</h1>
											<!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
											<h5 class="singleBoxSubTitle">Completation Status</h5>
											<div class="icon">
												<img src="{{asset('assets/images/sustainability.png')}}" alt="icon" class="img-responsive">
											</div>
										</div>
									</div>
									<div class="col-md-6 col-sm-12 col-xs-12">
										<div class="singleBox bgGray br20 p20">
											<h1 class="singleBoxTitle">{{isset($total_participate)? $total_participate : ''}}</h1>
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
										<h3 class="SurveyorTitle text-center">{{isset($total_individual_participant)? $total_individual_participant : ''}}</h3>
										<p class="SurveyorType text-center">Individual Surveyor</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($total_field_participate)? $total_field_participate : ''}}</h3>
										<p class="SurveyorType text-center">Througn Field Surveyor</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($total_anonymous_participate)? $total_anonymous_participate : ''}}</h3>
										<p class="SurveyorType text-center">Anonymous</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($total_hidden_participate)? $total_hidden_participate : ''}}</h3>
										<p class="SurveyorType text-center">Hidden Surveyor</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($total_valid_participate)? $total_valid_participate : ''}}</h3>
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
												<h3 class="SurveyorTitle">{{isset($target_info->campaign_target_user)? $target_info->campaign_target_user : ''}}</h3>
												<p class="SurveyorType">Target Number of Survey</p>
												<p class="SurveyorType"> Assign Surveyer : {{isset($total_assign_surveyer)? $total_assign_surveyer : ''}}</p>
											</div>
										</div>
									</div>
									<!-- <div class="col-md-3 col-sm-6 col-xs-12">
												<div class="singleBox bgGray br20 SurveyorCountBoxContent">
													<div class="SurveyorCountBox">
														<h3 class="SurveyorTitle">{{isset($response_rate)? $response_rate : 0}}%</h3>
														<p class="SurveyorType">Completation <br> Status</p>
													</div>
												</div>
											</div> -->
								</div>
							</div>
							<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
								<div class="singleBox bgGray br20 SurveyorCountBoxContent">
									<div class="SurveyorCountBox reportDate">
										<h3 class="SurveyorTitle text-center">{{isset($report_date)? date("d M", strtotime($report_date)) : ''}}</h3>
										<p class="SurveyorType text-center"> <small>{{isset($report_date)? date("Y", strtotime($report_date)) : ''}}</small> <br> Report Date</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($target_info->campaign_start_date)? date("d M", strtotime($target_info->campaign_start_date)) : ''}}</h3>
										<p class="SurveyorType text-center"> <small>{{isset($target_info->campaign_end_date)? date("Y", strtotime($target_info->campaign_end_date)) : ''}}</small> <br> Survey Start Date</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($target_info->campaign_end_date)? date("d M", strtotime($target_info->campaign_end_date)) : ''}}</h3>
										<p class="SurveyorType text-center"> <small>{{isset($target_info->campaign_end_date)? date("Y", strtotime($target_info->campaign_end_date)) : ''}}</small> <br> Survey End Date</p>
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


				<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
				<div class="chartMainBody">
					<div class="container">
						<div class="row">
							<div class="col-xs-12 p-70">
								<div class="tab-content">
									<div role="tabpanel" class="tab-pane active" id="Pie">
										<div class="row mc-40">
											@if(!empty($question_summery))
											@foreach($question_summery as $key => $list)

											<!-- ####piechart###### -->
											<script type="text/javascript">
												google.charts.load('current', {
													'packages': ['corechart']
												});
												google.charts.setOnLoadCallback(drawChart<?php echo $key; ?>);

												function drawChart<?php echo $key; ?>() {

													var data = google.visualization.arrayToDataTable([
														['Option', 'Answer'],
														['<?php echo $list['question_option_1']; ?>', <?php echo $list['question_answer_option_1']; ?>],
														['<?php echo $list['question_option_2']; ?>', <?php echo $list['question_answer_option_2']; ?>],
														['<?php echo $list['question_option_3']; ?>', <?php echo $list['question_answer_option_3']; ?>],
														['<?php echo $list['question_option_4']; ?>', <?php echo $list['question_answer_option_4']; ?>],
														['<?php echo $list['question_option_5']; ?>', <?php echo $list['question_answer_option_5']; ?>],
														['<?php echo $list['question_option_6']; ?>', <?php echo $list['question_answer_option_6']; ?>],
														['<?php echo $list['question_option_7']; ?>', <?php echo $list['question_answer_option_7']; ?>],
														['<?php echo $list['question_option_8']; ?>', <?php echo $list['question_answer_option_8']; ?>],
														['<?php echo $list['question_option_9']; ?>', <?php echo $list['question_answer_option_9']; ?>],
														['<?php echo $list['question_option_10']; ?>', <?php echo $list['question_answer_option_10']; ?>],
														['<?php echo $list['question_option_11']; ?>', <?php echo $list['question_answer_option_11']; ?>]
														// ['<?php echo $list['question_option_new']; ?>',    <?php echo $list['question_answer_text_value']; ?>],
													]);

													var options = {
														// title: '<?php echo $list['question_title']; ?>',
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
																	<div class="qnumber">Q<?php echo $key; ?></div>
																	<h3 class="qTitle">
																		{{$list['question_title']}}
																	</h3>
																</div>
															</div>
															<div class="panel-body">
																<div id="piechart<?php echo $key; ?>" style="width: 100%; height: 350px; align-content: center;"></div>



																<!-- <table class="table table-striped table-bordered table-hover table-full-width" id="sample_<?php echo $key + 3; ?>"> -->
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

																		@if(isset($list['question_option_1']) && !empty($list['question_option_1']))

																		<tr>
																			<td class="hidden-xs">1</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/1')}}" target="_blank">{{isset($list['question_option_1'])? $list['question_option_1'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_1'])? $list['question_answer_option_1'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_1_percent'])? $list['option_1_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_1_percent'])? $list['option_1_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif
																		@if(isset($list['question_option_2']) && !empty($list['question_option_2']))

																		<tr>
																			<td class="hidden-xs">2</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/2')}}" target="_blank">{{isset($list['question_option_2'])? $list['question_option_2'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_2'])? $list['question_answer_option_2'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_2_percent'])? $list['option_2_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_2_percent'])? $list['option_2_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif
																		@if(isset($list['question_option_3']) && !empty($list['question_option_3']))

																		<tr>
																			<td class="hidden-xs">3</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/3')}}" target="_blank">{{isset($list['question_option_3'])? $list['question_option_3'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_3'])? $list['question_answer_option_3'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_3_percent'])? $list['option_3_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_3_percent'])? $list['option_3_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif
																		@if(isset($list['question_option_4']) && !empty($list['question_option_4']))

																		<tr>
																			<td class="hidden-xs">4</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/4')}}" target="_blank">{{isset($list['question_option_4'])? $list['question_option_4'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_4'])? $list['question_answer_option_4'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif

																		@if(isset($list['question_option_5']) && !empty($list['question_option_5']))

																			<tr>
																				<td class="hidden-xs">5</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/5')}}" target="_blank">{{isset($list['question_option_5'])? $list['question_option_5'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_5'])? $list['question_answer_option_5'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_5_percent'])? $list['option_5_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_5_percent'])? $list['option_5_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif


																		@if(isset($list['question_option_6']) && !empty($list['question_option_6']))

																			<tr>
																				<td class="hidden-xs">6</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/6')}}" target="_blank">{{isset($list['question_option_6'])? $list['question_option_6'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_6'])? $list['question_answer_option_6'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_6_percent'])? $list['option_6_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_6_percent'])? $list['option_6_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif

																		@if(isset($list['question_option_7']) && !empty($list['question_option_7']))

																			<tr>
																				<td class="hidden-xs">7</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/7')}}" target="_blank">{{isset($list['question_option_7'])? $list['question_option_7'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_7'])? $list['question_answer_option_7'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_7_percent'])? $list['option_7_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_7_percent'])? $list['option_7_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif

																		@if(isset($list['question_option_8']) && !empty($list['question_option_8']))

																			<tr>
																				<td class="hidden-xs">8</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/8')}}" target="_blank">{{isset($list['question_option_8'])? $list['question_option_8'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_8'])? $list['question_answer_option_8'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_8_percent'])? $list['option_8_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_8_percent'])? $list['option_8_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif

																		@if(isset($list['question_option_9']) && !empty($list['question_option_9']))

																			<tr>
																				<td class="hidden-xs">9</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/9')}}" target="_blank">{{isset($list['question_option_9'])? $list['question_option_9'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_9'])? $list['question_answer_option_9'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_9_percent'])? $list['option_9_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_9_percent'])? $list['option_9_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif

																		@if(isset($list['question_option_10']) && !empty($list['question_option_10']))

																			<tr>
																				<td class="hidden-xs">10</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/10')}}" target="_blank">{{isset($list['question_option_10'])? $list['question_option_10'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_10'])? $list['question_answer_option_10'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_10_percent'])? $list['option_10_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_10_percent'])? $list['option_10_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif

																		@if(isset($list['question_option_11']) && !empty($list['question_option_11']))

																			<tr>
																				<td class="hidden-xs">11</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/11')}}" target="_blank">{{isset($list['question_option_11'])? $list['question_option_11'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_11'])? $list['question_answer_option_11'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_11_percent'])? $list['option_11_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_11_percent'])? $list['option_11_percent'] : '0'}}%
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

											@if(!empty($question_summery))
											@foreach($question_summery as $key => $list)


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
														["<?php echo $list['question_option_1']; ?>", <?php echo $list['question_answer_option_1']; ?>, "#b87333"],
														["<?php echo $list['question_option_2']; ?>", <?php echo $list['question_answer_option_2']; ?>, "silver"],

														<?php if (isset($list['question_option_3']) && !empty($list['question_option_3'])) { ?>
														["<?php echo $list['question_option_3']; ?>", <?php echo $list['question_answer_option_3']; ?>, "gold"],
														<?php } ?>
														<?php if (isset($list['question_option_4']) && !empty($list['question_option_4'])) { ?>
														["<?php echo $list['question_option_4']; ?>", <?php echo $list['question_answer_option_4']; ?>, "#b87333"],
														<?php } ?>
														<?php if (isset($list['question_option_5']) && !empty($list['question_option_5'])) { ?>
														["<?php echo $list['question_option_5']; ?>", <?php echo $list['question_answer_option_5']; ?>, "#b87333"],
														<?php } ?>
														<?php if (isset($list['question_option_6']) && !empty($list['question_option_6'])) { ?>
														["<?php echo $list['question_option_6']; ?>", <?php echo $list['question_answer_option_6']; ?>, "#b87333"],
														<?php } ?>
														<?php if (isset($list['question_option_7']) && !empty($list['question_option_7'])) { ?>
														["<?php echo $list['question_option_7']; ?>", <?php echo $list['question_answer_option_7']; ?>, "#b87333"],
														<?php } ?>
														<?php if (isset($list['question_option_8']) && !empty($list['question_option_8'])) { ?>
														["<?php echo $list['question_option_8']; ?>", <?php echo $list['question_answer_option_8']; ?>, "#b87333"],
														<?php } ?>
														<?php if (isset($list['question_option_9']) && !empty($list['question_option_9'])) { ?>
														["<?php echo $list['question_option_9']; ?>", <?php echo $list['question_answer_option_9']; ?>, "#b87333"],
														<?php } ?>
														<?php if (isset($list['question_option_10']) && !empty($list['question_option_10'])) { ?>
														["<?php echo $list['question_option_10']; ?>", <?php echo $list['question_answer_option_10']; ?>, "#b87333"],
														<?php } ?>
														<?php if (isset($list['question_option_11']) && !empty($list['question_option_11'])) { ?>
														["<?php echo $list['question_option_11']; ?>", <?php echo $list['question_answer_option_11']; ?>, "#b87333"]
														<?php } ?>
														// <?php if (isset($list['question_option_new']) && !empty($list['question_answer_text_value'])) { ?>
														// ['<?php echo $list['question_option_new']; ?>', <?php echo $list['question_answer_text_value']; ?>, "#b87333"]
														// <?php } ?>

													]);


													var options = {
														width: 450,
														height: 400,
														legend: {
															position: 'none'
														},
														chart: {
															// title: '<?php echo $list['question_title']; ?>'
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
																	<div class="qnumber">Q<?php echo $key; ?></div>
																	<h3 class="qTitle">
																		{{$list['question_title']}}
																	</h3>
																</div>

															</div>
															<div class="panel-body">
																<div class="top_x_div_bar" id="top_x_div<?php echo $key; ?>" style="width: 100% !important; height: 400px; align-content: center;">barchart_values<?php echo $key; ?></div><br />
																<!-- <table class="table table-striped table-bordered table-hover table-full-width" id="sample_<?php echo $key + 3; ?>"> -->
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

																		@if(isset($list['question_option_1']) && !empty($list['question_option_1']))

																		<tr>
																			<td class="hidden-xs">1</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/1')}}" target="_blank">{{isset($list['question_option_1'])? $list['question_option_1'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_1'])? $list['question_answer_option_1'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_1_percent'])? $list['option_1_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_1_percent'])? $list['option_1_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif
																		@if(isset($list['question_option_2']) && !empty($list['question_option_2']))

																		<tr>
																			<td class="hidden-xs">2</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/1')}}" target="_blank">{{isset($list['question_option_2'])? $list['question_option_2'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_2'])? $list['question_answer_option_2'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_2_percent'])? $list['option_2_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_2_percent'])? $list['option_2_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif
																		@if(isset($list['question_option_3']) && !empty($list['question_option_3']))

																		<tr>
																			<td class="hidden-xs">3</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/1')}}" target="_blank">{{isset($list['question_option_3'])? $list['question_option_3'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_3'])? $list['question_answer_option_3'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_3_percent'])? $list['option_3_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_3_percent'])? $list['option_3_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif

																		@if(isset($list['question_option_4']) && !empty($list['question_option_4']))

																		<tr>
																			<td class="hidden-xs">4</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/1')}}" target="_blank">{{isset($list['question_option_4'])? $list['question_option_4'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_4'])? $list['question_answer_option_4'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>
																		@endif

																		@if(isset($list['question_option_5']) && !empty($list['question_option_5']))

																		<tr>
																			<td class="hidden-xs">5</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/5')}}" target="_blank">{{isset($list['question_option_5'])? $list['question_option_5'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_5'])? $list['question_answer_option_5'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_5_percent'])? $list['option_5_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_5_percent'])? $list['option_5_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>
																		@endif

																		@if(isset($list['question_option_6']) && !empty($list['question_option_6']))

																		<tr>
																			<td class="hidden-xs">6</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/6')}}" target="_blank">{{isset($list['question_option_6'])? $list['question_option_6'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_6'])? $list['question_answer_option_6'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_6_percent'])? $list['option_6_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_6_percent'])? $list['option_6_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>
																		@endif

																		@if(isset($list['question_option_7']) && !empty($list['question_option_7']))

																		<tr>
																			<td class="hidden-xs">7</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/7')}}" target="_blank">{{isset($list['question_option_7'])? $list['question_option_7'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_7'])? $list['question_answer_option_7'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_7_percent'])? $list['option_7_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_7_percent'])? $list['option_7_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>
																		@endif

																		@if(isset($list['question_option_8']) && !empty($list['question_option_8']))

																		<tr>
																			<td class="hidden-xs">8</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/8')}}" target="_blank">{{isset($list['question_option_8'])? $list['question_option_8'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_8'])? $list['question_answer_option_8'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_8_percent'])? $list['option_8_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_8_percent'])? $list['option_8_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>
																		@endif

																		@if(isset($list['question_option_9']) && !empty($list['question_option_9']))

																		<tr>
																			<td class="hidden-xs">9</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/9')}}" target="_blank">{{isset($list['question_option_9'])? $list['question_option_9'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_9'])? $list['question_answer_option_9'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_9_percent'])? $list['option_9_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_9_percent'])? $list['option_9_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>
																		@endif

																		@if(isset($list['question_option_10']) && !empty($list['question_option_10']))

																		<tr>
																			<td class="hidden-xs">10</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/10')}}" target="_blank">{{isset($list['question_option_10'])? $list['question_option_10'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_10'])? $list['question_answer_option_10'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_10_percent'])? $list['option_10_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_10_percent'])? $list['option_10_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>
																		@endif

																		@if(isset($list['question_option_11']) && !empty($list['question_option_11']))

																		<tr>
																			<td class="hidden-xs">11</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/11')}}" target="_blank">{{isset($list['question_option_11'])? $list['question_option_11'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_11'])? $list['question_answer_option_11'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_11_percent'])? $list['option_11_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_11_percent'])? $list['option_11_percent'] : '0'}}%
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


											@if(!empty($question_summery))
											@foreach($question_summery as $key => $list)

											<!-- ####linechart###### -->
											<script type="text/javascript">
												google.charts.load('current', {
													'packages': ['corechart']
												});
												google.charts.setOnLoadCallback(drawChart<?php echo $key; ?>);

												function drawChart<?php echo $key; ?>() {
													var data = google.visualization.arrayToDataTable([
														['Option', 'Answer'],
														["<?php echo $list['question_option_1']; ?>", <?php echo $list['question_answer_option_1']; ?>],
														["<?php echo $list['question_option_2']; ?>", <?php echo $list['question_answer_option_2']; ?>],
														<?php if (isset($list['question_option_3']) && !empty($list['question_option_3'])) { ?>["<?php echo $list['question_option_3']; ?>", <?php echo $list['question_answer_option_3']; ?>],
														<?php } ?>
														<?php if (isset($list['question_option_4']) && !empty($list['question_option_4'])) { ?>["<?php echo $list['question_option_4']; ?>", <?php echo $list['question_answer_option_4']; ?>],
														<?php } ?>

														<?php if (isset($list['question_option_5']) && !empty($list['question_option_5'])) { ?>["<?php echo $list['question_option_5']; ?>", <?php echo $list['question_answer_option_5']; ?>],
														<?php } ?>

														<?php if (isset($list['question_option_6']) && !empty($list['question_option_6'])) { ?>["<?php echo $list['question_option_6']; ?>", <?php echo $list['question_answer_option_6']; ?>],
														<?php } ?>

														<?php if (isset($list['question_option_7']) && !empty($list['question_option_7'])) { ?>["<?php echo $list['question_option_7']; ?>", <?php echo $list['question_answer_option_7']; ?>],
														<?php } ?>

														<?php if (isset($list['question_option_8']) && !empty($list['question_option_8'])) { ?>["<?php echo $list['question_option_8']; ?>", <?php echo $list['question_answer_option_8']; ?>],
														<?php } ?>

														<?php if (isset($list['question_option_9']) && !empty($list['question_option_9'])) { ?>["<?php echo $list['question_option_9']; ?>", <?php echo $list['question_answer_option_9']; ?>],
														<?php } ?>

														<?php if (isset($list['question_option_10']) && !empty($list['question_option_10'])) { ?>["<?php echo $list['question_option_10']; ?>", <?php echo $list['question_answer_option_10']; ?>],
														<?php } ?>

														<?php if (isset($list['question_option_11']) && !empty($list['question_option_11'])) { ?>["<?php echo $list['question_option_11']; ?>", <?php echo $list['question_answer_option_11']; ?>]
														<?php } ?>
														// ["<?php echo $list['question_option_new']; ?>", <?php echo $list['question_answer_text_value']; ?>]
													]);

													var options = {
														// title: '<?php echo $list['question_title']; ?>',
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
																		{{$list['question_title']}}
																	</h3>
																</div>

															</div>
															<div class="panel-body">
																<div id="curve_chart<?php echo $key; ?>" style="width: 100%; height: 400px"></div>


																<!-- <table class="table table-striped table-bordered table-hover table-full-width" id="sample_<?php echo $key + 3; ?>"> -->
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

																		@if(isset($list['question_option_1']) && !empty($list['question_option_1']))

																		<tr>
																			<td class="hidden-xs">1</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/1')}}" target="_blank">{{isset($list['question_option_1'])? $list['question_option_1'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_1'])? $list['question_answer_option_1'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_1_percent'])? $list['option_1_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_1_percent'])? $list['option_1_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif
																		@if(isset($list['question_option_2']) && !empty($list['question_option_2']))

																		<tr>
																			<td class="hidden-xs">2</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/2')}}" target="_blank">{{isset($list['question_option_2'])? $list['question_option_2'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_2'])? $list['question_answer_option_2'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_2_percent'])? $list['option_2_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_2_percent'])? $list['option_2_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif
																		@if(isset($list['question_option_3']) && !empty($list['question_option_3']))

																		<tr>
																			<td class="hidden-xs">3</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/3')}}" target="_blank">{{isset($list['question_option_3'])? $list['question_option_3'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_3'])? $list['question_answer_option_3'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_3_percent'])? $list['option_3_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_3_percent'])? $list['option_3_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif

																		@if(isset($list['question_option_4']) && !empty($list['question_option_4']))

																		<tr>
																			<td class="hidden-xs">4</td>
																			<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/4')}}" target="_blank">{{isset($list['question_option_4'])? $list['question_option_4'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_4'])? $list['question_answer_option_4'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%
																				</div>
																			</td>
																		</tr>

																		@endif

																		@if(isset($list['question_option_5']) && !empty($list['question_option_5']))

																			<tr>
																				<td class="hidden-xs">5</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/5')}}" target="_blank">{{isset($list['question_option_5'])? $list['question_option_5'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_5'])? $list['question_answer_option_5'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_5_percent'])? $list['option_5_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_5_percent'])? $list['option_5_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif


																		@if(isset($list['question_option_6']) && !empty($list['question_option_6']))

																			<tr>
																				<td class="hidden-xs">6</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/6')}}" target="_blank">{{isset($list['question_option_6'])? $list['question_option_6'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_6'])? $list['question_answer_option_6'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_6_percent'])? $list['option_6_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_6_percent'])? $list['option_6_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif


																		@if(isset($list['question_option_7']) && !empty($list['question_option_7']))

																			<tr>
																				<td class="hidden-xs">7</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/7')}}" target="_blank">{{isset($list['question_option_7'])? $list['question_option_7'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_7'])? $list['question_answer_option_7'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_7_percent'])? $list['option_7_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_7_percent'])? $list['option_7_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif

																		@if(isset($list['question_option_8']) && !empty($list['question_option_8']))

																			<tr>
																				<td class="hidden-xs">8</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/8')}}" target="_blank">{{isset($list['question_option_8'])? $list['question_option_8'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_8'])? $list['question_answer_option_8'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_8_percent'])? $list['option_8_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_8_percent'])? $list['option_8_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif

																		@if(isset($list['question_option_9']) && !empty($list['question_option_9']))

																			<tr>
																				<td class="hidden-xs">9</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/9')}}" target="_blank">{{isset($list['question_option_9'])? $list['question_option_9'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_9'])? $list['question_answer_option_9'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_9_percent'])? $list['option_9_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_9_percent'])? $list['option_9_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif

																		@if(isset($list['question_option_10']) && !empty($list['question_option_10']))

																			<tr>
																				<td class="hidden-xs">10</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/10')}}" target="_blank">{{isset($list['question_option_10'])? $list['question_option_10'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_10'])? $list['question_answer_option_10'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_10_percent'])? $list['option_10_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_10_percent'])? $list['option_10_percent'] : '0'}}%
																					</div>
																				</td>
																			</tr>

																		@endif

																	
																		@if(isset($list['question_option_11']) && !empty($list['question_option_11']))

																			<tr>
																				<td class="hidden-xs">11</td>
																				<td><a href="{{url('/all/admin/campaign/participate/question-'.$list['answer_question_id'].'/11')}}" target="_blank">{{isset($list['question_option_11'])? $list['question_option_11'] : ''}}</a></td>
																				<td>{{isset($list['question_answer_option_11'])? $list['question_answer_option_11'] : ''}}</td>
																				<td>
																					<div class="ansPercen">
																						<p style="width: {{isset($list['option_11_percent'])? $list['option_11_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_11_percent'])? $list['option_11_percent'] : '0'}}%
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
			<div class="AnalyticalWrap p-70">
				<div class="container">
					<div class="row">
						<div class="col-xs-12">
							<div class="AnalyticalListItemWrap">
								<ul class="AnalyticalList">
									<li><a href="#">NPS Net Promoter Score</a></li>
									<li><a href="#">CSAT Customer Satisfaction</a></li>
									<li><a href="#">CES Customer Satisfaction</a></li>
									<li><a href="#">Correlation</a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="row m-35">
						<div class="col-md-6 col-sm-6 col-xs-12 p-35">
							<div class="selectnpsq">
								<select>
									<option value="0">option 1</option>
									<option value="0">option 2</option>
									<option value="0">option 3</option>
								</select>
							</div>
						</div>
					</div>
				</div>
			</div>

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