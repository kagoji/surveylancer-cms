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

                    <div>
                        <h3 class="sign-title"><strong>Participate Profile Info <span style="float: right" class="text-right"><a href="{{url('/portal/participate/edit')}}">Edit >></a></span></strong> </h3>
                        <div class="row row-rl-0">
							<h3>


	                        		<div class="col-md-4">
		                            	<strong>Name </strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_name)? $participate_info->participate_name :''}} 
		                            </div><br/><br/>

	                        		<div class="col-md-4">
		                            	<strong>Mobile  </strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_mobile)? $participate_info->participate_mobile :''}} 
		                            </div><br/><br/>


	                        		<div class="col-md-4">
		                            	<strong>Email</strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_email)? $participate_info->participate_email :''}} 
		                            </div><br/><br/>

	                        		<div class="col-md-4">
		                            	<strong>Gender</strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_gender)? $participate_info->participate_gender :''}} 
		                            </div><br/><br/>


	                        		<div class="col-md-4">
		                            	<strong>Age</strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_age)? $participate_info->participate_age :''}} 
		                            </div><br/><br/>



	                        		<div class="col-md-4">
		                            	<strong>Religion</strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_religion)? $participate_info->participate_religion :''}} 
		                            </div><br/><br/>


	                        		<div class="col-md-4">
		                            	<strong>Occupation</strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_occupation)? $participate_info->participate_occupation :''}} 
		                            </div><br/><br/>


	                        		<div class="col-md-4">
		                            	<strong>NID</strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_nid)? $participate_info->participate_nid :''}} 
		                            </div><br/><br/>


	                        		<div class="col-md-4">
		                            	<strong>District</strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_district)? $participate_info->participate_district :''}} 
		                            </div><br/><br/>


	                        		<div class="col-md-4">
		                            	<strong>Post Code</strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_post_code)? $participate_info->participate_post_code :''}} 
		                            </div><br/><br/>

	                        		<div class="col-md-4">
		                            	<strong>Address</strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_address)? $participate_info->participate_address :''}} 
		                            </div><br/><br/>


	                        		<div class="col-md-4">
		                            	<strong>Total Earn Points  </strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_total_earn_points)? $participate_info->participate_total_earn_points :'0'}} 
		                            </div><br/><br/>


	                        		<div class="col-md-4">
		                            	<strong>Total Paid Points   </strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_total_paid_points)? $participate_info->participate_total_paid_points :'0'}} 
		                            </div><br/><br/>


	                        		<div class="col-md-4">
		                            	<strong>Total Remain Points  </strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{(isset($participate_info->participate_total_earn_points)? $participate_info->participate_total_earn_points : 0) - (isset($participate_info->participate_total_paid_points)? $participate_info->participate_total_paid_points : 0)}} 
		                            </div><br/><br/>



	                        		<div class="col-md-4">
		                            	<strong>Total Paid Amount </strong>
		                            </div>
		                            <div class="col-md-8">
		                                {{isset($participate_info->participate_total_paid_earn)? $participate_info->participate_total_paid_earn :'0'}} 
		                            </div>
	                           

                        	</h3>


                        </div>
                    </div>

                </section>
                <br/><br/><br/><br/>
            </div>
        </div>


    </main>
@stop