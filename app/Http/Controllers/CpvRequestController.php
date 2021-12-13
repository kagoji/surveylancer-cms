<?php

namespace App\Http\Controllers;

use App\CpvQuestion;
use App\CpvQuestionAnswerConsumer;
use App\CpvQuestionAnswerProvider;
use App\CpvRequest;
use App\System;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CpvRequestController extends Controller
{
    
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $desc = $request->route()->getAction();
        $this->page_desc = isset($desc['desc']) ? $desc['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    public function getAllRequest()
    {
        $data['all_requests'] = CpvRequest::orderBy('id', 'asc')->paginate(20);
        $data['all_requests']->setPath(url('/cpv/request/list'));
        $pagination = $data['all_requests']->render();
        $data['pagination'] = $pagination;
        $data['perPage'] = $pagination = $data['all_requests']->perPage();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;

        return view('pages.cpv-request.list', $data);
    }

    public function getConsumerAns($request_id)
    {
        try {

            $cpv_request = CpvRequest::where('id',$request_id)->first();
            
            $all_question = CpvQuestion::where('qstn_bank_id',$cpv_request->cpv_customer_bank_id)->where('cpv_question_status',1)
                            ->whereIN('cpv_question_for',['consumer','both'])
                            ->join('cpv_question_options','cpv_questions.id','=','cpv_question_options.cpv_question_id')
                            ->select('cpv_questions.*','cpv_questions.id as question_id ','cpv_question_options.*','cpv_question_options.id as question_option_id')
                            ->get();
            $question_collection = collect($all_question)->groupBy('cpv_question_type');

           

            if(isset($question_collection['residence_address'])){
                $data['residence_address_collection'] = collect($question_collection['residence_address'])->groupBy('cpv_question_id');
                
                $data['residence_address_answer_list'] = CpvQuestionAnswerConsumer::where('con_answers_request_id', $cpv_request->id)
                ->where('con_answer_question_type', 'residence_address')
                ->get()->toArray();

                $collect = collect($data['residence_address_answer_list']);
                $collect->map(function($item){
                    Session::put('residence_address_type', $item['con_answer_question_type']);
                });

            }

            if(isset($question_collection['residence_general'])){
                $data['residence_general_collection'] = collect($question_collection['residence_general'])->groupBy('cpv_question_id');
                
                $data['residence_general_answer_list'] = CpvQuestionAnswerConsumer::where('con_answers_request_id', $cpv_request->id)
                ->where('con_answer_question_type', 'residence_general')
                ->get()->toArray();

                $collect = collect($data['residence_general_answer_list']);
                $collect->map(function($item){
                    Session::put('residence_general_type', $item['con_answer_question_type']);
                });

            }

            if(isset($question_collection['residence_photo'])){
                $data['residence_photo_collection'] = collect($question_collection['residence_photo'])->groupBy('cpv_question_id');
                
                $data['residence_photo_answer_list'] = CpvQuestionAnswerConsumer::where('con_answers_request_id', $cpv_request->id)
                ->where('con_answer_question_type', 'residence_photo')
                ->get()->toArray();

                $collect = collect($data['residence_photo_answer_list']);
                $collect->map(function($item){
                    Session::put('residence_photo_type', $item['con_answer_question_type']);
                });

            }

            if(isset($question_collection['residence_contact'])){
                $data['residence_contact_collection'] = collect($question_collection['residence_contact'])->groupBy('cpv_question_id');
                
                $data['residence_contact_answer_list'] = CpvQuestionAnswerConsumer::where('con_answers_request_id', $cpv_request->id)
                ->where('con_answer_question_type', 'residence_contact')
                ->get()->toArray();

                $collect = collect($data['residence_contact_answer_list']);
                $collect->map(function($item){
                    Session::put('residence_contact_type', $item['con_answer_question_type']);
                });

            }

            if(isset($question_collection['general_address'])){
                $data['general_address_collection'] = collect($question_collection['general_address'])->groupBy('cpv_question_id');
                
                $data['general_address_answer_list'] = CpvQuestionAnswerConsumer::where('con_answers_request_id', $cpv_request->id)
                ->where('con_answer_question_type', 'general_address')
                ->get()->toArray();

                $collect = collect($data['general_address_answer_list']);
                $collect->map(function($item){
                    Session::put('general_address_type', $item['con_answer_question_type']);
                });

            }

            if(isset($question_collection['office_general'])){
                $data['office_general_collection'] = collect($question_collection['office_general'])->groupBy('cpv_question_id');
                
                $data['office_general_answer_list'] = CpvQuestionAnswerConsumer::where('con_answers_request_id', $cpv_request->id)
                ->where('con_answer_question_type', 'office_general')
                ->get()->toArray();


                $collect = collect($data['office_general_answer_list']);
                $collect->map(function($item){
                    Session::put('office_general_type', $item['con_answer_question_type']);
                });

            }

            if(isset($question_collection['general_photo'])){
                $data['general_photo_collection'] = collect($question_collection['general_photo'])->groupBy('cpv_question_id');
                
                $data['general_photo_answer_list'] = CpvQuestionAnswerConsumer::where('con_answers_request_id', $cpv_request->id)
                ->where('con_answer_question_type', 'general_photo')
                ->get()->toArray();

                $collect = collect($data['general_photo_answer_list']);
                $collect->map(function($item){
                    Session::put('general_photo_type', $item['con_answer_question_type']);
                });

            }

            if(isset($question_collection['general_contact'])){
                $data['general_contact_collection'] = collect($question_collection['general_contact'])->groupBy('cpv_question_id');
                
                $data['general_contact_answer_list'] = CpvQuestionAnswerConsumer::where('con_answers_request_id', $cpv_request->id)
                ->where('con_answer_question_type', 'general_contact')
                ->get()->toArray();

                $collect = collect($data['general_contact_answer_list']);
                $collect->map(function($item){
                    Session::put('general_contact_type', $item['con_answer_question_type']);
                });

            }
            
            $data['page_title'] = $this->page_title;
            return view('pages.cpv-request.ans', $data);

        } catch (\Exception $e) {
            dd($e);
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }
    }

    public function getProviderAns($request_id)
    {
        try {
            $cpv_request = CpvRequest::where('id',$request_id)->first();

            $all_question = CpvQuestion::where('qstn_bank_id',$cpv_request->cpv_customer_bank_id)->where('cpv_question_status',1)
                            ->whereIN('cpv_question_for',['provider'])
                            ->join('cpv_question_options','cpv_questions.id','=','cpv_question_options.cpv_question_id')
                            ->select('cpv_questions.*','cpv_questions.id as question_id ','cpv_question_options.*','cpv_question_options.id as question_option_id')
                            ->get();

            $question_collection = collect($all_question)->groupBy('cpv_question_type');


            if(isset($question_collection['residence_address'])){
                $data['residence_address_collection'] = collect($question_collection['residence_address'])->groupBy('cpv_question_id');
                
                $data['residence_address_answer_list'] = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $cpv_request->id)
                ->where('cpv_answer_question_type', 'residence_address')
                ->get()->toArray();

                $collect = collect($data['residence_address_answer_list']);
                $collect->map(function($item){
                    Session::put('residence_address_type', $item['cpv_answer_question_type']);
                });

            }

            if(isset($question_collection['residence_general'])){
                $data['residence_general_collection'] = collect($question_collection['residence_general'])->groupBy('cpv_question_id');
                
                $data['residence_general_answer_list'] = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $cpv_request->id)
                ->where('cpv_answer_question_type', 'residence_general')
                ->get()->toArray();

                $collect = collect($data['residence_general_answer_list']);
                $collect->map(function($item){
                    Session::put('residence_general_type', $item['cpv_answer_question_type']);
                });

            }

            if(isset($question_collection['residence_photo'])){
                $data['residence_photo_collection'] = collect($question_collection['residence_photo'])->groupBy('cpv_question_id');
                
                $data['residence_photo_answer_list'] = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $cpv_request->id)
                ->where('cpv_answer_question_type', 'residence_photo')
                ->get()->toArray();

                $collect = collect($data['residence_photo_answer_list']);
                $collect->map(function($item){
                    Session::put('residence_photo_type', $item['cpv_answer_question_type']);
                });

            }

            if(isset($question_collection['residence_contact'])){
                $data['residence_contact_collection'] = collect($question_collection['residence_contact'])->groupBy('cpv_question_id');
                
                $data['residence_contact_answer_list'] = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $cpv_request->id)
                ->where('cpv_answer_question_type', 'residence_contact')
                ->get()->toArray();

                $collect = collect($data['residence_contact_answer_list']);
                $collect->map(function($item){
                    Session::put('residence_contact_type', $item['cpv_answer_question_type']);
                });

            }

            if(isset($question_collection['general_address'])){
                $data['general_address_collection'] = collect($question_collection['general_address'])->groupBy('cpv_question_id');
                
                $data['general_address_answer_list'] = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $cpv_request->id)
                ->where('cpv_answer_question_type', 'general_address')
                ->get()->toArray();

                $collect = collect($data['general_address_answer_list']);
                $collect->map(function($item){
                    Session::put('general_address_type', $item['cpv_answer_question_type']);
                });

            }

            if(isset($question_collection['office_general'])){
                $data['office_general_collection'] = collect($question_collection['office_general'])->groupBy('cpv_question_id');
                
                $data['office_general_answer_list'] = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $cpv_request->id)
                ->where('cpv_answer_question_type', 'office_general')
                ->get()->toArray();


                $collect = collect($data['office_general_answer_list']);
                $collect->map(function($item){
                    Session::put('office_general_type', $item['cpv_answer_question_type']);
                });

            }

            if(isset($question_collection['general_photo'])){
                $data['general_photo_collection'] = collect($question_collection['general_photo'])->groupBy('cpv_question_id');
                
                $data['general_photo_answer_list'] = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $cpv_request->id)
                ->where('cpv_answer_question_type', 'general_photo')
                ->get()->toArray();

                $collect = collect($data['general_photo_answer_list']);
                $collect->map(function($item){
                    Session::put('general_photo_type', $item['cpv_answer_question_type']);
                });

            }

            if(isset($question_collection['general_contact'])){
                $data['general_contact_collection'] = collect($question_collection['general_contact'])->groupBy('cpv_question_id');
                
                $data['general_contact_answer_list'] = CpvQuestionAnswerConsumer::where('cpv_answers_request_id', $cpv_request->id)
                ->where('cpv_answer_question_type', 'general_contact')
                ->get()->toArray();

                $collect = collect($data['general_contact_answer_list']);
                $collect->map(function($item){
                    Session::put('general_contact_type', $item['cpv_answer_question_type']);
                });

            }
            
            
            $data['page_title'] = $this->page_title;
            
            return view('pages.cpv-request.provider-ans', $data);

        } catch (\Exception $e) {
            dd($e);
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }
    }
}
