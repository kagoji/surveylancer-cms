<?php

namespace App\Http\Controllers\Api;

use App\Gift;
use App\System;
use App\Campaign;
use App\Category;
use App\Question;
use App\Surveyer;
use App\PushNotify;
use App\Participate;
use App\QuestionAnswer;
use App\CampaignFlow;
use App\Traits\APIResponse;
use App\CampaignParticipate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\ConditionalQuestionDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class SurveyAppCommonApiControllerV2 extends Controller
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

    public function appParticipateCategorySurveyList(Request $request, $category_id)
    {

        try {

            $now = date('Y-m-d H:i:s');


            #CampaignList
            $survey_category_campaign = Cache::remember('app_survey_category_list_' . $category_id, 30, function () use ($category_id) {
                $current_date = date("Y-m-d");
                $campaign_list = Category::where('category_tbl.id', $category_id)
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    /*->Where(function ($query) {
                    $query->where('campaign_tbl.campaign_status', 1)
                        ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                        ->where('campaign_tbl.is_kiosk', '!=', '1')
                        ->where('campaign_tbl.is_hidden_campaign','!=', 1);
                })*/
                    ->Where(function ($query) use ($current_date) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->where('campaign_tbl.is_hidden_campaign', '!=', 1)
                            ->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                            ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date);

                            if (\Auth::check()){
                                if ( \Auth::user()->user_role == 'surveyer'){
                                    $query->wherein('campaign_tbl.campaign_for', ['surveyer','both']);
                                }
                            }
                            if (\Auth::check()){
                                if ( \Auth::user()->user_role == 'participate'){
                                    $query->wherein('campaign_tbl.campaign_for', ['individual','both']);
                                }
                            }
                    })
                    // ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id','campaign_tbl.is_conditional_question')
                    #login required condition add
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id', 'campaign_tbl.is_conditional_question', 'campaign_tbl.is_login_required')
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
            $survey_list = [];
            if (count($survey_category_campaign) > 0) {
                foreach ($survey_category_campaign as $campaign) {
                    $temp = [];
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
                    $temp['is_visited'] = System::MultiArraySearchForValue($campaign->campaign_id, $is_visited) ? 1 : 0;
                    #login required condition add
                    $temp['is_login_required'] = $campaign->is_login_required;

                    $survey_list[] = $temp;
                }
            }
            $data['list'] = $survey_list;

            \App\System::APILogWrite($request->all(), $this->successResponse($data, 'Category servey list', 200, $now));
            return $this->successResponse($data, 'Category servey list', 200, $now);
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }

    /**
     *  Participate Survey History List
     *  @return $list
     */

    public function appUserParticipateHistoryList(Request $request)
    {

        try {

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
            $data['history_list'] = $history_list;


            \App\System::APILogWrite($request->all(), $this->successResponse($data, 'Get participate history successfully', 200, $now));
            return $this->successResponse($data, 'Get participate history successfully', 200, $now);
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }

    /**
     *  Participate Survey History Details 
     *  @param $campaign_id ;
     *  @return $list
     */

    public function appUserParticipateHistoryDetails(Request $request, $campaign_id)
    {

        try {

            $now = date('Y-m-d H:i:s');

            #history_list
            $campaign_info = Campaign::where('id', $campaign_id)->first();
            // $question_answer_info = QuestionAnswer::where('answer_campaign_id', $campaign_id)->where('answer_participate_mobile', $request->user->user_mobile)->orderBy('id', 'ASC')->get();

            #Answer type and image value show
            $question_answer_info = QuestionAnswer::join('question_tbl', 'question_answer_tbl.answer_question_id', '=', 'question_tbl.id')
                ->select('question_answer_tbl.*', 'question_tbl.answer_type as answer_type', 'question_tbl.question_option_1_image', 'question_tbl.question_option_2_image', 'question_tbl.question_option_3_image', 'question_tbl.question_option_4_image', 'question_tbl.question_option_5_image', 'question_tbl.question_option_6_image', 'question_tbl.question_option_7_image', 'question_tbl.question_option_8_image', 'question_tbl.question_option_9_image', 'question_tbl.question_option_10_image', 'question_tbl.question_option_11_image')
                ->where('answer_campaign_id', $campaign_id)
                ->where('question_answer_tbl.answer_participate_mobile', $request->user->user_mobile)
                ->orderBy('question_answer_tbl.id', 'ASC')
                ->get();


            $data['campaign_details'] = isset($campaign_info) ? $campaign_info : [];
            $data['history_details'] = isset($question_answer_info) ? $question_answer_info : [];

            \App\System::APILogWrite($request->all(), $this->successResponse($data, 'Get participate history details successfully', 200, $now));
            return $this->successResponse($data, 'Get participate history details successfully', 200, $now);
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }

    /**
     *  Survey Reward List
     *  @return $list
     */

    public function appUserRewardList(Request $request)
    {

        try {

            $now = date('Y-m-d H:i:s');



            #RewardInfo
            $app_survey_gift_info = Cache::remember('app_survey_gift_info', 30, function () {

                $all_content = Gift::where('gift_status', 1)
                    ->where('gift_campaign_id', NULL)
                    ->select('id AS gift_id', 'gift_name', 'gift_points', 'gift_amount', 'gift_image', 'gift_details', 'gift_get')
                    ->orderBy('id', 'DESC')
                    ->get();

                return $all_content;
            });

            #RewardPointCalculation
            $participate_info = Participate::where('participate_mobile', 'LIKE', $request->user->user_mobile)->first();

            if (!isset($participate_info->id))
                throw new \Exception("participate Info missing");

            $participate_campaign_info = DB::table('campaign_participate_tbl')
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                ->where('campaign_participate_tbl.campaign_participate_mobile', 'LIKE', $request->user->user_mobile)
                ->select('campaign_tbl.*', 'campaign_participate_tbl.campaign_participate_mobile')
                ->orderby('campaign_tbl.id', 'ASC')
                ->get();

            if (!empty($participate_campaign_info)  && (count($participate_campaign_info) > 0)) {


                foreach ($participate_campaign_info as $key => $campaign) {

                    $all_select_campaign[] = $campaign->id;
                }

                $total_campaign_question = DB::table('question_tbl')
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                    ->whereIn('question_tbl.question_campaign_id', $all_select_campaign)
                    ->select('question_tbl.*', 'campaign_tbl.campaign_name')
                    ->count();

                #Audio question count add
                $total_participate_question = DB::table('question_tbl')
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                    ->join('question_answer_tbl', 'question_answer_tbl.answer_question_id', '=', 'question_tbl.id')
                    ->where('question_answer_tbl.answer_participate_mobile', 'LIKE', $request->user->user_mobile)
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
                        'question_answer_tbl.question_answer_text_value',
                        'question_answer_tbl.question_answer_audio_value'
                    )
                    ->count();
            }


            $response["total_earn_points"] = $participate_info->participate_total_earn_points ?? 0;
            $response["total_paid_points"] = $participate_info->participate_total_paid_points ?? 0;
            $response["total_available_points"] = $response["total_earn_points"] - $response["total_paid_points"];
            $response["total_participate_campaign"] = isset($participate_campaign_info) ? count($participate_campaign_info) : 0;
            $response["total_campaign_question"] = $total_campaign_question ?? 0;
            $response["total_participate_question"] = $total_participate_question ?? 0;

            $data['user_survey_points'] = $response;
            $data['gift_list'] = $app_survey_gift_info;



            \App\System::APILogWrite($request->all(), $this->successResponse($data, 'Get Survey Point and gift list', 200, $now));
            return $this->successResponse($data, 'Get Survey Point and gift list', 200, $now);
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }

    /**
     *  Survey Reward History
     *  @return $list
     */

    public function appUserRewardClaimHistory(Request $request)
    {

        try {

            $now = date('Y-m-d H:i:s');
            $gift_history = DB::table('earn_paid_tbl')
                ->where('earn_paid_tbl.earn_paid_user_type', 'participate')
                ->where('earn_paid_tbl.earn_paid_participate_mobile', 'LIKE', $request->user->user_mobile)
                ->join('gift_tbl', 'gift_tbl.id', '=', 'earn_paid_tbl.request_gift_id')
                ->select('earn_paid_tbl.id', 'earn_paid_tbl.earn_paid_user_type', 'earn_paid_tbl.earn_paid_participate_mobile', 'earn_paid_tbl.request_gift_id', 'earn_paid_tbl.participate_paid_points', 'earn_paid_tbl.earn_paid_payment_type', 'earn_paid_tbl.earn_paid_description', 'earn_paid_tbl.earn_paid_date', 'earn_paid_tbl.earn_paid_status', 'gift_tbl.gift_name', 'gift_tbl.gift_points', 'gift_tbl.gift_amount', 'gift_tbl.gift_image', 'gift_tbl.gift_get', 'gift_tbl.gift_campaign_id')
                ->where('gift_campaign_id', NULL)
                ->orderBy('earn_paid_tbl.id', 'DESC')
                ->get();

            $data['reward_history'] = $gift_history;

            \App\System::APILogWrite($request->all(), $this->successResponse($data, 'Get Survey reward history list', 200, $now));
            return $this->successResponse($data, 'Get Survey reward history list', 200, $now);
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }


    /**
     *  Survey Reward Claim Request
     *  @param $gift_id ;
     *  @return $list
     */

    public function appUserRewardClaimRequestSubmit(Request $request, $gift_id)
    {

        try {

            $now = date('Y-m-d H:i:s');

            $participate_info = Participate::where('participate_mobile', 'LIKE', $request->user->user_mobile)->first();

            if (!isset($participate_info->id))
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


                \App\System::APILogWrite($request->all(), $this->successResponse([], $success_message, 200, $now));
                return $this->successResponse([], $success_message, 200, $now);
            } else throw new \Exception("You do not have sufficient points.");
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }

    /**
     *  Profile Image Upload
     *  @param $image_url
     *  @return $user_profile_image
     */

    public function appUserProfileImageUpload(Request $request)
    {

        try {

            $now = date('Y-m-d H:i:s');
            $validator = Validator::make($request->all(), [
                //'image_url' => ['required','image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048']
                'image_url' => ['required', 'mimes:jpeg,png,jpg,gif,svg']
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(), $this->validationErrorResponse($validator->errors(), 400, $now));
                return $this->validationErrorResponse($validator->errors(), 400, $now);
            }

            #upload image
            $mobile = $request->user->user_mobile;
            $image = $request->file('image_url');
            $img_location = $image->getRealPath();
            $img_ext = $image->getClientOriginalExtension();
            $user_profile_image = \App\User::UserImageUpload($img_location, $mobile, $img_ext);

            #updateImagePath
            $request->user->user_profile_image = $user_profile_image;
            $request->user->updated_at = $now;
            $request->user->save();
            System::EventLogWrite('update.users.user_profile_image', $user_profile_image);

            $participate_image_update = Participate::where('participate_mobile', $request->user->user_mobile)->update(['participate_profile_image' => $user_profile_image, 'updated_at' => $now]);
            System::EventLogWrite('update.Participate.participate_mobile', $user_profile_image);

            if (($request->user->user_role) == "surveyer") {
                $surveyer_image_update = Surveyer::where('surveyer_mobile', $request->user->user_mobile)->update(['surveyer_profile_image' => $user_profile_image, 'updated_at' => $now]);
                System::EventLogWrite('update.Surveyer.surveyer_mobile', $user_profile_image);
            }

            $data['user_profile_image'] = $request->user->user_profile_image;

            \App\System::APILogWrite($request->all(), $this->successResponse($data, 'Profile image updated successfully', 200, $now));
            return $this->successResponse($data, 'Profile image updated successfully', 200, $now);
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }

    /**
     *  Survey Campaign Question
     *  @param $campaign_id
     *  @return $list
     * NB: question_for_option_1 must be filled up.
     */

    public function appSurveyCampaignQuestion(Request $request, $campaign_id)
    {

        try {

            $now = date('Y-m-d H:i:s');

            #ParticipatationCheck
            if (!empty($request->user->user_mobile)) {
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', $request->user->user_mobile)->first();
            } else {
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_anonymous', $request->user->device_id)->first();
            }

            if (isset($campaign_check->id))
                throw new \Exception('You have already completed the survey');


            #CampaingInfo
            $app_campaign_info = Cache::remember('app_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {

                $current_date = date("Y-m-d");
                $campaign_info = Campaign::where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign', '!=', 1)
                    ->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                    ->whereDate('campaign_tbl.campaign_end_date', '>=', $current_date)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    // ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id','campaign_tbl.is_conditional_question')
                    #login required condition add
                    //->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id', 'campaign_tbl.is_conditional_question', 'campaign_tbl.is_login_required')
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();

                return $campaign_info;
            });

            if (!isset($app_campaign_info->campaign_id))
                throw new \Exception('Invalid Campaign');

            #CampaignZoneCheck
            if($app_campaign_info->is_login_required==1){
                if (isset($app_campaign_info->campaign_zone) && !empty($app_campaign_info->campaign_zone)) {
                    if (!empty($request->user->user_mobile)) {
    
                        if (isset($app_campaign_info->campaign_postcode) && !empty($app_campaign_info->campaign_postcode)) {
                       
                            $zone_validation = \DB::table('campaign_tbl')
                                ->where('campaign_tbl.id', $campaign_id)
                                ->where(function ($query) use ($request) {
                                    if (!empty($request->user->district)) {
                                        $query->where('campaign_tbl.campaign_zone', 'like', "%" . $request->user->district . "%");
                                    } else {
                                        $query->whereRaw('1 = 0'); // Always false condition
                                    }
                                })
                                ->where(function ($query) use ($request) {
                                    if (!empty($request->user->post_code)) {
                                        $query->where('campaign_tbl.campaign_postcode', 'like', "%" . $request->user->post_code . "%");
                                    } else {
                                        $query->whereRaw('1 = 0'); // Always false condition
                                    }
                                })
                                ->first();
    
                        } else {
                            
                            $zone_validation = \DB::table('campaign_tbl')
                                ->where('campaign_tbl.id', $campaign_id)
                                ->where(function ($query) use ($request) {
                                    if (!empty($request->user->district)) {
                                        $query->where('campaign_tbl.campaign_zone', 'like', "%" . $request->user->district . "%");
                                    } else {
                                        $query->whereRaw('1 = 0'); // Always false condition
                                    }
                                })
                                ->first();
                        }
    
                        if (!isset($zone_validation->id)) {
                            throw new \Exception('Your zone is not eligible for this Campaign ');
                        }
                    } else {
                        throw new \Exception('Please login or Registration required to participate this campaign');
                    }
                } 
            }
            

            #CampaignTargetCheck
            if (!empty($request->user->user_mobile) && isset($app_campaign_info->id)) {
                if ($request->user->user_role == 'surveyer') {
                    $total_surveyer_participant = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile', '!=', Null)
                        ->count();

                    if ($total_surveyer_participant >= $app_campaign_info->campaign_target_user) {
                        throw new \Exception('The campaign participant numbers have been met.');
                    }
                }
                if ($request->user->user_role == 'participate') {
                    $total_valid_participate = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_mobile', '!=', Null)
                        ->count();

                    if ($total_valid_participate >= $app_campaign_info->campaign_target_user) {
                        throw new \Exception('The campaign participant numbers have been met.');
                    }
                }
            }


            #CampaignType Check
            $data['campaign'] = $app_campaign_info;
            $data['is_last'] = 0;

            #CampaignQuestionAnswerCount
            if (!empty($request->user->user_mobile)) {
                $total_answer_count = QuestionAnswer::where('answer_campaign_id', $campaign_id)->where('answer_participate_mobile', $request->user->user_mobile)->count();
            } else {
                $total_answer_count = QuestionAnswer::where('answer_campaign_id', $campaign_id)->where('answer_participate_anonymous', $request->user->device_id)->count();
            }

            #CampaignLevelQuestion
            $app_level_questions = Cache::remember('app_campaign_level_' . $campaign_id, 30, function () use ($campaign_id) {

                $questionIds = CampaignFlow::selectRaw('MIN(conditional_question_id) as conditional_question_id, conditional_question_level')
                    ->where('conditional_question_campaign_id', $campaign_id)
                    ->where('conditional_question_branch', 0)
                    ->groupBy('conditional_question_level')
                    ->orderBy('conditional_question_level', 'asc')
                    ->pluck('conditional_question_id');

                return $questionIds;
            });

            $campaign_level = count($app_level_questions);
            $data['total_question'] = $campaign_level;

            #CampaignQuestionCheck
            if ($total_answer_count > 0) {

                #LastQuestionAnswer
                if (!empty($request->user->user_mobile)) {
                    $last_question_ans = QuestionAnswer::where('answer_campaign_id', $campaign_id)->where('answer_participate_mobile', $request->user->user_mobile)->orderby('id', 'desc')->first();
                } else {
                    $last_question_ans = QuestionAnswer::where('answer_campaign_id', $campaign_id)->where('answer_participate_anonymous', $request->user->device_id)->orderby('id', 'desc')->first();
                }

                $colum_option = '';
                for ($i = 1; $i <= 11; $i++) {
                    $options = 'question_answer_option_' . $i;
                    if (isset($last_question_ans->$options) && !empty($last_question_ans->$options)) {
                        $colum_option = 'question_for_option_' . $i;
                        $colum_number = $i;
                    }
                }

                if (empty($colum_option))
                    throw new \Exception('Last question answer missing');

                #FindNextCondtionQuestionProcess
                $last_flow_ans = CampaignFlow::find($last_question_ans->answer_flow_id);

                if(!isset($last_flow_ans->id))
                    throw new \Exception('Last question Flow missing');

                //brach_option_check
                $jump_question = $last_flow_ans->$colum_option;

                if ($jump_question == -1) { //no jump & goto next level


                    $current_level = $last_flow_ans->conditional_question_level + 1;

                    $survey_question_info = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                        ->leftJoin('question_tbl as qd', 'campaign_flow_question_tbl.conditional_question_id', '=', 'qd.id')
                        ->select([
                            'campaign_flow_question_tbl.id as flow_id',
                            'qd.*',

                        ])
                        ->where('campaign_flow_question_tbl.conditional_question_level', $current_level)
                        ->where('campaign_flow_question_tbl.conditional_question_branch', 0)
                        ->orderBy('conditional_question_level', 'asc')
                        ->orderBy('conditional_question_branch', 'asc')
                        ->first();

                    if (!isset($survey_question_info->id))
                        throw new \Exception('Campaign Flow Question missing');

                    #PositionSet
                    $get_floq_pos = CampaignFlow::find($survey_question_info->flow_id);
                    $survey_question_info->question_position = $get_floq_pos->conditional_question_level;

                    $data['question'] = $survey_question_info;

                } else { //level next question with option

                    $survey_question_info = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                        ->leftJoin('question_tbl as qd', 'campaign_flow_question_tbl.conditional_question_id', '=', 'qd.id')
                        ->select([
                            'campaign_flow_question_tbl.id as flow_id',
                            'qd.*',

                        ])
                        ->where('conditional_question_parent_id', $last_flow_ans->conditional_question_id)
                        ->where('conditional_question_child', $colum_number)

                        ->orderBy('conditional_question_level', 'asc')
                        ->orderBy('conditional_question_branch', 'asc')
                        ->first();

                    if (!isset($survey_question_info->id))
                        throw new \Exception('Campaign Flow Question missing');

                    #PositionSet
                    $get_floq_pos = CampaignFlow::find($survey_question_info->flow_id);
                    $survey_question_info->question_position = $get_floq_pos->conditional_question_level.".".$get_floq_pos->conditional_question_branch;

                    $data['question'] = $survey_question_info;
                }
            } else {
                //$current_level=1;
                //First Fetch the question based on the level and branch
                $survey_question_info = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                    ->leftJoin('question_tbl as qd', 'campaign_flow_question_tbl.conditional_question_id', '=', 'qd.id')
                    ->select([
                        'campaign_flow_question_tbl.id as flow_id',
                        'qd.*',

                    ])
                    ->orderBy('conditional_question_level', 'asc')
                    ->orderBy('conditional_question_branch', 'asc')
                    ->first();

                if (!isset($survey_question_info->id))
                    throw new \Exception('Campaign Flow Question missing');

                #PositionSet
                $get_floq_pos = CampaignFlow::find($survey_question_info->flow_id);
                $survey_question_info->question_position = $get_floq_pos->conditional_question_level;

                $data['question'] = $survey_question_info;
            }

            #LastQuestionCheck
            $current_flow_question = CampaignFlow::find($survey_question_info->flow_id);

            if ($current_flow_question->conditional_question_level == $campaign_level) { //last level
                $next_flow_question = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                    ->where('conditional_question_parent_id', $current_flow_question->conditional_question_id)->first();

                if (!isset($next_flow_question->id)) {
                    $data['is_last'] = 1;
                }
            }

            \App\System::APILogWrite($request->all(), $this->successResponse($data, 'Get Survey Campaign Question', 200, $now));
            return $this->successResponse($data, 'Get Survey Campaign Question', 200, $now);
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            //System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }

    /**
     *  Survey Campaign Question Answer Audio File submit
     *  @param $campaign_id
     *  @return $file
     */

    public function appSurveyCampaignAudioQuestionAnswerSubmit(Request $request)
    {
        // return $request->all();
        try {
            $now = date('Y-m-d H:i:s');

            $validator = Validator::make(
                $request->all(),
                [
                    // 'audio' => 'required|mimes:mp3,wav,ogg|max:20480',
                    'audio' => 'required|max:20480',
                ],
                [
                    'audio.required' => 'Please upload an audio file.',
                    // 'audio.mimes' => 'Only mp3, wav, and ogg files are allowed.',
                    'audio.max' => 'The audio file must not be larger than 20MB.',
                ]
            );


            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(), $this->validationErrorResponse($validator->errors(), 400, $now));
                return $this->validationErrorResponse($validator->errors(), 400, $now);
            }

            if ($request->hasFile('audio')) {
                $audio = $request->file('audio');
                $random = rand(1, 999999);

                $fileName = $random . time() . '_' . 'recorded_audio.wav'; // Name for the uploaded file

                // Move the uploaded file to the desired location
                $audio->move(public_path('uploads'), $fileName);

                $data = array();

                $data['file_path'] = 'https://cms.surveylancer.com/uploads/' . $fileName;


                \App\System::APILogWrite($request->all(), $this->successResponse($data, 'Get Survey Campaign Question', 200, $now));
                return $this->successResponse($data, 'Audio saved successfully', 200, $now);
            }
            return response()->json(['message' => 'No audio file received'], 400);
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }

    /**
     *  Survey Campaign Question Answer submit
     *  @param $campaign_id
     *  @return $list
     */

    public function appSurveyCampaignQuestionAnswerSubmit(Request $request, $campaign_id)
    {

        try {

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'is_last' => 'required|in:0,1',
                'is_new_login' => 'required|in:0,1',
                'answer_campaign_id' => 'required|numeric',
                'answer_flow_id' => 'required|numeric',
                'answer_question_id' => 'required|numeric',
                'question_type' => 'required|in:single,multi',
                'question_answer_type' => 'required',
                'question_answer_text_value' => '',
                'question_answer_audio_value' => '',  //Audio validation add
                'question_answer_option_key' => '',
                'question_answer_option_value' => '',
                // 'question_answer_option_key' => 'required|array',
                // 'question_answer_option_value' => 'required|array',
                'company_name' => 'required_if:is_company,1',
                'latitude' => 'required_if:is_last,1',
                'longitude' => 'required_if:is_last,1',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(), $this->validationErrorResponse($validator->errors(), 400, $now));
                return $this->validationErrorResponse($validator->errors(), 400, $now);
            }

            if ($campaign_id != $request->answer_campaign_id)
                throw new \Exception('Campaign Answer ID not valid');

            #QuestionInfoCheck
            $question_info = Question::where('question_campaign_id', $campaign_id)->where('id', $request->answer_question_id)->first();
            if (!isset($question_info->id))
                throw new \Exception('Invalid question ID');

            #ParticipatationCheck
            if (!empty($request->user->user_mobile)) {
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', $request->user->user_mobile)->first();
            } else {
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_anonymous', $request->user->device_id)->first();
            }

            if (isset($campaign_check->id))
                throw new \Exception('You have already completed the survey');


            #CampaingInfo
            $app_campaign_info = Cache::remember('app_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {
                $current_date = date("Y-m-d");
                $campaign_info = Campaign::where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign', '!=', 1)
                    ->whereDate('campaign_tbl.campaign_end_date', '>=', $current_date)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id', 'campaign_tbl.is_conditional_question')
                    ->first();

                return $campaign_info;
            });


            #CampaignLevelQuestion
            $app_level_questions = Cache::remember('app_campaign_level_' . $campaign_id, 30, function () use ($campaign_id) {

                $questionIds = CampaignFlow::selectRaw('MIN(conditional_question_id) as conditional_question_id, conditional_question_level')
                    ->where('conditional_question_campaign_id', $campaign_id)
                    ->where('conditional_question_branch', 0)
                    ->groupBy('conditional_question_level')
                    ->orderBy('conditional_question_level', 'asc')
                    ->pluck('conditional_question_id');

                return $questionIds;
            });


            if (!isset($app_campaign_info->campaign_id))
                throw new \Exception('Invalid Campaign');


            #QuestionAnserSubmit
            $question_answer_data['answer_campaign_id'] = $request->answer_campaign_id;
            $question_answer_data['answer_flow_id'] = $request->answer_flow_id;
            $question_answer_data['answer_question_id'] = $request->answer_question_id;



            $question_answer_data['question_answer_type'] = $request->question_type;
            $question_answer_data['question_answer_title'] = $request->question_answer_title;
            $question_answer_data['created_at'] = $now;
            $question_answer_data['updated_at'] = $now;
            $question_answer_data['question_answer_status'] = 0;

            if (isset($request->question_answer_type) && ($request->question_answer_type == 'text')) {
                $question_answer_data['question_answer_text_value'] = $request->question_answer_text_value;
            } else if (isset($request->question_answer_type) && ($request->question_answer_type == 'audio')) {  //audio file save
                $question_answer_data['question_answer_audio_value'] = $request->question_answer_audio_value;
            } else {
                foreach ($request->question_answer_option_value as $node => $answer) {

                    $option_name = 'question_answer_option_' . $request->question_answer_option_key[$node];
                    $question_answer_data[$option_name] = $answer;
                }
            }



            DB::beginTransaction();
            if (!empty($request->user->user_mobile)) {
                $question_answer_data['answer_participate_mobile'] = $request->user->user_mobile;

                $question_answer_data_insertOrUpdate = QuestionAnswer::updateOrCreate(
                    [
                        'answer_campaign_id' => $question_answer_data['answer_campaign_id'],
                        'answer_flow_id' => $question_answer_data['answer_flow_id'],
                        'answer_question_id' => $question_answer_data['answer_question_id'],
                        'answer_participate_mobile' => $question_answer_data['answer_participate_mobile'],
                    ],
                    $question_answer_data
                );
            } else {

                $question_answer_data['answer_participate_anonymous'] = $request->user->device_id;
                $question_answer_data_insertOrUpdate = QuestionAnswer::updateOrCreate(
                    [
                        'answer_campaign_id' => $question_answer_data['answer_campaign_id'],
                        'answer_flow_id' => $question_answer_data['answer_flow_id'],
                        'answer_question_id' => $question_answer_data['answer_question_id'],
                        'answer_participate_anonymous' => $question_answer_data['answer_participate_anonymous'],
                    ],
                    $question_answer_data
                );
            }
            System::EventLogWrite('updateOrCreate.QuestionAnswer ', json_encode($question_answer_data_insertOrUpdate));


            #CampaignClose
            if ($request->is_last == 1) {

                #CampaignAnswerUpdateAsLoggedInuser
                if ($request->is_new_login == 1) {
                    $updaet_new_login = QuestionAnswer::where('answer_participate_anonymous', $request->user->device_id)->where('answer_campaign_id', $campaign_id)->update(['answer_participate_mobile' => $request->user->user_mobile]);
                    System::EventLogWrite('update.is_new_login', json_encode($updaet_new_login));
                }

                #LastQuestionCheck
                if (!empty($request->user->user_mobile)) {
                    $question_answer_count = QuestionAnswer::where('answer_participate_mobile', $request->user->user_mobile)->where('answer_campaign_id', $campaign_id)->whereIn('answer_question_id', $app_level_questions->toArray())->count();
                } else {
                    $question_answer_count = QuestionAnswer::where([
                        'answer_participate_anonymous' => $request->user->device_id,
                        'answer_campaign_id' => $campaign_id,
                    ])
                        ->whereIn('answer_question_id', $app_level_questions->toArray())
                        ->count();
                }


                #General cmapaign check 26-05-2024
                if (count($app_level_questions) != $question_answer_count)
                    throw new \Exception('It is not a last question');

                $total_earn_points = Question::where('question_campaign_id', $campaign_id)->whereNotIn('answer_type', ['matrix', 'flash_image', 'audio'])->sum('question_points');

                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id'] = $app_campaign_info->campaign_id;
                $campaign_participate_data['participate_campaign_name'] = $app_campaign_info->campaign_title;
                $campaign_participate_data['campaign_participate_status'] = 1;
                $campaign_participate_data['complete_participation'] = 1;
                $campaign_participate_data['participate_prize_amount'] = $total_earn_points;
                $campaign_participate_data['updated_at'] = $now;
                $campaign_participate_data['permission_for_analysis'] = 1;
                $campaign_participate_data['created_at'] = $now;
                $campaign_participate_data['campaign_participate_latitude'] = $request->latitude;
                $campaign_participate_data['campaign_participate_longitude'] = $request->longitude;

                if (!empty($request->user->user_mobile)) {

                    $participate_info = Participate::where('participate_mobile', $request->user->user_mobile)->first();

                    if (!isset($participate_info->id))
                        throw new \Exception('Invalid Participate');

                    $campaign_participate_data['campaign_participate_mobile'] = $request->user->user_mobile;
                    $campaign_participate_data['campaign_participate_occupation'] = $participate_info->participate_occupation;
                    $campaign_participate_data['campaign_participate_age'] = $participate_info->participate_age;
                    $campaign_participate_data['campaign_participate_district'] = $participate_info->participate_district;
                    $campaign_participate_data['campaign_participate_post_code'] = $participate_info->participate_post_code;
                    $campaign_participate_data['campaign_participate_zone'] = $participate_info->participate_zone;
                    $campaign_participate_data['campaign_participate_address'] = $participate_info->participate_address;
                    $campaign_participate_data['disclose_name'] = 1;

                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_mobile' => $campaign_participate_data['campaign_participate_mobile'],
                            'participate_campaign_id' => $app_campaign_info->campaign_id,
                        ],
                        $campaign_participate_data
                    );

                    System::EventLogWrite('updateOrCreate.CampaignParticipate', json_encode($campaign_participate_insertOrUpdate));

                    #QuestionPointUpdate
                    $participate_info->participate_total_earn_points = ($participate_info->participate_total_earn_points) + ($total_earn_points);
                    $participate_info->save();

                    System::EventLogWrite('Update.Participate Points', $participate_info->participate_total_earn_points);
                } else {
                    $campaign_participate_data['campaign_participate_anonymous'] = $request->user->device_id;
                    $campaign_participate_data['disclose_name'] = 1;
                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_anonymous' => $request->user->device_id,
                            'participate_campaign_id' => $app_campaign_info->campaign_id,
                        ],
                        $campaign_participate_data
                    );
                    System::EventLogWrite('updateOrCreate.CampaignParticipate', json_encode($campaign_participate_insertOrUpdate));
                }

                DB::commit();
                \App\System::APILogWrite($request->all(), $this->successResponse([], 'Campaign successfully completed', 200, $now));
                return $this->successResponse([], 'Campaign successfully completed', 200, $now);
            } else {
                DB::commit();
                \App\System::APILogWrite($request->all(), $this->successResponse([], 'Question answer submitted successfully', 200, $now));
                return $this->successResponse([], 'Question answer submitted successfully', 200, $now);
            }
        } catch (\Exception $e) {
            DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }


    /**
     *  App user Notification List
     *  @return $list
     */

    public function appUserNotificationList(Request $request)
    {

        try {

            $now = date('Y-m-d H:i:s');

            #CampaignList
            $campaign_list = PushNotify::where('push_notification_tbl.push_user_id', $request->user->id)
                ->leftJoin('campaign_tbl', 'campaign_tbl.id', '=', 'push_notification_tbl.push_campaign_id')
                ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                ->Where(function ($query) {
                    $query->where('campaign_tbl.campaign_status', 1)
                        ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                        ->where('campaign_tbl.is_kiosk', '!=', '1')
                        ->where('campaign_tbl.is_hidden_campaign', '!=', 1);
                })
                ->select('push_notification_tbl.*', 'campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id', 'campaign_tbl.is_conditional_question')
                ->orderBy('campaign_tbl.id', 'DESC')
                ->get();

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

            if (count($campaign_list) > 0) {
                $survey_list = [];
                $count_visit = 0;
                $count_not_visit = 0;
                foreach ($campaign_list as $campaign) {
                    $temp = [];
                    $temp['push_message_id'] = $campaign->push_message_id;
                    $temp['push_type'] = $campaign->push_type;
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
                    $temp['is_visited'] = System::MultiArraySearchForValue($campaign->campaign_id, $is_visited) ? 1 : 0;

                    $survey_list[] = $temp;
                }

                #notification reach count

                $count_not_visit = count(array_filter($survey_list, function ($item) {
                    return $item['is_visited'] === 0;
                }));

                $count_visit = count(array_filter($survey_list, function ($item) {
                    return $item['is_visited'] === 1;
                }));

                $data['list'] = $survey_list;
                $data['visited'] = $count_visit;
                $data['not_visit'] = $count_not_visit;
                \App\System::APILogWrite($request->all(), $this->successResponse($data, 'Notification list', 200, $now));
                return $this->successResponse($data, 'Notification list', 200, $now);
            } else {
                $message = 'No Notification Found';
                System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
                return $this->errorResponse($message, 400, $now);
            }
        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(), $this->errorResponse($message, 400, $now));
            return $this->errorResponse($e->getMessage(), 400, $now);
        }
    }
}
