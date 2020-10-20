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
                    <form method="get"  action="{{url('/csat/report')}}">

                        <div class="col-md-3">
                            <div class="form-group has-feedback ">
                                <label for="search_from">
                                    <strong>Search by Campaign : </strong>
                                </label>
                                <select class="form-control search-select select_campaign" name="search_campaign_id">
                                    <option {{(isset($_GET['search_campaign_id']) && ($_GET['search_campaign_id']==0)) ? 'selected' : ''}} value="0">Select Campaign</option>

                                    @if(!empty($all_campaign) && count($all_campaign) > 0)
                                    @foreach($all_campaign as $key => $list)
                                        <option {{(isset($_GET['search_campaign_id']) && ($_GET['search_campaign_id'] == $list->id)) ? 'selected' : ''}} value="{{$list->id}}">{{$list->campaign_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="select_question">
                            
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


    @if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id']))

    	<div class="row page_row">
    		<div class="col-md-12">
    			<div class="col-md-12 alert alert-success dash_pad_0">
    				<div class="row page_row_dash">


                        <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-purple">Question : {{isset($question_summery['question_title'])? $question_summery['question_title'] : ''}}</a><strong></div>
    					<div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
    						<div class="report_view reprt_color_1 cursor dashborad_menus centered">
    							<p class="report_name">	
    								<a href="#">NPS</a>
    							</p><br>
    							<p class="report_name">	
    								<a href="#">{{isset($question_summery['nps_value'])? $question_summery['nps_value'] : 0}} ({{isset($question_summery['nps_percent_value'])? $question_summery['nps_percent_value'] : 0}} %)</a>
    							</p>
    						</div>
    					</div>



                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">{{isset($question_summery['question_option_1'])? $question_summery['question_option_1'] : ''}}</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($question_summery['question_answer_option_1'])? $question_summery['question_answer_option_1'] : 0}} ({{isset($question_summery['option_1_percent'])? $question_summery['option_1_percent'] : 0}} %)</a>
                                </p>
                            </div>
                        </div>


                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">{{isset($question_summery['question_option_2'])? $question_summery['question_option_2'] : ''}}</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($question_summery['question_answer_option_2'])? $question_summery['question_answer_option_2'] : 0}} ({{isset($question_summery['option_2_percent'])? $question_summery['option_2_percent'] : 0}} %)</a>
                                </p>
                            </div>
                        </div>


                        <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">{{isset($question_summery['question_option_3'])? $question_summery['question_option_3'] : ''}}</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($question_summery['question_answer_option_3'])? $question_summery['question_answer_option_3'] : 0}} ({{isset($question_summery['option_3_percent'])? $question_summery['option_3_percent'] : 0}} %)</a>
                                </p>
                            </div>
                        </div>


                        <!-- <div class="col-md-3" style="margin-top: 20px;  padding-left: 40px;">
                            <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                                <p class="report_name"> 
                                    <a href="#">{{isset($question_summery['question_option_4'])? $question_summery['question_option_4'] : ''}}</a>
                                </p><br>
                                <p class="report_name"> 
                                    <a href="#">{{isset($question_summery['question_answer_option_4'])? $question_summery['question_answer_option_4'] : 0}} ({{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : 0}} %)</a>
                                </p>
                            </div>
                        </div> -->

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
        $(function () {
            var site_url = $('.site_url').val();

            jQuery('.select_campaign').change(function(){

                var campaign = jQuery(this).val();
                var site_url = jQuery('.site_url').val();

                if(campaign.length !=0){

                    var request_url = site_url+'/ajax/get/question/by/campaign-'+campaign;

                    jQuery.ajax({
                        url: request_url,
                        type: "get",
                        success:function(data){

                            jQuery('.select_question').html(data);
                        }
                    });

                }else alert("Please Select Question");

            });
        })
    </script>
@endsection