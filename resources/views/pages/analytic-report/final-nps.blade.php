@extends('layout.master')
@section('content')
<!--SHOW ERROR MESSAGE DIV-->
<link rel="stylesheet" href="{{ asset('assets/css/chartCustom.css') }}" type="text/css" />

<div class="container">
    <div class="row">
        <div class="col-xs-12">
            <div class="AnalyticalReportMenueItemWrap">
                <div class="graphTabContent">
                    <a href="{{url('/final/nps/report')}}" class="btn graphTabItem active"><span data-toggle="tooltip" title="Net Promoter Score.">NPS Net Promoter Score</span></a>
                    <a href="{{url('/final/ces/report')}}" class="btn graphTabItem"><span data-toggle="tooltip" title="Customer Effort Score.">CES Customer Effort Score</span></a>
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
                        <form method="get" action="{{url('/final/nps/report')}}">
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
                                <div class="col-md-6">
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

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {
        'packages': ['bar']
    });
    google.charts.setOnLoadCallback(drawStuff);

    function drawStuff() {
        var data = new google.visualization.arrayToDataTable([
            ['Opening Move', 'Percentage'],
            [" ", 0],
            ["Detractors", <?php echo isset($report_info->analytic_report_nps_detractors) ? $report_info->analytic_report_nps_detractors : 0; ?>],
            [" ", 0],
            ["Passives", <?php echo isset($report_info->analytic_report_nps_passives) ? $report_info->analytic_report_nps_passives : 0; ?>],
            [" ", 0],
            ["Promoters", <?php echo isset($report_info->analytic_report_nps_promoters) ? $report_info->analytic_report_nps_promoters : 0; ?>],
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

<div class="npsWrap">
    <div class="container">
        <div class="row m-35 pc-40">
            <div class="col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                <h5><b>Campaign :</b> {{isset($report_info->analytic_report_campaign_title)? $report_info->analytic_report_campaign_title : ''}}</h5>
                <h5><b>Question :</b> {{isset($report_info->analytic_report_details_question_title)? $report_info->analytic_report_details_question_title : ''}}</h5>
                <p>&nbsp;</p>
            </div>
        </div>
        <div class="row m-35 pc-40">

            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                <div class="npsSingleBox borderGray br20 p20">
                    <h3 class="qTitle text-center">
                        Average NPS score per customer touchpoint
                    </h3>
                    <div class="npsSpeedMeterWrap">
                        <div id='myChart'></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                <div class="npsSingleBox borderGray br20 p20">
                    <h3 class="qTitle text-center">
                        Net Promote Score
                    </h3>
                    <div class="PromoteScore">
                        <p>{{isset($report_info->analytic_report_nps_value)? $report_info->analytic_report_nps_value : 0}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                <div class="npsSingleBox borderGray br20 p20">
                    <h3 class="qTitle text-center">
                        Average NPS by Industry
                    </h3>
                    <div class="npsBarChartWrap">
                        <div id="top_x_div" style="width: 70%; height: 28px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                <div class="npsSingleBox borderGray br20 p20">
                    <h3 class="qTitle text-center">
                        Detractors: Need Follow Up
                    </h3>
                    <div class="FollowUpWrap">
                        <table class="table FollowUpTable">
                            <tr>
                                <td class="text-center Detractors">1-6</td>
                                <td class="text-center Passives">7-8</td>
                                <td class="text-center promoter">9-10</td>
                            </tr>
                            <tr>
                                <td class="text-center">
                                    <div class="innerBox"></div>
                                </td>
                                <td class="text-center">
                                    <div class="innerBox"></div>
                                </td>
                                <td class="text-center">
                                    <div class="innerBox"></div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">
                                    <p>Detractors</p>
                                    <h5>({{isset($report_info->analytic_report_nps_detractors)? $report_info->analytic_report_nps_detractors : 0}}%)</h5>
                                </td>
                                <td class="text-center">
                                    <p>Passives</p>
                                    <h5>({{isset($report_info->analytic_report_nps_passives)? $report_info->analytic_report_nps_passives : 0}}%)</h5>
                                </td>
                                <td class="text-center">
                                    <p>Promoters</p>
                                    <h5>({{isset($report_info->analytic_report_nps_promoters)? $report_info->analytic_report_nps_promoters : 0}}%)</h5>
                                </td>
                            </tr>
                        </table>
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

<!-- <script src="https://cdn.zingchart.com/zingchart.min.js"></script> -->
<script src="{{asset('zingchart/zingchart.min.js')}}"></script>
<script>

    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();   
    });

    $(document).ready(function() {
        function speedMeter() {
            window.feed = function(callback) {
                var tick = {};
                tick.plot0 = Math.ceil(350 + (Math.random() * 500));
                callback(JSON.stringify(tick));
            };

            var myConfig = {
                type: "gauge",
                globals: {
                    fontSize: 16
                },
                plotarea: {
                    marginTop: 80
                },
                plot: {
                    size: '100%',
                    valueBox: {
                        placement: 'center',
                        text: '%v', //default
                        fontSize: 16,
                        rules: [{
                                rule: '%v >= 100',
                                text: '%v<br>NPS'
                            },
                            {
                                rule: '%v <=  0',
                                text: '%v<br>NPS'
                            },
                            {
                                rule: '%v >=  -100',
                                text: '%v<br>NPS'
                            }
                        ]
                    }
                },
                tooltip: {
                    borderRadius: 5
                },
                scaleR: {
                    aperture: 180,
                    minValue: -100,
                    maxValue: 100,
                    step: 100,
                    center: {
                        visible: false
                    },
                    tick: {
                        visible: false
                    },
                    item: {
                        offsetR: 0,
                        rules: [{
                            rule: '%i == 3',
                            offsetX: 15
                        }]
                    },
                    labels: ['-100', '0', '100'],
                    ring: {
                        size: 50,
                        rules: [{
                                rule: '%v <= -100',
                                backgroundColor: '#F16E64'
                            },
                            {
                                rule: '%v >= 0',
                                backgroundColor: '#3CC273'
                            },
                            {
                                rule: '%v >= 100',
                                backgroundColor: '#29B6F6'
                            }
                        ]
                    }
                },
                // refresh:{  
                //     type:"feed",
                //     transport:"js",
                //     url:"feed()",
                //     interval:1500,
                //     resetTimeout:1000
                // },
                series: [{
                    values: [<?php echo isset($report_info->analytic_report_nps_percent_value) ? $report_info->analytic_report_nps_percent_value : 0; ?>], // starting value
                    backgroundColor: 'black',
                    indicator: [5, 0.5, 5, 5, 0.5],
                    animation: {
                        effect: 2,
                        method: 1,
                        sequence: 4,
                        speed: 900
                    },
                }]
            };

            zingchart.render({
                id: 'myChart',
                data: myConfig,
                height: 350,
                width: '100%'
            });


        }
        speedMeter();
    });
</script>
<script>
    $(function() {
        var site_url = $('.site_url').val();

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