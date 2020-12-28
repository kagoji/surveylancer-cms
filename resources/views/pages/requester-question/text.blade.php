@extends('layout.master')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- start: FORM VALIDATION 2 PANEL -->
            <div class="panel panel-default btn-squared">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Create Text Question
                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    @if($errors->count() > 0 )
                        <div class="alert alert-danger btn-squared">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <h6>The following errors have occurred:</h6>
                            <ul>
                                @foreach( $errors->all() as $message )
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(Session::has('message'))
                        <div class="alert alert-success btn-squared" role="alert">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            {{ Session::get('message') }}
                        </div>
                    @endif
                    @if(Session::has('errormessage'))
                        <div class="alert alert-danger btn-squared" role="alert">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            {{ Session::get('errormessage') }}
                        </div>
                    @endif

                    <div class="tabbable">


                        <ul id="myTab" class="nav nav-tabs tab-bricky">
                            <li class="">
                                <a href="{{url('/requester/question/create')}}">
                                    <i class="green fa fa-bell"></i> Add Question
                                </a>
                            </li>
                            <li class="">
                                <a href="{{url('/requester/question/list')}}">
                                    <i class="green clip-feed"></i> Question List
                                </a>
                            </li>                     
                            <li class="active">
                                <a href="{{url('/requester/text/question')}}">
                                    <i class="green clip-feed"></i> Text Question
                                </a>
                            </li>
                        </ul>


                        <div class="tab-content">
                            <div id="create_album" class="tab-pane active">

                                <div class="row">

		                            <div class="col-md-6">

							            <div class="panel panel-default btn-squared">
							            	<div class="panel-heading">
							                    <i class="fa fa-external-link-square"></i>
							                    Select Campaign
							                </div>
							                <div class="panel-body">
				                                <div class="table-responsive">
				                                    <table class="table table-bordered table-hover" id="sample_5">
				                                        <thead>
				                                        <tr>
				                                            <th>Campaign</th>
				                                        </tr>
				                                        </thead>
				                                        <tbody>
				                                        @if (isset($all_campaign)&& count($all_campaign)>0)
				                                            @foreach ($all_campaign as $key => $list)
				                                                <tr>
				                                                    <td>
				                                                    	<a href="{{url('/requester/text/question?question_campaign_id='.$list->id)}}">
				                                                    		{{ $list->campaign_title }}
				                                                    	</a>
				                                                    </td>
				                                                </tr>
				                                            @endforeach
				                                        @else
				                                            <tr>
				                                                <td colspan="3">
				                                                    <div class="alert alert-success" role="alert">
				                                                        <h4>No Data Available !</h4>
				                                                    </div>
				                                                </td>
				                                            </tr>
				                                        @endif
				                                        </tbody>
				                                    </table>
				                                </div>
				                            </div>
				                        </div>

		                            </div>

		                            @if(isset($_GET['question_campaign_id']) && !empty($_GET['question_campaign_id']))
	                                    <div class="col-md-6">
		                              		<div class="panel panel-default btn-squared">
		                            			<div class="panel-heading">
								                    <i class="fa fa-external-link-square"></i>
								                    Text Question
								                </div>
								                <div class="panel-body">
			                                        <form role="form" class="form-horizontal" action="{{ url('/requester/text/question/save') }}"
			                                              id="question" method="post" role="form" enctype="multipart/form-data">
			                                            <input type="hidden" name="_token" value="{{csrf_token()}}">
			                                            <input type="hidden" name="question_campaign_id" value="{{isset($_GET['question_campaign_id'])? $_GET['question_campaign_id'] : ''}}">
			                                            <div class="form-group">
			                                                <label class="col-sm-12 text-left">
			                                                    <strong>Text Description</strong>
			                                                </label>
		
			                                            </div>
			                                            <div class="form-group">
			                                                <div class="col-sm-12">
			                                                    <textarea name="text_description" class="form-control" cols="20" rows="15"></textarea>
			                                                </div>
			                                            </div>

			                                            <div class="form-group">
			                                                <div class="col-sm-3">
			                                                </div>
			                                                <div class="col-sm-6 text-center">
			                                                    <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
			                                                    <input class="btn btn-success btn-squared" name="submit" value="Save" type="submit">
			                                                </div>
			                                                <div class="col-sm-3">
			                                                </div>
			                                            </div>
			                                        </form>
			                                    </div>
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

            $('#question').validate({
                rules: {
                    text_description: {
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

        })
    </script>
@endsection