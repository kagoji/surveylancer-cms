@extends('layout.master')
@section('content')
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
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="tabbable"> <!--Start Tab-->
                <ul id="myTab" class="nav nav-tabs tab-bricky">

                    <li class="">
                        <a href="{{url('campaign/category/push/create')}}">
                            <i class="fa fa-th-list"></i> Add Category wise Push
                        </a>
                    </li>
                    <li class="active">
                        <a href="{{url('/custom/category/push/create')}}">
                            <i class="fa fa-plus-square"></i> Add Category Wise Custom Push
                        </a>
                    </li>
                    <li class="">
                        <a href="{{url('/custom/push/create')}}">
                            <i class="fa fa-plus-square"></i> Add Custom Push
                        </a>
                    </li>
                    <li class="">
                        <a href="{{url('/push/list')}}">
                            <i class="fa fa-th-list"></i> Push List
                        </a>
                    </li>

                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="add_push">

                        <form action="{{url('/custom/push/send')}}" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            <div class="row">

                                <div class="col-md-1"></div>
                                
                                <div class="col-md-8">
                                    <div class="loading_icon">
                                        <!--Loading Icon-->
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">
                                           Title
                                        </label>
                                        <span class="symbol required" aria-required="true"></span>
                                        <input class="form-control" name="content_title" type="text" value="">
                                    </div>

                                    <input type="hidden" name="send_push_type" value="custom">

                                    <div class="form-group">
                                        <label class="control-label">
                                            <strong>Participate Gender</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <select id="form-field-select-3" class="form-control search-select"
                                                name="gender">
                                            <option value="all">&nbsp;All</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="common">Common</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label">
                                            <strong>Participate Age</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <select id="form-field-select-3" class="form-control search-select" name="age">
                                            <option value="all">&nbsp;All</option>
                                            <option value="0-18">0-18</option>
                                            <option value="19-25">19-25</option>
                                            <option value="26-35">26-35</option>
                                            <option value="36-50">36-50</option>
                                            <option value="50-100">50-100</option>
                                        </select>
                                    </div>


                                    <div class="form-group">
                                        <label class="control-label">
                                            <strong>Participate District</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <select id="form-field-select-3" class="form-control search-select"
                                                name="district">
                                            <option value="all">&nbsp;All</option>

                                            @if(!empty($all_district))
                                            @foreach($all_district as $key =>$list)
                                                <option value="{{$list}}">{{$list}}</option>
                                            @endforeach
                                            @endif

                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">
                                            <strong>Description</strong>
                                        </label>
                                        <span class="symbol required" aria-required="true"></span>
                                        <textarea class="form-control" name="content_desc" rows="6"></textarea>
                                    </div>
                                    <div class="image_upload_option">

                                        <div class="form-group new_image_upload" id="">
                                            <label>
                                                ADD New Image File
                                            </label>
                                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                                <div class="fileupload-new thumbnail" style="width: 150px; height: 150px;">
                                                    <img src="{{asset('images/default.jpg')}}" alt="">
                                                </div>
                                                <div class="fileupload-preview fileupload-exists thumbnail"
                                                     style="max-width: 100px; max-height: 100px; line-height: 20px;"></div>
                                                <div class="user-edit-image-buttons">
                                                        <span class="btn btn-light-grey btn-file"><span
                                                                    class="fileupload-new"><i class="fa fa-picture"></i> Select file</span><span
                                                                    class="fileupload-exists"><i class="fa fa-picture"></i> Change</span>
                                                            <input type="file" name="content_filepath"
                                                                   class="content_filepath">
                                                        </span>
                                                    <a href="#" class="btn fileupload-exists btn-light-grey"
                                                       data-dismiss="fileupload">
                                                        <i class="fa fa-times"></i> Remove
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <span class="btn btn-default send_push_content_cancel">Cancel</span>
                                    <input type="submit" class="btn btn-info" name="send_push_save" value="SEND">
                                </div>

                                <div class="col-md-3"></div>

                            </div>
                        </form>
                    </div>
                </div>
            </div><!--End of  Tab-->
        </div>
    </div>
    <!-- end: PAGE CONTENT-->
@endsection
@section('JScript')

    <script>

    </script>
@endsection