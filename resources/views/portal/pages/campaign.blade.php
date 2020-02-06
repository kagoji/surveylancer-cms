@extends('portal.portal-layout.master')
@section('content')
    <!-- –––––––––––––––[ PAGE CONTENT ]––––––––––––––– -->
    <main id="mainContent" class="main-content">
        <!-- Page Container -->
        <div class="page-container ptb-10">
            <div class="container">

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
                
                <section class="section deals-area ptb-30">
                    <header class="panel ptb-15 prl-20 pos-r mb-30">

                        <!-- List Control View -->
                        <ul class="list-control-view list-inline">
                            <li><i class="fa fa-bars"></i> New Campaign
                            </li>

                        </ul>
                        <!-- End List Control View -->

                        <div class="right-10 pos-tb-center">
                            <a class="btn btn-o btn-xs pos-a right-10 pos-tb-center" href="#">Views All</a>
                        </div>
                    </header>
                    <div class="row row-masnory row-tb-20">

    					@if(!empty($all_content) && count($all_content)>0)
                            @foreach($all_content as $key =>$list)

                                <div class="col-sm-6 col-lg-4">
                                    <div class="deal-single panel">
                                        <figure class="deal-thumbnail embed-responsive embed-responsive-16by9" data-bg-img="{{asset($list->campaign_image)}}">
                                            <ul class="deal-actions top-15 right-20">
                                            </ul>
                                            <div class="time-left bottom-15 right-20 font-md-14">
                                                <span class="countdown_div">
            			                        </span>
                                            </div>
                                            <div class="deal-store-logo">
                                            </div>
                                        </figure>
                                        <div class="bg-white pt-20 pl-20 pr-15">
                                            <div class="pr-md-10">
                                                <div class="rating mb-10">
                                                    <span class="rating_view">
                                                    </span>
                                                    <span class="rating-reviews">
                                                    </span>
                                                    <h3 class="deal-title mb-10">
            				                            <a href="{{url('/portal/answer/'.$participate_mobile.'/'.$list->id.'/1')}}">{{isset($list->campaign_name)? $list->campaign_name :''}}</a>
            				                        </h3>

                                                    <p class="text-muted mb-20"><strong> Description : {{isset($list->campaign_description)? $list->campaign_description :''}}</strong></p>
                                                </div>

                                            </div>
                                        </div>
                                        <div>
                                            <a href="{{url('/portal/answer/'.$participate_mobile.'/'.$list->id.'/1')}}" class="btn btn-sm btn-block">
                                                Campaign Details
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            @endforeach
                        @else
                            <div class="col-sm-12 col-lg-12 col-md-12">
                                <h3 class="text-center"> Campaign Not Found</h3>
                            </div>
                        @endif

                    </div>

                </section>
                <br/><br/><br/><br/><br/>
            </div>
        </div>
        <!-- End Page Container -->


    </main>
    <!-- –––––––––––––––[ END PAGE CONTENT ]––––––––––––––– -->
@stop