@extends('portal.portal-layout.master')
@section('content')

    <main id="mainContent" class="main-content">

        <div class="page-container ptb-10">
            <div class="container">
                <section class="sign-area panel p-40">

                    <!--error message*******************************************-->
                    <div class="row">
                        <div class="col-md-12">
                            @if($errors->count() > 0 )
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

                            @if(Session::has('message'))
                            <div class="alert alert-success" role="alert">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                {{ Session::get('message') }}
                            </div> 
                            @endif

                            @if(Session::has('errormessage'))
                            <div class="alert alert-danger" role="alert">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                {{ Session::get('errormessage') }}
                            </div>
                            @endif
                        </div>
                    </div>

                    <div id="printMainSlider">
                        <h3 class="sign-title">Question Answer ({{isset($select_question)? $select_question->question_position :''}} / {{isset($total_question)? $total_question :'0'}})</h3>
                        <div class="row row-rl-0">
                            
                            <div class="col-sm-6 col-md-6 col-left">
                                <form class="p-40" action="{{ url('/portal/answer/save/'.$campaign_participate_mobile.'/'.$campaign_id) }}" method="post"  enctype="multipart/form-data">

                                <input type="hidden" name="_token" value="{{csrf_token()}}">

	                                <input type="hidden" class="form-control" name="answer_campaign_id" value="{{$campaign_id}}">
	                                <input type="hidden" class="form-control" name="answer_question_id" value="{{isset($select_question->id)?$select_question->id:''}}">
                                    <input type="hidden" name="question_answer_title" value="{{isset($select_question->question_title)?$select_question->question_title:''}}">
	                                <input type="hidden" class="form-control" name="answer_question_position" value="{{isset($question_position)?$question_position:''}}">
	                                <input type="hidden" class="form-control" name="campaign_participate_mobile" value="{{isset($campaign_participate_mobile)?$campaign_participate_mobile:''}}">
	                                <input type="hidden" class="form-control" name="participate_prize_amount" value="{{isset($select_campaign->participate_prize_amount)?$select_campaign->participate_prize_amount:''}}">

                                	<div class="form-group">
                                        <label>
                                            <h3>Question {{isset($select_question)? $select_question->question_position :''}} : {{isset($select_question)? $select_question->question_title :''}}</h3>
                                        </label>
                                    </div>


                                    @if(isset($select_question) && !empty($select_question->question_option_1))

	                                    <div class="mb-20">
	                                        <input type="checkbox" name="question_option_1" value="{{$select_question->question_option_1}}">
	                                        <label class="color-mid"> &nbsp; {{$select_question->question_option_1}}</label>
	                                    </div>

	                                @endif

                                    @if(isset($select_question) && !empty($select_question->question_option_2))

	                                    <div class="mb-20">
	                                        <input type="checkbox" name="question_option_2" value="{{$select_question->question_option_2}}">
	                                        <label class="color-mid"> &nbsp;  {{$select_question->question_option_2}}</label>
	                                    </div>
	                                @endif

                                    @if(isset($select_question) && !empty($select_question->question_option_3))
	                                    <div class="mb-20">
	                                        <input type="checkbox" name="question_option_3" value="{{$select_question->question_option_3}}">
	                                        <label class="color-mid">  &nbsp; {{$select_question->question_option_3}}</label>
	                                    </div>

	                                @endif

                                    @if(isset($select_question) && !empty($select_question->question_option_4))


	                                    <div class="mb-20">
	                                        <input type="checkbox" name="question_option_4" value="{{$select_question->question_option_4}}">
	                                        <label class="color-mid"> &nbsp;  {{$select_question->question_option_4}}</label>
	                                    </div>

	                                @endif

                                    <button type="submit" class="btn btn-block btn-lg">Save</button>

                                </form>
                            </div>

                            <div class="col-sm-6 col-md-6 col-right"></div>

                        </div>
                    </div>

                    <!-- <div id="printOnly">
                        <div class="row row-rl-0">

                            <div class="col-sm-12 col-md-12">
                                <form action="{{url('/sign-in/page')}}" method="post">
                                <input type="hidden" name="_token" value="{{csrf_token()}}">
                                    <div class="form-group">
                                        <label>
                                            <strong class="font-22"> Have You Account??</strong><br>
                                            <strong>If no, sigh up below form.</strong>
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <label class="sr-only">Mobile No</label>
                                        <input type="text" name="mobile" class="form-control input-lg" placeholder="Mobile No">
                                    </div>
                                    <div class="form-group">
                                        <label class="sr-only">Password</label>
                                        <input type="password" name="password" class="form-control input-lg" placeholder="Password">
                                    </div>
                                    <div class="form-group">
                                        <a href="{{url('/forget/password')}}" class="forgot-pass-link color-green">Forget Password </a>
                                    </div>
                                    <div class="mb-20">
                                        <input type="checkbox" id="remember_account" checked>
                                        <label class="color-mid" for="remember_account">Keep me signed in on this computer.</label>
                                    </div>
                                    <button type="submit" class="btn btn-block btn-lg">Sign In</button>
                                </form>
                            </div>

                            <div class="col-sm-12 col-md-12 ">
                                <h3 align="center"> Sign Up</h3>
                                <form action="{{url('sign-up/page')}}" method="post">

                                    <input type="hidden" name="_token" value="{{csrf_token()}}">
                                    <div class="form-group">
                                        <label class="sr-only">Full Name</label>
                                        <input type="text" name="name" class="form-control input-lg" placeholder="Full Name">
                                    </div>
                                    <div class="form-group">
                                        <label class="sr-only">Mobile No</label>
                                        <input type="text" name="user_mobile" class="form-control input-lg" placeholder="Mobile No">
                                    </div>
                                    <div class="form-group">
                                        <label class="sr-only">Password</label>
                                        <input type="password" name="password" class="form-control input-lg" placeholder="Password">
                                    </div>
                                    <div class="form-group">
                                        <label class="sr-only">Confirm Password</label>
                                        <input type="password"  name="confirm_password" class="form-control input-lg" placeholder="Confirm Password">
                                    </div>
                                    <div class="form-group">
                                        <label class="sr-only">OTP</label>
                                        <input type="password"  name="otp_confirm" class="form-control input-lg hidden" placeholder="Confirm OTP">
                                    </div>
                                    <div class="mb-20">
                                        <input type="checkbox" required>
                                        <label class="color-mid">I agree to the Terms of Use and Privacy Statement.</label>
                                    </div>
                                    <button type="submit" class="btn btn-block btn-lg">Sign Up</button>
                                </form>
                            </div>

                        </div>
                    </div>-->
                </section>
            </div>
        </div>


    </main>
@stop