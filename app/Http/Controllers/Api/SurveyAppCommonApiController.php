<?php

namespace App\Http\Controllers\Api;

use App\System;
use App\Campaign;
use App\QuestionAnswer;
use App\Traits\APIResponse;
use App\CampaignParticipate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class SurveyAppCommonApiController extends Controller
{
    use  APIResponse;
    
    /**
     * Class constructor.
     * get current route name for page title
     *
     * @param Request $request ;
     */
    public function __construct(Request $request)
    {
   
        $this->page_title = $request->route()->getName();
        $description = $request->route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        \App\System::AccessLogWrite();

    }

    /**
     * Particiapte Category Servey List By Category
     *  @param $category_id ;
     * @return $list
     */

     public function appParticipateCategorySurveyList(Request $request,$category_id){

        try{

            $now = date('Y-m-d H:i:s');

            #CampaignList
            $survey_category_campaign = Cache::remember('app_survey_category_list_' . $category_id, 30, function () use ($category_id) {

                $campaign_list = Category::where('category_tbl.id', $category_id)
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->Where(function ($query) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                            ->where('campaign_tbl.is_kiosk', '!=', '1')
                            ->where('campaign_tbl.is_hidden_campaign','!=', 1);
                    })
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id','campaign_tbl.is_conditional_question')
                    ->orderBy('campaign_tbl.id', 'DESC')
                    ->get();
                return $campaign_list;

            });

            #CampaignVisited
            $is_visited = [];
            if (!empty($request->user->user_mobile)) {
                $is_visited = CampaignParticipate::where('campaign_participate_mobile', $request->user->user_mobile)
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->orderBy('campaign_participate_tbl.id', 'DESC')
                    ->pluck('campaign_tbl.id AS campaign_id');
            }

            #ProcessList
            $survey_list=[];
            if(count($survey_category_campaign)>0){
                foreach($survey_category_campaign as $campaign){
                    $temp=[];
                    $temp['category_name'] = $campaign->category_name;
                    $temp['category_id'] = $campaign->category_id;
                    $temp['campaign_id'] = $campaign->campaign_id;
                    $temp['campaign_category'] = $campaign->campaign_category;
                    $temp['campaign_title'] = $campaign->campaign_title;
                    $temp['campaign_name'] = $campaign->campaign_name;
                    $temp['campaign_requester_name'] = $campaign->campaign_requester_name;
                    $temp['campaign_start_date'] = $campaign->campaign_start_date;
                    $temp['campaign_end_date'] = $campaign->campaign_end_date;
                    $temp['campaign_image'] = $campaign->campaign_image;
                    $temp['campaign_description'] = $campaign->campaign_description;
                    $temp['campaign_target_user'] = $campaign->campaign_target_user;
                    $temp['campaign_for'] = $campaign->campaign_for;
                    $temp['campaign_status'] = $campaign->campaign_status;
                    $temp['is_disclose'] = $campaign->is_disclose;
                    $temp['is_conditional_question'] = $campaign->campaign_status;
                    $temp['is_visited'] = System::MultiArraySearchForValue($campaign->campaign_id, $is_visited)?1:0;

                    $survey_list[]=$temp;
                }
            }
            $data['list']=$survey_list;
            return $this->successResponse($data,'Category servey list',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

    /**
     *  Participate Survey History List 
     *  @return $list
     */

     public function appUserParticipateHistoryList(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            #history_list
            $history_list = Cache::remember('app_participate_history_list_' . $request->user->id, 5, function () use ($request) {

                $history = CampaignParticipate::where('campaign_participate_mobile', 'LIKE', $request->user->user_mobile)
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.*', 'campaign_participate_tbl.*', 'category_tbl.id AS category_id', 'category_tbl.category_name')
                    ->orderBy('campaign_participate_tbl.id', 'DESC')->get();
                return $history;

            });
            $data['history_list']= $history_list;

            return $this->successResponse($data,'Get participate history successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     *  Participate Survey History Details 
     *  @param $campaign_id ;
     *  @return $list
     */

     public function appUserParticipateHistoryDetails(Request $request,$campaign_id){

        try{

            $now = date('Y-m-d H:i:s');

            #history_list
            $campaign_info = Campaign::where('id', $campaign_id)->first();
            $question_answer_info = QuestionAnswer::where('answer_campaign_id', $campaign_id)->where('answer_participate_mobile', $request->user->user_mobile)->orderBy('id', 'ASC')->get();

              
            $data['campaign_details']=isset($campaign_info) ? $campaign_info : [];
            $data['history_details']=isset($question_answer_info) ? $question_answer_info : [];
            return $this->successResponse($data,'Get participate history details successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }
}
