@extends('portal.portal-layout.master')
@section('content')
        <!-- –––––––––––––––[ PAGE CONTENT ]––––––––––––––– -->
        <main id="mainContent" class="main-content">
            <!-- Page Container -->
            <div class="page-container ptb-10">
                <div class="container">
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