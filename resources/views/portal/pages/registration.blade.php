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
                        <h3 class="sign-title">Participate Registration</h3>
                        <div class="row row-rl-0">

                            <div class="col-sm-3 col-md-3 col-left"></div>

                            <div class="col-sm-6 col-md-6 col-left">

                           		<form action="{{ url('/portal/participate/registration/save') }}" method="post" role="form" enctype="multipart/form-data">
                                	<input type="hidden" name="_token" value="{{csrf_token()}}">

                                    <div class="form-group">
                                        <label class="sr-only">Participate Name</label>
                                        <input type="text" name="participate_name" class="form-control input-lg" placeholder="Full Name">
                                    </div>

                                    <div class="form-group">
                                        <label class="sr-only">"Participate Mobile</label>
                                        <input type="text" name="participate_mobile" class="form-control input-lg" placeholder="Participate Mobile">
                                    </div>


                                    <div class="form-group">
                                        <label class="sr-only">Participate Email(Optional)</label>
                                        <input type="text" name="participate_email" class="form-control input-lg" placeholder="Participate Email (If any)">
                                    </div>

                                    <button type="submit" class="btn btn-block btn-lg">Registration</button>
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