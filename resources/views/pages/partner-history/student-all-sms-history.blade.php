@extends('layout.master')
@section('content')
    <div class="breadcrumb">
        <h5>Student SMS</h5>
        <ul>

            <li>
                <a href="{{ url('student/multiple-class/checkin/sms') }}">
                    Multiple Class CheckIn
                </a>
            </li>
            <li>
                <a href="{{ url('student/multiple-class/checkout/sms') }}">
                    Multiple Class CheckOut
                </a>
            </li>

            <li>
                <a href="{{ url('student/class-wise/checkin/sms') }}">
                    Class Wise CheckIn
                </a>
            </li>
            <li>
                <a href="{{ url('student/class-wise/checkout/sms') }}">
                    Class Wise CheckOut 
                </a>
            </li>
            <li>
                <a href="{{ url('student/class-wise/failed/sms') }}">
                    Class Wise Failed SMS
                </a>
            </li>
            <li>
                <a href="{{ url('student/multiple-section/checkin/sms') }}">
                    Multiple Section CheckIn 
                </a>
            </li>
            <li>
                <a href="{{ url('student/multiple-section/checkout/sms') }}">
                    Multiple Section CheckOut
                </a>
            </li>
            <li>
                <a href="{{ url('student/failed/sms') }}">
                    Failed SMS
                </a>
            </li>
            <li>
                <a href="{{ url('student/all/sms/list') }}">
                    Student SMS List
                </a>
            </li>
            <li>
                <a href="{{ url('student/all/sms/history') }}">
                    Date Wise SMS History
                </a>
            </li>
            <li>
                <a href="{{ url('student/monthly/sms/history') }}">
                    Monthly SMS History
                </a>
            </li>
        </ul>
    </div>
    <div class="separator-breadcrumb border-top">
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                @if(\Illuminate\Support\Facades\Session::has('success-message'))
                    <div class="alert alert-card alert-success" role="alert">
                        <strong class="text-capitalize">Success! </strong>
                        {{\Illuminate\Support\Facades\Session::get('success-message')}}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if(\Illuminate\Support\Facades\Session::has('error-message'))
                    <div class="alert alert-card alert-danger" role="alert">
                        <strong class="text-capitalize">Error! </strong>
                        {{\Illuminate\Support\Facades\Session::get('error-message')}}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if($errors->count() > 0 )
                    <div class="alert alert-danger" role="alert">
                        <strong class="text-capitalize">The following errors have occurred:</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <ul>
                            @foreach( $errors->all() as $message )
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-secondary text-uppercase text-white font-weight-700">
                    <div class="row">
                        <div class="col-md-12">
                            <center>
                                Date Wise SMS History
                            </center>
                        </div>
                    </div>
                </div>


                <div class="card-body">
                    
                    <form class="needs-validation" novalidate method="get"
                          action="{{ url('student/all/sms/history') }}">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">

                        <div class="form-row">
                            <div class="col-md-1 mb-3"></div>

                            <div class="col-md-3 mb-3">
                                <label class="font-weight-700">
                                    Session
                                </label>
                                <select id="validationSession"
                                        name="session_id"
                                        class="form-control session-on-change select2" required>
                                    <option value="">
                                        Please select a session.
                                    </option>
                                    @if(!empty($sessions))
                                        @foreach($sessions as $session)
                                            <option {{(isset($session_id) && ($session_id == $session->session_id)) ? 'selected' : '' }} value="{{ $session->session_id }}">
                                                {{ $session->session }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-tooltip">
                                    Please provide a session.
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="validationDate" class="font-weight-700">
                                    From Date
                                </label>
                                <div class="input-group">
                                    <input type="date" id="validationDate"
                                           class="form-control from_date"
                                           placeholder="yyyy-mm-dd"
                                           value="{{ (isset($from_date)? $from_date : $today_date) }}"
                                           name="from_date" required>
                                    <div class="invalid-tooltip">
                                        Please provide a from date.
                                    </div>
                                    <div class="input-group-append">
                                        <button class="btn btn-secondary"  type="button">
                                            <i class="icon-regular i-Calendar-4"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-3 mb-3">
                                <label for="validationDate" class="font-weight-700">
                                    To Date
                                </label>
                                <div class="input-group">
                                    <input type="date" id="validationDate"
                                           class="form-control from_date"
                                           placeholder="yyyy-mm-dd"
                                           value="{{ (isset($to_date)? $to_date : $today_date) }}"
                                           name="to_date" required>
                                    <div class="invalid-tooltip">
                                        Please provide a to date.
                                    </div>
                                    <div class="input-group-append">
                                        <button class="btn btn-secondary"  type="button">
                                            <i class="icon-regular i-Calendar-4"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-1 mb-3">
                                <input type="submit" style="margin-top: 28px"
                                       class="btn btn-info font-weight-700"
                                       value="Search">
                            </div>
                            <div class="col-md-1 mb-3"></div>

                        </div>

                    </form>
                                                                    
                </div>


                <div class="card-body">

                    <div class="row">
	                    <div class="col-md-3"></div>
	                    <div class="col-md-6">

		                    @if(!empty($session_id) && !empty($from_date) && !empty($to_date))
		                        <form class="needs-validation" novalidate method="post" action="{{url('student/class-wise/failed/sms/send')}}">
		                            <input type="hidden" name="_token" value="{{csrf_token()}}">

		                            <input type="hidden" name="session" value="{{ isset($_GET['session_id'])? $_GET['session_id'] : '' }}">
		                            <input type="hidden" name="class" value="{{ isset($_GET['class_id'])? $_GET['class_id'] : '' }}">

		                            <div class="table-responsive">
		                                <table class="display table table-striped table-bordered" style="width:100%">

		                                    <thead>
		                                        <tr>
		                                            <th colspan="2">
		                                                <center>
		                                                    <span class="text-danger">

		                                                        Date: {{ isset($from_date)? date("jS F, Y", strtotime($from_date)):''}} - {{ isset($to_date)? date("jS F, Y", strtotime($to_date))."-":''}}

		                                                    </span>
		                                                </center>
		                                            </th>
		                                        </tr>


		                                        <tr class="text-center bg-success">
		                                            <th>Heading</th>
		                                            <th>Number </th>
		                                        </tr>

		                                    </thead>
		                                    <tbody>

		                                    	<tr>
		                                    		<th>Total SMS</th>
		                                    		<td class="text-center">{{ isset($total_sms)? $total_sms : '' }}</td>
		                                    	</tr>
		                                    	<tr>
		                                    		<th>Success SMS</th>
		                                    		<td class="text-center">{{ isset($total_success_sms)? $total_success_sms : '' }}</td>
		                                    	</tr>
		                                    	<tr>
		                                    		<th>Failed SMS</th>
		                                    		<td class="text-center">{{ isset($total_failed_sms)? $total_failed_sms : '' }}</td>
		                                    	</tr>
		                                    	<tr>
		                                    		<th>Checkin SMS</th>
		                                    		<td class="text-center">{{ isset($total_checkin_sms)? $total_checkin_sms : '' }}</td>
		                                    	</tr>
		                                    	<tr>
		                                    		<th>Chekout SMS</th>
		                                    		<td class="text-center">{{ isset($total_checkout_sms)? $total_checkout_sms : '' }}</td>
		                                    	</tr>
                                                <tr>
                                                    <th>Manual Attendance SMS</th>
                                                    <td class="text-center">{{ isset($total_manual_sms)? $total_manual_sms : '' }}</td>
                                                </tr>

		                                    </tbody>
		                                </table>
		                            </div>
		                        </form>
		                    @endif

		                </div>
	                    <div class="col-md-3"></div>
                	</div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('JScript')
    <script>
        $(function () {

            var site_url = $('.site_url').val();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('.all-student-select').on('click', function (e) {
                var table= $(e.target).closest('table');
                $('td input:checkbox',table).prop('checked',this.checked);
            });
            
            var $input_from_date = $('.from_date').pickadate({
                editable: 'true',
                format: 'yyyy-mm-dd',
                onClose: function() {
                    $('.from_date').focus();
                }
            });
            var picker_from_date = $input_from_date.pickadate('picker');
            $input_from_date.on('click', function(event) {
                if (picker_from_date.get('open')) {
                    picker_from_date.close();
                } else {
                    picker_from_date.open();
                }
                event.stopPropagation();
            });


            $(".session-on-change").on('change', function () {
                var session_id = $(this).children("option:selected").val();
                var status = Math.floor(Math.random() * (100 - 50 + 1) + 50);
                console.log(session_id);
                if(session_id) {
                    $.ajax({
                        type: 'GET',
                        url: site_url + '/ajax/students/update/class/' + session_id,
                        cache: false,
                        data: {
                            status: status
                        },
                        success: function(data){
                            //console.log(data);
                            $('.classes').removeAttr('disabled');
                            $('.classes').html(data);
                            $('.groups').attr('disabled', 'disabled');

                        },
                        dataType: 'html'
                    });
                } else {
                    $('.classes').attr('disabled', 'disabled');
                    $('.groups').attr('disabled', 'disabled');
                    $.alert({
                        title:"Session not not found.",
                        content: "Please try again later.",
                        type: 'red',
                        theme:'dark'
                    });
                }
            });

            $(".class-on-change").on('change', function () {
                var class_id = $(this).children("option:selected").val();
                var session_id = $('#validationSession').val();
                var status = Math.floor(Math.random() * (100 - 50 + 1) + 50);
                console.log(class_id);
                console.log(session_id);
                if(class_id && session_id) {
                    $.ajax({
                        type: 'GET',
                        url: site_url + '/ajax/students/update/group/section/' + session_id+'/'+class_id,
                        cache: false,
                        data: {
                            status: status
                        },
                        success: function(data){
                            //console.log(data);
                            $('.groups').removeAttr('disabled');
                            $('.groups').html(data);
                        },
                        dataType: 'html'
                    });
                } else {
                    $('.groups').attr('disabled', 'disabled');
                    $.alert({
                        title:"Class not not found.",
                        content: "Please try again later.",
                        type: 'red',
                        theme:'dark'
                    });
                }

            });

        });
    </script>
@endsection