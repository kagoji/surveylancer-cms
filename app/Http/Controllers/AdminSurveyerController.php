<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use Db;

class AdminSurveyerController extends Controller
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
        return view('pages.admin-surveyer.home',$data);
    }


    public function index()
    {
        $data['page_title'] = $this->page_title;
        return view('admin.index', $data);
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
        return view('pages.admin-surveyer.profile',$data);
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
            return redirect('surveyer/profile')->withErrors($v)->withInput();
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
            return redirect('surveyer/profile')->with('message',"Profile updated successfully");
        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            return redirect('surveyer/profile')->with('errormessage',"Something is wrong!");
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
                return redirect('surveyer/profile')->with('message',"Profile updated successfully");
            } catch (\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                return redirect('surveyer/profile')->with('errormessage',$message);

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
            return redirect('surveyer/profile?tab=change_password')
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
                    return redirect('surveyer/profile')->with('message',"Password updated successfully !");
                } catch(\Exception $e) {
                    $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                    return redirect('surveyer/profile')->with('errormessage',"Password update failed !");
                }
            } else {
                return redirect('surveyer/profile?tab=change_password')->with('errormessage',"Current Password Doesn't Match !");
            }
        } else {
            return redirect('surveyer/profile?tab=change_password')->with('errormessage',"Password Combination Doesn't Match !");
        }
    }



    /********************************************
    ## Show the list of all Campaign
     *********************************************/
    public function getAllCampaign()
    {

        $data['surveyer_assign_info'] =  \App\SurveyerAssign::
            where('surveyer_assign_tbl.assign_surveyer_id',\Auth::user()->surveyer_id)
            ->orderby('id','desc')
            ->select('surveyer_assign_tbl.assign_campaign_id')
            ->get()->toArray();

        if(!empty($data['surveyer_assign_info'])){

            $all_content =  \App\Campaign::orderby('id','desc')
            ->whereIn('campaign_tbl.id',$data['surveyer_assign_info'])
            ->get();
            $data['all_content'] = $all_content;

        }

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer-question-answer.campaign-list',$data);
    }





    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getAllContentCountdown()
    {
        if(isset($_GET['search_campaign_id'])){

            $data['surveyer_target_info'] =  \App\SurveyerAssign::
                where('assign_surveyer_id',\Auth::user()->surveyer_id)
                ->where('assign_campaign_id',$_GET['search_campaign_id'])
                ->first();

            $total_participate =  \App\CampaignParticipate::where(function($query){
                if(isset($_GET['search_campaign_id'])){
                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                    });
                }
            })
                ->where('campaign_participate_surveyer_mobile', \Auth::user()->user_mobile)
                ->count();

            $data['total_participate'] = $total_participate;


            $total_valid_participate =  \App\CampaignParticipate::where(function($query){
                if(isset($_GET['search_campaign_id'])){
                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                    });
                }
            })
                ->where('campaign_participate_surveyer_mobile', \Auth::user()->user_mobile)
                ->where('complete_participation', "1")
                ->count();

            $data['total_valid_participate'] = $total_valid_participate;

            $total_hidden_participate =  \App\CampaignParticipate::where(function($query){
                if(isset($_GET['search_campaign_id'])){
                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                    });
                }
            })
                ->where('campaign_participate_surveyer_mobile', \Auth::user()->user_mobile)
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
                ->where('answer_surveyer_id', \Auth::user()->surveyer_id)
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
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                /*->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_surveyer_id', '=', 'question_answer_tbl.answer_surveyer_id')
                ->where('surveyer_assign_tbl.assign_surveyer_mobile', \Auth::user()->user_mobile)
                ->where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('surveyer_assign_tbl.assign_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })*/
                ->orderBy('question_answer_tbl.id','DESC')
                ->where('question_answer_tbl.answer_surveyer_id',\Auth::user()->surveyer_id)
                ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
                ->paginate(20);

            $search_campaign_id = isset($_GET['search_campaign_id'])? $_GET['search_campaign_id']:0;

            $all_content->setPath(url('/surveyer/participate/countdown'));
            $pagination = $all_content->appends(['search_campaign_id' => $search_campaign_id])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        }

        $surveyer_id = \Auth::user()->surveyer_id;

        $data['surveyer_assign_info'] =  \App\SurveyerAssign::
        where('surveyer_assign_tbl.assign_surveyer_id',$surveyer_id)
        ->orderby('surveyer_assign_tbl.id','desc')
        ->select('surveyer_assign_tbl.assign_campaign_id')
        ->get()->toArray();


        if(!empty($data['surveyer_assign_info'])){

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')
            ->whereIn('campaign_tbl.id',$data['surveyer_assign_info'])
            ->get();

        }

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer-question-answer.countdown',$data);
    }



    /********************************************
    ## Show the list of all single question Answer
     *********************************************/
    public function getAllSingleQuestionAnswer($answer_question_id)
    {

        $valid_question= \DB::table('question_answer_tbl')->where('answer_question_id',$answer_question_id)->where('answer_surveyer_id',\Auth::user()->surveyer_id)->first();
        
        if(!empty($valid_question)){

            $question_info= \DB::table('question_tbl')
            ->where('id',$answer_question_id)->first();
            $data['question_info'] = $question_info;

            $total_content= \DB::table('question_answer_tbl')
                ->where('answer_surveyer_id',\Auth::user()->surveyer_id)
                ->where('answer_question_id',$answer_question_id)->count();
            $data['total_content'] = $total_content;

            $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_surveyer_id',\Auth::user()->surveyer_id)->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
            $data['question_answer_option_1'] = $question_answer_option_1;
            $data['question_option_1'] = isset($question_info->question_option_1)? $question_info->question_option_1 : "Option 1";

            $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_surveyer_id',\Auth::user()->surveyer_id)->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
            $data['question_answer_option_2'] = $question_answer_option_2;
            $data['question_option_2'] = isset($question_info->question_option_2)? $question_info->question_option_2 : "Option 2";

            $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_surveyer_id',\Auth::user()->surveyer_id)->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
            $data['question_answer_option_3'] = $question_answer_option_3;
            $data['question_option_3'] = isset($question_info->question_option_3)? $question_info->question_option_3 : "Option 3";

            $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_surveyer_id',\Auth::user()->surveyer_id)->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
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


            $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_surveyer_id',\Auth::user()->surveyer_id)->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
            $data['question_answer_text_value'] = $question_answer_text_value;
            $data['question_option_new'] = isset($question_info->question_option_new)? $question_info->question_option_new : "Optional";

            $all_content= \DB::table('question_answer_tbl')
                ->where('answer_question_id',$answer_question_id)
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                ->orderBy('question_answer_tbl.id','DESC')
                ->where('answer_surveyer_id',\Auth::user()->surveyer_id)
                ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
                ->paginate(20);
            $all_content->setPath(url('/surveyer/participate/question-'.$answer_question_id));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.surveyer-question-answer.question-details',$data);
        }else{

            return redirect()->back()->with('errormessage','You do not have permission to see this question details.');

        }

    }



    /********************************************
    ## Show the list of all payment
     *********************************************/
    public function SurveyerPaymentList()
    {

        $all_content= \App\EarnPaid::where('earn_paid_surveyer_id', \Auth::user()->surveyer_id)
                                    ->orderBy('earn_paid_tbl.id','DESC')
                                    ->paginate(20);
        $all_content->setPath(url('/campaign/payment/list'));
        $pagination = $all_content->render();
        $data['perPage'] = $all_content->perPage();
        $data['pagination'] = $pagination;
        $data['all_content'] = $all_content;

        $data['surveyer_info'] =  \App\Surveyer::where('id', \Auth::user()->surveyer_id)->orderby('id','desc')->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.admin-surveyer.payment-history',$data);
    }



    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getAllContent()
    {
        if(isset($_GET['question_answer_status'])){
            $all_content =  \DB::table('question_answer_tbl')->where(function($query){
                if(isset($_GET['question_answer_status']) && ($_GET['question_answer_status'] != 22)){
                    $query->where(function ($q){
                        $q->where('question_answer_status', $_GET['question_answer_status']);
                    });
                }
                if(isset($_GET['answer_campaign_id']) && $_GET['answer_campaign_id'] != 0){
                    $query->where(function ($q){
                        $q->where('answer_campaign_id', $_GET['answer_campaign_id']);
                    });
                }

            })
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                ->join('surveyer_tbl', 'surveyer_tbl.id', '=', 'question_answer_tbl.answer_surveyer_id')
                ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                ->orderBy('question_answer_tbl.id','DESC')
                ->where('question_answer_tbl.answer_surveyer_id',\Auth::user()->surveyer_id)
                ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*', 'surveyer_tbl.*', 'question_tbl.*', 'question_answer_tbl.*')
                ->paginate(20);

            $question_answer_status = isset($_GET['question_answer_status'])? $_GET['question_answer_status']:0;
            $answer_campaign_id = isset($_GET['answer_campaign_id'])? $_GET['answer_campaign_id']:0;

            $all_content->setPath(url('/questions/answer/list'));
            $pagination = $all_content->appends(['question_answer_status' => $question_answer_status, 'answer_campaign_id' => $answer_campaign_id])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
        	
            $all_content=\DB::table('question_answer_tbl')
                            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                            ->join('surveyer_tbl', 'surveyer_tbl.id', '=', 'question_answer_tbl.answer_surveyer_id')
                            ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                            ->orderBy('question_answer_tbl.id','DESC')
                            ->where('question_answer_tbl.answer_surveyer_id',\Auth::user()->surveyer_id)
                            ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*', 'surveyer_tbl.*', 'question_tbl.*', 'question_answer_tbl.*')
                            ->paginate(20);
            $all_content->setPath(url('/questions/answer/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }


        $data['surveyer_assign_info'] =  \App\SurveyerAssign::
            where('surveyer_assign_tbl.assign_surveyer_id',\Auth::user()->surveyer_id)
            ->orderby('id','desc')
            ->select('surveyer_assign_tbl.assign_campaign_id')
            ->get()->toArray();

        if(!empty($data['surveyer_assign_info'])){

            $data['all_campaign'] =  \App\Campaign::orderby('id','desc')
            ->whereIn('campaign_tbl.id',$data['surveyer_assign_info'])
            ->get();
        }

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer-question-answer.index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['all_campaign'] = \DB::table('campaign_tbl')->where('campaign_status','1')->orderby('id','desc')->get();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer-question-answer.create',$data);
    }

    /********************************************
    ##  FirstQuestionAnswer View
     *********************************************/
    public function FirstQuestionAnswer($surveyer_id, $campaign_id, $question_position)
    {


        if(isset($_GET['participate_mobile'])){

            $data['participate_info'] =  \App\Participate::where('participate_mobile',$_GET['participate_mobile'])->first();
        }


        $data['select_surveyer'] = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
        $data['select_campaign'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
        $data['select_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
        $data['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();
        $data['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();
        $data['all_district']=\App\Common::AllDistrict();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['surveyer_id'] = $surveyer_id;
        $data['campaign_id'] = $campaign_id;
        $data['question_position'] = $question_position;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer-question-answer.create',$data);
    }


    /********************************************
    ##  AjaxGetZone
     *********************************************/
    public function AjaxGetZone($district)
    {

        $data['zone_info'] =  \App\Zone::where('zone_district',$district)->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer-question-answer.ajax-zone',$data);
    }



    /********************************************
    ##  QuestionAnswer View
     *********************************************/
    public function QuestionAnswer($campaign_participate_mobile, $surveyer_id, $campaign_id, $question_position)
    {
        $data['select_surveyer'] = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
        $data['select_campaign'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
        $data['select_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
        $data['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();
        $data['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();

        $data['all_district']=\App\Common::AllDistrict();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['campaign_participate_mobile'] = $campaign_participate_mobile;
        $data['surveyer_id'] = $surveyer_id;
        $data['campaign_id'] = $campaign_id;
        $data['question_position'] = $question_position;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer-question-answer.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request, $surveyer_id, $campaign_id, $question_position)
    {

        $v = \Validator::make($request->all(), [
            'participate_name' => 'required',
            'participate_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
            'participate_gender' => 'required',
            'participate_district' => 'required',
            // 'participate_age' => 'required',
            // 'participate_address' => 'required',
            // 'participate_nid' => 'required',
            // 'participate_religion' => 'required',
            // 'participate_occupation' => 'required',
        ]);


        if($v->passes()){


            try{

                $participate_mobile=$request->input('participate_mobile');
                $question_position = $request->input('answer_question_position');
                $question_next_position = $question_position + 1;

                if(empty($request->input('question_option_1')) && empty($request->input('question_option_2')) && empty($request->input('question_option_3')) && empty($request->input('question_option_4')) && empty($request->input('question_answer_text_value'))){
                    return redirect()->back()->with('errormessage','Please select at least one question answer.');
                }

                $success = \DB::transaction(function () use($request) {

                    $surveyer_id = $request->input('answer_surveyer_id');
                    $campaign_id = $request->input('answer_campaign_id');
                    $question_position = $request->input('answer_question_position');
                    $question_next_position = $question_position + 1;
                    $participate_mobile=$request->input('participate_mobile');
                    $now = date('Y-m-d H:i:s');


                    $select_surveyer = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
                    $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
                    $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                    $all_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();


                    if(isset($select_question) && (($select_question->question_position) == 1)){

                        $question_id = $select_question->id;

                        $participate_profile_image='';
                        $image_type='participate';

                        $participate_name=$request->input('participate_name');
                        $slug=explode(' ', strtolower($request->input('participate_name')));
                        $participate_name_slug=implode('-', $slug);
                        $data['participate_name_slug']=$participate_name_slug;

                        if($request->file('participate_profile_image')!=null){
                            #ImageUpload
                            $image_wide = $request->file('participate_profile_image');
                            $img_location_wide=$image_wide->getRealPath();
                            $img_ext_wide=$image_wide->getClientOriginalExtension();
                            $participate_profile_image=\App\Admin::CommonImageUpload($img_location_wide,$img_ext_wide,$image_type,$participate_name);
                        }


                        $participate_date_of_birth = !empty($request->input('participate_date_of_birth'))?  date("Y-m-d", strtotime($request->input('participate_date_of_birth'))) : NULL;
                        if(!empty($participate_date_of_birth)){
                            $participate_age = \App\Common::ageCalculate($participate_date_of_birth);
                        }else{
                            $participate_age = !empty($request->input('participate_age'))? $request->input('participate_age') : '';
                        }

                        $data['participate_name']=$request->input('participate_name');
                        $data['participate_name_slug']=$request->input('participate_name_slug');
                        $data['participate_email']=$request->input('participate_email');
                        $data['participate_mobile']=$request->input('participate_mobile');
                        $data['participate_date_of_birth']=$request->input('participate_date_of_birth');
                        $data['participate_age']=$participate_age;
                        $data['participate_join_date']=date('Y-m-d');
                        $data['participate_district']=$request->input('participate_district');
                        $data['participate_post_code']=$request->input('participate_post_code');
                        $data['participate_address']=$request->input('participate_address');
                        $data['participate_nid']=$request->input('participate_nid');
                        $data['participate_gender']=$request->input('participate_gender');
                        $data['participate_religion']=$request->input('participate_religion');
                        $data['participate_occupation']=$request->input('participate_occupation');
                        $data['participate_zone']=$request->input('participate_zone');
                        $data['agreed_user']=0;
                        $data['participate_profile_image']=$participate_profile_image;
                        $data['participate_created_by'] = \Auth::user()->id;
                        $data['participate_updated_by'] = \Auth::user()->id;
                        $data['updated_at'] = $now;


                        $campaign_participate_data['participate_campaign_id']=$campaign_id;
                        $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                        $campaign_participate_data['campaign_participate_mobile']=$request->input('participate_mobile');
                        $campaign_participate_data['campaign_participate_surveyer_mobile']=\Auth::user()->user_mobile;
                        $campaign_participate_data['campaign_participate_anonymous']=($request->input('participate_mobile'))? '' :'anonymous';
                        $campaign_participate_data['campaign_participate_occupation']=$request->input('participate_occupation');
                        $campaign_participate_data['campaign_participate_age']=$request->input('participate_age');
                        $campaign_participate_data['campaign_participate_district']=$request->input('participate_district');
                        $campaign_participate_data['campaign_participate_post_code']=$request->input('participate_post_code');
                        $campaign_participate_data['campaign_participate_zone']=$request->input('participate_zone');
                        $campaign_participate_data['campaign_participate_address']=$request->input('participate_address');
                        $campaign_participate_data['participate_prize_amount']=$request->input('participate_prize_amount');
                        $campaign_participate_data['campaign_participate_status']=1;
                        $campaign_participate_data['disclose_name']= (!empty($request->input('disclose_name')) == '1') ? 1 : 0;
                        $campaign_participate_data['campaign_participate_created_by'] = \Auth::user()->id;
                        $campaign_participate_data['campaign_participate_updated_by'] = \Auth::user()->id;
                        $campaign_participate_data['updated_at'] = $now;



                        $participate_insertOrUpdate = \App\Participate::updateOrCreate(
                            [
                                'participate_mobile' => $data['participate_mobile'],
                            ],
                            $data
                        );


                        $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$request->input('participate_mobile'))->first();

                        if(!empty($campaign_participate_info)){

                            $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                        }else{
                            $campaign_participate_data['created_at'] = $now;
                            $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                        }

                    }

                    $final_campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$request->input('participate_mobile'))->first();

                    if(!empty($final_campaign_participate_info)){

                        $question_answer_data['answer_surveyer_id']=$surveyer_id;
                        $question_answer_data['answer_campaign_id']=$campaign_id;
                        $question_answer_data['answer_question_id']=$select_question->id;
                        $question_answer_data['answer_participate_mobile']=$request->input('participate_mobile');
                        $question_answer_data['answer_participate_anonymous']=($request->input('participate_mobile'))? '' :'anonymous';
                        $question_answer_data['question_answer_type']=$select_question->question_type;
                        $question_answer_data['question_answer_title']=$request->input('question_answer_title');
                        $question_answer_data['question_answer_option_1']=$request->input('question_option_1');
                        $question_answer_data['question_answer_option_2']=$request->input('question_option_2');
                        $question_answer_data['question_answer_option_3']=$request->input('question_option_3');
                        $question_answer_data['question_answer_option_4']=$request->input('question_option_4');
                        $question_answer_data['question_answer_option_5']=$request->input('question_option_5');
                        $question_answer_data['question_answer_option_6']=$request->input('question_option_6');
                        $question_answer_data['question_answer_option_7']=$request->input('question_option_7');
                        $question_answer_data['question_answer_option_8']=$request->input('question_option_8');
                        $question_answer_data['question_answer_option_9']=$request->input('question_option_9');
                        $question_answer_data['question_answer_option_10']=$request->input('question_option_10');
                        $question_answer_data['question_answer_option_11']=$request->input('question_option_11');
                        $question_answer_data['question_answer_text_value']=$request->input('question_option_new');
                        $question_answer_data['question_answer_status']=0;
                        $question_answer_data['question_answer_created_by'] = \Auth::user()->id;
                        $question_answer_data['question_answer_updated_by'] = \Auth::user()->id;
                        $question_answer_data['updated_at'] = $now;

                        $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$select_question->id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$request->input('participate_mobile'))->first();

                        if(!empty($question_answer_info)){

                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                        }else{

                            $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$request->input('participate_mobile'))->first();

                            if(!empty($participate_info)){

                                $participate_points=($participate_info->participate_total_earn_points)+($select_question->question_points);

                                $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',$request->input('participate_mobile'))->update(array( 'participate_total_earn_points' => $participate_points));

                                if(!$participate_point_update){
                                    $error=1;
                                }
                            }
                            $question_answer_data['created_at'] = $now;
                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                        }


                        $last_question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->orderby('question_position','desc')->first();

                        if(($last_question_info->id) == ($select_question->id)){


                            if(!empty($participate_mobile)){

                                $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$participate_mobile)->update(array( 'complete_participation' => '1'));

                            }

                        }


                        if(!$participate_insertOrUpdate || !$campaign_participate_insertOrUpdate || !$question_answer_insertOrUpdate){
                            $error=1;
                        }


                        if(!isset($error)){
                            \App\System::EventLogWrite('insert,participate_tbl',json_encode($data));
                            \App\System::EventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                            \App\System::EventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                            \DB::commit();

                            
                        }else{
                            \DB::rollback();
                            throw new Exception("Error Processing Request", 1);
                        }

                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }



                });

                return redirect()->to('/surveyer/all/question/answer/'.$participate_mobile.'/'.$surveyer_id.'/'.$campaign_id.'/'.$question_next_position)->with('message','Question Answer Successfully');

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
    ##  QuestionAnswerStore
     *********************************************/
    public function QuestionAnswerStore(Request $request, $surveyer_id, $campaign_id, $question_position)
    {

        $v = \Validator::make($request->all(), [
            /*'participate_mobile' => 'required',*/
        ]);


        if($v->passes()){

            try{
            
                $surveyer_id = $request->input('answer_surveyer_id');
                $campaign_id = $request->input('answer_campaign_id');
                $question_position = $request->input('answer_question_position');
                $question_next_position = $question_position + 1;
                $next_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_next_position)->where('question_status','1')->first();


                $total_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                $participate_mobile = $request->input('campaign_participate_mobile');


                $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();
                $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('campaign_participate_mobile',$participate_mobile)->where('participate_campaign_id',$campaign_id)->first();

                if(!empty($participate_info) && !empty($campaign_participate_info)){

                    $success = \DB::transaction(function () use($request) {

                        $surveyer_id = $request->input('answer_surveyer_id');
                        $campaign_id = $request->input('answer_campaign_id');
                        $question_position = $request->input('answer_question_position');
                        $participate_mobile = $request->input('campaign_participate_mobile');

                        $select_surveyer = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
                        $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
                        $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                        $all_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();

                        $question_id = $select_question->id;


                        if($question_position != 1){


                            $question_answer_data['answer_campaign_id']=$campaign_id;
                            $question_answer_data['answer_surveyer_id']=$surveyer_id;
                            $question_answer_data['answer_question_id']=$question_id;
                            $question_answer_data['answer_participate_mobile']=$request->input('campaign_participate_mobile');
                            $question_answer_data['question_answer_type']=$select_question->question_type;
                            $question_answer_data['question_answer_title']=$request->input('question_answer_title');
                            $question_answer_data['question_answer_option_1']=$request->input('question_option_1');
                            $question_answer_data['question_answer_option_2']=$request->input('question_option_2');
                            $question_answer_data['question_answer_option_3']=$request->input('question_option_3');
                            $question_answer_data['question_answer_option_4']=$request->input('question_option_4');
                            $question_answer_data['question_answer_option_5']=$request->input('question_option_5');
                            $question_answer_data['question_answer_option_6']=$request->input('question_option_6');
                            $question_answer_data['question_answer_option_7']=$request->input('question_option_7');
                            $question_answer_data['question_answer_option_8']=$request->input('question_option_8');
                            $question_answer_data['question_answer_option_9']=$request->input('question_option_9');
                            $question_answer_data['question_answer_option_10']=$request->input('question_option_10');
                            $question_answer_data['question_answer_option_11']=$request->input('question_option_11');
                            $question_answer_data['question_answer_text_value']=$request->input('question_option_new');
                            $question_answer_data['question_answer_status']=0;
                            $question_answer_data['question_answer_created_by'] = \Auth::user()->id;
                            $question_answer_data['question_answer_updated_by'] = \Auth::user()->id;

                            $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$participate_mobile)->first();
                            
                            if(!empty($question_answer_info)){

                                $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                            }else{


                                $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();

                                if(!empty($participate_info)){

                                    $participate_points=($participate_info->participate_total_earn_points)+($select_question->question_points);

                                    $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->update(array( 'participate_total_earn_points' => $participate_points));

                                    if(!$participate_point_update){
                                        $error=1;
                                    }
                                }

                                $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                            }


                            $last_question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->orderby('question_position','desc')->first();

                            if(($last_question_info->id) == ($select_question->id)){


                                if(!empty($participate_mobile)){

                                    $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$participate_mobile)->update(array( 'complete_participation' => '1'));

                                }

                            }


                            if(!$question_answer_insertOrUpdate){
                                $error=1;
                            }

                            if(!isset($error)){
                                \App\System::EventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                                \DB::commit();
                                
                            }else{
                                \DB::rollback();
                                throw new Exception("Error Processing Request", 1);
                            }


                        }else{
                            return redirect()->to('/surveyer/question/answer/'.$surveyer_id.'/'.$campaign_id.'/1')->with('message','First Question Answer');
                         }

                    });

                    // if(!empty($next_question) && ($total_question >= $question_next_position)){
                    if(!empty($next_question)){
                        return redirect()->to('/surveyer/all/question/answer/'.$participate_mobile.'/'.$surveyer_id.'/'.$campaign_id.'/'. $question_next_position)->with('message','Question Answer Successfully');
                    }else{
                        return redirect()->to('/surveyer/participate/campaign/list/')->with('message','Camapaign Participate Successfully');
                    }

                }else{
                    return redirect()->back()->with('errormessage','Please registration participate and also assign to campaign.');
                }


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
    public function ChangePublishStatus($id, $status)
    {
        //check if this questions has any content published or not
        $content_exists =\DB::table('question_answer_tbl')->where('id',$id)->first();
        if(!empty($content_exists))
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['question_answer_status']=1;
            } else{
                $data['question_answer_status']=0;
            }
            $update=\DB::table('question_answer_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                // \App\System::EventLogWrite('update,question_answer_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                // \App\System::EventLogWrite('update,question_answer_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this questions. Please upload and publish any content to publish this content.';
        }

    }

}
