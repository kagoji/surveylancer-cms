@extends('layout.master')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/chartCustom.css') }}" type="text/css" />


<div class="campTabBody">
    <div class="container">

        <div class="row m-35 pc-40">


            <div class="col-sm-12 col-xs-12 p-35 pc-40">
                <div class="tabbable">
                    <div class="panel-body">
                        <form method="get" action="{{url('/requester/text/question/answer/participate/countdown')}}">
                            <div class="row">
                                
                            <!--SHOW ERROR MESSAGE DIV-->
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
                            <!--END ERROR MESSAGE DIV-->

                                <div class="col-md-4">
                                    <div class="form-group has-feedback">
                                        <label style="padding-bottom:3px;">
                                            <strong>Search Text</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <input type="text" class="form-control" name="search_text" value="{{isset($_GET['search_text'])? $_GET['search_text'] : ''}}" required="">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group has-feedback">
                                        <label>
                                            <strong>Search by Campaign : </strong>
                                        </label>
                                        <select class="form-control search-select select_campaign" name="search_campaign_id">
                                            <option {{(isset($_GET['search_campaign_id']) && ($_GET['search_campaign_id']==0)) ? 'selected' : ''}} value="0">Select Campaign</option>

                                            @if(!empty($all_campaign) && count($all_campaign) > 0)
                                            @foreach($all_campaign as $key => $list)
                                            <!-- <option {{(isset($_GET['search_campaign_id']) && ($_GET['search_campaign_id'] == $list->id)) ? 'selected' : ''}} value="{{$list->id}}">{{$list->campaign_name}}</option> -->
                                            <option value="{{$list->id}}">{{$list->campaign_name}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="select_question">

                                </div>
                                <div class="col-md-1" style="margin-top:25px;">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary btn-squared btnSubmit" value="Search">
                                    </div>
                                </div>
                                <div class="col-md-1" style="margin-top:25px;">
                                    <div class="form-group">
	                                	<a href="{{url('requester/text/question/answer/participate/countdown')}}" class="btn btn-primary btn-squared" style=" float: right;"  data-toggle="tooltip" title="Reload.">
	                                		<i class="fa fa-refresh" aria-hidden="true"></i>
	                                	</a>
	                                </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id']))

	<div class="npsWrap p-70">
	    <div class="container">
	        <div class="row m-35">
	            <div class="col-md-12 col-sm-12 col-xs-12 p-35">
	                <h5><b>Search Text :</b> {{isset($_GET['search_text'])? $_GET['search_text'] : ''}}</h5>
	                <h5><b>Campaign :</b> {{isset($campaign_info->campaign_title)? $campaign_info->campaign_title : ''}}</h5>
	                <h5><b>Question :</b> {{isset($question_info->question_title)? $question_info->question_title : ''}}</h5>
	                <p>&nbsp;</p>
	            </div>
	        </div>
	        <div class="row m-35 mc-40">
	            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
	                <div class="npsSingleBox borderGray br20 p20">
	                    <h3 class="qTitle text-center">
	                        Text Count
	                    </h3>
	                    <div class="PromoteScore">
	                        <p>{{isset($total_content)? $total_content : 0}}</p>
	                    </div>
	                </div>
	            </div>

	        </div>
	    </div>
	</div>

@elseif(!empty($_GET['search_campaign_id']))

	<div class="row page_row">
	    <div class="col-md-12">
	        <div class="col-md-12 alert alert-success dash_pad_0">
	            <div class="row page_row_dash">
	                <div class="col-md-12 text-center" style="color: #000000;">
	                    <p class="text-center">No question available, please select question.</p>
	                </div>
	            </div>
	        </div>
	    </div>
	</div>

@endif



@endsection
@section('JScript')

<script>
    $(function() {
        var site_url = $('.site_url').val();
        
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();   
        });

        jQuery('.select_campaign').change(function() {

            var campaign = jQuery(this).val();
            var site_url = jQuery('.site_url').val();

            if (campaign.length != 0) {

                var request_url = site_url + '/requester/ajax/get/text/question/by/campaign-' + campaign;

                jQuery.ajax({
                    url: request_url,
                    type: "get",
                    success: function(data) {

                        jQuery('.select_question').html(data);
                    }
                });

            } else alert("Please Select Question");

        });
    })
</script>
@endsection