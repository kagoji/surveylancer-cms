<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CampaignCountdownSummery;
use Exception;
use File;
use Db;

class AnalyticReportController extends Controller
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
    ##  AjaxGetQuestion
     *********************************************/
    public function AjaxGetQuestion($campaign)
    {

        $data['question_info'] =  \App\Question::where('question_campaign_id',$campaign)->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.analytic-report.ajax-question',$data);
    }

    /********************************************
    ## Show the list of all Nps Report
     *********************************************/
    public function NpsReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){

                $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->first();

                $question_info= \DB::table('question_tbl')
                                ->where('id', $_GET['search_question_id'])
                                ->whereNotIn('answer_type',array('audio','text'))
                                ->first();

                if(!empty($question_info)){

            		$question_summery =array();

                    $answer_question_id = $question_info->id;

                    $data['question_info'] = $question_info;
                    $data['campaign_info'] = $select_campaign_info;

                    $total_content= \DB::table('question_answer_tbl')
                        ->where('answer_question_id',$answer_question_id)
                        ->count();
                    $data['total_content'] = $total_content;
                    $total_check_content = ($total_content != 0 )? $total_content : 1;
                    $data['total_check_content'] = ($total_content != 0 )? $total_content : 1;


                    $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                    $question_option_1 = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

                    $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                    $question_option_2 = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


                    $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                    $question_option_3 = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";


                    $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                    $question_option_4 = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";

                    $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                    $question_option_5 = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


                    $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                    $question_option_6 = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


                    $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                    $question_option_7 = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


                    $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                    $question_option_8 = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


                    $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                    $question_option_9 = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

                    $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                    $question_option_10 = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

                    $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                    $question_option_11 = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";

                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_promoters = $question_answer_option_1;
                    $number_of_detractors = $question_answer_option_3;
                    $number_of_responses = $total_check_content;
                    $first_part = $question_answer_option_10 + $question_answer_option_11;
                    $second_part = $question_answer_option_1 + $question_answer_option_2 +$question_answer_option_3 + $question_answer_option_4 +$question_answer_option_5 + $question_answer_option_6 + $question_answer_option_7;
                    $nps_value = ($first_part - $second_part);
                    // $nps_value = ($question_answer_option_1 - $question_answer_option_3);
                    $nps_percent_value = round((($nps_value/$number_of_responses)*100), 2);

                    $question_summery =[
                        'answer_question_id' =>$answer_question_id,
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_5' =>$question_option_5,
                        'question_option_6' =>$question_option_6,
                        'question_option_7' =>$question_option_7,
                        'question_option_8' =>$question_option_8,
                        'question_option_9' =>$question_option_9,
                        'question_option_10' =>$question_option_10,
                        'question_option_11' =>$question_option_11,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
                        'question_answer_option_1'=>$question_answer_option_1, //a. 9-10
                        'question_answer_option_2'=>$question_answer_option_2, //b. 7 - 8
                        'question_answer_option_3'=>$question_answer_option_3, //c. 0 - 6
                        'question_answer_option_4'=>$question_answer_option_4,
                        'question_answer_option_5'=>$question_answer_option_5,
                        'question_answer_option_6'=>$question_answer_option_6,
                        'question_answer_option_7'=>$question_answer_option_7,
                        'question_answer_option_8'=>$question_answer_option_8,
                        'question_answer_option_9'=>$question_answer_option_9,
                        'question_answer_option_10'=>$question_answer_option_10,
                        'question_answer_option_11'=>$question_answer_option_11,
                        'question_answer_text_value'=>$question_answer_text_value,
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                        'option_5_percent'=>round((($question_answer_option_5 / $total_check_content)*100), 2),
                        'option_6_percent'=>round((($question_answer_option_6 / $total_check_content)*100), 2),
                        'option_7_percent'=>round((($question_answer_option_7 / $total_check_content)*100), 2),
                        'option_8_percent'=>round((($question_answer_option_8 / $total_check_content)*100), 2),
                        'option_9_percent'=>round((($question_answer_option_9 / $total_check_content)*100), 2),
                        'option_10_percent'=>round((($question_answer_option_10 / $total_check_content)*100), 2),
                        'option_11_percent'=>round((($question_answer_option_11 / $total_check_content)*100), 2),
                        'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
                        'nps_value'=>$nps_value,
                        'nps_percent_value'=>$nps_percent_value,

                    ];


            		$data['question_summery'] = $question_summery;
            		$data['list'] = $question_summery;

                }else{
            		return redirect()->back()->with('errormessage','This is not nps question.');
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.analytic-report.nps',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ## Show the list of all Ces Report
     *********************************************/
    public function CesReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){

                $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->first();

                $question_info= \DB::table('question_tbl')
                                ->where('id', $_GET['search_question_id'])
                                ->whereNotIn('answer_type',array('audio','text'))
                                ->first();

                if(!empty($question_info)){

            		$question_summery =array();

                    $answer_question_id = $question_info->id;

                    $data['question_info'] = $question_info;
                    $data['campaign_info'] = $select_campaign_info;

                    $total_content= \DB::table('question_answer_tbl')
                        ->where('answer_question_id',$answer_question_id)
                        ->count();
                    $data['total_content'] = $total_content;
                    $total_check_content = ($total_content != 0 )? $total_content : 1;
                    $data['total_check_content'] = ($total_content != 0 )? $total_content : 1;


                    $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                    $question_option_1 = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

                    $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                    $question_option_2 = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


                    $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                    $question_option_3 = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";


                    $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                    $question_option_4 = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";


                    $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                    $question_option_5 = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


                    $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                    $question_option_6 = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


                    $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                    $question_option_7 = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


                    $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                    $question_option_8 = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


                    $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                    $question_option_9 = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

                    $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                    $question_option_10 = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

                    
                    $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                    $question_option_11 = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";

                    
                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_responses = $total_check_content;
                    /*$first_customer_score= $question_answer_option_1*1;
                    $second_customer_score= $question_answer_option_2*2;
                    $third_customer_score= $question_answer_option_3*3;
                    $fourth_customer_score= $question_answer_option_4*4;
                    $fifth_customer_score= $question_answer_option_5*5;
                    $sixth_customer_score= $question_answer_option_6*6;
                    $seven_customer_score= $question_answer_option_7*7;*/
                    // multiply bad hobe

                    $first_customer_score= $question_answer_option_1;
                    $second_customer_score= $question_answer_option_2;
                    $third_customer_score= $question_answer_option_3;
                    $fourth_customer_score= $question_answer_option_4;
                    $fifth_customer_score= $question_answer_option_5;
                    $sixth_customer_score= $question_answer_option_6;
                    $seven_customer_score= $question_answer_option_7;

                    $difficult = round(((($question_answer_option_1+$question_answer_option_2+$question_answer_option_3) / $number_of_responses)*100), 2);
                    $moderate = round(((($question_answer_option_4+$question_answer_option_5) / $number_of_responses)*100), 2);
                    $easy = round(((($question_answer_option_6+$question_answer_option_7) / $number_of_responses)*100), 2);

                    $total_customer_score= $first_customer_score+$second_customer_score+$third_customer_score+$fourth_customer_score+$fifth_customer_score+$sixth_customer_score+$seven_customer_score;
                    $ces_value = round(($total_customer_score / $number_of_responses) ,2);

                    $question_summery =[
                        'answer_question_id' =>$answer_question_id,
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_5' =>$question_option_5,
                        'question_option_6' =>$question_option_6,
                        'question_option_7' =>$question_option_7,
                        'question_option_8' =>$question_option_8,
                        'question_option_9' =>$question_option_9,
                        'question_option_10' =>$question_option_10,
                        'question_option_11' =>$question_option_11,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
                        'question_answer_option_1'=>$question_answer_option_1, //a. 3
                        'question_answer_option_2'=>$question_answer_option_2, //b. 2
                        'question_answer_option_3'=>$question_answer_option_3, //c. 1
                        'question_answer_option_4'=>$question_answer_option_4,
                        'question_answer_option_5'=>$question_answer_option_5,
                        'question_answer_option_6'=>$question_answer_option_6,
                        'question_answer_option_7'=>$question_answer_option_7,
                        'question_answer_option_8'=>$question_answer_option_8,
                        'question_answer_option_9'=>$question_answer_option_9,
                        'question_answer_option_10'=>$question_answer_option_10,
                        'question_answer_option_11'=>$question_answer_option_11,
                        'question_answer_text_value'=>$question_answer_text_value,
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                        'option_5_percent'=>round((($question_answer_option_5 / $total_check_content)*100), 2),
                        'option_6_percent'=>round((($question_answer_option_6 / $total_check_content)*100), 2),
                        'option_7_percent'=>round((($question_answer_option_7 / $total_check_content)*100), 2),
                        'option_8_percent'=>round((($question_answer_option_8 / $total_check_content)*100), 2),
                        'option_9_percent'=>round((($question_answer_option_9 / $total_check_content)*100), 2),
                        'option_10_percent'=>round((($question_answer_option_10 / $total_check_content)*100), 2),
                        'option_11_percent'=>round((($question_answer_option_11 / $total_check_content)*100), 2),
                        'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
                        'difficult'=>$difficult,
                        'moderate'=>$moderate,
                        'easy'=>$easy,
                        'ces_value'=>$ces_value,
                    ];


            		$data['question_summery'] = $question_summery;
            		$data['list'] = $question_summery;

                }else{
            		return redirect()->back()->with('errormessage','This is not nps question.');
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.analytic-report.ces',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ## Show the list of all Csat Report
     *********************************************/
    public function CsatReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){

                $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->first();

                $question_info= \DB::table('question_tbl')
                                ->where('id', $_GET['search_question_id'])
                                ->whereNotIn('answer_type',array('audio','text'))
                                ->first();

                if(!empty($question_info)){

            		$question_summery =array();

                    $answer_question_id = $question_info->id;

                    $data['question_info'] = $question_info;
                    $data['campaign_info'] = $select_campaign_info;

                    $total_content= \DB::table('question_answer_tbl')
                        ->where('answer_question_id',$answer_question_id)
                        ->count();
                    $data['total_content'] = $total_content;
                    $total_check_content = ($total_content != 0 )? $total_content : 1;
                    $data['total_check_content'] = ($total_content != 0 )? $total_content : 1;


                    $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                    $question_option_1 = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

                    $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                    $question_option_2 = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


                    $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                    $question_option_3 = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";


                    $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                    $question_option_4 = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";


                    $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                    $question_option_5 = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


                    $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                    $question_option_6 = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


                    $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                    $question_option_7 = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


                    $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                    $question_option_8 = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


                    $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                    $question_option_9 = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

                    $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                    $question_option_10 = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

                    $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                    $question_option_11 = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";
                    
                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_responses = $total_check_content;

                    $final_answer = $question_answer_option_4 +$question_answer_option_5;
                    // $csat_value = round((($question_answer_option_1 / $number_of_responses)*100),2);
                    $csat_value = round((($final_answer / $number_of_responses)*100),2);

                    $question_summery =[
                        'answer_question_id' =>$answer_question_id,
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_5' =>$question_option_5,
                        'question_option_6' =>$question_option_6,
                        'question_option_7' =>$question_option_7,
                        'question_option_8' =>$question_option_8,
                        'question_option_9' =>$question_option_9,
                        'question_option_10' =>$question_option_10,
                        'question_option_11' =>$question_option_11,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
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
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                        'option_5_percent'=>round((($question_answer_option_5 / $total_check_content)*100), 2),
                        'option_6_percent'=>round((($question_answer_option_6 / $total_check_content)*100), 2),
                        'option_7_percent'=>round((($question_answer_option_7 / $total_check_content)*100), 2),
                        'option_8_percent'=>round((($question_answer_option_8 / $total_check_content)*100), 2),
                        'option_9_percent'=>round((($question_answer_option_9 / $total_check_content)*100), 2),
                        'option_10_percent'=>round((($question_answer_option_10 / $total_check_content)*100), 2),
                        'option_11_percent'=>round((($question_answer_option_11 / $total_check_content)*100), 2),
                        'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
                        'csat_value'=>$csat_value,

                    ];


            		$data['question_summery'] = $question_summery;
            		$data['list'] = $question_summery;

                }else{
            		return redirect()->back()->with('errormessage','This is not nps question.');
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.analytic-report.csat',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }



    /********************************************
    ## Show the list of all Corelation Report
     *********************************************/
    public function CorelationReport()
    {
        try{

            if(!empty($_GET['search_campaign_id'])){
                $question_answer_option = '';
                $data['all_question_info']= \DB::table('question_tbl')
                                ->where('question_campaign_id', $_GET['search_campaign_id'])
                                ->whereNotIn('answer_type',array('audio','text'))
                                ->get();

                if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id']) && !empty($_GET['independent_question'])){

                    $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->first();

                    $compare_question_info= \DB::table('question_tbl')
                                    ->where('id', $_GET['independent_question'])
                                    ->first();

                    $question_info= \DB::table('question_tbl')
                                    ->where('id', $_GET['search_question_id'])
                                    ->first();

                    if(!empty($question_info)){

                        $question_summery =array();

                        $main_question_id = $question_info->id;
                        $answer_question_id = $compare_question_info->id;
                        $question_answer_option = isset($_GET['search_answer'])? $_GET['search_answer'] : '';
                        $data['question_info'] = $question_info;
                        $data['compare_question_info'] = $compare_question_info;
                        $data['campaign_info'] = $select_campaign_info;

                        $answer_user_info= \App\QuestionAnswer::where('answer_question_id',$main_question_id)
                            ->where('answer_participate_mobile', '!=', '')
                            ->where(function($query) use($question_info, $question_answer_option){
                                if(isset($question_info->question_option_1) && ($question_info->question_option_1 == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_1', $question_answer_option);
                                    });
                                }
                                if(isset($question_info->question_option_2) && (($question_info->question_option_2) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_2', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_3) && (($question_info->question_option_3) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_3', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_4) && (($question_info->question_option_4) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_4', $question_answer_option);
                                    });
                                }
                                
                                if(isset($question_info->question_option_5) && (($question_info->question_option_5) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_5', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_6) && (($question_info->question_option_6) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_6', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_7) && (($question_info->question_option_7) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_7', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_8) && (($question_info->question_option_8) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_8', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_9) && (($question_info->question_option_9) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_9', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_10) && (($question_info->question_option_10) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_10', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_11) && (($question_info->question_option_11) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_11', $question_answer_option);
                                    });
                                }
                            })
                            ->select('question_answer_tbl.answer_participate_mobile')
                            ->orderby('question_answer_tbl.id','desc')
                            ->get()
                            ->toArray();


                        $total_content= \DB::table('question_answer_tbl')
                            ->where('answer_question_id',$main_question_id)
                            ->where('answer_participate_mobile', '!=', '')
                            ->where(function($query) use($question_info, $question_answer_option){
                                if(isset($question_info->question_option_1) && ($question_info->question_option_1 == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_1', $question_answer_option);
                                    });
                                }
                                if(isset($question_info->question_option_2) && (($question_info->question_option_2) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_2', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_3) && (($question_info->question_option_3) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_3', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_4) && (($question_info->question_option_4) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_4', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_5) && (($question_info->question_option_5) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_5', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_6) && (($question_info->question_option_6) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_6', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_7) && (($question_info->question_option_7) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_7', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_8) && (($question_info->question_option_8) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_8', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_9) && (($question_info->question_option_9) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_9', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_10) && (($question_info->question_option_10) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_10', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_11) && (($question_info->question_option_11) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_11', $question_answer_option);
                                    });
                                }
                            })
                            ->count();
                        $data['total_content'] = $total_content;
                        $total_check_content = ($total_content != 0 )? $total_content : 1;
                        $data['total_check_content'] = ($total_content != 0 )? $total_content : 1;


                        $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_1 = isset($compare_question_info->question_option_1)? $compare_question_info->question_option_1 : "Option 1";

                        $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_2 = isset($compare_question_info->question_option_2)? $compare_question_info->question_option_2 : "Option 2";


                        $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_3 = isset($compare_question_info->question_option_3)? $compare_question_info->question_option_3 : "Option 3";

                        $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_4 = isset($compare_question_info->question_option_4)? $compare_question_info->question_option_4 : "Option 4";

                        $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                        $question_option_5 = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


                        $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                        $question_option_6 = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


                        $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                        $question_option_7 = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


                        $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                        $question_option_8 = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


                        $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                        $question_option_9 = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

                        $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                        $question_option_10 = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";
                    
                        $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                        $question_option_11 = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";
                    
                        $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_new = isset($compare_question_info->question_option_new)? $compare_question_info->question_option_new : "Optional";

                        $data['answer_question_id'] = $answer_question_id;

                        $question_summery =[
                            'answer_question_id' =>$answer_question_id,
                            'question_title' =>$question_info->question_title,
                            'question_option_1' =>$question_option_1,
                            'question_option_2' =>$question_option_2,
                            'question_option_3' =>$question_option_3,
                            'question_option_4' =>$question_option_4,
                            'question_option_5' =>$question_option_5,
                            'question_option_6' =>$question_option_6,
                            'question_option_7' =>$question_option_7,
                            'question_option_8' =>$question_option_8,
                            'question_option_9' =>$question_option_9,
                            'question_option_10' =>$question_option_10,
                            'question_option_11' =>$question_option_11,
                            'question_option_new' =>$question_option_new,
                            'total_check_content'=>$total_check_content,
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
                            'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                            'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                            'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                            'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                            'option_5_percent'=>round((($question_answer_option_5 / $total_check_content)*100), 2),
                            'option_6_percent'=>round((($question_answer_option_6 / $total_check_content)*100), 2),
                            'option_7_percent'=>round((($question_answer_option_7 / $total_check_content)*100), 2),
                            'option_8_percent'=>round((($question_answer_option_8 / $total_check_content)*100), 2),
                            'option_9_percent'=>round((($question_answer_option_9 / $total_check_content)*100), 2),
                            'option_10_percent'=>round((($question_answer_option_10 / $total_check_content)*100), 2),
                            'option_11_percent'=>round((($question_answer_option_11 / $total_check_content)*100), 2),
                            'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
                        ];


                        $data['question_summery'] = $question_summery;
                        $data['list'] = $question_summery;

                    }else{
                        return redirect()->back()->with('errormessage','Invalid Question Info.');
                    }

                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.analytic-report.corelation',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ##  AjaxGetAnswer
     *********************************************/
    public function AjaxGetAnswer($question)
    {

        $data['question_info'] =  \App\Question::where('id',$question)->orderby('id','desc')->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.analytic-report.ajax-answer',$data);
    }


    /********************************************
    ## Show the list of all Corelation User details Report
     *********************************************/
    public function CorelationUserDetails($campaign_id, $question_id, $option, $independent_question, $independent_option)
    {
        try{

            if(!empty($campaign_id)){

                if(!empty($campaign_id) && !empty($independent_question)){

                    $select_campaign_info =  \App\Campaign::where('id',$campaign_id)->first();

                    $compare_question_info = \DB::table('question_tbl')
                                    ->where('id', $independent_question)
                                    ->first();

                    $question_info = \DB::table('question_tbl')
                                    ->where('id', $question_id)
                                    ->whereNotIn('answer_type',array('audio','text'))
                                    ->first();

                    if(!empty($question_info)){

                        $question_summery =array();

                        $main_question_id = $question_info->id;
                        $answer_question_id = $compare_question_info->id;
                        $question_answer_option = isset($option)? $option : '';
                        $data['question_info'] = $question_info;
                        $data['compare_question_info'] = $compare_question_info;
                        $data['campaign_info'] = $select_campaign_info;

                        $main_user_info= \App\QuestionAnswer::where('answer_question_id',$main_question_id)
                            ->where('answer_participate_mobile', '!=', '')
                            ->where(function($query) use($question_info, $question_answer_option){
                                if(isset($question_info->question_option_1) && ($question_info->question_option_1 == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_1', $question_answer_option);
                                    });
                                }
                                if(isset($question_info->question_option_2) && (($question_info->question_option_2) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_2', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_3) && (($question_info->question_option_3) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_3', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_4) && (($question_info->question_option_4) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_4', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_5) && (($question_info->question_option_5) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_5', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_6) && (($question_info->question_option_6) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_6', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_7) && (($question_info->question_option_7) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_7', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_8) && (($question_info->question_option_8) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_8', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_9) && (($question_info->question_option_9) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_9', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_10) && (($question_info->question_option_10) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_10', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_11) && (($question_info->question_option_11) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_11', $question_answer_option);
                                    });
                                }
                            })
                            ->select('question_answer_tbl.answer_participate_mobile')
                            ->orderby('question_answer_tbl.id','desc')
                            ->get()
                            ->toArray();



                        $answer_user_info= \App\QuestionAnswer::where('answer_question_id',$independent_question)
                            ->where('answer_participate_mobile', '!=', '')
                            ->whereIn('question_answer_tbl.answer_participate_mobile', $main_user_info)
                            ->where(function($query) use($question_info, $independent_option){
                                if(isset($question_info->question_option_1) && ($question_info->question_option_1 == $independent_option)){
                                    $query->where(function ($q) use($independent_option){
                                        $q->where('question_answer_option_1', $independent_option);
                                    });
                                }
                                if(isset($question_info->question_option_2) && (($question_info->question_option_2) == $independent_option)){
                                    $query->where(function ($q) use($independent_option){
                                        $q->where('question_answer_option_2', $independent_option);
                                    });
                                }

                                if(isset($question_info->question_option_3) && (($question_info->question_option_3) == $independent_option)){
                                    $query->where(function ($q) use($independent_option){
                                        $q->where('question_answer_option_3', $independent_option);
                                    });
                                }

                                if(isset($question_info->question_option_4) && (($question_info->question_option_4) == $independent_option)){
                                    $query->where(function ($q) use($independent_option){
                                        $q->where('question_answer_option_4', $independent_option);
                                    });
                                }

                                if(isset($question_info->question_option_5) && (($question_info->question_option_5) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_5', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_6) && (($question_info->question_option_6) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_6', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_7) && (($question_info->question_option_7) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_7', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_8) && (($question_info->question_option_8) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_8', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_9) && (($question_info->question_option_9) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_9', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_10) && (($question_info->question_option_10) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_10', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_11) && (($question_info->question_option_11) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_11', $question_answer_option);
                                    });
                                }

                            })
                            ->orderby('question_answer_tbl.id','desc')
                            ->get();

                        $data['answer_user_info'] = $answer_user_info;


                    }else{
                        return redirect()->back()->with('errormessage','Invalid Question Info.');
                    }

                }

            }

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.analytic-report.corelation-user-details',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }



    /********************************************
    ## Show the list of all Nps Report
     *********************************************/
    public function RequesterNpsReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){

                $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->where('campaign_requester_mobile', \Auth::user()->user_mobile)->first();

                $question_info= \DB::table('question_tbl')
                                ->where('id', $_GET['search_question_id'])
                                ->whereNotIn('answer_type',array('audio','text'))
                                ->first();

                if(!empty($select_campaign_info) && !empty($question_info)){

                    $question_summery =array();

                    $answer_question_id = $question_info->id;

                    $data['question_info'] = $question_info;

                    $total_content= \DB::table('question_answer_tbl')
                        ->where('answer_question_id',$answer_question_id)
                        ->count();
                    $data['total_content'] = $total_content;
                    $total_check_content = ($total_content != 0 )? $total_content : 1;
                    $data['total_check_content'] = ($total_content != 0 )? $total_content : 1;


                    $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                    $question_option_1 = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

                    $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                    $question_option_2 = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


                    $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                    $question_option_3 = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";


                    $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                    $question_option_4 = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";


                    $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                    $question_option_5 = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


                    $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                    $question_option_6 = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


                    $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                    $question_option_7 = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


                    $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                    $question_option_8 = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


                    $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                    $question_option_9 = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";


                    $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                    $question_option_10 = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";


                    $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                    $question_option_11 = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";


                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_promoters = $question_answer_option_1;
                    $number_of_detractors = $question_answer_option_3;
                    $number_of_responses = $total_check_content;
                    # (10+11) - (1+2+3+4+5+6+7)
                    $first_part = $question_answer_option_10 + $question_answer_option_11;
                    $second_part = $question_answer_option_1 + $question_answer_option_2 +$question_answer_option_3 + $question_answer_option_4 +$question_answer_option_5 + $question_answer_option_6 + $question_answer_option_7;
                    $nps_value = ($first_part - $second_part);
                    // $nps_value = ($question_answer_option_1 - $question_answer_option_3);
                    $nps_percent_value = round((($nps_value/$number_of_responses)*100), 2);

                    $question_summery =[
                        'answer_question_id' =>$answer_question_id,
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_5' =>$question_option_5,
                        'question_option_6' =>$question_option_6,
                        'question_option_7' =>$question_option_7,
                        'question_option_8' =>$question_option_8,
                        'question_option_9' =>$question_option_9,
                        'question_option_10' =>$question_option_10,
                        'question_option_11' =>$question_option_11,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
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
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                        'option_5_percent'=>round((($question_answer_option_5 / $total_check_content)*100), 2),
                        'option_6_percent'=>round((($question_answer_option_6 / $total_check_content)*100), 2),
                        'option_7_percent'=>round((($question_answer_option_7 / $total_check_content)*100), 2),
                        'option_8_percent'=>round((($question_answer_option_8 / $total_check_content)*100), 2),
                        'option_9_percent'=>round((($question_answer_option_9 / $total_check_content)*100), 2),
                        'option_10_percent'=>round((($question_answer_option_10 / $total_check_content)*100), 2),
                        'option_11_percent'=>round((($question_answer_option_11 / $total_check_content)*100), 2),
                        'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
                        'nps_value'=>$nps_value,
                        'nps_percent_value'=>$nps_percent_value,

                    ];


                    $data['question_summery'] = $question_summery;
                    $data['list'] = $question_summery;

                }else{
                    return redirect()->back()->with('errormessage','This is not nps question.');
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_mobile', \Auth::user()->user_mobile)->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-analytic-report.nps',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ## Show the list of all Ces Report
     *********************************************/
    public function RequesterCesReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){

                $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->where('campaign_requester_mobile', \Auth::user()->user_mobile)->first();

                $question_info= \DB::table('question_tbl')
                                ->where('id', $_GET['search_question_id'])
                                ->whereNotIn('answer_type',array('audio','text'))
                                ->first();

                if(!empty($select_campaign_info) && !empty($question_info)){

                    $question_summery =array();

                    $answer_question_id = $question_info->id;

                    $data['question_info'] = $question_info;
                    $data['campaign_info'] = $select_campaign_info;

                    $total_content= \DB::table('question_answer_tbl')
                        ->where('answer_question_id',$answer_question_id)
                        ->count();
                    $data['total_content'] = $total_content;
                    $total_check_content = ($total_content != 0 )? $total_content : 1;
                    $data['total_check_content'] = ($total_content != 0 )? $total_content : 1;


                    $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                    $question_option_1 = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

                    $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                    $question_option_2 = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


                    $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                    $question_option_3 = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";


                    $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                    $question_option_4 = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";

                    $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                    $question_option_5 = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


                    $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                    $question_option_6 = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


                    $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                    $question_option_7 = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


                    $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                    $question_option_8 = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


                    $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                    $question_option_9 = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

                    $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                    $question_option_10 = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

                    $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                    $question_option_11 = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";

                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    #(mulipy by accending order value 1-7), divide by num of responce

                    $number_of_responses = $total_check_content;
                    /*$first_customer_score= $question_answer_option_1*1;
                    $second_customer_score= $question_answer_option_2*2;
                    $third_customer_score= $question_answer_option_3*3;
                    $fourth_customer_score= $question_answer_option_4*4;
                    $fifth_customer_score= $question_answer_option_5*5;
                    $sixth_customer_score= $question_answer_option_6*6;
                    $seven_customer_score= $question_answer_option_7*7;*/
                    // multiply bad hobe

                    $first_customer_score= $question_answer_option_1;
                    $second_customer_score= $question_answer_option_2;
                    $third_customer_score= $question_answer_option_3;
                    $fourth_customer_score= $question_answer_option_4;
                    $fifth_customer_score= $question_answer_option_5;
                    $sixth_customer_score= $question_answer_option_6;
                    $seven_customer_score= $question_answer_option_7;

                    $difficult = round(((($question_answer_option_1+$question_answer_option_2+$question_answer_option_3) / $number_of_responses)*100), 2);
                    $moderate = round(((($question_answer_option_4+$question_answer_option_5) / $number_of_responses)*100), 2);
                    $easy = round(((($question_answer_option_6+$question_answer_option_7) / $number_of_responses)*100), 2);

                    $total_customer_score= $first_customer_score+$second_customer_score+$third_customer_score+$fourth_customer_score+$fifth_customer_score+$sixth_customer_score+$seven_customer_score;
                    $ces_value = round(($total_customer_score / $number_of_responses), 2);

                    $question_summery =[
                        'answer_question_id' =>$answer_question_id,
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_5' =>$question_option_5,
                        'question_option_6' =>$question_option_6,
                        'question_option_7' =>$question_option_7,
                        'question_option_8' =>$question_option_8,
                        'question_option_9' =>$question_option_9,
                        'question_option_10' =>$question_option_10,
                        'question_option_11' =>$question_option_11,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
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
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                        'option_5_percent'=>round((($question_answer_option_5 / $total_check_content)*100), 2),
                        'option_6_percent'=>round((($question_answer_option_6 / $total_check_content)*100), 2),
                        'option_7_percent'=>round((($question_answer_option_7 / $total_check_content)*100), 2),
                        'option_8_percent'=>round((($question_answer_option_8 / $total_check_content)*100), 2),
                        'option_9_percent'=>round((($question_answer_option_9 / $total_check_content)*100), 2),
                        'option_10_percent'=>round((($question_answer_option_10 / $total_check_content)*100), 2),
                        'option_11_percent'=>round((($question_answer_option_11 / $total_check_content)*100), 2),
                        'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
                        'difficult'=>$difficult,
                        'moderate'=>$moderate,
                        'easy'=>$easy,
                        'ces_value'=>$ces_value,
                    ];


                    $data['question_summery'] = $question_summery;
                    $data['list'] = $question_summery;

                }else{
                    return redirect()->back()->with('errormessage','This is not nps question.');
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_mobile', \Auth::user()->user_mobile)->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-analytic-report.ces',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ## Show the list of all Csat Report
     *********************************************/
    public function RequesterCsatReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){
                
                $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->where('campaign_requester_mobile', \Auth::user()->user_mobile)->first();

                $question_info= \DB::table('question_tbl')
                                ->where('id', $_GET['search_question_id'])
                                ->whereNotIn('answer_type',array('audio','text'))
                                ->first();

                if(!empty($select_campaign_info) && !empty($question_info)){

                    $question_summery =array();

                    $answer_question_id = $question_info->id;

                    $data['question_info'] = $question_info;
                    $data['campaign_info'] = $select_campaign_info;

                    $total_content= \DB::table('question_answer_tbl')
                        ->where('answer_question_id',$answer_question_id)
                        ->count();
                    $data['total_content'] = $total_content;
                    $total_check_content = ($total_content != 0 )? $total_content : 1;
                    $data['total_check_content'] = ($total_content != 0 )? $total_content : 1;


                    $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                    $question_option_1 = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

                    $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                    $question_option_2 = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


                    $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                    $question_option_3 = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";


                    $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                    $question_option_4 = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";


                    $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                    $question_option_5 = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


                    $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                    $question_option_6 = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


                    $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                    $question_option_7 = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


                    $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                    $question_option_8 = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


                    $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                    $question_option_9 = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

                    $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                    $question_option_10 = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

                    $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                    $question_option_11 = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";

                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;
                    $number_of_responses = $total_check_content;

                    # add option 4 and option 5
                    $final_answer = $question_answer_option_4 +$question_answer_option_5;
                    // $csat_value = round((($question_answer_option_1 / $number_of_responses)*100),2);
                    $csat_value = round((($final_answer / $number_of_responses)*100),2);


                    $question_summery =[
                        'answer_question_id' =>$answer_question_id,
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_5' =>$question_option_5,
                        'question_option_6' =>$question_option_6,
                        'question_option_7' =>$question_option_7,
                        'question_option_8' =>$question_option_8,
                        'question_option_9' =>$question_option_9,
                        'question_option_10' =>$question_option_10,
                        'question_option_11' =>$question_option_11,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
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
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                        'option_5_percent'=>round((($question_answer_option_5 / $total_check_content)*100), 2),
                        'option_6_percent'=>round((($question_answer_option_6 / $total_check_content)*100), 2),
                        'option_7_percent'=>round((($question_answer_option_7 / $total_check_content)*100), 2),
                        'option_8_percent'=>round((($question_answer_option_8 / $total_check_content)*100), 2),
                        'option_9_percent'=>round((($question_answer_option_9 / $total_check_content)*100), 2),
                        'option_10_percent'=>round((($question_answer_option_10 / $total_check_content)*100), 2),
                        'option_11_percent'=>round((($question_answer_option_11 / $total_check_content)*100), 2),
                        'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
                        'csat_value'=>$csat_value,

                    ];


                    $data['question_summery'] = $question_summery;
                    $data['list'] = $question_summery;

                }else{
                    return redirect()->back()->with('errormessage','This is not nps question.');
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_mobile', \Auth::user()->user_mobile)->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-analytic-report.csat',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ## Show the list of all Corelation Report
     *********************************************/
    public function RequesterCorelationReport()
    {
        try{

            if(!empty($_GET['search_campaign_id'])){
                $question_answer_option = '';
                $data['all_question_info']= \DB::table('question_tbl')
                                ->where('question_campaign_id', $_GET['search_campaign_id'])
                                ->whereNotIn('answer_type',array('audio','text'))
                                ->get();

                if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id']) && !empty($_GET['independent_question'])){

                    $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->where('campaign_requester_mobile', \Auth::user()->user_mobile)->first();

                    $compare_question_info= \DB::table('question_tbl')
                                    ->where('id', $_GET['independent_question'])
                                    ->first();

                    $question_info= \DB::table('question_tbl')
                                    ->where('id', $_GET['search_question_id'])
                                    ->first();

                    if(!empty($question_info) && !empty($select_campaign_info)){

                        $question_summery =array();

                        $main_question_id = $question_info->id;
                        $answer_question_id = $compare_question_info->id;
                        $question_answer_option = isset($_GET['search_answer'])? $_GET['search_answer'] : '';
                        $data['question_info'] = $question_info;
                        $data['compare_question_info'] = $compare_question_info;
                        $data['campaign_info'] = $select_campaign_info;

                        $answer_user_info= \App\QuestionAnswer::where('answer_question_id',$main_question_id)
                            ->where('answer_participate_mobile', '!=', '')
                            ->where(function($query) use($question_info, $question_answer_option){
                                if(isset($question_info->question_option_1) && ($question_info->question_option_1 == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_1', $question_answer_option);
                                    });
                                }
                                if(isset($question_info->question_option_2) && (($question_info->question_option_2) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_2', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_3) && (($question_info->question_option_3) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_3', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_4) && (($question_info->question_option_4) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_4', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_5) && (($question_info->question_option_5) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_5', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_6) && (($question_info->question_option_6) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_6', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_7) && (($question_info->question_option_7) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_7', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_8) && (($question_info->question_option_8) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_8', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_9) && (($question_info->question_option_9) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_9', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_10) && (($question_info->question_option_10) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_10', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_11) && (($question_info->question_option_11) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_11', $question_answer_option);
                                    });
                                }

                            })
                            ->select('question_answer_tbl.answer_participate_mobile')
                            ->orderby('question_answer_tbl.id','desc')
                            ->get()
                            ->toArray();


                        $total_content= \DB::table('question_answer_tbl')
                            ->where('answer_question_id',$main_question_id)
                            ->where('answer_participate_mobile', '!=', '')
                            ->where(function($query) use($question_info, $question_answer_option){
                                if(isset($question_info->question_option_1) && ($question_info->question_option_1 == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_1', $question_answer_option);
                                    });
                                }
                                if(isset($question_info->question_option_2) && (($question_info->question_option_2) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_2', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_3) && (($question_info->question_option_3) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_3', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_4) && (($question_info->question_option_4) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_4', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_5) && (($question_info->question_option_5) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_5', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_6) && (($question_info->question_option_6) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_6', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_7) && (($question_info->question_option_7) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_7', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_8) && (($question_info->question_option_8) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_8', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_9) && (($question_info->question_option_9) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_9', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_10) && (($question_info->question_option_10) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_10', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_11) && (($question_info->question_option_11) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_11', $question_answer_option);
                                    });
                                }
                            })
                            ->count();
                        $data['total_content'] = $total_content;
                        $total_check_content = ($total_content != 0 )? $total_content : 1;
                        $data['total_check_content'] = ($total_content != 0 )? $total_content : 1;


                        $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_1 = isset($compare_question_info->question_option_1)? $compare_question_info->question_option_1 : "Option 1";

                        $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_2 = isset($compare_question_info->question_option_2)? $compare_question_info->question_option_2 : "Option 2";


                        $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_3 = isset($compare_question_info->question_option_3)? $compare_question_info->question_option_3 : "Option 3";


                        $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_4 = isset($compare_question_info->question_option_4)? $compare_question_info->question_option_4 : "Option 4";

                        $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                        $question_option_5 = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


                        $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                        $question_option_6 = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


                        $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                        $question_option_7 = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


                        $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                        $question_option_8 = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


                        $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                        $question_option_9 = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

                        $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                        $question_option_10 = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

                        $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                        $question_option_11 = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";

                        $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->whereIn('question_answer_tbl.answer_participate_mobile', $answer_user_info)->count();
                        $question_option_new = isset($compare_question_info->question_option_new)? $compare_question_info->question_option_new : "Optional";

                        $data['answer_question_id'] = $answer_question_id;

                        $question_summery =[
                            'answer_question_id' =>$answer_question_id,
                            'question_title' =>$question_info->question_title,
                            'question_option_1' =>$question_option_1,
                            'question_option_2' =>$question_option_2,
                            'question_option_3' =>$question_option_3,
                            'question_option_4' =>$question_option_4,
                            'question_option_5' =>$question_option_5,
                            'question_option_6' =>$question_option_6,
                            'question_option_7' =>$question_option_7,
                            'question_option_8' =>$question_option_8,
                            'question_option_9' =>$question_option_9,
                            'question_option_10' =>$question_option_10,
                            'question_option_11' =>$question_option_11,
                            'question_option_new' =>$question_option_new,
                            'total_check_content'=>$total_check_content,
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
                            'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                            'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                            'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                            'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                            'option_5_percent'=>round((($question_answer_option_5 / $total_check_content)*100), 2),
                            'option_6_percent'=>round((($question_answer_option_6 / $total_check_content)*100), 2),
                            'option_7_percent'=>round((($question_answer_option_7 / $total_check_content)*100), 2),
                            'option_8_percent'=>round((($question_answer_option_8 / $total_check_content)*100), 2),
                            'option_9_percent'=>round((($question_answer_option_9 / $total_check_content)*100), 2),
                            'option_10_percent'=>round((($question_answer_option_10 / $total_check_content)*100), 2),
                            'option_10_percent'=>round((($question_answer_option_11 / $total_check_content)*100), 2),
                            'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
                        ];


                        $data['question_summery'] = $question_summery;
                        $data['list'] = $question_summery;

                    }else{
                        return redirect()->back()->with('errormessage','Invalid Campaign Or Question Info.');
                    }

                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-analytic-report.corelation',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ##  AjaxGetAnswer
     *********************************************/
    public function RequesterAjaxGetAnswer($question)
    {

        $data['question_info'] =  \App\Question::where('id',$question)->orderby('id','desc')->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-analytic-report.ajax-answer',$data);
    }




    /********************************************
    ## Show the list of all Corelation User details Report
     *********************************************/
    public function RequesterCorelationUserDetails($campaign_id, $question_id, $option, $independent_question, $independent_option)
    {
        try{

            if(!empty($campaign_id)){

                if(!empty($campaign_id) && !empty($independent_question)){

                    $select_campaign_info =  \App\Campaign::where('id',$campaign_id)->where('campaign_requester_mobile', \Auth::user()->user_mobile)->first();

                    $compare_question_info = \DB::table('question_tbl')
                                    ->where('id', $independent_question)
                                    ->first();

                    $question_info = \DB::table('question_tbl')
                                    ->where('id', $question_id)
                                    ->whereNotIn('answer_type',array('audio','text'))
                                    ->first();

                    if(!empty($question_info) && !empty($select_campaign_info)){

                        $question_summery =array();

                        $main_question_id = $question_info->id;
                        $answer_question_id = $compare_question_info->id;
                        $question_answer_option = isset($option)? $option : '';
                        $data['question_info'] = $question_info;
                        $data['compare_question_info'] = $compare_question_info;
                        $data['campaign_info'] = $select_campaign_info;

                        $main_user_info= \App\QuestionAnswer::where('answer_question_id',$main_question_id)
                            ->where('answer_participate_mobile', '!=', '')
                            ->where(function($query) use($question_info, $question_answer_option){
                                if(isset($question_info->question_option_1) && ($question_info->question_option_1 == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_1', $question_answer_option);
                                    });
                                }
                                if(isset($question_info->question_option_2) && (($question_info->question_option_2) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_2', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_3) && (($question_info->question_option_3) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_3', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_4) && (($question_info->question_option_4) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_4', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_5) && (($question_info->question_option_5) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_5', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_6) && (($question_info->question_option_6) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_6', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_7) && (($question_info->question_option_7) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_7', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_8) && (($question_info->question_option_8) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_8', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_9) && (($question_info->question_option_9) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_9', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_10) && (($question_info->question_option_10) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_10', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_11) && (($question_info->question_option_11) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_11', $question_answer_option);
                                    });
                                }

                            })
                            ->select('question_answer_tbl.answer_participate_mobile')
                            ->orderby('question_answer_tbl.id','desc')
                            ->get()
                            ->toArray();



                        $answer_user_info= \App\QuestionAnswer::where('answer_question_id',$independent_question)
                            ->where('answer_participate_mobile', '!=', '')
                            ->whereIn('question_answer_tbl.answer_participate_mobile', $main_user_info)
                            ->where(function($query) use($question_info, $independent_option){
                                if(isset($question_info->question_option_1) && ($question_info->question_option_1 == $independent_option)){
                                    $query->where(function ($q) use($independent_option){
                                        $q->where('question_answer_option_1', $independent_option);
                                    });
                                }
                                if(isset($question_info->question_option_2) && (($question_info->question_option_2) == $independent_option)){
                                    $query->where(function ($q) use($independent_option){
                                        $q->where('question_answer_option_2', $independent_option);
                                    });
                                }

                                if(isset($question_info->question_option_3) && (($question_info->question_option_3) == $independent_option)){
                                    $query->where(function ($q) use($independent_option){
                                        $q->where('question_answer_option_3', $independent_option);
                                    });
                                }

                                if(isset($question_info->question_option_4) && (($question_info->question_option_4) == $independent_option)){
                                    $query->where(function ($q) use($independent_option){
                                        $q->where('question_answer_option_4', $independent_option);
                                    });
                                }

                                if(isset($question_info->question_option_5) && (($question_info->question_option_5) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_5', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_6) && (($question_info->question_option_6) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_6', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_7) && (($question_info->question_option_7) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_7', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_8) && (($question_info->question_option_8) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_8', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_9) && (($question_info->question_option_9) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_9', $question_answer_option);
                                    });
                                }


                                if(isset($question_info->question_option_10) && (($question_info->question_option_10) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_10', $question_answer_option);
                                    });
                                }

                                if(isset($question_info->question_option_11) && (($question_info->question_option_11) == $question_answer_option)){
                                    $query->where(function ($q) use($question_answer_option){
                                        $q->where('question_answer_option_11', $question_answer_option);
                                    });
                                }
                            })
                            ->orderby('question_answer_tbl.id','desc')
                            ->get();

                        $data['answer_user_info'] = $answer_user_info;


                    }else{
                        return redirect()->back()->with('errormessage','Invalid Campaign Or Question Info.');
                    }

                }

            }

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-analytic-report.corelation-user-details',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }




}
