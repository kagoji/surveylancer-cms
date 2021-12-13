<?php

namespace App\Http\Controllers;

use App\CpvBank;
use App\CpvQuestion;
use App\CpvQuestionOption;
use App\System;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use tidy;

class CpvQuestionController extends Controller
{
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $desc = $request->route()->getAction();
        $this->page_desc = isset($desc['desc']) ? $desc['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    public function Create()
    {
        $data['banks'] = CpvBank::orderBy('id', 'desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.cpv-question.create', $data);
    }

    public function Store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'qstn_bank_id' => 'required',
            'cpv_question_title' => 'required|max:255',
            'cpv_question_option_type' => 'required',
            'cpv_question_type' => 'required',
            'cpv_question_for' => 'required',
        ]);
        
        if($validator->passes()){

            DB::beginTransaction();
            try {
                #CPVQuestionInsert
                $cpvBank = CpvBank::where('id', $request->qstn_bank_id)->first();

                $cpvQuestion['qstn_bank_id'] = $request->qstn_bank_id;
                $cpvQuestion['qstn_bank_name'] = $cpvBank->bank_name;
                $cpvQuestion['cpv_question_title'] = $request->cpv_question_title;
                $cpvQuestion['cpv_question_option_type'] = $request->cpv_question_option_type;
                $cpvQuestion['cpv_question_type'] = $request->cpv_question_type;
                $cpvQuestion['cpv_question_for'] = $request->cpv_question_for;
                $cpvQuestion['cpv_question_status'] = 1;

                $cpvQuestionInsert = CpvQuestion::firstOrCreate($cpvQuestion);
                System::CustomLogWritter('temp','temp',json_encode($cpvQuestionInsert));

                #CPVQuetionOptionInsert
                if($request->cpv_question_option_type=='plain'){

                    $cpvQuestionOption = new CpvQuestionOption();
                    $cpvQuestionOption->cpv_question_id = $cpvQuestionInsert->id;
                    $cpvQuestionOption->cpv_question_option = $request->cpv_question_option_type;
                    $cpvQuestionOption->cpv_option_value_type =  $request->cpv_question_option_plain;
                    $cpvQuestionOption->cpv_question_option_status = 1;

                    System::CustomLogWritter('temp','temp',json_encode($cpvQuestionOption));
                    $cpvQuestionOption->save();
                }else{
                    $cpv_question_option = array_filter( $request->cpv_question_option,'strlen');
                    if($request->cpv_question_option_type == 'option'){
                        for ($i = 0; $i < count($cpv_question_option); $i++) {
                            $cpvQuestionOption = new CpvQuestionOption();
                            $cpvQuestionOption->cpv_question_id = $cpvQuestionInsert->id;
                            $cpvQuestionOption->cpv_question_option = $cpv_question_option[$i];
                            $cpvQuestionOption->cpv_option_value_type =  $request->cpv_question_option_type=='option'?'radio':'checkbox';
                            $cpvQuestionOption->cpv_question_option_status = 1;
                            $cpvQuestionOption->save();
                        }
                    }elseif($request->cpv_question_option_type == 'multiple'){
                        for ($i = 1; $i <= count($cpv_question_option); $i++) {
                            $cpvQuestionOption = new CpvQuestionOption();
                            $cpvQuestionOption->cpv_question_id = $cpvQuestionInsert->id;
                            $cpvQuestionOption->cpv_question_option = $cpv_question_option[$i];
                            $cpvQuestionOption->cpv_option_value_type =  $request->cpv_question_option_type=='option'?'radio':'checkbox';
                            $cpvQuestionOption->cpv_question_option_status = 1;
                            $cpvQuestionOption->save();
                        }
                    }

                   
                }
                DB::commit();
                return redirect()->back()->with('message',"Question added successfully !");
            } catch (\Exception $e) {
                dd($e);
                DB::rollback();
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage',"Question did not crated!");
            }
           
        }else{
            return redirect()->back()->with('errormessage',"Requestion invalid!");
        }
    }

    public function Edit($id)
    {
        $data['banks'] = CpvBank::orderBy('id', 'desc')->get();
        $data['question'] = CpvQuestion::find($id);
        $data['question_options'] = CpvQuestionOption::where('cpv_question_id', $data['question']->id)->get();
        if($data['question_options'] == null || $data['question'] == null){
            return redirect()->back()->with('message', 'Content not found');
        }
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.cpv-question.edit', $data);
    }

    public function Update(Request $request, $id){
        $validator = Validator::make($request->all(),[
            'qstn_bank_id' => 'required',
            'cpv_question_title' => 'required|max:255',
            'cpv_question_option_type' => 'required',
            'cpv_question_type' => 'required',
            'cpv_question_for' => 'required',
        ]);

        if($validator->passes()){
            DB::beginTransaction();
            try {
                #CPVQuestionUpdate
                $cpvBank = CpvBank::where('id', $request->qstn_bank_id)->first();

                $cpvQuestion['qstn_bank_id'] = $request->qstn_bank_id;
                $cpvQuestion['qstn_bank_name'] = $cpvBank->bank_name;
                $cpvQuestion['cpv_question_title'] = $request->cpv_question_title;
                $cpvQuestion['cpv_question_option_type'] = $request->cpv_question_option_type;
                $cpvQuestion['cpv_question_type'] = $request->cpv_question_type;
                $cpvQuestion['cpv_question_for'] = $request->cpv_question_for;
                $cpvQuestion['cpv_question_status'] = 1;

                $cpvQuestionUpdate = CpvQuestion::where('id', $id)->first();
                $cpvQuestionUpdate->update($cpvQuestion);
                System::CustomLogWritter('temp','temp',json_encode($cpvQuestionUpdate));

                #CPVQuetionOptionUpdate
                if($request->cpv_question_option_type=='plain'){
                    $cpvQuestionOption = CpvQuestionOption::where('cpv_question_id', $cpvQuestionUpdate->id)->first();
                    $cpvQuestionOption->cpv_question_id = $cpvQuestionUpdate->id;
                    $cpvQuestionOption->cpv_question_option = $request->cpv_question_option_type;
                    $cpvQuestionOption->cpv_option_value_type =  $request->cpv_question_option_plain;
                    $cpvQuestionOption->cpv_question_option_status = 1;

                    System::CustomLogWritter('temp','temp',json_encode($cpvQuestionOption));
                    $cpvQuestionOption->update();
                }else{
                    $cpv_question_option = array_filter($request->cpv_question_option,'strlen');
                    $cpvQuestionOption = CpvQuestionOption::where('cpv_question_id', $cpvQuestionUpdate->id)->get();
                    $helper = array_keys($cpv_question_option);
                    foreach ($helper as $key){
                        $cpvQuestionOption = CpvQuestionOption::where('id',$key)->first();
                        if(isset($cpvQuestionOption->id) && $cpvQuestionOption->id == $key){
                            $cpvQuestionOption->cpv_question_option = $cpv_question_option[$key];
                            $cpvQuestionOption->update();
                        }else{
                            $cpvQuestionOption = new CpvQuestionOption();
                            $cpvQuestionOption->cpv_question_id = $cpvQuestionUpdate->id;
                            $cpvQuestionOption->cpv_question_option = $cpv_question_option[$key];
                            $cpvQuestionOption->cpv_option_value_type =  $request->cpv_question_option_type=='option'?'radio':'checkbox';
                            $cpvQuestionOption->cpv_question_option_status = 1;
                            $cpvQuestionOption->save();
                        }
                    }
                }
                DB::commit();
                return redirect()->back()->with('message',"Question updated successfully !");
            } catch (\Exception $e) {
                dd($e);
                DB::rollback();
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage',"Question did not update!");
            }
        }else{
            return redirect()->back()->with('errormessage',"Request invalid!");
        }
    }

    public function GetAllQuestion()
    {
        $data['banks'] = CpvBank::orderBy('id', 'asc')->paginate(20);
        // $data['all_content'] = CpvQuestion::where('cpv_question_status',1)
        //     ->join('cpv_question_options','cpv_questions.id','=','cpv_question_options.cpv_question_id')
        //     ->select('cpv_questions.*','cpv_questions.id as question_id ','cpv_question_options.*','cpv_question_options.id as question_option_id')
        //     ->paginate(10);
        // $data['all_content']->setPath(url('/cpv/question/list'));
        // $pagination = $data['all_content']->render();
        // $data['pagination'] = $pagination;
        // $data['perPage'] = $data['all_content']->perPage();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.cpv-question.list', $data);
    }

    public function ChangeStatus($id,$status){
        $cpvQuestion = CpvQuestion::findOrFail($id);
        if(!empty($cpvQuestion)){
            try {
                $cpvQuestion->cpv_question_status = $status;
                $cpvQuestion->save();
                \App\System::EventLogWrite('change_status,cpv_questions|Status changed successfully.',$id);
                echo 'Status changed successfully.';
            } catch (\Exception $e) {
                \App\System::EventLogWrite('change_status,cpv_questions|Status did not changed.',$id);
                echo 'Status did not changed.';
            }
        }else return redirect()->back()->with('message', 'Question not found!');
    }

    public function Delete($id)
    {
        $delete = CpvQuestion::where('id', $id)->first();
        $cpvQuestionOption = CpvQuestionOption::where('cpv_question_id', $delete->id)->delete();
        $delete->delete();
        if($delete && $cpvQuestionOption){
            echo 'Content deleted successfully.';
            \App\System::EventLogWrite('delete,cpv_questions|Content deleted successfully!.',$id);
        }else{
            echo 'Content deleted successfully.';
            \App\System::EventLogWrite('delete,cpv_questions|Content did not delete.',$id);
        }
    }
}
