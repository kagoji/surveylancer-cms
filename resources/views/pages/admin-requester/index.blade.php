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

        <div class="col-md-12 dashboard_btn">
            <div id="dashboard">
              <div class="to"> Manage</div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/requester/profile')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="clip-user-4 circle-icon circle-green"></i>
                        <h2>Profile</h2>
                    </div>
                    
                </div>
            </div>

            <div class="col-md-3" onclick="location.href='{{url('/requester/campaign/create')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="clip-clip circle-icon circle-red"></i>
                        <h2>Campaign</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/requester/campaign/list')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-tasks circle-icon circle-teal"></i>
                        <h2>Campaign List</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/requester/question/create')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="clip-pencil circle-icon circle-bricky"></i>
                        <h2>Question</h2>
                    </div>
                    
                </div>
            </div>

            <div class="col-md-12">
                <div id="dashboard">
                  <div class="to"> Payment & Report </div>
                </div>
            </div>

            <div class="col-md-3"  onclick="location.href='{{url('/requester/campaign/participate/countdown')}}';" >
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-tasks  circle-icon circle-green"></i>
                        <h2>Campaign Report</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3" onclick="location.href='{{url('/requester/payment/list')}}';">
                <div class="core-box">
                    <div class="heading">
                        <i class="fa fa-list-alt circle-icon circle-teal"></i>
                        <h2>Campaign Payment</h2>
                    </div>
                </div>
            </div>
            
        </div>

    </div>
@endsection