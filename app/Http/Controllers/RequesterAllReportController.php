<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use DB;

class RequesterAllReportController extends Controller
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
    ## Generate All Report of all Content
     *********************************************/
    public function generateAllReport()
    {
        try{

            if(isset($_GET['search_campaign_id'])){

            	$campaign_id = $_GET['search_campaign_id'];

                $campaign_info =  \App\Campaign::where('id',$campaign_id)->where('campaign_requester_id',\Auth::user()->requester_id)->first();

	            if(!empty($campaign_info)){

	        		DB::beginTransaction();

                    $report_date =  date('Y-m-d');
                	$now = date('Y-m-d H:i:s');
                    $start_date = isset($campaign_info->campaign_start_date)? $campaign_info->campaign_start_date : '';
                    $end_date = isset($campaign_info->campaign_end_date)? $campaign_info->campaign_end_date : '';
                    $today=date_create($report_date);
                    $from=date_create($start_date);
                    $to=date_create($end_date);

                    // $total_num_of_surveyer =  \App\Surveyer::count();
                    $total_num_of_surveyer =  "";

                    $total_assign_surveyer =  \App\SurveyerAssign::where('assign_campaign_id', $campaign_id)->count();

                    $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)->count();

                    $valid_participant =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
                        ->count();

                    $surveyer_participant =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','!=',Null)
                        ->count();

                    $individual_participant =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','=',Null)
                        ->count();

                    $total_anonymous_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
                        ->count();

                    $total_hidden_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.disclose_name','1')
                        ->count();

                    $target_user = isset($campaign_info->campaign_target_user)? $campaign_info->campaign_target_user : 1;
                    $target_participant = isset($campaign_info->campaign_target_user)? $campaign_info->campaign_target_user : '';
                    $report_campaign_title = isset($campaign_info->campaign_title)? $campaign_info->campaign_title : '';
                    $total_count_participate = isset($total_participate) && ($total_participate != 0)? $total_participate : 1;
                    $response_rate = round((($total_count_participate / $target_user)*100), 2);

		            $data['report_campaign_id']=$campaign_id;
	                $data['report_campaign_title']=$report_campaign_title;
	                $data['survey_start_date']=$start_date;
	                $data['survey_end_date']=$end_date;
	                $data['total_surveyer']=$total_num_of_surveyer;
	                $data['assign_surveyer']=$total_assign_surveyer;
	                $data['target_participant']=$target_participant;
	                $data['number_of_participant']=$total_participate;
	                $data['completaion_status']=$response_rate;
	                $data['valid_participant']=$valid_participant;
		            $data['surveyer_participant']=$surveyer_participant;
	                $data['individual_participant']=$individual_participant;
	                $data['anonymous_participant']=$total_anonymous_participate;
	                $data['hidden_participant']=$total_hidden_participate;
	                $data['report_status']= '1';
	                $data['report_updated_by'] = \Auth::user()->id;
	                $data['updated_at'] = $now;

                    $campaign_report_info= \App\Report::where('report_campaign_id',$campaign_id)->first();

                    if(!empty($campaign_report_info)){

                    	$report_store=\App\Report::where('report_campaign_id', $campaign_id)->update($data);

                    }else{

		                $data['report_created_by'] = \Auth::user()->id;
		                $data['created_at'] = $now;
                    	$report_store= \App\Report::insert($data);

                    }

                    if(!$report_store){
                        $error=1;
                    }

                    $question_summery =array();
                    $all_question_info= \DB::table('question_tbl')
                        ->where('question_campaign_id',$campaign_id)
                        ->whereNotIn('answer_type',array('audio','text'))
                        ->get();

                    if(!empty($all_question_info)){
                        foreach ($all_question_info as $key => $value) {

                            $answer_question_id = $value->id;

                            $total_content= \DB::table('question_answer_tbl')->where('answer_question_id',$answer_question_id)->count();

                            $total_content_check = ($total_content != 0 )? $total_content : 1;

                            $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();

                            $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();

                            $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();

                            if(!empty($value->question_option_4)){
                            	$question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                 			}else{
	                        	$question_answer_option_4 = 0;
	                        }

                            if(!empty($value->question_option_5)){
	                            $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
	                        }else{
	                        	$question_answer_option_5 = 0;
	                        }

                            if(!empty($value->question_option_6)){
                            	$question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
	                        }else{
	                        	$question_answer_option_6 = 0;
	                        }

                            if(!empty($value->question_option_7)){
                            	$question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
	                        }else{
	                        	$question_answer_option_7 = 0;
	                        }

                            if(!empty($value->question_option_8)){
                            	$question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
	                        }else{
	                        	$question_answer_option_8 = 0;
	                        }

                            if(!empty($value->question_option_9)){
                            	$question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
	                        }else{
	                        	$question_answer_option_9 = 0;
	                        }

                            if(!empty($value->question_option_10)){
                            	$question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
	                        }else{
	                        	$question_answer_option_10 = 0;
	                        }

                            if(!empty($value->question_option_11)){
                            	$question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
	                        }else{
	                        	$question_answer_option_11 = 0;
	                        }

                            $report['report_details_campaign_id'] = $campaign_id;
					        $report['report_details_campaign_title'] = $report_campaign_title;
					        $report['report_details_question_id'] = $answer_question_id;
					        $report['report_details_question_title'] = $value->question_title;
					        $report['report_question_option_1'] = $value->question_option_1;
					        $report['report_question_option_2'] = $value->question_option_2;
					        $report['report_question_option_3'] = $value->question_option_3;
					        $report['report_question_option_4'] = $value->question_option_4;
					        $report['report_question_option_5'] = $value->question_option_5;
					        $report['report_question_option_6'] = $value->question_option_6;
					        $report['report_question_option_7'] = $value->question_option_7;
					        $report['report_question_option_8'] = $value->question_option_8;
					        $report['report_question_option_9'] = $value->question_option_9;
					        $report['report_question_option_10'] = $value->question_option_10;
					        $report['report_question_option_11'] = $value->question_option_11;
					        $report['report_answer_option_1_count'] = $question_answer_option_1;
					        $report['report_answer_option_2_count'] = $question_answer_option_2;
					        $report['report_answer_option_3_count'] = $question_answer_option_3;
					        $report['report_answer_option_4_count'] = $question_answer_option_4;
					        $report['report_answer_option_5_count'] = $question_answer_option_5;
					        $report['report_answer_option_6_count'] = $question_answer_option_6;
					        $report['report_answer_option_7_count'] = $question_answer_option_7;
					        $report['report_answer_option_8_count'] = $question_answer_option_8;
					        $report['report_answer_option_9_count'] = $question_answer_option_9;
					        $report['report_answer_option_10_count'] = $question_answer_option_10;
					        $report['report_answer_option_11_count'] = $question_answer_option_11;
					        $report['report_answer_1_percentage'] = round((($question_answer_option_1 / $total_content_check)*100), 2);
					        $report['report_answer_2_percentage'] = round((($question_answer_option_2 / $total_content_check)*100), 2);
					        $report['report_answer_3_percentage'] = round((($question_answer_option_3 / $total_content_check)*100), 2);
					        $report['report_answer_4_percentage'] = round((($question_answer_option_4 / $total_content_check)*100), 2);
					        $report['report_answer_5_percentage'] = round((($question_answer_option_5 / $total_content_check)*100), 2);
					        $report['report_answer_6_percentage'] = round((($question_answer_option_6 / $total_content_check)*100), 2);
					        $report['report_answer_7_percentage'] = round((($question_answer_option_7 / $total_content_check)*100), 2);
					        $report['report_answer_8_percentage'] = round((($question_answer_option_8 / $total_content_check)*100), 2);
					        $report['report_answer_9_percentage'] = round((($question_answer_option_9 / $total_content_check)*100), 2);
					        $report['report_answer_10_percentage'] =round((($question_answer_option_10 / $total_content_check)*100), 2);
					        $report['report_answer_11_percentage'] = round((($question_answer_option_11 / $total_content_check)*100), 2);
					        $report['report_details_status'] = '1';
					        $report['report_details_updated_by'] = \Auth::user()->id;
					        $report['updated_at'] = $now;

		                    $report_details_info= \App\ReportDetails::where('report_details_question_id',$answer_question_id)->first();

		                    if(!empty($report_details_info)){

		                    	$report_details_store=\App\ReportDetails::where('report_details_question_id', $answer_question_id)->update($report);

		                    }else{

				                $report['report_details_created_by'] = \Auth::user()->id;
				                $report['created_at'] = $now;
		                    	$report_details_store= \App\ReportDetails::insert($report);

		                    }

		                    if(!$report_details_store){
		                        $error=1;
		                    }

		                    if((($value->is_nps) == '1') || (($value->is_ces) == '1') || (($value->is_csat) == '1')){

			                    if(($value->is_nps) == '1'){

				                    $analytic_report_nps_promoters = $question_answer_option_10 + $question_answer_option_11;
				                    $analytic_report_nps_passives = $question_answer_option_8 + $question_answer_option_9;
				                    $analytic_report_nps_detractors = $question_answer_option_1 + $question_answer_option_2 +$question_answer_option_3 + $question_answer_option_4 +$question_answer_option_5 + $question_answer_option_6 + $question_answer_option_7;
				                    $nps_value = ($analytic_report_nps_promoters - $analytic_report_nps_detractors);
				                    $nps_percent_value = round((($nps_value/$total_content_check)*100), 2);

				                	$analytic['analytic_report_is_nps']=$value->is_nps;
				                	$analytic['analytic_report_nps_value']=$nps_value;
				                	$analytic['analytic_report_nps_percent_value']=$nps_percent_value;
				                	$analytic['analytic_report_nps_detractors']=$analytic_report_nps_detractors;
				                	$analytic['analytic_report_nps_passives']=$analytic_report_nps_passives;
				                	$analytic['analytic_report_nps_promoters']=$analytic_report_nps_promoters;

			                    }else{

				                	$analytic['analytic_report_is_nps']='0';
				                	$analytic['analytic_report_nps_value']=NULL;
				                	$analytic['analytic_report_nps_percent_value']=NULL;
				                	$analytic['analytic_report_nps_detractors']=NULL;
				                	$analytic['analytic_report_nps_passives']=NULL;
				                	$analytic['analytic_report_nps_promoters']=NULL;
			                    }


			                    if(($value->is_ces) == '1'){

				                    $difficult = round(((($question_answer_option_1+$question_answer_option_2+$question_answer_option_3) / $total_content_check)*100), 2);
				                    $moderate = round(((($question_answer_option_4+$question_answer_option_5) / $total_content_check)*100), 2);
				                    $easy = round(((($question_answer_option_6+$question_answer_option_7) / $total_content_check)*100), 2);
				                    $total_customer_score= $question_answer_option_1+$question_answer_option_2+$question_answer_option_3+$question_answer_option_4+$question_answer_option_5+$question_answer_option_6+$question_answer_option_7;
				                    $ces_value = round(($total_customer_score / $total_content_check) ,2);
			                    	$analytic['analytic_report_is_ces']=$value->is_ces;
				                	$analytic['analytic_report_ces_value']=$ces_value;
				                	$analytic['analytic_report_ces_difficult']=$difficult;
				                	$analytic['analytic_report_ces_moderate']=$moderate;
				                	$analytic['analytic_report_ces_easy']=$easy;
			                    }else{
			              			$analytic['analytic_report_is_ces']='0';
				                	$analytic['analytic_report_ces_value']=NULL;
				                	$analytic['analytic_report_ces_difficult']=NULL;
				                	$analytic['analytic_report_ces_moderate']=NULL;
				                	$analytic['analytic_report_ces_easy']=NULL;
			                    }

			                    if(($value->is_csat) == '1'){

				                    $final_answer = $question_answer_option_4 +$question_answer_option_5;
				                    $csat_value = round((($final_answer / $total_content_check)*100),2);
			                   		$analytic['analytic_report_is_csat']=$value->is_csat;
				                	$analytic['analytic_report_csat_value']=$csat_value;
			                    }else{

			                   		$analytic['analytic_report_is_csat']='0';
				                	$analytic['analytic_report_csat_value']=NULL;
			                    }

					            $analytic['analytic_report_campaign_id']=$campaign_id;
				                $analytic['analytic_report_campaign_title']=$report_campaign_title;
				                $analytic['analytic_report_details_question_id']=$answer_question_id;
				                $analytic['analytic_report_details_question_title']=$value->question_title;
				                $analytic['analytic_report_status']= '1';
				                $analytic['analytic_report_updated_by'] = \Auth::user()->id;
				                $analytic['updated_at'] = $now;

			                    $analytic_info= \App\ReportAnalytic::where('analytic_report_details_question_id',$answer_question_id)->first();

			                    if(!empty($analytic_info)){

			                    	$analytic_store=\App\ReportAnalytic::where('analytic_report_details_question_id', $answer_question_id)->update($analytic);

			                    }else{

					                $analytic['analytic_report_created_by'] = \Auth::user()->id;
					                $analytic['created_at'] = $now;
			                    	$analytic_store= \App\ReportAnalytic::insert($analytic);

			                    }

			                    if(!$analytic_store){
			                        $error=1;
			                    }
			                }


                        }
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('insert,report_tbl',json_encode($data));
	            		DB::commit();
	            		// return redirect()->to('question/campaign/participate/countdown')->with('message','Report Genarate Successfully');
	            		return "Report Genarate Successfully";
                        
                    }else{
                        throw new Exception("Error Processing Request", 1);
                    }

	            }else{
            		// return redirect()->back()->with('errormessage','Invalid Campaign Info');
            		return "Invalid Campaign Info";
	            }

            }else{
            	// return redirect()->back()->with('errormessage','Invalid Campaign parameter');
            	return "Invalid Campaign parameter";
            }


        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            DB::rollback();
            // return redirect()->back()->with('errormessage','Something went wrong');
            return "Something went wrong";
        }
    }


    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getCampaignFinalReport()
    {
        try{

            if(isset($_GET['search_campaign_id'])){

            	$campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->where('campaign_requester_id',\Auth::user()->requester_id)->first();

                if(empty($campaign_info)){
	            	return redirect()->back()->with('errormessage','Invalid Campaign');
	            }

        		$report_info= \App\Report::where('report_campaign_id',$_GET['search_campaign_id'])->first();

                if(!empty($report_info)){

					$data['report_info'] = $report_info;
					$report_date = isset($report_info->updated_at)? date("Y-m-d", strtotime($report_info->updated_at)) : '';
                    $start_date = isset($report_info->survey_start_date)? $report_info->survey_start_date : '';
                    $end_date = isset($report_info->survey_end_date)? $report_info->survey_end_date : '';
                    $final_report_date=date_create($report_date);
                    $from=date_create($start_date);
                    $to=date_create($end_date);
                    $ago_diff=date_diff($from,$final_report_date);
                    $data['ago'] = $ago_diff->format("%a");

                    $left_diff=date_diff($final_report_date,$to);
                    if($end_date > $report_date){ $left = $left_diff->format("%a"); }else{ $left = 0; }
                    $data['left'] = $left;
                    $data['report_date'] = $report_date;
                    $data['report_details_info'] = \App\ReportDetails::where('report_details_campaign_id',$_GET['search_campaign_id'])->get();

                }else{
	            	return redirect()->back()->with('errormessage','Report does not generated yet');
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_id',\Auth::user()->requester_id)->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-report.final-report',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ## get NPS Report
     *********************************************/
    public function getNPSFinalReport()
    {
//        return \Auth::user()->requester_id;
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){

            	$report_info =  \App\ReportAnalytic::where('analytic_report_campaign_id',$_GET['search_campaign_id'])->where('analytic_report_details_question_id',$_GET['search_question_id'])->where('analytic_report_is_nps','1')->first();
            	$data['report_info'] =  $report_info;

                if(empty($report_info)){
	            	return redirect()->back()->with('errormessage','Not Appicable For NPS');
	            }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_id',\Auth::user()->requester_id)->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-analytic-report.final-nps',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ## get CES Report
     *********************************************/
    public function getCESFinalReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){

            	$report_info =  \App\ReportAnalytic::where('analytic_report_campaign_id',$_GET['search_campaign_id'])->where('analytic_report_details_question_id',$_GET['search_question_id'])->where('analytic_report_is_ces','1')->first();
            	$data['report_info'] =  $report_info;

                if(empty($report_info)){
	            	return redirect()->back()->with('errormessage','Not Appicable For CES');
	            }
            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_id',\Auth::user()->requester_id)->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-analytic-report.final-ces',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }

    /********************************************
    ## get CSAT Report
     *********************************************/
    public function getCSATFinalReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id'])){

            	$report_info =  \App\ReportAnalytic::where('analytic_report_campaign_id',$_GET['search_campaign_id'])->where('analytic_report_details_question_id',$_GET['search_question_id'])->where('analytic_report_is_csat','1')->first();
            	$data['report_info'] =  $report_info;

                if(empty($report_info)){
	            	return redirect()->back()->with('errormessage','Not Appicable For CSAT');
	            }
            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_id',\Auth::user()->requester_id)->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-analytic-report.final-csat',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }
}
