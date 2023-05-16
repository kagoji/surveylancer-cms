<?php

namespace App\Http\Controllers\Api;

use App\Gift;
use App\System;
use App\Campaign;
use App\Category;
use App\Participate;
use App\QuestionAnswer;
use App\Traits\APIResponse;
use App\CampaignParticipate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Question;
use App\Surveyer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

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
            
            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Category servey list',200,$now));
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


            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Get participate history successfully',200,$now));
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

            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Get participate history details successfully',200,$now));
            return $this->successResponse($data,'Get participate history details successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     *  Survey Reward List
     *  @return $list
     */

     public function appUserRewardList(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            

            #RewardInfo
            $app_survey_gift_info = Cache::remember('app_survey_gift_info', 30, function () {

                $all_content= Gift::where('gift_status',1)
                    ->where('gift_campaign_id', NULL)
                    ->select('id AS gift_id','gift_name','gift_points','gift_amount','gift_image','gift_details','gift_get')
                    ->orderBy('id','DESC')
                    ->get();
         
                return $all_content;
            });

            #RewardPointCalculation
            $participate_info = Participate::where('participate_mobile','LIKE',$request->user->user_mobile)->first();

            if(!isset($participate_info->id))
                throw new \Exception("participate Info missing");

            $participate_campaign_info= DB::table('campaign_participate_tbl')
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                ->where('campaign_participate_tbl.campaign_participate_mobile','LIKE',$request->user->user_mobile)
                ->select('campaign_tbl.*','campaign_participate_tbl.campaign_participate_mobile')
                ->orderby('campaign_tbl.id', 'ASC')
                ->get();

            if(!empty($participate_campaign_info)  && (count($participate_campaign_info) > 0)){


                foreach ($participate_campaign_info as $key => $campaign) {

                    $all_select_campaign[] = $campaign->id;

                }

                $total_campaign_question = DB::table('question_tbl')
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                    ->whereIn('question_tbl.question_campaign_id', $all_select_campaign)
                    ->select('question_tbl.*','campaign_tbl.campaign_name')
                    ->count();


                $total_participate_question = DB::table('question_tbl')
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                    ->join('question_answer_tbl', 'question_answer_tbl.answer_question_id', '=', 'question_tbl.id')
                    ->where('question_answer_tbl.answer_participate_mobile','LIKE',$request->user->user_mobile)
                    ->select(
                        'campaign_tbl.campaign_name',
                        'question_tbl.*',
                        'question_answer_tbl.answer_participate_mobile',
                        'question_answer_tbl.answer_participate_anonymous',
                        'question_answer_tbl.question_answer_option_1',
                        'question_answer_tbl.question_answer_option_2',
                        'question_answer_tbl.question_answer_option_3',
                        'question_answer_tbl.question_answer_option_4',
                        'question_answer_tbl.question_answer_option_5',
                        'question_answer_tbl.question_answer_option_6',
                        'question_answer_tbl.question_answer_option_7',
                        'question_answer_tbl.question_answer_option_8',
                        'question_answer_tbl.question_answer_option_9',
                        'question_answer_tbl.question_answer_option_10',
                        'question_answer_tbl.question_answer_option_11',
                        'question_answer_tbl.question_answer_text_value'
                    )
                    ->count();

                
            }


            $response["total_earn_points"]=$participate_info->participate_total_earn_points??0;
            $response["total_paid_points"]=$participate_info->participate_total_paid_points??0;
            $response["total_available_points"]=$response["total_earn_points"]-$response["total_paid_points"];
            $response["total_participate_campaign"]=isset($participate_campaign_info)? count($participate_campaign_info) : 0;
            $response["total_campaign_question"]=$total_campaign_question??0;
            $response["total_participate_question"]=$total_participate_question??0;
            
            $data['user_survey_points'] = $response;
            $data['gift_list'] = $app_survey_gift_info;
            

     
            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Get Survey Point and gift list',200,$now));
            return $this->successResponse($data,'Get Survey Point and gift list',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     *  Survey Reward History
     *  @return $list
     */

     public function appUserRewardClaimHistory(Request $request){

        try{

            $now = date('Y-m-d H:i:s');
            $gift_history = DB::table('earn_paid_tbl')
                ->where('earn_paid_tbl.earn_paid_user_type', 'participate')
                ->where('earn_paid_tbl.earn_paid_participate_mobile', 'LIKE',$request->user->user_mobile)
                ->join('gift_tbl', 'gift_tbl.id', '=', 'earn_paid_tbl.request_gift_id')
                ->select('earn_paid_tbl.id','earn_paid_tbl.earn_paid_user_type','earn_paid_tbl.earn_paid_participate_mobile','earn_paid_tbl.request_gift_id','earn_paid_tbl.participate_paid_points','earn_paid_tbl.earn_paid_payment_type','earn_paid_tbl.earn_paid_description','earn_paid_tbl.earn_paid_date','earn_paid_tbl.earn_paid_status','gift_tbl.gift_name','gift_tbl.gift_points','gift_tbl.gift_amount','gift_tbl.gift_image','gift_tbl.gift_get','gift_tbl.gift_campaign_id')
                ->where('gift_campaign_id', NULL)
                ->orderBy('earn_paid_tbl.id','DESC')
                ->get();
     
            $data['reward_history']=$gift_history;

            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Get Survey reward history list',200,$now));
            return $this->successResponse($data,'Get Survey reward history list',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }


    /**
     *  Survey Reward Claim Request
     *  @param $gift_id ;
     *  @return $list
     */

     public function appUserRewardClaimRequestSubmit(Request $request,$gift_id){

        try{

            $now = date('Y-m-d H:i:s');

            $participate_info = Participate::where('participate_mobile','LIKE',$request->user->user_mobile)->first();

            if(!isset($participate_info->id))
                throw new \Exception("participate Info missing");

            $gift_info = Gift::where('gift_status', 1)->where('id', $gift_id)->where('gift_campaign_id', NULL)->first();

            if (!isset($gift_info->id))
                throw new \Exception("Invalid gift ID");

            
            $gift_points = $gift_info->gift_points;
            $participate_earn_points = $participate_info->participate_total_earn_points;
            $participate_paid_points = $participate_info->participate_total_paid_points;
            $participate_points = $participate_earn_points - $participate_paid_points;

            if ($participate_points >= $gift_points) {

                \DB::beginTransaction();
                #GitfEarnTblInsert
                $data['earn_paid_user_type'] = 'participate';
                $data['earn_paid_participate_id'] = $participate_info->id;
                $data['earn_paid_participate_mobile'] = $request->user->user_mobile;
                $data['participate_paid_points'] = $gift_info->gift_points;
                $data['earn_paid_date'] = date('Y-m-d');
                $data['earn_paid_payment_type'] = 'gift';
                $data['request_gift_id'] = $gift_id;
                $data['earn_paid_amount'] = !empty($gift_info->gift_amount) ? $gift_info->gift_amount : 0;
                $data['earn_paid_status'] = 0;
                $data['earn_paid_created_by'] = $request->user->id;
                $data['earn_paid_updated_by'] = $request->user->id;
                $data['created_at'] = $now;

                $insert = DB::table('earn_paid_tbl')->insert($data);
                System::EventLogWrite('Insert.earn_paid_tbl', json_encode($data));

                #ParticiapteUpdate
                $participate_data['participate_total_paid_points'] = ($participate_info->participate_total_paid_points) + ($data['participate_paid_points']);

                $participate_data['participate_updated_by'] = $request->user->id;

                $participate_update = DB::table('participate_tbl')->where('id', $participate_info->id)->update($participate_data);
                System::EventLogWrite('update.participate_tbl', json_encode($participate_data));

                DB::commit();

                $success_message = "Congratulations!  You have successfully claimed " . (isset($gift_info->gift_name) ? $gift_info->gift_name : '') . ". " . (isset($gift_info->gift_points) ? $gift_info->gift_points : '') . " Points have been deducted from your account. Typically it requires " . (isset($gift_info->gift_get) ? $gift_info->gift_get : '') . " days to get the gift. Keep in touch.";
                

                \App\System::APILogWrite($request->all(),$this->successResponse([],$success_message,200,$now));
                return $this->successResponse([],$success_message,200,$now);


            } else throw new \Exception("You do not have sufficient points.");

           
            
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     *  Profile Image Upload
     *  @param $image_url
     *  @return $user_profile_image
     */

     public function appUserProfileImageUpload(Request $request){

        try{

            $now = date('Y-m-d H:i:s');
            $validator = Validator::make($request->all(), [
                'image_url' => ['required','image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048']
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            #upload image
            $mobile = $request->user->user_mobile;
            $image = $request->file('image_url');
            $img_location = $image->getRealPath();
            $img_ext = $image->getClientOriginalExtension();
            $user_profile_image = \App\User::UserImageUpload($img_location, $mobile, $img_ext);
            
            #updateImagePath
            $request->user->user_profile_image= $user_profile_image;
            $request->user->updated_at= $now;
            $request->user->save();
            System::EventLogWrite('update.users.user_profile_image',$user_profile_image);

            $participate_image_update = Participate::where('participate_mobile', $request->user->user_mobile)->update(['participate_profile_image' => $user_profile_image, 'updated_at' => $now]);
            System::EventLogWrite('update.Participate.participate_mobile',$user_profile_image);

            if (($request->user->user_role) == "surveyer") {
                $surveyer_image_update = Surveyer::where('surveyer_mobile', $request->user->user_mobile)->update(['surveyer_profile_image' => $user_profile_image, 'updated_at' => $now]);
                System::EventLogWrite('update.Surveyer.surveyer_mobile',$user_profile_image);
            }

            $data['user_profile_image'] = $request->user->user_profile_image;

            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Profile image updated successfully',200,$now));
            return $this->successResponse($data,'Profile image updated successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     *  Survey Campaign Question
     *  @param $campaign_id
     *  @return $list
     */

     public function appSurveyCampaignQuestion(Request $request,$campaign_id){

        try{

            $now = date('Y-m-d H:i:s');

            #ParticipatationCheck
            $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', $request->user->user_mobile)->first();
            
            if (isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');

            $is_complete=0;
            #CampaingInfo
            $app_campaign_info = Cache::remember('app_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {
                $campaign_info = Campaign::where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    //->where('campaign_tbl.is_conditional_question', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();
             
                return $campaign_info;

            });

            if (!isset($app_campaign_info->id))
                throw new \Exception('Invalid Campaign');

            #CampaignType Check
            if($app_campaign_info->is_conditional_question==1){

            }else{
                #GeneralCampaign
                $survey_question_info = Question::getAppServeyQuestionData($campaign_id,$request->user->user_mobile);
                if($survey_question_info[0]->id){

                }
            }

         

            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Get Survey reward history list',200,$now));
            return $this->successResponse($data,'Get Survey reward history list',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }
}
