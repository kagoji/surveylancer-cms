@extends('layout.master')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- start: FORM VALIDATION 2 PANEL -->
            <div class="panel panel-default btn-squared">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Edit question
                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <ul class="nav nav-tabs tab-bricky">
                        <li>
                            <a href="{{url('/demo/question/create')}}">
                                <i class="green fa fa-bell"></i> Add Question
                            </a>
                        </li>
                        <li>
                            <a href="{{url('/demo/question/list')}}">
                                <i class="green clip-feed"></i> Question List
                            </a>
                        </li>
                    </ul>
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
                    <form role="form" class="form-horizontal" action="{{ url('/demo/question/update/id-'.$edit->id) }}"
                          id="question" method="post" role="form" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                        
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Category</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <select id="form-field-select-3" class="form-control search-select"
                                        name="question_category">
                                    <option value="">&nbsp;Please Select a Category</option>

                                    @if(!empty($category_info))
                                    @foreach($category_info as $key =>$list)
                                        <option {{($edit->question_category == $list->id) ? "selected" :''}} value="{{$list->id}}">{{$list->category_name}}</option>
                                    @endforeach
                                    @endif

                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question Type</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <select id="form-field-select-3" class="form-control search-select" name="question_type">
                                    <option value="">&nbsp;Please Select a Type</option>
                                    <option {{($edit->question_type == 'multi') ? "selected" :''}} value="multi">Multi</option>
                                    <option {{($edit->question_type == 'single') ? "selected" :''}} value="single">Single</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question Answer Type</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <select id="option_image" class="form-control search-select" name="answer_type">
                                    <option {{($edit->answer_type == 'mcq') ? "selected" :''}}  value="mcq">MCQ</option>
                                    <option {{($edit->answer_type == 'rating') ? "selected" :''}}  value="rating">Rating</option>
                                    <option {{($edit->answer_type == 'dropdown') ? "selected" :''}}  value="dropdown">Dropdown</option>
                                    <option {{($edit->answer_type == 'image') ? "selected" :''}}  value="image">Image</option>
                                    <option {{($edit->answer_type == 'slider') ? "selected" :''}}  value="slider">Slider</option>
                                    <option {{($edit->answer_type == 'text') ? "selected" :''}}  value="text">Text</option>
                                    <option {{($edit->answer_type == 'audio') ? "selected" :''}}  value="audio">Audio</option>
                                </select>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question Title</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_title"  value="{{(isset($edit->question_title) && !empty($edit->question_title))? $edit->question_title:''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 1</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_1"  value="{{(isset($edit->question_option_1) && !empty($edit->question_option_1))? $edit->question_option_1:''}}">
                            </div>
                        </div>

                        <div class="form-group box">
                            <label class="col-sm-3 control-label">
                                <strong>Option 1 Image </strong>
                            </label>
                            <div class="col-sm-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <?php
                                    if ($edit->question_option_1_image != '') {
                                        $question_option_1_image = $edit->question_option_1_image;
                                    } else {
                                        $question_option_1_image = '/images/default.jpg';
                                    }
                                    ?>
                                    <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                        <img width="150px" height="150px" src="{{asset($question_option_1_image)}}" alt="">
                                    </div>
                                    <div class="fileupload-preview fileupload-exists"
                                         style="max-width: 150px; max-height: 150px; line-height: 20px;">
                                    </div>
                                    <div class="user-edit-image-buttons">
                                        <span class="btn btn-light-grey btn-file">
                                            <span class="fileupload-new"><i class="fa fa-picture"></i>
                                                Select image
                                            </span>
                                            <span class="fileupload-exists"><i class="fa fa-picture"></i>
                                                Change
                                            </span>
                                            <input accept="image/*" type="file" name="question_option_1_image" value="{{ $edit->question_option_1_image }}">
                                        </span>
                                        <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                            <i class="fa fa-times"></i> Remove
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 2</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_2"  value="{{(isset($edit->question_option_2) && !empty($edit->question_option_2))? $edit->question_option_2:''}}">
                            </div>
                        </div>

                        <div class="form-group box2">
                            <label class="col-sm-3 control-label">
                                <strong>Option 2 Image </strong>
                            </label>
                            <div class="col-sm-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <?php
                                    if ($edit->question_option_2_image != '') {
                                        $question_option_2_image = $edit->question_option_2_image;
                                    } else {
                                        $question_option_2_image = '/images/default.jpg';
                                    }
                                    ?>
                                    <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                        <img width="150px" height="150px" src="{{asset($question_option_2_image)}}" alt="">
                                    </div>
                                    <div class="fileupload-preview fileupload-exists"
                                         style="max-width: 150px; max-height: 150px; line-height: 20px;">
                                    </div>
                                    <div class="user-edit-image-buttons">
                                        <span class="btn btn-light-grey btn-file">
                                            <span class="fileupload-new"><i class="fa fa-picture"></i>
                                                Select image
                                            </span>
                                            <span class="fileupload-exists"><i class="fa fa-picture"></i>
                                                Change
                                            </span>
                                            <input accept="image/*" type="file" name="question_option_2_image" value="{{ $edit->question_option_2_image }}">
                                        </span>
                                        <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                            <i class="fa fa-times"></i> Remove
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 3</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_3"  value="{{(isset($edit->question_option_3) && !empty($edit->question_option_3))? $edit->question_option_3:''}}">
                            </div>
                        </div>

                        <div class="form-group box3">
                            <label class="col-sm-3 control-label">
                                <strong>Option 3 Image </strong>
                            </label>
                            <div class="col-sm-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <?php
                                    if ($edit->question_option_3_image != '') {
                                        $question_option_3_image = $edit->question_option_3_image;
                                    } else {
                                        $question_option_3_image = '/images/default.jpg';
                                    }
                                    ?>
                                    <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                        <img width="150px" height="150px" src="{{asset($question_option_3_image)}}" alt="">
                                    </div>
                                    <div class="fileupload-preview fileupload-exists"
                                         style="max-width: 150px; max-height: 150px; line-height: 20px;">
                                    </div>
                                    <div class="user-edit-image-buttons">
                                        <span class="btn btn-light-grey btn-file">
                                            <span class="fileupload-new"><i class="fa fa-picture"></i>
                                                Select image
                                            </span>
                                            <span class="fileupload-exists"><i class="fa fa-picture"></i>
                                                Change
                                            </span>
                                            <input accept="image/*" type="file" name="question_option_3_image" value="{{ $edit->question_option_3_image }}">
                                        </span>
                                        <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                            <i class="fa fa-times"></i> Remove
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 4</strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_4"  value="{{(isset($edit->question_option_4) && !empty($edit->question_option_4))? $edit->question_option_4:''}}">
                            </div>
                        </div>

                        <div class="form-group box4">
                            <label class="col-sm-3 control-label">
                                <strong>Option 4 Image </strong>
                            </label>
                            <div class="col-sm-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <?php
                                    if ($edit->question_option_4_image != '') {
                                        $question_option_4_image = $edit->question_option_4_image;
                                    } else {
                                        $question_option_4_image = '/images/default.jpg';
                                    }
                                    ?>
                                    <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                        <img width="150px" height="150px" src="{{asset($question_option_4_image)}}" alt="">
                                    </div>
                                    <div class="fileupload-preview fileupload-exists"
                                         style="max-width: 150px; max-height: 150px; line-height: 20px;">
                                    </div>
                                    <div class="user-edit-image-buttons">
                                        <span class="btn btn-light-grey btn-file">
                                            <span class="fileupload-new"><i class="fa fa-picture"></i>
                                                Select image
                                            </span>
                                            <span class="fileupload-exists"><i class="fa fa-picture"></i>
                                                Change
                                            </span>
                                            <input accept="image/*" type="file" name="question_option_4_image" value="{{ $edit->question_option_4_image }}">
                                        </span>
                                        <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                            <i class="fa fa-times"></i> Remove
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 5</strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_5" value="{{(isset($edit->question_option_5) && !empty($edit->question_option_5))? $edit->question_option_5:''}}">
                            </div>
                        </div>

                        <div class="form-group box5">
                            <label class="col-sm-3 control-label">
                                <strong>Option 5 Image </strong>
                            </label>
                            <div class="col-sm-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <?php
                                    if ($edit->question_option_5_image != '') {
                                        $question_option_5_image = $edit->question_option_5_image;
                                    } else {
                                        $question_option_5_image = '/images/default.jpg';
                                    }
                                    ?>
                                    <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                        <img width="150px" height="150px" src="{{asset($question_option_5_image)}}" alt="">
                                    </div>
                                    <div class="fileupload-preview fileupload-exists"
                                         style="max-width: 150px; max-height: 150px; line-height: 20px;">
                                    </div>
                                    <div class="user-edit-image-buttons">
                                        <span class="btn btn-light-grey btn-file">
                                            <span class="fileupload-new"><i class="fa fa-picture"></i>
                                                Select image
                                            </span>
                                            <span class="fileupload-exists"><i class="fa fa-picture"></i>
                                                Change
                                            </span>
                                            <input accept="image/*" type="file" name="question_option_5_image" value="{{ $edit->question_option_5_image }}">
                                        </span>
                                        <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                            <i class="fa fa-times"></i> Remove
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 6</strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_6" value="{{(isset($edit->question_option_6) && !empty($edit->question_option_6))? $edit->question_option_6:''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 7</strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_7" value="{{(isset($edit->question_option_7) && !empty($edit->question_option_7))? $edit->question_option_7:''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 8</strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_8" value="{{(isset($edit->question_option_8) && !empty($edit->question_option_8))? $edit->question_option_8:''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 9</strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_9" value="{{(isset($edit->question_option_9) && !empty($edit->question_option_9))? $edit->question_option_9:''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 10</strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_10" value="{{(isset($edit->question_option_10) && !empty($edit->question_option_10))? $edit->question_option_10:''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Option 11</strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="question_option_11" value="{{(isset($edit->question_option_11) && !empty($edit->question_option_11))? $edit->question_option_11:''}}">
                            </div>
                        </div>
                                            
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question Description</strong>
                            </label>
                            <div class="col-sm-6">
                                <textarea name="question_description" class="form-control" cols="10" rows="7">{{(isset($edit->question_description) && !empty($edit->question_description))? $edit->question_description:''}}</textarea>
                            </div>
                        </div>

                        
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question Image</strong>(Ratio: 480x270)
                            </label>
                            <div class="col-sm-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <?php
                                    if ($edit->question_image != '') {
                                        $question_image = $edit->question_image;
                                    } else {
                                        $question_image = '/images/default.jpg';
                                    }
                                    ?>
                                    <div class="fileupload-new thumbnail" style="width: 170px; height: 100px;">
                                        <img width="150px" height="150px" src="{{asset($question_image)}}" alt="">
                                    </div>
                                    <div class="fileupload-preview fileupload-exists"
                                         style="max-width: 150px; max-height: 150px; line-height: 20px;">
                                    </div>
                                    <div class="user-edit-image-buttons">
                                        <span class="btn btn-light-grey btn-file">
                                            <span class="fileupload-new"><i class="fa fa-picture"></i>
                                                Select image
                                            </span>
                                            <span class="fileupload-exists"><i class="fa fa-picture"></i>
                                                Change
                                            </span>
                                            <input accept="image/*" type="file" name="question_image" value="{{ $edit->question_image }}">
                                        </span>
                                        <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                            <i class="fa fa-times"></i> Remove
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="form-group">
                            <div class="col-sm-4">
                            </div>
                            <div class="col-sm-4">
                                <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                                <input class="btn btn-success btn-squared" name="submit" value="Update" type="submit">
                            </div>
                            <div class="col-sm-4">
                            </div>
                        </div>
                    </form>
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
                    question_category: {
                        required: true
                    },
                    question_type: {
                        required: true
                    },
                    question_title: {
                        required: true
                    }
                    question_option_1: {
                        required: true
                    },
                    question_option_2: {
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

            $(function(){
                var initial = $('#question_type').val();
                if( initial == "text") {
                    $("#video_url").hide();
                }
                if( initial == "video") {
                    $("#video_url").show();
                }

                $('#question_type').change(function() {
                    var type = this.value;
                    if(type=="video")
                    {
                        $("#video_url").show();
                    } else{
                        $("#video_url").hide();
                    }
                });
            });
        })
    </script>
    <script>
        $(document).ready(function(){
            $("#option_image").change(function(){
                $(this).find("option:selected").each(function(){
                    var optionValue = $(this).attr("value");

                    if(optionValue == "image" || optionValue == "flash_image"){
                        $('.box').show();
                        $('.box2').show();
                        $('.box3').show();
                        $('.box4').show();
                        $('.box5').show();
                        $('.box6').show();
                        $('.box7').show();
                        $('.box8').show();
                        $('.box9').show();
                        $('.box10').show();
                        $('.box11').show();
                    } else{
                        $(".box").hide();
                        $(".box2").hide();
                        $(".box3").hide();
                        $(".box4").hide();
                        $(".box5").hide();
                        $(".box6").hide();
                        $(".box7").hide();
                        $(".box8").hide();
                        $(".box9").hide();
                        $(".box10").hide();
                        $(".box11").hide();
                    }

                    if(optionValue == "matrix"){
                        $(".setbox").show();
                        $(".setbox2").show();
                        $(".setbox3").show();
                    } else{
                        $(".setbox").hide();
                        $(".setbox2").hide();
                        $(".setbox3").hide();
                    }

                    /*if(optionValue == "mcq"){
                        $(".setsingle").hide();
                        $(".setall").show();
                    } else{
                        $(".setsingle").show();
                        $(".setall").hide();
                    }*/

                });
            }).change();
        });
    </script>
@endsection