<?php

namespace App\Http\Controllers\Api;

use App\User;
use App\Common;
use App\System;
use App\Campaign;
use App\Category;
use App\Surveyer;
use App\Participate;
use App\SurveyerAssign;
use App\Traits\APIResponse;
use App\CampaignParticipate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class SurveyAppSurveyorApiController extends Controller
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

        #SurveyerCheck
        $this->middleware(function ($request, $next) {
            if ($request->user->user_role =="surveyer"){
                return $next($request);
            }else{
                $now = date('Y-m-d H:i:s');
                $message = "You are not authorized surveyer";
                System::ErrorLogWrite($message);
                System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
                return $this->errorResponse($message,400,$now);
            }
                
        });

    }

    /**
     * Surveyor Home page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appSurveyorHome(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            #CategoryListWithCount
            $survey_category_list_with_count = Cache::remember('app_serveyer_survey_category_list_with_count', 30, function () {

                $category_list = Category::where('category_tbl.category_status', 1)
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->Where(function ($query) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->where('campaign_tbl.campaign_for','!=', 'surveyer')
                            ->where('campaign_tbl.is_hidden_campaign','!=', 1);
                    })
                    ->select(DB::raw('COUNT(campaign_tbl.id) as total_active_campaign'), 'category_tbl.id as category_id', 'category_tbl.category_name', 'category_tbl.category_image')
                    ->groupBy('category_tbl.id')
                    ->get();
                return $category_list;

            });

            $data['lancer'] = $survey_category_list_with_count;
            $data['task_assign'] = SurveyerAssign::getSurveyerTaskAssignList($request->user->user_mobile);


            return $this->successResponse($data,'Surveyor Home Page',200,$now);
            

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

     public function appSurveyorRegistration(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'surveyer_name' => 'required|max:30',
                'surveyer_email' => 'email',
                'surveyer_mobile' => 'required|numeric',
                'surveyer_district' => 'required',
                'surveyer_address' => 'required',
                'surveyer_post_code' => 'required',
                'surveyer_nid' => 'required|numeric|unique:surveyer_tbl',
                'password' => 'required|min:6',
                'device_id' => 'required'
            ]);


            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            $user_mobile = substr($request->input('surveyer_mobile'),-11);
        

            $participate_info = Participate::where('participate_mobile', $user_mobile)->first();
            $survey_info = Surveyer::where('surveyer_mobile', $user_mobile)->first();
            $login_data_info = User::where('user_mobile', $user_mobile)->first();


            if(isset($participate_info->id) || isset($login_data_info->id)|| isset($survey_info->id))
                 throw new \Exception('You already have an account. Please log in to continue');
            
            $join_points = Common::signUpRewardPoint();
            $participate_profile_percent_data = Common::profilePointsList();


            $slug = explode(' ', strtolower($request->surveyer_name));
            $surveyer_name_slug = implode('-', $slug);

            DB::beginTransaction();
            #SurveyerData
            $surveyer = new Surveyer();
            $surveyer->surveyer_name = $request->surveyer_name;
            $surveyer->surveyer_name_slug = $surveyer_name_slug;
            $surveyer->surveyer_email = $request->surveyer_email;
            $surveyer->surveyer_mobile = $user_mobile;
            $surveyer->surveyer_join_date = date('Y-m-d');
            $surveyer->surveyer_district= $request->surveyer_district;
            $surveyer->surveyer_post_code= $request->surveyer_post_code;
            $surveyer->surveyer_address= $request->surveyer_address;
            $surveyer->surveyer_nid= $request->surveyer_nid;
            $surveyer->surveyer_zone= $request->surveyer_zone;
            $surveyer->created_at = $now;
            $surveyer->updated_at= $now;
            $surveyer->save();
            System::EventLogWrite('Sign up surveyer complete.', json_encode($surveyer));

            #ParticipateData
            $participate = new Participate();
            $participate->participate_mobile = $user_mobile;
            $participate->participate_name= $request->surveyer_name;
            $participate->participate_name_slug= $surveyer_name_slug;
            $participate->participate_email= $request->surveyer_email;
            $participate->participate_age= $request->surveyer_age;
            $participate->participate_date_of_birth= $request->surveyer_age;
            $participate->participate_district= $request->surveyer_district;
            $participate->participate_post_code= $request->surveyer_post_code;
            $participate->participate_address= $request->surveyer_address;
            $participate->participate_nid= $request->surveyer_nid;
            $participate->participate_gender= $request->surveyer_gender;
            $participate->participate_religion= $request->surveyer_religion;
            $participate->participate_occupation= $request->surveyer_occupation;
            $participate->participate_zone= $request->surveyer_zone;
            $participate->participate_school= $request->surveyer_school;
            $participate->participate_collage= $request->surveyer_collage;
            $participate->participate_university= $request->surveyer_university;
            $participate->participate_company= $request->surveyer_company_name;
            $participate->participate_designation= $request->surveyer_company_designation;
            $participate->participate_family_member= $request->surveyer_family_member;
            $participate->participate_family_details= $request->surveyer_family_details;
            $participate->participate_total_earn_points = $join_points;
            $participate->participate_join_date = date('Y-m-d');
            $participate->updated_at= $now;
            $participate->created_at = $now;
            $participate->save();
            System::EventLogWrite('Sign up Participate complete.', json_encode($participate));

            #Profile Update Point Calculate
            $update_point = 0;
            $profile_update_participate = $participate->toArray();
            foreach ($profile_update_participate as $node => $participate) {
                if (!empty($profile_update_participate[$node])) {
                    if (isset($participate_profile_percent_data[$node]))
                        $update_point = $update_point + $participate_profile_percent_data[$node];
                }
            }
            System::EventLogWrite('Profile Update Point Calculate.', $update_point);

            #UpdateParticipate
            $profile_complete_percent = ($update_point>100)?100:$update_point;
            


            #userTableData
            $user = new User();
            $user->name = ucwords($request->surveyer_name);
            $user->name_slug = $surveyer_name_slug;
            $user->user_mobile = $user_mobile;
            $user->password = bcrypt($request->password);
            $user->plain_password = $request->password;
            $user->nid = $request->surveyer_nid;
            $user->district = $request->surveyer_district;
            $user->post_code = $request->surveyer_post_code;
            $user->user_type = 'app';
            $user->user_role = 'surveyer';
            $user->status = 'active';
            $user->login_status = '1';
            $user->profile_complete_percent = $profile_complete_percent;
            $user->profile_complete_status = ($profile_complete_percent >= 100)?1:0;
            $user->device_id = $request->device_id;
            $user->created_at = $now;
            $user->save();

            System::EventLogWrite('Sign up User complete.', json_encode($user));

            DB::commit();
            $credentials = [
                'user_mobile' => $user_mobile,
                'password' => $request->password,
                'user_role'=>'surveyer',
                'status' => "active"
            ];

            if (Auth::attempt($credentials)) {
               
                $secretKey = Config('app.appToken');
                $tokenExpire = Config('app.tokenExpire');
                $refrshTokenExpire = Config('app.refrshTokenExpire');
                $profile['profile']=$surveyer;
                #AccessToken 
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $tokenExpire minutes"));
                $encrypToken = System::EncryptData($format);
                $profile['access_token'] = $encrypToken;

                #RefreshToken
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $refrshTokenExpire minutes"))."::refresh";
                $encrypToken = System::EncryptData($format);
                $profile['refresh_token'] = $encrypToken;

                \App\System::APILogWrite($request->all(),$this->successResponse($profile,'Surveyor registration completed successfully',200,$now));
                return $this->successResponse($profile,'Surveyor registration completed successfully',200,$now);
    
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
     *  Surveyer Assign History List 
     *  @return $list
     */

     public function appSurveyerAssignHistoryList(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            #history_list
            $assign_history = Cache::remember('app_surveyer_assign_history_list_' . $request->user->id, 5, function () use ($request) {

                $surveyer_assign_info = SurveyerAssign::where('surveyer_assign_tbl.assign_surveyer_mobile', 'LIKE', $request->user->user_mobile)
                        ->orderby('id', 'desc')
                        ->select('surveyer_assign_tbl.assign_campaign_id')
                        ->get()->toArray();

                    if (!empty($surveyer_assign_info)) {

                        $all_content = Campaign::orderby('campaign_tbl.id', 'desc')
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_campaign_id', '=', 'campaign_tbl.id')
                            ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                            ->whereIn('campaign_tbl.id', $surveyer_assign_info)
                            ->where('surveyer_assign_tbl.assign_surveyer_mobile', 'LIKE', $request->user->user_mobile)
                            ->where('campaign_tbl.campaign_for', '!=', 'individual')
                            ->select('surveyer_assign_tbl.id AS surveyer_assign_id', 'campaign_tbl.*', 'surveyer_assign_tbl.assign_surveyer_name', 'surveyer_assign_tbl.assign_surveyer_mobile', 'surveyer_assign_tbl.assign_zone', 'surveyer_assign_tbl.assign_target', 'surveyer_assign_tbl.surveyer_prize_amount', 'surveyer_assign_tbl.validate_refference', 'surveyer_assign_tbl.success_status', 'surveyer_assign_tbl.assign_status', 'surveyer_assign_tbl.assign_campaign_complain', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                            ->get();

                    } else {
                        $all_content = [];
                    }


                    if (isset($all_content) && count($all_content) > 0) {
                        foreach ($all_content as $key => $list) {
                 
                            $list->total_participate = CampaignParticipate::where('participate_campaign_id', $list->id)
                                ->where('campaign_participate_surveyer_mobile', 'LIKE', $request->user->user_mobile)
                                ->count();

                            $list->target_participate = isset($list->assign_target) ? $list->assign_target : 0;
                            $list->total_verified_participate = CampaignParticipate::getAllVerifiedParticipate($list->id, 'LIKE', $request->user->user_mobile);

                            $list->total_anonymous_participate = CampaignParticipate::getAllAnonymousParticipate($list->id, 'LIKE', $request->user->user_mobile);

                        }
                    }

                    return $all_content;

            });
            $data['assign_history']= $assign_history;

            return $this->successResponse($data,'Get Surveyer Assign history successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }
}
