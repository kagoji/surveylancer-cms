@extends('layout.master')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- start: FORM VALIDATION 2 PANEL -->
            <div class="panel panel-default btn-squared">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Create Conditional Question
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
                            <li>
                                <a href="{{url('/question/create')}}">
                                    <i class="green fa fa-bell"></i> Add Question
                                </a>
                            </li>
                            <li class="">
                                <a href="{{url('/question/list')}}">
                                    <i class="green clip-feed"></i> Question List
                                </a>
                            </li> 
                            <li class="">
                                <a href="{{url('/conditional/question/list')}}">
                                    <i class="green clip-feed"></i>Conditional Question List
                                </a>
                            </li>
                        </ul>


                        <div class="tab-content">
                            <div id="create_album" class="tab-pane active">
                                <div class="row">
                                    <div class="col-md-12">
                                        
                                        <form role="form" class="form-horizontal" action="{{ url('/conditional/question/save') }}"
                                              id="question" method="post" role="form" enctype="multipart/form-data">
                                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                                            <input type="hidden" name="conditional_question_id" value="{{isset($question_id)? $question_id : ''}}">
                                            <input type="hidden" name="conditional_question_campaign_id" value="{{isset($campaign_id)? $campaign_id : ''}}">

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Campaign Name</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">

                                                    @if(!empty($campaign_info))
                                                        <input type="text" class="form-control" name="campaign_title" value="{{isset($campaign_info->campaign_title)? $campaign_info->campaign_name : ''}}" readonly="">
                                                    @endif

                                                </div>
                                            </div>

                                            @if(!empty($selected_question_info))

                                                <div class="form-group">
                                                    <label class="col-sm-3 control-label">
                                                        <strong>Question Title</strong>
                                                        <span class="symbol required" aria-required="true"></span>
                                                    </label>
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control" name="question_title" value="{{isset($selected_question_info->question_title)? $selected_question_info->question_title : ''}}" readonly="">
                                                    </div>
                                                </div>


                                                @if(isset($selected_question_info->question_option_1) && !empty($selected_question_info->question_option_1))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_1)? $selected_question_info->question_option_1 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_1">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_2) && !empty($selected_question_info->question_option_2))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_2)? $selected_question_info->question_option_2 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_2">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_3) && !empty($selected_question_info->question_option_3))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_3)? $selected_question_info->question_option_3 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_3">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_4) && !empty($selected_question_info->question_option_4))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_4)? $selected_question_info->question_option_4 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_4">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_5) && !empty($selected_question_info->question_option_5))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_5)? $selected_question_info->question_option_5 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_5">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_6) && !empty($selected_question_info->question_option_6))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_6)? $selected_question_info->question_option_6 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_6">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_7) && !empty($selected_question_info->question_option_7))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_7)? $selected_question_info->question_option_7 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_7">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_8) && !empty($selected_question_info->question_option_8))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_8)? $selected_question_info->question_option_8 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_8">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_9) && !empty($selected_question_info->question_option_9))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_9)? $selected_question_info->question_option_9 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_9">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_10) && !empty($selected_question_info->question_option_10))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_10)? $selected_question_info->question_option_10 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_10">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif

                                                @if(isset($selected_question_info->question_option_11) && !empty($selected_question_info->question_option_11))

                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">
                                                            <strong>{{isset($selected_question_info->question_option_11)? $selected_question_info->question_option_11 : ''}}</strong>
                                                        </label>
                                                        <div class="col-sm-6">
                                                            <select id="form-field-select-3" class="form-control search-select" name="question_for_option_11">
                                                                <option value="">&nbsp;Please Select a Question</option>
                                                                @if(!empty($question_info))
                                                                @foreach($question_info as $key =>$question)
                                                                    <option value="{{$question->id}}">{{$question->question_title}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>

                                                    </div>

                                                @endif


                                            @endif

                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                </div>
                                                <div class="col-sm-4">
                                                    <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                                                    <input class="btn btn-success btn-squared" name="submit" value="Save" type="submit">
                                                </div>
                                                <div class="col-sm-4">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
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
                    conditional_question_campaign_id: {
                        required: true
                    },
                    conditional_question_id: {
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