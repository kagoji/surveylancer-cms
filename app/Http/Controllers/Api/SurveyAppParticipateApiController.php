<?php

namespace App\Http\Controllers\Api;

use App\User;
use App\Common;
use App\System;
use App\Category;
use App\Participate;
use App\Traits\APIResponse;
use App\CampaignParticipate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class SurveyAppParticipateApiController extends Controller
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
     * Particiapte Home page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appParticipateHome(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            #CategoryListWithCount
            $survey_category_list_with_count = Cache::remember('app_participate_survey_category_list_with_count', 30, function () {

                $category_list = Category::where('category_tbl.category_status', 1)
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->Where(function ($query) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->where('campaign_tbl.campaign_for','!=', 'surveyer')
                            ->where('campaign_tbl.is_hidden_campaign','!=', 1);
                    })
                    ->select(\DB::raw('COUNT(campaign_tbl.id) as total_active_campaign'), 'category_tbl.id as category_id', 'category_tbl.category_name', 'category_tbl.category_image')
                    ->groupBy('category_tbl.id')
                    ->get();
                return $category_list;

            });

            return $this->successResponse($survey_category_list_with_count,'Participate Home Page',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     * @param $mobile_number ;
     * @param $passowrd ;
     * @param $user_name ;
     * @param $device_id ;
     * @return $access_token
     */

     public function appParticipateRegistration(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'user_name' => 'required|max:30',
                'user_mobile' => 'required|numeric',
                'password' => 'required|min:6',
                'device_id' => 'required',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            $device_id = (System::SerialNumberCheck($request->device_id)) ?$request->device_id:"";

            if(empty($device_id))
                throw new \Exception("Device Id is Required.");

            $user_mobile = substr($request->input('user_mobile'),-11);
            $join_points = Common::signUpRewardPoint();
            $participate_points_data = Common::profilePointsList();

            $participate_info = Participate::where('participate_mobile', $user_mobile)->first();
            $login_data_info = User::where('user_mobile', $user_mobile)->first();


            if(isset($participate_info->id) || isset($login_data_info->id))
                 throw new \Exception('You already have an account. Please log in to continue');


            $slug = explode(' ', strtolower($request->user_name));
            $surveyer_name_slug = implode('-', $slug);
            $profile_update_surveyer['surveyer_name_slug'] = $surveyer_name_slug;

            DB::beginTransaction();
            #ParticipateData
            $participate = new Participate();
            $participate->participate_mobile = $user_mobile;
            $participate->participate_name = $request->user_name;
            $participate->participate_name_slug = $surveyer_name_slug;
            $participate->participate_total_earn_points = $join_points;
            $participate->participate_join_date = date('Y-m-d');
            $participate->created_at = $now;
            $participate->save();
            System::EventLogWrite('Sign up Participate complete.', json_encode($participate));

            $profile['profile']=$participate;
           
            #userTableData
            $user = new User();
            $user->name = ucwords($request->user_name);
            $user->name_slug = $surveyer_name_slug;
            $user->user_mobile = $user_mobile;
            $user->password = bcrypt($request->password);
            $user->plain_password = $request->password;
            $user->user_type = 'app';
            $user->user_role = 'participate';
            $user->status = 'active';
            $user->login_status = '1';
            $user->profile_complete_percent = $participate_points_data['participate_name']+$participate_points_data['participate_mobile'];
            $user->device_id = $request->device_id;
            $user->created_at = $now;
            $user->save();

            System::EventLogWrite('Sign up User complete.', json_encode($user));

            DB::commit();
            $credentials = [
                'user_mobile' => $user_mobile,
                'password' => $request->password,
                'user_role'=>'participate',
                'status' => "active"
            ];

            if (Auth::attempt($credentials)) {
               
                $secretKey = Config('app.appToken');
                $tokenExpire = Config('app.tokenExpire');
                $refrshTokenExpire = Config('app.refrshTokenExpire');

                #AccessToken 
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $tokenExpire minutes"));
                $encrypToken = System::EncryptData($format);
                $profile['access_token'] = $encrypToken;

                #RefreshToken
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $refrshTokenExpire minutes"))."::refresh";
                $encrypToken = System::EncryptData($format);
                $profile['refresh_token'] = $encrypToken;

                \App\System::APILogWrite($request->all(),$this->successResponse($profile,'Participate registration completed successfully',200,$now));
                return $this->successResponse($profile,'Participate registration completed successfully',200,$now);


    
            }else {
                System::APILogWrite($request->all(),$this->errorResponse("Something wrong in authentication.Please try again.",401,$now));
                return $this->errorResponse("Something wrong in authentication.",401,$now);
            }
            

        }catch(\Exception $e){
            DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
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
}
