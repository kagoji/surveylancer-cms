@extends('layout.master')
@push('style')
    <style>
        .tab-content.cutom-design {
            box-shadow: 0px 10px 50px 10px rgb(206 206 206 / 50%);
            padding: 50px;
            border-radius: 15px;
        }

        .historyInfoContent .tab-content {
            box-shadow: 0px 10px 50px 10px rgba(206, 206, 206, 0.5);
            background-color: #fff;
            border-radius: 15px;
            padding: 50px;
        }

        .mb-1{
            margin-bottom: 10px;
        }

        .imgBox img {
            border-radius: 5px;
        }
        
        label.form-label {
            font-size: 15px;
            color: #000;
            margin-bottom: 10px;
        }
    </style>
@endpush

@section('content')

    @if(Session::has('message'))
        <div class="card">
            <div class="card-content" style="padding: 20px 10px">
                {{ Session::get('message') }}
            </div>
        </div>
    @endif

    @if(Session::has('success'))
        <div class="card">
            <div class="card-content" style="padding: 20px 10px">

                {{ Session::get('success') }}
            </div>
        </div>
    @endif

    @if(Session::has('errormessage'))
        <div class="card">
            <div class="card-content" style="padding: 20px 10px">

                {{ Session::get('errormessage') }}
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            @if (isset($all_question) && count($all_question) > 0)
                <div class="historyInfoContent">
                    <div id="pills-tabContent" class="tab-content">
                        <form action="#">
                            @if (\Session::get('residence_address_type') == 'residence_address')
                                @if (isset($residence_address_collection) && count($residence_address_collection) > 0)
                                    <h4>
                                        @php
                                            $title = \Session::get('residence_address_type');
                                            $titleArr = explode("_", $title);
                                            $implode = ucfirst(implode(" ", $titleArr));
                                            echo $implode;
                                        @endphp
                                    </h4>
                                    <hr>
                                    <div class="form-group row">
                                        @foreach ($residence_address_collection as $node => $all_question)
                                            @foreach($all_question as $key => $question)

                                                @php
                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'cpv_answers_option_id',$residence_address_answer_list);
                                                    if($answered_option_id != -1){
                                                        $ans_option_type = $residence_address_answer_list[$answered_option_id]['cpv_answer_option_type'];
                                                    }
                                                @endphp

                                                @if($answered_option_id != -1)
                                                    @if($question->question_option_id == $residence_address_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                    <div class="col-sm-12 mb-1">
                                                        <label class="form-label">{{$question->cpv_question_title}}</label>
                                                    </div>
                                                    @endif
                                                @endif
                    
                                                @if(isset($ans_option_type) && ($ans_option_type == 'text'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{($answered_option_id!=-1)&&isset($residence_address_answer_list[$answered_option_id]['cpv_question_answer'])?$residence_address_answer_list[$answered_option_id]['cpv_question_answer']:''}}" readonly>
                                                            
                                                    </div>
                                                @elseif(isset($ans_option_type) &&( $ans_option_type == 'image'))
                                                    <div class="col-sm-12 mb-1">
                                                        <div class="imgBox">
                                                            <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($residence_address_answer_list[$answered_option_id]['cpv_question_answer'])?$residence_address_answer_list[$answered_option_id]['cpv_question_answer']:''}}" alt="" >
                                                        </div>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'radio'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="radio"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" 
                                                        {{($answered_option_id!=-1) 
                                                        && isset($residence_address_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                        &&($residence_address_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                        <label for="{{$question->question_option_id}}">
                                                            {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}
                                                        </label>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'checkbox'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="checkbox"
                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_address_answer_list[$answered_option_id]['cpv_answers_option_id'])&&($residence_address_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}} readonly>
                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                @endif
                            @endif

                            @if (\Session::get('residence_general_type') == 'residence_general')
                                @if (isset($residence_general_collection) && count($residence_general_collection) > 0)
                                    <h4>
                                        @php
                                            $title = \Session::get('residence_general_type');
                                            $titleArr = explode("_", $title);
                                            $implode = ucfirst(implode(" ", $titleArr));
                                            echo $implode;
                                        @endphp
                                    </h4>
                                    <hr>
                                    <div class="form-group row">
                                        @foreach ($residence_general_collection as $node => $all_question)
                                            @foreach($all_question as $key => $question)

                                                @php
                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'cpv_answers_option_id',$residence_general_answer_list);
                                                    if($answered_option_id != -1){
                                                        $ans_option_type = $residence_general_answer_list[$answered_option_id]['cpv_answer_option_type'];
                                                    }
                                                @endphp

                                                @if($answered_option_id != -1)
                                                    @if($question->question_option_id == $residence_general_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                    <div class="col-sm-12 mb-1">
                                                        <label class="form-label">{{$question->cpv_question_title}}</label>
                                                    </div>
                                                    @endif
                                                @endif
                    
                                                @if(isset($ans_option_type) && ($ans_option_type == 'text'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['cpv_question_answer'])?$residence_general_answer_list[$answered_option_id]['cpv_question_answer']:''}}" readonly>
                                                    </div>
                                                @elseif(isset($ans_option_type) &&( $ans_option_type == 'image'))
                                                    <div class="col-sm-12 mb-1">
                                                        <div class="imgBox">
                                                            <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['cpv_question_answer'])?$residence_general_answer_list[$answered_option_id]['cpv_question_answer']:''}}" alt="" >
                                                        </div>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'radio'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="radio"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" 
                                                        {{($answered_option_id!=-1) 
                                                        && isset($residence_general_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                        &&($residence_general_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                        <label for="{{$question->question_option_id}}">
                                                            {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}
                                                        </label>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'checkbox'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="checkbox"
                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_general_answer_list[$answered_option_id]['cpv_answers_option_id'])&&($residence_general_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}} readonly>
                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                @endif
                            @endif

                            @if (\Session::get('residence_photo_type') == 'residence_photo')
                                @if (isset($residence_photo_collection) && count($residence_photo_collection) > 0)
                                    <h4>
                                        @php
                                            $title = \Session::get('residence_photo_type');
                                            $titleArr = explode("_", $title);
                                            $implode = ucfirst(implode(" ", $titleArr));
                                            echo $implode;
                                        @endphp
                                    </h4>
                                    <hr>
                                    <div class="form-group row">
                                        @foreach ($residence_photo_collection as $node => $all_question)
                                            @foreach($all_question as $key => $question)

                                                @php
                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'cpv_answers_option_id',$residence_photo_answer_list);
                                                    if($answered_option_id != -1){
                                                        $ans_option_type = $residence_photo_answer_list[$answered_option_id]['cpv_answer_option_type'];
                                                    }
                                                @endphp

                                                @if($answered_option_id != -1)
                                                    @if($question->question_option_id == $residence_photo_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                    <div class="col-sm-12 mb-1">
                                                        <label class="form-label">{{$question->cpv_question_title}}</label>
                                                    </div>
                                                    @endif
                                                @endif
                    
                                                @if(isset($ans_option_type) && ($ans_option_type == 'text'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{($answered_option_id!=-1)&&isset($residence_photo_answer_list[$answered_option_id]['cpv_question_answer'])?$residence_photo_answer_list[$answered_option_id]['cpv_question_answer']:''}}" readonly>
                                                    </div>
                                                @elseif(isset($ans_option_type) &&( $ans_option_type == 'image'))
                                                    <div class="col-sm-12 mb-1">
                                                        <div class="imgBox">
                                                            <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($residence_photo_answer_list[$answered_option_id]['cpv_question_answer'])?$residence_photo_answer_list[$answered_option_id]['cpv_question_answer']:''}}" alt="" >
                                                        </div>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'radio'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="radio"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" 
                                                        {{($answered_option_id!=-1) 
                                                        && isset($residence_photo_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                        &&($residence_photo_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                        <label for="{{$question->question_option_id}}">
                                                            {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}
                                                        </label>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'checkbox'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="checkbox"
                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_photo_answer_list[$answered_option_id]['cpv_answers_option_id'])&&($residence_photo_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}} readonly>
                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                @endif
                            @endif

                            @if (\Session::get('residence_contact_type') == 'residence_contact')
                                @if (isset($residence_contact_collection) && count($residence_contact_collection) > 0)
                                    <h4>
                                        @php
                                            $title = \Session::get('residence_contact_type');
                                            $titleArr = explode("_", $title);
                                            $implode = ucfirst(implode(" ", $titleArr));
                                            echo $implode;
                                        @endphp
                                    </h4>
                                    <hr>
                                    <div class="form-group row">
                                        @foreach ($residence_contact_collection as $node => $all_question)
                                            @foreach($all_question as $key => $question)

                                                @php
                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'cpv_answers_option_id',$residence_contact_answer_list);
                                                    if($answered_option_id != -1){
                                                        $ans_option_type = $residence_contact_answer_list[$answered_option_id]['cpv_answer_option_type'];
                                                    }
                                                @endphp

                                                @if($answered_option_id != -1)
                                                    @if($question->question_option_id == $residence_contact_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                    <div class="col-sm-12 mb-1">
                                                        <label class="form-label">{{$question->cpv_question_title}}</label>
                                                    </div>
                                                    @endif
                                                @endif
                    
                                                @if(isset($ans_option_type) && ($ans_option_type == 'text'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{($answered_option_id!=-1)&&isset($residence_contact_answer_list[$answered_option_id]['cpv_question_answer'])?$residence_contact_answer_list[$answered_option_id]['cpv_question_answer']:''}}" readonly>
                                                    </div>
                                                @elseif(isset($ans_option_type) &&( $ans_option_type == 'image'))
                                                    <div class="col-sm-12 mb-1">
                                                        <div class="imgBox">
                                                            <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($residence_contact_answer_list[$answered_option_id]['cpv_question_answer'])?$residence_contact_answer_list[$answered_option_id]['cpv_question_answer']:''}}" alt="" >
                                                        </div>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'radio'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="radio"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" 
                                                        {{($answered_option_id!=-1) 
                                                        && isset($residence_contact_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                        &&($residence_contact_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                        <label for="{{$question->question_option_id}}">
                                                            {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}
                                                        </label>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'checkbox'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="checkbox"
                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($residence_contact_answer_list[$answered_option_id]['cpv_answers_option_id'])&&($residence_contact_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}} readonly>
                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                @endif
                            @endif

                            @if (\Session::get('office_address_type') == 'office_address')
                                @if (isset($ofiice_address_collection) && count($ofiice_address_collection) > 0)
                                    <h4>
                                        @php
                                            $title = \Session::get('office_address_type');
                                            $titleArr = explode("_", $title);
                                            $implode = ucfirst(implode(" ", $titleArr));
                                            echo $implode;
                                        @endphp
                                    </h4>
                                    <hr>
                                    <div class="form-group row">
                                        @foreach ($ofiice_address_collection as $node => $all_question)
                                            @foreach($all_question as $key => $question)

                                                @php
                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'cpv_answers_option_id',$office_address_answer_list);
                                                    if($answered_option_id != -1){
                                                        $ans_option_type = $office_address_answer_list[$answered_option_id]['cpv_answer_option_type'];
                                                    }
                                                @endphp

                                                @if($answered_option_id != -1)
                                                    @if($question->question_option_id == $office_address_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                    <div class="col-sm-12 mb-1">
                                                        <label class="form-label">{{$question->cpv_question_title}}</label>
                                                    </div>
                                                    @endif
                                                @endif
                    
                                                @if(isset($ans_option_type) && ($ans_option_type == 'text'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{($answered_option_id!=-1)&&isset($office_address_answer_list[$answered_option_id]['cpv_question_answer'])?$office_address_answer_list[$answered_option_id]['cpv_question_answer']:''}}" readonly>
                                                    </div>
                                                @elseif(isset($ans_option_type) &&( $ans_option_type == 'image'))
                                                    <div class="col-sm-12 mb-1">
                                                        <div class="imgBox">
                                                            <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($office_address_answer_list[$answered_option_id]['cpv_question_answer'])?$office_address_answer_list[$answered_option_id]['cpv_question_answer']:''}}" alt="" >
                                                        </div>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'radio'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="radio"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" 
                                                        {{($answered_option_id!=-1) 
                                                        && isset($office_address_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                        &&($office_address_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                        <label for="{{$question->question_option_id}}">
                                                            {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}
                                                        </label>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'checkbox'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="checkbox"
                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($office_address_answer_list[$answered_option_id]['cpv_answers_option_id'])&&($office_address_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}} readonly>
                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                            
                            @if (\Session::get('office_general_type') == 'office_general')
                                @if (isset($office_general_collection) && count($office_general_collection) > 0)
                                    <h3>
                                        @php
                                            $title = \Session::get('office_general_type');
                                            $titleArr = explode("_", $title);
                                            $implode = ucfirst(implode(" ", $titleArr));
                                            echo $implode;
                                        @endphp
                                    </h3>
                                    <hr>
                                    <div class="form-group row">
                                        @foreach ($office_general_collection as $node => $all_question)
                                            @foreach($all_question as $key => $question)

                                                @php
                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'cpv_answers_option_id',$office_general_answer_list);
                                                    if($answered_option_id != -1){
                                                        $ans_option_type = $office_general_answer_list[$answered_option_id]['cpv_answer_option_type'];
                                                    }
                                                @endphp

                                                @if($answered_option_id != -1)
                                                    @if($question->question_option_id == $office_general_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                        <div class="col-sm-12 mb-1">
                                                            <label class="form-label">{{$question->cpv_question_title}}</label>
                                                        </div>
                                                    @endif
                                                @endif
                    
                                                @if(isset($ans_option_type) && ($ans_option_type == 'text'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{($answered_option_id!=-1)&&isset($office_general_answer_list[$answered_option_id]['cpv_question_answer'])?$office_general_answer_list[$answered_option_id]['cpv_question_answer']:''}}" readonly>
                                                    </div>
                                                @elseif(isset($ans_option_type) &&( $ans_option_type == 'image'))
                                                    <div class="col-sm-12 mb-1">
                                                        <div class="imgBox">
                                                            <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($office_general_answer_list[$answered_option_id]['cpv_question_answer'])?$office_general_answer_list[$answered_option_id]['cpv_question_answer']:''}}" alt="" >
                                                        </div>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'radio'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="radio"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" 
                                                        {{($answered_option_id!=-1) 
                                                        && isset($office_general_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                        &&($office_general_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                        <label for="{{$question->question_option_id}}">
                                                            {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}
                                                        </label>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'checkbox'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="checkbox"
                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($office_general_answer_list[$answered_option_id]['cpv_answers_option_id'])&&($office_general_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}} readonly>
                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                @endif
                            @endif

                            @if (\Session::get('general_photo_type') == 'office_photo')
                                @if (isset($general_photo_collection) && count($general_photo_collection) > 0)
                                    <h4>
                                        @php
                                            $title = \Session::get('general_photo_type');
                                            $titleArr = explode("_", $title);
                                            $implode = ucfirst(implode(" ", $titleArr));
                                            echo $implode;
                                        @endphp
                                    </h4>
                                    <hr>
                                    <div class="form-group row">
                                        @foreach ($general_photo_collection as $node => $all_question)
                                            @foreach($all_question as $key => $question)

                                                @php
                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'cpv_answers_option_id',$general_photo_answer_list);
                                                    if($answered_option_id != -1){
                                                        $ans_option_type = $general_photo_answer_list[$answered_option_id]['cpv_answer_option_type'];
                                                    }
                                                @endphp

                                                @if($answered_option_id != -1)
                                                    @if($question->question_option_id == $general_photo_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                    <div class="col-sm-12 mb-1">
                                                        <label class="form-label">{{$question->cpv_question_title}}</label>
                                                    </div>
                                                    @endif
                                                @endif
                    
                                                @if(isset($ans_option_type) && ($ans_option_type == 'text'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{($answered_option_id!=-1)&&isset($general_photo_answer_list[$answered_option_id]['cpv_question_answer'])?$general_photo_answer_list[$answered_option_id]['cpv_question_answer']:''}}" readonly>
                                                    </div>
                                                @elseif(isset($ans_option_type) &&( $ans_option_type == 'image'))
                                                    <div class="col-sm-12 mb-1">
                                                        <div class="imgBox">
                                                            <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($general_photo_answer_list[$answered_option_id]['cpv_question_answer'])?$general_photo_answer_list[$answered_option_id]['cpv_question_answer']:''}}" alt="" >
                                                        </div>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'radio'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="radio"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" 
                                                        {{($answered_option_id!=-1) 
                                                        && isset($general_photo_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                        &&($general_photo_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                        <label for="{{$question->question_option_id}}">
                                                            {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}
                                                        </label>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'checkbox'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="checkbox"
                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($general_photo_answer_list[$answered_option_id]['cpv_answers_option_id'])&&($general_photo_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}} readonly>
                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                @endif
                            @endif

                            @if (\Session::get('general_contact_type') == 'office_contact')
                                @if (isset($general_contact_collection) && count($general_contact_collection) > 0)
                                    <h4>
                                        @php
                                            $title = \Session::get('general_contact_type');
                                            $titleArr = explode("_", $title);
                                            $implode = ucfirst(implode(" ", $titleArr));
                                            echo $implode;
                                        @endphp
                                    </h4>
                                    <hr>
                                    <div class="form-group row">
                                        @foreach ($general_contact_collection as $node => $all_question)
                                            @foreach($all_question as $key => $question)

                                                @php
                                                    $answered_option_id = \App\System::MultiArraySerach($question->question_option_id,'cpv_answers_option_id',$general_contact_answer_list);
                                                    if($answered_option_id != -1){
                                                        $ans_option_type = $general_contact_answer_list[$answered_option_id]['cpv_answer_option_type'];
                                                    }
                                                @endphp

                                                @if($answered_option_id != -1)
                                                    @if($question->question_option_id == $general_contact_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                    <div class="col-sm-12 mb-1">
                                                        <label class="form-label">{{$question->cpv_question_title}}</label>
                                                    </div>
                                                    @endif
                                                @endif
                    
                                                @if(isset($ans_option_type) && ($ans_option_type == 'text'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{($answered_option_id!=-1)&&isset($general_contact_answer_list[$answered_option_id]['cpv_question_answer'])?$general_contact_answer_list[$answered_option_id]['cpv_question_answer']:''}}" readonly>
                                                    </div>
                                                @elseif(isset($ans_option_type) &&( $ans_option_type == 'image'))
                                                    <div class="col-sm-12 mb-1">
                                                        <div class="imgBox">
                                                            <img width="120" height="120" src="{{($answered_option_id!=-1)&&isset($general_contact_answer_list[$answered_option_id]['cpv_question_answer'])?$general_contact_answer_list[$answered_option_id]['cpv_question_answer']:''}}" alt="" >
                                                        </div>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'radio'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="radio"
                                                            name="cpv_question_answer_with_option_{{$question->cpv_question_id}}"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}_{{$question->question_option_id}}" id="{{$question->question_option_id}}" 
                                                        {{($answered_option_id!=-1) 
                                                        && isset($general_contact_answer_list[$answered_option_id]['cpv_answers_option_id'])
                                                        &&($general_contact_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}}>
                                                        <label for="{{$question->question_option_id}}">
                                                            {{isset($question->cpv_question_option)?$question->cpv_question_option:''}}
                                                        </label>
                                                    </div>
                                                @elseif(isset($ans_option_type) && ($ans_option_type == 'checkbox'))
                                                    <div class="col-sm-12 mb-1">
                                                        <input type="checkbox"
                                                            name="cpv_question_answer[{{$question->cpv_question_id}}][{{$question->question_option_id}}]"
                                                            value="{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}" id="{{$question->question_option_id}}" {{($answered_option_id!=-1)&&isset($general_contact_answer_list[$answered_option_id]['cpv_answers_option_id'])&&($general_contact_answer_list[$answered_option_id]['cpv_answers_option_id']==$question->question_option_id)?'checked':''}} readonly>
                                                        <label for="{{$question->question_option_id}}">{{isset($question->cpv_question_option)?$question->cpv_question_option:''}}</label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                        </form>
                    </div>
                </div>
            @else 
                <div class="historyInfoContent">
                    <div id="pills-tabContent" class="tab-content">
                        <h4>No data available!</h4>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection


