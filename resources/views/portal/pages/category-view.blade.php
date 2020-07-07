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



                    <div class="section deals-header-area ptb-30">
                        <div class="row row-tb-20">
                            <div class="col-xs-12 col-md-12 col-lg-12">
                                <div class="header-deals-slider owl-slider" data-loop="true" data-autoplay="true" data-autoplay-timeout="10000" data-smart-speed="1000" data-nav-speed="false" data-nav="true" data-xxs-items="1" data-xxs-nav="true" data-xs-items="1" data-xs-nav="true" data-sm-items="1" data-sm-nav="true" data-md-items="1" data-md-nav="true" data-lg-items="1" data-lg-nav="true">
                                    @if(!empty($slider_info))
                                        @foreach($slider_info as $key => $value)
                                            <div class="deal-single panel item">
                                                <figure class="deal-thumbnail embed-responsive embed-responsive-16by9" data-bg-img="{{asset($value->campaign_image)}}">

                                                    <div class="deal-about p-20 pos-a bottom-0 left-0">
                                                        <h1 class="deal-title mb-10 ">
                                                            <a href="{{url('/home/category-'.$value->campaign_category)}}" class="color-light color-h-lighter">{{$value->campaign_title}}</a>
                                                        </h1>
                                                    </div>
                                                </figure>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>



                    <section class="stores-area stores-area-v1">
                        <h3 class="mb-40 t-uppercase">View campaign by category</h3>
                        <div class="row row-rl-15 row-tb-15 t-center">
                        @if(!empty($all_content) && count($all_content)>0)
                        @foreach($all_content as $key =>$list)
                            <div class="col-xs-6 col-sm-4 col-md-3 col-lg-2">
                                <a href="{{url('/home/category-'.$list->id)}}" class="panel is-block">
                                    <div class="embed-responsive embed-responsive-4by3">
                                        <div class="store-logo">
                                            <?php
                                                if (isset($list->category_image) && ($list->category_image != '')) {
                                                    $category_image = $list->category_image;
                                                } else {
                                                    $category_image = '/assets/images/default.jpg';
                                                }
                                            ?>
                                            <img src="{{asset($category_image)}}" alt="Image">
                                        </div>
                                    </div>
                                    <h6 class="store-name ptb-10">{{$list->category_name}}</h6>
                                </a>
                            </div>
                        @endforeach
                        @endif
                        
                    </section>
                    <br/><br/><br/><br/><br/><br/><br/><br/>
                </div>
            </div>
            <!-- End Page Container -->

        </main>
        <!-- –––––––––––––––[ END PAGE CONTENT ]––––––––––––––– -->
@stop