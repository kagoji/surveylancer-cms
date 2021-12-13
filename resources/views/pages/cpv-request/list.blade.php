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
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-md-12">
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
                                <th class="center">Photo</th>
                                <th>Full Name</th>
                                <th class="hidden-xs">Bank Name</th>
                                <th class="hidden-xs">Purpose Type</th>
                                <th class="hidden-xs">Applicant Name</th>
                                <th class="hidden-xs">Phone</th>
                                <th class="hidden-xs">Deadline</th>
                                <th class="hidden-xs">Request Status</th>
                                <th class="hidden-xs">Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($all_requests) && count($all_requests) > 0)
                                <?php 
                                    $page=isset($_GET['page'])? ($_GET['page']-1):0;
                                ?>
                                @foreach ($all_requests as $key => $item)
                                    <tr>
                                        <td class="center">{{($key+1+($perPage*$page))}}</td>
                                        <td class="center"><img class="requestPhoto" src="{{ $item->cpv_applicant_photo }}" alt="image"/></td>
                                        <td class="hidden-xs">{{ $item->cpv_customer_name }}</td>
                                        <td>{{ $item->cpv_customer_bank_name }}</td>
                                        <td class="hidden-xs">{{ $item->cpv_purpose_type }}</td>
                                        <td class="hidden-xs">{{ $item->cpv_applicant_name }}</td>
                                        <td class="hidden-xs">{{ $item->cpv_applicant_mobile  }}r</td>
                                        <td class="hidden-xs">{{ $item->cpv_complete_deadline }}</td>
                                        <td class="hidden-xs">{{ $item->cpv_request_status }}</td>
                                        <td class="editBtn">
                                            <a href="{{ url('/cpv/request/provider/ans',$item->id) }}" target="_blank" class="demo btn btn-teal">
                                                Provider
                                            </a>
                                            <a href="{{ url('/cpv/request/consumer/ans',$item->id) }}" target="_blank" class="rightBtn btn btn-teal">
                                                Consumer
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                    <div id="provider" class="modal fade" tabindex="-1" data-replace="true" style="display: none; padding:25px;">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                                &times;
                            </button>
                            <h4 class="modal-title">Provider Data</h4>
                        </div>
                        <div class="modal-body">
                            @php
                                $provider = \App\CpvQuestionAnswerProvider::where('cpv_answers_request_id', $item->id)->first();
                            @endphp
                            <div class="card">
                                <div class="card-content" style="padding: 20px 10px">
                                    <span class="card-title center-align">Applicant/{{ isset($assing_info->cpv_assign_task_type)?\Str::ucfirst($assing_info->cpv_assign_task_type):'' }}</span>
                        
                                    <div class="row">
                        
                                        <div class="col s12 ">
                                            <div class="card horizontal">
                                                <div class="card-image">
                                                  <img width="120" height="120" src="{{ isset($assing_info->cpv_assign_applicant_photo)?$assing_info->cpv_assign_applicant_photo:'' }}" alt="" >
                                                </div>
                                                <div class="card-stacked">
                                                  <div class="card-content">
                                                      <p class="black-text">
                                                          <b> Name : <b> {{ isset($assing_info->cpv_assign_applicant_name)?$assing_info->cpv_assign_applicant_name:'' }}
                                                      </p>
                                                      <p class="black-text">
                                                          <b> Mobile : <b> {{ isset($assing_info->cpv_assign_applicant_mobile)?$assing_info->cpv_assign_applicant_mobile:'' }}
                                                      </p>
                                                  </div>
                        
                                                </div>
                                              </div>
                                        </div>
                        
                        
                                        <div class="col s12">
                        
                                            @if(isset($assing_info->cpv_assign_task_type) && ($assing_info->cpv_assign_task_type=='residence'))
                        
                                                <ul class="collapsible" data-collapsible="accordion">
                                                    <li>
                                                        <div class="collapsible-header"><i class="material-icons">account_balance</i>Address</div>
                                                        <div class="collapsible-body">
                                                            @if(isset($residence_address_collection) && count($residence_address_collection)>0)
                                                                <form action="{{url('/mobile/attend/surveyer-'.$surveyer_id.'/list/'.$assing_info->id)}}" method="POST" enctype="multipart/form-data">
                                                                        {{ csrf_field() }}
                                                                        <input type="hidden" name="con_answer_question_type" value="residence_address" />
                                                                        @foreach($residence_address_collection as $node => $question_set)
                                                                            <div class="form-group row">
                                                                                @foreach($question_set as $key => $question)
                        
                                                                                    @php
                                                                                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'con_answers_option_id',$residence_address_answer_list);
                                                                                    @endphp
                        
                                                                                {{--Question Related Information--}}
                                                                                @if($key==0 && (isset($question->cpv_option_value_type) && ($question->cpv_option_value_type !='image')))
                                                                                    <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                                                        {{$question->cpv_question_title}}
                                                                                        : </label>
                                                                                @endif
                        
                        
                                                                                @if(isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='plain'))
                                                                                    @if(isset($question->cpv_option_value_type) && ($question->cpv_option_value_type=='text'))
                                                                                        <div class="col-sm-9">
                                                                                            <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($residence_address_answer_list[$answered_option_id]['con_question_answer'])?$residence_address_answer_list[$answered_option_id]['con_question_answer']:''}}">
                                                                                        </div>
                                                                                    @else
                                                                                        @if(($answered_option_id!=-1)&&isset($residence_address_answer_list[$answered_option_id]['con_question_answer']))
                                                                                            <div class="card horizontal col s2">
                                                                                                <div class="card-image">
                                                                                                    <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($residence_address_answer_list[$answered_option_id]['con_question_answer'])?$residence_address_answer_list[$answered_option_id]['con_question_answer']:''}}" alt="" >
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif
                                                                                        <div class="file-field input-field col s10">
                                                                                            <div class="btn">
                                                                                            <span>{{$question->cpv_question_title}}<i class="material-icons">camera_alt</i></span>
                                                                                            <input type="file" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]">
                                                                                            </div>
                                                                                            <div class="file-path-wrapper">
                                                                                                <input class="file-path validate" type="text">
                                                                                            </div>
                                                                                        </div>
                                                                                    @endif
                                                                                @elseif (isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='option'))
                                                                                    <p>
                                                                                        <input type="radio"
                                                                                        name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                                                        value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_address_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_address_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                    </p>
                                                                                @else
                                                                                        <p>
                                                                                            <input type="checkbox"
                                                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                                                                value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_address_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_address_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                            <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                        </p>
                                                                                @endif
                                                                            @endforeach
                                                                            </div>
                                                                        @endforeach
                        
                        
                                                                        <input type="submit" class="waves-effect waves-light btn" value="Save" />
                                                                    </form>
                        
                                                                @endif
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="collapsible-header"><i class="material-icons">person_pin_circle</i>Reference Info</div>
                                                        <div class="collapsible-body">
                                                            @if(isset($residence_contact_collection) && count($residence_contact_collection)>0)
                                                                <form action="{{url('/mobile/attend/surveyer-'.$surveyer_id.'/list/'.$assing_info->id)}}" method="POST" enctype="multipart/form-data">
                                                                        {{ csrf_field() }}
                                                                        <input type="hidden" name="con_answer_question_type" value="residence_contact" />
                                                                        @foreach($residence_contact_collection as $node => $question_set)
                                                                            <div class="form-group row">
                                                                                @foreach($question_set as $key => $question)
                        
                                                                                    @php
                                                                                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'con_answers_option_id',$residence_contact_answer_list);
                                                                                    @endphp
                        
                                                                                    {{--Question Related Information--}}
                                                                                    @if($key==0 && (isset($question->cpv_option_value_type) && ($question->cpv_option_value_type !='image')))
                                                                                        <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                                                            {{$question->cpv_question_title}}
                                                                                            : </label>
                                                                                    @endif
                        
                        
                                                                                    @if(isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='plain'))
                                                                                        @if(isset($question->cpv_option_value_type) && ($question->cpv_option_value_type=='text'))
                                                                                            <div class="col-sm-9">
                                                                                                <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($residence_contact_answer_list[$answered_option_id]['con_question_answer'])?$residence_contact_answer_list[$answered_option_id]['con_question_answer']:''}}">
                                                                                            </div>
                                                                                        @else
                                                                                            @if(($answered_option_id!=-1)&&isset($residence_contact_answer_list[$answered_option_id]['con_question_answer']))
                                                                                                <div class="card horizontal col s2">
                                                                                                    <div class="card-image">
                                                                                                        <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($residence_contact_answer_list[$answered_option_id]['con_question_answer'])?$residence_contact_answer_list[$answered_option_id]['con_question_answer']:''}}" alt="" >
                                                                                                    </div>
                                                                                                </div>
                                                                                            @endif
                                                                                            <div class="file-field input-field col s10">
                                                                                                <div class="btn">
                                                                                                <span>{{$question->cpv_question_title}}</span>
                                                                                                <input type="file" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]">
                                                                                                </div>
                                                                                                <div class="file-path-wrapper">
                                                                                                    <input class="file-path validate" type="text">
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif
                                                                                    @elseif (isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='option'))
                                                                                        <p>
                                                                                            <input type="radio"
                                                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_contact_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_contact_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                            <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                        </p>
                                                                                    @else
                                                                                            <p>
                                                                                                <input type="checkbox"
                                                                                                name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                                                                    value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_contact_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_contact_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                                <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                            </p>
                                                                                    @endif
                                                                                @endforeach
                                                                            </div>
                                                                        @endforeach
                        
                        
                                                                        <input type="submit" class="waves-effect waves-light btn" value="Save" />
                                                                    </form>
                        
                                                                @endif
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="collapsible-header"><i class="material-icons">streetview</i>Residence Info</div>
                                                        <div class="collapsible-body">
                        
                                                            @if(isset($residence_general_collection) && count($residence_general_collection)>0)
                                                                <form action="{{url('/mobile/attend/surveyer-'.$surveyer_id.'/list/'.$assing_info->id)}}" method="POST" enctype="multipart/form-data">
                                                                        {{ csrf_field() }}
                                                                        <input type="hidden" name="con_answer_question_type" value="residence_general" />
                                                                        @foreach($residence_general_collection as $node => $question_set)
                                                                            <div class="form-group row">
                                                                                @foreach($question_set as $key => $question)
                        
                                                                                    @php
                                                                                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'con_answers_option_id',$residence_general_answer_list);
                                                                                    @endphp
                        
                                                                                    {{--Question Related Information--}}
                                                                                    @if($key==0 && (isset($question->cpv_option_value_type) && ($question->cpv_option_value_type !='image')))
                                                                                        <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                                                            {{$question->cpv_question_title}}
                                                                                            : </label>
                                                                                    @endif
                        
                        
                                                                                    @if(isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='plain'))
                                                                                        @if(isset($question->cpv_option_value_type) && ($question->cpv_option_value_type=='text'))
                                                                                            <div class="col-sm-9">
                                                                                                <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_question_answer'])?$residence_general_answer_list[$answered_option_id]['con_question_answer']:''}}">
                                                                                            </div>
                                                                                        @else
                                                                                            @if(($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_question_answer']))
                                                                                                <div class="card horizontal col s2">
                                                                                                    <div class="card-image">
                                                                                                        <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_question_answer'])?$residence_general_answer_list[$answered_option_id]['con_question_answer']:''}}" alt="" >
                                                                                                    </div>
                                                                                                </div>
                                                                                            @endif
                                                                                            <div class="file-field input-field col s10">
                                                                                                <div class="btn">
                                                                                                <span>{{$question->cpv_question_title}}</span>
                                                                                                <input type="file" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]">
                                                                                                </div>
                                                                                                <div class="file-path-wrapper">
                                                                                                    <input class="file-path validate" type="text">
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif
                                                                                    @elseif (isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='option'))
                                                                                        <p>
                                                                                            <input type="radio"
                                                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_general_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                            <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                        </p>
                                                                                    @else
                                                                                            <p>
                                                                                                <input type="checkbox"
                                                                                                name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                                                                    value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_general_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                                <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                            </p>
                                                                                    @endif
                                                                                @endforeach
                                                                            </div>
                                                                        @endforeach
                        
                        
                                                                        <input type="submit" class="waves-effect waves-light btn" value="Save" />
                                                                    </form>
                        
                                                                @endif
                        
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="collapsible-header"><i class="material-icons">camera_roll</i>Residence Photo</div>
                                                        <div class="collapsible-body">
                                                            @if(isset($residence_photo_collection) && count($residence_photo_collection)>0)
                                                                    <form action="{{url('/mobile/attend/surveyer-'.$surveyer_id.'/list/'.$assing_info->id)}}" method="POST" enctype="multipart/form-data">
                                                                            {{ csrf_field() }}
                                                                            <input type="hidden" name="con_answer_question_type" value="residence_photo" />
                                                                            @foreach($residence_photo_collection as $node => $question_set)
                                                                                <div class="form-group row gallery">
                                                                                    @foreach($question_set as $key => $question)
                        
                                                                                    @php
                                                                                        $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'con_answers_option_id',$residence_photo_answer_list);
                                                                                    @endphp
                        
                                                                                    {{--Question Related Information--}}
                                                                                    @if($key==0 && (isset($question->cpv_option_value_type) && ($question->cpv_option_value_type !='image')))
                                                                                        <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                                                            {{$question->cpv_question_title}}
                                                                                            : </label>
                                                                                    @endif
                        
                        
                                                                                    @if(isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='plain'))
                                                                                        @if(isset($question->cpv_option_value_type) && ($question->cpv_option_value_type=='text'))
                                                                                            <div class="col-sm-9">
                                                                                                <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($residence_photo_answer_list[$answered_option_id]['con_question_answer'])?$residence_photo_answer_list[$answered_option_id]['con_question_answer']:''}}">
                                                                                            </div>
                                                                                        @else
                                                                                            <div class="card horizontal col s2">
                                                                                                <div class="card-image">
                                                                                                    <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($residence_photo_answer_list[$answered_option_id]['con_question_answer'])?$residence_photo_answer_list[$answered_option_id]['con_question_answer']:''}}" alt="" >
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="file-field input-field col s10">
                                                                                                <div class="btn">
                                                                                                <i class="material-icons">camera_alt</i><span>{{$question->cpv_question_title}}</span>
                                                                                                <input type="file" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]">
                                                                                                </div>
                                                                                                <div class="file-path-wrapper">
                                                                                                    <input class="file-path validate" type="text">
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif
                                                                                    @elseif (isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='option'))
                                                                                        <p>
                                                                                            <input type="radio"
                                                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_photo_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_photo_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                            <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                        </p>
                                                                                    @else
                                                                                        <p>
                                                                                            <input type="checkbox"
                                                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                                                                value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_photo_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_photo_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                            <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                        </p>
                                                                                    @endif
                                                                                @endforeach
                                                                                </div>
                                                                            @endforeach
                        
                        
                                                                            <input type="submit" class="waves-effect waves-light btn" value="Upload" />
                                                                        </form>
                        
                                                                    @endif
                        
                                                        </div>
                                                    </li>
                                                </ul>
                                            @else
                                            <ul class="collapsible" data-collapsible="accordion">
                                                <li>
                                                    <div class="collapsible-header"><i class="material-icons">account_balance</i>Address</div>
                                                    <div class="collapsible-body">
                                                        @if(isset($office_address_collection) && count($office_address_collection)>0)
                                                            <form action="{{url('/mobile/attend/surveyer-'.$surveyer_id.'/list/'.$assing_info->id)}}" method="POST" enctype="multipart/form-data">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="con_answer_question_type" value="office_address" />
                                                                    @foreach($office_address_collection as $node => $question_set)
                                                                        <div class="form-group row">
                                                                            @foreach($question_set as $key => $question)
                        
                                                                                @php
                                                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'con_answers_option_id',$office_address_answer_list);
                                                                                @endphp
                        
                                                                            {{--Question Related Information--}}
                                                                            @if($key==0 && (isset($question->cpv_option_value_type) && ($question->cpv_option_value_type !='image')))
                                                                                <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                                                    {{$question->cpv_question_title}}
                                                                                    : </label>
                                                                            @endif
                        
                        
                                                                            @if(isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='plain'))
                                                                                @if(isset($question->cpv_option_value_type) && ($question->cpv_option_value_type=='text'))
                                                                                    <div class="col-sm-9">
                                                                                        <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($office_address_answer_list[$answered_option_id]['con_question_answer'])?$office_address_answer_list[$answered_option_id]['con_question_answer']:''}}">
                                                                                    </div>
                                                                                @else
                                                                                    @if(($answered_option_id!=-1)&&isset($office_address_answer_list[$answered_option_id]['con_question_answer']))
                                                                                        <div class="card horizontal col s2">
                                                                                            <div class="card-image">
                                                                                                <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($office_address_answer_list[$answered_option_id]['con_question_answer'])?$office_address_answer_list[$answered_option_id]['con_question_answer']:''}}" alt="" >
                                                                                            </div>
                                                                                        </div>
                                                                                    @endif
                                                                                    <div class="file-field input-field col s10">
                                                                                        <div class="btn">
                                                                                        <span>{{$question->cpv_question_title}}<i class="material-icons">camera_alt</i></span>
                                                                                        <input type="file" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]">
                                                                                        </div>
                                                                                        <div class="file-path-wrapper">
                                                                                            <input class="file-path validate" type="text">
                                                                                        </div>
                                                                                    </div>
                                                                                @endif
                                                                            @elseif (isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='option'))
                                                                                <p>
                                                                                    <input type="radio"
                                                                                    name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                                                    value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($office_address_answer_list[$answered_option_id]['con_answers_option_id'])&&($office_address_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                    <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                </p>
                                                                            @else
                                                                                    <p>
                                                                                        <input type="checkbox"
                                                                                        name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($office_address_answer_list[$answered_option_id]['con_answers_option_id'])&&($office_address_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                    </p>
                                                                            @endif
                                                                        @endforeach
                                                                        </div>
                                                                    @endforeach
                        
                        
                                                                    <input type="submit" class="waves-effect waves-light btn" value="Save" />
                                                                </form>
                        
                                                            @endif
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="collapsible-header"><i class="material-icons">person_pin_circle</i>Reference Info</div>
                                                    <div class="collapsible-body">
                                                        @if(isset($office_contact_collection) && count($office_contact_collection)>0)
                                                            <form action="{{url('/mobile/attend/surveyer-'.$surveyer_id.'/list/'.$assing_info->id)}}" method="POST" enctype="multipart/form-data">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="con_answer_question_type" value="office_contact" />
                                                                    @foreach($office_contact_collection as $node => $question_set)
                                                                        <div class="form-group row">
                                                                            @foreach($question_set as $key => $question)
                        
                                                                                @php
                                                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'con_answers_option_id',$office_contact_collection);
                                                                                @endphp
                        
                                                                                {{--Question Related Information--}}
                                                                                @if($key==0 && (isset($question->cpv_option_value_type) && ($question->cpv_option_value_type !='image')))
                                                                                    <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                                                        {{$question->cpv_question_title}}
                                                                                        : </label>
                                                                                @endif
                        
                        
                                                                                @if(isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='plain'))
                                                                                    @if(isset($question->cpv_option_value_type) && ($question->cpv_option_value_type=='text'))
                                                                                        <div class="col-sm-9">
                                                                                            <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($office_contact_collection[$answered_option_id]['con_question_answer'])?$office_contact_collection[$answered_option_id]['con_question_answer']:''}}">
                                                                                        </div>
                                                                                    @else
                                                                                        @if(($answered_option_id!=-1)&&isset($office_contact_collection[$answered_option_id]['con_question_answer']))
                                                                                            <div class="card horizontal col s2">
                                                                                                <div class="card-image">
                                                                                                    <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($office_contact_collection[$answered_option_id]['con_question_answer'])?$office_contact_collection[$answered_option_id]['con_question_answer']:''}}" alt="" >
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif
                                                                                        <div class="file-field input-field col s10">
                                                                                            <div class="btn">
                                                                                            <span>{{$question->cpv_question_title}}</span>
                                                                                            <input type="file" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]">
                                                                                            </div>
                                                                                            <div class="file-path-wrapper">
                                                                                                <input class="file-path validate" type="text">
                                                                                            </div>
                                                                                        </div>
                                                                                    @endif
                                                                                @elseif (isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='option'))
                                                                                    <p>
                                                                                        <input type="radio"
                                                                                        name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                                                        value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($office_contact_collection[$answered_option_id]['con_answers_option_id'])&&($office_contact_collection[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                    </p>
                                                                                @else
                                                                                        <p>
                                                                                            <input type="checkbox"
                                                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                                                                value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($office_contact_collection[$answered_option_id]['con_answers_option_id'])&&($office_contact_collection[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                            <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                        </p>
                                                                                @endif
                                                                            @endforeach
                                                                        </div>
                                                                    @endforeach
                        
                        
                                                                    <input type="submit" class="waves-effect waves-light btn" value="Save" />
                                                                </form>
                        
                                                            @endif
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="collapsible-header"><i class="material-icons">streetview</i>Office Info</div>
                                                    <div class="collapsible-body">
                        
                                                        @if(isset($office_general_collection) && count($office_general_collection)>0)
                                                            <form action="{{url('/mobile/attend/surveyer-'.$surveyer_id.'/list/'.$assing_info->id)}}" method="POST" enctype="multipart/form-data">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="con_answer_question_type" value="office_general" />
                                                                    @foreach($office_general_collection as $node => $question_set)
                                                                        <div class="form-group row">
                                                                            @foreach($question_set as $key => $question)
                        
                                                                                @php
                                                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'con_answers_option_id',$residence_general_answer_list);
                                                                                @endphp
                        
                                                                                {{--Question Related Information--}}
                                                                                @if($key==0 && (isset($question->cpv_option_value_type) && ($question->cpv_option_value_type !='image')))
                                                                                    <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                                                        {{$question->cpv_question_title}}
                                                                                        : </label>
                                                                                @endif
                        
                        
                                                                                @if(isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='plain'))
                                                                                    @if(isset($question->cpv_option_value_type) && ($question->cpv_option_value_type=='text'))
                                                                                        <div class="col-sm-9">
                                                                                            <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_question_answer'])?$residence_general_answer_list[$answered_option_id]['con_question_answer']:''}}">
                                                                                        </div>
                                                                                    @else
                                                                                        @if(($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_question_answer']))
                                                                                            <div class="card horizontal col s2">
                                                                                                <div class="card-image">
                                                                                                    <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_question_answer'])?$residence_general_answer_list[$answered_option_id]['con_question_answer']:''}}" alt="" >
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif
                                                                                        <div class="file-field input-field col s10">
                                                                                            <div class="btn">
                                                                                            <span>{{$question->cpv_question_title}}</span>
                                                                                            <input type="file" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]">
                                                                                            </div>
                                                                                            <div class="file-path-wrapper">
                                                                                                <input class="file-path validate" type="text">
                                                                                            </div>
                                                                                        </div>
                                                                                    @endif
                                                                                @elseif (isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='option'))
                                                                                    <p>
                                                                                        <input type="radio"
                                                                                        name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                                                        value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_general_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                    </p>
                                                                                @else
                                                                                        <p>
                                                                                            <input type="checkbox"
                                                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                                                                value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['con_answers_option_id'])&&($residence_general_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                            <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                        </p>
                                                                                @endif
                                                                            @endforeach
                                                                        </div>
                                                                    @endforeach
                        
                        
                                                                    <input type="submit" class="waves-effect waves-light btn" value="Save" />
                                                                </form>
                        
                                                            @endif
                        
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="collapsible-header"><i class="material-icons">camera_roll</i>Office Photo</div>
                                                    <div class="collapsible-body">
                                                        @if(isset($office_photo_collection) && count($office_photo_collection)>0)
                                                                <form action="{{url('/mobile/attend/surveyer-'.$surveyer_id.'/list/'.$assing_info->id)}}" method="POST" enctype="multipart/form-data">
                                                                        {{ csrf_field() }}
                                                                        <input type="hidden" name="con_answer_question_type" value="residence_photo" />
                                                                        @foreach($office_photo_collection as $node => $question_set)
                                                                            <div class="form-group row gallery">
                                                                                @foreach($question_set as $key => $question)
                        
                                                                                @php
                                                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'con_answers_option_id',$office_photo_answer_list);
                                                                                @endphp
                        
                                                                                {{--Question Related Information--}}
                                                                                @if($key==0 && (isset($question->cpv_option_value_type) && ($question->cpv_option_value_type !='image')))
                                                                                    <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                                                        {{$question->cpv_question_title}}
                                                                                        : </label>
                                                                                @endif
                        
                        
                                                                                @if(isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='plain'))
                                                                                    @if(isset($question->cpv_option_value_type) && ($question->cpv_option_value_type=='text'))
                                                                                        <div class="col-sm-9">
                                                                                            <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" value="{{($answered_option_id!=-1)&&isset($office_photo_answer_list[$answered_option_id]['con_question_answer'])?$office_photo_answer_list[$answered_option_id]['con_question_answer']:''}}">
                                                                                        </div>
                                                                                    @else
                                                                                        <div class="card horizontal col s2">
                                                                                            <div class="card-image">
                                                                                                <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($office_photo_answer_list[$answered_option_id]['con_question_answer'])?$office_photo_answer_list[$answered_option_id]['con_question_answer']:''}}" alt="" >
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="file-field input-field col s10">
                                                                                            <div class="btn">
                                                                                            <i class="material-icons">camera_alt</i><span>{{$question->cpv_question_title}}</span>
                                                                                            <input type="file" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]">
                                                                                            </div>
                                                                                            <div class="file-path-wrapper">
                                                                                                <input class="file-path validate" type="text">
                                                                                            </div>
                                                                                        </div>
                                                                                    @endif
                                                                                @elseif (isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='option'))
                                                                                    <p>
                                                                                        <input type="radio"
                                                                                        name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                                                        value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($office_photo_answer_list[$answered_option_id]['con_answers_option_id'])&&($office_photo_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                    </p>
                                                                                @else
                                                                                    <p>
                                                                                        <input type="checkbox"
                                                                                        name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($office_photo_answer_list[$answered_option_id]['con_answers_option_id'])&&($office_photo_answer_list[$answered_option_id]['con_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                                                    </p>
                                                                                @endif
                                                                            @endforeach
                                                                            </div>
                                                                        @endforeach
                        
                        
                                                                        <input type="submit" class="waves-effect waves-light btn" value="Upload" />
                                                                    </form>
                        
                                                                @endif
                        
                                                    </div>
                                                </li>
                                            </ul>
                                            @endif
                        
                                        </div>
                        
                                      </div>
                                </div>
                            </div>

                            <!-- add request end -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-default">
                                Close
                            </button>
                        </div>
                    </div>

                    <div id="consumer" class="modal fade" tabindex="-1" data-replace="true" style="display: none; padding:25px;">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                                &times;
                            </button>
                            <h4 class="modal-title">Consumer Data</h4>
                        </div>
                        <div class="modal-body">
                            @php
                                $consumer = \App\CpvQuestionAnswerConsumer::where('con_answers_request_id', $item->id)->first();
                            @endphp
                            @if (isset($cosumer))
                                <form>
                                    {{ csrf_field() }}
                                    <div class="form-group row">
                                        <label class="col-form-label">Ans's Question Title</label>
                                        <input type="text" class="form-control" name="cpv_applicant_name" value="{{ $consumer->con_answer_question_title }}" placeholder="Name"  readonly>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-form-label">Ans's Question Type</label>
                                        <input type="text" class="form-control" value="{{ $consumer->cpv_answer_question_type }}"  readonly>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-form-label">Ans's Option Type</label>
                                        <input type="text" class="form-control" value="{{ $consumer->cpv_answer_option_type }}"  readonly>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label">Ans's Option Name</label>
                                        <input type="text" class="form-control" value="{{ $consumer->cpv_answer_option_name }}"  readonly>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label">Question Ans'</label>
                                        <input type="text" class="form-control" value="{{ $consumer->cpv_question_answer }}" readonly>
                                    </div>

                                    <h4>Applicant Residence</h4>
                                    <hr>

                                    @if(isset($customer_residence_collection) && count($customer_residence_collection)>0)

                                        @foreach($customer_residence_collection as $node => $question_set)
                                            <div class="form-group row">
                                                @foreach($question_set as $key => $question)

                                                    {{--Question Related Information--}}
                                                    @if($key==0)
                                                        <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                            {{$question->cpv_question_title}}
                                                            : </label>
                                                    @endif


                                                    @if(isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='plain'))

                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" >
                                                        </div>
                                                    @elseif (isset($question->cpv_question_option_type) && ($question->cpv_question_option_type=='option'))
                                                        <label class="radio-inline">
                                                            <input type="radio" class="green"
                                                                name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                                value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" >
                                                            {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}

                                                        </label>
                                                        @else
                                                            <label class="radio-inline">
                                                                <input type="checkbox" class="green"
                                                                name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                                    value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" >
                                                                {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}

                                                            </label>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endforeach

                                    @endif
                                    <br>
                                    <h4>Applicant Office</h4>
                                    <hr>
                                    @if(isset($customer_office_collection) && count($customer_office_collection)>0)

                                        @foreach($customer_office_collection as $node => $question_set)
                                            <div class="form-group row">
                                                @foreach($question_set as $key => $question)

                                                    {{--Question Related Information--}}
                                                    @if($key==0)
                                                        <label for="form-field-{{$key}}" class="col-sm-3 col-form-label">
                                                            {{$question->cpv_question_title}}
                                                            : </label>
                                                    @endif


                                                    @if(isset($question->cpv_question_option) && ($question->cpv_question_option=='plain'))

                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]" >
                                                        </div>
                                                    @else

                                                    @endif
                                                @endforeach
                                            </div>
                                        @endforeach

                                    @endif
                                </form>
                            @else
                                <h2>No data available</h2>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-default">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end: TABLE WITH IMAGES PANEL -->
        </div>
    </div>
@endsection