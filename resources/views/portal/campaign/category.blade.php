@extends('portal.layout.master')
@section('content')
    <div class="common_background pd-10" style="background: none !important">
        <div class="details_common_background2" style="padding-bottom: 0px !important; background: none !important">

            <div class="col s12">

                @if($errors->count() > 0 )
                    <div class="alert alert-danger btn-squared">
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

            </div>

            <div class="row" style="align-content: center;">

	             @if(!empty($all_content))
	                @foreach($all_content as $key => $category)

		        		<div class="col s6 m1 l6 xl6">

		                    <div style="margin: 5px; border-radius: 10px; ">
		                        <div class="row">
		                            <a href="{{url('participate/home/category-'.$category->id)}}">
		                                <div class="col s1 m1 l1 xl1">
		                                    &nbsp;
		                                </div>
		                                <div class="col s4 m4 l4 xl4">
		                                	<?php
	                                            if (isset($category->category_image) && ($category->category_image != '')) {
	                                                $category_image = $category->category_image;
	                                            } else {
	                                                $category_image = '/assets/images/default.jpg';
	                                            }
	                                        ?>
                                            <img style="" width="50px" height="50px" src="{{asset($category_image)}}" alt="Image">
		                                </div>
		                                <div class="col s7 m7 l7 xl7">
		                                    <div style="font-size: 16px; padding: 15px 0 15px 0;">
		                                        {{$category->category_name}}
		                                    </div>
		                                </div>
		                            </a>

		                        </div>
		                    </div>
		        		</div>

	                @endforeach
	            @endif


			</div>

        </div>


        
    </div>
@endsection
@section('JScript')
    <script type="text/javascript">
        $(document).ready(function(){
            var site_url = $('.site_url').val();

        });
    </script>
@endsection