@extends('layout.master')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- start: FORM VALIDATION 2 PANEL -->
            <div class="panel panel-default btn-squared">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Edit Gift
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
                            <a href="{{url('/gift/create')}}">
                                <i class="green fa fa-bell"></i> Add Gift
                            </a>
                        </li>
                        <li>
                            <a href="{{url('/gift/list')}}">
                                <i class="green clip-feed"></i> Gift List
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

                    <form role="form" class="form-horizontal" action="{{ url('/gift/update/id-'.$edit->id) }}"
                          id="gift" method="post" role="form" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Gift Name</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="gift_name" value="{{isset($edit->gift_name)? $edit->gift_name :''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Gift Points</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="number" class="form-control" name="gift_points" value="{{isset($edit->gift_points)? $edit->gift_points :''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Gift Get After</strong>
                                <span class="symbol required" aria-required="true"></span>
                            </label>
                            <div class="col-sm-6">
                                <input type="number" class="form-control" name="gift_get" value="{{isset($edit->gift_get)? $edit->gift_get :''}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Gift Amount (Optional)</strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="gift_amount"  value="{{isset($edit->gift_amount)? $edit->gift_amount :''}}">
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Campaign (Optional)</strong>
                            </label>
                            <div class="col-sm-6">
                                <select id="form-field-select-3" class="form-control search-select" name="gift_campaign_id">
                                    <option value="">&nbsp;Please Select a Campaign</option>

                                    @if(!empty($campaign_info))
                                    @foreach($campaign_info as $key =>$list)
                                        <option {{($edit->gift_campaign_id == $list->id) ? "selected" :''}}  value="{{$list->id}}">{{$list->campaign_name}}</option>
                                    @endforeach
                                    @endif

                                </select>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Gift Details</strong>
                            </label>
                            <div class="col-sm-6">
                                <textarea name="gift_details" class="form-control" cols="10" rows="7">{{isset($edit->gift_details)? $edit->gift_details :''}}</textarea>
                            </div>
                        </div>
                                            
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Gift Image</strong>(Ratio: 150x150)
                            </label>
                            <div class="col-sm-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <?php
                                    if ($edit->gift_image != '') {
                                        $gift_image = $edit->gift_image;
                                    } else {
                                        $gift_image = '/assets/images/default.jpg';
                                    }
                                    ?>
                                    <div class="fileupload-new thumbnail" style="width: 150px; height: 150px;">
                                        <img width="150px" height="150px" src="{{asset($gift_image)}}" alt="">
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
                                            <input type="file" name="gift_image" value="{{ $edit->gift_image }}">
                                        </span>
                                        <a href="#" class="btn fileupload-exists btn-light-grey" data-dismiss="fileupload">
                                            <i class="fa fa-times"></i> Remove
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-2">
                            </div>
                            <label class="checkbox-inline col-sm-9">
                                <input type="checkbox" value="1" class="grey" name="is_virtual" {{!empty($edit->is_virtual) && ($edit->is_virtual == 1 )? 'checked':''}}>
                                <strong>Is virtual gift? </strong>
                            </label>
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
            $('#gift').validate({
                rules: {
                    gift_name: {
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