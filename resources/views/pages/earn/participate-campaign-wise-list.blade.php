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
        <div class="col-sm-12">
            <div class="tabbable">
                <ul id="myTab" class="nav nav-tabs tab-bricky">
                    <li class="">
                        <a href="{{url('/earn/payment')}}">
                            <i class="green fa fa-bell"></i> Paid Payment
                        </a>
                    </li>
                    <li class="">
                        <a href="{{url('/participate/earn/payment/list')}}">
                            <i class="green clip-feed"></i> Participate Payment List
                        </a>
                    </li>
                    <li class="active">
                        <a href="{{url('/participate/campaign-wise/payment/list')}}">
                            <i class="green clip-feed"></i> Campaign Wise Participate Payment List
                        </a>
                    </li>
                    <li class="">
                        <a href="{{url('/surveyer/earn/payment/list')}}">
                            <i class="green clip-feed"></i> Surveyor Payment List
                        </a>
                    </li>
                </ul>
                <div class="panel-body">
                    <form method="get"  action="{{url('/participate/campaign-wise/payment/list')}}">
                    
                        <div class="col-md-3">
                            <div class="form-group has-feedback ">
                                <label for="search_from">
                                    <strong>Search by campaign : </strong>
                                </label>
                                <select class="form-control search-select" name="earn_paid_campaign_id">
	                                <option value="">Select Campaign</option>
	                                @if(!empty($campaign_info))
		                                @foreach ($campaign_info as $key => $value)
		                                    <option {{(isset($_GET['earn_paid_campaign_id']) && ($_GET['earn_paid_campaign_id'] == $value->id)) ? 'selected' : ''}} value="{{$value->id}}">{{$value->campaign_title}}</option>
	                                    @endforeach
	                                @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-md-1" style="margin-top:22px;">
                            <div class="form-group">
                                <input type="submit" class="btn btn-primary btn-squared" value="Search">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="tab-content">
                    <!-- PANEL FOR  LIST -->
                    <div id="album_list" class="tab-pane active">
                        <div class="row">
                            <div class="col-md-12">
                                <div style="min-height:100px;overflow-x:auto;">
                                    <table class="table table-bordered table-hover" id="sample-table-1">
                                        <thead>
                                        <tr class="text-center">
                                            <th class="text-center">#</th>
                                            <th class="text-center">Participate Mobile</th>
                                            <th class="text-center">Date</th>
                                            <th class="text-center">Campaign</th>
                                            <th class="text-center">Payment Type</th>
                                            <th class="text-center">Gift</th>
                                            <th class="text-center">Payment Amount</th>
                                            <th class="text-center">Description</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if (isset($all_content)&& count($all_content)>0)
                                            <?php $page=isset($_GET['page'])? ($_GET['page']-1):0;?>
                                            @foreach ($all_content as $key => $list)
                                                <tr class="text-center">
                                                    <td>{{($key+1+($perPage*$page))}}</td>
                                                    <td>{{ $list->earn_paid_participate_mobile }}</td>
                                                    <td>{{ $list->earn_paid_date }}</td>
                                                    <td>{{ $list->earn_paid_campaign_id }}</td>
                                                    <td>{{ $list->earn_paid_payment_type }}</td>
                                                    <td>
                                                        @if(!empty($list->request_gift_id))
                                                            <?php
                                                                $gift_info = \App\Gift::getSingleContent($list->request_gift_id);
                                                            ?>
                                                            {{ isset($gift_info->gift_name)? $gift_info->gift_name : '' }}
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>{{ $list->earn_paid_amount }}</td>
                                                    <td>{{ str_limit($list->earn_paid_description, 15)  }}</td>

                                                    <td>
                                                        @if($list->earn_paid_status == 1)
                                                            <span class="label label-success btn-squared">Published</span>
                                                        @else
                                                            <span class="label label-danger btn-squared">Unpublished</span>
                                                        @endif
                                                    </td>

                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    <div class="alert alert-success" role="alert">
                                                        No Data Available !
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                                {{isset($pagination)?$pagination:''}}
                            </div>
                        </div>
                    </div>
                    <!-- END PANEL FOR LIST -->
                    {{--<div class="text-center">
                        {!!$content_all->links()!!}
                    </div>--}}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('JScript')
    <script>
        $(function () {
            var site_url = $('.site_url').val();
        })
    </script>
@endsection