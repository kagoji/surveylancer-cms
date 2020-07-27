<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Category;
use App\Slider;
use App\User;
Use Crypt;
use Db;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
class PortalHomeController extends Controller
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

    /********************************************
    ## Participate Registration 
    *********************************************/
    public function ParticipateRegistration()
    {
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['all_district']=\App\Common::AllDistrict();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;

        return redirect()->to('/portal/otp/verify');

        /*$participate_mobile='01821166777';
        \Cookie::forget($participate_mobile);*/

        // $participate_mobile='01821166739';

        // \Cookie::queue(\Cookie::forget('mobile'));
        // \Cookie::forget('mobile');

        // if(\Cookie::has('mobile')){
        //     $cookie_value = \Cookie::get('mobile');
        // }else{
        //     \Cookie::queue('mobile', $participate_mobile, 144000); //100 days
        // }

        return view('portal.pages.registration',$data);
    }


    /********************************************
    ## Participate OTP Verify 
    *********************************************/
    public function ParticipateOTPVerify ()
    {
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('portal.pages.otp-verify',$data);
    }


    /********************************************
    ## ParticipateFinalOTPVerify 
    *********************************************/
    public function ParticipateFinalOTPVerify ($participate_mobile)
    {

        $now = date('Y-m-d H:i:s');
        $participate_mobile = "01".substr($participate_mobile, -9);
        $participate_info=\DB::table('participate_tbl')->where('participate_mobile', $participate_mobile)->first();

        if(empty($participate_info)){

            $participate_name=$participate_mobile;
            $slug=explode(' ', strtolower($participate_mobile));
            $participate_name_slug=implode('-', $slug);

            $data['participate_name']=$participate_mobile;
            $data['participate_name_slug']=$participate_name_slug;
            $data['participate_mobile']=$participate_mobile;
            $data['created_at']=$now;
            $data['updated_at']=$now;

            $participate_info=\DB::table('participate_tbl')->insert($data);

        }else{
            $update_data['updated_at']=$now;
            $participate_info=\DB::table('participate_tbl')->where('participate_mobile', $participate_mobile)->update($update_data);

        }


        \Cookie::queue('mobile', $participate_mobile, 144000); //100 days

        return redirect()->to('/main/home')->with('message','Login successfully.');

    }


    /********************************************
    ##  PortalAjaxGetZone
     *********************************************/
    public function PortalAjaxGetZone($district)
    {

        $data['zone_info'] =  \App\Zone::where('zone_district',$district)->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('portal.pages.ajax-zone',$data);
    }

    /********************************************
    ## Participate Registration 
     *********************************************/
    public function RegistrationConfirm(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $v = \Validator::make($request->all(), [
            'participate_name' => 'required',
            // 'participate_email' => 'email',
            'participate_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
        ]);


        if($v->passes()){


            try{

                $participate_mobile=$request->input('participate_mobile');

                $success = \DB::transaction(function () use($request) {

                    $now = date('Y-m-d H:i:s');
                    $participate_profile_image='';
                    $image_type='participate';

                    $participate_name=$request->input('participate_name');
                    $participate_mobile=$request->input('participate_mobile');
                    $participate_email=$request->input('participate_email');
                    $slug=explode(' ', strtolower($request->input('participate_name')));
                    $participate_name_slug=implode('-', $slug);
                    $data['participate_name_slug']=$participate_name_slug;

                    $data['participate_name']=$request->input('participate_name');
                    $data['participate_name_slug']=$participate_name_slug;
                    $data['participate_email']=$request->input('participate_email');
                    $data['participate_mobile']=$request->input('participate_mobile');
                    $data['created_at']=$now;
                    // $data['participate_created_by'] = \Auth::user()->id;
                    // $data['participate_updated_by'] = \Auth::user()->id;

                    $participate_insertOrUpdate = \App\Participate::updateOrCreate(
                        [
                            'participate_mobile' => $data['participate_mobile'],
                        ],
                        $data
                    );


                    if(!$participate_insertOrUpdate){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('insert,participate_tbl',json_encode($data));
                        // \App\System::EventLogWrite('insert,users',json_encode($registration_data));

                        \DB::commit();
                        
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }


                });

                    \Cookie::queue('mobile', $participate_mobile, 144000); //100 days

                    return redirect()->to('/main/home')->with('message','Participate added successfully.');


            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong');
            }

        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }

    }


    /********************************************
    ## ParticipateEdit 
    *********************************************/
    public function ParticipateEdit()
    {
        if(\Cookie::has('mobile')){
            $cookie_value = \Cookie::get('mobile');

            $participate_info=\DB::table('participate_tbl')->where('participate_mobile', $cookie_value)->first();
            $data['participate_info'] = $participate_info;
            $data['all_zone']=\App\Zone::where('zone_status',1)->get();
            $data['all_district']=\App\Common::AllDistrict();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('portal.pages.participate-update',$data);

        }else{
            return redirect()->to('/portal/participate/registration');
        }
    }


    /********************************************
    ##  ParticipateUpdate
     *********************************************/
    public function ParticipateUpdate(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'participate_name' => 'required',
            // 'participate_email' => 'required|email',
            'participate_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
            /*'participate_age' => 'required',
            'participate_district' => 'required',
            'participate_post_code' => 'required',
            'participate_address' => 'required',
            'participate_nid' => 'required',
            'participate_gender' => 'required',
            'participate_religion' => 'required',
            'participate_occupation' => 'required',*/
        ]);

        if($v->passes()){

            try
            {
                $participate_mobile=$request->input('participate_mobile');

                $current_data=  \App\Participate::where('participate_mobile', $participate_mobile)->first();

                if(!empty($current_data)){

                    $participate_profile_image='';
                    $image_type='participate';

                    $participate_name=$request->input('participate_name');
                    $slug=explode(' ', strtolower($request->input('participate_name')));
                    $participate_name_slug=implode('-', $slug);
                    $data['participate_name_slug']=$participate_name_slug;

                    $data['participate_name']=$request->input('participate_name');
                    $data['participate_name_slug']=$participate_name_slug;
                    $data['participate_email']=$request->input('participate_email');
                    $data['participate_gender']=$request->input('participate_gender');
                    $data['participate_age']=$request->input('participate_age');
                    $data['participate_religion']=$request->input('participate_religion');
                    $data['participate_occupation']=$request->input('participate_occupation');
                    $data['participate_district']=$request->input('participate_district');
                    $data['participate_post_code']=$request->input('participate_post_code');
                    $data['participate_address']=$request->input('participate_address');
                    $data['participate_nid']=$request->input('participate_nid');


                    $update= \App\Participate::where('participate_mobile', $participate_mobile)->update($data);

                    return redirect()->back()->with('message','Profile Updated Successfully !!');
                    
                }else return redirect()->back()->with('message','Content not found !!');

            }catch (\Exception $e){

                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                return redirect()->back()->with('errormessage','Something wrong happend in Content Update !!');
            }
        }else return redirect()->back()->withErrors($v)->withInput();
    }



    /********************************************
    ## Participate Cookie Remove 
    *********************************************/
    public function ParticipateForgetCookie()
    {
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;

        \Cookie::queue(\Cookie::forget('mobile'));
        \Cookie::forget('mobile');

        return redirect()->back();
    }
    
    /********************************************
    ## Participate Profile 
     *********************************************/
    public function ParticipateProfile()
    {

        
        if(\Cookie::has('mobile')){
            $cookie_value = \Cookie::get('mobile');

            $participate_info=\DB::table('participate_tbl')->where('participate_mobile', $cookie_value)->first();
            $data['participate_info'] = $participate_info;

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('portal.pages.profile',$data);

        }else{
            return redirect()->to('/portal/participate/registration');
        }


    }

    /********************************************
    ## Participate Login 
     *********************************************/
    public function ParticipateLogin()
    {


        if(\Cookie::has('mobile')){
            $cookie_value = \Cookie::get('mobile');

            $participate_info=\DB::table('participate_tbl')->where('participate_mobile', $cookie_value)->first();
            $data['participate_info'] = $participate_info;

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('portal.pages.sign-in',$data);

        }else{
            return redirect()->to('/portal/participate/registration');
        }


    }

	/**
	 *
	 * @param  Request $request
	 * @return Response.
	*/
    public function ParticipatePostLogin(Request $request)
    {

        $validator = \Validator::make($request->all(), [
            'participate_mobile' => 'required',
            // 'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        /*$credentials = [
            'email' => $request->input('email'),
            'password'=>$request->input('password'),
            'status'=> "active"
        ];*/

        $participate_mobile = $request->input('participate_mobile');



        if (!empty($participate_mobile)) {

            \Cookie::queue('mobile', $participate_mobile, 144000); //100 days

            return redirect('/main/home')->with('message',"Successfully login.");

        /*if (\Auth::attempt($credentials)) {
            \Session::put('email', \Auth::user()->email);
            \Session::put('last_login', Auth::user()->last_login);
            if (\Session::has('pre_login_url') ) {
                $url = \Session::get('pre_login_url');
                \Session::forget('pre_login_url');
                return redirect($url);
            } else if(\Auth::user()->user_role) {
                \App\User::LogInStatusUpdate("login");
                return redirect('/main/home');
            } else {
                \App\User::LogInStatusUpdate("logout");
                \Auth::logout();
                return redirect('/portal/login')
                    ->with('errormessage',"Sorry, You don't have permission to access this page.");
            }*/

        } else {
            return redirect('/portal/login')->with('errormessage',"Invalid number info.");
        }

    }



    /********************************************
    ## Show the list of all category
     *********************************************/
    public function getCategory()
    {

        if(\Cookie::has('mobile')){
            $cookie_value = \Cookie::get('mobile');
            $data['participate_mobile'] = $cookie_value;

            $data['all_content']= \App\Category::where('category_status',1)->orderBy('id','DESC')->get();
            $data['slider_info']= \App\Campaign::where('campaign_tbl.campaign_status',1)
                ->where('campaign_tbl.campaign_for','!=', 'surveyer')
                ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                ->select('campaign_tbl.id AS campaign_id','campaign_tbl.campaign_category','campaign_tbl.campaign_title','campaign_tbl.campaign_name','campaign_tbl.campaign_image','category_tbl.id','category_tbl.category_name')
                ->orderBy('campaign_tbl.id','DESC')
                ->take(5)
                ->get();
            $data['new_slider_info']= \App\Slider::getAllApiContent();

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('portal.pages.category-view',$data);
        }else{
            return redirect()->to('/portal/participate/registration');
        }
    }

    /********************************************
    ## Show the list of category Campaign
     *********************************************/
    public function getCategoryCampaign($category)
    {

        if(\Cookie::has('mobile')){
            $cookie_value = \Cookie::get('mobile');
            $data['participate_mobile'] = $cookie_value;

            $all_content= \App\Campaign::where('campaign_status',1)->where('campaign_category', $category)->orderBy('id','DESC')->get();

            $data['all_content'] = $all_content;
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('portal.pages.campaign',$data);
        }else{
            return redirect()->to('/portal/participate/registration');
        }
    }


    /********************************************
    ## Show the list of all gift list
     *********************************************/
    public function getGiftInfo()
    {

        if(\Cookie::has('mobile')){
            $cookie_value = \Cookie::get('mobile');
            $data['participate_mobile'] = $cookie_value;

            $all_content= \App\Gift::where('gift_status',1)->orderBy('id','DESC')->get();

            $data['all_content'] = $all_content;
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('portal.pages.gift',$data);
        }else{
            return redirect()->to('/portal/participate/registration');
        }
    }

    /********************************************
    ## Show the list of all gift list
     *********************************************/
    public function giftClaim($request_gift_id)
    {
        try{

            if(\Cookie::has('mobile')){
                $cookie_value = \Cookie::get('mobile');
                $data['participate_mobile'] = $cookie_value;

                $participate_mobile = $cookie_value;

                $existing_participate_info=\DB::table('participate_tbl')->where('participate_mobile', $participate_mobile)->first();
                $gift_info= \App\Gift::where('gift_status',1)->where('id', $request_gift_id)->first();

                if(!empty($participate_mobile) && !empty($existing_participate_info) && !empty($gift_info)){

                    $gift_points= $gift_info->gift_points;
                    $participate_earn_points= $existing_participate_info->participate_total_earn_points;
                    $participate_paid_points= $existing_participate_info->participate_total_paid_points;
                    $participate_points= $participate_earn_points - $participate_paid_points;

                    if($participate_points >= $gift_points){

                        $success = \DB::transaction(function () use($existing_participate_info, $gift_info, $participate_mobile, $request_gift_id){

                            $data['earn_paid_user_type']='participate';
                            $data['earn_paid_participate_id']=$existing_participate_info->id;
                            $data['earn_paid_participate_mobile']=$participate_mobile;
                            $data['participate_paid_points']=$gift_info->gift_points;
                            $data['earn_paid_date']=date('Y-m-d');
                            $data['earn_paid_payment_type']='gift';
                            $data['request_gift_id']=$request_gift_id;
                            $data['earn_paid_amount']=$gift_info->gift_amount;
                            $data['payment_transaction_id']='';
                            $data['earn_paid_status']= 0;
                            $data['earn_paid_created_by'] = \Auth::user()->id;
                            $data['earn_paid_updated_by'] = \Auth::user()->id;

                            $insert=\DB::table('earn_paid_tbl')->insert($data);


                            $participate_data['participate_total_paid_points']=($existing_participate_info->participate_total_paid_points) + ($data['participate_paid_points']);

                            $participate_data['participate_updated_by'] = \Auth::user()->id;

                            $participate_update=\DB::table('participate_tbl')->where('id', $existing_participate_info->id)->update($participate_data);

                            if(!$participate_update || !$insert ){
                                $error=1;
                            }


                            if(!isset($error)){
              
                                \App\System::EventLogWrite('update,participate_tbl',json_encode($participate_data));
                                \App\System::EventLogWrite('update,earn_paid_tbl',json_encode($data));
                                \DB::commit();
                                
                            }else{
                                \DB::rollback();
                                throw new Exception("Error Processing Request", 1);
                            }


                        });


                        return redirect()->back()->with('message','You are successfully claim this gift.');
                        
                    }else{
                        return redirect()->back()->with('errormessage','You dont have sufficient point');
                    }


                }else{
                    return redirect()->back()->with('errormessage','Invalid Participate or Gift Info');
                }

            }else{
                return redirect()->to('/portal/participate/registration');
            }

        }catch(\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong !!!');
        }

    }


    /********************************************
    ## Participate Earn 
     *********************************************/
    public function ParticipateEarn()
    {

        if(\Cookie::has('mobile')){
            $cookie_value = \Cookie::get('mobile');

            $participate_info=\DB::table('participate_tbl')->where('participate_mobile', $cookie_value)->first();
            $data['participate_info'] = $participate_info;

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('portal.pages.earn',$data);

        }else{
            return redirect()->to('/portal/participate/registration');
        }
    }




    /********************************************
    ##  ParticipateQuestionAnswer View
     *********************************************/
    public function ParticipateQuestionAnswer($campaign_participate_mobile, $campaign_id, $question_position)
    {

        if(\Cookie::has('mobile')){

            $cookie_value = \Cookie::get('mobile');

            $data['select_campaign'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
            $data['select_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
            $data['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();

            $data['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();
            $total_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->get();

            if(!empty($total_question)){
                $data['total_question'] = $total_question->count();
            }

            $data['all_district']=\App\Common::AllDistrict();
            $data['all_zone']=\App\Zone::where('zone_status',1)->get();
            $data['campaign_participate_mobile'] = $campaign_participate_mobile;
            $data['campaign_id'] = $campaign_id;
            $data['question_position'] = $question_position;
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('portal.pages.question',$data);

        }else{
            return redirect()->to('/portal/participate/registration');
        }
    }


    /********************************************
    ##  ParticipateQuestionAnswerStore
     *********************************************/
    public function ParticipateQuestionAnswerStore(Request $request, $campaign_id, $question_position)
    {

        $v = \Validator::make($request->all(), [
            /*'participate_name' => 'required', */
        ]);


        if($v->passes()){


            try{
                $answer_campaign_id=$request->input('answer_campaign_id');
                $campaign_participate_mobile=$request->input('campaign_participate_mobile');
                $answer_question_position = $request->input('answer_question_position');
                $question_next_position = $answer_question_position + 1;


                $next_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_position',$question_next_position)->where('question_status','1')->orderby('id','desc')->first();

                $total_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();



                $success = \DB::transaction(function () use($request, $campaign_participate_mobile, $answer_question_position, $question_next_position, $next_question, $total_question) {

                    if(!empty(\Auth::user()->surveyer_id)){
                        $surveyer_id = \Auth::user()->surveyer_id;
                    }else{
                        $surveyer_id ='';
                    }

                    $now=date('Y-m-d H:i:s');

                    $campaign_id = $request->input('answer_campaign_id');
                    $question_position = $request->input('answer_question_position');
                    $question_next_position = $question_position + 1;
                    $participate_mobile=$request->input('campaign_participate_mobile');

                    if(empty($request->input('question_option_1')) && empty($request->input('question_option_2')) && empty($request->input('question_option_3'))  && empty($request->input('question_option_4')) && empty($request->input('question_option_new'))){
                        return redirect()->back()->with('errormessage','Please select one answer.');
                    }

                    $select_participate = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->first();

                    $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
                    $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                    $question_id = $select_question->id;

                    $all_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();


                    if(isset($select_question) && (($select_question->question_position) == 1)){

                        $question_id = $select_question->id;


                        $campaign_participate_data['participate_campaign_id']=$campaign_id;
                        $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                        $campaign_participate_data['campaign_participate_mobile']=$campaign_participate_mobile;
                        $campaign_participate_data['campaign_participate_occupation']=$select_participate->participate_occupation;
                        $campaign_participate_data['campaign_participate_age']=$select_participate->participate_age;
                        $campaign_participate_data['campaign_participate_district']=$select_participate->participate_district;
                        $campaign_participate_data['campaign_participate_post_code']=$select_participate->participate_post_code;
                        $campaign_participate_data['campaign_participate_zone']=$select_participate->participate_zone;
                        $campaign_participate_data['campaign_participate_address']=$select_participate->participate_address;
                        $campaign_participate_data['participate_prize_amount']=$request->input('participate_prize_amount');
                        $campaign_participate_data['campaign_participate_status']=1;
                        $campaign_participate_data['updated_at']=$now;

                        // $campaign_participate_data['campaign_participate_created_by'] = \Auth::user()->id;
                        // $campaign_participate_data['campaign_participate_updated_by'] = \Auth::user()->id;




                        $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->first();

                        if(!empty($campaign_participate_info)){

                            $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                        }else{

                            $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                        }

                        if(!$campaign_participate_insertOrUpdate){
                            $error=1;
                        }

                        if(!isset($error)){
                            \App\System::EventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                        }


                    }


                    $question_answer_data['answer_campaign_id']=$campaign_id;
                    $question_answer_data['answer_question_id']=$question_id;
                    $question_answer_data['answer_participate_mobile']=$campaign_participate_mobile;
                    $question_answer_data['question_answer_type']=$select_question->question_type;
                    $question_answer_data['question_answer_title']=$request->input('question_answer_title');
                    $question_answer_data['question_answer_option_1']=$request->input('question_option_1');
                    $question_answer_data['question_answer_option_2']=$request->input('question_option_2');
                    $question_answer_data['question_answer_option_3']=$request->input('question_option_3');
                    $question_answer_data['question_answer_option_4']=$request->input('question_option_4');
                    $question_answer_data['question_answer_text_value']=$request->input('question_option_new');
                    $question_answer_data['question_answer_status']=0;
                    $question_answer_data['updated_at']=$now;
                    // $question_answer_data['question_answer_created_by'] = \Auth::user()->id;
                    // $question_answer_data['question_answer_updated_by'] = \Auth::user()->id;

                    $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$campaign_participate_mobile)->first();

                    if(!empty($question_answer_info)){

                        $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                    }else{

                        
                        
                        $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->first();

                        if(!empty($participate_info)){

                            $participate_points=($participate_info->participate_total_earn_points)+($select_question->question_points);

                            $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->update(array( 'participate_total_earn_points' => $participate_points));

                            if(!$participate_point_update){
                                $error=1;
                            }
                        }


                        $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                    }


                    $last_question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->orderby('question_position','desc')->first();

                    if(($last_question_info->id) == ($select_question->id)){


                        if(!empty($campaign_participate_mobile)){

                            $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->update(array( 'complete_participation' => '1'));

                        }

                    }


                    if(!$question_answer_insertOrUpdate){
                        $error=1;
                    }


                    if(!isset($error)){

                        // \App\System::EventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                        \DB::commit();

                        
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }



                });



                if(!empty($next_question)){

                    return redirect()->to('/portal/answer/'.$campaign_participate_mobile.'/'.$answer_campaign_id.'/'.$question_next_position);
                    // ->with('message','Question Answer Successfully');

                }else{
                    return redirect()->to('/main/home')->with('message','Camapaign Participate Successfully');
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
    ## contact page
     *********************************************/
    public function getContact()
    {

        $cookie_value = \Cookie::get('mobile');
        $data['participate_mobile'] = $cookie_value;

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('portal.pages.contact-page',$data);

    }


    /********************************************
    ## Contact Message Send 
     *********************************************/
    public function contactMessageSend(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $v = \Validator::make($request->all(), [
            'user_name' => 'required',
            'email_address' => 'email|required',
            'message' => 'required',
        ]);


        if($v->passes()){

            try{

                $now = date('Y-m-d H:i:s');
                $user_name=$request->input('user_name');
                $email_address=$request->input('email_address');
                $message=$request->input('message');

                $sender = 'tarikltech@gmail.com';
                $recipient = 'tarikul.islam8091@gmail.com';

                $subject = "php mail test";
                $message = "php test message";
                $headers = 'From:' . $sender;


                if (mail($recipient, $subject, $message, $headers))
                {
                    echo "Message accepted";
                }
                else
                {
                    echo "Error: Message not accepted";
                }

                exit;

                return redirect()->back()->with('message','Mail send successfully.');


                /*$to = 'tarikul.islam8091@gmail.com';
                $name=$request->input('user_name');
                $email=$request->input('email_address');
                $text=$request->input('message');
                $headers = 'From:' . $sender;

                Mail::raw( $text , function ($message)  use ($sender, $to, $subject){
                    $message
                        ->from($sender)
                        ->to($to)
                        ->subject($subject);
                });

                return redirect()->back()->with('success-message', 'Main send successfully.');*/


            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong!');
            }

        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }

    }






}
