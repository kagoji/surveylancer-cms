@extends('layout.master')
@section('content')

	<div class="row">
		<div class="col-md-12">

	        <div class="panel-body">
				<div id="accordion" class="panel-group accordion accordion-custom accordion-teal">
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4 class="panel-title">
								<a href="#faq_1_1" data-parent="#accordion" data-toggle="collapse" class="accordion-toggle">
									<i class="icon-arrow"></i>
									How to create a Survey/Campaign? 
								</a>
							</h4>
						</div>
						<div class="panel-collapse collapse in" id="faq_1_1">
							<div class="panel-body">
								Go to Campaign menu and click Add Campaign.
							</div>
						</div>
					</div>
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4 class="panel-title">
							<a href="#faq_1_2" data-parent="#accordion" data-toggle="collapse" class="accordion-toggle collapsed">
								<i class="icon-arrow"></i>
								How to add/edit question?
							</a></h4>
						</div>
						<div class="panel-collapse collapse" id="faq_1_2">
							<div class="panel-body">
								In the Question Menu you will find Add Question. Click there and insert your questions. You can Add, Remove as well as manage your question types from this panel. Please make sure to unpublish the campaign before you edit the questions.
							</div>
						</div>
					</div>
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4 class="panel-title">
							<a href="#faq_1_3" data-parent="#accordion" data-toggle="collapse" class="accordion-toggle collapsed">
								<i class="icon-arrow"></i>
								How to remove/unpublish a Survey?
							</a></h4>
						</div>
						<div class="panel-collapse collapse" id="faq_1_3">
							<div class="panel-body">
								In the Campaign menu, click Campaign List. Now click on Action button in the right side of the campaign and select Unpublish.
							</div>
						</div>
					</div>
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4 class="panel-title">
							<a href="#faq_1_4" data-parent="#accordion" data-toggle="collapse" class="accordion-toggle collapsed">
								<i class="icon-arrow"></i>
								What if I don’t have my own questions? Or how to create survey using Templates?
							</a></h4>
						</div>
						<div class="panel-collapse collapse" id="faq_1_4">
							<div class="panel-body">
								If you are not sure about how to make your questionnaire, No Problem, we have a lot of question templates for you. Just select template you like and your survey is ready!
							</div>
						</div>
					</div>
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4 class="panel-title">
							<a href="#faq_1_5" data-parent="#accordion" data-toggle="collapse" class="accordion-toggle collapsed">
								<i class="icon-arrow"></i>
								How to view reports?
							</a></h4>
						</div>
						<div class="panel-collapse collapse" id="faq_1_5">
							<div class="panel-body">
								Click on Report menu. Select the campaign/survey. The panel will show you the report. You can see both General Report and Analytical Reports as well as you can export the report in excel.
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

        })
        $(document).ready(function(){
		  $('[data-toggle="tooltip"]').tooltip();   
		});
    </script>
@endsection