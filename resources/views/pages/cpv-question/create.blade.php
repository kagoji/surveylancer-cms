@extends('layout.master')

@push('style')
    <style>
        .addBtn .col-md-10,
        .col-md-2,
        .col-md-12 {
            padding-left: 0;
            padding-right: 0;
        }
        .new-input{
            margin-top: 5px;
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel-default">
                <div class="panel-heading">Cpv Create Question</div>
                <div class="panel-body">
                    @if ($errors->count() > 0)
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
                    <form action="{{ url('/cpv/question/store') }}" method="POST" id="cpvQuestion" class="form-horizontal">
                        @csrf
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question Title </strong>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="cpv_question_title">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question Bank</strong>
                            </label>
                            <div class="col-sm-6">
                                <select class="form-control" name="qstn_bank_id">
                                    <option value="">&nbsp;Please Select a Bank</option>
                                    @foreach ($banks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question Option Type</strong>
                            </label>
                            <div class="col-sm-6">
                                <select class="form-control" name="cpv_question_type">
                                    <option value="">&nbsp;Please Select Question Option Type</option>
                                    <option value="residence_general">Residence General</option>
                                    <option value="residence_address">Residence Address</option>
                                    <option value="residence_photo">Residence Photo</option>
                                    <option value="residence_contact">Residence Contact</option>
                                    <option value="office_general">Office General</option>
                                    <option value="office_address">Office Address</option>
                                    <option value="office_photo">Office Photo</option>
                                    <option value="office_contact">Office Contact</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question Type</strong>
                            </label>
                            <div class="col-sm-6">
                                <select class="form-control" id="question_type" name="cpv_question_option_type">
                                    <option value="">&nbsp;Please Select Question Type</option>
                                    <option value="plain">Plain</option>
                                    <option value="option">Option</option>
                                    <option value="multiple">Multiple</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <strong>Question For</strong>
                            </label>
                            <div class="col-sm-6">
                                <select class="form-control" name="cpv_question_for">
                                    <option value="">&nbsp;Please Select Question For</option>
                                    <option value="provider">Provider</option>
                                    <option value="consumer">Consumer</option>
                                    <option value="both">Both</option>
                                </select>
                            </div>
                        </div>

                        <!--Plain question-->
                        <div class="form-group plainType">
                            <label class="col-sm-3 control-label">
                                <strong>Select option for plain question</strong>
                            </label>
                            <div class="col-sm-6 flex">
                                <input type="radio" name="cpv_question_option_plain" value="image"> Image<br>
                                <input type="radio" name="cpv_question_option_plain" value="text" >Text
                            </div>
                        </div>

                        <!--Option question-->
                        <div class="form-group optionType">
                            <label class="col-sm-3 control-label">
                                <strong>Add your option</strong>
                            </label>
                            <div class="col-sm-6 addBtn">
                                <div class="col-md-10" id="new_input">
                                    <input type="hidden" value="1" id="total_chq">
                                    <input type="text" name="cpv_question_option[]" class="form-control">
                                </div>
                                <div class="col-md-2 bottons">
                                    <div class="btn add" style="background: rgb(231, 203, 169); margin-left: 9px;">+</div>
                                    <div class="btn remove" style="background: rgb(243, 63, 8); margin-left: 9px;">-</div>
                                </div>
                            </div>
                        </div>

                        <!--Multiple question-->
                        <div class="form-group multipleType">
                            <label class="col-sm-3 control-label">
                                <strong>Add your option</strong>
                            </label>
                            <div class="col-sm-6 addBtn">
                                <div class="col-md-10" id="new_input_multiple">
                                    <input type="hidden" value="1" id="total_chq_2">
                                    <input type="text" placeholder="Add option" name="cpv_question_option[]" class="form-control new-input">
                                </div>
                                <div class="col-md-0">
                                    <div class="btn addMultiple">+</div>
                                    <div class="btn removeMultiple">-</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-4">
                            </div>
                            <div class="col-sm-4">
                                <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                                <input class="btn btn-success btn-squared" name="submit" value="Save" type="submit">
                            </div>
                            <div class="col-sm-4">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('JScript')
    <script>
        $(function(){
            var site_url = $('.site_url').val();
            $('#cpvQuestion').validate({
                rules: {
                    cpv_question_title:{
                        required: true,
                    },
                    qstn_bank_id: {
                        required: true
                    },
                    cpv_question_option_type:{
                        required: true
                    },
                    cpv_question_type: {
                        required: true
                    },
                    cpv_question_for: {
                        required: true
                    }
                },
                highlight: function (element) {
                    $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
                },
                unhighlight: function (element) {
                    $(element).closest('.form-group').removeClass('has-error').addClass('has-success');
                },
                errorElement: 'span',
                errorClass: 'help-block',
                errorPlacement: function (error, element) {
                    if (element.parent('.input-group').length) {
                        error.insertAfter(element.parent());
                    } else {
                        error.insertAfter(element);
                        element.attr("placeholder",error.text());
                    }
                }
            });
        });
        $(document).ready(function(){
            $("#question_type").change(function(){
                $(this).find("option:selected").each(function(){
                    var questionTypeValue = $(this).attr("value");

                    if(questionTypeValue == 'plain'){
                        $('.plainType').show();
                    }else{
                        $('.plainType').hide();
                    }

                    if(questionTypeValue == 'option'){
                        $('.optionType').show();
                    }else{
                        $('.optionType').hide();
                    }

                    if(questionTypeValue == 'multiple'){
                        $('.multipleType').show();
                    }else{
                        $('.multipleType').hide();
                    }
                });
            }).change();

            $('.add').on('click', add);
            function add() {
                var new_chq_no = parseInt($('#total_chq').val()) + 1;
                var new_input = `
                    <div class="col-md-12 addBtn">
                        <input type='text' class='form-control new-input' placeholder='Add your option' name='cpv_question_option[]' id='new_${new_chq_no}'>
                    </div>
                    `;
                $('#new_input').append(new_input);
                
                $('#total_chq').val(new_chq_no);
            }
            $('.remove').on('click', remove);

            function remove() {
                var last_chq_no = $('#total_chq').val();
                if (last_chq_no > 1) {
                    $('#new_' + last_chq_no).remove();
                    $('#total_chq').val(last_chq_no - 1);
                }
            }


            $('.addMultiple').on('click', addMultiple);
            function addMultiple() {
                var new_chq_no_2 = parseInt($('#total_chq_2').val()) + 1;
                var new_input_2 = `
                    <div class="col-md-12 addBtn">
                        <input type='text' class='form-control new-input' placeholder='Add option' name="cpv_question_option[]" id='multiple_${new_chq_no_2}'>
                    </div>
                    `;

                $('#new_input_multiple').append(new_input_2);
                
                $('#total_chq_2').val(new_chq_no_2);
            }

            $('.removeMultiple').on('click', removeMultiple);
            function removeMultiple() {
                var last_chq_no_2 = $('#total_chq_2').val();
                if (last_chq_no_2 > 1) {
                    $('#multiple_' + last_chq_no_2).remove();
                    $('#total_chq_2').val(last_chq_no_2 - 1);
                }
            }
        });
    </script>
@endsection