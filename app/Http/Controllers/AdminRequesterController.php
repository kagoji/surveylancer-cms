<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Requester;
use App\Campaign;
use DB;
use File;

class AdminRequesterController extends Controller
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


    public function Dashboard()
    {

        $data['page_title'] = $this->page_title;
        return view('pages.admin-requester.index',$data);
    }
    

    public function index()
    {
        $data['page_title'] = $this->page_title;
        return view('admin.index', $data);
    }

    public function requesterSelfLearning()
    {
        $data['page_title'] = $this->page_title;
        return view('pages.faq.requester-faq', $data);
    }

    /**
     * Display profile information
     * pass page title
     * Get User data by auth email
     * Get User meta data by joining user
     * Get Products by auth user.
     *
     * @return HTML view Response.
     */
    public function Profile()
    {

        $data['page_title'] = $this->page_title;

        if (isset($_REQUEST['tab']) && !empty($_REQUEST['tab'])) {
            $tab = $_REQUEST['tab'];
        } else {
            $tab = 'panel_overview';
        }
        $data['tab'] = $tab;
        $last_login = (\Session::has('last_login')) ? \Session::get('last_login') : date('Y-m-d H:i:s');
        $data['last_login'] = \App\Common::TiemElapasedString($last_login);
        $user_info = \DB::table('users')
            ->where('email', \Auth::user()->email)
            ->first();
        $data['user_info'] = $user_info;
        return view('pages.admin-requester.profile',$data);
    }

    /**
     * Update User Profile
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request  $request
     * @return Response
     */
    public function ProfileUpdate(Request $request)
    {
        $user_id = \Auth::user()->id;
        $user = \DB::table('users')->where('id', $user_id)->first();
        $v = \Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'user_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
        ]);
        if ($v->fails()) {
            return redirect('requester/profile')->withErrors($v)->withInput();
        }
        $now = date('Y-m-d H:i:s');
        if (!empty($request->file('image_url'))) {
            $image = $request->file('image_url');
            $img_location = $image->getRealPath();
            $img_ext = $image->getClientOriginalExtension();
            $user_profile_image = \App\Admin::UserImageUpload($img_location, $request->input('email'), $img_ext);
            $user_profile_image = $user_profile_image;
        } else {
            $user_profile_image = $user->user_profile_image;
        }
        $user_info_update_data = array(
            'name' => ucwords($request->input('name')),
            'email' => $request->input('email'),
            // 'user_mobile' => $request->input('user_mobile'),
            'user_profile_image' => $user_profile_image,
            'updated_at' => $now,
        );
        try {
            \DB::table('users')->where('id', $user_id)->update($user_info_update_data);
            return redirect('requester/profile')->with('message',"Profile updated successfully");
        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            return redirect('requester/profile')->with('errormessage',"Something is wrong!");
        }
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function ProfileImageUpdate(Request $request)
    {
        if (!empty($request->file('image_url'))) {
            $email=\Auth::user()->email;
            $image = $request->file('image_url');
            $img_location=$image->getRealPath();
            $img_ext=$image->getClientOriginalExtension();
            $user_profile_image=\App\Admin::UserImageUpload($img_location, $email, $img_ext);
            $user_profile_image=$user_profile_image;
            $user_new_img = array(
                'user_profile_image' => $user_profile_image,
            );
            try {
                \DB::table('users')
                    ->where('id', \Auth::user()->id)
                    ->update($user_new_img);
                return redirect('requester/profile')->with('message',"Profile updated successfully");
            } catch (\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                return redirect('requester/profile')->with('errormessage',$message);

            }
        }
    }

    
    /**
     * Update password for specific user
     * checked validation, if failed redirect with error message.
     *
     * @param Request $request
     * @return Response.
     */
    public function UserChangePassword(Request $request)
    {
        $now = date('Y-m-d H:i:s');

        $rules = array(
            'new_password' => 'required',
            'confirm_password' => 'required',
            'current_password' => 'required',
        );

        $v = \Validator::make(\Request::all(), $rules);

        if ($v->fails()) {
            return redirect('requester/profile?tab=change_password')
                ->withErrors($v)
                ->withInput();
        }

        $new_password = $request->input('new_password');
        $confirm_password = $request->input('confirm_password');

        if ($new_password == $confirm_password) {
            if (\Hash::check($request->input('current_password'),
                \Auth::user()->password)) {
                $update_password=array(
                    'password' => bcrypt($request->input('new_password')),
                    'plain_password' => $request->input('new_password'),
                    'updated_at' => $now
                );
                try {
                    \DB::table('users')
                        ->where('id', \Auth::user()->id)
                        ->update($update_password);
                    return redirect('requester/profile')->with('message',"Password updated successfully !");
                } catch(\Exception $e) {
                    $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                    return redirect('requester/profile')->with('errormessage',"Password update failed !");
                }
            } else {
                return redirect('requester/profile?tab=change_password')->with('errormessage',"Current Password Doesn't Match !");
            }
        } else {
            return redirect('requester/profile?tab=change_password')->with('errormessage',"Password Combination Doesn't Match !");
        }
    }



    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getAllContentCountdown()
    {
        try{

            if(isset($_GET['search_campaign_id'])){

                $data['target_info'] =  \App\Campaign::where('id',$_GET['search_campaign_id'])->where('campaign_requester_mobile', \Auth::user()->user_mobile)->first();
                if(!empty($data['target_info'])){
                    $total_assign_surveyer =  $total_assign_surveyer =  \App\SurveyerAssign::where('assign_campaign_id', $_GET['search_campaign_id'])->count();

                    $data['total_assign_surveyer'] = $total_assign_surveyer;


                    $total_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->count();

                    $data['total_participate'] = $total_participate;


                    $total_valid_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('complete_participation', "1")
                        ->count();

                    $data['total_valid_participate'] = $total_valid_participate;

                    $total_field_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','!=',Null)
                        ->count();

                    $data['total_field_participate'] = $total_field_participate;
                    
                    $total_anonymous_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
                        ->count();

                    $data['total_anonymous_participate'] = $total_anonymous_participate;

                    
                    $total_hidden_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('campaign_participate_tbl.disclose_name','1')
                        ->count();

                    $data['total_hidden_participate'] = $total_hidden_participate;


                    $numberOfQuestions = \DB::table('question_answer_tbl')
                        ->where(function($query){
                            if(isset($_GET['search_campaign_id'])){
                                $query->where(function ($q){
                                    $q->where('answer_campaign_id', $_GET['search_campaign_id']);
                                });
                            }
                        })
                        ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
                        ->groupBy('answer_question_id','question_answer_title')
                        ->get();

                    $data["numberOfQuestions"]=$numberOfQuestions;




                    $all_content =  \App\QuestionAnswer::where(function($query){
                            if(isset($_GET['search_campaign_id'])){
                                $query->where(function ($q){
                                    $q->where('answer_campaign_id', $_GET['search_campaign_id']);
                                });
                            }
                        })
                        // ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_surveyer_id', '=', 'question_answer_tbl.answer_surveyer_id')
                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                        ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                        ->orderBy('question_answer_tbl.id','DESC')
                        ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
                        ->paginate(20);

                    $search_campaign_id = isset($_GET['search_campaign_id'])? $_GET['search_campaign_id']:0;

                    $all_content->setPath(url('/campaign/participate/countdown'));
                    $pagination = $all_content->appends(['search_campaign_id' => $search_campaign_id])->render();
                    $data['pagination'] = $pagination;
                    $data['perPage'] = $all_content->perPage();
                    $data['all_content'] = $all_content;

                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_id',\Auth::user()->requester_id)->get();

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            // return view('pages.requester-campaign.countdown',$data);
            return view('pages.requester-campaign.countdown2',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }



    /********************************************
    ## Show the list of all single question Answer
     *********************************************/
    public function getAllSingleQuestionAnswer($answer_question_id)
    {


        $valid_question= \DB::table('question_answer_tbl')
            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
            ->where('question_answer_tbl.answer_question_id',$answer_question_id)
            ->where('campaign_tbl.campaign_requester_id',\Auth::user()->requester_id)
            ->first();

        if(!empty($valid_question)){

            $question_info= \DB::table('question_tbl')
                ->where('id',$answer_question_id)->first();
            $data['question_info'] = $question_info;

            $total_content= \DB::table('question_answer_tbl')
            	->where('answer_question_id',$answer_question_id)->count();
            $data['total_content'] = $total_content;
            $data['total_content_check'] = ($total_content != 0 )? $total_content : 1;

            $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
            $data['question_answer_option_1'] = $question_answer_option_1;
            $data['question_option_1'] = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

            $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
            $data['question_answer_option_2'] = $question_answer_option_2;
            $data['question_option_2'] = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


            $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
            $data['question_answer_option_3'] = $question_answer_option_3;
            $data['question_option_3'] = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";


            $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
            $data['question_answer_option_4'] = $question_answer_option_4;
            $data['question_option_4'] = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";


            $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
            $data['question_answer_option_5'] = $question_answer_option_5;
            $data['question_option_5'] = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


            $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
            $data['question_answer_option_6'] = $question_answer_option_6;
            $data['question_option_6'] = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


            $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
            $data['question_answer_option_7'] = $question_answer_option_4;
            $data['question_option_7'] = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


            $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
            $data['question_answer_option_8'] = $question_answer_option_8;
            $data['question_option_8'] = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


            $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
            $data['question_answer_option_9'] = $question_answer_option_9;
            $data['question_option_9'] = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";


            $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
            $data['question_answer_option_10'] = $question_answer_option_10;
            $data['question_option_10'] = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";


            $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
            $data['question_answer_option_11'] = $question_answer_option_11;
            $data['question_option_11'] = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";

            $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
            $data['question_answer_text_value'] = $question_answer_text_value;
            $data['question_option_new'] = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";
         
            $data['dataPoints'] = array( 
                array("y" => $question_answer_option_1,"label" => isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1" ),
                array("y" => $question_answer_option_2,"label" => isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2" ),
                array("y" => $question_answer_option_3,"label" => isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3" ),
                array("y" => $question_answer_option_4,"label" => isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4" ),
                array("y" => $question_answer_option_5,"label" => isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5" ),
                array("y" => $question_answer_option_6,"label" => isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6" ),
                array("y" => $question_answer_option_7,"label" => isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7" ),
                array("y" => $question_answer_option_8,"label" => isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8" ),
                array("y" => $question_answer_option_9,"label" => isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9" ),
                array("y" => $question_answer_option_10,"label" => isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10" ),
                array("y" => $question_answer_option_11,"label" => isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11" ),
                array("y" => $question_answer_text_value,"label" => "Optional" )
            );

            $all_content= \DB::table('question_answer_tbl')
            	->where('answer_question_id',$answer_question_id)
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                ->orderBy('question_answer_tbl.id','DESC')
                ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
            	->paginate(20);
            $all_content->setPath(url('/campaign/participate/question-'.$answer_question_id));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;
            $data['answer_question_id'] = $answer_question_id;

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-campaign.question-details',$data);

        }else{

            return redirect()->back()->with('errormessage','You do not have permission to see this question details.');
        }

    }

    /********************************************
    ## Show the list of Category Percent For single question Answer
     *********************************************/
    public function getCategoryPercentForSingleQuestionAnswer($answer_question_id, $option)
    {
        try{

            $campaign_info= \DB::table('question_tbl')
                ->where('question_tbl.id',$answer_question_id)
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                ->where('campaign_tbl.campaign_requester_id',\Auth::user()->requester_id)
                ->first();

            if(!empty($campaign_info)){

                $data['campaign_info'] = $campaign_info;

                $question_info= \DB::table('question_tbl')
                    ->where('id',$answer_question_id)->first();
                $data['question_info'] = $question_info;

                $total_content= \DB::table('question_answer_tbl')
                    ->where('answer_question_id',$answer_question_id)->count();
                $data['total_content'] = $total_content;
                $data['total_content_check'] = ($total_content != 0 )? $total_content : 1;

                if(!empty($option) && ($option ==1)){

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

                    $question_answer_option_by_age = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_1','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_age'] = $question_answer_option_by_age;

                    $question_answer_option_by_profession = \DB::table('question_answer_tbl')
                                                ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                                ->where('question_answer_tbl.question_answer_option_1','!=', '')
                                                ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                                ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                                ->groupBy('participate_tbl.participate_occupation')
                                                ->get();

                    $data['question_answer_option_by_profession'] = $question_answer_option_by_profession;

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_1','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_1','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();

                }elseif (!empty($option) && ($option ==2)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";

                    $question_answer_option_by_age = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_2','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_age'] = $question_answer_option_by_age;


                    $question_answer_option_by_profession = \DB::table('question_answer_tbl')
                                                ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                                ->where('question_answer_tbl.question_answer_option_2','!=', '')
                                                ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                                ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                                ->groupBy('participate_tbl.participate_occupation')
                                                ->get();

                    $data['question_answer_option_by_profession'] = $question_answer_option_by_profession;

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_2','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_2','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();

                }elseif (!empty($option) && ($option ==3)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";

                    $question_answer_option_by_age = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_3','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_age'] = $question_answer_option_by_age;


                    $question_answer_option_by_profession = \DB::table('question_answer_tbl')
                                                ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                                ->where('question_answer_tbl.question_answer_option_3','!=', '')
                                                ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                                ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                                ->groupBy('participate_tbl.participate_occupation')
                                                ->get();

                    $data['question_answer_option_by_profession'] = $question_answer_option_by_profession;

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_3','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_3','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();

                }elseif (!empty($option) && ($option ==4)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";

                    $question_answer_option_by_age = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_4','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_age'] = $question_answer_option_by_age;


                    $question_answer_option_by_profession = \DB::table('question_answer_tbl')
                                                ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                                ->where('question_answer_tbl.question_answer_option_4','!=', '')
                                                ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                                ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                                ->groupBy('participate_tbl.participate_occupation')
                                                ->get();

                    $data['question_answer_option_by_profession'] = $question_answer_option_by_profession;

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_4','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_4','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();


                }elseif (!empty($option) && ($option ==5)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";

                    $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_5','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_5','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_occupation')
                                    ->get();

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_5','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_5','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();

                }elseif (!empty($option) && ($option ==6)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";

                    $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_6','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_6','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_occupation')
                                    ->get();

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_6','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_6','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();


                }elseif (!empty($option) && ($option ==7)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";

                    $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_7','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_7','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_occupation')
                                    ->get();

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_7','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_7','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();


                }elseif (!empty($option) && ($option ==8)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";

                    $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_8','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_8','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_occupation')
                                    ->get();

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_8','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_8','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();

                }elseif (!empty($option) && ($option ==9)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";

                    $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_9','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_9','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_occupation')
                                    ->get();

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_9','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_9','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();


                }elseif (!empty($option) && ($option ==10)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

                    $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_10','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_10','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_occupation')
                                    ->get();

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_10','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_10','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();

                }elseif (!empty($option) && ($option ==11)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";

                    $data['question_answer_option_by_age'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_11','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_profession'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_11','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_occupation')
                                    ->get();

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_11','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_option_11','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();


                

                }elseif (!empty($option) && ($option == 12)) {

                    $data['question_answer_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                    $data['question_answer_anonymous_count'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->where('answer_participate_mobile', NULL)->count();
                    $data['question_option'] = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                    $question_answer_option_by_age = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_text_value','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_age', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_age')
                                    ->get();

                    $data['question_answer_option_by_age'] = $question_answer_option_by_age;


                    $question_answer_option_by_profession = \DB::table('question_answer_tbl')
                                                ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                                ->where('question_answer_tbl.question_answer_text_value','!=', '')
                                                ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                                ->select('participate_tbl.participate_occupation', DB::raw('count(*) as total'))
                                                ->groupBy('participate_tbl.participate_occupation')
                                                ->get();

                    $data['question_answer_option_by_profession'] = $question_answer_option_by_profession;

                    $data['question_answer_option_by_gender'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_text_value','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_gender', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_gender')
                                    ->get();


                    $data['question_answer_option_by_district'] = \DB::table('question_answer_tbl')
                                    ->where('question_answer_tbl.answer_question_id', $answer_question_id)
                                    ->where('question_answer_tbl.question_answer_text_value','!=', '')
                                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'question_answer_tbl.answer_participate_mobile')
                                    ->select('participate_tbl.participate_district', DB::raw('count(*) as total'))
                                    ->groupBy('participate_tbl.participate_district')
                                    ->get();

                }
            }

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-campaign.category-wise-countdown',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong!');
        }
    }

    /********************************************
    ## RequesterCampaignExcelReport
    *********************************************/
    public function RequesterCampaignExcelReport($campaign_id)
    {
        $data['report_date'] =  date('Y-m-d');

        $requester_campaign_info =  \App\Campaign::where('id',$campaign_id)->where('campaign_requester_id',\Auth::user()->requester_id)->first();

        if(!empty($requester_campaign_info)){

            $data['campaign_info'] =  \App\Campaign::where('id',$campaign_id)->first();

            $data['total_assign_surveyer'] = \App\SurveyerAssign::where('assign_campaign_id', $campaign_id)->count();

            $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                ->count();

            $data['total_participate'] = $total_participate;


            $total_valid_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                ->where('complete_participation', "1")
                // ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
                ->count();

            $data['total_valid_participate'] = $total_valid_participate;


            $total_anonymous_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
                ->count();

            $data['total_anonymous_participate'] = $total_anonymous_participate;


            $total_hidden_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                ->where('campaign_participate_tbl.disclose_name','1')
                ->count();

            $data['total_hidden_participate'] = $total_hidden_participate;

            $numberOfQuestions = \DB::table('question_answer_tbl')
                ->where(function($query){
                    if(isset($campaign_id)){
                        $query->where(function ($q){
                            $q->where('answer_campaign_id', $campaign_id);
                        });
                    }
                })
                ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
                ->groupBy('answer_question_id','question_answer_title')
                ->get();

            $data["numberOfQuestions"]=$numberOfQuestions;


            $question_details_info =array();

            $all_question_info= \DB::table('question_tbl')
                ->where('question_campaign_id',$campaign_id)
                ->orderby('question_position', 'ASC')
                ->get();

            if(!empty($all_question_info)){
                foreach ($all_question_info as $key => $value) {

                    $answer_question_id = $value->id;

                    $total_content= \DB::table('question_answer_tbl')
                        ->where('answer_question_id',$answer_question_id)->count();

                    $total_content_check = ($total_content != 0 )? $total_content : 1;

                    $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();

                    $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();

                    $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();

                    $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();

                    $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();

                    $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();

                    $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();

                    $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();

                    $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();

                    $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();

                    $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();

                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();

                    $option_1_percent = round((($question_answer_option_1 / $total_content_check)*100), 2);
                    $option_2_percent = round((($question_answer_option_2 / $total_content_check)*100), 2);
                    $option_3_percent = round((($question_answer_option_3 / $total_content_check)*100), 2);
                    $option_4_percent = round((($question_answer_option_4 / $total_content_check)*100), 2);
                    $option_5_percent = round((($question_answer_option_5 / $total_content_check)*100), 2);
                    $option_6_percent = round((($question_answer_option_6 / $total_content_check)*100), 2);
                    $option_7_percent = round((($question_answer_option_7 / $total_content_check)*100), 2);
                    $option_8_percent = round((($question_answer_option_8 / $total_content_check)*100), 2);
                    $option_9_percent = round((($question_answer_option_9 / $total_content_check)*100), 2);
                    $option_10_percent = round((($question_answer_option_10 / $total_content_check)*100), 2);
                    $option_11_percent = round((($question_answer_option_11 / $total_content_check)*100), 2);
                    $optional_percent = round((($question_answer_text_value / $total_content_check)*100), 2);

                    $question_details_info[]=array(
                        'question_campaign_name' => $value->question_campaign_name,
                        'question_title' => $value->question_title,
                        'total_content' => $total_content,
                        'total_content_check' => $total_content_check,
                        'question_option_1' => $value->question_option_1,
                        'question_option_2' => $value->question_option_2,
                        'question_option_3' => $value->question_option_3,
                        'question_option_4' => $value->question_option_4,
                        'question_option_5' => $value->question_option_5,
                        'question_option_6' => $value->question_option_6,
                        'question_option_7' => $value->question_option_7,
                        'question_option_8' => $value->question_option_8,
                        'question_option_9' => $value->question_option_9,
                        'question_option_10' => $value->question_option_10,
                        'question_option_11' => $value->question_option_11,
                        'question_text_value' => $value->question_option_new,
                        'question_answer_option_1' => $question_answer_option_1,
                        'question_answer_option_2' => $question_answer_option_2,
                        'question_answer_option_3' => $question_answer_option_3,
                        'question_answer_option_4' => $question_answer_option_4,
                        'question_answer_option_5' => $question_answer_option_5,
                        'question_answer_option_6' => $question_answer_option_6,
                        'question_answer_option_7' => $question_answer_option_7,
                        'question_answer_option_8' => $question_answer_option_8,
                        'question_answer_option_9' => $question_answer_option_9,
                        'question_answer_option_10' => $question_answer_option_10,
                        'question_answer_option_11' => $question_answer_option_11,
                        'question_answer_text_value' => $question_answer_text_value,
                        'option_1_percent' => $option_1_percent,
                        'option_2_percent' => $option_2_percent,
                        'option_3_percent' => $option_3_percent,
                        'option_4_percent' => $option_4_percent,
                        'option_5_percent' => $option_5_percent,
                        'option_6_percent' => $option_6_percent,
                        'option_7_percent' => $option_7_percent,
                        'option_8_percent' => $option_8_percent,
                        'option_9_percent' => $option_9_percent,
                        'option_10_percent' => $option_10_percent,
                        'option_11_percent' => $option_11_percent,
                        'optional_percent' => $optional_percent,
                    );

                }
            }

            $data['question_details_info'] = $question_details_info;

            $data['page_title'] = $this->page_title;
            // return view('excelsheet.pages.requester-campaign-report',$data);
            // return view('excelsheet.pages.requester-excel',$data);

            $sheet_name = time().'_campaign';

            return \Excel::create($sheet_name, function($excel)  use($data) {
              $excel->sheet('Sheet 1', function($sheet) use($data) {            
                // $sheet->loadView('excelsheet.pages.requester-campaign-report',$data);
                $sheet->loadView('excelsheet.pages.requester-excel',$data);
              });
            })->export('xlsx');

        }else{
            return redirect()->back()->with('errormessage','You do not have permission to see this report');
        }

    }





    /********************************************
    ## Show the list of all payment
     *********************************************/
    public function RequesterPaymentList()
    {
        if(isset($_GET['payment_status'])){
            $all_content =  \App\CampaignPayment::where(function($query){
                if(isset($_GET['payment_status'])){
                    $query->where(function ($q){
                        $q->where('payment_status', $_GET['payment_status']);
                    });
                }
            })
                ->where('payment_requester_id',\Auth::user()->requester_id)
                ->orderBy('id','DESC')
                ->paginate(20);

            $payment_status = isset($_GET['payment_status'])? $_GET['payment_status']:0;

            $all_content->setPath(url('/requester/payment/list'));
            $pagination = $all_content->appends(['payment_status' => $payment_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \App\CampaignPayment::orderBy('id','DESC')->where('payment_requester_id',\Auth::user()->requester_id)->paginate(20);
            $all_content->setPath(url('/requester/payment/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] =  \App\CampaignPayment::orderby('id','desc')->where('payment_requester_id',\Auth::user()->requester_id)->get();
        $data['requester_info'] =  \App\Requester::where('id', \Auth::user()->requester_id)->orderby('id','desc')->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.admin-requester.payment-history',$data);
    }






    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getAllContent()
    {
        if(isset($_GET['campaign_status'])){

            $all_content =  \App\Campaign::where(function($query){
                if(isset($_GET['campaign_status'])){
                    $query->where(function ($q){
                        $q->where('campaign_status', $_GET['campaign_status']);
                    });
                }
            })
            	->where('campaign_requester_id',\Auth::user()->requester_id)
                ->orderBy('id','DESC')
                ->paginate(20);

            $campaign_status = isset($_GET['campaign_status'])? $_GET['campaign_status']:0;

            $all_content->setPath(url('/requester/campaign/list'));
            $pagination = $all_content->appends(['campaign_status' => $campaign_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{

            $all_content= \App\Campaign::orderBy('id','DESC')->where('campaign_requester_id',\Auth::user()->requester_id)->paginate(20);
            $all_content->setPath(url('/requester/campaign/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_id',\Auth::user()->requester_id)->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-campaign.list',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['select_requester'] = \App\Requester::where('id',\Auth::user()->requester_id)->first();
        $data['all_category'] = \App\Category::where('category_status','1')->orderby('id','desc')->get();
        $data['template_category'] = \App\TemplateCategory::where('template_category_status','1')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-campaign.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'campaign_name' => 'required',
            'campaign_title' => 'required',
            'campaign_category' => 'required',
            'campaign_requester_name' => 'required',
            'campaign_requester_id' => 'required',
            'campaign_requester_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
            'campaign_create_date' => 'required',
            'campaign_start_date' => 'required',
            'campaign_end_date' => 'required',
            'campaign_num_of_days' => 'required',
            'campaign_total_cost' => 'required',
            'campaign_target_user' => 'required',
            'campaign_description' => 'max:191',
            // 'campaign_cost_for_surveyer' => 'required',
            // 'campaign_zone' => 'required',
            // 'campaign_total_num_of_zone' => 'required',
            // 'campaign_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=480,height=270|max:1024',
        ]);


        if($v->passes()){
            
            $campaign_image="";
            $image_type="campaign";

            try{

                $campaign_name=$request->input('campaign_name');
                $is_hidden_campaign= !empty($request->input('is_hidden_campaign')) && ($request->input('is_hidden_campaign') != '')? $request->input('is_hidden_campaign') : '0';

                if($request->file('campaign_image')!=null){
                    #ImageUpload
                    $image_wide = $request->file('campaign_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $campaign_image=\App\Admin::campaignImageUpload($img_location_wide,$img_ext_wide,$image_type,$campaign_name);

                }

                $data['campaign_name']=$request->input('campaign_name');
                $slug=explode(' ', strtolower($request->input('campaign_name')));
                $campaign_name_slug=implode('-', $slug);
                $data['campaign_name_slug']=$campaign_name_slug;
                $data['campaign_title']=$request->input('campaign_title');
                $data['campaign_category']=$request->input('campaign_category');
                $data['campaign_requester_name']=$request->input('campaign_requester_name');
                $data['campaign_requester_id']=$request->input('campaign_requester_id');
                $data['campaign_requester_mobile']=$request->input('campaign_requester_mobile');
                $data['campaign_create_date']=$request->input('campaign_create_date');
                $data['campaign_start_date']=$request->input('campaign_start_date');
                $data['campaign_end_date']=$request->input('campaign_end_date');
                $data['campaign_num_of_days']=$request->input('campaign_num_of_days');
                $data['campaign_unique_code']= time().'-'.mt_rand();
                $data['campaign_target_user']=$request->input('campaign_target_user');
                $data['campaign_total_cost']=$request->input('campaign_total_cost');
                $data['campaign_total_cost_paid']=0;
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_prize_amount']=$request->input('campaign_prize_amount');
                $data['campaign_physical_prize']=$request->input('campaign_physical_prize');
                $data['campaign_zone']=$request->input('campaign_zone');
                $data['campaign_total_num_of_zone']=$request->input('campaign_total_num_of_zone');
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_description']=$request->input('campaign_description');
                $data['is_paid_campaign']=(!empty($is_hidden_campaign) && ($is_hidden_campaign == '1')) ? '0' : '1';
                $data['is_kiosk']= !empty($request->input('is_kiosk')) && ($request->input('is_kiosk') != '')? $request->input('is_kiosk') : 0;
                $data['is_hidden_campaign']= $is_hidden_campaign;
                $data['target_user_type']=$request->input('target_user_type');
                $data['campaign_published_status']= 0;
                $data['campaign_status']= (!empty($is_hidden_campaign) && ($is_hidden_campaign == '1')) ? '1' : '2';
                $data['campaign_image'] = $campaign_image;
                $data['campaign_created_by'] = \Auth::user()->id;
                $data['campaign_updated_by'] = \Auth::user()->id;


                $campaign_insert = \App\Campaign::firstOrCreate(
                    [
                        'campaign_name' => $data['campaign_name'],
                    ],
                    $data
                );

                if($campaign_insert->wasRecentlyCreated){

                    \App\System::EventLogWrite('insert,campaign_tbl',json_encode($data));
                    return redirect()->back()->with('message','Campaign Created Successfully');

                }else return redirect()->back()->with('errormessage','Campaign already created.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in campaign Upload');
            }

        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }
    }



    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['edit'] = \App\Campaign::where('id', $id)->where('campaign_requester_id',\Auth::user()->requester_id)->first();
        $data['select_requester'] = \App\Requester::where('id',\Auth::user()->requester_id)->first();
        $data['all_category'] = \App\Category::where('category_status','1')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-campaign.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'campaign_name' => 'required',
            'campaign_title' => 'required',
            'campaign_category' => 'required',
            'campaign_requester_name' => 'required',
            'campaign_requester_id' => 'required',
            'campaign_requester_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
            'campaign_start_date' => 'required',
            'campaign_end_date' => 'required',
            'campaign_num_of_days' => 'required',
            'campaign_total_cost' => 'required',
            'campaign_target_user' => 'required',
            'campaign_description' => 'max:191',
            // 'campaign_cost_for_surveyer' => 'required',
            // 'campaign_zone' => 'required',
            // 'campaign_total_num_of_zone' => 'required',
            // 'campaign_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=480,height=270|max:1024',
        ]);

        if($v->passes()){

            try{
                $campaign_image="";
                $image_type="campaign";

                $campaign_data=  \App\Campaign::where('id', $id)->first();

                $campaign_name=$request->input('campaign_name');
                $is_hidden_campaign= !empty($request->input('is_hidden_campaign')) && ($request->input('is_hidden_campaign') != '')? $request->input('is_hidden_campaign') : '0';

                if($request->file('campaign_image')!=null){
                    #PosterImageLong
                    $image_wide = $request->file('campaign_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $campaign_image=\App\Admin::campaignImageUpload($img_location_wide,$img_ext_wide,$image_type,$campaign_name);
                } else{
                    $campaign_image = $campaign_data->campaign_image;
                }


                $data['campaign_name']=$request->input('campaign_name');
                $slug=explode(' ', strtolower($request->input('campaign_name')));
                $campaign_name_slug=implode('-', $slug);
                $data['campaign_name_slug']=$campaign_name_slug;
                $data['campaign_title']=$request->input('campaign_title');
                $data['campaign_category']=$request->input('campaign_category');
                $data['campaign_requester_name']=$request->input('campaign_requester_name');
                $data['campaign_requester_id']=$request->input('campaign_requester_id');
                $data['campaign_requester_mobile']=$request->input('campaign_requester_mobile');
                $data['campaign_start_date']=$request->input('campaign_start_date');
                $data['campaign_end_date']=$request->input('campaign_end_date');
                $data['campaign_num_of_days']=$request->input('campaign_num_of_days');
                $data['campaign_target_user']=$request->input('campaign_target_user');
                $data['campaign_total_cost']=$request->input('campaign_total_cost');
                $data['campaign_total_cost_paid']=0;
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_prize_amount']=$request->input('campaign_prize_amount');
                $data['campaign_physical_prize']=$request->input('campaign_physical_prize');
                $data['campaign_zone']=$request->input('campaign_zone');
                $data['campaign_total_num_of_zone']=$request->input('campaign_total_num_of_zone');
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_description']=$request->input('campaign_description');
                $data['is_paid_campaign']=(!empty($is_hidden_campaign) && ($is_hidden_campaign == '1')) ? '0' : '1';
                $data['is_kiosk']= !empty($request->input('is_kiosk')) && ($request->input('is_kiosk') != '')? $request->input('is_kiosk') : 0;
                $data['is_hidden_campaign']= $is_hidden_campaign;
                $data['target_user_type']=$request->input('target_user_type');
                $data['campaign_status']= (!empty($is_hidden_campaign) && ($is_hidden_campaign == '1')) ? '1' : $campaign_data->campaign_status;
                $data['campaign_image'] = $campaign_image;
                $data['campaign_updated_by'] = \Auth::user()->id;

                $update= \App\Campaign::where('id', $id)->update($data);

                \App\System::EventLogWrite('update,campaign_tbl',json_encode($data));

                return redirect()->back()->with('message','Content Updated Successfully !!');

            }catch (\Exception $e){

                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in Content Update !!');
            }
        }else return redirect()->back()->withErrors($v)->withInput();
    }

    /********************************************
    ## Delete
     *********************************************/
    public function Delete($id)
    {
        $delete =  \App\Campaign::where('id',$id)->where('campaign_requester_id',\Auth::user()->requester_id)
            ->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,campaign_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,campaign_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }


    /********************************************
    ## Change publish status for individual.
     *********************************************/
    public function ChangePublishStatus($id, $status)
    {

        try{

            //check if this campaign has any content published or not
            $content_exists = \App\Campaign::where('id',$id)->first();
            if($content_exists)
            {

                $success = \DB::transaction(function () use($content_exists, $id, $status) {


                    $requester_info = \App\Requester::where('id',$content_exists->campaign_requester_id)->first();

                    if($content_exists->campaign_status == '2'){

                        $update_data['requester_total_invest']=$requester_info->requester_info + $content_exists->campaign_total_cost;
                        $update_data['requester_number_of_campaign']=$requester_info->requester_number_of_campaign + 1;
                        $requester_update= \App\Requester::where('id', $requester_info->id)->update($update_data);

                        if(!$requester_update){
                            $error=1;
                        }

                    }

                    $now = date('Y-m-d H:i:s');

                    if($status=='1'){
                        $data['campaign_status']=1;
                    } else if($status=='5'){
                        $data['campaign_status']=5;
                    } else{
                        $data['campaign_status']=0;
                    }

                    $update=\App\Campaign::where('id',$id)->update($data);

                    if(!$update){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('update,campaign_tbl',json_encode($data));
                        \DB::commit();

                    }else{
                        \DB::rollback();

                        throw new Exception("Error Processing Request", 1);
                    }



                });

                echo 'Status updated successfully.';

            } else{
                echo 'There is no published content for this campaign. Please upload and publish any content to publish this content.';
            }


        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            echo 'Something wrong happend in campaign Upload';
        }


    }


    /********************************************
    ## Show the list of all Question
     *********************************************/
    public function getAllQuestion()
    {
        if(isset($_GET['question_status'])){
            $all_content =  \DB::table('question_tbl')->where(function($query){
                
                if(isset($_GET['question_status']) && ($_GET['question_status'] != 3)){
                    $query->where(function ($q){
                        $q->where('question_status', $_GET['question_status']);
                    });
                }

                if(isset($_GET['question_campaign_id']) && ($_GET['question_campaign_id'] != 0)){
                    $query->where(function ($q){
                        $q->where('question_campaign_id', $_GET['question_campaign_id']);
                    });
                }
            })
                // ->where('question_campaign_id',\Auth::user()->id)
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.*', 'question_tbl.*')
                ->orderBy('question_tbl.id','DESC')
                ->paginate(20);

            $question_status = isset($_GET['question_status'])? $_GET['question_status']:0;
            $question_name = isset($_GET['question_name'])? $_GET['question_name']:'';
            $question_campaign_id = isset($_GET['question_campaign_id'])? $_GET['question_campaign_id']:'';

            $all_content->setPath(url('/requester/question/list'));
            $pagination = $all_content->appends(['question_status' => $question_status, 'question_campaign_id' => $question_campaign_id ])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;
            $data['question_status'] = $question_status;

        }

        $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_mobile',\Auth::user()->user_mobile)->get();
        $all_content = \DB::table('question_tbl')
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
        		->where('question_tbl.question_created_by',\Auth::user()->id)->orderby('question_tbl.id','desc')
                ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.*', 'question_tbl.*')
        		->paginate(20);
        $all_content->setPath(url('/requester/question/list'));
        $pagination = $all_content->render();
        $data['perPage'] = $all_content->perPage();
        $data['pagination'] = $pagination;
        $data['all_content'] = $all_content;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-question.index',$data);
    }

    /********************************************
    ##  QuestionCreate View
     *********************************************/
    public function QuestionCreate()
    {
//        echo \Auth::user()->id; exit;
        $data['all_campaign'] = \DB::table('campaign_tbl')->whereNotIn('campaign_status', array('1','5'))->where('campaign_requester_mobile',\Auth::user()->user_mobile)->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-question.create',$data);
    }

    /********************************************
    ##  QuestionStore
     *********************************************/
    public function QuestionStore(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $v = \Validator::make($request->all(), [
            'question_title' => 'required',
            'question_type' => 'required',
            'question_campaign_id' => 'required',
            'question_position' => 'required',
            /*'question_option_1' => 'required',
            'question_option_2' => 'required',
            'question_option_3' => 'required',*/
            'question_points' => 'required',
            'question_description' => 'max:190',
        ]);


        if($v->passes()){

            try{

                $question_campaign_id=$request->input('question_campaign_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$question_campaign_id)->first();
                if(!empty($campaign_info)){
                    $question_campaign_name=$campaign_info->campaign_name;
                }else{
                    return redirect()->back()->with('errormessage','Invalid Campaign');
                }

                if(!empty($request->input('question_answer_type')) && ($request->input('question_answer_type') == 'mcq')){

                    if(empty($request->input('question_option_1')) && empty($request->input('question_option_2'))){
                        return redirect()->back()->with('errormessage','Question option is required.');
                    }

                }

                $question_title=$request->input('question_title');
                $slug=explode(' ', strtolower($request->input('question_title')));
                $question_title_slug=implode('-', $slug);

                if(!empty($request->file('question_image'))){

                    $image_wide = $request->file('question_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_image=\App\Admin::QuestionImageUpload($img_location_wide,$img_ext_wide,$question_title_slug);

                }
                else{
                    $question_image='';
                }

                if(!empty($request->input('question_option_1')) && !empty($request->file('question_option_1_image'))){

                    $image_wide = $request->file('question_option_1_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_1_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_1_image='';
                }

                if(!empty($request->input('question_option_2')) && !empty($request->file('question_option_2_image'))){

                    $image_wide = $request->file('question_option_2_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_2_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_2_image='';
                }
                
                if(!empty($request->input('question_option_3')) && !empty($request->file('question_option_3_image'))){

                    $image_wide = $request->file('question_option_3_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_3_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_3_image='';
                }

                if(!empty($request->input('question_option_4')) && !empty($request->file('question_option_4_image'))){

                    $image_wide = $request->file('question_option_4_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_4_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_4_image='';
                }
                
                if(!empty($request->input('question_option_5')) && !empty($request->file('question_option_5_image'))){

                    $image_wide = $request->file('question_option_5_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_5_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_5_image='';
                }

                if(!empty($request->input('question_option_6')) && !empty($request->file('question_option_6_image'))){

                    $image_wide = $request->file('question_option_6_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_6_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_6_image='';
                }
                
                if(!empty($request->input('question_option_7')) && !empty($request->file('question_option_7_image'))){

                    $image_wide = $request->file('question_option_7_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_7_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_7_image='';
                }

                if(!empty($request->input('question_option_8')) && !empty($request->file('question_option_8_image'))){

                    $image_wide = $request->file('question_option_8_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_8_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_8_image='';
                }

                if(!empty($request->input('question_option_9')) && !empty($request->file('question_option_9_image'))){

                    $image_wide = $request->file('question_option_9_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_9_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_9_image='';
                }

                if(!empty($request->input('question_option_10')) && !empty($request->file('question_option_10_image'))){

                    $image_wide = $request->file('question_option_10_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_10_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_10_image='';
                }
                
                if(!empty($request->input('question_option_11')) && !empty($request->file('question_option_11_image'))){

                    $image_wide = $request->file('question_option_11_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_11_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_11_image='';
                }

                $data['question_title']=$request->input('question_title');
                $data['answer_type']=$request->input('question_answer_type');
                $data['question_type']=$request->input('question_type');
                $data['matrix_question_set']=$request->input('matrix_question_set');
                $data['matrix_set_title']=$request->input('matrix_set_title');
                $data['is_matrix_title']=$request->input('is_matrix_title');
                $data['question_campaign_name']=$question_campaign_name;
                $data['question_campaign_id']=$request->input('question_campaign_id');
                $data['question_position']=$request->input('question_position');
                $data['question_special']=$request->input('question_special');
                $data['question_option_1']=$request->input('question_option_1');
                $data['question_option_2']=$request->input('question_option_2');
                $data['question_option_3']=$request->input('question_option_3');
                $data['question_option_4']=$request->input('question_option_4');
                $data['question_option_5']=$request->input('question_option_5');
                $data['question_option_6']=$request->input('question_option_6');
                $data['question_option_7']=$request->input('question_option_7');
                $data['question_option_8']=$request->input('question_option_8');
                $data['question_option_9']=$request->input('question_option_9');
                $data['question_option_10']=$request->input('question_option_10');
                $data['question_option_11']=$request->input('question_option_11');
                $data['question_option_new']=$request->input('question_option_new');
                $data['question_points']=$request->input('question_points');
                $data['question_description']=$request->input('question_description');
                $data['question_answer_editable']=$request->input('question_answer_editable');
                $data['is_nps']=$request->input('is_nps');
                $data['is_ces']=$request->input('is_ces');
                $data['is_csat']=$request->input('is_csat');
                $data['question_image']=$question_image;
                $data['question_option_1_image']=$question_option_1_image;
                $data['question_option_2_image']=$question_option_2_image;
                $data['question_option_3_image']=$question_option_3_image;
                $data['question_option_4_image']=$question_option_4_image;
                $data['question_option_5_image']=$question_option_5_image;
                $data['question_option_6_image']=$question_option_6_image;
                $data['question_option_7_image']=$question_option_7_image;
                $data['question_option_8_image']=$question_option_8_image;
                $data['question_option_9_image']=$question_option_9_image;
                $data['question_option_10_image']=$question_option_10_image;
                $data['question_option_11_image']=$question_option_11_image;
                $data['question_published_status']=0;
                $data['question_status']=1;
                $data['question_created_by'] = \Auth::user()->id;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;
               
                $question_insert = \App\Question::insert($data);
                /*$question_insert = \App\Question::firstOrCreate(
                    [
                        'question_title' => $data['question_title'],
                    ],
                    $data
                );*/

                if($question_insert){

                    \App\System::EventLogWrite('insert,question_tbl',json_encode($data));
                    return redirect()->back()->with('message','Question Created Successfully');

                }else return redirect()->back()->with('errormessage','Question already created.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in questions Upload');
            }
        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }
    }

    /********************************************
    ## Change publish status for individual.
     *********************************************/
    /*public function ChangeQuestionPublishStatus($id, $status)
    {
        //check if this questions has any content published or not
        $content_exists =\DB::table('question_tbl')->where('id',$id)->where('question_created_by',\Auth::user()->id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['question_status']=1;
            } else{
                $data['question_status']=0;
            }
            $update=\DB::table('question_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,question_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,question_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this questions. Please upload and publish any content to publish this content.';
        }

    }*/


    /********************************************
    ##  QuestionEdit View
     *********************************************/
    public function QuestionEdit($id)
    {
        $edit= \DB::table('question_tbl')->where('id', $id)->where('question_created_by',\Auth::user()->id)->first();
        $data['edit'] = $edit;

        if(!empty($edit)){

        	$data['current_campaign']= \DB::table('campaign_tbl')->where('campaign_status', '2')->where('id',$edit->question_campaign_id)->first();
        }else{
        	$data['current_campaign']='';
        } 

        $data['all_campaign'] = \DB::table('campaign_tbl')->where('campaign_status', '!=', '1')->where('campaign_requester_id',\Auth::user()->requester_id)->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-question.edit',$data);
    }

    /********************************************
    ##  QuestionUpdate
     *********************************************/
    public function QuestionUpdate(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'question_title' => 'required',
            'question_type' => 'required',
            'question_campaign_id' => 'required',
            /*'question_position' => 'required',
            'question_option_1' => 'required',
            'question_option_2' => 'required',
            'question_option_3' => 'required',*/
            'question_points' => 'required',
            'question_description' => 'max:190',
        ]);

        if($v->passes()){

            try{
            
                $now = date('Y-m-d H:i:s');

                $question_campaign_id=$request->input('question_campaign_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$question_campaign_id)->first();
                if(!empty($campaign_info)){
                    $question_campaign_name=$campaign_info->campaign_name;
                }else{
                    return redirect()->back()->with('errormessage','Invalid Campaign');
                }

                if(!empty($request->input('question_answer_type')) && ($request->input('question_answer_type') == 'mcq')){

                    if(empty($request->input('question_option_1')) && empty($request->input('question_option_2'))){
                        return redirect()->back()->with('errormessage','Question option is required.');
                    }

                }

                $question_data= \DB::table('question_tbl')->where('id', $id)->first();

                $question_title=$request->input('question_title');
                $slug=explode(' ', strtolower($request->input('question_title')));
                $question_title_slug=implode('-', $slug);

                if(!empty($request->file('question_image'))){

                    $image_wide = $request->file('question_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_image=\App\Admin::QuestionImageUpload($img_location_wide,$img_ext_wide,$question_title_slug);

                }
                else{
                    $question_image=$question_data->question_image;
                }

                if(!empty($request->input('question_option_1')) && !empty($request->file('question_option_1_image'))){

                    $image_wide = $request->file('question_option_1_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_1_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_1_image=$question_data->question_option_1_image;
                }

                if(!empty($request->input('question_option_2')) && !empty($request->file('question_option_2_image'))){

                    $image_wide = $request->file('question_option_2_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_2_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_2_image=$question_data->question_option_2_image;
                }
                
                if(!empty($request->input('question_option_3')) && !empty($request->file('question_option_3_image'))){

                    $image_wide = $request->file('question_option_3_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_3_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_3_image=$question_data->question_option_3_image;
                }

                if(!empty($request->input('question_option_4')) && !empty($request->file('question_option_4_image'))){

                    $image_wide = $request->file('question_option_4_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_4_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_4_image=$question_data->question_option_4_image;
                }
                
                if(!empty($request->input('question_option_5')) && !empty($request->file('question_option_5_image'))){

                    $image_wide = $request->file('question_option_5_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_5_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_5_image=$question_data->question_option_5_image;
                }

                if(!empty($request->input('question_option_6')) && !empty($request->file('question_option_6_image'))){

                    $image_wide = $request->file('question_option_6_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_6_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_6_image=$question_data->question_option_6_image;
                }
                
                if(!empty($request->input('question_option_7')) && !empty($request->file('question_option_7_image'))){

                    $image_wide = $request->file('question_option_7_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_7_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_7_image=$question_data->question_option_7_image;
                }

                if(!empty($request->input('question_option_8')) && !empty($request->file('question_option_8_image'))){

                    $image_wide = $request->file('question_option_8_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_8_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_8_image=$question_data->question_option_8_image;
                }

                if(!empty($request->input('question_option_9')) && !empty($request->file('question_option_9_image'))){

                    $image_wide = $request->file('question_option_9_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_9_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_9_image=$question_data->question_option_9_image;
                }

                if(!empty($request->input('question_option_10')) && !empty($request->file('question_option_10_image'))){

                    $image_wide = $request->file('question_option_10_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_10_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_10_image=$question_data->question_option_10_image;
                }
                
                if(!empty($request->input('question_option_11')) && !empty($request->file('question_option_11_image'))){

                    $image_wide = $request->file('question_option_11_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_11_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_11_image=$question_data->question_option_11_image;
                }

                $data['question_title']=$request->input('question_title');
                $data['answer_type']=$request->input('question_answer_type');
                $data['question_type']=$request->input('question_type');
                $data['matrix_question_set']=$request->input('matrix_question_set');
                $data['matrix_set_title']=$request->input('matrix_set_title');
                $data['is_matrix_title']=$request->input('is_matrix_title');
                $data['question_campaign_name']=$question_campaign_name;
                $data['question_campaign_id']=$request->input('question_campaign_id');
                $data['question_position']=$request->input('question_position');
                $data['question_special']=$request->input('question_special');
                $data['question_option_1']=$request->input('question_option_1');
                $data['question_option_2']=$request->input('question_option_2');
                $data['question_option_3']=$request->input('question_option_3');
                $data['question_option_4']=$request->input('question_option_4');
                $data['question_option_5']=$request->input('question_option_5');
                $data['question_option_6']=$request->input('question_option_6');
                $data['question_option_7']=$request->input('question_option_7');
                $data['question_option_8']=$request->input('question_option_8');
                $data['question_option_9']=$request->input('question_option_9');
                $data['question_option_10']=$request->input('question_option_10');
                $data['question_option_11']=$request->input('question_option_11');
                $data['question_option_new']=$request->input('question_option_new');
                $data['question_points']=$request->input('question_points');
                $data['question_description']=$request->input('question_description');
                $data['question_answer_editable']=$request->input('question_answer_editable');
                $data['is_nps']=$request->input('is_nps');
                $data['is_ces']=$request->input('is_ces');
                $data['is_csat']=$request->input('is_csat');
                $data['question_image']=$question_image;
                $data['question_option_1_image']=$question_option_1_image;
                $data['question_option_2_image']=$question_option_2_image;
                $data['question_option_3_image']=$question_option_3_image;
                $data['question_option_4_image']=$question_option_4_image;
                $data['question_option_5_image']=$question_option_5_image;
                $data['question_option_6_image']=$question_option_6_image;
                $data['question_option_7_image']=$question_option_7_image;
                $data['question_option_8_image']=$question_option_8_image;
                $data['question_option_9_image']=$question_option_9_image;
                $data['question_option_10_image']=$question_option_10_image;
                $data['question_option_11_image']=$question_option_11_image;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['updated_at'] = $now;

                $update=\DB::table('question_tbl')->where('id', $id)->update($data);

                \App\System::EventLogWrite('update,question_tbl',json_encode($data));

                return redirect()->back()->with('message','Content Updated Successfully !!');

            }catch (\Exception $e){

                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in Content Update !!');
            }
        }else return redirect()->back()->withErrors($v)->withInput();
    }

    /********************************************
    ## QuestionDelete
     *********************************************/
    /*public function QuestionDelete($id)
    {
        $delete = \DB::table('question_tbl')->where('question_created_by',\Auth::user()->id)
            ->where('id',$id)
            ->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,question_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,question_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }*/


    /********************************************
    ##  TextQuestionCreate View
     *********************************************/
    public function TextQuestionCreate()
    {
        $data['all_campaign'] = \DB::table('campaign_tbl')->orderby('id','desc')->where('campaign_requester_mobile',\Auth::user()->user_mobile)->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-question.text',$data);
    }

    /********************************************
    ##  TextQuestionStore
     *********************************************/
    public function TextQuestionStore(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'question_campaign_id' => 'required',
            'text_description' => 'max:190',
        ]);

        try{

            if($v->passes()){

                $now = date('Y-m-d H:i:s');
                $question_campaign_id=$request->input('question_campaign_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$question_campaign_id)->where('campaign_requester_mobile',\Auth::user()->user_mobile)->first();

                $latest_question_info = \DB::table('question_tbl')->where('question_campaign_id',$question_campaign_id)->orderby('question_position','DESC')->first();

                $question_position = isset($latest_question_info->question_position)? $latest_question_info->question_position+1 : 0;

                if(!empty($campaign_info)){
                    $question_campaign_name=$campaign_info->campaign_name;
                }else{
                    return redirect()->back()->with('errormessage','Invalid Campaign');
                }

                $text_description=$request->input('text_description');

                $final_text_description=nl2br($text_description);
                $all_option_info =explode('<br />', $final_text_description);

                $question_title = isset($all_option_info[0])? $all_option_info[0] : '';
                $question_option_1 = isset($all_option_info[1])? $all_option_info[1] : '';
                $question_option_2 = isset($all_option_info[2])? $all_option_info[2] : '';
                $question_option_3 = isset($all_option_info[3])? $all_option_info[3] : '';
                $question_option_4 = isset($all_option_info[4])? $all_option_info[4] : '';

                if(empty($question_title) || empty($question_option_1) || empty($question_option_2)){
                    return redirect()->back()->with('errormessage','Invalid title or option');
                }

                $data['question_title']=$question_title;
                $data['question_type']='single';
                $data['answer_type']='mcq';
                $data['question_campaign_name']=$question_campaign_name;
                $data['question_campaign_id']=$question_campaign_id;
                $data['question_position']=$question_position;
                $data['question_option_1']=$question_option_1;
                $data['question_option_2']=$question_option_2;
                $data['question_option_3']=$question_option_3;
                $data['question_option_4']=$question_option_4;
                $data['question_option_5']=$question_option_5;
                $data['question_option_6']=$question_option_6;
                $data['question_option_7']=$question_option_7;
                $data['question_option_8']=$question_option_8;
                $data['question_option_9']=$question_option_9;
                $data['question_option_10']=$question_option_10;
                $data['question_option_11']=$question_option_11;
                // $data['question_special']=$request->input('question_special');
                // $data['question_option_new']=$request->input('question_option_new');
                // $data['question_points']=$request->input('question_points');
                // $data['question_description']=$request->input('question_description');
                // $data['question_answer_editable']=$request->input('question_answer_editable');
                // $data['is_nps']=$request->input('is_nps');
                // $data['is_ces']=$request->input('is_ces');
                // $data['is_csat']=$request->input('is_csat');
                // $data['question_image']=$question_image;
                $data['question_published_status']=0;
                $data['question_status']=1;
                $data['question_created_by'] = \Auth::user()->id;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                $question_insert=\DB::table('question_tbl')->insert($data);

                if($question_insert){

                    \App\System::EventLogWrite('insert,question_tbl',json_encode($data));
                    return redirect()->back()->with('message','Question Created Successfully');

                }else return redirect()->back()->with('errormessage','Question already created.');

            } else{
                return redirect()->back()->withErrors($v)->withInput();
            }

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend in questions Upload');
        }
    }


    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getAllQuestionContentCountdown()
    {
        try{

            if(isset($_GET['search_campaign_id'])){

                $target_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->first();
                $data['target_info'] = $target_info;

                if(!empty($data['target_info'])){

                    $report_date =  date('Y-m-d');
                    $start_date = isset($data['target_info']->campaign_start_date)? $data['target_info']->campaign_start_date : '';
                    $end_date = isset($data['target_info']->campaign_end_date)? $data['target_info']->campaign_end_date : '';
                    $today=date_create($report_date);
                    $from=date_create($start_date);
                    $to=date_create($end_date);

                    $ago_diff=date_diff($from,$today);
                    $data['ago'] = $ago_diff->format("%a");

                    $left_diff=date_diff($today,$to);
                    if($end_date > $report_date){ $left = $left_diff->format("%a"); }else{ $left = 0; }
                    $data['left'] = $left;

                    $data['report_date'] = $report_date;
                    $data['total_num_of_surveyer'] =  \App\Surveyer::count();


                    $total_assign_surveyer =  $total_assign_surveyer =  \App\SurveyerAssign::where('assign_campaign_id', $_GET['search_campaign_id'])->count();

                    $data['total_assign_surveyer'] = $total_assign_surveyer;

                    $total_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->count();

                    $data['total_participate'] = $total_participate;


                    $total_valid_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        // ->where('complete_participation', "1")
                        ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
                        ->count();

                    $data['total_valid_participate'] = $total_valid_participate;


                    $total_individual_participant =  \App\CampaignParticipate::where('participate_campaign_id', $_GET['search_campaign_id'])
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','=',Null)
                        ->count();

                    $data['total_individual_participant'] = $total_individual_participant;
                    
                    $total_field_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','!=',Null)
                        ->count();

                    $data['total_field_participate'] = $total_field_participate;


                    $total_anonymous_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
                        ->count();

                    $data['total_anonymous_participate'] = $total_anonymous_participate;


                    $total_hidden_participate =  \App\CampaignParticipate::where(function($query){
                        if(isset($_GET['search_campaign_id'])){
                            $query->where(function ($q){
                                $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                            });
                        }
                    })
                        ->where('campaign_participate_tbl.disclose_name','1')
                        ->count();

                    $data['total_hidden_participate'] = $total_hidden_participate;

                    $numberOfQuestions = \DB::table('question_answer_tbl')
                        ->where(function($query){
                            if(isset($_GET['search_campaign_id'])){
                                $query->where(function ($q){
                                    $q->where('answer_campaign_id', $_GET['search_campaign_id']);
                                });
                            }
                        })
                        ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
                        ->groupBy('answer_question_id','question_answer_title')
                        ->get();

                    $data["numberOfQuestions"]=$numberOfQuestions;



                    $question_summery =array();
                    $all_question_info= \DB::table('question_tbl')
                        ->where('question_campaign_id',$_GET['search_campaign_id'])
                        ->whereNotIn('answer_type',array('audio','text'))
                        ->get();

                    if(!empty($all_question_info)){
                        foreach ($all_question_info as $key => $value) {

                            $answer_question_id = $value->id;
                            $question_info= \DB::table('question_tbl')
                                ->where('id',$answer_question_id)->first();
                            $data['question_info'] = $question_info;

                            $total_content= \DB::table('question_answer_tbl')
                                ->where('answer_question_id',$answer_question_id)->count();
                            $data['total_content'] = $total_content;
                            $total_content_check = ($total_content != 0 )? $total_content : 1;
                            $data['total_content_check'] = ($total_content != 0 )? $total_content : 1;

                            $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                            $data['question_answer_option_1'] = $question_answer_option_1;
                            $data['question_option_1'] = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

                            $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                            $data['question_answer_option_2'] = $question_answer_option_2;
                            $data['question_option_2'] = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";


                            $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                            $data['question_answer_option_3'] = $question_answer_option_3;
                            $data['question_option_3'] = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";


                            $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                            $data['question_answer_option_4'] = $question_answer_option_4;
                            $data['question_option_4'] = isset($question_info->question_option_4)? $question_info->question_option_4 : "Option 4";


                            $question_answer_option_5 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();
                            $data['question_answer_option_5'] = $question_answer_option_5;
                            $data['question_option_5'] = isset($question_info->question_option_5)? $question_info->question_option_5 : "Option 5";


                            $question_answer_option_6 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();
                            $data['question_answer_option_6'] = $question_answer_option_6;
                            $data['question_option_6'] = isset($question_info->question_option_6)? $question_info->question_option_6 : "Option 6";


                            $question_answer_option_7 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();
                            $data['question_answer_option_7'] = $question_answer_option_7;
                            $data['question_option_7'] = isset($question_info->question_option_7)? $question_info->question_option_7 : "Option 7";


                            $question_answer_option_8 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();
                            $data['question_answer_option_8'] = $question_answer_option_8;
                            $data['question_option_8'] = isset($question_info->question_option_8)? $question_info->question_option_8 : "Option 8";


                            $question_answer_option_9 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();
                            $data['question_answer_option_9'] = $question_answer_option_9;
                            $data['question_option_9'] = isset($question_info->question_option_9)? $question_info->question_option_9 : "Option 9";


                            $question_answer_option_10 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();
                            $data['question_answer_option_10'] = $question_answer_option_10;
                            $data['question_option_10'] = isset($question_info->question_option_10)? $question_info->question_option_10 : "Option 10";

                            $question_answer_option_11 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();
                            $data['question_answer_option_11'] = $question_answer_option_11;
                            $data['question_option_11'] = isset($question_info->question_option_11)? $question_info->question_option_11 : "Option 11";


                            $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                            $data['question_answer_text_value'] = $question_answer_text_value;
                            $data['question_option_new'] = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

                            $data['answer_question_id'] = $answer_question_id;

                            $question_summery[$key+1] =[
                                'answer_question_id' =>$answer_question_id,
                                'question_title' =>$value->question_title,
                                'question_option_1' =>$value->question_option_1,
                                'question_option_2' =>$value->question_option_2,
                                'question_option_3' =>$value->question_option_3,
                                'question_option_4' =>$value->question_option_4,
                                'question_option_5' =>$value->question_option_5,
                                'question_option_6' =>$value->question_option_6,
                                'question_option_7' =>$value->question_option_7,
                                'question_option_8' =>$value->question_option_8,
                                'question_option_9' =>$value->question_option_9,
                                'question_option_10' =>$value->question_option_10,
                                'question_option_11' =>$value->question_option_11,
                                'question_option_new' =>$value->question_option_new,
                                'total_content_check'=>$total_content_check,
                                'question_answer_option_1'=>$question_answer_option_1,
                                'question_answer_option_2'=>$question_answer_option_2,
                                'question_answer_option_3'=>$question_answer_option_3,
                                'question_answer_option_4'=>$question_answer_option_4,
                                'question_answer_option_5'=>$question_answer_option_5,
                                'question_answer_option_6'=>$question_answer_option_6,
                                'question_answer_option_7'=>$question_answer_option_7,
                                'question_answer_option_8'=>$question_answer_option_8,
                                'question_answer_option_9'=>$question_answer_option_9,
                                'question_answer_option_10'=>$question_answer_option_10,
                                'question_answer_option_11'=>$question_answer_option_11,
                                'question_answer_text_value'=>$question_answer_text_value,
                                'option_1_percent'=>round((($question_answer_option_1 / $total_content_check)*100), 2),
                                'option_2_percent'=>round((($question_answer_option_2 / $total_content_check)*100), 2),
                                'option_3_percent'=>round((($question_answer_option_3 / $total_content_check)*100), 2),
                                'option_4_percent'=>round((($question_answer_option_4 / $total_content_check)*100), 2),
                                'option_5_percent'=>round((($question_answer_option_5 / $total_content_check)*100), 2),
                                'option_6_percent'=>round((($question_answer_option_6 / $total_content_check)*100), 2),
                                'option_7_percent'=>round((($question_answer_option_7 / $total_content_check)*100), 2),
                                'option_8_percent'=>round((($question_answer_option_8 / $total_content_check)*100), 2),
                                'option_9_percent'=>round((($question_answer_option_9 / $total_content_check)*100), 2),
                                'option_10_percent'=>round((($question_answer_option_10 / $total_content_check)*100), 2),
                                'option_11_percent'=>round((($question_answer_option_11 / $total_content_check)*100), 2),
                                'optional_percent'=>round((($question_answer_text_value / $total_content_check)*100), 2),
                            ];


                        }
                    }


                    $data['question_summery'] = $question_summery;

                    $target_user = isset($target_info->campaign_target_user)? $target_info->campaign_target_user : 1;
                    $total_count_participate = isset($total_participate) && ($total_participate != 0)? $total_participate : 1;
                    $data['response_rate'] = round((($total_count_participate / $target_user)*100), 2);

                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_id',\Auth::user()->requester_id)->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-campaign.countdown2',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ##  AjaxCampaignDetails
     *********************************************/
    public function AjaxCampaignDetails($id)
    {
        $data['campaign_info'] = \App\Campaign::where('id', $id)->where('campaign_requester_id',\Auth::user()->requester_id)->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-campaign.ajax-modal',$data);
    }



    /********************************************
    ## Show the list of all Text Question Report
     *********************************************/
    public function textQuestionReport()
    {
        try{

            if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id']) && !empty($_GET['search_text'])){

                $select_campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->where('campaign_requester_mobile',\Auth::user()->user_mobile)->first();
                $campaign_id= isset($select_campaign_info->id)? $select_campaign_info->id : 0;
                $question_info= \DB::table('question_tbl')
                                ->where('question_campaign_id', $campaign_id)
                                ->where('id', $_GET['search_question_id'])
                                ->where('answer_type','text')
                                ->first();

                if(!empty($select_campaign_info) && !empty($question_info)){

                    $question_summery =array();

                    $answer_question_id = $question_info->id;

                    $data['question_info'] = $question_info;
                    $data['campaign_info'] = $select_campaign_info;

                    $total_content= \DB::table('question_answer_tbl')
                        ->where('answer_question_id',$answer_question_id)
                        ->where('question_answer_text_value', 'like', '%'.$_GET['search_text'].'%')
                        ->count();

                    $data['total_content'] = $total_content;

                    $data['list'] = $question_summery;

                }else{
                    return redirect()->back()->with('errormessage','Invalid campaign or invalid text question.');
                }

            }

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_mobile',\Auth::user()->user_mobile)->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.requester-analytic-report.text-answer-report',$data);
 
        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }


    /********************************************
    ##  AjaxGetTextQuestion
     *********************************************/
    public function AjaxGetTextQuestion($campaign)
    {

        $data['question_info'] =  \App\Question::where('question_campaign_id',$campaign)
                                                ->where('answer_type','text')
                                                ->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-analytic-report.ajax-text-question',$data);
    }




    /********************************************
    ##  Create Campaign From Demo
     *********************************************/
    public function CreateCampaignFromDemo()
    {
        $category_id= isset($_GET['category'])? $_GET['category'] : '';
        $data['category_info'] = \App\TemplateCategory::where('template_category_status','1')->where('id',$category_id)->first();
        $data['all_category'] = \App\Category::where('category_status','1')->orderby('id','desc')->get();
        $data['select_requester'] = \App\Requester::where('id',\Auth::user()->requester_id)->first();

        $data['all_demo_question'] =\DB::table('demo_question_tbl')->where('question_category', $category_id)->orderBy('demo_question_tbl.id','ASC')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.requester-campaign.create-with-question',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function StoreForDemo(Request $request)
    {

        $v = \Validator::make($request->all(), [
            'campaign_name' => 'required',
            'campaign_category' => 'required',
            'campaign_requester_id' => 'required',
            'campaign_for' => 'required',
            'campaign_create_date' => 'required',
            'campaign_start_date' => 'required',
            'campaign_end_date' => 'required',
            'campaign_num_of_days' => 'required',
            'campaign_total_cost' => 'required',
            'campaign_target_user' => 'required',
            // 'campaign_title' => 'required',
            // 'campaign_cost_for_surveyer' => 'required',
            // 'campaign_zone' => 'required',
            // 'campaign_total_num_of_zone' => 'required',
            // 'campaign_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=480,height=270|max:1024',
            'all_question_id' => 'required',
        ]);


        if($v->passes()){
            
            try{

                $success = \DB::transaction(function () use($request) {

                    $campaign_image="";
                    $image_type="campaign";
                    $now = date('Y-m-d H:i:s');

                    $campaign_name=$request->input('campaign_name');
                    $all_question_id=$request->input('all_question_id');


                    $question_title=$request->input('question_title');
                    $question_option_1=$request->input('question_option_1');
                    $question_option_2=$request->input('question_option_2');
                    $question_option_3=$request->input('question_option_3');
                    $question_option_4=$request->input('question_option_4');
                    $question_option_5=$request->input('question_option_5');
                    $question_option_6=$request->input('question_option_6');
                    $question_option_7=$request->input('question_option_7');
                    $question_option_8=$request->input('question_option_8');
                    $question_option_9=$request->input('question_option_9');
                    $question_option_10=$request->input('question_option_10');
                    $question_option_11=$request->input('question_option_11');

                    $campaign_requester_id=$request->input('campaign_requester_id');

                    $requester_info = \App\Requester::where('id',$campaign_requester_id)->first();

                    if(!empty($requester_info)){
                        $campaign_requester_name=$requester_info->requester_name;
                        $campaign_requester_mobile=$requester_info->requester_mobile;
                    }else{
                        return redirect()->back()->with('errormessage','Something wrong happend in campaign Upload');
                    }


                    $data['campaign_name']=$request->input('campaign_name');
                    $slug=explode(' ', strtolower($request->input('campaign_name')));
                    $campaign_name_slug=implode('-', $slug);

                    if($request->file('campaign_image')!=null){
                        #ImageUpload
                        $image_wide = $request->file('campaign_image');
                        $img_location_wide=$image_wide->getRealPath();
                        $img_ext_wide=$image_wide->getClientOriginalExtension();
                        $campaign_image=\App\Admin::campaignImageUpload($img_location_wide,$img_ext_wide,$image_type,$campaign_name_slug);

                    }


                    $data['campaign_name_slug']=$campaign_name_slug;
                    $data['campaign_title']=$request->input('campaign_title');
                    $data['campaign_category']=$request->input('campaign_category');
                    $data['campaign_requester_id']=$request->input('campaign_requester_id');
                    $data['campaign_for']=$request->input('campaign_for');
                    $data['campaign_requester_name']=$campaign_requester_name;
                    $data['campaign_requester_mobile']=$campaign_requester_mobile;
                    $data['campaign_create_date']=$request->input('campaign_create_date');
                    $data['campaign_start_date']=$request->input('campaign_start_date');
                    $data['campaign_end_date']=$request->input('campaign_end_date');
                    $data['campaign_num_of_days']=$request->input('campaign_num_of_days');
                    $data['campaign_unique_code']= time().'-'.mt_rand();
                    $data['campaign_total_cost']=$request->input('campaign_total_cost');
                    $data['campaign_total_cost_paid']=0;
                    $data['campaign_target_user']=$request->input('campaign_target_user');
                    $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                    $data['campaign_prize_amount']=$request->input('campaign_prize_amount');
                    $data['campaign_physical_prize']=$request->input('campaign_physical_prize');
                    $data['campaign_zone']=$request->input('campaign_zone');
                    $data['campaign_total_num_of_zone']=$request->input('campaign_total_num_of_zone');
                    $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                    $data['campaign_description']=$request->input('campaign_description');
                    $data['campaign_is_in_general']=$request->input('campaign_is_in_general');
                    $data['is_paid_campaign']=1;
                    $data['is_disclose']=$request->input('is_disclose');
                    $data['is_kiosk']=$request->input('is_kiosk');
                    $data['is_hidden_campaign']= !empty($request->input('is_hidden_campaign')) && ($request->input('is_hidden_campaign') != '')? $request->input('is_hidden_campaign') : 0;
                    $data['target_user_type']=$request->input('target_user_type');
                    $data['campaign_published_status']= 0;
                    $data['campaign_status']= 2;
                    $data['campaign_image'] = $campaign_image;
                    $data['campaign_created_by'] = \Auth::user()->id;
                    $data['campaign_updated_by'] = \Auth::user()->id;
                    $data['created_at'] = $now;
                    $data['updated_at'] = $now;

                    $campaign_insert=\DB::table('campaign_tbl')->insertGetId($data);


                    if(!$campaign_insert){
                        $error=1;
                    }

                    #question insert

                    if (!empty($all_question_id)) {
                        foreach ($all_question_id as $key => $demo_question) {

                            $demo_question_info=\DB::table('demo_question_tbl')->where('id',$demo_question)->first();

                            if(!empty($demo_question_info)){

                                $question_data['question_campaign_name']=$campaign_name;
                                $question_data['question_campaign_id']=$campaign_insert;
                                $question_data['question_title']=$question_title[$demo_question];
                                $question_data['question_type']=$demo_question_info->question_type;
                                $question_data['question_position']=$key+1;
                                $question_data['question_option_1']=$question_option_1[$demo_question];
                                $question_data['question_option_2']=$question_option_2[$demo_question];
                                $question_data['question_option_3']=$question_option_3[$demo_question];
                                $question_data['question_option_4']=$question_option_4[$demo_question];
                                $question_data['question_option_5']=$question_option_5[$demo_question];
                                $question_data['question_option_6']=$question_option_6[$demo_question];
                                $question_data['question_option_7']=$question_option_7[$demo_question];
                                $question_data['question_option_8']=$question_option_8[$demo_question];
                                $question_data['question_option_9']=$question_option_9[$demo_question];
                                $question_data['question_option_10']=$question_option_10[$demo_question];
                                $question_data['question_option_11']=$question_option_11[$demo_question];
                                $question_data['question_points']=0;
                                $question_data['question_description']=$demo_question_info->question_description;
                                // $question_data['question_special']=1;
                                // $question_data['question_answer_editable']=1;
                                $question_data['question_image']=$demo_question_info->question_image;
                                $question_data['question_published_status']=0;
                                $question_data['question_status']=1;
                                $question_data['question_created_by'] = \Auth::user()->id;
                                $question_data['question_updated_by'] = \Auth::user()->id;
                                $question_data['created_at'] = $now;
                                $question_data['updated_at'] = $now;

                                $question_insert=\DB::table('question_tbl')->insert($question_data);

                                if(!$question_insert){
                                    $error=1;
                                }

                            }

                        }
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('insert,campaign_tbl',json_encode($data));
                        \App\System::EventLogWrite('insert,question_tbl',json_encode($all_question_id));

                        \DB::commit();

                    }else{
                        \DB::rollback();

                        throw new Exception("Error Processing Request", 1);
                    }

                });

                return redirect()->back()->with('message','Campaign Imported Successfully');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in campaign Upload');
            }

        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }
    }










/*--------------------------End-----------------------------------------*/



}
