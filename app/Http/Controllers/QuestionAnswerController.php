<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use Db;
use App\Model\Campaign;
use App\Exports\ExportReport;
use App\Exports\PerticipateUserReport;
use Maatwebsite\Excel\Facades\Excel;


class QuestionAnswerController extends Controller
{

    /**
     * Class constructor.
     * get current route name for page title
     *
     * @param Request $request;
     */
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ?  $description['desc']:$this->page_title;
        // \App\System::AccessLogWrite();
    }


    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getAllContentCountdown()
    {
        try{

            if(isset($_GET['search_campaign_id'])){

                $data['target_info'] =  \App\Campaign::where('id',$_GET['search_campaign_id'])->first();

                $total_assign_surveyer =  $total_assign_surveyer =  \App\SurveyerAssign::where('assign_campaign_id', $_GET['search_campaign_id'])->count();

                $data['total_assign_surveyer'] = $total_assign_surveyer;

                $total_participate =  \App\CampaignParticipate::where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })
                    ->count();

                $data['total_participate'] = $total_participate;


                $total_valid_participate =  \App\CampaignParticipate::where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })
                    ->where('complete_participation', "1")
                    // ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
                    ->count();

                $data['total_valid_participate'] = $total_valid_participate;


                $total_field_participate =  \App\CampaignParticipate::where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })
                    ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','!=',Null)
                    ->count();

                $data['total_field_participate'] = $total_field_participate;


                $total_anonymous_participate =  \App\CampaignParticipate::where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })
                    ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
                    ->count();

                $data['total_anonymous_participate'] = $total_anonymous_participate;


                $total_hidden_participate =  \App\CampaignParticipate::where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })
                    ->where('campaign_participate_tbl.disclose_name','1')
                    ->count();

                $data['total_hidden_participate'] = $total_hidden_participate;

                $numberOfQuestions = \DB::table('question_answer_tbl')
                    ->where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('answer_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                    ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
                    ->groupBy('answer_question_id','question_answer_title')
                    ->get();

                $data["numberOfQuestions"]=$numberOfQuestions;




                $all_content =  \App\QuestionAnswer::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('answer_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                    // ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_surveyer_id', '=', 'question_answer_tbl.answer_surveyer_id')
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                    ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                    ->orderBy('question_answer_tbl.id','DESC')
                    ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
                    ->paginate(20);

                $search_campaign_id = isset($_GET['search_campaign_id'])? $_GET['search_campaign_id']:0;

                $all_content->setPath(url('/admin/campaign/participate/countdown'));
                $pagination = $all_content->appends(['search_campaign_id' => $search_campaign_id])->render();
                $data['pagination'] = $pagination;
                $data['perPage'] = $all_content->perPage();
                $data['all_content'] = $all_content;

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.question-answer.countdown',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ## Show the list of all single question Answer
     *********************************************/
    public function getAllSingleQuestionAnswer($answer_question_id)
    {
        $question_info= \DB::table('question_tbl')
            ->where('id',$answer_question_id)->first();
        $data['question_info'] = $question_info;

        $total_content= \DB::table('question_answer_tbl')
            ->where('answer_question_id',$answer_question_id)->count();
        $data['total_content'] = $total_content;
        $data['total_content_check'] = ($total_content != 0 )? $total_content : 1;

        $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
        $data['question_answer_option_1'] = $question_answer_option_1;
        $data['question_option_1'] = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

        $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
        $data['question_answer_option_2'] = $question_answer_option_2;
        $data['question_option_2'] = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


        $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
        $data['question_answer_option_3'] = $question_answer_option_3;
        $data['question_option_3'] = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";


        $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
        $data['question_answer_option_4'] = $question_answer_option_4;
        $data['question_option_4'] = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";

        $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
        $data['question_answer_option_5'] = $question_answer_option_5;
        $data['question_option_5'] = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


        $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
        $data['question_answer_option_6'] = $question_answer_option_6;
        $data['question_option_6'] = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


        $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
        $data['question_answer_option_7'] = $question_answer_option_7;
        $data['question_option_7'] = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


        $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
        $data['question_answer_option_8'] = $question_answer_option_8;
        $data['question_option_8'] = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


        $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
        $data['question_answer_option_9'] = $question_answer_option_9;
        $data['question_option_9'] = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";


        $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
        $data['question_answer_option_10'] = $question_answer_option_10;
        $data['question_option_10'] = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

        $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
        $data['question_answer_option_11'] = $question_answer_option_11;
        $data['question_option_11'] = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";



        $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
        $data['question_answer_text_value'] = $question_answer_text_value;
        $data['question_option_new'] = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

         
        $data['dataPoints'] = array( 
            array("y" => $question_answer_option_1,"label" => isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1" ),
            array("y" => $question_answer_option_2,"label" => isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2" ),
            array("y" => $question_answer_option_3,"label" => isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3" ),
            array("y" => $question_answer_option_4,"label" => isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4" ),
            array("y" => $question_answer_option_5,"label" => isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5" ),
            array("y" => $question_answer_option_6,"label" => isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6" ),
            array("y" => $question_answer_option_7,"label" => isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7" ),
            array("y" => $question_answer_option_8,"label" => isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8" ),
            array("y" => $question_answer_option_9,"label" => isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9" ),
            array("y" => $question_answer_option_10,"label" => isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10" ),
            array("y" => $question_answer_option_11,"label" => isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11" ),
            array("y" => $question_answer_text_value,"label" => "Optional" )
        );
                         

        $all_content= \DB::table('question_answer_tbl')
            ->where('answer_question_id',$answer_question_id)
            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
            ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
            ->orderBy('question_answer_tbl.id','DESC')
            ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
            ->paginate(20);
        $all_content->setPath(url('admin/campaign/participate/question-'.$answer_question_id));
        $pagination = $all_content->render();
        $data['perPage'] = $all_content->perPage();
        $data['pagination'] = $pagination;
        $data['all_content'] = $all_content;
        $data['answer_question_id'] = $answer_question_id;

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.question-details',$data);
    }


    /********************************************
    ## Show the list of Category Percent For single question Answer
     *********************************************/
    public function getCategoryPercentForSingleQuestionAnswer($answer_question_id, $option)
    {
        $question_info= \DB::table('question_tbl')
            ->where('id',$answer_question_id)->first();
        $data['question_info'] = $question_info;

        $total_content= \DB::table('question_answer_tbl')
            ->where('answer_question_id',$answer_question_id)->count();
        $data['total_content'] = $total_content;
        $data['total_content_check'] = ($total_content != 0 )? $total_content : 1;

        if(!empty($option) && ($option ==1)){

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_1','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_1','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_1','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_1','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();


        }elseif (!empty($option) && ($option ==2)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_2','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_2','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();


            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_2','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_2','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();


        }elseif (!empty($option) && ($option ==3)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_3','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_3','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_3','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_3','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();


        }elseif (!empty($option) && ($option ==4)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_4','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_4','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_4','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_4','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();

        }elseif (!empty($option) && ($option ==5)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_5','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_5','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_5','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_5','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();

        }elseif (!empty($option) && ($option ==6)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_6','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_6','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_6','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_6','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();


        }elseif (!empty($option) && ($option ==7)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_7','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_7','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_7','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_7','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();


        }elseif (!empty($option) && ($option ==8)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_8','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_8','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_8','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_8','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();

        }elseif (!empty($option) && ($option ==9)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_9','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_9','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_9','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_9','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();


        }elseif (!empty($option) && ($option ==10)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_10','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_10','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_10','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_10','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();

        }elseif (!empty($option) && ($option ==11)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_11','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_11','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_11','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_option_11','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();


        }elseif (!empty($option) && ($option == 12)) {

            $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
            $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->where('answer_participate_mobile', NULL)->count();
            $data['question_option'] = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

            $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_text_value','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_age')
                            ->get();

            $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_text_value','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_occupation')
                            ->get();

            $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_text_value','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_gender')
                            ->get();


            $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                            ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                            ->where('question_answer_tbl.question_answer_text_value','!=', '')
                            ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                            ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                            ->groupBy('participate_tbl.participate_district')
                            ->get();


        }

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.category-wise-countdown',$data);
    }


    /********************************************
    ## CampaignExcelReport
    *********************************************/
    public function CampaignExcelReport($campaign_id)
    {

        $data['report_date'] =  date('Y-m-d');
        
        $data['campaign_info'] =  \App\Campaign::where('id',$campaign_id)->first();

        $data['total_assign_surveyer'] = \App\SurveyerAssign::where('assign_campaign_id', $campaign_id)->count();

        $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
            ->count();

        $total_participate_check = ($total_participate != 0 )? $total_participate : 1;
        $data['total_participate'] = $total_participate;


        $total_valid_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
            ->where('complete_participation', "1")
            // ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
            ->count();

        $data['total_valid_participate'] = $total_valid_participate;


        $total_anonymous_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
            ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
            ->count();

        $data['total_anonymous_participate'] = $total_anonymous_participate;


        $total_hidden_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
            ->where('campaign_participate_tbl.disclose_name','1')
            ->count();

        $data['total_hidden_participate'] = $total_hidden_participate;

        $numberOfQuestions = \DB::table('question_answer_tbl')
            ->where(function($query){
                if(isset($campaign_id)){
                    $query->where(function ($q){
                        $q->where('answer_campaign_id', $campaign_id);
                    });
                }
            })
            ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
            ->groupBy('answer_question_id','question_answer_title')
            ->get();

        $data["numberOfQuestions"]=$numberOfQuestions;


        $question_details_info =array();

        $all_question_info= \DB::table('question_tbl')
            ->where('question_campaign_id',$campaign_id)
            ->whereNotIn('answer_type',array('audio','text'))
            ->orderby('question_position', 'ASC')
            ->get();

        if(!empty($all_question_info)){
            foreach ($all_question_info as $key => $value) {

                $answer_question_id = $value->id;

                $total_content= \DB::table('question_answer_tbl')
                    ->where('answer_question_id',$answer_question_id)->count();
                $total_content_check = ($total_content != 0 )? $total_content : 1;

                $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();

                $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();

                $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();

                $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();

                $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();

                $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();

                $option_1_percent = round((($question_answer_option_1 / $total_content_check)*100), 2);
                $option_2_percent = round((($question_answer_option_2 / $total_content_check)*100), 2);
                $option_3_percent = round((($question_answer_option_3 / $total_content_check)*100), 2);
                $option_4_percent = round((($question_answer_option_4 / $total_content_check)*100), 2);
                $option_5_percent = round((($question_answer_option_5 / $total_content_check)*100), 2);
                $option_6_percent = round((($question_answer_option_6 / $total_content_check)*100), 2);
                $option_7_percent = round((($question_answer_option_7 / $total_content_check)*100), 2);
                $option_8_percent = round((($question_answer_option_8 / $total_content_check)*100), 2);
                $option_9_percent = round((($question_answer_option_9 / $total_content_check)*100), 2);
                $option_10_percent = round((($question_answer_option_10 / $total_content_check)*100), 2);
                $option_11_percent = round((($question_answer_option_11 / $total_content_check)*100), 2);
                $optional_percent = round((($question_answer_text_value / $total_content_check)*100), 2);

                $question_details_info[]=array(
                    'question_campaign_name' => $value->question_campaign_name,
                    'question_title' => $value->question_title,
                    'total_content' => $total_content,
                    'total_content_check' => $total_content_check,
                    'question_option_1' => $value->question_option_1,
                    'question_option_2' => $value->question_option_2,
                    'question_option_3' => $value->question_option_3,
                    'question_option_4' => $value->question_option_4,
                    'question_option_5' => $value->question_option_5,
                    'question_option_6' => $value->question_option_6,
                    'question_option_7' => $value->question_option_7,
                    'question_option_8' => $value->question_option_8,
                    'question_option_9' => $value->question_option_9,
                    'question_option_10' => $value->question_option_10,
                    'question_option_11' => $value->question_option_11,
                    'question_text_value' => $value->question_option_new,
                    'question_answer_option_1' => $question_answer_option_1,
                    'question_answer_option_2' => $question_answer_option_2,
                    'question_answer_option_3' => $question_answer_option_3,
                    'question_answer_option_4' => $question_answer_option_4,
                    'question_answer_option_5' => $question_answer_option_5,
                    'question_answer_option_6' => $question_answer_option_6,
                    'question_answer_option_7' => $question_answer_option_7,
                    'question_answer_option_8' => $question_answer_option_8,
                    'question_answer_option_9' => $question_answer_option_9,
                    'question_answer_option_10' => $question_answer_option_10,
                    'question_answer_option_11' => $question_answer_option_11,
                    'question_answer_text_value' => $question_answer_text_value,
                    'option_1_percent' => $option_1_percent,
                    'option_2_percent' => $option_2_percent,
                    'option_3_percent' => $option_3_percent,
                    'option_4_percent' => $option_4_percent,
                    'option_5_percent' => $option_5_percent,
                    'option_6_percent' => $option_6_percent,
                    'option_7_percent' => $option_7_percent,
                    'option_8_percent' => $option_8_percent,
                    'option_9_percent' => $option_9_percent,
                    'option_10_percent' => $option_10_percent,
                    'option_11_percent' => $option_11_percent,
                    'optional_percent' => $optional_percent,
                );

            }
        }

        $data['question_details_info'] = $question_details_info;

        $data['page_title'] = $this->page_title;
        // return view('excelsheet.pages.admin-campaign-report',$data);
        // return view('excelsheet.pages.admin-excel',$data);

        $sheet_name = time().'_campaign';

        return \Excel::create($sheet_name, function($excel)  use($data) {
          $excel->sheet('Sheet 1', function($sheet) use($data) {            
            // $sheet->loadView('excelsheet.pages.admin-campaign-report',$data);
            $sheet->loadView('excelsheet.pages.admin-excel',$data);
          });
        })->export('xlsx');
    
    }




    /********************************************
    ## Show the list of Campaign Participate List
     *********************************************/
    public function getCampaignParticipateList()
    {
        if((isset($_GET['answer_campaign_id']) && !empty($_GET['answer_campaign_id']))  || (isset($_GET['answer_surveyer_mobile']) && !empty($_GET['answer_campaign_id']))){
            
            $all_content =  \DB::table('campaign_participate_tbl')->where(function($query){
                if(isset($_GET['answer_campaign_id']) && $_GET['answer_campaign_id'] != 0){
                    
                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['answer_campaign_id']);
                    });
                }

                if(isset($_GET['answer_surveyer_mobile']) && $_GET['answer_surveyer_mobile'] != 0){
                    $query->where(function ($q){
                        $q->where('campaign_participate_surveyer_mobile', $_GET['answer_surveyer_mobile']);
                    });
                }
            })
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                ->leftjoin('surveyer_tbl', 'surveyer_tbl.surveyer_mobile', '=', 'campaign_participate_tbl.campaign_participate_surveyer_mobile')
                ->orderBy('campaign_participate_tbl.id','DESC')
                ->select('campaign_participate_tbl.id AS campaign_participate_id', 'campaign_tbl.*', 'surveyer_tbl.*', 'campaign_participate_tbl.*')
                ->paginate(20);

            $answer_campaign_id = isset($_GET['answer_campaign_id'])? $_GET['answer_campaign_id']:0;
            $answer_surveyer_mobile = isset($_GET['answer_surveyer_mobile'])? $_GET['answer_surveyer_mobile']:0;

            $all_content->setPath(url('/campaign/participate/list'));
            $pagination = $all_content->appends(['answer_campaign_id' => $answer_campaign_id, 'answer_surveyer_mobile' => $answer_surveyer_mobile])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content=\DB::table('campaign_participate_tbl')
                            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                            ->leftjoin('surveyer_tbl', 'surveyer_tbl.surveyer_mobile', '=', 'campaign_participate_tbl.campaign_participate_surveyer_mobile')
                            ->orderBy('campaign_participate_tbl.id','DESC')
                            ->select('campaign_participate_tbl.id AS campaign_participate_id', 'campaign_tbl.*', 'surveyer_tbl.*', 'campaign_participate_tbl.*')
                            ->paginate(20);
            $all_content->setPath(url('/campaign/participate/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_campaign'] = \DB::table('campaign_tbl')->where('campaign_status','1')->orderby('id','desc')->get();
        $data['all_surveyer'] = \DB::table('surveyer_tbl')->where('surveyer_status','1')->orderby('id','desc')->get();

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.campaign-participate',$data);
    }


    public function exportCampaignParticipateList()
    {
        if((isset($_GET['answer_campaign_id']) && !empty($_GET['answer_campaign_id']))  || (isset($_GET['answer_surveyer_mobile']) && !empty($_GET['answer_campaign_id']))){

            $all_content =  \DB::table('campaign_participate_tbl')->where(function($query){
                if(isset($_GET['answer_campaign_id']) && $_GET['answer_campaign_id'] != 0){

                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['answer_campaign_id']);
                    });
                }

                if(isset($_GET['answer_surveyer_mobile']) && $_GET['answer_surveyer_mobile'] != 0){
                    $query->where(function ($q){
                        $q->where('campaign_participate_surveyer_mobile', $_GET['answer_surveyer_mobile']);
                    });
                }
            })
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                ->leftjoin('surveyer_tbl', 'surveyer_tbl.surveyer_mobile', '=', 'campaign_participate_tbl.campaign_participate_surveyer_mobile')
                ->orderBy('campaign_participate_tbl.id','DESC')
                ->select('campaign_participate_tbl.id AS campaign_participate_id', 'campaign_tbl.*', 'surveyer_tbl.*', 'campaign_participate_tbl.*')
                ->get();

            $data['all_content'] = $all_content;

        } else{
            $all_content=\DB::table('campaign_participate_tbl')
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                ->leftjoin('surveyer_tbl', 'surveyer_tbl.surveyer_mobile', '=', 'campaign_participate_tbl.campaign_participate_surveyer_mobile')
                ->orderBy('campaign_participate_tbl.id','DESC')
                ->select('campaign_participate_tbl.id AS campaign_participate_id', 'campaign_tbl.*', 'surveyer_tbl.*', 'campaign_participate_tbl.*')
                ->get();

            $data['all_content'] = $all_content;

        }
        return Excel::download(new PerticipateUserReport($data), 'Report.xlsx');
    }




    /********************************************
    ## Show the list of all Campaign
     *********************************************/
    public function getAllCampaign()
    {

        $all_content= \App\Campaign::where('campaign_status',1)->orderBy('id','DESC')->paginate(10);

        $all_content->setPath(url('/participate/campaign/list'));
        $pagination = $all_content->render();

        $data['all_content'] = $all_content;
        $data['perPage'] = $all_content->perPage();
        $data['pagination'] = $pagination;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.campaign-list',$data);
    }

    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getAllContent()
    {
        if(isset($_GET['question_answer_status'])){
            $all_content =  \DB::table('question_answer_tbl')->where(function($query){
                if(isset($_GET['question_answer_status']) && ($_GET['question_answer_status'] != 22)){
                    $query->where(function ($q){
                        $q->where('question_answer_status', $_GET['question_answer_status']);
                    });
                }
                if(isset($_GET['answer_campaign_id']) && $_GET['answer_campaign_id'] != 0){
                    $query->where(function ($q){
                        $q->where('answer_campaign_id', $_GET['answer_campaign_id']);
                    });
                }

                if(isset($_GET['answer_surveyer_id']) && $_GET['answer_surveyer_id'] != 0){
                    $query->where(function ($q){
                        $q->where('answer_surveyer_id', $_GET['answer_surveyer_id']);
                    });
                }
            })
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                ->join('campaign_participate_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                // ->join('surveyer_tbl', 'surveyer_tbl.id', '=', 'question_answer_tbl.answer_surveyer_id')
                ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                ->where('question_tbl.answer_type','!=','audio')
                ->orderBy('question_answer_tbl.id','DESC')
                ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*', 'question_tbl.*', 'question_answer_tbl.*', 'campaign_participate_tbl.campaign_participate_longitude', 'campaign_participate_tbl.campaign_participate_latitude')
                // ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*', 'surveyer_tbl.*', 'question_tbl.*', 'question_answer_tbl.*', 'campaign_participate_tbl.campaign_participate_longitude', 'campaign_participate_tbl.campaign_participate_latitude')
                ->paginate(20);

            $question_answer_status = isset($_GET['question_answer_status'])? $_GET['question_answer_status']: 22;
            $answer_campaign_id = isset($_GET['answer_campaign_id'])? $_GET['answer_campaign_id']: 0;
            $answer_surveyer_id = isset($_GET['answer_surveyer_id'])? $_GET['answer_surveyer_id']: 0;

            $all_content->setPath(url('/question/answer/list'));
            $pagination = $all_content->appends(['question_answer_status' => $question_answer_status, 'answer_campaign_id' => $answer_campaign_id, 'answer_surveyer_id' => $answer_surveyer_id])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content=\DB::table('question_answer_tbl')
                            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                            ->join('campaign_participate_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                            // ->join('surveyer_tbl', 'surveyer_tbl.id', '=', 'question_answer_tbl.answer_surveyer_id')
                            ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                            ->orderBy('question_answer_tbl.id','DESC')
                            ->where('question_tbl.answer_type','!=','audio')
                            ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*', 'question_tbl.*', 'question_answer_tbl.*', 'campaign_participate_tbl.campaign_participate_longitude', 'campaign_participate_tbl.campaign_participate_latitude')
                            // ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*', 'surveyer_tbl.*', 'question_tbl.*', 'question_answer_tbl.*', 'campaign_participate_tbl.campaign_participate_longitude', 'campaign_participate_tbl.campaign_participate_latitude')
                            ->paginate(10);
            $all_content->setPath(url('/question/answer/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_campaign'] = \DB::table('campaign_tbl')->where('campaign_status','1')->orderby('id','desc')->get();
        $data['all_surveyer'] = \DB::table('surveyer_tbl')->where('surveyer_status','1')->orderby('id','desc')->get();

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.index',$data);
    }


    /********************************************
    ## Show the list of all Audio Content
     *********************************************/
    public function getAllAudioContent()
    {
        if(isset($_GET['answer_campaign_id'])){
            $all_content =  \DB::table('question_answer_tbl')->where(function($query){
                if(isset($_GET['answer_campaign_id']) && $_GET['answer_campaign_id'] != 0){
                    $query->where(function ($q){
                        $q->where('answer_campaign_id', $_GET['answer_campaign_id']);
                    });
                }

                if(isset($_GET['answer_question_id']) && $_GET['answer_question_id'] != 0){
                    $query->where(function ($q){
                        $q->where('answer_question_id', $_GET['answer_question_id']);
                    });
                }
            })
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                ->join('campaign_participate_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                ->where('question_tbl.answer_type','audio')
                ->orderBy('question_answer_tbl.id','DESC')
                ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*', 'question_tbl.*', 'question_answer_tbl.*', 'campaign_participate_tbl.campaign_participate_longitude', 'campaign_participate_tbl.campaign_participate_latitude')
                ->paginate(20);

            $question_answer_status = isset($_GET['question_answer_status'])? $_GET['question_answer_status']:0;
            $answer_campaign_id = isset($_GET['answer_campaign_id'])? $_GET['answer_campaign_id']:0;
            $answer_surveyer_id = isset($_GET['answer_surveyer_id'])? $_GET['answer_surveyer_id']:0;

            $all_content->setPath(url('/question/audio/answer/list'));
            $pagination = $all_content->appends(['question_answer_status' => $question_answer_status, 'answer_campaign_id' => $answer_campaign_id, 'answer_surveyer_id' => $answer_surveyer_id])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

            $data['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$_GET['answer_campaign_id'])->orderby('id','desc')->get();


        } else{
            $all_content=\DB::table('question_answer_tbl')
                            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                            ->join('campaign_participate_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                            ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                            ->where('question_tbl.answer_type','audio')
                            ->orderBy('question_answer_tbl.id','DESC')
                            ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*', 'question_tbl.*', 'question_answer_tbl.*', 'campaign_participate_tbl.campaign_participate_longitude', 'campaign_participate_tbl.campaign_participate_latitude')
                            ->paginate(20);
            $all_content->setPath(url('/question/audio/answer/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_campaign'] = \DB::table('campaign_tbl')->where('campaign_status','1')->orderby('id','desc')->get();

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.audio-index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['all_campaign'] = \DB::table('campaign_tbl')->where('campaign_status','1')->orderby('id','desc')->get();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.create',$data);
    }

    /********************************************
    ##  FirstQuestionAnswer View
     *********************************************/
    public function FirstQuestionAnswer($surveyer_id, $campaign_id, $question_position)
    {
        $data['select_surveyer'] = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
        $data['select_campaign'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
        $data['select_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
        $data['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();
        $data['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();
        $data['all_district']=\App\Common::AllDistrict();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['surveyer_id'] = $surveyer_id;
        $data['campaign_id'] = $campaign_id;
        $data['question_position'] = $question_position;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.create',$data);
    }


    /********************************************
    ##  QuestionAnswer View
     *********************************************/
    public function QuestionAnswer($campaign_participate_mobile, $surveyer_id, $campaign_id, $question_position)
    {
        $data['select_surveyer'] = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
        $data['select_campaign'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
        $data['select_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
        $data['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();
        $data['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();

        $data['all_district']=\App\Common::AllDistrict();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['campaign_participate_mobile'] = $campaign_participate_mobile;
        $data['surveyer_id'] = $surveyer_id;
        $data['campaign_id'] = $campaign_id;
        $data['question_position'] = $question_position;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request, $surveyer_id, $campaign_id, $question_position)
    {

        $v = \Validator::make($request->all(), [
            'participate_name' => 'required',
            'participate_email' => 'required|email',
            'participate_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
            'participate_age' => 'required',
            'participate_join_date' => 'required',
            'participate_district' => 'required',
            'participate_post_code' => 'required',
            'participate_address' => 'required',
            'participate_nid' => 'required',
            'participate_gender' => 'required',
            'participate_religion' => 'required',
            'participate_occupation' => 'required',
        ]);


        if($v->passes()){


            try{

                $participate_mobile=$request->input('participate_mobile');
                $question_position = $request->input('answer_question_position');
                $question_next_position = $question_position + 1;

                $success = \DB::transaction(function () use($request) {

                    $surveyer_id = $request->input('answer_surveyer_id');
                    $campaign_id = $request->input('answer_campaign_id');
                    $question_position = $request->input('answer_question_position');
                    $question_next_position = $question_position + 1;
                    $participate_mobile=$request->input('participate_mobile');


                    $select_surveyer = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
                    $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
                    $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                    $all_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();


                    if(isset($select_question) && (($select_question->question_position) == 1)){

                        $question_id = $select_question->id;

                        $participate_profile_image='';
                        $image_type='participate';

                        $participate_name=$request->input('participate_name');
                        $slug=explode(' ', strtolower($request->input('participate_name')));
                        $participate_name_slug=implode('-', $slug);
                        $data['participate_name_slug']=$participate_name_slug;

                        if($request->file('participate_profile_image')!=null){
                            #ImageUpload
                            $image_wide = $request->file('participate_profile_image');
                            $img_location_wide=$image_wide->getRealPath();
                            $img_ext_wide=$image_wide->getClientOriginalExtension();
                            $participate_profile_image=\App\Admin::CommonImageUpload($img_location_wide,$img_ext_wide,$image_type,$participate_name);
                        }

                        $data['participate_name']=$request->input('participate_name');
                        $data['participate_name_slug']=$request->input('participate_name_slug');
                        $data['participate_email']=$request->input('participate_email');
                        $data['participate_mobile']=$request->input('participate_mobile');
                        $data['participate_age']=$request->input('participate_age');
                        $data['participate_join_date']=$request->input('participate_join_date');
                        $data['participate_district']=$request->input('participate_district');
                        $data['participate_post_code']=$request->input('participate_post_code');
                        $data['participate_address']=$request->input('participate_address');
                        $data['participate_nid']=$request->input('participate_nid');
                        $data['participate_gender']=$request->input('participate_gender');
                        $data['participate_religion']=$request->input('participate_religion');
                        $data['participate_occupation']=$request->input('participate_occupation');
                        $data['participate_zone']=$request->input('participate_zone');
                        $data['agreed_user']=0;
                        $data['participate_profile_image']=$participate_profile_image;
                        $data['participate_created_by'] = \Auth::user()->id;
                        $data['participate_updated_by'] = \Auth::user()->id;



                        $campaign_participate_data['participate_campaign_id']=$campaign_id;
                        $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                        $campaign_participate_data['campaign_participate_mobile']=$request->input('participate_mobile');
                        $campaign_participate_data['campaign_participate_occupation']=$request->input('participate_occupation');
                        $campaign_participate_data['campaign_participate_age']=$request->input('participate_age');
                        $campaign_participate_data['campaign_participate_district']=$request->input('participate_district');
                        $campaign_participate_data['campaign_participate_post_code']=$request->input('participate_post_code');
                        $campaign_participate_data['campaign_participate_zone']=$request->input('participate_zone');
                        $campaign_participate_data['campaign_participate_address']=$request->input('participate_address');
                        $campaign_participate_data['participate_prize_amount']=$request->input('participate_prize_amount');
                        $campaign_participate_data['campaign_participate_status']=1;
                        $campaign_participate_data['campaign_participate_created_by'] = \Auth::user()->id;
                        $campaign_participate_data['campaign_participate_updated_by'] = \Auth::user()->id;


                        $participate_insertOrUpdate = \App\Participate::updateOrCreate(
                            [
                                'participate_mobile' => $data['participate_mobile'],
                            ],
                            $data
                        );


                        $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$request->input('participate_mobile'))->first();

                        if(!empty($campaign_participate_info)){

                            $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                        }else{


                            $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                        }


                        // $campaign_participate_insert = \App\CampaignParticipate::updateOrCreate (
                        //     [
                        //         'participate_campaign_id' => $campaign_id,
                        //         'campaign_participate_mobile' => $data['participate_mobile'],

                        //     ],
                        //     $campaign_participate_data
                        // );

                    }

                    $question_answer_data['answer_surveyer_id']=$surveyer_id;
                    $question_answer_data['answer_campaign_id']=$campaign_id;
                    $question_answer_data['answer_question_id']=$question_id;
                    $question_answer_data['answer_participate_mobile']=$request->input('participate_mobile');
                    // $question_answer_data['question_answer_type']=$request->input('question_answer_type');
                    $question_answer_data['question_answer_type']='easy';
                    $question_answer_data['question_answer_title']=$request->input('question_answer_title');
                    $question_answer_data['question_answer_option_1']=$request->input('question_option_1');
                    $question_answer_data['question_answer_option_2']=$request->input('question_option_2');
                    $question_answer_data['question_answer_option_3']=$request->input('question_option_3');
                    $question_answer_data['question_answer_option_4']=$request->input('question_option_4');
                    $question_answer_data['question_answer_option_5']=$request->input('question_option_5');
                    $question_answer_data['question_answer_option_6']=$request->input('question_option_6');
                    $question_answer_data['question_answer_option_7']=$request->input('question_option_7');
                    $question_answer_data['question_answer_option_8']=$request->input('question_option_8');
                    $question_answer_data['question_answer_option_9']=$request->input('question_option_9');
                    $question_answer_data['question_answer_option_10']=$request->input('question_option_10');
                    $question_answer_data['question_answer_option_11']=$request->input('question_option_11');
                    $question_answer_data['question_answer_text_value']=$request->input('question_option_new');
                    $question_answer_data['question_answer_status']=0;
                    $question_answer_data['question_answer_created_by'] = \Auth::user()->id;
                    $question_answer_data['question_answer_updated_by'] = \Auth::user()->id;

                    $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$request->input('participate_mobile'))->first();

                    if(!empty($question_answer_info)){

                        $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                    }else{


                        $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$request->input('participate_mobile'))->first();

                        if(!empty($participate_info)){

                            $participate_points=($participate_info->participate_total_earn_points)+($select_question->question_points);

                            $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',$request->input('participate_mobile'))->update(array( 'participate_total_earn_points' => $participate_points));

                            if(!$participate_point_update){
                                $error=1;
                            }
                        }

                        $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                    }

                   
                    // $question_answer_insert = \App\QuestionAnswer::updateOrCreate(
                    //     [
                    //         'answer_participate_mobile' => $question_answer_data['answer_participate_mobile'],
                    //         'answer_question_id' => $question_id,
                    //     ],
                    //     $question_answer_data
                    // );



                    if(!$participate_insertOrUpdate || !$campaign_participate_insertOrUpdate || !$question_answer_insertOrUpdate){
                        $error=1;
                    }


                    if(!isset($error)){
                        \App\System::EventLogWrite('insert,participate_tbl',json_encode($data));
                        \App\System::EventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                        \App\System::EventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                        \DB::commit();

                        
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }



                });

                return redirect()->to('/all/question/answer/'.$participate_mobile.'/'.$surveyer_id.'/'.$campaign_id.'/'.$question_next_position)->with('message','Question Answer Successfully');




            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend');
            }

        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }
    }




    /********************************************
    ##  QuestionAnswerStore
     *********************************************/
    public function QuestionAnswerStore(Request $request, $surveyer_id, $campaign_id, $question_position)
    {

        $v = \Validator::make($request->all(), [
            /*'participate_mobile' => 'required',
            'question_title' => 'required',
            'question_type' => 'required',
            'question_campaign_name' => 'required',
            'question_campaign_id' => 'required',
            'question_position' => 'required',
            'question_special' => 'required',
            'question_option_1' => 'required',
            'question_option_2' => 'required',
            'question_option_3' => 'required',
            'question_points' => 'required',*/
        ]);


        if($v->passes()){

            try{
            
                $surveyer_id = $request->input('answer_surveyer_id');
                $campaign_id = $request->input('answer_campaign_id');
                $question_position = $request->input('answer_question_position');
                $question_next_position = $question_position + 1;
                $next_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_next_position)->where('question_status','1')->orderby('id','desc')->first();
                $total_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                $participate_mobile = $request->input('campaign_participate_mobile');

                $success = \DB::transaction(function () use($request) {

                    $surveyer_id = $request->input('answer_surveyer_id');
                    $campaign_id = $request->input('answer_campaign_id');
                    $question_position = $request->input('answer_question_position');
                    $participate_mobile = $request->input('campaign_participate_mobile');

                    $select_surveyer = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
                    $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
                    $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                    $all_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();

                    $question_id = $select_question->id;


                    if($question_position != 1){


                        $question_answer_data['answer_campaign_id']=$campaign_id;
                        $question_answer_data['answer_surveyer_id']=$surveyer_id;
                        $question_answer_data['answer_question_id']=$question_id;
                        $question_answer_data['answer_participate_mobile']=$request->input('campaign_participate_mobile');
                        // $question_answer_data['question_answer_type']=$request->input('question_answer_type');
                        $question_answer_data['question_answer_type']='easy';
                        $question_answer_data['question_answer_title']=$request->input('question_answer_title');
                        $question_answer_data['question_answer_option_1']=$request->input('question_option_1');
                        $question_answer_data['question_answer_option_2']=$request->input('question_option_2');
                        $question_answer_data['question_answer_option_3']=$request->input('question_option_3');
                        $question_answer_data['question_answer_option_4']=$request->input('question_option_4');
                        $question_answer_data['question_answer_option_5']=$request->input('question_option_5');
                        $question_answer_data['question_answer_option_6']=$request->input('question_option_6');
                        $question_answer_data['question_answer_option_7']=$request->input('question_option_7');
                        $question_answer_data['question_answer_option_8']=$request->input('question_option_8');
                        $question_answer_data['question_answer_option_9']=$request->input('question_option_9');
                        $question_answer_data['question_answer_option_10']=$request->input('question_option_10');
                        $question_answer_data['question_answer_option_11']=$request->input('question_option_11');
                        $question_answer_data['question_answer_text_value']=$request->input('question_option_new');
                        $question_answer_data['question_answer_status']=0;
                        $question_answer_data['question_answer_created_by'] = \Auth::user()->id;
                        $question_answer_data['question_answer_updated_by'] = \Auth::user()->id;

                        $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$participate_mobile)->first();
                        
                        if(!empty($question_answer_info)){

                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                        }else{


                            $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();

                            if(!empty($participate_info)){

                                $participate_points=($participate_info->participate_total_earn_points)+($select_question->question_points);

                                $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->update(array( 'participate_total_earn_points' => $participate_points));

                                if(!$participate_point_update){
                                    $error=1;
                                }
                            }

                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                        }

                       
                        // $question_answer_insert = \App\QuestionAnswer::updateOrCreate(
                        //     [
                        //         'answer_participate_mobile' => $question_answer_data['answer_participate_mobile'],
                        //         'answer_question_id' => $question_id,
                        //     ],
                        //     $question_answer_data
                        // );


                        if(!$question_answer_insertOrUpdate){
                            $error=1;
                        }

                        if(!isset($error)){
                            \App\System::EventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                            \DB::commit();
                            
                        }else{
                            \DB::rollback();
                            throw new Exception("Error Processing Request", 1);
                        }

                        // return redirect()->back()->with('message','Question Created Successfully');

                    }else{
                        return redirect()->to('/question/answer/'.$surveyer_id.'/'.$campaign_id.'/1')->with('message','First Question Answer');
                     }

                });

                if(!empty($next_question) && $total_question >= $question_next_position){
                    return redirect()->to('/all/question/answer/'.$participate_mobile.'/'.$surveyer_id.'/'.$campaign_id.'/'. $question_next_position)->with('message','Question Answer Successfully');
                }else{
                    return redirect()->to('/participate/campaign/list/')->with('message','Camapaign Participate Successfully');
                }


            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend');
            }
        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }
    }



    /********************************************
    ## Change publish status for individual.
     *********************************************/
    public function ChangePublishStatus($id, $status)
    {
        //check if this questions has any content published or not
        $content_exists =\DB::table('question_answer_tbl')->where('id',$id)->first();
        if(!empty($content_exists))
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['question_answer_status']=1;
            } else{
                $data['question_answer_status']=0;
            }
            $update=\DB::table('question_answer_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,question_answer_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,question_answer_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this questions. Please upload and publish any content to publish this content.';
        }

    }


    /********************************************
    ## Change validate status for individual.
     *********************************************/
    public function ChangeValidateStatus($id, $status)
    {
        //check if this questions has any content Validate or not
        $content_exists =\DB::table('question_answer_tbl')->where('id',$id)->first();
        if(!empty($content_exists))
        {
            $now = date('Y-m-d H:i:s');
            if($status=='yes'){
                $data['question_answer_validate']='yes';
            } else{
                $data['question_answer_validate']='no';
            }
            $update=\DB::table('question_answer_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Validate updated successfully.';
                \App\System::EventLogWrite('update,question_answer_validate|Validate updated successfully.',$id);
            } else {
                echo 'Validate did not update.';
                \App\System::EventLogWrite('update,question_answer_validate|Validate did not updated.',$id);
            }
        } else{
            echo 'There is no validate content for this questions. Please upload and validate any content to validate this content.';
        }

    }


    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['edit'] = \DB::table('question_tbl')->where('id', $id)->first();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['all_campaign'] = \DB::table('campaign_tbl')->where('campaign_status','1')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'question_title' => 'required',
            'question_type' => 'required',
            'question_campaign_name' => 'required',
            'question_campaign_id' => 'required',
            'question_position' => 'required',
            'question_special' => 'required',
            'question_option_1' => 'required',
            'question_option_2' => 'required',
            'question_option_3' => 'required',
            'question_points' => 'required',
        ]);

        if($v->passes()){

            try
            {

                $question_data= \DB::table('question_tbl')->where('id', $id)->first();

                $data['question_title']=$request->input('question_title');
                $data['question_type']=$request->input('question_type');
                $data['question_campaign_name']=$request->input('question_campaign_name');
                $data['question_campaign_id']=$request->input('question_campaign_id');
                $data['question_position']=$request->input('question_position');
                $data['question_special']=$request->input('question_special');
                $data['question_option_1']=$request->input('question_option_1');
                $data['question_option_2']=$request->input('question_option_2');
                $data['question_option_3']=$request->input('question_option_3');
                $data['question_option_4']=$request->input('question_option_4');
                $data['question_option_5']=$request->input('question_option_5');
                $data['question_option_6']=$request->input('question_option_6');
                $data['question_option_7']=$request->input('question_option_7');
                $data['question_option_8']=$request->input('question_option_8');
                $data['question_option_9']=$request->input('question_option_9');
                $data['question_option_10']=$request->input('question_option_10');
                $data['question_option_11']=$request->input('question_option_11');
                $data['question_option_new']=$request->input('question_option_new');
                $data['question_points']=$request->input('question_points');
                // $data['question_published_date']='';
                $data['question_updated_by'] = \Auth::user()->id;

                $update=\DB::table('question_tbl')->where('id', $id)->update($data);

                \App\System::EventLogWrite('update,question_tbl',json_encode($data));

                return redirect()->back()->with('message','Content Updated Successfully !!');

            }catch (\Exception $e){

                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in Content Update !!');
            }
        }else return redirect()->back()->withErrors($v)->withInput();
    }

    /********************************************
    ## Delete
     *********************************************/
    public function Delete($id)
    {
        $delete = \DB::table('question_tbl')
            ->where('id',$id)
            ->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,question_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,question_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }





    /********************************************
    ##  ParticipateQuestionAnswer View
     *********************************************/
    public function ParticipateQuestionAnswer($campaign_participate_mobile, $campaign_id, $question_position)
    {

        $data['select_campaign'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
        $data['select_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
        $data['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();
        $total_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

        $data['all_district']=\App\Common::AllDistrict();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['campaign_participate_mobile'] = $campaign_participate_mobile;
        $data['campaign_id'] = $campaign_id;
        $data['question_position'] = $question_position;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.participate-question-answer',$data);
    }

    /********************************************
    ##  ParticipateQuestionAnswerStore
     *********************************************/
    public function ParticipateQuestionAnswerStore(Request $request, $campaign_id, $question_position)
    {

        $v = \Validator::make($request->all(), [
            /*'participate_name' => 'required',
            'participate_email' => 'required|email',
            'participate_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
            'participate_age' => 'required',
            'participate_join_date' => 'required',
            'participate_district' => 'required',
            'participate_post_code' => 'required',
            'participate_address' => 'required',
            'participate_nid' => 'required',
            'participate_gender' => 'required',
            'participate_religion' => 'required',
            'participate_occupation' => 'required',*/
        ]);


        if($v->passes()){


            try{

                $answer_campaign_id=$request->input('answer_campaign_id');
                $campaign_participate_mobile=$request->input('campaign_participate_mobile');
                $answer_question_position = $request->input('answer_question_position');
                $question_next_position = $answer_question_position + 1;


                $next_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_position',$question_next_position)->where('question_status','1')->orderby('id','desc')->first();

                $total_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();



                $success = \DB::transaction(function () use($request, $campaign_participate_mobile, $answer_question_position, $question_next_position, $next_question, $total_question) {

                    if(!empty(\Auth::user()->surveyer_id)){
                        $surveyer_id = \Auth::user()->surveyer_id;
                    }else{
                        $surveyer_id ='';
                    }

                    $campaign_id = $request->input('answer_campaign_id');
                    $question_position = $request->input('answer_question_position');
                    $question_next_position = $question_position + 1;
                    $participate_mobile=$request->input('campaign_participate_mobile');


                    $select_participate = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->first();

                    $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
                    $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                    $question_id = $select_question->id;

                    $all_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();


                    if(isset($select_question) && (($select_question->question_position) == 1)){

                        $question_id = $select_question->id;


                        $campaign_participate_data['participate_campaign_id']=$campaign_id;
                        $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                        $campaign_participate_data['campaign_participate_mobile']=$campaign_participate_mobile;
                        $campaign_participate_data['campaign_participate_occupation']=$select_participate->participate_occupation;
                        $campaign_participate_data['campaign_participate_age']=$select_participate->participate_age;
                        $campaign_participate_data['campaign_participate_district']=$select_participate->participate_district;
                        $campaign_participate_data['campaign_participate_post_code']=$select_participate->participate_post_code;
                        $campaign_participate_data['campaign_participate_zone']=$select_participate->participate_zone;
                        $campaign_participate_data['campaign_participate_address']=$select_participate->participate_address;
                        $campaign_participate_data['participate_prize_amount']=$request->input('participate_prize_amount');
                        $campaign_participate_data['campaign_participate_status']=1;
                        // $campaign_participate_data['campaign_participate_created_by'] = \Auth::user()->id;
                        // $campaign_participate_data['campaign_participate_updated_by'] = \Auth::user()->id;




                        $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->first();

                        if(!empty($campaign_participate_info)){

                            $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                        }else{

                            $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                        }

                        if(!$campaign_participate_insertOrUpdate){
                            $error=1;
                        }

                        if(!isset($error)){
                            \App\System::EventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                        }


                    }

                    if(!empty(\Auth::user()->surveyer_id)){
                        $question_answer_data['answer_surveyer_id']=\Auth::user()->surveyer_id;
                    }

                    $question_answer_data['answer_campaign_id']=$campaign_id;
                    $question_answer_data['answer_question_id']=$question_id;
                    $question_answer_data['answer_participate_mobile']=$campaign_participate_mobile;
                    $question_answer_data['question_answer_type']=$select_question->question_type;
                    $question_answer_data['question_answer_title']=$request->input('question_answer_title');
                    $question_answer_data['question_answer_option_1']=$request->input('question_option_1');
                    $question_answer_data['question_answer_option_2']=$request->input('question_option_2');
                    $question_answer_data['question_answer_option_3']=$request->input('question_option_3');
                    $question_answer_data['question_answer_option_4']=$request->input('question_option_4');
                    $question_answer_data['question_answer_option_5']=$request->input('question_option_5');
                    $question_answer_data['question_answer_option_6']=$request->input('question_option_6');
                    $question_answer_data['question_answer_option_7']=$request->input('question_option_7');
                    $question_answer_data['question_answer_option_8']=$request->input('question_option_8');
                    $question_answer_data['question_answer_option_9']=$request->input('question_option_9');
                    $question_answer_data['question_answer_option_10']=$request->input('question_option_10');
                    $question_answer_data['question_answer_option_11']=$request->input('question_option_11');
                    $question_answer_data['question_answer_text_value']=$request->input('question_option_new');
                    $question_answer_data['question_answer_status']=0;
                    // $question_answer_data['question_answer_created_by'] = \Auth::user()->id;
                    // $question_answer_data['question_answer_updated_by'] = \Auth::user()->id;

                    $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$campaign_participate_mobile)->first();

                    if(!empty($question_answer_info)){

                        $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                    }else{

                        
                        
                        $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->first();

                        if(!empty($participate_info)){

                            $participate_points=($participate_info->participate_total_earn_points)+($select_question->question_points);

                            $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->update(array( 'participate_total_earn_points' => $participate_points));

                            if(!$participate_point_update){
                                $error=1;
                            }
                        }


                        $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                    }



                    if(!$question_answer_insertOrUpdate){
                        $error=1;
                    }


                    if(!isset($error)){

                        \App\System::EventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                        \DB::commit();

                        
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }



                });



                if(!empty($next_question)){

                    return redirect()->to('/participate/question/answer/'.$campaign_participate_mobile.'/'.$answer_campaign_id.'/'.$question_next_position)->with('message','Question Answer Successfully');

                }else{
                    return redirect()->to('/participate/campaign/list/')->with('message','Camapaign Participate Successfully');
                }

                

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend');
            }

        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }
    }





    /********************************************
    ## QuestionAnswerDelete
     *********************************************/
    public function QuestionAnswerDelete($id)
    {

        $question_answer_info = \DB::table('question_answer_tbl')->where('id',$id)->delete();
        if($question_answer_info) {
            \App\System::EventLogWrite('delete,question_answer_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,question_answer_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }



    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getAllQuestionContentCountdown()
    {

        try{

            if(isset($_GET['search_campaign_id'])){

                $target_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->first();
                $data['target_info'] =  $target_info;

                if(!empty($data['target_info'])){

                    $report_date =  date('Y-m-d');
                    $start_date = isset($data['target_info']->campaign_start_date)? $data['target_info']->campaign_start_date : '';
                    $end_date = isset($data['target_info']->campaign_end_date)? $data['target_info']->campaign_end_date : '';
                    $today=date_create($report_date);
                    $from=date_create($start_date);
                    $to=date_create($end_date);

                    $ago_diff=date_diff($from,$today);
                    $data['ago'] = $ago_diff->format("%a");

                    $left_diff=date_diff($today,$to);
                    if($end_date > $report_date){ $left = $left_diff->format("%a"); }else{ $left = 0; }
                    $data['left'] = $left;

                    $data['report_date'] = $report_date;
                    $data['total_num_of_surveyer'] =  \App\Surveyer::count();


                    $total_assign_surveyer =  \App\SurveyerAssign::where('assign_campaign_id', $_GET['search_campaign_id'])->count();

                    $data['total_assign_surveyer'] = $total_assign_surveyer;

                    $total_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->count();

                    $data['total_participate'] = $total_participate;

                    $total_individual_participant =  \App\CampaignParticipate::where('participate_campaign_id', $_GET['search_campaign_id'])
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','=',Null)
                        ->count();

                    $data['total_individual_participant'] = $total_individual_participant;


                    $total_valid_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        // ->where('complete_participation', "1")
                        ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
                        ->count();

                    $data['total_valid_participate'] = $total_valid_participate;


                    $total_field_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','!=',Null)
                        ->count();

                    $data['total_field_participate'] = $total_field_participate;


                    $total_anonymous_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
                        ->count();

                    $data['total_anonymous_participate'] = $total_anonymous_participate;


                    $total_hidden_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('campaign_participate_tbl.disclose_name','1')
                        ->count();

                    $data['total_hidden_participate'] = $total_hidden_participate;

                    $numberOfQuestions = \DB::table('question_answer_tbl')
                        ->where(function($query){
                            if(isset($_GET['search_campaign_id'])){
                                $query->where(function ($q){
                                    $q->where('answer_campaign_id', $_GET['search_campaign_id']);
                                });
                            }
                        })
                        ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
                        ->groupBy('answer_question_id','question_answer_title')
                        ->get();

                    $data["numberOfQuestions"]=$numberOfQuestions;



                    $question_summery =array();
                    $all_question_info= \DB::table('question_tbl')
                        ->where('question_campaign_id',$_GET['search_campaign_id'])
                        ->whereNotIn('answer_type',array('audio','text'))
                        ->get();

                    if(!empty($all_question_info)){
                        foreach ($all_question_info as $key => $value) {

                            $answer_question_id = $value->id;
                            $question_info= \DB::table('question_tbl')
                                ->where('id',$answer_question_id)->first();
                            $data['question_info'] = $question_info;

                            $total_content= \DB::table('question_answer_tbl')
                                ->where('answer_question_id',$answer_question_id)->count();
                            $data['total_content'] = $total_content;
                            $total_content_check = ($total_content != 0 )? $total_content : 1;
                            $data['total_content_check'] = ($total_content != 0 )? $total_content : 1;

                            $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                            $data['question_answer_option_1'] = $question_answer_option_1;
                            $data['question_option_1'] = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

                            $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                            $data['question_answer_option_2'] = $question_answer_option_2;
                            $data['question_option_2'] = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


                            $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                            $data['question_answer_option_3'] = $question_answer_option_3;
                            $data['question_option_3'] = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";

                            $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                            $data['question_answer_option_4'] = $question_answer_option_4;
                            $data['question_option_4'] = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";



                            $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                            $data['question_answer_option_5'] = $question_answer_option_5;
                            $data['question_option_5'] = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";

                            $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                            $data['question_answer_option_6'] = $question_answer_option_6;
                            $data['question_option_6'] = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";

                            $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                            $data['question_answer_option_7'] = $question_answer_option_7;
                            $data['question_option_7'] = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";

                            $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                            $data['question_answer_option_8'] = $question_answer_option_8;
                            $data['question_option_8'] = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";

                            $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                            $data['question_answer_option_9'] = $question_answer_option_9;
                            $data['question_option_9'] = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

                            $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                            $data['question_answer_option_10'] = $question_answer_option_10;
                            $data['question_option_10'] = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

                            $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                            $data['question_answer_option_11'] = $question_answer_option_11;
                            $data['question_option_11'] = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";


                            $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                            $data['question_answer_text_value'] = $question_answer_text_value;
                            $data['question_option_new'] = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                            $data['answer_question_id'] = $answer_question_id;

                            $question_summery[$key+1] =[
                                'answer_question_id' =>$answer_question_id,
                                'question_title' =>$value->question_title,
                                'question_option_1' =>$value->question_option_1,
                                'question_option_2' =>$value->question_option_2,
                                'question_option_3' =>$value->question_option_3,
                                'question_option_4' =>$value->question_option_4,
                                'question_option_5' =>$value->question_option_5,
                                'question_option_6' =>$value->question_option_6,
                                'question_option_7' =>$value->question_option_7,
                                'question_option_8' =>$value->question_option_8,
                                'question_option_9' =>$value->question_option_9,
                                'question_option_10' =>$value->question_option_10,
                                'question_option_11' =>$value->question_option_11,
                                'question_option_new' =>$value->question_option_new,
                                'total_content_check'=>$total_content_check,
                                'question_answer_option_1'=>$question_answer_option_1,
                                'question_answer_option_2'=>$question_answer_option_2,
                                'question_answer_option_3'=>$question_answer_option_3,
                                'question_answer_option_4'=>$question_answer_option_4,
                                'question_answer_option_5'=>$question_answer_option_5,
                                'question_answer_option_6'=>$question_answer_option_6,
                                'question_answer_option_7'=>$question_answer_option_7,
                                'question_answer_option_8'=>$question_answer_option_8,
                                'question_answer_option_9'=>$question_answer_option_9,
                                'question_answer_option_10'=>$question_answer_option_10,
                                'question_answer_option_11'=>$question_answer_option_11,
                                'question_answer_text_value'=>$question_answer_text_value,
                                'option_1_percent'=>round((($question_answer_option_1 / $total_content_check)*100), 2),
                                'option_2_percent'=>round((($question_answer_option_2 / $total_content_check)*100), 2),
                                'option_3_percent'=>round((($question_answer_option_3 / $total_content_check)*100), 2),
                                'option_4_percent'=>round((($question_answer_option_4 / $total_content_check)*100), 2),
                                'option_5_percent'=>round((($question_answer_option_5 / $total_content_check)*100), 2),
                                'option_6_percent'=>round((($question_answer_option_6 / $total_content_check)*100), 2),
                                'option_7_percent'=>round((($question_answer_option_7 / $total_content_check)*100), 2),
                                'option_8_percent'=>round((($question_answer_option_8 / $total_content_check)*100), 2),
                                'option_9_percent'=>round((($question_answer_option_9 / $total_content_check)*100), 2),
                                'option_10_percent'=>round((($question_answer_option_10 / $total_content_check)*100), 2),
                                'option_11_percent'=>round((($question_answer_option_11 / $total_content_check)*100), 2),
                                'optional_percent'=>round((($question_answer_text_value / $total_content_check)*100), 2),
                            ];


                        }
                    }


                    $data['question_summery'] = $question_summery;

                    if ($target_info->campaign_for=='surveyer'){
                        $total_participate_count = $total_field_participate;
                    }elseif ($target_info->campaign_for=='individual'){
                        $total_participate_count = $total_valid_participate;
                    }else{
                        $total_participate_count = $total_participate;
                    }

                    $target_user = isset($target_info->campaign_target_user)? $target_info->campaign_target_user : 1;
                    $total_count_participate = isset($total_participate_count) && ($total_participate_count != 0)? $total_participate_count : 0;
                    // $data['response_rate'] = round((($target_user / $total_count_participate)*100), 2);
                    $data['response_rate'] = round((($total_count_participate / $target_user)*100), 2);
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.question-answer.countdown2',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ## Show the list of all Text Question Report
     *********************************************/
    public function textQuestionReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id']) && !empty($_GET['search_text'])){

                $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->first();

                $campaign_id= isset($select_campaign_info->id)? $select_campaign_info->id : 0;

                $question_info= \DB::table('question_tbl')
                                ->where('question_campaign_id', $campaign_id)
                                ->where('id', $_GET['search_question_id'])
                                ->where('answer_type','text')
                                ->first();

                if(!empty($question_info)){

                    $question_summery =array();

                    $answer_question_id = $question_info->id;

                    $data['question_info'] = $question_info;
                    $data['campaign_info'] = $select_campaign_info;

                    $total_content= \DB::table('question_answer_tbl')
                        ->where('answer_question_id',$answer_question_id)
                        ->where('question_answer_text_value', 'like', '%'.$_GET['search_text'].'%')
                        ->count();

                    $data['total_content'] = $total_content;

                    $data['list'] = $question_summery;

                }else{
                    return redirect()->back()->with('errormessage','Invalid campaign or invalid text question.');
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.analytic-report.text-answer-report',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ##  AjaxGetTextQuestion
     *********************************************/
    public function AjaxGetTextQuestion($campaign)
    {
//        return $campaign;

        $data['question_info'] =  \App\Question::where('question_campaign_id',$campaign)
                                                ->where('answer_type','text')
                                                ->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
//        return $data;
        return view('pages.analytic-report.ajax-text-question',$data);
    }

    /********************************************
    ## CampaignExcelReport
     *********************************************/
    public function CampaignExcelReportNew($campaign_id)
    {

        $data['report_date'] =  date('Y-m-d');

        $data['campaign_info'] =  \App\Campaign::where('id',$campaign_id)->first();

        $data['total_assign_surveyer'] = \App\SurveyerAssign::where('assign_campaign_id', $campaign_id)->count();

        $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
            ->count();

        $total_participate_check = ($total_participate != 0 )? $total_participate : 1;
        $data['total_participate'] = $total_participate;


        $total_valid_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
            ->where('complete_participation', "1")
            // ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
            ->count();

        $data['total_valid_participate'] = $total_valid_participate;


        $total_anonymous_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
            ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
            ->count();

        $data['total_anonymous_participate'] = $total_anonymous_participate;


        $total_hidden_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
            ->where('campaign_participate_tbl.disclose_name','1')
            ->count();

        $data['total_hidden_participate'] = $total_hidden_participate;

        $numberOfQuestions = \DB::table('question_answer_tbl')
            ->where(function($query){
                if(isset($campaign_id)){
                    $query->where(function ($q){
                        $q->where('answer_campaign_id', $campaign_id);
                    });
                }
            })
            ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
            ->groupBy('answer_question_id','question_answer_title')
            ->get();

        $data["numberOfQuestions"]=$numberOfQuestions;


        $question_details_info =array();

        $all_question_info= \DB::table('question_tbl')
            ->where('question_campaign_id',$campaign_id)
            ->whereNotIn('answer_type',array('audio','text'))
            ->orderby('question_position', 'ASC')
            ->get();

        if(!empty($all_question_info)){
            foreach ($all_question_info as $key => $value) {

                $answer_question_id = $value->id;

                $total_content= \DB::table('question_answer_tbl')
                    ->where('answer_question_id',$answer_question_id)->count();
                $total_content_check = ($total_content != 0 )? $total_content : 1;

                $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();

                $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();

                $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();

                $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();

                $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();

                $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();

                $option_1_percent = round((($question_answer_option_1 / $total_content_check)*100), 2);
                $option_2_percent = round((($question_answer_option_2 / $total_content_check)*100), 2);
                $option_3_percent = round((($question_answer_option_3 / $total_content_check)*100), 2);
                $option_4_percent = round((($question_answer_option_4 / $total_content_check)*100), 2);
                $option_5_percent = round((($question_answer_option_5 / $total_content_check)*100), 2);
                $option_6_percent = round((($question_answer_option_6 / $total_content_check)*100), 2);
                $option_7_percent = round((($question_answer_option_7 / $total_content_check)*100), 2);
                $option_8_percent = round((($question_answer_option_8 / $total_content_check)*100), 2);
                $option_9_percent = round((($question_answer_option_9 / $total_content_check)*100), 2);
                $option_10_percent = round((($question_answer_option_10 / $total_content_check)*100), 2);
                $option_11_percent = round((($question_answer_option_11 / $total_content_check)*100), 2);
                $optional_percent = round((($question_answer_text_value / $total_content_check)*100), 2);

                $question_details_info[]=array(
                    'question_campaign_name' => $value->question_campaign_name,
                    'question_title' => $value->question_title,
                    'total_content' => $total_content,
                    'total_content_check' => $total_content_check,
                    'question_option_1' => $value->question_option_1,
                    'question_option_2' => $value->question_option_2,
                    'question_option_3' => $value->question_option_3,
                    'question_option_4' => $value->question_option_4,
                    'question_option_5' => $value->question_option_5,
                    'question_option_6' => $value->question_option_6,
                    'question_option_7' => $value->question_option_7,
                    'question_option_8' => $value->question_option_8,
                    'question_option_9' => $value->question_option_9,
                    'question_option_10' => $value->question_option_10,
                    'question_option_11' => $value->question_option_11,
                    'question_text_value' => $value->question_option_new,
                    'question_answer_option_1' => $question_answer_option_1,
                    'question_answer_option_2' => $question_answer_option_2,
                    'question_answer_option_3' => $question_answer_option_3,
                    'question_answer_option_4' => $question_answer_option_4,
                    'question_answer_option_5' => $question_answer_option_5,
                    'question_answer_option_6' => $question_answer_option_6,
                    'question_answer_option_7' => $question_answer_option_7,
                    'question_answer_option_8' => $question_answer_option_8,
                    'question_answer_option_9' => $question_answer_option_9,
                    'question_answer_option_10' => $question_answer_option_10,
                    'question_answer_option_11' => $question_answer_option_11,
                    'question_answer_text_value' => $question_answer_text_value,
                    'option_1_percent' => $option_1_percent,
                    'option_2_percent' => $option_2_percent,
                    'option_3_percent' => $option_3_percent,
                    'option_4_percent' => $option_4_percent,
                    'option_5_percent' => $option_5_percent,
                    'option_6_percent' => $option_6_percent,
                    'option_7_percent' => $option_7_percent,
                    'option_8_percent' => $option_8_percent,
                    'option_9_percent' => $option_9_percent,
                    'option_10_percent' => $option_10_percent,
                    'option_11_percent' => $option_11_percent,
                    'optional_percent' => $optional_percent,
                );

            }
        }

        $data['question_details_info'] = $question_details_info;

        $data['page_title'] = $this->page_title;
        // return view('excelsheet.pages.admin-campaign-report',$data);
        // return view('excelsheet.pages.admin-excel',$data);
//        echo '<pre>';print_r($data);exit;
//        return $data;

        $sheet_name = time().'_campaign';

        return Excel::download(new ExportReport($data), 'Report.xlsx');


        /*return view('excelsheet.pages.admin-excel',compact('data'));
        return \Excel::create($sheet_name, function($excel)  use($data) {
          $excel->sheet('Sheet 1', function($sheet) use($data) {
            // $sheet->loadView('excelsheet.pages.admin-campaign-report',$data);
            $sheet->loadView('excelsheet.pages.admin-excel',$data);
          });
        })->export('xlsx');*/

    }






}
