<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Partner;
use App\Campaign;
use Exception;
use DB;
use File;

class AdminPartnerController extends Controller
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
        return view('pages.admin-partner.index',$data);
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
        return view('pages.admin-partner.profile',$data);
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
            return redirect('requester//profile?tab=change_password')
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
        if(isset($_GET['search_campaign_id']) && isset($_GET['from_date']) && isset($_GET['to_date'])){

            $from_date = date("Y-m-d", strtotime($_GET['from_date']));
            $to_date = date("Y-m-d", strtotime($_GET['to_date']));

            $all_content =  \App\TraficDetails::where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('partner_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })
                ->whereBetween('trafic_details_tbl.summery_date',[$from_date,$to_date])
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'trafic_details_tbl.partner_campaign_id')
                ->join('partner_tbl', 'partner_tbl.id', '=', 'trafic_details_tbl.partner_id')
                ->orderBy('trafic_details_tbl.id','DESC')
                ->select('trafic_details_tbl.*' , 'campaign_tbl.campaign_title', 'partner_tbl.partner_name')
                ->paginate(10);

            $search_campaign_id = isset($_GET['search_campaign_id'])? $_GET['search_campaign_id']:0;

            $all_content->setPath(url('/trafic/countdown'));
            $pagination = $all_content->appends(['search_campaign_id' => $search_campaign_id])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;


        }

        $campaign_select = array();
        $campaign_info = \DB::table('trafic_details_tbl')->where('partner_id', \Auth::user()->partner_id)->select('partner_campaign_id')->distinct()->get();

        if(!empty($campaign_info)){
            foreach ($campaign_info as $key => $value) {
                $campaign_select[]= $value->partner_campaign_id;
            }
        }


        $data['all_campaign'] = \DB::table('campaign_tbl')
                        ->whereIn('id', $campaign_select)
                        ->orderby('id','desc')
                        ->get();


        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.partner-history.index',$data);
    }


    /********************************************
    ## Show the list of admin all Content
     *********************************************/
    public function getAdminAllContentCountdown()
    {
        if(isset($_GET['search_campaign_id']) && isset($_GET['from_date']) && isset($_GET['to_date'])){

            $from_date = date("Y-m-d", strtotime($_GET['from_date']));
            $to_date = date("Y-m-d", strtotime($_GET['to_date']));

            $all_content =  \App\TraficDetails::where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('partner_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })
                ->whereBetween('trafic_details_tbl.summery_date',[$from_date,$to_date])
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'trafic_details_tbl.partner_campaign_id')
                ->join('partner_tbl', 'partner_tbl.id', '=', 'trafic_details_tbl.partner_id')
                ->orderBy('trafic_details_tbl.id','DESC')
                ->select('trafic_details_tbl.*' , 'campaign_tbl.campaign_title', 'partner_tbl.partner_name')
                ->paginate(10);

            $search_campaign_id = isset($_GET['search_campaign_id'])? $_GET['search_campaign_id']:0;

            $all_content->setPath(url('/admin/trafic/countdown'));
            $pagination = $all_content->appends(['search_campaign_id' => $search_campaign_id])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;


        }

        $campaign_select = array();
        $campaign_info = \DB::table('trafic_details_tbl')->select('partner_campaign_id')->distinct()->get();

        if(!empty($campaign_info)){
            foreach ($campaign_info as $key => $value) {
                $campaign_select[]= $value->partner_campaign_id;
            }
        }


        $data['all_campaign'] = \DB::table('campaign_tbl')
                        ->whereIn('id', $campaign_select)
                        ->orderby('id','desc')
                        ->get();


        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.partner-history.admin-index',$data);
    }



    /********************************************
    ## traficAddSummery
     *********************************************/
    public function traficAddSummery()
    {
        try{

            $date= date('Y-m-d');
            $final_date = date('Y-m-d', strtotime($date. ' - 0 days'));
            $final_from_date = $final_date.' 00:00:00';
            $final_to_date = $final_date.' 23:59:59';

            $all_content =  \App\Trafic::where('click_date',$final_date)->get();

            $publisher_info = \App\Trafic::where('click_date',$final_date)->select('publisher_id')->distinct()->get();

            if(!empty($publisher_info)){
                foreach ($publisher_info as $key => $value) {

                    $campaign_info = \App\Trafic::where('click_date',$final_date)->where('publisher_id', $value->publisher_id)->select('publisher_campaign_id')->distinct()->get();

                    if(!empty($campaign_info)){
                        foreach ($campaign_info as $key2 => $list) {

                            $total_visitor = 0;
                            $total_sign_up = 0;
                            $trafic_info = \App\Trafic::where('click_date',$final_date)
                                ->where('publisher_campaign_id', $list->publisher_campaign_id)
                                ->where('publisher_id', $value->publisher_id)
                                ->get();

                            $total_visitor = \App\Trafic::where('click_date',$final_date)
                                ->where('publisher_campaign_id', $list->publisher_campaign_id)
                                ->where('publisher_id', $value->publisher_id)
                                ->count();


                            $total_sign_up = \DB::table('users')
                                ->where('partner_id', $value->publisher_id)
                                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                                ->count();

                            $content_exists =\App\TraficDetails::where('summery_date',$final_date)
                                ->where('partner_id',$value->publisher_id)
                                ->where('partner_campaign_id',$list->publisher_campaign_id)
                                ->first();

                            $data['summery_date']=$final_date;
                            $data['partner_id']=$value->publisher_id;
                            $data['partner_campaign_id']=$list->publisher_campaign_id;
                            $data['total_visitor']=$total_visitor;
                            $data['total_sign_up']=$total_sign_up;
                            $data['trafic_details_status']='1';

                            if($content_exists)
                            {
                                $update=\App\TraficDetails::where('id',$content_exists->id)->update($data);

                            }else{
                                $insert=\App\TraficDetails::insert($data);
                            }

                        }
                    }

                }
            }

            \App\System::CustomLogWritter("trafic-summery-log",'errormessage',json_encode($date));
            // var_dump($all_content);
            echo 'Trafic summery add successfully';
            // return redirect()->back()->with('message','Trafic summery add successfully');

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            // \App\System::ErrorLogWrite($message);
            \App\System::CustomLogWritter("trafic-summery-log",'errormessage',json_encode($message));
            return redirect()->back()->with('errormessage','Something wrong happend in partner add');
        }


    }

    /********************************************
    ## traficSummery
     *********************************************/
    public function traficSummery()
    {
            $click_id =rand(10,100000);
            $date= date('Y-m-d');
            $final_date = date('Y-m-d', strtotime($date. ' - 0 days'));
            $data['click_date']=$final_date;
            $data['publisher_id']='1';
            $data['publisher_campaign_id']='1';
            $data['publisher_msisdn']='';
            $data['click_id']=$click_id;
            $data['click_status']='1';
            $partner_insert=\App\Trafic::insert($data);

            /*$data['summery_date']=date('Y-m-d');
            $data['partner_id']='9';
            $data['partner_campaign_id']='2';
            $data['total_visitor']='200';
            $data['total_sign_up']='100';
            $data['trafic_details_status']='1';
            $partner_insert=\App\TraficDetails::insert($data);*/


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

                    $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();

                    $option_1_percent = round((($question_answer_option_1 / $total_content_check)*100), 2);
                    $option_2_percent = round((($question_answer_option_2 / $total_content_check)*100), 2);
                    $option_3_percent = round((($question_answer_option_3 / $total_content_check)*100), 2);
                    $option_4_percent = round((($question_answer_option_4 / $total_content_check)*100), 2);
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
                        'question_text_value' => $value->question_option_new,
                        'question_answer_option_1' => $question_answer_option_1,
                        'question_answer_option_2' => $question_answer_option_2,
                        'question_answer_option_3' => $question_answer_option_3,
                        'question_answer_option_4' => $question_answer_option_4,
                        'question_answer_text_value' => $question_answer_text_value,
                        'option_1_percent' => $option_1_percent,
                        'option_2_percent' => $option_2_percent,
                        'option_3_percent' => $option_3_percent,
                        'option_4_percent' => $option_4_percent,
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




}
