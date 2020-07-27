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

                    <div id="">
                        <h3 class="sign-title">Participate Profile</h3>
                        <div class="row row-rl-0">

                            <div class="col-sm-3 col-md-3 col-left"></div>

                            <div class="col-sm-6 col-md-6 col-left">

                           		<form action="{{ url('/portal/participate/update') }}" method="post" role="form" enctype="multipart/form-data">
                                	<input type="hidden" name="_token" value="{{csrf_token()}}">

                                    <div class="form-group">
                                        <label class="sr-only">"Participate Mobile</label>
                                        <input type="text" name="participate_mobile" class="form-control" placeholder="Participate Mobile"  value="{{isset($participate_info->participate_mobile)? $participate_info->participate_mobile : ''}}" readonly="">
                                    </div>

                                    <div class="form-group">
                                        <label class="sr-only">Participate Name</label>
                                        <input type="text" name="participate_name" class="form-control" placeholder="Full Name" value="{{isset($participate_info->participate_name)? $participate_info->participate_name : ''}}">
                                    </div>

                                    <div class="form-group">
                                        <label class="sr-only">Participate Email(Optional)</label>
                                        <input type="text" name="participate_email" class="form-control" placeholder="Participate Email (If any)" value="{{isset($participate_info->participate_email)? $participate_info->participate_email : ''}}">
                                    </div>


                                    <div class="form-group">
                                        <label class="sr-only">Participate NID</label>
                                        <input type="text" name="participate_nid" class="form-control" placeholder="Participate NID" value="{{isset($participate_info->participate_nid)? $participate_info->participate_nid : ''}}">
                                    </div>


                                    
                                    <div class="form-group">
                                        <label class="sr-only">Participate District</label>
                                        <select name="participate_district"  class="form-control">
                                            @if(!empty($all_district))
                                            @foreach($all_district as $key =>$list)
                                                <option {{(isset($participate_info->participate_district) && (($participate_info->participate_district) == $list))? 'selected' : ''}} value="{{$list}}">{{$list}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="sr-only">Participate Post Code</label>
                                        <input type="text" name="participate_post_code" class="form-control" placeholder="Participate Post Code" value="{{isset($participate_info->participate_post_code)? $participate_info->participate_post_code : ''}}">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="sr-only">Participate Gender</label>
                                            <select name="participate_gender"  class="form-control">
                                                <option value="">&nbsp;Please Select a Gender</option>
                                                <option {{(isset($participate_info->participate_gender) && (($participate_info->participate_gender) == 'male'))? 'selected' : ''}} value="male">Male</option>
                                                <option {{(isset($participate_info->participate_gender) && (($participate_info->participate_gender) == 'female'))? 'selected' : ''}} value="female">Female</option>
                                                <option {{(isset($participate_info->participate_gender) && (($participate_info->participate_gender) == 'common'))? 'selected' : ''}} value="common">Common</option>
                                            </select>
                                        </select>
                                    </div>


									<div class="form-group">
                                        <label class="sr-only">Participate Age</label>
                                        <select name="participate_age"  class="form-control">
                                            <option value="">&nbsp;Please Select a Age</option>
                                            <option {{(isset($participate_info->participate_age) && (($participate_info->participate_age) == '0-18'))? 'selected' : ''}} value="0-18">0-18</option>
                                            <option {{(isset($participate_info->participate_age) && (($participate_info->participate_age) == '19-25'))? 'selected' : ''}} value="19-25">19-25</option>
                                            <option {{(isset($participate_info->participate_age) && (($participate_info->participate_age) == '26-35'))? 'selected' : ''}} value="26-35">26-35</option>
                                            <option {{(isset($participate_info->participate_age) && (($participate_info->participate_age) == '36-50'))? 'selected' : ''}} value="36-50">36-50</option>
                                            <option {{(isset($participate_info->participate_age) && (($participate_info->participate_age) == '50-100'))? 'selected' : ''}} value="50-100">50-100</option>
                                        </select>
                                    </div>



									<div class="form-group">
                                        <label class="sr-only">Participate Religion</label>
                                        <select name="participate_religion"  class="form-control">
                                            <option value="">&nbsp;Please Select a Religion</option>
                                            <option {{(isset($participate_info->participate_religion) && (($participate_info->participate_religion) == 'islam'))? 'selected' : ''}} value="islam">Islam</option>
                                            <option {{(isset($participate_info->participate_religion) && (($participate_info->participate_religion) == 'christianity'))? 'selected' : ''}} value="christianity">Christianity</option>
                                            <option {{(isset($participate_info->participate_religion) && (($participate_info->participate_religion) == 'hinduism'))? 'selected' : ''}} value="hinduism">Hinduism</option>
                                            <option {{(isset($participate_info->participate_religion) && (($participate_info->participate_religion) == 'buddhism'))? 'selected' : ''}} value="buddhism">Buddhism</option>
                                        </select>
                                    </div>


									<div class="form-group">
                                        <label class="sr-only">Participate Occupation</label>
                                        <select name="participate_occupation"  class="form-control">
                                            <option value="">&nbsp;Please Select a Occupation</option>
                                            <option {{(isset($participate_info->participate_occupation) && (($participate_info->participate_occupation) == 'student'))? 'selected' : ''}} value="student">Student</option>
                                            <option {{(isset($participate_info->participate_occupation) && (($participate_info->participate_occupation) == 'teacher'))? 'selected' : ''}} value="teacher">Teacher</option>
                                            <option {{(isset($participate_info->participate_occupation) && (($participate_info->participate_occupation) == 'business'))? 'selected' : ''}} value="business">Business</option>
                                            <option {{(isset($participate_info->participate_occupation) && (($participate_info->participate_occupation) == 'govt-service'))? 'selected' : ''}} value="govt-service">Govt. Service</option>
                                            <option {{(isset($participate_info->participate_occupation) && (($participate_info->participate_occupation) == 'private-service'))? 'selected' : ''}} value="private-service">Private Service</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="sr-only">Participate Address</label>
                                        <textarea name="participate_address" class="form-control" placeholder="Participate Address" rows="4">{{isset($participate_info->participate_address)? $participate_info->participate_address : ''}}</textarea>
                                    </div>


                                    <button type="submit" class="btn btn-block btn-lg">Update</button>
                                </form>
                            </div>
                            
                            <div class="col-sm-3 col-md-3 col-right"></div>
                        </div>
                    </div>

                </section>
                <br/><br/><br/>
            </div>
        </div>


    </main>
@stop