<?php

namespace App\Http\Controllers\Api;

use App\User;
use App\Common;
use App\System;
use Carbon\Carbon;
use App\Campaign;
use App\Category;
use App\Surveyer;
use App\Participate;
use App\Model\District;
use App\QuestionAnswer;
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
                            ->select('surveyer_assign_tbl.id AS surveyer_assign_id', 'campaign_tbl.*', 'surveyer_assign_tbl.assign_surveyer_name', 'surveyer_assign_tbl.assign_surveyer_mobile', 'surveyer_assign_tbl.assign_zone', 'surveyer_assign_tbl.assign_target', 'surveyer_assign_tbl.surveyer_prize_amount', 'surveyer_assign_tbl.validate_refference', 'surveyer_assign_tbl.success_status', 'surveyer_assign_tbl.assign_status', 'surveyer_assign_tbl.assign_campaign_complain', 'category_tbl.category_name', 'category_tbl.id AS category_id','campaign_tbl.id as campaign_id')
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

     /**
     *  Surveyer Assign History Details
     *  @param $campaign_id ;
     *  @return $list
     */

     public function appSurveyerAssignHistoryDetails(Request $request,$campaign_id){

        try{

            $now = date('Y-m-d H:i:s');

            $campaign_info = Campaign::where('id', $campaign_id)->first();

            if(!isset($campaign_info->id))
                throw new \Exception("Campaign Info missing");

            $data['campaign_details']=isset($campaign_info) ? $campaign_info : [];

            #Assignhistory_list
            $surveyer_info = Surveyer::where('surveyer_mobile', $request->user->user_mobile)->first();

            if(!isset($surveyer_info->id))
                throw new \Exception("Surveyer Info missing");


            $numberOfQuestions = DB::table('question_answer_tbl')
                ->where('answer_campaign_id', $campaign_id)
                ->where('answer_surveyer_id', $surveyer_info->id)
                ->select('answer_question_id', 'question_answer_title', DB::raw('count(*) as num'))
                ->groupBy('answer_question_id', 'question_answer_title')
                ->get();


            $all_content = QuestionAnswer::where('question_answer_tbl.answer_campaign_id', $campaign_id)
            ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_surveyer_id', '=', 'question_answer_tbl.answer_surveyer_id')
            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
            ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
            ->where('surveyer_assign_tbl.assign_surveyer_mobile', $request->user->user_mobile)
            ->where('surveyer_assign_tbl.assign_campaign_id', $campaign_id)
            ->orderBy('question_answer_tbl.id', 'DESC')
            ->select('question_answer_tbl.id AS question_answer_id',
                'campaign_tbl.campaign_name',
                'campaign_tbl.campaign_category',
                'campaign_tbl.campaign_title',
                'campaign_tbl.campaign_requester_name',
                'campaign_tbl.campaign_start_date',
                'campaign_tbl.campaign_end_date',
                'campaign_tbl.campaign_cost_for_surveyer',
                'campaign_tbl.campaign_prize_amount',
                'campaign_tbl.campaign_physical_prize',
                'campaign_tbl.campaign_total_num_of_zone',
                'campaign_tbl.campaign_description',
                'campaign_tbl.campaign_for',
                'campaign_tbl.campaign_published_status',
                'campaign_tbl.campaign_payment_status',
                'campaign_tbl.campaign_status',
                'question_tbl.question_campaign_id',
                'question_tbl.question_type',
                'question_tbl.question_position',
                'question_tbl.question_title',
                'question_tbl.question_option_1',
                'question_tbl.question_option_2',
                'question_tbl.question_option_3',
                'question_tbl.question_option_4',
                'question_tbl.question_option_5',
                'question_tbl.question_option_6',
                'question_tbl.question_option_7',
                'question_tbl.question_option_8',
                'question_tbl.question_option_9',
                'question_tbl.question_option_10',
                'question_tbl.question_option_11',
                'question_tbl.question_option_new',
                'question_tbl.question_image',
                'question_tbl.question_special',
                'question_tbl.question_points',
                'question_tbl.question_published_date',
                'question_tbl.question_published_status',
                'question_tbl.question_status',
                'surveyer_assign_tbl.assign_surveyer_mobile',
                'question_answer_tbl.*')
            ->get();

        
            $history_details = [];
            if(count($numberOfQuestions)>0){
                foreach($numberOfQuestions as $Questions[0]){
                    $temp=[];
                    $temp['question_id'] = $Questions[0]->answer_question_id;
                    $temp['question_name'] = $Questions[0]->question_answer_title;

                    $count_option1=0;
                    $count_option2=0;
                    $count_option3=0;
                    $count_option4=0;
                
                
                    #VoteCount
                    foreach($all_content as $Qans[0]){
                        if($temp['question_id']==$Qans[0]->answer_question_id){


                            if($Qans[0]->question_answer_option_1){
                    
                                $count_option1=$count_option1+1;
                                $op_name1=$Qans[0]->question_answer_option_1;
                    
                            }
                            if($Qans[0]->question_answer_option_2){
                    
                                $count_option2=$count_option2+1;
                                $op_name2=$Qans[0]->question_answer_option_2;
                    
                            }
                            if($Qans[0]->question_answer_option_3){
                    
                                $count_option3=$count_option3+1;
                                $op_name3=$Qans[0]->question_answer_option_3;
                    
                            }
                            if($Qans[0]->question_answer_option_4){
                    
                                $count_option4=$count_option4+1;
                                $op_name4=$Qans[0]->question_answer_option_4;
                    
                            }
                    
                        }
                    }

                    $total= $count_option1 + $count_option2 + $count_option3 + $count_option4;

                    $temp['people_vote']['A']=number_format($count_option1*100/$total)." %";
                    $temp['people_vote']['B']=number_format($count_option2*100/$total)." %";
                    $temp['people_vote']['C']=number_format($count_option3*100/$total)." %";
                    $temp['people_vote']['D']=number_format($count_option4*100/$total)." %";
                    $history_details[]=$temp;
                }
                
            }


            $data['assign_history_details']=$history_details;
            return $this->successResponse($data,'Get Surveyer Assign history details successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

      /**
     * Surveyer Profile
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appSurveyerProfile(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $participate_info = Participate::where('participate_mobile', 'LIKE', $request->user->user_mobile)->first();


            if(!isset($participate_info->id))
                throw new \Exception('Profile not found. Please contact with Help center.');
            

            $surveyer_info = Surveyer::where('surveyer_tbl.surveyer_mobile', 'LIKE', $request->user->user_mobile)->first();

            if(!isset($surveyer_info->id))
                throw new \Exception('Surveyer profile not found. Please contact with Help center.');


            $profile["profile_image"]=   $participate_info->participate_profile_image;
            $profile["name"]=    $participate_info->participate_name;
            $profile["mobile"]=  $participate_info->participate_mobile;
            $profile["gender"]=  $participate_info->participate_gender;
            $profile["date_of_birth"]=     $participate_info->participate_date_of_birth;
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
            $profile["user_role "]=$request->user->user_role;
            $profile["device_id "]=$request->user->device_id;
            $profile["profile_complete_percent "]=$request->user->profile_complete_percent;
            $profile["status "]=$request->user->status;

            $data['profile']=$profile;

            // $data['all_district'] = District::select('district_name')->get();
            // $all_upzilas = \App\Model\District::where('districts.district_name','LIKE',$p_district)
            // ->leftJoin('upazilas','districts.id','=','upazilas.district_id')
            // ->select('upazilas.upazila_name')->get();

            // $all_zipcodes=  \App\Model\District::where('districts.district_name','LIKE',$p_district)
            // ->leftJoin('postcodes','districts.id','=','postcodes.district_id')
            // ->select('postcodes.postCode')->get();

            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Get Surveyer profile successfully',200,$now));
            return $this->successResponse($data,'Get Surveyer profile successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

    /**
     * Surveyer Profile update
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appSurveyerProfileUpdate(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $participate_info = Participate::where('participate_mobile', 'LIKE', $request->user->user_mobile)
                        ->first();
            if(!isset($participate_info->id))
                throw new \Exception('Participate Profile not found. Please contact with Help center.');

            $surveyer_info = Surveyer::where('surveyer_mobile', $request->user->user_mobile)->first();

            if(!isset($surveyer_info->id))
                throw new \Exception('Surveyer Profile not found. Please contact with Help center.');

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

            #SurveyorProfileDataSet
            $surveyer =
                    [
                        "surveyer_name" => $request->name,
                        'surveyer_name_slug' => $name_slug,
                        "surveyer_email" => $request->email,
                        "surveyer_district" => $request->district,
                        "surveyer_post_code" => $request->postCode,
                        "surveyer_address" => $request->address,
                        "surveyer_nid" => $request->nid,
                        "surveyer_zone" => $request->zone,
                        'updated_at' => $now,
                    ];
            $surveyer_profile_update_check=[];      
            foreach ($surveyer as $node => $profile) {
                #EmptyCheck
                if(!empty($profile))
                    $surveyer_profile_update_check[$node]=$profile;
            }

            #ParticipateProfileDataSet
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


            #DBUppdated
            DB::beginTransaction();
            $user_profile_update = User::where('id',$request->user->id)->update($user_profile_update_check);
            System::EventLogWrite('User Profile Update.', json_encode($user_profile_update_check));

            $participate_profile_update= Participate::where('participate_mobile', 'LIKE', $request->user->user_mobile)->update($participate_profile_update_check);
            System::EventLogWrite('participate Profile Update.', json_encode($participate_profile_update_check));

            $surveyer_profile_update= Surveyer::where('surveyer_mobile', 'LIKE', $request->user->user_mobile)->update($surveyer_profile_update_check);
            System::EventLogWrite('surveyer Profile Update.', json_encode($surveyer_profile_update_check));


            $data =[];
            DB::commit();

            \App\System::APILogWrite($request->all(),$this->successResponse($data,'Surveyer profile updated successfully',200,$now));
            return $this->successResponse($data,'Surveyer profile updated successfully',200,$now);
            

        }catch(\Exception $e){
            DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }
}
