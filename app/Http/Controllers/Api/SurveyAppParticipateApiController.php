<?php

namespace App\Http\Controllers\Api;

use App\User;
use App\Common;
use App\System;
use App\Campaign;
use App\Category;
use App\Question;
use Carbon\Carbon;
use App\Participate;
use App\QuestionAnswer;
use App\Traits\APIResponse;
use App\CampaignParticipate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\ConditionalQuestionDetails;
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

        #SurveyerCheck
        $this->middleware(function ($request, $next) {
            if ($request->user->user_role =="participate"){
                return $next($request);
            }else{
                $now = date('Y-m-d H:i:s');
                $message = "You are not authorized participate";
                System::ErrorLogWrite($message);
                System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
                return $this->errorResponse($message,400,$now);
            }
                
        });

    }

    /**
     * Get Refresh Token
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function getRefreshToken(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $now= date('Y-m-d H:i:s');
            $secretKey = Config('app.appToken');
            $encrypToken = request()->bearerToken();

            if(empty($encrypToken ))
                throw new \Exception('Authorization needed');

            $decrypToken = System::DecryptData($encrypToken);
            $token = explode('::',$decrypToken);

            if(!isset($token[4]) || empty($token[4]) || ($token[4]!='refresh'))
                throw new \Exception('Refresh Token not mached');
            
            if(!isset($token[3]) || empty($token[3]))
                throw new \Exception('Invalid Authorization Token format');

            #TokenExpired
            $expiryDate = Carbon::parse($token[3]);
            $currentDate = Carbon::now();

            #TokenCheck
            $user = User::find($token[2]);
            if(!isset($user->id))
                throw new \Exception('Access Token Invalid');

            $tokenExpire = Config('app.tokenExpire');
            $refrshTokenExpire = Config('app.refrshTokenExpire');

            #AccessToken 
            $format = date('Y-m-d H:i:s')."::".$secretKey."::".$user->id."::".date("Y-m-d H:i:s", strtotime(" + $tokenExpire minutes"));
            $encrypToken = System::EncryptData($format);
            $profile['access_token'] = $encrypToken;


            \App\System::APILogWrite($request->all(),$this->successResponse($profile,'Token has been regenerated successfully',200,$now));
            return $this->successResponse($profile,'Token has been regenerated successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
     }

    /**
     * Particiapte Home page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appParticipateHome(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            #START SLIDER
            $get_top_slider_info = Cache::remember('app_home_top_slider_info_participate', 30, function () {

                $current_date = date("Y-m-d");
                $all_content = Campaign::where('campaign_tbl.campaign_status', 1)
                    ->wherein('campaign_tbl.campaign_for', ['individual','both'])
                    ->where('campaign_tbl.is_kiosk', 0)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                    ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    // ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_image', 'category_tbl.id', 'category_tbl.category_name','campaign_tbl.is_conditional_question')
                    #login required survey check
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_image', 'category_tbl.id', 'category_tbl.category_name','campaign_tbl.is_conditional_question','campaign_tbl.is_login_required')
                    ->orderBy('campaign_tbl.id', 'DESC')
                    ->take(5)
                    ->get();


                return $all_content;
            });
            $data['top_slider'] = $get_top_slider_info;

            #CategoryListWithCount
            $survey_category_list_with_count = Cache::remember('app_participate_survey_category_list_with_count', 30, function () {
                $current_date = date("Y-m-d");
                $category_list = Category::where('category_tbl.category_status', 1)
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->Where(function ($query) use ($current_date) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->wherein('campaign_tbl.campaign_for', ['individual','both'])
                            ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                            ->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                            ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date);
                    })
                    ->select(\DB::raw('COUNT(campaign_tbl.id) as total_active_campaign'), 'category_tbl.id as category_id', 'category_tbl.category_name', 'category_tbl.category_image')
                    ->groupBy('category_tbl.id')
                    ->get();
                return $category_list;

            });

            $data['top_slider'] = $get_top_slider_info;
            $data['category_list'] = $survey_category_list_with_count;

            return $this->successResponse($data,'Participate Home Page',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     


     /**
     * Particiapte Profile
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appParticipateProfile(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $participate_info = Participate::where('participate_mobile', 'LIKE', $request->user->user_mobile)
                        ->first();
            if(!isset($participate_info->id))
                throw new \Exception('Profile not found. Please contact with Help center.');

            $profile["user_id"]=$request->user->id;
            $profile["profile_image"]=   $participate_info->participate_profile_image;
            $profile["name"]=    $participate_info->participate_name;
            $profile["mobile"]=  $participate_info->participate_mobile;
            $profile["gender"]=  $participate_info->participate_gender;
            $profile["date_of_birth"]= $participate_info->participate_date_of_birth;
            $profile["age"]=     $participate_info->participate_age;
            $profile["religion"]=$participate_info->participate_religion;
            $profile["job"]=     $participate_info->participate_occupation;
            $profile["email"]=   $participate_info->participate_email;
            $profile["district"]=$participate_info->participate_district;
            $profile["nid"]=     $participate_info->participate_nid;
            $profile["postCode"]=$participate_info->participate_post_code;
            $profile["address"]= $participate_info->participate_address;
            $profile["zone"]=    $participate_info->participate_zone;
            $profile["school"]=  $participate_info->participate_school;
            $profile["college"]= $participate_info->participate_collage;
            $profile["versity"]= $participate_info->participate_university;
            $profile["company"]= $participate_info->participate_company;
            $profile["employ"]=  $participate_info->participate_designation;
            $profile["member"]=  $participate_info->participate_family_member;
            $profile["details"]= $participate_info->participate_family_details;
            $profile["user_role"]=$request->user->user_role;
            $profile["device_id"]=$request->user->device_id;
            $profile["profile_complete_percent"]=$request->user->profile_complete_percent;
            $profile["status"]=$request->user->status;

            $data['profile']=$profile;

            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Get Participate profile successfully',200,$now));
            return $this->successResponse($data,'Get Participate profile successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     * Particiapte Profile update
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appParticipateProfileUpdate(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $participate_info = Participate::where('participate_mobile', 'LIKE', $request->user->user_mobile)
                        ->first();
            if(!isset($participate_info->id))
                throw new \Exception('Participate Profile not found. Please contact with Help center.');


            $validator = Validator::make($request->all(), [
                'name' => 'nullable|max:30',
                'email' => 'nullable|email',
                'nid' => 'nullable|numeric',
       
            ]);


            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->validationErrorResponse($validator->errors(),400,$now));
                return $this->validationErrorResponse($validator->errors(),400,$now);
            }
            
          

           
            $slug = explode(' ', strtolower($request->name));
            $name_slug = implode('-', $slug);

            #ProfileDataSet
            $participate["participate_name"]=    $request->name;
            $participate["participate_name_slug"]=    $name_slug;
            $participate["participate_gender"]=    $request->gender;
            $participate["participate_age"]=    $request->age;
            $participate["participate_date_of_birth"]=    $request->date_of_birth;
            $participate["participate_religion"]=    $request->religion;
            $participate["participate_occupation"]=    $request->job;
            $participate["participate_email"]=    $request->email;
            $participate["participate_district"]=    $request->district;
            $participate["participate_nid"]=    $request->nid;
            $participate["participate_post_code"]=    $request->postCode;
            $participate["participate_address"]=    $request->address;
            $participate["participate_zone"]=    $request->zone;
            $participate["participate_school"]=    $request->school;
            $participate["participate_collage"]=    $request->college;
            $participate["participate_university"]=    $request->versity;
            $participate["participate_company"]=    $request->company;
            $participate["participate_designation"]=    $request->employ;
            $participate["participate_family_member"]=    $request->member;
            $participate["participate_family_details"]=    $request->details;
            $participate["updated_at"]=    $now;

            $participate_points_data = Common::profilePointsList();
            $update_point = 0;
            $participate_profile_update_check=[];
            foreach ($participate as $node => $profile) {
                #EmptyCheck
               
                if(!empty($profile))
                    $participate_profile_update_check[$node]=$profile;

                #PointCalCulate
                if (empty($participate_info->$node) && !empty($participate_profile_update_check[$node])) {

                    System::CustomLogWritter('temp','profile_update_point','CheckPoint'.$update_point);

                    if (isset($participate_points_data[$node]))
                        $update_point = $update_point + $participate_points_data[$node];
                }
            }
            System::CustomLogWritter('temp','profile_update_point','Total:'.$update_point);

            $user_profile_update_check=[];
            
            $user["name"]= $request->name;
            $user["name_slug"]= $name_slug;
            $user["email"]=    $request->email;
            $user["district"]=    $request->district;
            $user["nid"]=    $request->nid;
            $user["upzilla"]=    $request->upzilla;
            $user["post_code"]=    $request->postCode;
            $user["updated_at"]=    $now;

            foreach ($user as $node => $profile) {
                #EmptyCheck
                if(!empty($profile))
                    $user_profile_update_check[$node]=$profile;
            }
            $total_update_points = (isset($request->user->profile_complete_percent) && $request->user->profile_complete_percent<100) ? $update_point + $request->user->profile_complete_percent:$request->user->profile_complete_percent;
            $user_profile_update_check['profile_complete_percent'] = $total_update_points<100?$total_update_points:100;
            $user_profile_update_check['profile_complete_status'] = $user_profile_update_check['profile_complete_percent']>= 100?1:0;

            DB::beginTransaction();
            $user_profile_update = User::where('id',$request->user->id)->update($user_profile_update_check);
            System::EventLogWrite('User Profile Update.', json_encode($user_profile_update_check));

            $participate_profile_update= Participate::where('participate_mobile', 'LIKE', $request->user->user_mobile)->update($participate_profile_update_check);
            System::EventLogWrite('Participate Profile Update.', json_encode($participate_profile_update_check));
            $data =[];
            DB::commit();


            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Participate profile updated successfully',200,$now));
            return $this->successResponse($data,'Participate profile updated successfully',200,$now);
            

        }catch(\Exception $e){
            DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }
     

}
