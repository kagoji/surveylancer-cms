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
            $get_top_slider_info = Cache::remember('app_home_top_slider_info', 30, function () {


                $all_content = Campaign::where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                    ->where('campaign_tbl.is_kiosk', 0)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_image', 'category_tbl.id', 'category_tbl.category_name','campaign_tbl.is_conditional_question')
                    ->orderBy('campaign_tbl.id', 'DESC')
                    ->take(5)
                    ->get();


                return $all_content;
            });
            $data['top_slider'] = $get_top_slider_info;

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
                'name' => 'max:30',
                'email' => 'email',
                'nid' => 'numeric',
       
            ]);


            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }
            
          

           
            $slug = explode(' ', strtolower($request->name));
            $name_slug = implode('-', $slug);

            #ProfileDataSet
            $participate["participate_name"]=    $request->name;
            $participate["participate_name_slug"]=    $name_slug;
            $participate["participate_gender"]=    $request->gender;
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

      /**
     *  Survey Campaign Question
     *  @param $campaign_id
     *  @return $list
     */

     public function appSurveyCampaignQuestion(Request $request,$campaign_id){

        try{

            $now = date('Y-m-d H:i:s');

            #ParticipatationCheck
            if(!empty($request->user->user_mobile)){
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', $request->user->user_mobile)->first();
            }else{
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_anonymous', $request->user->device_id)->first();
            }
            
            if (isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');

            
            #CampaingInfo
            $app_campaign_info = Cache::remember('app_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {
                $campaign_info = Campaign::where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id','campaign_tbl.is_conditional_question')
                    ->first();
             
                return $campaign_info;

            });

            if (!isset($app_campaign_info->campaign_id))
                throw new \Exception('Invalid Campaign');
            
                
            #CampaignType Check
            $data['campaign'] = $app_campaign_info;
            $data['is_last'] = 0;
            
            #CampaignQuestionAnswerCount
            if(!empty($request->user->user_mobile)){
                $total_answer_count = QuestionAnswer::where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$request->user->user_mobile)->count();
            }else{
                $total_answer_count = QuestionAnswer::where('answer_campaign_id',$campaign_id)->where('answer_participate_anonymous',$request->user->device_id)->count();
            }
            

            #CampaignQuestionCheck
            if($app_campaign_info->is_conditional_question==1){

                #ConditionalCampaign
                $app_campaign_cond_question_count = Cache::remember('app_campaign_cond_question_count_' .$campaign_id, 30, function () use ($campaign_id) {
                    
                    $total_question_count = ConditionalQuestionDetails::where('conditional_question_campaign_id',$campaign_id)->count();
                    return $total_question_count;
    
                });

                #LastQuestionChek
                if(($total_answer_count+1)==($app_campaign_cond_question_count+1)){
                    $data['is_last'] = 1;
                }else{
                    $data['is_last'] = 0;
                }

                $data['total_question'] = $app_campaign_cond_question_count;

                if($total_answer_count>0){
                    #LastQuestionAnswer
                    if(!empty($request->user->user_mobile)){
                        $last_question_ans = QuestionAnswer::where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$request->user->user_mobile)->orderby('id', 'desc')->first();
                    }else{
                        $last_question_ans = QuestionAnswer::where('answer_campaign_id',$campaign_id)->where('answer_participate_anonymous',$request->user->device_id)->orderby('id', 'desc')->first();
                    }

                    $colum_option='';
                    for($i=1;$i<=11;$i++){
                        $options ='question_answer_option_'.$i;
                        if(isset($last_question_ans->$options) && !empty($last_question_ans->$options)){
                            $colum_option = 'question_for_option_'.$i;
                        }
                    }

                    if(empty($colum_option))
                        throw new \Exception('Last question answer missing');
                    
                    $next_quition_id = ConditionalQuestionDetails::where('conditional_question_id',$last_question_ans->answer_question_id)->where('conditional_question_campaign_id',$campaign_id)->select($colum_option)->first();

                    
                    if(empty($next_quition_id->$colum_option))
                        throw new \Exception('Branch question missing');

                        
                    #NextQuestion
                    $survey_question_info = Question::where('id', $next_quition_id->$colum_option)->where('question_campaign_id', $campaign_id)->where('question_status', '1')->first();

                   
                    
                    if(!isset($survey_question_info->id))
                        throw new \Exception('Campaign Question missing');
                    
                    $data['question'] = $survey_question_info;

                }else{
                    #FirstQuestion
                    $survey_question_info = Question::where('question_campaign_id', $campaign_id)->where('question_status', '1')->whereNotIn('answer_type',['matrix','flash_image','audio'])->orderby('question_position', 'asc')->first();

                    if(!isset($survey_question_info->id))
                        throw new \Exception('Campaign Question missing');
                    

                    $data['question'] = $survey_question_info;
                    
                }
                
                

            }else{
                #GeneralCampaign
                $app_campaign_question_count = Cache::remember('app_campaign_question_count_' .$campaign_id, 30, function () use ($campaign_id) {
                    
                    $total_question_count = Question::where('question_campaign_id',$campaign_id)->whereNotIn('answer_type',['matrix','flash_image','audio'])->count();
                    return $total_question_count;
    
                });

                $data['total_question'] = $app_campaign_question_count;
                #LastQuestionChek
                if(($total_answer_count+1)==$app_campaign_question_count){
                    $data['is_last'] = 1;
                }else{
                    $data['is_last'] = 0;
                }
              
                #GetQuestion
                if(!empty($request->user->user_mobile)){
                    $survey_question_info = Question::getAppServeyQuestionDataByMobile($campaign_id,$request->user->user_mobile);
                }else{
                    $survey_question_info = Question::getAppServeyQuestionDataByDevice($campaign_id,$request->user->device_id);
                }

                if(!isset($survey_question_info[0]->id))
                    throw new \Exception('Campaign Question missing');
                    

                $data['question'] = $survey_question_info[0];
            }

        
            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Get Survey Campaign Question',200,$now));
            return $this->successResponse($data,'Get Survey Campaign Question',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     *  Survey Campaign Question Answer submit
     *  @param $campaign_id
     *  @return $list
     */

     public function appSurveyCampaignQuestionAnswerSubmit(Request $request,$campaign_id){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'is_last' => 'required|in:0,1',
                'is_new_login' => 'required|in:0,1',
                'answer_campaign_id' => 'required|numeric',
                'answer_question_id' => 'required|numeric',
                'question_type' => 'required|in:single,multi',
                'question_answer_type' => 'required',
                'question_answer_text_value' => '',
                'question_answer_option_key' => 'required|array',
                'question_answer_option_value' => 'required|array',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            if($campaign_id !=$request->answer_campaign_id)
                throw new \Exception('Campaign Answer ID not valid');

            #QuestionInfoCheck
            $question_info = Question::where('question_campaign_id',$campaign_id)->where('id',$request->answer_question_id)->first();
            if(!isset($question_info->id))
                    throw new \Exception('Invalid question ID');

            #ParticipatationCheck
            if(!empty($request->user->user_mobile)){
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', $request->user->user_mobile)->first();
            }else{
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_anonymous', $request->user->device_id)->first();
            }
            
            if(isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');

            
            #CampaingInfo
            $app_campaign_info = Cache::remember('app_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {
                $campaign_info = Campaign::where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id','campaign_tbl.is_conditional_question')
                    ->first();
             
                return $campaign_info;

            });

            if (!isset($app_campaign_info->campaign_id))
                throw new \Exception('Invalid Campaign');
            
                
            #QuestionAnserSubmit
            $question_answer_data['answer_campaign_id'] = $request->answer_campaign_id;
            $question_answer_data['answer_question_id'] = $request->answer_question_id;

            

            $question_answer_data['question_answer_type'] = $request->question_type;
            $question_answer_data['question_answer_title'] = $request->question_answer_title;
            $question_answer_data['created_at'] = $now;
            $question_answer_data['updated_at'] = $now;
            $question_answer_data['question_answer_status'] = 0;

            if(isset($request->question_answer_type) && ($request->question_answer_type=='text')){
                $question_answer_data['question_answer_text_value']= $request->question_answer_text_value;
            }else{
                foreach ($request->question_answer_option_value as $node => $answer) {
                    
                    $option_name = 'question_answer_option_' . $request->question_answer_option_key[$node];
                    $question_answer_data[$option_name] = $answer ;
                }
                
            }

            DB::beginTransaction();
            if(!empty($request->user->user_mobile)){
                $question_answer_data['answer_participate_mobile'] = $request->user->user_mobile;

                $question_answer_data_insertOrUpdate = QuestionAnswer::updateOrCreate(
                    [
                        'answer_campaign_id' => $question_answer_data['answer_campaign_id'],
                        'answer_question_id' => $question_answer_data['answer_question_id'],
                        'answer_participate_mobile' => $question_answer_data['answer_participate_mobile'],
                    ],
                    $question_answer_data
                );
            }else{
                $question_answer_data['answer_participate_anonymous'] = $request->user->device_id;
                $question_answer_data_insertOrUpdate = QuestionAnswer::updateOrCreate(
                    [
                        'answer_campaign_id' => $question_answer_data['answer_campaign_id'],
                        'answer_question_id' => $question_answer_data['answer_question_id'],
                        'answer_participate_anonymous' => $question_answer_data['answer_participate_anonymous'],
                    ],
                    $question_answer_data
                );
                
            }
            System::EventLogWrite('updateOrCreate.QuestionAnswer ', json_encode($question_answer_data_insertOrUpdate));


            #CampaignClose
            

            if($request->is_last==1){

                #CampaignAnswerUpdateAsLoggedInuser
                if($request->is_new_login==1){
                    $updaet_new_login=QuestionAnswer::where('answer_participate_anonymous',$request->user->device_id)->where('answer_campaign_id',$campaign_id)->update(['answer_participate_mobile'=>$request->user->user_mobile]) ;
                    System::EventLogWrite('update.QuestionAnswer is_new_login', json_encode($updaet_new_login));
                }

                #LastQuestionCheck
                if(!empty($request->user->user_mobile)){
                    $question_answer_count = QuestionAnswer::where('answer_participate_mobile',$request->user->user_mobile)->where('answer_campaign_id',$campaign_id)->count();
                }else{
                    $question_answer_count = QuestionAnswer::where('answer_participate_anonymous',$request->user->device_id)->where('answer_campaign_id',$campaign_id)->count();
                }
                $question_count = Question::where('question_campaign_id',$campaign_id)->whereNotIn('answer_type',['matrix','flash_image','audio'])->count();
           
                if($question_count != $question_answer_count)
                    throw new \Exception('It is not a last question');


                $total_earn_points = Question::where('question_campaign_id',$campaign_id)->whereNotIn('answer_type',['matrix','flash_image','audio'])->sum('question_points');

                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id'] = $app_campaign_info->campaign_id;
                $campaign_participate_data['participate_campaign_name'] = $app_campaign_info->campaign_title;
                $campaign_participate_data['campaign_participate_status'] = 1;
                $campaign_participate_data['complete_participation'] = 1;
                $campaign_participate_data['participate_prize_amount'] = $total_earn_points;
                $campaign_participate_data['updated_at'] = $now;
                $campaign_participate_data['permission_for_analysis'] = 1;
                $campaign_participate_data['created_at'] = $now;

                if(!empty($request->user->user_mobile)){

                    $participate_info = Participate::where('participate_mobile', $request->user->user_mobile)->first();
                    
                    if(!isset($participate_info->id))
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
                            'participate_campaign_id' =>$app_campaign_info->campaign_id,
                        ],
                        $campaign_participate_data
                    );

                    System::EventLogWrite('updateOrCreate.CampaignParticipate',json_encode($campaign_participate_insertOrUpdate));

                    #QuestionPointUpdate
                    $participate_info->participate_total_earn_points = ($participate_info->participate_total_earn_points) + ($total_earn_points);
                    $participate_info->save();

                    System::EventLogWrite('Update.Participate Points', $participate_info->participate_total_earn_points);

                }else{
                    $campaign_participate_data['campaign_participate_anonymous'] = $request->user->device_ids;
                    $campaign_participate_data['disclose_name'] = 1;
                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_anonymous' => $request->user->device_id,
                            'participate_campaign_id' => $app_campaign_info->campaign_id,
                        ],
                        $campaign_participate_data
                    );
                    System::EventLogWrite('updateOrCreate.CampaignParticipate',json_encode($campaign_participate_insertOrUpdate));
                }

                DB::commit();
                \App\System::APILogWrite($request->all(),$this->successResponse([],'Campaign successfully completed',200,$now));
                return $this->successResponse([],'Campaign successfully completed',200,$now);

            }else{
                DB::commit();
                \App\System::APILogWrite($request->all(),$this->successResponse([],'Question answer submitted successfully',200,$now));
                return $this->successResponse([],'Question answer submitted successfully',200,$now);
            }
            
            
            

        }catch(\Exception $e){
            DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }
     

}
