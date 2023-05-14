<?php

namespace App\Http\Controllers;

use App\Model\Campaign;
use App\Model\CampaignParticipate;
use App\Model\Common;
use App\Model\District;
use App\Model\OTP;
use App\Model\Participate;
use App\Model\ParticipateJoinPoint;
use App\Model\QuestionAnswer;
use App\Model\Surveyer;
use App\Model\SurveyerAssign;
use App\Model\System;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Mockery\Exception;

class AuthController extends Controller
{
    public function __construct(Request $request)
    {

        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    /**
     * Login Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function loginPage()
    {
        try {

            if (\Auth::check()) {

                if (!empty(\Auth::user()->user_role) && (\Auth::user()->user_role == "surveyer" || \Auth::user()->user_role == "participate")) {
                    return redirect('/profile');
                } else {
                    \Auth::logout();
                    return redirect('/survey-login')->with('errormessage', 'Whoops, looks like something went wrong!.');
                }
            } else {
                $data['page_title'] = $this->page_title;
                return view('frontend.pages.surveyer_login', $data);
            }

        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }

    /**
     * Check Admin Authentication
     * checked validation, if failed redirect with error message
     * checked auth $credentials, if failed redirect with error message
     * checked user type, if "admin" change login status.
     *
     * @param  Request $request
     * @return Response.
     */
    public function authLoginSubmit(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'mobile_number' => 'required|digits:11',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $credentials = [
            'user_mobile' => $request->input('mobile_number'),
            'password' => $request->input('password'),
            'status' => "active"
        ];

        if (\Auth::attempt($credentials)) {


            if ((\Auth::user()->user_role == "surveyer" || \Auth::user()->user_role == "participate")) {

                // if(\Session::has('pre_login_url_before_auth') && \Session::get('pre_login_url_before_auth') != 'survey-login'){

                //     $url = \Session::get('pre_login_url_before_auth');
                //     \Session::forget('pre_login_url_before_auth');
                //     return Redirect::to($url);
                // }

                return redirect('/profile')->with('success', 'Logged in successfully!!');

            } else {
                \Auth::logout();
                return redirect('/survey-login')->with('errormessage', 'Whoops, looks like something went wrong!.');
            }
        } else {
            return redirect('/survey-login')->with('errormessage', "Mobile number or password is incorrect. Please try again.");
        }
    }

    /**
     * Profile Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function profilePage()
    {
        try {

            if (\Auth::check()) {

                if (\Auth::user()->user_role == 'surveyer') {

                    $surveyer_info = \DB::table('surveyer_tbl')
                        ->where('surveyer_tbl.surveyer_mobile', 'LIKE', \Auth::user()->user_mobile)
                        ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'surveyer_tbl.surveyer_mobile')
                        ->select('surveyer_tbl.*', 'participate_tbl.participate_age', 'participate_tbl.participate_gender', 'participate_tbl.participate_religion', 'participate_tbl.participate_occupation', 'participate_tbl.participate_school', 'participate_tbl.participate_collage', 'participate_tbl.participate_university', 'participate_tbl.participate_family_member', 'participate_tbl.participate_family_details', 'participate_tbl.participate_company', 'participate_tbl.participate_designation')
                        ->first();
                    if(!isset($surveyer_info->id))
                        throw new \Exception('Surveyer profile not found. Please contact with Help center.');

                    $data['profile']["surveyerinfo"] = $surveyer_info;

                    #AssignInfo
                    $surveyer_assign_info = SurveyerAssign::where('surveyer_assign_tbl.assign_surveyer_mobile', 'LIKE', \Auth::user()->user_mobile)
                        ->orderby('id', 'desc')
                        ->select('surveyer_assign_tbl.assign_campaign_id')
                        ->get()->toArray();

                    if (!empty($surveyer_assign_info)) {

                        $all_content = Campaign::orderby('campaign_tbl.id', 'desc')
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_campaign_id', '=', 'campaign_tbl.id')
                            ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                            ->whereIn('campaign_tbl.id', $surveyer_assign_info)
                            ->where('surveyer_assign_tbl.assign_surveyer_mobile', 'LIKE', \Auth::user()->user_mobile)
                            ->where('campaign_tbl.campaign_for', '!=', 'individual')
                            ->select('surveyer_assign_tbl.id AS surveyer_assign_id', 'campaign_tbl.*', 'surveyer_assign_tbl.assign_surveyer_name', 'surveyer_assign_tbl.assign_surveyer_mobile', 'surveyer_assign_tbl.assign_zone', 'surveyer_assign_tbl.assign_target', 'surveyer_assign_tbl.surveyer_prize_amount', 'surveyer_assign_tbl.validate_refference', 'surveyer_assign_tbl.success_status', 'surveyer_assign_tbl.assign_status', 'surveyer_assign_tbl.assign_campaign_complain', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                            ->get();

                    } else {
                        $all_content = [];
                    }


                    $total_participate = array();
                    $campaign_participate=[];

                    if (isset($all_content) && count($all_content) > 0) {
                        foreach ($all_content as $key => $list) {

                            $total_participate = CampaignParticipate::where('participate_campaign_id', $list->id)
                                ->where('campaign_participate_surveyer_mobile', 'LIKE', \Auth::user()->user_mobile)
                                ->count();

                            $campaign_participate[] = array(
                                'id' => $list->id,
                                'title' => isset($list->campaign_title) ? $list->campaign_title : '',
                                'target_participate' => isset($list->assign_target) ? $list->assign_target : '',
                                'total_participate' => CampaignParticipate::getAllParticipate($list->id, 'LIKE', \Auth::user()->user_mobile),
                                'total_verified_participate' => CampaignParticipate::getAllVerifiedParticipate($list->id, 'LIKE', \Auth::user()->user_mobile),
                                'total_anonymous_participate' => CampaignParticipate::getAllAnonymousParticipate($list->id, 'LIKE', \Auth::user()->user_mobile)
                            );

                        }
                    }

                    $data['assign_history'] = $all_content;
                    $data['profile']["campaign_participate"] = $campaign_participate;

                } else {
                    $participate_info = \DB::table('participate_tbl')
                        ->where('participate_mobile', 'LIKE', \Auth::user()->user_mobile)
                        ->first();

                    if(!isset($participate_info->id))
                        throw new \Exception('Profile not found. Please contact with Help center.');


                    $data['profile']["participateinfo"] = $participate_info;


                }

                $history = CampaignParticipate::where('campaign_participate_mobile', 'LIKE', \Auth::user()->user_mobile)
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.*', 'campaign_participate_tbl.*', 'category_tbl.id AS category_id', 'category_tbl.category_name')
                    ->orderBy('campaign_participate_tbl.id', 'DESC')->get();
                $data['History'] = $history;


                #Non Auth Surevey RedirectPage
                if (\Session::has('survey_question_received')) {
                    $survey_question_received = \Session::get('survey_question_received');
                    CampaignParticipate::getSessionSubmitQuestionAnswer($survey_question_received);
                    \Session::forget('survey_question_received');
                }


                $data['all_district'] = District::select('district_name')->get();
                $data['page_title'] = $this->page_title;
               return view('frontend.pages.profile', $data);

            } else {
                return redirect('/survey-login')->with('errormessage', "Please Log In to continue.");
            }

        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }


    /**
     * Profile Logout
     * check auth login, if failed redirect with error message
     * @return Response.
     */
    public function authLogout()
    {
        if (\Auth::check()) {
            \Auth::logout();

            if(\Session::has('pre_login_url_after_auth') && \Session::get('pre_login_url_after_auth') != 'survey-login'){

                $url = \Session::get('pre_login_url_after_auth');
                \Session::forget('pre_login_url_after_auth');
                return  Redirect::to($url);
            }

            return \Redirect::to('/survey-login');
        } else {
            return \Redirect::to('/')->with('errormessage', "Error logout");
        }
    }

    /**
     * Profile Image Update Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function profileImageUploadPage(Request $request)
    {
        try {
            $now = date('Y-m-d h:i:s');
            if (\Auth::check()) {
                $user_info = \DB::table('users')->where('user_mobile', \Auth::user()->user_mobile)->first();
                if (!empty($request->file('image_url'))) {

                    $mobile = \Auth::user()->user_mobile;
                    $image = $request->file('image_url');
                    $img_location = $image->getRealPath();
                    $img_ext = $image->getClientOriginalExtension();
                    $user_profile_image = \App\User::UserImageUpload($img_location, $mobile, $img_ext);

                    #UpdateImage
                    $user_image_update = \DB::table('users')->where('user_mobile', \Auth::user()->user_mobile)->update(['user_profile_image' => $user_profile_image, 'updated_at' => $now]);

                    $participate_image_update = \DB::table('participate_tbl')->where('participate_mobile', \Auth::user()->user_mobile)->update(['participate_profile_image' => $user_profile_image, 'updated_at' => $now]);

                    if (($user_info->user_role) == "surveyer") {
                        $surveyer_image_update = \DB::table('surveyer_tbl')->where('surveyer_mobile', \Auth::user()->user_mobile)->update(['surveyer_profile_image' => $user_profile_image, 'updated_at' => $now]);
                    }

                    return redirect('/profile')->with('success', "Profile Image Updated successfully");

                } else return redirect()->back()->with('errormessage', "Image upload");

            } else {
                return redirect('/survey-login')->with('errormessage', "Please Log In to continue.");
            }

        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }

    /**
     * Profile Image Update Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function profileUpdateSubmit(Request $request)
    {
        try {
            $now = date('Y-m-d h:i:s');
            if (\Auth::check()) {


                $rules = array(

                    'surveyer_email' => 'email',

                );

                $v = \Validator::make(\Request::all(), $rules);

                if ($v->fails()) {
                    return redirect('/profile/')->withErrors($v)->withInput();
                }

                $participate_points_data = Common::profilePointsList();


                $participate_info = Participate::where('participate_mobile', \Auth::user()->user_mobile)->first();
                $login_data_info = User::where('user_mobile', \Auth::user()->user_mobile)->first();
                $surveyer_info = Surveyer::where('surveyer_mobile', \Auth::user()->user_mobile)->first();

                $slug = explode(' ', strtolower($request->surveyer_name));
                $name_slug = implode('-', $slug);

                $profile_update_surveyer =
                    [
                        "surveyer_name" => $request->surveyer_name,
                        'surveyer_name_slug' => $name_slug,
                        "surveyer_email" => $request->surveyer_email,
                        "surveyer_district" => $request->surveyer_district,
                        "surveyer_post_code" => $request->surveyer_post_code,
                        "surveyer_address" => $request->surveyer_address,
                        "surveyer_nid" => $request->surveyer_nid,
                        "surveyer_zone" => $request->surveyer_zone,
                        'updated_at' => $now,
                    ];





                $profile_update_participate = [
                    "participate_name" => $request->surveyer_name,
                    "participate_name_slug" => $name_slug,
                    "participate_email" => $request->surveyer_email,
                    "participate_age" => $request->surveyer_age,
                    "participate_date_of_birth" => $request->surveyer_age,
                    "participate_district" => $request->surveyer_district,
                    "participate_post_code" => $request->surveyer_post_code,
                    "participate_address" => $request->surveyer_address,
                    "participate_nid" => $request->surveyer_nid,
                    "participate_gender" => $request->surveyer_gender,
                    "participate_religion" => $request->surveyer_religion,
                    "participate_occupation" => $request->surveyer_occupation,
                    "participate_zone" => $request->surveyer_zone,
                    "participate_school" => $request->surveyer_school,
                    "participate_collage" => $request->surveyer_collage,
                    "participate_university" => $request->surveyer_university,
                    "participate_company" => $request->surveyer_company_name,
                    "participate_designation" => $request->surveyer_company_designation,
                    "participate_family_member" => $request->surveyer_family_member,
                    "participate_family_details" => $request->surveyer_family_details,
                    'updated_at' => $now,

                ];

                \DB::beginTransaction();
                #Profile Update Point Calculate
                $update_point = 0;
                $surveyer_profile_update_check=[];
                $participate_profile_update_check=[];
                if (\Auth::user()->user_role == 'surveyer') {

                    foreach ($profile_update_surveyer as $key => $sureveyer) {
                        #EmptyCheck
                        if(!empty($sureveyer))
                            $surveyer_profile_update_check[$key]=$sureveyer;
                    }

                    #UpdatSurveyer
                    if(count($surveyer_profile_update_check)>0){
                        System::EventLogWrite('Update.Surveyer_table',json_encode($surveyer_profile_update_check));
                        $update_surveyer = Surveyer::where('surveyer_mobile', \Auth::user()->user_mobile)->update($surveyer_profile_update_check);
                    }

                    #ServeyerParticipate
                    /*foreach ($profile_update_participate as $node => $participate) {

                        #PointCalCulate
                        if (isset($participate_info->$node) && (empty($participate_info->$node) && !empty($profile_update_participate[$node])&& !empty($participate))) {
                            if (isset($participate_points_data[$node]))
                                $update_point = $update_point + $participate_points_data[$node];
                        }

                        #EmptyCheck
                        if(!empty($participate))
                            $participate_profile_update_check[$node]=$participate;
                    }

                   // dd($participate_profile_update_check);
                   */

                    foreach ($profile_update_participate as $node =>$participate) {
                        #EmptyCheck
                        if(!empty($participate))
                            $participate_profile_update_check[$node]=$participate;
                    }

                    #UpdateParticipant
                    if(count($participate_profile_update_check)>0){
                        $update_participate = Participate::where('participate_mobile', \Auth::user()->user_mobile)->update($participate_profile_update_check);
                        System::EventLogWrite('Update.Particiapte_table',json_encode($participate_profile_update_check));
                    }


                }else {
                    foreach ($profile_update_participate as $node =>$participate) {

                        System::CustomLogWritter('temp','profile_update_point','info:>>  '.$participate_info->$node."   #NodeKy>>".$node);

                        #PointCalCulate
                        if (empty($participate_info->$node) && !empty($profile_update_participate[$node])) {

                            System::CustomLogWritter('temp','profile_update_point','CheckPoint'.$update_point);

                            if (isset($participate_points_data[$node]))
                                $update_point = $update_point + $participate_points_data[$node];


                        }

                        #EmptyCheck
                        if(!empty($participate))
                            $participate_profile_update_check[$node]=$participate;
                    }


                    System::CustomLogWritter('temp','profile_update_point','Update:'.$update_point);

                    #UpdateUser
                    if(isset($login_data_info->profile_complete_percent) && $login_data_info->profile_complete_percent<100){

                        $total_update_points = $update_point + $login_data_info->profile_complete_percent;


                        System::CustomLogWritter('temp','profile_update_point','Previous: '.$login_data_info->profile_complete_percent.'|Update-Total:'.$total_update_points);

                        $user_data['profile_complete_percent'] = ($total_update_points>=100)?100:$total_update_points;
                        if ($user_data['profile_complete_percent'] >= 100){
                            $user_data['profile_complete_status'] = 1;
                            $participate_profile_update_check['participate_total_earn_points'] = $participate_info->participate_total_earn_points+ Common::profileCompleteRewardPoint();
                            System::CustomLogWritter('temp','profile_update_point','Complete profile: '.$user_data['profile_complete_percent'].'|Update-Total:'.$participate_profile_update_check['participate_total_earn_points']);
                        }

                    }

                    #UpdateParticipant
                    if(count($participate_profile_update_check)>0){
                        $update_participate = Participate::where('participate_mobile', \Auth::user()->user_mobile)->update($participate_profile_update_check);
                        System::EventLogWrite('Update.Particiapte_table',json_encode($participate_profile_update_check));
                    }

                }




                $user_data['name'] = ucwords($request->surveyer_name);
                $user_data['name_slug'] = $name_slug;
                $user_data['updated_at'] = $now;
                $update_participate = User::where('user_mobile', \Auth::user()->user_mobile)->update($user_data);


                \DB::commit();
                return redirect('/profile')->with('success', "Profile updated successfully");

            } else {
                return redirect('/survey-login')->with('errormessage', "Please Log In to continue.");
            }

        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }


    /**
     * Survey Show Details Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyShowDetailsPage(Request $request)
    {
        try {
            $now = date('Y-m-d h:i:s');

            $participate_mobile = $request->mobile;
            $campaign_id = $request->campaign;
            $view_type = $request->view_type;


            if ($view_type == 'history') {
                $campaign_info = Campaign::where('id', $campaign_id)->first();
                $question_answer_info = QuestionAnswer::where('answer_campaign_id', $campaign_id)->where('answer_participate_mobile', $participate_mobile)->orderBy('id', 'ASC')->get();

                if (!empty($campaign_info) && !empty($question_answer_info)) {

                    $LancerHistory_details = isset($question_answer_info) ? $question_answer_info : '';

                    $LancerHistory_det = isset($campaign_info) ? $campaign_info : '';

                    $temp = strval(view('table_template', compact('LancerHistory_details', 'LancerHistory_det', 'view_type')));

                    return response()->json($temp);

                }
            }
            if ($view_type == 'assign-history') {

                $surveyer_info = Surveyer::where('surveyer_mobile', $participate_mobile)->first();

                if (isset($surveyer_info->id)) {


                    $total_participate = CampaignParticipate::where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_surveyer_mobile', $participate_mobile)
                        ->count();

                    $total_valid_participate = CampaignParticipate::where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_surveyer_mobile', $participate_mobile)
                        ->where('complete_participation', "1")
                        ->count();


                    $numberOfQuestions = \DB::table('question_answer_tbl')
                        ->where('answer_campaign_id', $campaign_id)
                        ->where('answer_surveyer_id', $surveyer_info->id)
                        ->select('answer_question_id', 'question_answer_title', \DB::raw('count(*) as num'))
                        ->groupBy('answer_question_id', 'question_answer_title')
                        ->get();


                    $all_content = QuestionAnswer::where('question_answer_tbl.answer_campaign_id', $campaign_id)
                        ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_surveyer_id', '=', 'question_answer_tbl.answer_surveyer_id')
                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                        ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                        ->where('surveyer_assign_tbl.assign_surveyer_mobile', $participate_mobile)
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


                    $response["total_participate"] = $total_participate;
                    $response["total_valid_participate"] = $total_valid_participate;
                    $response["numberOfQuestions"] = $numberOfQuestions;

                    $response["all_content"] = $all_content;


                    $surveyer_assign_info = SurveyerAssign::where('surveyer_assign_tbl.assign_surveyer_mobile', $participate_mobile)
                        ->orderby('id', 'desc')
                        ->select('surveyer_assign_tbl.assign_campaign_id')
                        ->get()->toArray();

                    if (!empty($surveyer_assign_info)) {

                        $all_campaign = Campaign::orderby('id', 'desc')
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->whereIn('campaign_tbl.id', $surveyer_assign_info)
                            ->get();
                        $response["all_campaign"] = $all_campaign;

                    }

                }


                $result_numberOfQuestions = isset($response["numberOfQuestions"]) ? $response["numberOfQuestions"] : '';
                $result_all_content = isset($response["all_content"]) ? $response["all_content"] : '';

                $temps = strval(view('table_template', compact('result_numberOfQuestions', 'result_all_content', 'view_type')));
                return response()->json($temps);

            }


        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }


    /**
     * OTPPage
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function OtpPage(Request $request)
    {
        if (\Auth::check())
            return redirect('/profile')->with('errormessage', 'Something wrong happened!');

        $data['page_title'] = $this->page_title;
        return view('frontend.pages.otp', $data);
    }

    /**
     * OtpAnotherNumber
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function OtpAnotherNumber(Request $request)
    {
        if (\Auth::check())
            return redirect('/profile')->with('errormessage', 'Something wrong happened!');

        \Session::forget('user_otp_mobile');
        return redirect('/survey-otp');

    }


    /**
     * OTPPage
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function OtpSendRequest(Request $request)
    {
        try {

            if (\Auth::check())
                return redirect('/profile')->with('errormessage', 'Something wrong happened!');

            

            $user_mobile = substr($request->user_mobile, -11);
            $operator = System::MobileNumberVerifyed($request->user_mobile);

            if (!is_numeric($user_mobile) || strlen($user_mobile) != 11 || $operator=='NO_MSISDN')
                return redirect('/survey-otp')->with('errormessage', 'Please enter 11 Digit Mobile Number.');


            $current_user_info = \DB::table('users')->where('user_mobile', $user_mobile)->first();

            if (isset($current_user_info->id))
                return redirect('/survey-login')->with('errormessage', 'You already have an account. Please log in to continue');
            

            #ParticipateRegister
            $existing_participate_info = \DB::table('participate_tbl')->where('participate_mobile', $user_mobile)->first();
            if (isset($existing_participate_info->id))
                return redirect('/survey-login')->with('errormessage', 'You already have an account. Please log in to continue');


            #OTP Send Request
            $now = date('Y-m-d H:i:s');
            $today = date('Y-m-d');
            $expired_time = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s") . " +5 minutes"));
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)->where('send_date', $today)->count();

            if ($client_otp_info <= 10) {

                $client_otp = mt_rand(1000, 9999);
                // $message= 'Your verification code is '.$client_otp.', Please submit this code for verify your mobile number.';
                $message = 'Surveylancer verification code is ' . $client_otp;

                // $otp_send=\App\OTP::SendSMSForRegistration($user_mobile,$client_otp);
                $otp_send = OTP::SendSMS($user_mobile, $message);

                $verify_status = ($otp_send) ? 1 : 0;
                $client_otp_data_info = array(
                    'msisdn' => $user_mobile,
                    'operator' => '',
                    'otp_for' => 'registration',
                    'secret_key' => $client_otp,
                    'send_date' => date('Y-m-d'),
                    'send_time' => $now,
                    'expired_time' => $expired_time,
                    'verify_status' => $verify_status,
                    'otp_status' => '1',
                    'created_at' => $now,
                    'updated_at' => $now,
                );


                $client_otp_send = \DB::table('otp_tbl')->insert($client_otp_data_info);

                System::CustomLogWritter('smslog', 'otp_send_log', json_encode($client_otp_data_info));

                \Session::put('user_otp_mobile', $user_mobile);

                return redirect('/survey-otp')->with('success', "Now submit confirmation code for varify your mobile number: " . $user_mobile);

            } else {
                return redirect('/survey-otp')->with('errormessage', "Today limit is over, try tomorrow.");
            }


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }

    /**
     * OTP Verify Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function OtpVerifyRequest(Request $request)
    {
        try {

            if (\Auth::check())
                return redirect('/profile')->with('errormessage', 'Something wrong happened!');


            $now = date('Y-m-d H:i:s');
            $today = date('Y-m-d');

            $user_mobile = substr($request->user_mobile, -11);
            $otp = $request->otp;

            if (!empty($otp) && is_numeric($user_mobile) && strlen($user_mobile) == 11) {

                $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)
                    ->where('expired_time', '>=', $now)
                    ->orderBy('id', 'desc')
                    ->first();

                if (isset($client_otp_info) && !empty($client_otp_info) && ($client_otp_info->secret_key == $otp)) {

                    #ParticipateRegister
                    $existing_participate_info = \DB::table('participate_tbl')->where('participate_mobile', $user_mobile)->first();

                    if (empty($existing_participate_info)) {


                        $success = \DB::transaction(function () use ($user_mobile, $now) {

                            $join_points = Common::signUpRewardPoint();
                            $participate_registration_confirm = array(

                                'participate_mobile' => $user_mobile,
                                'participate_total_earn_points' => $join_points,
                                'created_at' => $now,

                            );

                            $participate_registration_info = \DB::table('participate_tbl')->insertGetId($participate_registration_confirm);
                            System::EventLogWrite('insert,participate_tbl', json_encode($participate_registration_confirm));


                            $login_data['name'] = ucwords('unknown');
                            $login_data['name_slug'] = 'unknown';
                            $login_data['user_type'] = 'app';
                            $login_data['user_role'] = 'participate';
                            $login_data['user_mobile'] = $user_mobile;
                            $login_data['password'] = bcrypt('123456');
                            $login_data['plain_password'] = '123456';
                            $login_data['login_status'] = '0';
                            $login_data['status'] = 'active';
                            $login_data['created_at'] = $now;

                            $login_data_insert = \App\User::insert($login_data);


                            if (!$participate_registration_info || !$login_data_insert) {
                                $error = 1;
                            }


                            if (!isset($error)) {

                                System::EventLogWrite('updateOrCreate, participate_tbl', json_encode($participate_registration_confirm));
                                \Session::forget('user_otp_mobile');
                                \DB::commit();


                            } else {
                                \DB::rollback();
                                throw new \Exception("Error Processing Request", 1);
                            }

                        });

                        return redirect('/survey-sign-up/' . base64_encode($user_mobile))->with('success', 'OTP Verified successfully.');

                    } else return redirect('/survey-login')->with('errormessage', "You have already registered.");

                } else return redirect('/survey-otp')->with('errormessage', "Invalid OTP");

            } else return redirect('/survey-otp')->with('errormessage', "Invalid Mobile No");


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }


    /**
     * survey Sign up Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveySignUpPage($mobile)
    {

        try {

            if (\Auth::check())
                return redirect('/profile')->with('errormessage', 'Something wrong happened!');

            $data['mobile'] = base64_decode($mobile);


            if (!is_numeric($data['mobile']) || strlen($data['mobile']) != 11)
                throw new \Exception('Invalid request');

            $data['mobile'] = substr($data['mobile'], -11);
            $data['page_title'] = $this->page_title;

            $data['all_district'] = District::select('district_name')->get();

            return view('frontend.pages.surveyer_signUp', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }

    /**
     * ParticipateSignUp Update Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveySignUpParticipate(Request $request, $mobile)
    {
        try {

            $rules = array(
                'surveyer_name' => 'required|max:30',
                'surveyer_email' => 'required|email',
                'password' => 'required|min:4',
            );

            $v = \Validator::make(\Request::all(), $rules);

            if ($v->fails()) {
                return redirect('/survey-sign-up/' . $mobile)
                    ->withErrors($v)
                    ->withInput();
            }

            $now = date('Y-m-d h:i:s');
            $user_mobile = base64_decode($mobile);
            $participate_points_data = Common::profilePointsList();


            $participate_info = Participate::where('participate_mobile', $user_mobile)->first();
            $login_data_info = User::where('user_mobile', $user_mobile)->first();

            if(!isset($participate_info->id) || !isset($login_data_info->id))
                 throw new \Exception('Something wrong happend in data.');




            $slug = explode(' ', strtolower($request->surveyer_name));
            $surveyer_name_slug = implode('-', $slug);
            $profile_update_surveyer['surveyer_name_slug'] = $surveyer_name_slug;


            $profile_update_participate = [
                "participate_mobile" =>$user_mobile,
                "participate_name" => $request->surveyer_name,
                "participate_name_slug" => $surveyer_name_slug,
                "participate_email" => $request->surveyer_email,
                "participate_join_date" => date('Y-m-d'),
                'updated_at' => $now,

            ];

            $slug = explode(' ', strtolower($request->surveyer_name));
            $surveyer_name_slug = implode('-', $slug);
            $profile_update_participate['participate_name_slug'] = $surveyer_name_slug;

            \DB::beginTransaction();
            #Profile Update Point Calculate
            $update_point = 0;

            foreach ($profile_update_participate as $node => $participate) {
                if (!empty($profile_update_participate[$node])) {
                    if (isset($participate_points_data[$node]))
                        $update_point = $update_point + $participate_points_data[$node];
                }
            }


            #UpdateParticipate
            $total_update_points = $update_point + $login_data_info->profile_complete_percent;
            #User
            $user_data['profile_complete_percent'] = ($total_update_points>100)?100:$total_update_points;
            if ($user_data['profile_complete_percent'] >= 100){
                $user_data['profile_complete_status'] = 1;
                $profile_update_participate['participate_total_earn_points'] = $participate_info->participate_total_earn_points+Common::profileCompleteRewardPoint();

            }
            #UpdateParticapteTbale
            $update_participate = Participate::where('participate_mobile', $user_mobile)->update($profile_update_participate);
            System::EventLogWrite('Sign up Participate complete.', json_encode($profile_update_participate));


            $user_data['name'] = ucwords($request->surveyer_name);
            $user_data['name_slug'] = $surveyer_name_slug;
            $user_data['email'] = $request->surveyer_email;
            $user_data['password'] = bcrypt($request->password);
            $user_data['plain_password'] = $request->password;
            $user_data['updated_at'] = $now;

            $update_participate = User::where('user_mobile', $user_mobile)->update($user_data);
            System::EventLogWrite('Sign up User complete.', json_encode($profile_update_participate));


            $credentials = [
                'user_mobile' => $user_mobile,
                'password' => $request->password,
                'status' => "active"
            ];

            if (\Auth::attempt($credentials)) {
                \DB::commit();
                return redirect('/profile')->with('success', "Profile updated successfully");
            }


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }

    /**
     * Surveyor SignUp Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveySignUpSurveyer(Request $request,$mobile)
    {
        try {

            $rules = array(
                'surveyer_name' => 'required|max:30',
                'surveyer_email' => 'required|email',
                'surveyer_age' => 'required',
                'surveyer_district' => 'required',
                'surveyer_zone' => 'required',
                'surveyer_post_code' => 'required',
                'surveyer_address' => 'required',
                'surveyer_nid' => 'required|numeric|unique:surveyer_tbl',
                'surveyer_gender' => 'required',
                'surveyer_religion' => 'required',
                'surveyer_occupation' => 'required',
                'password' => 'required|min:4',
            );

            $v = \Validator::make(\Request::all(), $rules);

            if ($v->fails()) {
                return redirect('/survey-sign-up/' . $mobile)
                    ->withErrors($v)
                    ->withInput();
            }


            $now = date('Y-m-d h:i:s');
            $user_mobile = base64_decode($mobile);
            \DB::beginTransaction();
            $participate_points_data = Common::profilePointsList();

            $survey_points_data = array(
                "surveyer_mobile" => 10,
                "surveyer_name" => 10,
                "surveyer_email" => 10,
                "surveyer_district" => 10,
                "surveyer_post_code" => 5,
                "surveyer_address" => 10,
                "surveyer_nid" => 5,
                "surveyer_zone" => 10,

            );

            $participate_info = Participate::where('participate_mobile', 'LIKE',$user_mobile)->first();
            $login_data_info = User::where('user_mobile', 'LIKE',$user_mobile)->first();

            $profile_update_surveyer =
                [
                    "surveyer_name" => $request->surveyer_name,
                    "surveyer_email" => $request->surveyer_email,
                    "surveyer_mobile" => $user_mobile,
                    "surveyer_district" => $request->surveyer_district,
                    "surveyer_post_code" => $request->surveyer_post_code,
                    "surveyer_address" => $request->surveyer_address,
                    "surveyer_nid" => $request->surveyer_nid,
                    "surveyer_zone" => $request->surveyer_zone,
                    "surveyer_join_date" => date('Y-m-d'),
                    'created_at' => $now,
                ];

            $slug = explode(' ', strtolower($profile_update_surveyer['surveyer_name']));
            $surveyer_name_slug = implode('-', $slug);
            $profile_update_surveyer['surveyer_name_slug'] = $surveyer_name_slug;


            $profile_update_participate = [
                "participate_name" => $request->surveyer_name,
                "participate_name_slug" => $surveyer_name_slug,
                "participate_email" => $request->surveyer_email,
                "participate_join_date" => date('Y-m-d'),
                "participate_age" => $request->surveyer_age,
                "participate_district" => $request->surveyer_district,
                "participate_post_code" => $request->surveyer_post_code,
                "participate_address" => $request->surveyer_address,
                "participate_nid" => $request->surveyer_nid,
                "participate_gender" => $request->surveyer_gender,
                "participate_religion" => $request->surveyer_religion,
                "participate_occupation" => $request->surveyer_occupation,
                "participate_zone" => $request->surveyer_zone,
                'updated_at' => $now,

            ];

            
            #Profile Update Point Calculate
            /*$update_point = 0;


            foreach ($profile_update_surveyer as $key => $sureveyer) {
                if (!empty($profile_update_surveyer[$key])) {
                    if (isset($survey_points_data[$key]))
                        $update_point = $update_point + $survey_points_data[$key];
                }
            }*/

            #ForceFullySeverPoint
            $update_point=100;

            #UpdatSurveyer
            //$update_surveyer = Surveyer::where('surveyer_mobile', 'LIKE',$user_mobile)->ins($profile_update_surveyer);
            $update_surveyer = \DB::table('surveyer_tbl')->insertGetId($profile_update_surveyer);
            System::EventLogWrite('Insert.Sign up Surveyer complete.', json_encode($profile_update_surveyer));


            #UpdateParticipate
            $total_update_points = $update_point + $participate_info->participate_total_earn_points;
            $update_participate = Participate::where('participate_mobile','LIKE',$user_mobile)->update($profile_update_participate);
            System::EventLogWrite('Update.Sign up for surveyer-Participate complete.', json_encode($profile_update_participate));


            #User
            $user_data['profile_complete_percent'] = $login_data_info->profile_complete_percent + $update_point;
            if ($user_data['profile_complete_percent'] >= 100)
                $user_data['profile_complete_status'] = 1;

            $user_data['name'] = ucwords($request->surveyer_name);
            $user_data['name_slug'] = $surveyer_name_slug;
            $user_data['email'] = $request->surveyer_email;
            $user_data['password'] = bcrypt($request->password);
            $user_data['plain_password'] = $request->password;
            $user_data['surveyer_id'] = $update_surveyer;
            $user_data['user_role'] = 'surveyer';
            $user_data['updated_at'] = $now;

            $update_participate = User::where('user_mobile', 'LIKE',$user_mobile)->update($user_data);
            System::EventLogWrite('Update.Sign up for surveyer-User complete.', json_encode($user_data));


            $credentials = [
                'user_mobile' => $user_mobile,
                'password' => $request->password,
                'status' => "active"
            ];

            if (\Auth::attempt($credentials)) {
                \DB::commit();
                return redirect('/profile')->with('success', "Profile updated successfully");
            }


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey-sign-up/'.$mobile)->with('error_message', $message);
        }
    }



}
