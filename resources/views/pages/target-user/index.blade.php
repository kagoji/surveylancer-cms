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
                    Target User List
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

                        <ul id="myTab" class="nav nav-tabs tab-bricky">
                            <li class="">
                                <a href="{{url('/target/user/create')}}">
                                    <i class="green fa fa-bell"></i> Add Target User
                                </a>
                            </li>
                            <li class="active">
                                <a href="{{url('/target/user/list')}}">
                                    <i class="green clip-feed"></i> Target User List
                                </a>
                            </li>
                        </ul>

                            <div class="tab-content">
                                <div id="create_album" class="tab-pane active">
                                    <div class="row">
                                        <div class="col-md-12">

                                            <form method="get"  action="{{url('/target/user/list')}}">
                                                <div class="col-md-3">
                                                    <div class="form-group has-feedback ">
                                                        <label for="search_from">
                                                            <strong>Search by status : </strong>
                                                        </label>
                                                        <select class="form-control search-select" name="target_status">
                                                            <option {{(isset($_GET['question_status']) && ($_GET['question_status']==1)) ? 'selected' : ''}} value="1">Publish</option>
                                                            <option {{(isset($_GET['question_status']) && ($_GET['question_status']==0)) ? 'selected' : ''}} value="0">Unpublish</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group has-feedback ">
                                                        <label for="search_from">
                                                            <strong>Search by Requester : </strong>
                                                        </label>
                                                        <select id="form-field-select-3" class="form-control search-select" name="target_root_user">
                                                            <option value="0">&nbsp;All</option>
                                                            @if(!empty($all_requester))
                                                                @foreach($all_requester as $key =>$list)
                                                                    <option {{(isset($_GET['target_root_user']) && ($_GET['target_root_user']== $list->requester_mobile)) ? 'selected' : ''}} value="{{$list->requester_mobile}}">{{$list->requester_mobile}}</option>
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
                                <th>#</th>
                                <th>Mobile
                                <th>Email</th>
                                <th>Root User</th>
                                <th>District</th>
                                <th>Upazilla</th>
                                <th>Postcode</th>
                                <th>Occupation</th>
                                <th>Age</th>
                                <th>Blood</th>
                                <th>Religion</th>
                                <th>Gender</th>
                                <th>School</th>
                                <th>Collage</th>
                                <th>University</th>
                                <th>Company</th>
                                <th>Designation</th>
                                <th>Salary</th>
                                <th>Marital Status</th>
                                <th>Has Child?</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(!empty($all_content) && count($all_content) > 0)
                                <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                @foreach($all_content as $key => $value)
                                    <tr>
                                        <td>{{($key+1+($perPage*$page))}}</td>
                                        <td>{{$value->target_mobile}}</td>
                                        <td>{{$value->target_email}}</td>
                                        <td>{{$value->target_root_user}}</td>
                                        <td>{{$value->target_district}}</td>
                                        <td>{{$value->target_upazila}}</td>
                                        <td>{{$value->target_postcode}}</td>
                                        <td>{{$value->target_occupation}}</td>
                                        <td>{{$value->target_age}}</td>
                                        <td>{{$value->target_blood}}</td>
                                        <td>{{$value->target_religion}}</td>
                                        <td>{{$value->target_gender}}</td>
                                        <td>{{$value->target_school}}</td>
                                        <td>{{$value->target_collage}}</td>
                                        <td>{{$value->target_university}}</td>
                                        <td>{{$value->target_user_company}}</td>
                                        <td>{{$value->target_user_designation}}</td>
                                        <td>{{$value->target_user_salary}}</td>
                                        <td>{{$value->target_marital_status}}</td>
                                        <td>{{$value->target_user_has_child}}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr class="text-center">
                                    <td colspan="20">No Data available</td>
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
        });
    </script>
@endsection