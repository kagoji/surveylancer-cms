<!DOCTYPE HTML>
<html>
<head>
	<title>{{ isset($page_title) ? $page_title: 'Sheet'}}</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<style type="text/css">
		.texting{
			background-color: #19a15f;
			border: 1px solid;
		}
		.heading{
			text-align: center;
			font-weight: bolder;
			background-color: #92cddc;
			border: 1px solid;
			color: #000;
			font-size: 18px;
		}
		
	</style>
</head> 
<body>

	<div class="container">
		<br/><br/>
		<!-- <center><h4>Campaign Name</h4></center>
		<center><h5>Campaign Target</h5></center> -->
		<table class="table table-hover table-bordered table-striped nopadding">
			<thead>
				<tr class="heading" style="text-align: center;">
					<th colspan="7"> Campaign Name :{{isset($campaign_info->campaign_title)? $campaign_info->campaign_title : ''}}</th>
				</tr>
			</thead>
		</table>
		<br/><br/>

		<table class="table table-hover table-bordered table-striped nopadding">
			<thead>
				<tr class="heading" style="text-align: center;">
					<th> Total Target</th>
					<th> Total Data </th>
					<th> Total Valid Data </th>
					<th> Total Anonymous Data </th>
					<th> Total Hidden Data </th>
					<th> Total Assign Surveyer </th>
				</tr>
			</thead>
			<tbody>
				<tr style="text-align: center;">
					<td> {{isset($campaign_info->campaign_target_user)? $campaign_info->campaign_target_user : ''}} </td>
					<td> {{isset($total_participate)? $total_participate : ''}} </td>
					<td> {{isset($total_valid_participate)? $total_valid_participate : ''}} </td>
					<td> {{isset($total_anonymous_participate)? $total_anonymous_participate : ''}} </td>
					<td> {{isset($total_hidden_participate)? $total_hidden_participate : ''}} </td>
					<td> {{isset($total_assign_surveyer)? $total_assign_surveyer : ''}} </td>
				</tr>
			</tbody>
		</table>
		<br/><br/><br/><br/>

		<table class="table table-hover table-bordered table-striped nopadding">
			<thead>
				<tr class="heading" style="text-align: center;">
					<th style="text-align: left;">Question Title</th>
					<th>Total Data </th>
					<th>Option 1</th>
					<th>Option 2</th>
					<th>Option 3</th>
					<th>Option 4</th>
					<th>Optional </th>

				</tr>
			</thead>
			<tbody>
				@if(!empty($question_details_info))
		            @foreach ($question_details_info as $key => $value)
						<tr style="text-align: center;">
							<td style="text-align: left;"> {{isset($value['question_title'])? $value['question_title'] : ''}} </td>
							<td> {{isset($value['total_content'])? $value['total_content'] : ''}} </td>
							<td> {{isset($value['question_option_1'])? $value['question_option_1'] : ''}} ({{isset($value['question_answer_option_1'])? $value['question_answer_option_1'] : ''}}) </td>
							<td> {{isset($value['question_option_2'])? $value['question_option_2'] : ''}} ({{isset($value['question_answer_option_2'])? $value['question_answer_option_2'] : ''}}) </td>
							<td> {{isset($value['question_option_3'])? $value['question_option_3'] : ''}} ({{isset($value['question_answer_option_3'])? $value['question_answer_option_3'] : ''}}) </td>
							<td> {{isset($value['question_option_4'])? $value['question_option_4'] : ''}} ({{isset($value['question_answer_option_4'])? $value['question_answer_option_4'] : ''}}) </td>
							<td> {{isset($value['question_text_value'])? $value['question_text_value'] : ''}} ({{isset($value['question_answer_text_value'])? $value['question_answer_text_value'] : ''}}) </td>
						</tr>
					@endforeach
				@endif
			</tbody>
		</table>
	</div>

</body>
</html>


