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
	@import url('https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700;800&display=swap');
	/* font-family: 'Rubik', sans-serif; */

	@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
	/* font-family: 'Poppins', sans-serif; */

	.bgGray {
		background: #F8F8FA;
	}

	.br20 {
		border-radius: 20px;
	}

	.p20 {
		padding: 20px;
	}

	.p-70 {
		padding: 0 70px;
	}

	.m-35 {
		margin: 0 -15px;
	}

	.p-35 {
		padding: 0 15px;
	}

	.chartMainBody,
	.surveyResultBody,
	.campTabBody {
		padding: 0 0px;
	}

	.Title {
		font-family: 'Poppins', sans-serif;
		font-weight: 600;
		font-size: 30px;
		color: #CE367F;
		margin-bottom: 25px;
	}

	.secTitle {
		font-family: 'Poppins', sans-serif;
		font-weight: 500;
		font-size: 20px;
		color: #231E4A;
		margin-bottom: 20px;
	}

	.singleBox {
		position: relative;
		/* background: #d5efc8; */
		min-height: 130px;
		margin-bottom: 30px;
	}

	.icon {
		position: absolute;
		top: 15px;
		right: 20px;
		display: flex;
		align-items: center;
		justify-content: center;
		width: 62px;
		height: 62px;
		border-radius: 20px;
		background: #fff;
	}

	.singleBoxTitle {
		font-family: 'Rubik', sans-serif;
		font-size: 50px;
		font-weight: 400;
		margin: 0 0 15px;
		color: #48474E;
	}

	.singleBoxSubTitle {
		font-family: 'Poppins', sans-serif;
		font-size: 18px;
		font-weight: 300;
		margin: 0;
		color: #737381;
	}

	.SurveyorCountBoxContent {
		display: flex;
	}

	.SurveyorCountBox {
		width: 100%;
		border-right: 1px solid rgba(220, 220, 230, 0.4);
		padding: 10px;
	}

	.SurveyorCountBox:last-child {
		border-right: none;
	}

	.SurveyorTitle {
		font-family: 'Rubik', sans-serif;
		font-size: 30px;
		font-weight: 400;
		margin: 10px 0;
		color: #48474E;
	}

	.SurveyorType {
		font-family: 'Poppins', sans-serif;
		font-size: 13px;
		font-weight: 300;
		margin: 0;
		color: #737381;

	}

	.SurveyorCountBox.active {}

	.SurveyorCountBox.active .SurveyorTitle {
		color: #CE367F;
		font-weight: 500;
	}

	.SurveyorCountBox.active .SurveyorType {
		color: #CE367F;
		font-weight: 500;
	}

	.SurveyorCountBox.reportDate {}

	.SurveyorCountBox.reportDate .SurveyorTitle {
		color: #FFA733;
	}

	.SurveyorCountBox.reportDate .SurveyorType {
		color: #FFA733;
	}

	.campainTab {}

	.campainTab .nav {
		display: flex;
		align-items: center;
		justify-content: flex-end;
		box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.06);
		border-radius: 20px;
		max-width: 260px;
		width: 100%;
		border: none;
		margin-left: auto;
	}

	.campainTab .nav li {
		float: none;
		margin: 0;
	}

	.campainTab .nav li a {
		background: transparent;
		box-shadow: none;
		border-radius: 0;
		color: #A7A7B7;
		font-size: 16px;
		font-weight: 400;
		font-family: 'Poppins', sans-serif;
		border: none;
		height: 50px;
		display: flex;
		align-items: center;
		justify-content: center;
		width: 130px;
		transition: all 0.5s;
		margin: 0;
		border: none !important;
		background: #fff;
	}

	.campainTab .nav li.active a {
		background: #CE367F;
		color: #fff;
		box-shadow: 0px 10px 20px rgba(206, 54, 127, 0.18);
	}


	.campainTab .nav li:first-child a {
		border-radius: 16px 0 0 16px !important;
	}

	.campainTab .nav li:last-child a {
		border-radius: 0 16px 16px 0 !important;
	}


	.graphTypeWrap {
		display: flex;
		align-items: center;
		justify-content: space-between;
	}

	.graphTabContent {
		display: flex;
		align-items: center;
		justify-content: flex-end;
		box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.06);
		border-radius: 16px;
	}

	.graphTabItem {
		background: transparent;
		box-shadow: none;
		border-radius: 0;
		color: #A7A7B7;
		font-size: 16px;
		font-weight: 400;
		font-family: 'Poppins', sans-serif;
		border: none;
		height: 50px;
		display: flex;
		align-items: center;
		justify-content: center;
		width: 88px;
		transition: all 0.5s;
	}

	.btnSubmit {
		background: #CE367F;
		color: #fff;
		border: none;
		width: 130px;
		border-radius: 16px !important;
		height: 34px;
		outline: none !important;
		box-shadow: none !important;
	}

	.graphTabItem+.graphTabItem {
		border-left: 1px solid rgba(220, 220, 230, 0.4);
	}

	.graphTabItem:active,
	.graphTabItem:focus {
		box-shadow: none;
	}

	.graphTabItem.active,
	.graphTabItem:hover {
		background: #CE367F;
		color: #fff;
		box-shadow: 0px 10px 20px rgba(206, 54, 127, 0.18);
	}

	.graphTabItem.active,
	.graphTabItem:hover {
		border-color: #CE367F;
	}

	.graphTabItem.active+.graphTabItem {
		border-color: #CE367F;
	}

	.graphTabItem:first-child {
		border-radius: 16px 0 0 16px;
	}

	.graphTabItem:last-child {
		border-radius: 0 16px 16px 0;
	}

	.chartMainBody .chartBody {
		border: none;
		background: #F8F8FA;
		border-radius: 20px;
		overflow: hidden;
	}

	.chartMainBody .chartBody .panel-heading {
		color: #333;
		background-color: #F8F8FA;
		border: none;
		background-image: none;
		padding: 25px;
	}

	.chartMainBody .chartBody .panel-body svg rect {
		fill: #F8F8FA;
	}

	.qTitleWrap {
		display: flex;
		z-index: 1;
		position: relative;
	}

	.qnumber {
		min-width: 70px;
		width: 70px;
		height: 70px;
		display: flex;
		align-items: center;
		justify-content: center;
		color: #CE367F;
		font-size: 33px;
		font-weight: 400;
		font-family: 'Poppins', sans-serif;
		background: #fff;
		margin-right: 15px;
		border-radius: 16px;
	}

	.qTitle {
		margin: 0;
		color: #231E4A;
		font-size: 24px;
		font-weight: 400;
		font-family: 'Poppins', sans-serif;
	}

	.ansPercen {
		display: flex;
		align-items: center;
	}

	.ansPercen p {
		margin: 0 10px 0 0;
		height: 10px;
		background: #ce367f;
	}

	.top_x_div_bar {
		margin-top: 100px;
	}

	.top_x_div_bar>div {
		margin: 0 auto;
	}

	.surveyResultTabContent {
		border: none;
		padding: 0;
	}
</style>


<div class="campBody">

	<div class="campTabBody">
		<div class="container">
			<div class="row m-35">
				<div class="col-sm-6 col-xs-12 p-35">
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
				<div class="col-sm-6 col-xs-12 p-35">
					<div class="panel-body campainTab">
						<div class="form-group">
							<label for="search_from">
								<strong> &nbsp; </strong>
							</label>
							<ul class="nav nav-tabs" role="tablist">
								<li role="presentation" class="active"><a href="#General" aria-controls="home" role="tab" data-toggle="tab">General</a></li>
								<li role="presentation"><a href="#Analytical" aria-controls="Analytical" role="tab" data-toggle="tab">Analytical</a></li>
							</ul>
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
						<div class="row">
							<div class="col-xs-12">
								<h2 class="Title">{{isset($target_info->campaign_title)? $target_info->campaign_title : ''}} </h1>
									<h3 class="secTitle">Survey Results </h3>
							</div>
						</div>
						<div class="row m-35">
							<div class="col-col-md-6 col-sm-6 col-12 p-35">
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
									<div class="col-md-6 col-sm-12 col-12">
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
							<div class="col-col-md-6 col-sm-6 col-12 p-35">
								<div class="singleBox bgGray br20 SurveyorCountBoxContent">
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($total_assign_surveyer)? $total_assign_surveyer : ''}}</h3>
										<p class="SurveyorType text-center">Assigned Surveyor</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($total_participate)? $total_participate : ''}}</h3>
										<p class="SurveyorType text-center">Individual User</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($total_anonymous_participate)? $total_anonymous_participate : ''}}</h3>
										<p class="SurveyorType text-center">Anonymous User</p>
									</div>
									<div class="SurveyorCountBox">
										<h3 class="SurveyorTitle text-center">{{isset($total_hidden_participate)? $total_hidden_participate : ''}}</h3>
										<p class="SurveyorType text-center">Hidden User</p>
									</div>
									<div class="SurveyorCountBox active">
										<h3 class="SurveyorTitle text-center">{{isset($total_num_of_surveyer)? $total_num_of_surveyer : ''}}</h3>
										<p class="SurveyorType text-center">Total Surveyor</p>
									</div>
								</div>
							</div>
						</div>
						<div class="row m-35">
							<div class="col-md-6 col-sm-12 col-12 p-35">
								<div class="row">
									<div class="col-md-3 col-sm-6 col-xs-12">
										<div class="singleBox bgGray br20 SurveyorCountBoxContent">
											<div class="SurveyorCountBox">
												<h3 class="SurveyorTitle">{{isset($ago)? $ago : ''}}</h3>
												<p class="SurveyorType">Days ago <br> Survey Started</p>
											</div>
										</div>
									</div>
									<div class="col-md-3 col-sm-6 col-xs-12">
										<div class="singleBox bgGray br20 SurveyorCountBoxContent">
											<div class="SurveyorCountBox">
												<h3 class="SurveyorTitle">{{isset($left)? $left : ''}}</h3>
												<p class="SurveyorType">Days <br> Time Left</p>
											</div>
										</div>
									</div>
									<div class="col-md-6 col-sm-6 col-xs-12">
										<div class="singleBox bgGray br20 SurveyorCountBoxContent">
											<div class="SurveyorCountBox text-center">
												<h3 class="SurveyorTitle">{{isset($target_info->campaign_target_user)? $target_info->campaign_target_user : ''}}</h3>
												<p class="SurveyorType">Target Number of Survey</p>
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
							<div class="col-col-md-6 col-sm-6 col-12 p-35">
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
						<div class="row m-35">
							<div class="col-col-md-6 col-sm-6 col-12 p-35">
								<h3 class="secTitle">Survey Report: Question pro: Sample Customer <br> Satisfaction Survey</h3>
							</div>
							<div class="col-col-md-6 col-sm-6 col-12 p-35">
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
							<div class="col-col-md-6 col-sm-6 col-12 p-35">
								<div class="graphTypeWrap">
									<h3 class="secTitle">Select Graph Type</h3>
									<div class="graphTabContent">
										<a href="{{url('question/campaign/participate/countdown?search_campaign_id='.$_GET['search_campaign_id'].'&chart=piechart')}}" class="btn graphTabItem {{(isset($_GET['chart'])) && ($_GET['chart'] == 'piechart')? 'active' : ((empty($_GET['chart']))? 'active' : '')}}">
											<i class="fas fa-chart-pie"></i>Pie
										</a>
										<a href="{{url('question/campaign/participate/countdown?search_campaign_id='.$_GET['search_campaign_id'].'&chart=barchart')}}" class="btn graphTabItem {{(isset($_GET['chart'])) && ($_GET['chart'] == 'barchart')? 'active' : ''}}">
											<i class="fas fa-chart-bar"></i>Bar
										</a>
										<a href="{{url('question/campaign/participate/countdown?search_campaign_id='.$_GET['search_campaign_id'].'&chart=linechart')}}" class="btn graphTabItem {{(isset($_GET['chart'])) && ($_GET['chart'] == 'linechart')? 'active' : ''}}">
											<i class="fal fa-chart-line"></i> Line
										</a>
										<!-- <a href="{{url('/admin/campaign/excel/'.$_GET['search_campaign_id'])}}" class="btn graphTabItem">
													<i class="fa fa-file-excel-o" aria-hidden="true"></i> 
													Excel
												</a> -->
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
							<div class="col-12">
								<div class="tab-content">
									<div role="tabpanel" class="tab-pane active" id="Pie">
										<div class="row m-35">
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
														['<?php echo $list['question_option_4']; ?>', <?php echo $list['question_answer_option_4']; ?>]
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

											<div class="col-md-6 col-sm-6 col-xs-12 p-35">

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
																<div id="piechart<?php echo $key; ?>" style="width: 100%; height: 500px; align-content: center;"></div>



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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_1'])? $list['question_option_1'] : ''}}</a></td>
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_2'])? $list['question_option_2'] : ''}}</a></td>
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_3'])? $list['question_option_3'] : ''}}</a></td>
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_4'])? $list['question_option_4'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_4'])? $list['question_answer_option_4'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%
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

										<div class="row m-35">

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
														["<?php echo $list['question_option_3']; ?>", <?php echo $list['question_answer_option_3']; ?>, "gold"],
														["<?php echo $list['question_option_4']; ?>", <?php echo $list['question_answer_option_4']; ?>, "#b87333"]
														// ['<?php echo $list['question_option_new']; ?>', <?php echo $list['question_answer_text_value']; ?>, "#b87333"]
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


											<div class="col-md-6 col-sm-6 col-xs-12 p-35">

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
																<div class="top_x_div_bar" id="top_x_div<?php echo $key; ?>" style="width: 100% !important; height: 500px; align-content: center;">barchart_values<?php echo $key; ?></div><br />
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_1'])? $list['question_option_1'] : ''}}</a></td>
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_2'])? $list['question_option_2'] : ''}}</a></td>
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_3'])? $list['question_option_3'] : ''}}</a></td>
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_4'])? $list['question_option_4'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_4'])? $list['question_answer_option_4'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%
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

										<div class="row m-35">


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
														<?php if (isset($list['question_option_4']) && !empty($list['question_option_4'])) { ?>["<?php echo $list['question_option_4']; ?>", <?php echo $list['question_answer_option_4']; ?>]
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
													};

													var chart = new google.visualization.LineChart(document.getElementById('curve_chart<?php echo $key; ?>'));

													chart.draw(data, options);
												}
											</script>
											<!-- ####end linechart###### -->


											<div class="col-md-6 col-sm-6 col-xs-12 p-35">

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
																<div id="curve_chart<?php echo $key; ?>" style="width: 100%; height: 500px"></div>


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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_1'])? $list['question_option_1'] : ''}}</a></td>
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_2'])? $list['question_option_2'] : ''}}</a></td>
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_3'])? $list['question_option_3'] : ''}}</a></td>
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
																			<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_4'])? $list['question_option_4'] : ''}}</a></td>
																			<td>{{isset($list['question_answer_option_4'])? $list['question_answer_option_4'] : ''}}</td>
																			<td>
																				<div class="ansPercen">
																					<p style="width: {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%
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

				<div class="chartMainBody">
					<div class="container">
						<div class="row m-35">
							<!-- <div class="col-md-6">
						   				<div id="piechart" style="width: 900px; height: 500px;"></div>
						    		</div> -->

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
										['<?php echo $list['question_option_4']; ?>', <?php echo $list['question_answer_option_4']; ?>]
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
										["<?php echo $list['question_option_3']; ?>", <?php echo $list['question_answer_option_3']; ?>, "gold"],
										["<?php echo $list['question_option_4']; ?>", <?php echo $list['question_answer_option_4']; ?>, "#b87333"]
										// ['<?php echo $list['question_option_new']; ?>', <?php echo $list['question_answer_text_value']; ?>, "#b87333"]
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
										<?php if (isset($list['question_option_4']) && !empty($list['question_option_4'])) { ?>["<?php echo $list['question_option_4']; ?>", <?php echo $list['question_answer_option_4']; ?>]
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
									};

									var chart = new google.visualization.LineChart(document.getElementById('curve_chart<?php echo $key; ?>'));

									chart.draw(data, options);
								}
							</script>
							<!-- ####end linechart###### -->


							<div class="col-md-6 col-sm-6 col-xs-12 p-35">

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
												<!-- <div class="panel-tools">
															<a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
															<a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
														</div> -->
											</div>
											<div class="panel-body">
												@if(!empty($_GET['chart']) && ($_GET['chart'] == 'barchart'))
												<div class="top_x_div_bar" id="top_x_div<?php echo $key; ?>" style="width: 100% !important; height: 500px; align-content: center;">barchart_values<?php echo $key; ?></div><br />
												@elseif(!empty($_GET['chart']) && ($_GET['chart'] == 'linechart'))
												<div id="curve_chart<?php echo $key; ?>" style="width: 100%; height: 500px"></div>
												@elseif(!empty($_GET['chart']) && ($_GET['chart'] == 'piechart'))
												<div id="piechart<?php echo $key; ?>" style="width: 100%; height: 500px; align-content: center;"></div>
												@else
												<div id="piechart<?php echo $key; ?>" style="width: 100%; height: 500px; align-content: center;"></div>
												@endif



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
															<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_1'])? $list['question_option_1'] : ''}}</a></td>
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
															<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_2'])? $list['question_option_2'] : ''}}</a></td>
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
															<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_3'])? $list['question_option_3'] : ''}}</a></td>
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
															<td><a href="{{url('all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}" target="_blank">{{isset($list['question_option_4'])? $list['question_option_4'] : ''}}</a></td>
															<td>{{isset($list['question_answer_option_4'])? $list['question_answer_option_4'] : ''}}</td>
															<td>
																<div class="ansPercen">
																	<p style="width: {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($list['option_4_percent'])? $list['option_4_percent'] : '0'}}%
																</div>
															</td>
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