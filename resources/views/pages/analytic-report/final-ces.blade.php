@extends('layout.master')
@section('content')
<!--SHOW ERROR MESSAGE DIV-->
<link rel="stylesheet" href="{{ asset('assets/css/chartCustom.css') }}" type="text/css" />

<div class="container">
    <div class="row">
        <div class="col-xs-12">
            <div class="AnalyticalReportMenueItemWrap">
                <div class="graphTabContent">
                    <a href="{{url('/final/nps/report')}}" class="btn graphTabItem"><span data-toggle="tooltip" title="Net Promoter Score.">NPS Net Promoter Score</span></a>
                    <a href="{{url('/final/ces/report')}}" class="btn graphTabItem active"><span data-toggle="tooltip" title="Customer Effort Score.">CES Customer Effort Score</span></a>
                    <a href="{{url('/final/csat/report')}}" class="btn graphTabItem"><span data-toggle="tooltip" title="Customer Satisfaction Score">CSAT Customer Satisfaction</span></a>
                    <a href="{{url('/corelation/report?search_campaign_id='.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}" class="btn graphTabItem"><span data-toggle="tooltip" title="Relation between 2 questions.">Correlation</span></a>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="campTabBody">
    <div class="container">
        <div class="row m-35 pc-40">
            <div class="col-sm-6 col-xs-12 p-35 pc-40">
                <div class="tabbable">
                    <div class="panel-body">
                        <form method="get" action="{{url('/final/ces/report')}}">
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
                                <div class="col-md-5">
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
                                <div class="col-md-2" style="margin-top:25px;">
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
                        <ul class="nav nav-tabs">
                            <li role="presentation"><a href="{{url('campaign/final/report')}}"><span data-toggle="tooltip" title="Overall report of the survey.">General</span></a></li>
                            <li role="presentation" class="active"><a href="{{url('final/nps/report')}}"><span data-toggle="tooltip" title="Several analytical reports.">Analytical</span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id']))

    <!-- ####columnbarchart###### -->

    <!-- <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script> -->
    <script src="{{asset('charts/loader.js')}}"></script>
    <script type="text/javascript">
        google.charts.load('current', {
            'packages': ['bar']
        });
        google.charts.setOnLoadCallback(drawStuff);

        function drawStuff() {
            var data = new google.visualization.arrayToDataTable([
                ['Opening Move', 'Percentage'],
                [" ", 0],
                ["Detractors", <?php echo isset($report_info->option_3_percent) ? $report_info->option_3_percent : 0; ?>],
                [" ", 0],
                ["Passives", <?php echo isset($report_info->option_2_percent) ? $report_info->option_2_percent : 0; ?>],
                [" ", 0],
                ["Promoters", <?php echo isset($report_info->option_1_percent) ? $report_info->option_1_percent : 0; ?>],
                [" ", 0],
            ]);

            var options = {
                width: '70%',
                height: 280,
                legend: {
                    position: 'none'
                },
                chart: {
                    // title: '<?php echo $report_info->analytic_report_details_question_title; ?>'
                },
                axes: {
                    x: {
                        0: {
                            side: 'bottom',
                            label: ''
                        }
                    }
                },
                bar: {
                    groupWidth: "30%"
                }
            };

            var chart = new google.charts.Bar(document.getElementById('top_x_div'));
            chart.draw(data, options);
        };
    </script>

    <div class="npsWrap p-70">
        <div class="container">
            <div class="row m-35">
                <div class="col-md-12 col-sm-12 col-xs-12 p-35">
                    <h5><b>Campaign :</b> {{isset($report_info->analytic_report_campaign_title)? $report_info->analytic_report_campaign_title : ''}}</h5>
                    <h5><b>Question :</b> {{isset($report_info->analytic_report_details_question_title)? $report_info->analytic_report_details_question_title : ''}}</h5>
                    <p>&nbsp;</p>
                </div>
            </div>
            <div class="row m-35 mc-40">

                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                    <div class="npsSingleBox borderGray br20 p20">
                        <h3 class="qTitle text-center">
                            Customer Effort Score
                        </h3>
                        <div class="FollowUpWrap align-items-center">
                            <table class="table FollowUpTable cesFollowUpTable">
                               
                                <tr>
                                    <td colspan="{{round(isset($report_info->analytic_report_ces_difficult)? $report_info->analytic_report_ces_difficult/10 : 0)+1}}" class="text-center">
                                        <p>&nbsp;</p>
                                        <h5>&nbsp;</h5>
                                    </td>
                                    <td colspan="{{round(isset($report_info->analytic_report_ces_moderate)? $report_info->analytic_report_ces_moderate/10 : 0)+1}}" class="text-center Passives">
                                        <p>&nbsp;</p>
                                        <h5>&nbsp;</h5>
                                    </td>
                                    <td colspan="{{round(isset($report_info->analytic_report_ces_easy)? $report_info->analytic_report_ces_easy/10 : 0)+1}}" class="text-center promoter">
                                        <p>&nbsp;</p>
                                        <h5>&nbsp;</h5>
                                    </td>
                                </tr>
                            </table>
                            <div class="cesScoreTable">
                                <div class="cesScoreItem">
                                    <p>Very Difficult</p>
                                    <h5>({{isset($report_info->analytic_report_ces_difficult)? $report_info->analytic_report_ces_difficult : 0}}%)</h5>
                                </div>
                                <div class="cesScoreItem">
                                    <p>Moderate</p>
                                    <h5>({{isset($report_info->analytic_report_ces_moderate)? $report_info->analytic_report_ces_moderate : 0}}%)</h5>
                                </div>
                                <div class="cesScoreItem">
                                    <p>Very Easy</p>
                                    <h5>({{isset($report_info->analytic_report_ces_easy)? $report_info->analytic_report_ces_easy : 0}}%)</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                    <div class="npsSingleBox borderGray br20 p20">
                        <h3 class="qTitle text-center">
                            CES Score
                        </h3>
                        <div class="PromoteScore">
                            <p>{{isset($report_info->analytic_report_is_ces)? $report_info->analytic_report_is_ces : 0}}</p>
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

                var request_url = site_url + '/ajax/get/question/by/campaign-' + campaign;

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