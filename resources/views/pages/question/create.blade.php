@extends('layout.master')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- start: FORM VALIDATION 2 PANEL -->
            <div class="panel panel-default btn-squared">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Create Question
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
                            <li class="active">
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
                                <a href="{{url('/text/question')}}">
                                    <i class="green clip-feed"></i> Text Question
                                </a>
                            </li>
                            <li>
                                <a href="{{url('/conditional/question/list')}}">
                                    <i class="green clip-feed"></i>Conditional Question List
                                </a>
                            </li>
                        </ul>


                        <div class="tab-content">
                            <div id="create_album" class="tab-pane active">
                                <div class="row">
                                    <div class="col-md-12">

                                        <h5 class="text-center">( Please maintain sequential question position. )</h5>
                                        
                                        <form role="form" class="form-horizontal" action="{{ url('/question/save') }}"
                                              id="question" method="post" role="form" enctype="multipart/form-data">
                                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Campaign</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_campaign_id">
                                                        <option value="">&nbsp;Please Select a Campaign</option>

                                                        @if(!empty($all_campaign))
                                                        @foreach($all_campaign as $key =>$list)
                                                            <option value="{{$list->id}}">{{$list->campaign_name}}</option>
                                                            <!-- <input type="hidden" class="form-control" name="question_campaign_name" value="{{$list->campaign_name}}"> -->
                                                        @endforeach
                                                        @endif

                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Question Answer Type</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="option_image" class="form-control search-select" name="question_answer_type">
                                                        <option value="">&nbsp;Please Select a Type</option>
                                                        <option value="mcq">Question with single answer</option>
                                                        <option value="checkbox">Question With multiple answer</option>
                                                        <option value="rating">Classification according to grade between 1 to 10</option>

                                                        <option value="dropdown">List Option With Drop-down</option>
                                                        <option value="image">Question Option With Image</option>
                                                        
                                                        <option value="slider" selected="">Range Between 1 to 10</option>
                                                    </select>
                                                </div>
                                            </div>


                                            <!-- <div class="form-group setbox">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Matrix Question Set</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select class="form-control search-select" name="matrix_question_set">
                                                        <option value="">&nbsp;Please Select a Set</option>
                                                        <option value="A">A</option>
                                                        <option value="B">B</option>
                                                        <option value="C">C</option>
                                                        <option value="D">D</option>
                                                        <option value="E">E</option>
                                                        <option value="F">F</option>
                                                        <option value="G">G</option>
                                                        <option value="H">H</option>
                                                        <option value="I">I</option>
                                                        <option value="J">J</option>
                                                    </select>
                                                </div>
                                            </div> -->

                                            <!-- <div class="form-group setbox2">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Is Matrix Title?</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="is_matrix_title">
                                                        <option value="0">No</option>
                                                        <option value="1">Yes</option>
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="form-group setbox3">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Matrix Title </strong>(If Is Matrix Title is yes)
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="matrix_set_title">
                                                </div>
                                            </div> -->


                                            <!-- <div class="form-group setsingle">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Question Type</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_type">
                                                        <option value="single">Single</option>
                                                    </select>
                                                </div>
                                            </div> -->

                                            <div class="form-group setall">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Question Type</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_type">
                                                        <option value="">&nbsp;Please Select a Type</option>
                                                        <option value="multi">Multi</option>
                                                        <option value="single">Single</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Question Title</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_title">  <!-- id="text_description" -->
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Question Image </strong>(Ratio: 480x270)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 150px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input accept="image/*" type="file" name="question_image">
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
                                                    <strong>Question Position</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="number" class="form-control" name="question_position">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Question Point</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="number" class="form-control" name="question_points">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 1</strong>
                                                    <!-- <span class="symbol required" aria-required="true"></span> -->
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_option_1">
                                                </div>
                                            </div>

                                            <div class="form-group box">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 1 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input accept="image/*" type="file" name="question_option_1_image">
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
                                                    <!-- <span class="symbol required" aria-required="true"></span> -->
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_option_2">
                                                </div>
                                            </div>

                                            <div class="form-group box2">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 2 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input accept="image/*" type="file" name="question_option_2_image">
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
                                                    <!-- <span class="symbol required" aria-required="true"></span> -->
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_option_3">
                                                </div>
                                            </div>

                                            <div class="form-group box3">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 3 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input accept="image/*" type="file" name="question_option_3_image">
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
                                                    <input type="text" class="form-control" name="question_option_4">
                                                </div>
                                            </div>

                                            <div class="form-group box4">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 4 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input accept="image/*" type="file" name="question_option_4_image">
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
                                                    <input type="text" class="form-control" name="question_option_5">
                                                </div>
                                            </div>

                                            <div class="form-group box5">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 5 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input accept="image/*" type="file" name="question_option_5_image">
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
                                                    <input type="text" class="form-control" name="question_option_6">
                                                </div>
                                            </div>

                                            <!-- <div class="form-group box6">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 6 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input type="file" name="question_option_6_image">
                                                            </span>
                                                            <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                                <i class="fa fa-times"></i> Remove
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 7</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_option_7">
                                                </div>
                                            </div>

                                            <!-- <div class="form-group box7">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 7 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input type="file" name="question_option_7_image">
                                                            </span>
                                                            <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                                <i class="fa fa-times"></i> Remove
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 8</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_option_8">
                                                </div>
                                            </div>

                                            <!-- <div class="form-group box8">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 8 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input type="file" name="question_option_8_image">
                                                            </span>
                                                            <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                                <i class="fa fa-times"></i> Remove
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 9</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_option_9">
                                                </div>
                                            </div>

                                            <!-- <div class="form-group box9">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 9 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input type="file" name="question_option_9_image">
                                                            </span>
                                                            <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                                <i class="fa fa-times"></i> Remove
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 10</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_option_10">
                                                </div>
                                            </div>
                                            
                                            <!-- <div class="form-group  box10">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 10 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input type="file" name="question_option_10_image">
                                                            </span>
                                                            <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                                <i class="fa fa-times"></i> Remove
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 11</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_option_11">
                                                </div>
                                            </div>

                                            <!-- <div class="form-group box11">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option 11 Image </strong>(Ratio: 150*150)
                                                </label>
                                                <div class="col-sm-9">
                                                    <div class="fileupload fileupload-new" data-provides="fileupload">
                                                        <div class="fileupload-new thumbnail" style="width: 150px; height: 100px;">
                                                            <img src="{{asset('images/default.jpg')}}" alt="">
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
                                                                <input type="file" name="question_option_11_image">
                                                            </span>
                                                            <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                                <i class="fa fa-times"></i> Remove
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <!-- <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Option New</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control" name="question_option_new">
                                                </div>
                                            </div> -->

                                            <!-- <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Question Special</strong>
                                                    <span class="symbol required" aria-required="true"></span>
                                                </label>
                                                <div class="col-sm-6">
                                                    <input type="radio" name="question_special" value="1"> Yes<br>
                                                    <input type="radio" name="question_special" value="0" checked=""> No
                                                </div>
                                            </div> -->
                                            <input type="hidden" name="question_special" value="0"> 
                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>Question Description</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <textarea name="question_description" class="form-control" cols="10" rows="7"></textarea> <!-- id="text2_description" -->
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-3 control-label">
                                                </div>
                                                <label class="checkbox-inline col-sm-8">
                                                    <input type="checkbox" value="1" class="grey" name="question_answer_editable">
                                                    <strong>Question Answer Editable? </strong>
                                                </label>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-3 control-label">
                                                </div>
                                                <label class="checkbox-inline col-sm-8">
                                                    <input type="checkbox" value="1" class="grey" name="is_nps">
                                                    <strong>Is NPS? </strong>
                                                </label>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-3 control-label">
                                                </div>
                                                <label class="checkbox-inline col-sm-8">
                                                    <input type="checkbox" value="1" class="grey" name="is_ces">
                                                    <strong>Is CES? </strong>
                                                </label>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-3 control-label">
                                                </div>
                                                <label class="checkbox-inline col-sm-8">
                                                    <input type="checkbox" value="1" class="grey" name="is_csat">
                                                    <strong>Is CSAT? </strong>
                                                </label>
                                            </div>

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
        $(document).ready(function(){
            $("#option_image").change(function(){
                $(this).find("option:selected").each(function(){
                    var optionValue = $(this).attr("value");

                    if(optionValue == "image" || optionValue == "flash_image"){
                        // $(".box").not("." + optionValue).hide();
                        // $("." + optionValue).show();
                        // $('.imgBoxHide').show();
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
    <script src="{{asset('js/tinymce/jquery.tinymce.min.js')}}"></script>
    <script src="{{asset('js/tinymce/tinymce.min.js')}}"></script>
    <script>
        $(function () {

            $('#question').validate({
                rules: {
                    question_campaign_id: {
                        required: true
                    },
                    question_answer_type: {
                        required: true
                    },
                    question_type: {
                        required: true
                    },
                    question_title: {
                        required: true
                    },
                    question_position: {
                        required: true
                    },
                    /*question_option_1: {
                        required: true
                    },
                    question_option_2: {
                        required: true
                    },
                    question_option_3: {
                        required: true
                    },*/
                    question_special: {
                        required: true
                    },
                    question_points: {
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
                $("#video_url").hide();
                $('#quiz_type').change(function() {
                    var type = this.value;
                    if(type=="video")
                    {
                        $("#video_url").show();
                    } else{
                        $("#video_url").hide();
                    }
                });
            });
        });
        jQuery(function () {
            tinymce.init({
                selector: "#text_description",
                theme: "modern",
                plugins: [
                    "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                    "searchreplace wordcount visualblocks visualchars code fullscreen",
                    "insertdatetime media nonbreaking save table contextmenu directionality",
                    "emoticons template paste textcolor colorpicker textpattern"
                ],
                toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media | forecolor backcolor emoticons",
                //toolbar2: "",
                image_advtab: true,
                menubar: false, //hide menu bar
                visualblocks:false, //text value show
                templates: [
                    {title: 'Test template 1', content: 'Test 1'},
                    // {title: 'Test template 2', content: 'Test 2'}
                ]
            });
        });

        jQuery(function () {
            tinymce.init({
                selector: "#text2_description",
                theme: "modern",
                plugins: [
                    "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                    "searchreplace wordcount visualblocks visualchars code fullscreen",
                    "insertdatetime media nonbreaking save table contextmenu directionality",
                    "emoticons template paste textcolor colorpicker textpattern"
                ],
                toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media | forecolor backcolor emoticons",
                //toolbar2: "",
                image_advtab: true,
                menubar: false, //hide menu bar
                visualblocks:false, //text value show
                templates: [
                    {title: 'Test template 1', content: 'Test 1'},
                    // {title: 'Test template 2', content: 'Test 2'}
                ]
            });
        });
    </script>

@endsection