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
    <div class="row ">
        <div class="col-sm-12">
            <div class="tabbable">
                <ul id="myTab" class="nav nav-tabs tab-bricky">
                    <li class="active">
                        <a href="{{url('/slider/create')}}">
                            <i class="green fa fa-bell"></i> Add Slider
                        </a>
                    </li>
                    <li class="">
                        <a href="{{url('/slider/list')}}">
                            <i class="green clip-feed"></i> Slider List
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <!-- PANEL FOR CREATE Blog -->
                    <div id="create_campaign" class="tab-pane active">
                        <div class="row">
                            <div class="col-md-12">
                                <form role="form" class="form-horizontal" action="{{ url('/slider/save') }}"
                                      id="slider" method="post" role="form" enctype="multipart/form-data">
                                    <input type="hidden" name="_token" value="{{csrf_token()}}">


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">
                                            <strong>Slider Title</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="slider_title">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">
                                            <strong>Category</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <div class="col-sm-6">
                                            <select id="form-field-select-3" class="form-control search-select" name="slider_category">
                                                <option value="">&nbsp;Please Select a Category</option>

                                                @if(!empty($all_campaign))
                                                    @foreach($all_campaign as $key =>$list)
                                                        <option value="{{$list->id}}">{{$list->category_name}}</option>
                                                    @endforeach
                                                @endif

                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">
                                            <strong>Survey Url</strong>
                                        </label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" name="slider_url">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">
                                            <strong>Slider Image </strong>(Ratio: 325*183)
                                            <span class="symbol required" aria-required="true"></span>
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
                                                        <input accept="image/png, image/gif, image/jpeg, image/gif, image/svg" type="file" name="slider_image">
                                                    </span>
                                                    <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                        <i class="fa fa-times"></i> Remove
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">
                                            <strong>Slider Web Image </strong>(Ratio: 1520*500)
                                            <span class="symbol required" aria-required="true"></span>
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
                                                        <input accept="image/png, image/gif, image/jpeg, image/gif, image/svg" type="file" name="slider_web_image">
                                                    </span>
                                                    <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                                        <i class="fa fa-times"></i> Remove
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-sm-6">
                                        </div>
                                        <div class="col-sm-3">
                                            <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                                            <input class="btn btn-success btn-squared" name="submit" value="Save" type="submit">
                                        </div>
                                        <div class="col-sm-2">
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
@endsection
@section('JScript')
    <script>
        $(function () {
            $('#slider').validate({
                rules: {
                    slider_title: {
                        required: true
                    },
                    slider_image: {
                        required: true
                    },
                    slider_web_image: {
                        required: true
                    },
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