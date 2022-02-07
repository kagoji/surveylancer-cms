@extends('layout.master')

@push('style')
    <style>
        .editBtn{
            display: flex;
        }
        .rightBtn{
            margin-left: 5px;
        }
        img.requestPhoto {
            max-width: 100px;
            height: auto;
            border-radius: 5px;
        }
        .table-borderless > tbody > tr > td,
        .table-borderless > tbody > tr > th{
            border: none;
        }
        </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-8 col-md-8 col-12">
            <!-- start: TABLE WITH IMAGES PANEL -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Cpv Requests
                </div>
                <div class="panel-body">
                    <table class="table table-striped table-bordered table-hover" id="sample-table-2">
                        <thead>
                            <tr>
                                <th class="center">#</th>
                                <th>Customer Name</th>
                                <th class="hidden-xs">Bank Name</th>
                                <th class="hidden-xs">Deadline</th>
                                <th class="hidden-xs">Residence Status</th>
                                <th class="hidden-xs">Office Status</th>
                                <th class="hidden-xs">Request Status</th>
                                <th class="hidden-xs">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($all_requests) && count($all_requests) > 0)
                                <?php 
                                    $page=isset($_GET['page'])? ($_GET['page']-1):0;
                                ?>
                                @foreach ($all_requests as $key => $item)
                                    <tr>
                                        <td onclick="window.location='{{url('/cpv/requests/list?request_id='.$item->id)}}'" class="center">{{($key+1+($perPage*$page))}}</td>
                                        <td onclick="window.location='{{url('/cpv/requests/list?request_id='.$item->id)}}'" class="hidden-xs">{{ $item->cpv_customer_name }}</td>
                                        <td onclick="window.location='{{url('/cpv/requests/list?request_id='.$item->id)}}'" class="hidden-xs">{{ $item->cpv_customer_bank_name }}</td>
                                        <td onclick="window.location='{{url('/cpv/requests/list?request_id='.$item->id)}}'" class="hidden-xs">{{ $item->cpv_complete_deadline }}</td>
                                        <td onclick="window.location='{{url('/cpv/requests/list?request_id='.$item->id)}}'" class="hidden-xs">{{ $item->cpv_residence_complete_status }}</td>
                                        <td onclick="window.location='{{url('/cpv/requests/list?request_id='.$item->id)}}'" class="hidden-xs">{{ $item->cpv_office_complete_status }}</td>
                                        <td onclick="window.location='{{url('/cpv/requests/list?request_id='.$item->id)}}'" class="hidden-xs">{{ $item->cpv_request_status }}</td>
                                        <td class="editBtn">
                                            @if ($item->cpv_residence_complete_status == 'completed' && $item->cpv_office_complete_status == 'completed')
                                                <form action="{{ url('/cpv/request/complete',$item->id) }}" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn-sm btn-success" id="assign_request" data-item="{{ $item }}">
                                                        Complete
                                                    </button>
                                                </form>
                                            @else
                                                <button type="submit" class="btn-sm btn-teal" id="assign_request" data-item="{{ $item }}">
                                                    Assign
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- end: TABLE WITH IMAGES PANEL -->
            <div id="assignStatus" class="modal fade" tabindex="-1" data-replace="true" style="display: none;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                        &times;
                    </button>
                    <h4 class="modal-title">Assign this request</h4>
                </div>
                <form method="post">
                    @csrf
                    <div class="modal-body table-responsive">
                        <table class="table table-borderless">
                            <tbody>
                                <tr class="data_row">
                                    <th>Customer name</th> 
                                    <td>:</td>
                                    <td id="customer_name"></td>
                                </tr>
                                <tr>
                                    <th>Bane name</th> 
                                    <td>:</td>
                                    <td id="bank_name"></td>
                                </tr>
                                <tr>
                                    <th>Purpose type</th> 
                                    <td>:</td>
                                    <td id="purpose"></td>
                                </tr>
                                <tr>
                                    <th>Applicant name</th> 
                                    <td>:</td>
                                    <td id="applicant_name"></td>
                                </tr>
                                <tr>
                                    <th>Applicant mobile</th> 
                                    <td>:</td>
                                    <td id="applicant_mobile"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-default">
                            Close
                        </button>
                        <button type="submit" class="btn btn-success">
                            Assign
                        </button>
                    </div>
                </form>
            </div>

        </div>
        <div class="col-sm-4 col-md-4 col-12">
            <!-- start: TABLE WITH IMAGES PANEL -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Cpv Assigned Request List
                </div>
                <div class="panel-body">
                    <table class="table table-striped table-bordered table-hover" id="sample-table-2">
                        <thead>
                            <tr>
                                <th class="center">#</th>
                                <th>Full Name</th>
                                <th class="hidden-xs">Bank Name</th>
                                <th class="hidden-xs">Request Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($all_alligend_rquests) && count($all_alligend_rquests) > 0)
                                <?php 
                                    $page=isset($_GET['page'])? ($_GET['page']-1):0;
                                ?>
                                @foreach ($all_alligend_rquests as $key => $item)
                                    <tr onclick="window.location='{{url('/cpv/requests/list?request_id='.$item->id)}}'">
                                        <td class="center">{{($key+1+($perPage*$page))}}</td>
                                        <td class="hidden-xs">{{ $item->cpv_customer_name }}</td>
                                        <td>{{ $item->cpv_customer_bank_name }}</td>
                                        <td class="hidden-xs">{{ $item->cpv_request_status }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- end: TABLE WITH IMAGES PANEL -->
        </div>
    </div>

    @if (isset($_REQUEST['request_id']) && !empty($_REQUEST['request_id']))
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-external-link-square"></i>
                        Cpv Surveyers
                    </div>
                    <div class="panel-body">
                        <table class="table table-striped table-bordered table-hover" id="sample-table-2">
                            <thead>
                                <tr>
                                    <th class="center">#</th>
                                    <th>Full Name</th>
                                    <th>Mobile</th>
                                    <th>Surveyer District</th>
                                    <th>Surveyer Address</th>
                                    <th class="hidden-xs">Staus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $page=isset($_GET['page'])? ($_GET['page']-1):0;
                                ?>
                                @forelse ($triedSurveyers as $surveyer)
                                    @php
                                        $process = \App\RequestProcessInfo::where('cpv_suveyer_id', $surveyer->id)->first();
                                        $officeProcess = \App\OfficeRequestProcessInfo::where('cpv_suveyer_id', $surveyer->id)->first();
                                    @endphp
                                    <tr>
                                        <td class="center">{{ $surveyer->id }}</td>
                                        <td class="hidden-xs">{{ $surveyer->surveyer_name }}</td>
                                        <td class="hidden-xs">{{ $surveyer->surveyer_mobile }}</td>
                                        <td class="hidden-xs">{{ $surveyer->surveyer_district }}</td>
                                        <td class="hidden-xs">{{ $surveyer->surveyer_address }}</td>
                                        <td class="hidden-xs">
                                            @isset($process)
                                                @if ($process->process_status == 0)
                                                    <span class="btn btn-xs btn-blue">Pending</span>
                                                @elseif($process->process_status == 1)
                                                    <span class="btn btn-xs btn-green">Accept</span>
                                                @elseif($process->process_status == 2)
                                                    <span class="btn btn-xs btn-dark-grey">Reject</span>
                                                @elseif($process->process_status == 3)
                                                    <span class="btn btn-xs btn-bricky">Expired</span>
                                                @endif
                                            @endisset
                                            @isset($officeProcess)
                                                @if ($officeProcess->process_status == 0)
                                                    <span class="btn btn-xs btn-blue">Pending</span>
                                                @elseif($officeProcess->process_status == 1)
                                                    <span class="btn btn-xs btn-green">Accept</span>
                                                @elseif($officeProcess->process_status == 2)
                                                    <span class="btn btn-xs btn-dark-grey">Reject</span>
                                                @elseif($officeProcess->process_status == 3)
                                                    <span class="btn btn-xs btn-bricky">Expired</span>
                                                @endif
                                            @endisset
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="text-center">
                                        <td colspan="5">No Data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{isset($surveyersPagination)? $surveyersPagination:""}}
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('JScript')
    <script>
        $(function(){
          
            //Assign request
            $(document).on('click', '#assign_request', function(){
                let request = $(this).data('item');
                console.log(request);
                let customerName = request.cpv_customer_name;
                let bankName = request.cpv_customer_bank_name;
                let purpose = request.cpv_purpose_type;
                let applicantName = request.cpv_applicant_name;
                let applicantMobile = request.cpv_applicant_mobile;
                
                let modal = $('#assignStatus');
                modal.find('form').attr('action', `{{ url('/cpv/request/assign', '') }}/${request.id}`);

                modal.find('#customer_name').html(customerName);
                modal.find('#bank_name').html(bankName);
                modal.find('#purpose').html(purpose);
                modal.find('#applicant_name').html(applicantName);
                modal.find('#applicant_mobile').html(applicantMobile);
               
                modal.modal('show');
            });

        });
    </script>
@endsection