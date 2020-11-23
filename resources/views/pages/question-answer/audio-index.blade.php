@extends('layout.master')
@section('content')
    <div class="row">
        <div class="col-md-12">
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
            <div class="panel panel-default btn-squared">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Question Audio Answer List
                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <div class="panel-body">

                    <div class="tabbable">

                        <div class="tab-content">
                            <div id="create_question_answer" class="tab-pane active">
                                <div class="row">
                                    <div class="col-md-12">

                                        <form method="get"  action="{{url('question/audio/answer/list')}}">


                                            <div class="col-md-3">
                                                <div class="form-group has-feedback ">
                                                    <label for="search_from">
                                                        <strong>Search by Campaign : </strong>
                                                    </label>
                                                    <select class="form-control search-select" name="answer_campaign_id">
                                                        <option {{(isset($_GET['answer_campaign_id']) && ($_GET['answer_campaign_id']==0)) ? 'selected' : ''}} value="0">All</option>

                                                        @if(!empty($all_campaign) && count($all_campaign) > 0)
                                                        @foreach($all_campaign as $key => $list)
                                                            <option {{(isset($_GET['answer_campaign_id']) && ($_GET['answer_campaign_id'] == $list->id)) ? 'selected' : ''}} value="{{$list->id}}">{{$list->campaign_name}}</option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="form-group has-feedback ">
                                                    <label for="search_from">
                                                        <strong>Search by Question : </strong>
                                                    </label>
                                                    <select class="form-control search-select" name="answer_question_id">
                                                        <option {{(isset($_GET['answer_question_id']) && ($_GET['answer_question_id']==0)) ? 'selected' : ''}} value="0"> All</option>

                                                        @if(!empty($all_question) && count($all_question) > 0)
                                                        @foreach($all_question as $key => $value)
                                                            <option {{(isset($_GET['answer_question_id']) && ($_GET['answer_question_id'] == $value->id)) ? 'selected' : ''}} value="{{$value->id}}">{{$value->question_title}}</option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-1" style="margin-top:22px;">
                                                <div class="form-group">
                                                    <input type="submit" class="btn btn-primary btn-squared" value="Search">
                                                </div>
                                            </div>

                                        </form>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-striped nopadding">
                            <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Campaign Name</th>
                                <th class="text-center">Participate Mobile</th>
                                <th class="text-center">Surveyor Number</th>
                                <th class="text-center">Question Title</th>
                                <th class="text-center">Question Number</th>
                                <th class="text-center">Audio</th>
                                <!-- <th class="text-center">Action</th> -->
                            </tr>
                            </thead>
                            <tbody>
                            @if(!empty($all_content) && count($all_content) > 0)
                                <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                @foreach($all_content as $key => $question)
                                    <tr>
                                        <td class="text-center">{{($key+1+($perPage*$page))}}</td>
                                        <td class="text-center">{{$question->campaign_name}}</td>
                                        <td class="text-center">{{$question->answer_participate_mobile}}</td>
                                        @php
                                            $surveyer_info=\DB::table('surveyer_tbl')->where('id',$question->answer_surveyer_id)->first()
                                        @endphp
                                        <td class="text-center">{{isset($surveyer_info->surveyer_mobile)? $surveyer_info->surveyer_mobile : ''}}</td>
                                        <td class="text-center">{{ str_limit($question->question_answer_title, 150)  }}</td>
                                        <td class="text-center">{{$question->question_position}}</td>
                                        <td class="text-center">
                                            @if(isset($question->question_answer_audio_value) && !empty($question->question_answer_audio_value))
                                                <audio controls>
                                                    <source src="{{url($question->question_answer_audio_value)}}" type="audio/mpeg">
                                                </audio>
                                            @else
                                                <span class="label label-danger btn-squared">Empty</span>
                                            @endif
                                        </td>
                                        <!-- <td style="width:14%" class="text-center">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-purple"><i class="fa fa-wrench"></i> Action</button><button data-toggle="dropdown" class="btn btn-purple dropdown-toggle"><span class="caret"></span></button><ul class="dropdown-menu" role="menu">
                                                    <li>
                                                        @if($question->question_answer_status == 1)
                                                            <a class="status-change"
                                                               data-publish-status="0" data-question-answer-id="{{ $question->question_answer_id}}" title="Click for unpublish">
                                                                <i class="fa fa-unlock"></i> Un Publish
                                                            </a>
                                                        @else
                                                            <a class="status-change " title="Click for publish"
                                                               data-publish-status="1" data-question-answer-id="{{ $question->question_answer_id}}">
                                                                <i class="fa fa-lock"></i> Publish
                                                            </a>
                                                        @endif
                                                    </li>
                                                </ul>
                                            </div>
                                        </td> -->
                                    </tr>
                                @endforeach
                            @else
                                <tr class="text-center">
                                    <td colspan="8">No Data available</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                        {{isset($pagination)? $pagination:""}}
                    </div>

                </div>
            </div>
        </div>
    </div>
    <style type="text/css">
        .table .tbl_image {
            width: 10%;
        }
        .table .tbl_image img {
            width: 50%;
        }
    </style>
@endsection

@section('JScript')
    <script>
        $(function () {
            var site_url = $('.site_url').val();

            //publish and unpublish
            $('.status-change').on('click', function (e) {
                e.preventDefault();
                var status = $(this).data('publish-status');
                var id = $(this).data('question-answer-id');
                if(status == 0) {
                    bootbox.dialog({
                        message: "Are you sure you want to unpublish this answer question ?",
                        title: "<i class='glyphicon glyphicon-eye-close'></i> Unpublish !",
                        buttons: {
                            danger: {
                                label: "No!",
                                className: "btn-danger btn-squared",
                                callback: function() {
                                    $('.bootbox').modal('hide');
                                }
                            },
                            success: {
                                label: "Yes!",
                                className: "btn-success btn-squared",
                                callback: function() {
                                    $.ajax({
                                        type: 'GET',
                                        url: site_url+'/question/answer/change/status/'+id+'/'+status
                                    }).done(function(response){
                                        bootbox.alert(response,
                                            function(){
                                                location.reload(true);
                                            }
                                        );

                                    }).fail(function(response){
                                        bootbox.alert(response);
                                    })
                                }
                            }
                        }
                    });
                } else {
                    bootbox.dialog({
                        message: "Are you sure you want to publish this question ?",
                        title: "<i class='glyphicon glyphicon-eye-open'></i> Publish !",
                        buttons: {
                            danger: {
                                label: "No!",
                                className: "btn-danger btn-squared",
                                callback: function() {
                                    $('.bootbox').modal('hide');
                                }
                            },
                            success: {
                                label: "Yes!",
                                className: "btn-success btn-squared",
                                callback: function() {
                                    $.ajax({
                                        type: 'GET',
                                        url: site_url+'/question/answer/change/status/'+id+'/'+status
                                    }).done(function(response){
                                        bootbox.alert(response,
                                            function(){
                                                location.reload(true);
                                            }
                                        );
                                    }).fail(function(response){
                                        bootbox.alert(response);
                                    })
                                }
                            }
                        }
                    });
                }
            });

            //validate
            $('.validate-status-change').on('click', function (e) {
                e.preventDefault();
                var status = $(this).data('validate-status');
                var id = $(this).data('question-answer-id');

                bootbox.dialog({
                    message: "Are you sure you want to validate this answer question ?",
                    title: "<i class='glyphicon glyphicon-eye-close'></i> Validate !",
                    buttons: {
                        danger: {
                            label: "No!",
                            className: "btn-danger btn-squared",
                            callback: function() {
                                $('.bootbox').modal('hide');
                            }
                        },
                        success: {
                            label: "Yes!",
                            className: "btn-success btn-squared",
                            callback: function() {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url+'/question/answer/validate/status/'+id+'/'+status
                                }).done(function(response){
                                    bootbox.alert(response,
                                        function(){
                                            location.reload(true);
                                        }
                                    );

                                }).fail(function(response){
                                    bootbox.alert(response);
                                })
                            }
                        }
                    }
                });

            });

        });
    </script>
@endsection