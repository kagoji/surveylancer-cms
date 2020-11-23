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


                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_promoters = $question_answer_option_1;
                    $number_of_detractors = $question_answer_option_3;
                    $number_of_responses = $total_check_content;
                    $nps_value = ($question_answer_option_1 - $question_answer_option_3);
                    $nps_percent_value = round((($nps_value/$number_of_responses)*100), 2);

                    $question_summery =[
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
                        'question_answer_option_1'=>$question_answer_option_1, //a. 9-10
                        'question_answer_option_2'=>$question_answer_option_2, //b. 7 - 8
                        'question_answer_option_3'=>$question_answer_option_3, //c. 0 - 6
                        'question_answer_option_4'=>$question_answer_option_4,
                        'question_answer_text_value'=>$question_answer_text_value,
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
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


                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_responses = $total_check_content;
                    $first_customer_score= $question_answer_option_1*3;
                    $second_customer_score= $question_answer_option_2*2;
                    $third_customer_score= $question_answer_option_3*1;
                    $total_customer_score= $first_customer_score+$second_customer_score+$third_customer_score;
                    $ces_value = round(($total_customer_score / $number_of_responses) ,2);

                    $question_summery =[
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
                        'question_answer_option_1'=>$question_answer_option_1, //a. 3
                        'question_answer_option_2'=>$question_answer_option_2, //b. 2
                        'question_answer_option_3'=>$question_answer_option_3, //c. 1
                        'question_answer_option_4'=>$question_answer_option_4,
                        'question_answer_text_value'=>$question_answer_text_value,
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                        'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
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


                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_responses = $total_check_content;
                    $csat_value = round((($question_answer_option_1 / $number_of_responses)*100), 2);


                    $question_summery =[
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
                        'question_answer_option_1'=>$question_answer_option_1, //a. Satisfied 67-100
                        'question_answer_option_2'=>$question_answer_option_2, //b. Neutral 34-66
                        'question_answer_option_3'=>$question_answer_option_3, //c. Dissatisfied 0-33
                        'question_answer_option_4'=>$question_answer_option_4,
                        'question_answer_text_value'=>$question_answer_text_value,
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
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
    ## Show the list of all Nps Report
     *********************************************/
    public function RequesterNpsReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){

                $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->where('campaign_requester_mobile', \Auth::user()->user_mobile)->first();

                $question_info= \DB::table('question_tbl')
                                ->where('id', $_GET['search_question_id'])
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


                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_promoters = $question_answer_option_1;
                    $number_of_detractors = $question_answer_option_3;
                    $number_of_responses = $total_check_content;
                    $nps_value = ($question_answer_option_1 - $question_answer_option_3);
                    $nps_percent_value = round((($nps_value/$number_of_responses)*100), 2);

                    $question_summery =[
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
                        'question_answer_option_1'=>$question_answer_option_1, //a. 9-10
                        'question_answer_option_2'=>$question_answer_option_2, //b. 7 - 8
                        'question_answer_option_3'=>$question_answer_option_3, //c. 0 - 6
                        'question_answer_option_4'=>$question_answer_option_4,
                        'question_answer_text_value'=>$question_answer_text_value,
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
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


                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_responses = $total_check_content;
                    $first_customer_score= $question_answer_option_1*3;
                    $second_customer_score= $question_answer_option_2*2;
                    $third_customer_score= $question_answer_option_3*1;
                    $total_customer_score= $first_customer_score+$second_customer_score+$third_customer_score;
                    $ces_value = round(($total_customer_score / $number_of_responses), 2);

                    $question_summery =[
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
                        'question_answer_option_1'=>$question_answer_option_1, //a. 3
                        'question_answer_option_2'=>$question_answer_option_2, //b. 2
                        'question_answer_option_3'=>$question_answer_option_3, //c. 1
                        'question_answer_option_4'=>$question_answer_option_4,
                        'question_answer_text_value'=>$question_answer_text_value,
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
                        'optional_percent'=>round((($question_answer_text_value / $total_check_content)*100), 2),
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


                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $question_option_new = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $data['answer_question_id'] = $answer_question_id;

                    $number_of_responses = $total_check_content;
                    $csat_value = round((($question_answer_option_1 / $number_of_responses)*100),2);


                    $question_summery =[
                        'question_title' =>$question_info->question_title,
                        'question_option_1' =>$question_option_1,
                        'question_option_2' =>$question_option_2,
                        'question_option_3' =>$question_option_3,
                        'question_option_4' =>$question_option_4,
                        'question_option_new' =>$question_option_new,
                        'total_check_content'=>$total_check_content,
                        'question_answer_option_1'=>$question_answer_option_1, //a. 9-10
                        'question_answer_option_2'=>$question_answer_option_2, //b. 7 - 8
                        'question_answer_option_3'=>$question_answer_option_3, //c. 0 - 6
                        'question_answer_option_4'=>$question_answer_option_4,
                        'question_answer_text_value'=>$question_answer_text_value,
                        'option_1_percent'=>round((($question_answer_option_1 / $total_check_content)*100), 2),
                        'option_2_percent'=>round((($question_answer_option_2 / $total_check_content)*100), 2),
                        'option_3_percent'=>round((($question_answer_option_3 / $total_check_content)*100), 2),
                        'option_4_percent'=>round((($question_answer_option_4 / $total_check_content)*100), 2),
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





}
