@extends('layout.master')

@section('content')
<div class="row">
    <div class="col-md-12">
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
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-reorder"></i>
                Cpv Banks Questions
            </div>
            <div class="panel-body">
                <div class="panel-group accordion-custom accordion-teal" id="accordion">
                    @foreach($banks as $bank)
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a class="accordion-toggle @if(!$loop->first) collapsed @endif" data-toggle="collapse" data-parent="#accordion" href="#collapse{{ $bank->id }}">
                                    <i class="icon-arrow"></i>
                                    {{ $bank->bank_name }}
                                </a>
                            </h4>
                        </div>
                        <div id="collapse{{ $bank->id }}" class="panel-collapse collapse @if($loop->first) in @endif">
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered table-striped nopadding">
                                        <thead>
                                        <tr>
                                            {{-- <th>#</th> --}}
                                            <th>Question Title</th>
                                            <th>Question Option Type</th>
                                            <th>Question Type</th>
                                            <th>Question For</th>
                                            <th>Question Option</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @php
                                            $cpvQuestion = \App\CpvQuestion::where('qstn_bank_id', $bank->id)
                                                ->join('cpv_question_options','cpv_questions.id','=','cpv_question_options.cpv_question_id')
                                                ->select('cpv_questions.*','cpv_questions.id as question_id','cpv_question_options.*','cpv_question_options.id as question_option_id')
                                                ->get();
                                            $unique = $cpvQuestion->unique('question_id');
                                        @endphp
                                        @if(!empty($unique) && count($unique) > 0)
                                            <?php 
                                                $page=isset($_GET['page'])? ($_GET['page']-1):0;
                                            ?>
                                            @foreach($unique as $key => $question)
                                                <tr>
                                                    {{-- <td>{{($key+1+($perPage*$page))}}</td> --}}
                                                    <td>{{ $question->cpv_question_title }}</td>
                                                    <td>{{ $question->cpv_option_value_type }}</td>
                                                    <td>{{ $question->cpv_question_type }}</td>
                                                    <td>{{ $question->cpv_question_for }}</td>
                                                    <td>
                                                        @php
                                                             $questionOptions = \App\CpvQuestionOption::where('cpv_question_id', $question->cpv_question_id)->get();
                                                        @endphp
                                                        @foreach ($questionOptions as $item)
                                                            <ul>
                                                                <li>{{ $item->cpv_question_option }}</li>
                                                            </ul>
                                                        @endforeach
                                                    </td>
                                                    <td>
                                                        @if($question->cpv_question_status == 1)
                                                            <span class="label label-success">
                                                                Published
                                                            </span>
                                                        @else
                                                            <span class="label label-danger">
                                                                Un-published
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td style="width:14%">
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-purple"><i class="fa fa-wrench"></i> Action</button>
                                                            <button data-toggle="dropdown" class="btn btn-purple dropdown-toggle"><span class="caret"></span>
                                                            </button>
                                                            <ul class="dropdown-menu" role="menu">
                                                                <li>
                                                                    <a href="{{url('/cpv/question/edit/'.$question->question_id)}}">
                                                                        <i class="fa fa-pencil"></i> Edit
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    @if($question->cpv_question_status == 1)
                                                                        <a class="status-change"
                                                                           data-publish-status="0" data-cpv-question-id="{{ $question->id}}" title="Click for unpublish">
                                                                            <i class="fa fa-unlock"></i> Un Publish
                                                                        </a>
                                                                    @else
                                                                        <a class="status-change" title="Click for publish"
                                                                           data-publish-status="1" data-cpv-question-id="{{ $question->id}}">
                                                                            <i class="fa fa-lock"></i> Publish
                                                                        </a>
                                                                    @endif
                                                                </li>
                                                                <li>
                                                                    <a class="question-delete" data-question-id="{{ $question->id}}">
                                                                        <i class="fa fa-trash-o" aria-hidden="true"></i> Delete
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr class="text-center">
                                                <td colspan="17">No Data available</td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('JScript')
    <script>
        $(function(){
            var site_url = $('.site_url').val();

            //Change customer status
            $('.status-change').on('click', function(e){
                e.preventDefault();
                var status = $(this).data('publish-status');
                var id = $(this).data('cpv-question-id');
                console.log(id);

                if(status == 0){
                    bootbox.dialog({
                        message: "Are you sure you want to unpublish this question?",
                        title: "<i class='glyphicon glyphicon-eye-close'></i> Unpublish !",
                        buttons: {
                            danger: {
                                label: "No!",
                                className: "btn-danger btn-squered",
                                callback: function(){
                                    $('.bootbox').modal('hide');
                                }
                            },
                            success:{
                                label: "Yes!",
                                className: "btn-success btn-squared",
                                callback: function(){
                                    $.ajax({
                                        type: 'GET',
                                        url: site_url+'/cpv/question/change/status/'+id+'/'+status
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
                }else{
                    bootbox.dialog({
                        message: "Are you sure you want to publish this question?",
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
                                        url: site_url+'/cpv/question/change/status/'+id+'/'+status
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

            //Delete customer
            $('.question-delete').on('click', function (e) {
                e.preventDefault();
                var id = $(this).data('question-id');
                bootbox.dialog({
                    message: "Are you sure to delete this question?",
                    title: "<i class='glyphicon glyphicon-trash'></i> Delete !",
                    buttons: {
                        success: {
                            label: "No",
                            className: "btn-success btn-squared",
                            callback: function() {
                                $('.bootbox').modal('hide');
                            }
                        },
                        danger: {
                            label: "Delete!",
                            className: "btn-danger btn-squared",
                            callback: function() {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url+'/cpv/question/delete/'+id,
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
            })
        });
    </script>
@endsection