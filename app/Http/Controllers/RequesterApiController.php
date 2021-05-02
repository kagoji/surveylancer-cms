<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\System;
use Exception;
use File;
use DB;

class RequesterApiController extends Controller
{

	public function __construct(){

        $this->page_title = \Request::route()->getName();
        \App\System::AccessLogWrite();
    }

    /********************************************
    ## requesterLogin
    *********************************************/
    public function requesterLogin(){

        $now=date('Y-m-d H:i:s');
        try{

            $accessinfo = \Request::input('accessinfo');
            $logininfo = \Request::input('userinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            if( !empty($logininfo)){

                    $user_mobile = $logininfo['user_mobile'];
                    $password = $logininfo['password'];

                    $current_user_info=\DB::table('users')
                        ->where('user_mobile',$user_mobile)
                        ->where('user_role', 'requester')
                        ->where('status','active')
                        ->first();


                if(!empty($current_user_info)){


                    $credentials = [
                        'user_mobile' =>$user_mobile,
                        'password'=>$password,
                        'status'=>'active',
                    ];


                    if(\Auth::attempt($credentials)){


                        $user_update_data=[
                            "updated_at"=>$now,
                        ];
                                                
                        $client_registration_update=\DB::table('users')->where('id', $current_user_info->id)->update($user_update_data);

                        $update_user_info=\DB::table('users')
                            ->where('user_mobile',$user_mobile)
                            ->where('user_role', 'requester')
                            ->select('users.id','users.name', 'users.email',  'users.user_mobile', 'users.district', 'users.nid', 'users.user_role', 'users.requester_id')
                            ->where('status','active')
                            ->first();

                                
                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Requester Login Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $response["logininfo"]= $update_user_info;

                        $requestlog_update_data=[
                            "request_response"=>json_encode($response),
                            "updated_at"=>$now,
                        ];


                        \App\Api::ResponseLogWrite('Requester Login Successfully.',json_encode($response));

                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Incorrect combinations. Please try again.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Incorrect combinations.Please try again.',json_encode($response));

                        return \Response::json($response);
                    }

                }else{
                    $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid user or block user.",
                        "serverReferenceCode"=> $now
                    ];

                    \App\Api::ResponseLogWrite('Invalid user or block user.',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Please provide user mobile and password.",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Please provide user mobile and password.',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){

            $response["errors"]= [
                    "statusCode"=> 501,
                    "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "serverReferenceCode"=> $now,
                ];

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }


    /********************************************
    ## getRequesterCampaignInfo
    *********************************************/

    public function getRequesterCampaignInfo(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';
            $all_select_campaign =array();

            if(!empty($userinfo)){

                $requester_mobile=$userinfo['requester_mobile'];

                $requester_info=\DB::table('requester_tbl')
                    ->where('requester_mobile', $requester_mobile)
                    ->first();

                $campaign_info= \App\Campaign::where('campaign_status',1)
                    ->where('campaign_tbl.campaign_requester_mobile',$requester_mobile)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.campaign_category','campaign_tbl.campaign_title','campaign_tbl.campaign_name','campaign_tbl.campaign_requester_name','campaign_tbl.campaign_requester_mobile','campaign_tbl.id','campaign_tbl.campaign_start_date','campaign_tbl.campaign_end_date','campaign_tbl.campaign_image','campaign_tbl.campaign_description','campaign_tbl.campaign_target_user','campaign_tbl.target_user_type','campaign_tbl.campaign_for','campaign_tbl.campaign_status','campaign_tbl.campaign_is_in_general','campaign_tbl.is_disclose','category_tbl.id AS category_id','category_tbl.category_name')
                    ->orderBy('campaign_tbl.id','DESC')
                    ->get();

                if( !empty($campaign_info) && count($campaign_info)>0){

                    foreach ($campaign_info as $key => $campaign) {

                        $all_select_campaign[] = $campaign->id;

                    }

                    $all_question_info = \DB::table('question_tbl')
                            ->whereIn('question_tbl.question_campaign_id', $all_select_campaign)
                            ->where('question_status','1')
                            ->get();

                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get Requester Campaign Successfully.",
                        "serverReferenceCode"=>$now
                    ];

                    $response["campaign_info"]=$campaign_info;
                    $response["all_question_info"]=$all_question_info;


                    \App\Api::ResponseLogWrite('Get Requester Campaign Successfully',json_encode($response));
                    return \Response::json($response);


                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid user or currently not available campaign",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid user or currently not available campaign',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){

            $response["errors"]= [
                    "statusCode"=> 501,
                    "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }

    

    /********************************************
    ## getRequesterCampaignQuestionInfo
    *********************************************/

    public function getRequesterCampaignQuestionInfo(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $campaigninfo = \Request::input('campaigninfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            if(!empty($campaigninfo)){

                $campaign_id=$campaigninfo['campaign_id'];

                $response['select_campaign'] = \DB::table('campaign_tbl')
                                        ->where('campaign_tbl.id',$campaign_id)
                                        ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                                        ->select('campaign_tbl.*','category_tbl.category_name','category_tbl.id AS category_id')
                                        ->first();

                $response['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();
                $response['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get Campaign Question Successfully.",
                    "serverReferenceCode"=>$now
                ];


                \App\System::APILogWrite(\Request::all(),$response);
                return \Response::json($response);

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User or invalid campaign",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){

            $response["errors"]= [
                    "statusCode"=> 501,
                    "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }


    /********************************************
    ## kioskPerticipateAdd
    *********************************************/

    public function kioskPerticipateAdd(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($userinfo)){

                $participate_mobile=$userinfo['participate_mobile'];

                $success = \DB::transaction(function () use($userinfo, $participate_mobile, $now) {

                    $participate_name=isset($userinfo['participate_name'])? $userinfo['participate_name'] : 'Unknown';
                    $slug=explode(' ', strtolower($participate_name));
                    $participate_name_slug=implode('-', $slug);
                    $password=isset($userinfo['password'])? $userinfo['password'] : '123456';

                    $select_participate_info = \DB::table('participate_tbl')->where('participate_mobile',$userinfo['participate_mobile'])->first();

                    $join_points = \App\ParticipateJoinPoint::getCurrentPoint();

                    $participate_registration_confirm=array(
                        'participate_name' => $participate_name,
                        'participate_name_slug' => $participate_name_slug,
                        'participate_mobile' =>$userinfo['participate_mobile'],
                        'participate_status' => 1,
                        'participate_total_earn_points' => $join_points,
                        'created_at' => $now,
                        'updated_at' => $now,
                    );


                    $participate_registration_update=array(
                        'updated_at' => $now,
                    );

                    if(empty($select_participate_info)){
                        
                        $participate_registration_info=\DB::table('participate_tbl')->insert($participate_registration_confirm);
                        \App\System::ApiEventLogWrite('insert,participate_tbl',json_encode($participate_registration_confirm));

                    }else{

                        $participate_registration_info=\DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->update($participate_registration_update);
                        \App\System::ApiEventLogWrite('update,participate_tbl',json_encode($participate_registration_update));

                    }


                    $login_data['name']=ucwords($participate_name);
                    $login_data['name_slug']=$participate_name_slug;
                    $login_data['user_type']='app';
                    $login_data['user_role']='participate';
                    // $login_data['user_imei_info']=$imei_no;
                    // $login_data['email']=$userinfo['participate_email'];
                    $login_data['user_mobile']=$participate_mobile;
                    $login_data['password']=bcrypt($password);
                    $login_data['plain_password']=$password;
                    $login_data['partner_id']=isset($userinfo['publisher_id'])? $userinfo['publisher_id'] : '';
                    $login_data['login_status']='0';
                    $login_data['status']='active';
                    $login_data['created_at']=$now;
                    $login_data['updated_at']=$now;


                    $login_update_data['name']=ucwords($participate_name);
                    $login_update_data['name_slug']=$participate_name_slug;
                    $login_update_data['user_type']='app';
                    // $login_update_data['user_imei_info']=$imei_no;
                    // $login_update_data['email']=$userinfo['participate_email'];
                    $login_update_data['updated_at']=$now;


                    $login_data_mobile_info=\App\User::where('user_mobile',$participate_mobile)->first();

                    if(!empty($login_data_mobile_info)){
                        $login_data_insert=\App\User::where('user_mobile',$participate_mobile)->update($login_update_data);
                    }else{
                        $login_data_insert=\App\User::insert($login_data);
                    }


                    if(!$participate_registration_info || !$login_data_insert){
                        $error=1;
                    }


                    if(!isset($error)){

                        \App\System::ApiEventLogWrite('updateOrCreate, participate_tbl',json_encode($participate_registration_confirm));
                        \DB::commit();

                        
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }

                });


                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Kiosk Participate Registration Successfully.",
                    "serverReferenceCode"=>$now
                ];

                $response["participateinfo"] =\DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();

                \App\Api::ResponseLogWrite('Kiosk Participate Registration Successfully',json_encode($response));
                return \Response::json($response);


            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){            

            $response["errors"]= [
                    "statusCode"=> 501,
                    // "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "errorMessage"=> $e->getMessage(),
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }
    }


    /********************************************
    ## kioskQuestionAnswerStore
    *********************************************/

    public function kioskQuestionAnswerStore(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');
            $questionanswerinfo = \Request::input('questionanswerinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($userinfo) &&  !empty($campaigninfo) &&  !empty($questionanswerinfo)){

                $answer_campaign_id=$campaigninfo['campaign_id'];

                $answer_question_position=$questionanswerinfo['question_position'];
                $question_position=$questionanswerinfo['question_position'];

                $campaign_participate_mobile=$userinfo['participate_mobile'];

                $current_question_info = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();

                $total_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                $select_campaign = \DB::table('campaign_tbl')->where('id',$answer_campaign_id)->where('campaign_status','1')
                ->orderby('id','desc')->first();


                if(isset($select_campaign)){

                    $select_participate_info = \DB::table('participate_tbl')->where('participate_mobile',$userinfo['participate_mobile'])->first();

                    if(!empty($select_participate_info)){

                        $success = \DB::transaction(function () use($campaign_participate_mobile, $answer_question_position, $current_question_info, $question_position, $total_question, $answer_campaign_id, $now, $select_campaign, $questionanswerinfo, $campaigninfo, $userinfo, $select_participate_info) {

                            /*if(empty($select_participate_info)){

                                $participate_name=isset($userinfo['participate_name'])? $userinfo['participate_name'] : 'Unknown';
                                $slug=explode(' ', strtolower($participate_name));
                                $participate_name_slug=implode('-', $slug);
                                $password=isset($userinfo['password'])? $userinfo['password'] : '123456';
                                $participate_mobile=$campaign_participate_mobile;

                                $join_points = \App\ParticipateJoinPoint::getCurrentPoint();

                                $participate_registration_confirm=array(
                                    'participate_name' => $participate_name,
                                    'participate_name_slug' => $participate_name_slug,
                                    'participate_mobile' =>$userinfo['participate_mobile'],
                                    'participate_status' => 1,
                                    'participate_total_earn_points' => $join_points,
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                );


                                $participate_registration_update=array(
                                    'updated_at' => $now,
                                );

                                if(empty($select_participate_info)){

                                    $participate_registration_info = \App\Participate::updateOrCreate(
                                        [
                                            'participate_mobile' => $userinfo['participate_mobile'],
                                        ],
                                        $participate_registration_confirm
                                    );


                                    // $participate_registration_info=\DB::table('participate_tbl')->updateOrCreate($participate_registration_confirm);
                                    // $participate_registration_info=\DB::table('participate_tbl')->insert($participate_registration_confirm);
                                    \App\System::ApiEventLogWrite('insert,participate_tbl',json_encode($participate_registration_confirm));

                                }else{

                                    $participate_registration_info=\DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->update($participate_registration_update);
                                    \App\System::ApiEventLogWrite('update,participate_tbl',json_encode($participate_registration_update));

                                }


                                $login_data['name']=ucwords($participate_name);
                                $login_data['name_slug']=$participate_name_slug;
                                $login_data['user_type']='app';
                                $login_data['user_role']='participate';
                                // $login_data['user_imei_info']=$imei_no;
                                // $login_data['email']=$userinfo['participate_email'];
                                $login_data['user_mobile']=$campaign_participate_mobile;
                                $login_data['password']=bcrypt($password);
                                $login_data['plain_password']=$password;
                                $login_data['partner_id']=isset($userinfo['publisher_id'])? $userinfo['publisher_id'] : '';
                                $login_data['login_status']='0';
                                $login_data['status']='active';
                                $login_data['created_at']=$now;
                                $login_data['updated_at']=$now;


                                $login_update_data['name']=ucwords($participate_name);
                                $login_update_data['name_slug']=$participate_name_slug;
                                $login_update_data['user_type']='app';
                                // $login_update_data['user_imei_info']=$imei_no;
                                // $login_update_data['email']=$userinfo['participate_email'];
                                $login_update_data['updated_at']=$now;


                                $login_data_mobile_info=\App\User::where('user_mobile',$participate_mobile)->first();

                                if(!empty($login_data_mobile_info)){
                                    $login_data_insert=\App\User::where('user_mobile',$participate_mobile)->update($login_update_data);
                                }else{
                                    $login_data_insert=\App\User::insert($login_data);
                                }


                                if(!$participate_registration_info || !$login_data_insert){
                                    $error=1;
                                }

                                \App\System::ApiEventLogWrite('updateOrCreate, participate_tbl',json_encode($participate_registration_confirm));

                            }*/

                            $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->first();

                            $select_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();

                            $question_id = $select_question->id;

                            $all_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();

                            $select_participate = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->first();


                            if(isset($select_question) && empty($campaign_participate_info)){

                                $question_id = $select_question->id;

                                $campaign_participate_data['participate_campaign_id']=$answer_campaign_id;
                                $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                                $campaign_participate_data['campaign_participate_mobile']=$campaign_participate_mobile;
                                $campaign_participate_data['campaign_participate_occupation']=isset($select_participate->participate_occupation)? $select_participate->participate_occupation : '';
                                $campaign_participate_data['campaign_participate_age']=isset($select_participate->participate_occupation)? $select_participate->participate_age : '';
                                $campaign_participate_data['campaign_participate_district']=isset($select_participate->participate_occupation)? $select_participate->participate_district : '';
                                $campaign_participate_data['campaign_participate_post_code']=isset($select_participate->participate_occupation)? $select_participate->participate_post_code : '';
                                $campaign_participate_data['campaign_participate_zone']=isset($select_participate->participate_occupation)? $select_participate->participate_zone : '';
                                $campaign_participate_data['campaign_participate_address']=isset($select_participate->participate_occupation)? $select_participate->participate_address : '';

                                $campaign_participate_data['campaign_participate_longitude']= isset($campaigninfo['campaign_participate_longitude']) ? $campaigninfo['campaign_participate_longitude'] : '';
                                $campaign_participate_data['campaign_participate_latitude'] = isset( $campaigninfo['campaign_participate_latitude'] ) ? $campaigninfo['campaign_participate_latitude'] : '';
                                $campaign_participate_data['disclose_name']= isset($campaigninfo['disclose_name']) && (($campaigninfo['disclose_name']) == '1') ? 1 : 0;
                                $campaign_participate_data['permission_for_analysis']= isset($campaigninfo['permission_for_analysis']) && (($campaigninfo['permission_for_analysis']) == '1') ? 1 : 0;

                                // $campaign_participate_data['participate_prize_amount']=0;
                                $campaign_participate_data['campaign_participate_status']=1;
                                $campaign_participate_data['updated_at']=$now;


                                $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->first();

                                if(!empty($campaign_participate_info)){

                                    $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                                }else{

                                    $campaign_participate_data['created_at']=$now;
                                    $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                                }

                                if(!$campaign_participate_insertOrUpdate){
                                    $error=1;
                                }

                                if(!isset($error)){
                                    \App\System::ApiEventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                                }

                            }


                            $question_answer_data['answer_campaign_id']=$answer_campaign_id;
                            $question_answer_data['answer_question_id']=$question_id;
                            $question_answer_data['answer_participate_mobile']=$campaign_participate_mobile;
                            $question_answer_data['question_answer_type']=$select_question->question_type;
                            $question_answer_data['question_answer_title']=$select_question->question_title;
                            // $question_answer_data['question_answer_title']=$questionanswerinfo['question_answer_title'];
                            $question_answer_data['question_answer_option_1']=$questionanswerinfo['question_option_1'];
                            $question_answer_data['question_answer_option_2']=$questionanswerinfo['question_option_2'];
                            $question_answer_data['question_answer_option_3']=$questionanswerinfo['question_option_3'];
                            $question_answer_data['question_answer_option_4']=$questionanswerinfo['question_option_4'];
                            $question_answer_data['question_answer_option_5']=$questionanswerinfo['question_option_5'];
                            $question_answer_data['question_answer_option_6']=$questionanswerinfo['question_option_6'];
                            $question_answer_data['question_answer_option_7']=$questionanswerinfo['question_option_7'];
                            $question_answer_data['question_answer_option_8']=$questionanswerinfo['question_option_8'];
                            $question_answer_data['question_answer_option_9']=$questionanswerinfo['question_option_9'];
                            $question_answer_data['question_answer_option_10']=$questionanswerinfo['question_option_10'];
                            $question_answer_data['question_answer_option_11']=$questionanswerinfo['question_option_11'];
                            $question_answer_data['question_answer_text_value']=$questionanswerinfo['question_option_new'];
                            $question_answer_data['question_answer_status']=0;
                            $question_answer_data['updated_at']=$now;


                            $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$answer_campaign_id)->where('answer_participate_mobile',$campaign_participate_mobile)->first();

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

                            $last_question_info = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->orderby('question_position','desc')->first();

                            if(($last_question_info->id) == ($current_question_info->id)){

                                $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->update(array( 'complete_participation' => '1'));

                            }


                            if(!$question_answer_insertOrUpdate){
                                $error=1;
                            }


                            if(!isset($error)){

                                \App\System::ApiEventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                                \DB::commit();

                                
                            }else{
                                \DB::rollback();
                                throw new Exception("Error Processing Request", 1);
                            }



                        });


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Question answer successfully.",
                            "serverReferenceCode"=>$now
                        ];


                        \App\Api::ResponseLogWrite('Question answer successfully',json_encode($response));
                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Participate Info",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Participate Info',json_encode($response));

                        return \Response::json($response);
                    }

                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Campaign Info",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Campaign Info',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){            

            $response["errors"]= [
                    "statusCode"=> 501,
                    // "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "errorMessage"=> $e->getMessage(),
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }



    /********************************************
    ## kioskAudioQuestionAnswerStore
    *********************************************/

    public function kioskParticipateAddInCampaign(Request $request){

        $now=date('Y-m-d H:i:s');
        $date=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            if( !empty($userinfo) &&  !empty($campaigninfo)){

                $answer_campaign_id=$campaigninfo['campaign_id'];

                $campaign_participate_mobile=$userinfo['participate_mobile'];

                $total_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                $select_campaign = \DB::table('campaign_tbl')->where('id',$answer_campaign_id)->where('campaign_status','1')
                ->orderby('id','desc')->first();


                if(isset($select_campaign)){

                    $select_participate_info = \DB::table('participate_tbl')->where('participate_mobile',$userinfo['participate_mobile'])->first();

                    if(!empty($select_participate_info)){


                        $success = \DB::transaction(function () use($campaign_participate_mobile, $total_question, $answer_campaign_id, $now, $select_campaign, $campaigninfo, $userinfo, $select_participate_info) {

                            $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->first();

                            $all_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();

                            $select_participate = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->first();


                                $campaign_participate_data['participate_campaign_id']=$answer_campaign_id;
                                $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                                $campaign_participate_data['campaign_participate_mobile']=$campaign_participate_mobile;
                                $campaign_participate_data['campaign_participate_occupation']=isset($select_participate->participate_occupation)? $select_participate->participate_occupation : '';
                                $campaign_participate_data['campaign_participate_age']=isset($select_participate->participate_occupation)? $select_participate->participate_age : '';
                                $campaign_participate_data['campaign_participate_district']=isset($select_participate->participate_occupation)? $select_participate->participate_district : '';
                                $campaign_participate_data['campaign_participate_post_code']=isset($select_participate->participate_occupation)? $select_participate->participate_post_code : '';
                                $campaign_participate_data['campaign_participate_zone']=isset($select_participate->participate_occupation)? $select_participate->participate_zone : '';
                                $campaign_participate_data['campaign_participate_address']=isset($select_participate->participate_occupation)? $select_participate->participate_address : '';

                                $campaign_participate_data['campaign_participate_longitude']= isset($campaigninfo['campaign_participate_longitude']) ? $campaigninfo['campaign_participate_longitude'] : '';
                                $campaign_participate_data['campaign_participate_latitude'] = isset( $campaigninfo['campaign_participate_latitude'] ) ? $campaigninfo['campaign_participate_latitude'] : '';
                                $campaign_participate_data['disclose_name']= isset($campaigninfo['disclose_name']) && (($campaigninfo['disclose_name']) == '1') ? 1 : 0;
                                $campaign_participate_data['permission_for_analysis']= isset($campaigninfo['permission_for_analysis']) && (($campaigninfo['permission_for_analysis']) == '1') ? 1 : 0;

                                // $campaign_participate_data['participate_prize_amount']=0;
                                $campaign_participate_data['campaign_participate_status']=1;
                                $campaign_participate_data['updated_at']=$now;


                                $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->first();

                                if(!empty($campaign_participate_info)){

                                    $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                                }else{

                                    $campaign_participate_data['created_at']=$now;
                                    $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                                }

                                if(!$campaign_participate_insertOrUpdate){
                                    $error=1;
                                }


                            if(!isset($error)){

                                \App\System::ApiEventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                                \DB::commit();

                            }else{
                                \DB::rollback();
                                throw new Exception("Error Processing Request", 1);
                            }



                        });


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Participate assign in campaign successfully",
                            "serverReferenceCode"=>$now
                        ];


                        \App\Api::ResponseLogWrite('Participate assign in campaign successfully',json_encode($response));
                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Participate Info",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Participate Info',json_encode($response));

                        return \Response::json($response);
                    }

                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Campaign Info",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Campaign Info',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){            

            $response["errors"]= [
                    "statusCode"=> 501,
                    // "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "errorMessage"=> $e->getMessage(),
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }



    /********************************************
    ## OnlyioskAudioQuestionAnswerStore
    *********************************************/

    public function OnlyioskAudioQuestionAnswerStore(Request $request){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $campaign_id =$request->input('campaign_id');
            $question_id =$request->input('question_id');
            $question_position =$request->input('question_position');
            $participate_mobile =$request->input('participate_mobile');
            $file_name =$request->file('question_answer_audio_value');

            if(!empty($campaign_id) && !empty($question_id) && !empty($question_position) && !empty($participate_mobile)){


                $current_question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id',$question_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();

                $total_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')
                ->orderby('id','desc')->first();


                if(isset($select_campaign) && !empty($select_campaign) && !empty($current_question_info)){

                    $select_participate_info = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();

                    if(!empty($select_participate_info)){

                        $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$participate_mobile)->first();

                        $current_question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$participate_mobile)->first();

                        if(!empty($campaign_participate_info)){


                            $file_name =$request->file('question_answer_audio_value');
                            // $file = $_FILES["question_answer_audio_value"]['tmp_name'];
                            $ext = explode('.',$_FILES['question_answer_audio_value']['name']);
                            $file_ext   = array('mp3','aac');
                            $post_ext   = end($ext);
                            $file_size = $_FILES['question_answer_audio_value']['size'];
                            // list($width, $height, $type, $attr)= getimagesize($file_name);

                            if((! in_array($post_ext, $file_ext)) && ($file_size >= 3145728)){

                                // return null;

                                $response["errors"]= [
                                        "statusCode"=> 403,
                                        "errorMessage"=> "Invalid Audio",
                                        "serverReferenceCode"=> $now
                                    ];

                                \App\Api::ResponseLogWrite('Invalid Audio',json_encode($response));

                                return \Response::json($response);

                            }else{
                                if (!file_exists('audio/question/answer/'))
                                   mkdir('audio/question/answer/', 0777, true);

                                $filename="user_audio_".time().'.mp3';
                                // $fileURL=url('/audio/question/answer/'.$filename);
                                $fileURL='/audio/question/answer/'.$filename;
                                $path =$request->file('question_answer_audio_value')->move(public_path("audio/question/answer/"), $filename);

                                if(isset($current_question_answer_info->question_answer_audio_value) && File::exists($current_question_answer_info->question_answer_audio_value))
                                {
                                    unlink($current_question_answer_info->question_answer_audio_value);
                                }
                            }

                            $success = \DB::transaction(function () use($participate_mobile, $current_question_info, $question_position, $total_question, $campaign_id, $now, $select_campaign, $question_id, $userinfo, $select_participate_info, $campaign_participate_info, $fileURL) {


                                $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('id',$question_id)->where('question_status','1')->orderby('id','desc')->first();

                                $question_answer_data['answer_campaign_id']=$campaign_id;
                                $question_answer_data['answer_question_id']=$question_id;
                                $question_answer_data['answer_participate_mobile']=$participate_mobile;
                                $question_answer_data['question_answer_type']=$select_question->question_type;
                                $question_answer_data['question_answer_title']=$select_question->question_title;
                                $question_answer_data['question_answer_audio_value']=isset($fileURL)? $fileURL : '';
                                $question_answer_data['question_answer_status']=0;
                                $question_answer_data['updated_at']=$now;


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

                                if(($last_question_info->id) == ($current_question_info->id)){

                                    $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$participate_mobile)->update(array( 'complete_participation' => '1'));

                                }


                                if(!$question_answer_insertOrUpdate){
                                    $error=1;
                                }


                                if(!isset($error)){

                                    \App\System::ApiEventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                                    \DB::commit();

                                    
                                }else{
                                    \DB::rollback();
                                    throw new Exception("Error Processing Request", 1);
                                }



                            });


                            $response["success"]= [
                                "statusCode"=> 200,
                                "successMessage"=> "Question answer successfully.",
                                "serverReferenceCode"=>$now
                            ];

                            \App\Api::ResponseLogWrite('Question answer successfully',json_encode($response));
                            return \Response::json($response);

                        }else{

                            $response["errors"]= [
                                    "statusCode"=> 403,
                                    "errorMessage"=> "Invalid Campaign Participate Info",
                                    "serverReferenceCode"=> $now
                                ];

                            \App\Api::ResponseLogWrite('Invalid Campaign Participate Info',json_encode($response));

                            return \Response::json($response);
                        }

                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Participate Info",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Participate Info',json_encode($response));

                        return \Response::json($response);
                    }

                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Campaign Or Question Info",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Campaign Or Question Info',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid Input Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid Input Info',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){            

            $response["errors"]= [
                    "statusCode"=> 501,
                    // "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "errorMessage"=> $e->getMessage(),
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }





    /********************************************
    ## kioskAudioQuestionAnswerStore
    *********************************************/

    public function kioskAudioQuestionAnswerStore(Request $request){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $campaign_id =$request->input('campaign_id');
            $question_id =$request->input('question_id');
            $question_position =$request->input('question_position');
            $participate_mobile =$request->input('participate_mobile');
            $file_name =$request->file('question_answer_audio_value');

            if(!empty($campaign_id) && !empty($question_id) && !empty($question_position) && !empty($participate_mobile) && !empty($request->file('question_answer_audio_value'))){


                $current_question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id',$question_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();

                $total_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')
                ->orderby('id','desc')->first();


                if(isset($select_campaign) && !empty($select_campaign) && !empty($current_question_info)){

                    $select_participate_info = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();

                    if(!empty($select_participate_info)){

                        $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$participate_mobile)->first();

                        $current_question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$participate_mobile)->first();

                        // if(!empty($campaign_participate_info)){


                            $file_name =$request->file('question_answer_audio_value');
                            // $file = $_FILES["question_answer_audio_value"]['tmp_name'];
                            $ext = explode('.',$_FILES['question_answer_audio_value']['name']);
                            $file_ext   = array('mp3','aac');
                            $post_ext   = end($ext);
                            $file_size = $_FILES['question_answer_audio_value']['size'];
                            // list($width, $height, $type, $attr)= getimagesize($file_name);

                            if((! in_array($post_ext, $file_ext)) && ($file_size >= 3145728)){

                                // return null;

                                $response["errors"]= [
                                        "statusCode"=> 403,
                                        "errorMessage"=> "Invalid Audio",
                                        "serverReferenceCode"=> $now
                                    ];

                                \App\Api::ResponseLogWrite('Invalid Audio',json_encode($response));

                                return \Response::json($response);

                            }else{
                                if (!file_exists('audio/question/answer/'))
                                   mkdir('audio/question/answer/', 0777, true);

                                $filename="user_audio_".time().'.mp3';
                                // $fileURL=url('/audio/question/answer/'.$filename);
                                $fileURL='/audio/question/answer/'.$filename;
                                $path =$request->file('question_answer_audio_value')->move(public_path("audio/question/answer/"), $filename);

                                if(isset($current_question_answer_info->question_answer_audio_value) && File::exists($current_question_answer_info->question_answer_audio_value))
                                {
                                    unlink($current_question_answer_info->question_answer_audio_value);
                                }
                            }

                            $success = \DB::transaction(function () use($participate_mobile, $current_question_info, $question_position, $total_question, $campaign_id, $now, $select_campaign, $question_id, $userinfo, $select_participate_info, $campaign_participate_info, $fileURL) {

                                if(!empty($campaign_participate_info)){

                                    $campaign_participate_data['participate_campaign_id']=$campaign_id;
                                    $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                                    $campaign_participate_data['campaign_participate_mobile']=$campaign_participate_mobile;
                                    $campaign_participate_data['campaign_participate_occupation']=isset($select_participate->participate_occupation)? $select_participate->participate_occupation : '';
                                    $campaign_participate_data['campaign_participate_age']=isset($select_participate->participate_occupation)? $select_participate->participate_age : '';
                                    $campaign_participate_data['campaign_participate_district']=isset($select_participate->participate_occupation)? $select_participate->participate_district : '';
                                    $campaign_participate_data['campaign_participate_post_code']=isset($select_participate->participate_occupation)? $select_participate->participate_post_code : '';
                                    $campaign_participate_data['campaign_participate_zone']=isset($select_participate->participate_occupation)? $select_participate->participate_zone : '';
                                    $campaign_participate_data['campaign_participate_address']=isset($select_participate->participate_occupation)? $select_participate->participate_address : '';

                                    $campaign_participate_data['campaign_participate_longitude']= isset($campaigninfo['campaign_participate_longitude']) ? $campaigninfo['campaign_participate_longitude'] : '';
                                    $campaign_participate_data['campaign_participate_latitude'] = isset( $campaigninfo['campaign_participate_latitude'] ) ? $campaigninfo['campaign_participate_latitude'] : '';
                                    $campaign_participate_data['disclose_name']= isset($campaigninfo['disclose_name']) && (($campaigninfo['disclose_name']) == '1') ? 1 : 0;
                                    $campaign_participate_data['permission_for_analysis']= isset($campaigninfo['permission_for_analysis']) && (($campaigninfo['permission_for_analysis']) == '1') ? 1 : 0;

                                    // $campaign_participate_data['participate_prize_amount']=0;
                                    $campaign_participate_data['campaign_participate_status']=1;
                                    $campaign_participate_data['updated_at']=$now;


                                    $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->first();

                                    if(!empty($campaign_participate_info)){

                                        $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                                    }else{

                                        $campaign_participate_data['created_at']=$now;
                                        $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                                    }

                                    if(!$campaign_participate_insertOrUpdate){
                                        $error=1;
                                    }else{
                                        \App\System::ApiEventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                                    }
                                }

                                #question answer
                                $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('id',$question_id)->where('question_status','1')->orderby('id','desc')->first();

                                $question_answer_data['answer_campaign_id']=$campaign_id;
                                $question_answer_data['answer_question_id']=$question_id;
                                $question_answer_data['answer_participate_mobile']=$participate_mobile;
                                $question_answer_data['question_answer_type']=$select_question->question_type;
                                $question_answer_data['question_answer_title']=$select_question->question_title;
                                $question_answer_data['question_answer_audio_value']=isset($fileURL)? $fileURL : '';
                                $question_answer_data['question_answer_status']=0;
                                $question_answer_data['updated_at']=$now;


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

                                if(($last_question_info->id) == ($current_question_info->id)){

                                    $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$participate_mobile)->update(array( 'complete_participation' => '1'));

                                }


                                if(!$question_answer_insertOrUpdate){
                                    $error=1;
                                }


                                if(!isset($error)){

                                    \App\System::ApiEventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                                    \DB::commit();

                                    
                                }else{
                                    \DB::rollback();
                                    throw new Exception("Error Processing Request", 1);
                                }



                            });


                            $response["success"]= [
                                "statusCode"=> 200,
                                "successMessage"=> "Question answer successfully.",
                                "serverReferenceCode"=>$now
                            ];

                            \App\Api::ResponseLogWrite('Question answer successfully',json_encode($response));
                            return \Response::json($response);

                        /*}else{

                            $response["errors"]= [
                                    "statusCode"=> 403,
                                    "errorMessage"=> "Invalid Campaign Participate Info",
                                    "serverReferenceCode"=> $now
                                ];

                            \App\Api::ResponseLogWrite('Invalid Campaign Participate Info',json_encode($response));

                            return \Response::json($response);
                        }*/

                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Participate Info",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Participate Info',json_encode($response));

                        return \Response::json($response);
                    }

                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Campaign Or Question Info",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Campaign Or Question Info',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid Input Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid Input Info',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){            

            $response["errors"]= [
                    "statusCode"=> 501,
                    // "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "errorMessage"=> $e->getMessage(),
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }




    /********************************************
    ## anonymousKioskAudioQuestionAnswerStore
    *********************************************/

    public function anonymousKioskAudioQuestionAnswerStore(Request $request){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $campaign_id =$request->input('campaign_id');
            $question_id =$request->input('question_id');
            $question_position =$request->input('question_position');
            $campaign_participate_anonymous =$request->input('campaign_participate_anonymous');
            $file_name =$request->file('question_answer_audio_value');

            if(!empty($campaign_id) && !empty($question_id) && !empty($question_position) && !empty($campaign_participate_anonymous) && !empty($request->file('question_answer_audio_value'))){


                $current_question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id',$question_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();

                $total_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')
                ->orderby('id','desc')->first();


                if(isset($select_campaign) && !empty($select_campaign) && !empty($current_question_info)){


                    $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_anonymous',$campaign_participate_anonymous)->first();

                    $current_question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_anonymous',$campaign_participate_anonymous)->first();


                    $file_name =$request->file('question_answer_audio_value');
                    // $file = $_FILES["question_answer_audio_value"]['tmp_name'];
                    $ext = explode('.',$_FILES['question_answer_audio_value']['name']);
                    $file_ext   = array('mp3','aac');
                    $post_ext   = end($ext);
                    $file_size = $_FILES['question_answer_audio_value']['size'];

                    if((! in_array($post_ext, $file_ext)) && ($file_size >= 3145728)){

                        // return null;

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Audio",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Audio',json_encode($response));

                        return \Response::json($response);

                    }else{
                        if (!file_exists('audio/question/answer/'))
                           mkdir('audio/question/answer/', 0777, true);

                        $filename="user_audio_".time().'.mp3';
                        // $fileURL=url('/audio/question/answer/'.$filename);
                        $fileURL='/audio/question/answer/'.$filename;
                        $path =$request->file('question_answer_audio_value')->move(public_path("audio/question/answer/"), $filename);

                        if(isset($current_question_answer_info->question_answer_audio_value) && File::exists($current_question_answer_info->question_answer_audio_value))
                        {
                            unlink($current_question_answer_info->question_answer_audio_value);
                        }
                    }

                    $success = \DB::transaction(function () use($campaign_participate_anonymous, $current_question_info, $question_position, $total_question, $campaign_id, $now, $select_campaign, $question_id, $userinfo, $campaign_participate_info, $fileURL) {

                        if(!empty($campaign_participate_info)){

                            $campaign_participate_data['participate_campaign_id']=$campaign_id;
                            $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                            $campaign_participate_data['campaign_participate_anonymous']=$campaign_participate_anonymous;
                           
                            $campaign_participate_data['permission_for_analysis']=1;
                            $campaign_participate_data['campaign_participate_status']=1;
                            $campaign_participate_data['updated_at']=$now;


                            $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_anonymous',$campaign_participate_anonymous)->first();

                            if(!empty($campaign_participate_info)){

                                $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                            }else{

                                $campaign_participate_data['created_at']=$now;
                                $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                            }

                            if(!$campaign_participate_insertOrUpdate){
                                $error=1;
                            }else{
                                \App\System::ApiEventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                            }
                        }

                        #question answer
                        $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('id',$question_id)->where('question_status','1')->orderby('id','desc')->first();

                        $question_answer_data['answer_campaign_id']=$campaign_id;
                        $question_answer_data['answer_question_id']=$question_id;
                        $question_answer_data['answer_participate_anonymous']=$campaign_participate_anonymous; #new
                        $question_answer_data['question_answer_type']=$select_question->question_type;
                        $question_answer_data['question_answer_title']=$select_question->question_title;
                        $question_answer_data['question_answer_audio_value']=isset($fileURL)? $fileURL : '';
                        $question_answer_data['question_answer_status']=0;
                        $question_answer_data['updated_at']=$now;


                        $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_anonymous',$campaign_participate_anonymous)->first();

                        if(!empty($question_answer_info)){

                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                        }else{


                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                        }

                        $last_question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->orderby('question_position','desc')->first();

                        if(($last_question_info->id) == ($current_question_info->id)){

                            $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_anonymous',$campaign_participate_anonymous)->update(array( 'complete_participation' => '1'));

                        }


                        if(!$question_answer_insertOrUpdate){
                            $error=1;
                        }


                        if(!isset($error)){

                            \App\System::ApiEventLogWrite('insert,question_answer_tbl',json_encode($question_answer_data));
                            \DB::commit();

                            
                        }else{
                            \DB::rollback();
                            throw new Exception("Error Processing Request", 1);
                        }



                    });


                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Question answer successfully.",
                        "serverReferenceCode"=>$now
                    ];

                    \App\Api::ResponseLogWrite('Question answer successfully',json_encode($response));
                    return \Response::json($response);


                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Campaign Or Question Info",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Campaign Or Question Info',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid Input Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid Input Info',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){            

            $response["errors"]= [
                    "statusCode"=> 501,
                    "errorMessage"=> $e->getMessage(),
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }


    public function test(){
        echo "success";
    }



}
