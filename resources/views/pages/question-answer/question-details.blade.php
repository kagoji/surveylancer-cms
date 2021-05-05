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




    <div class="row page_row">
        <div class="col-md-12 alert alert-success dash_pad_0">

            <div class="row page_row_dash">
                <div class="col-md-12 text-center" style="color: #000000;"><strong><a class="btn btn-teal"> {{isset($question_info->question_title)? $question_info->question_title : ''}}</a></strong></div>
            </div>

            <div class="row page_row_dash">

                @if(!empty($question_answer_option_1))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <!-- <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}"> -->
                                <p class="report_name"> 
                                    <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/1')}}">{{$question_option_1}}</a>
                                </p><br>
                                @php
                                    $option_1_percent = round((($question_answer_option_1 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_1}} ({{$option_1_percent}}%)</a>
                                </p>
                            <!-- </a> -->
                        </div>
                    </div>

                @endif


                @if(!empty($question_answer_option_2))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/2')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_2}}</a>
                                </p><br>
                                @php
                                    $option_2_percent = round((($question_answer_option_2 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_2}} ({{$option_2_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif


                @if(!empty($question_answer_option_3))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/3')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_3}}</a>
                                </p><br>
                                @php
                                    $option_3_percent = round((($question_answer_option_3 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_3}} ({{$option_3_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif


                @if(!empty($question_answer_option_4))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/4')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_4}}</a>
                                </p><br>
                                @php
                                    $option_4_percent = round((($question_answer_option_4 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_4}} ({{$option_4_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif


                @if(!empty($question_answer_option_5))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/5')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_5}}</a>
                                </p><br>
                                @php
                                    $option_5_percent = round((($question_answer_option_5 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_5}} ({{$option_5_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif


                @if(!empty($question_answer_option_6))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/6')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_6}}</a>
                                </p><br>
                                @php
                                    $option_6_percent = round((($question_answer_option_6 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_6}} ({{$option_6_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif

                @if(!empty($question_answer_option_7))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/7')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_7}}</a>
                                </p><br>
                                @php
                                    $option_7_percent = round((($question_answer_option_7 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_7}} ({{$option_7_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif

                @if(!empty($question_answer_option_8))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/8')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_8}}</a>
                                </p><br>
                                @php
                                    $option_8_percent = round((($question_answer_option_8 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_8}} ({{$option_8_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif

                @if(!empty($question_answer_option_9))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/9')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_9}}</a>
                                </p><br>
                                @php
                                    $option_9_percent = round((($question_answer_option_9 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_9}} ({{$option_9_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif

                @if(!empty($question_answer_option_10))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/10')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_10}}</a>
                                </p><br>
                                @php
                                    $option_10_percent = round((($question_answer_option_10 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_10}} ({{$option_10_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif

                @if(!empty($question_answer_option_11))

                    <div class="col-md-3">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/11')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_11}}</a>
                                </p><br>
                                @php
                                    $option_11_percent = round((($question_answer_option_11 / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_option_11}} ({{$option_11_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif

                @if(!empty($question_answer_text_value))

                    <div class="col-md-3" style="margin-top: 20px;">
                        <div class="report_view reprt_color_1 cursor dashborad_menus centered">
                            <a href="{{url('/all/admin/campaign/participate/question-'.$answer_question_id.'/5')}}">
                                <p class="report_name"> 
                                    <a href="#">{{$question_option_new}}</a>
                                </p><br>
                                @php
                                    $optional_percent = round((($question_answer_text_value / $total_content_check)*100), 2);
                                @endphp
                                <p class="report_name"> 
                                    <a href="#">{{$question_answer_text_value}} ({{$optional_percent}}%)</a>
                                </p>
                            </a>
                        </div>
                    </div>

                @endif




            </div>
                

        </div>
    </div>

    <div class="row">

        <?php
         
        $dataPointsss = array( 
            array("y" => 7,"label" => "March" ),
            array("y" => 12,"label" => "April" ),
            array("y" => 28,"label" => "May" ),
            array("y" => 18,"label" => "June" ),
            array("y" => 41,"label" => "July" )
        );
         
        ?>

        <script>
        window.onload = function() {
         
        var chart = new CanvasJS.Chart("chartContainer", {
            animationEnabled: true,
            title:{
                text: "Chart of question answer"
            },
            axisY: {
                title: "Number of question answer",
                prefix: "",
                suffix:  ""
            },
            data: [{
                type: "bar",
                // yValueFormatString: "$#,##0K",
                yValueFormatString: "",
                indexLabel: "{y}",
                indexLabelPlacement: "inside",
                indexLabelFontWeight: "bolder",
                indexLabelFontColor: "white",
                dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
            }]
        });
        chart.render();
         
        }
        </script>
        <body>
        <div id="chartContainer" style="height: 370px; width: 100%;"></div>
        <!-- <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script> -->
        <script src="{{ asset('assets/charts/canvasjs.js')}}"></script>
        </body>

    </div>

    <div class="row">
        <div class="col-md-12">
            <div style="min-height:100px;overflow-x:auto;">
                <table class="table table-bordered table-hover" id="sample-table-1">
                	<h4 class="text-center">Total Participate {{isset($total_content)? $total_content:''}}</h4>
                    <thead>
	                    <tr>
	                        <th>#</th>
	                        <th>Campaign Name</th>
	                        <th>Participate Number</th>
	                        <th>Question Title</th>
	                        <th>Option 1</th>
	                        <th>Option 2</th>
	                        <th>Option 3</th>
	                        <th>Option 4</th>
	                        <th>Optional Option</th>
	                    </tr>
                    </thead>
                    <tbody>
                    @if (isset($all_content)&& count($all_content)>0)
                        <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                        @foreach ($all_content as $key => $list)
                            <tr>
                                <td>{{($key+1+($perPage*$page))}}</td>
                                <td>{{ $list->campaign_name }}</td>
                                <td>{{ $list->answer_participate_mobile }}</td>
                                <td>{{ $list->question_title }}</td>
                                <td>{{ $list->question_answer_option_1 }}</td>
                                <td>{{ $list->question_answer_option_2 }}</td>
                                <td>{{ $list->question_answer_option_3 }}</td>
                                <td>{{ $list->question_answer_option_4 }}</td>
                                <td>{{ $list->question_answer_text_value }}</td>
                                <!-- <td><a href="{{url('/delete/question/answer/id-'.$list->id)}}">Delete</a></td> -->
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="9">
                                <div class="alert alert-success" role="alert">
                                    <h4>No Data Available !</h4>
                                </div>
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>
            {{isset($pagination)?$pagination:''}}
        </div>

        <!-- END PANEL FOR Album LIST -->
        {{--<div class="text-center">
            {!!$content_all->links()!!}
        </div>--}}


        <link rel="stylesheet" href="{{ asset('assets/plugins/fullcalendar/fullcalendar/fullcalendar.css')}}">

@endsection
@section('JScript')
    <script>
        $(function () {
            var site_url = $('.site_url').val();
        })
    </script>
<!-- 
    <script src="{{ asset('assets/plugins/flot/jquery.flot.js')}}"></script>
    <script src="{{ asset('assets/plugins/flot/jquery.flot.pie.js')}}"></script>
    <script src="{{ asset('assets/plugins/flot/jquery.flot.resize.min.js')}}"></script>
    <script src="{{ asset('assets/plugins/jquery.sparkline/jquery.sparkline.js')}}"></script>
    <script src="{{ asset('assets/plugins/jquery-easy-pie-chart/jquery.easy-pie-chart.js')}}"></script>
    <script src="{{ asset('assets/plugins/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js')}}"></script>
    <script src="{{ asset('assets/plugins/fullcalendar/fullcalendar/fullcalendar.js')}}"></script>
    <script src="{{ asset('assets/js/index.js')}}"></script> -->
@endsection