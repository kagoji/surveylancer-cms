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

        <div class="col-md-12 dashboard_btn">
            <div id="dashboard">
              <div class="to"> Manage</div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/admin/user/management')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="clip-user-4 circle-icon circle-green"></i>
                        <h2>Manage Users</h2>
                    </div>
                    
                </div>
            </div>

            <div class="col-md-3" onclick="location.href='{{url('/category/create')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="clip-clip circle-icon circle-red"></i>
                        <h2>Category</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/campaign/create')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="clip-database circle-icon circle-bricky"></i>
                        <h2>Campaign</h2>
                    </div>
                    
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/question/create')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-list-alt circle-icon circle-teal"></i>
                        <h2>Question</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3" onclick="location.href='{{url('/news/create')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="clip-pencil circle-icon circle-green"></i>
                        <h2>News</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/zone/create')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-bars circle-icon circle-red" aria-hidden="true"></i>
                        <h2>Zone</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/surveyer/create')}}';" >
                <div class="core-box">
                    <div class="heading">
                        <i class="clip-user-4 circle-icon circle-teal"></i>
                        <h2> Surveyor </h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3"  onclick="location.href='{{url('/requester/create')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="clip-user-4 circle-icon circle-bricky"></i>
                        <h2>Requester</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div id="dashboard">
                  <div class="to"> Payment </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/surveyer/earn/payment/list')}}';" >
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-tasks circle-icon circle-green"></i>
                        <h2>Surveyor Earn</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3" onclick="location.href='{{url('/participate/earn/payment/list')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-list-alt circle-icon circle-teal"></i>
                        <h2>Participate Earn</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/campaign/payment')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-money circle-icon circle-bricky"></i>
                        <h2>Campaign Payment</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/gift/create')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-tasks  circle-icon circle-red"></i>
                        <h2>Gift</h2>
                    </div>
                    
                </div>
            </div>
            
            <div class="col-md-12">
                <div id="dashboard">
                  <div class="to">Report</div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/question/campaign/participate/countdown')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-briefcase circle-icon circle-teal"></i>
                        <h2>Campaign Report</h2>
                    </div>
                    
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/surveyer/assign')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-list-alt circle-icon circle-green"></i>
                        <h2>Assign Surveyor List</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/campaign/participate/list')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-tasks circle-icon circle-red"></i>
                        <h2>Campaign Participate List</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/question/answer/list')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-tags circle-icon circle-bricky"></i>
                        <h2>Question Answer</h2>
                    </div>
                </div>
            </div>
            
        </div>

    </div>
@endsection
@section('JScript')
    <script>

    </script>
@endsection