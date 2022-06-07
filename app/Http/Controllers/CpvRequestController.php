<?php

namespace App\Http\Controllers;

use App\CpvAppToken;
use App\CpvQuestion;
use App\CpvQuestionAnswerConsumer;
use App\CpvQuestionAnswerProvider;
use App\CpvRequest;
use App\Jobs\OfficeRequestAssignJob;
use App\Jobs\OldOfficeRequestAssignJob;
use App\Jobs\OldRquestProcessJob;
use App\Jobs\RequestAssignJob;
use App\Notifications\RequestNotify;
use App\OfficeRequestProcess;
use App\OfficeRequestProcessInfo;
use App\RequestProcess;
use App\RequestProcessInfo;
use App\Surveyer;
use App\System;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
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
       
        $data['all_requests'] = CpvRequest::orderBy('id', 'asc')
            ->where('cpv_request_live_status', '0')
            ->whereIn('cpv_request_status', ['requested',])->paginate(20);
        $data['all_alligend_rquests'] = CpvRequest::orderBy('id', 'asc')->whereIn('cpv_request_status', ['processed', 'accepted', 'completed'])->paginate(20);
        $data['all_requests']->setPath(url('/cpv/request/list'));
        $pagination = $data['all_requests']->render();
        $data['pagination'] = $pagination;
        $data['perPage'] = $pagination = $data['all_requests']->perPage();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;

        #Request surveyers list
        if(isset($_REQUEST['request_id'])){
            $request_id = $_REQUEST['request_id'];
            


            $district = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $request_id)
                    ->whereIn('cpv_answer_question_type',['residence_address'])
                    ->where('cpv_answer_option_type','text')
                    ->where('cpv_answer_question_title', 'District')
                    ->pluck('cpv_question_answer')->first();

            $residence_postal_code = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $request_id)
                    ->where('cpv_answer_question_type',['residence_address'])
                    ->where('cpv_answer_option_type','text')
                    ->where('cpv_answer_question_title', 'Postal Code')
                    ->pluck('cpv_question_answer')->first();
            

            #Office address
            $officeAddress = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $request_id)
                    ->whereIn('cpv_answer_question_type',['office_address'])
                    ->where('cpv_answer_option_type','text')
                    ->where('cpv_answer_question_title', 'District')
                    ->pluck('cpv_question_answer')->first();

            $office_postal_code = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $request_id)
                    ->where('cpv_answer_question_type',['office_address'])
                    ->where('cpv_answer_option_type','text')
                    ->where('cpv_answer_question_title', 'Postal Code')
                    ->pluck('cpv_question_answer')->first();
            
            $authorizedSurveyer = CpvAppToken::get()->pluck('surveyer_id')->toArray();
            
            #Residence surveyer
            $surveyers = Surveyer::whereIn('id', $authorizedSurveyer)
                    ->whereIn('surveyer_district', [$district, $officeAddress])
                    ->whereIn('surveyer_post_code',[ $residence_postal_code ?? '', $office_postal_code ?? ''])
                    ->paginate(10);

            $data['triedSurveyers'] = $surveyers;

            $data['triedSurveyers']->setPath(url('/cpv/requests/list/?request_id='.$request_id));
            $surveyersPagination = $data['triedSurveyers']->render();
            $data['surveyersPagination'] = $surveyersPagination;
        }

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

            $data['all_question'] = $all_question;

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

            $data['all_question'] = $all_question;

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

            if(isset($question_collection['office_address'])){
                $data['ofiice_address_collection'] = collect($question_collection['office_address'])->groupBy('cpv_question_id');
                
                $data['office_address_answer_list'] = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $cpv_request->id)
                ->where('cpv_answer_question_type', 'office_address')
                ->get()->toArray();

                $collect = collect($data['office_address_answer_list']);
                $collect->map(function($item){
                    Session::put('office_address_type', $item['cpv_answer_question_type']);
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
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }
    }

    #Assign request to surveyer
    public function assignRequest($request_id)
    {
        
        #Residence address
        $district = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $request_id)
                ->whereIn('cpv_answer_question_type',['residence_address'])
                ->where('cpv_answer_option_type','text')
                ->where('cpv_answer_question_title', 'District')
                ->first();

        $residence_postal_code = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $request_id)
                ->where('cpv_answer_question_type',['residence_address'])
                ->where('cpv_answer_option_type','text')
                ->where('cpv_answer_question_title', 'Postal Code')
                ->first();
        

        #Office address
        $officeAddress = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $request_id)
                ->whereIn('cpv_answer_question_type',['office_address'])
                ->where('cpv_answer_option_type','text')
                ->where('cpv_answer_question_title', 'District')
                ->first();
        $office_postal_code = CpvQuestionAnswerProvider::where('cpv_answers_request_id', $request_id)
                ->where('cpv_answer_question_type',['office_address'])
                ->where('cpv_answer_option_type','text')
                ->where('cpv_answer_question_title', 'Postal Code')
                ->first();

        $authorizedSurveyer = CpvAppToken::get()->pluck('surveyer_id')->toArray();
                
        #Residence surveyer
        $surveyers = Surveyer::whereIn('id', $authorizedSurveyer)
            ->where('surveyer_district', $district->cpv_question_answer ?? '')
            ->where('surveyer_post_code',$residence_postal_code->cpv_question_answer ?? '')
            ->get()->pluck('id')->toArray();

        #Office surveyer
        $officeSurveyers = Surveyer::whereIn('id', $authorizedSurveyer)
            ->where('surveyer_district', $officeAddress->cpv_question_answer ?? '')
            ->where('surveyer_post_code',$office_postal_code->cpv_question_answer ?? '')
            ->get()->pluck('id')->toArray();

        #if find residence surveyer the job will dispatch
        if(isset($surveyers) && !empty($surveyers)){
            $oldJobRquest = RequestProcess::where('cpv_request_id', $request_id)->where('status', 2)->latest()->first();
            if(isset($oldJobRquest)){
                try {
                    #Old residence request assign
                    $rejectedSurveyer = RequestProcessInfo::where('request_processes_id', $oldJobRquest->id)->whereIn('process_status', [2])->get()->pluck('cpv_suveyer_id')->toArray() ?? [];

                    $oldServeyers = Surveyer::whereIn('id', array_merge($authorizedSurveyer, $surveyers, $rejectedSurveyer))
                        ->where('surveyer_district', $district->cpv_question_answer ?? '')
                        ->where('surveyer_post_code',$residence_postal_code->cpv_question_answer ?? '')
                        ->get()->pluck('id')->toArray();
                    
                    $requestProcess = new RequestProcess();
                    $requestProcess->cpv_request_id = $request_id;
                    $requestProcess->status = 1;
                    $requestProcess->save();

                    dispatch(new OldRquestProcessJob($request_id, $oldServeyers, $oldServeyers[0]))->onQueue('default');
                    \App\System::EventLogWrite('Insert and dispatched job,request_process',json_encode($requestProcess));

                } catch (\Exception $e) {

                    $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                    \App\System::ErrorLogWrite($message);
                    return redirect()->back()->with('errormessage','Something wrong happend in dispatching job');

                }
                
            }else{

                try {

                    #Residence request assign
                    $requestProcess = new RequestProcess();
                    $requestProcess->cpv_request_id = $request_id;
                    $requestProcess->status = 1;
                    $requestProcess->save();

                    dispatch(new RequestAssignJob($request_id, $surveyers, $surveyers[0]))->onQueue('default');
                    \App\System::EventLogWrite('Insert and dispatched job,request_process',json_encode($requestProcess));

                } catch (\Exception $e) {

                    $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                    \App\System::ErrorLogWrite($message);
                    return redirect()->back()->with('errormessage','Something wrong happend in dispatching job');

                }
                
            }
        }else{
            info('No surveyer available for this residence request');
        }

        #if find office surveyer the job will dispatch
        if(isset($officeSurveyers) && !empty($officeSurveyers)){
            $oldOfficeJobRquest = OfficeRequestProcess::where('cpv_request_id', $request_id)->where('status', 2)->latest()->first();
            if(isset($oldOfficeJobRquest)){
                try {

                    #Old office request assign
                    $rejectedOfficeSurveyers = OfficeRequestProcessInfo::where('request_processes_id', $oldOfficeJobRquest->id)
                        ->whereIn('process_status', [1,3])
                        ->get()
                        ->pluck('cpv_suveyer_id')
                        ->toArray() ?? [];

                    $oldOfficeSurveyers = Surveyer::whereIn('id', array_merge($authorizedSurveyer, $officeSurveyers, $rejectedOfficeSurveyers))
                        ->where('surveyer_district', $officeAddress->cpv_question_answer ?? '')
                        ->where('surveyer_post_code',$office_postal_code->cpv_question_answer ?? '')
                        ->get()->pluck('id')->toArray();

                        
                    $requestProcess = new OfficeRequestProcess();
                    $requestProcess->cpv_request_id = $request_id;
                    $requestProcess->status = 1;
                    $requestProcess->save();

                    dispatch(new OldOfficeRequestAssignJob($request_id, $oldOfficeSurveyers, $oldOfficeSurveyers[0]))->onQueue('default');
                    \App\System::EventLogWrite('Insert and dispatched job,office_request_process',json_encode($requestProcess));

                } catch (\Exception $e) {
                    $message = "Message : ".$e->
                    getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                    \App\System::ErrorLogWrite($message);
                    return redirect()->back()->with('errormessage','Something wrong happend in dispatching job');

                }
                
            }else{
                try {
                    #Office request assign
                    $requestProcess = new OfficeRequestProcess();
                    $requestProcess->cpv_request_id = $request_id;
                    $requestProcess->status = 1;
                    $requestProcess->save();

                    dispatch(new OfficeRequestAssignJob($request_id,$officeSurveyers,$officeSurveyers[0]))->onQueue('default');
                    \App\System::EventLogWrite('Insert and dispatched job,office_request_process',json_encode($requestProcess));
                    
                } catch (\Exception $e) {

                    $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                    \App\System::ErrorLogWrite($message);
                    return redirect()->back()->with('errormessage','Something wrong happend in dispatching job');
                    
                }
            }
        }else{
            info('No surveyer available for this office request');
        }
        return redirect()->back();
    }

   
}
