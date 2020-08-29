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
                    // ->where('campaign_tbl.campaign_requester_mobile',$requester_mobile)
                    ->where('campaign_tbl.campaign_requester_id',$requester_info->id)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.campaign_category','campaign_tbl.campaign_title','campaign_tbl.campaign_name','campaign_tbl.campaign_requester_name','campaign_tbl.campaign_requester_mobile','campaign_tbl.id AS campaign_id','campaign_tbl.campaign_start_date','campaign_tbl.campaign_end_date','campaign_tbl.campaign_image','campaign_tbl.campaign_description','campaign_tbl.campaign_target_user','campaign_tbl.campaign_for','campaign_tbl.campaign_status','campaign_tbl.campaign_is_in_general','campaign_tbl.is_disclose','category_tbl.id','category_tbl.category_name')
                    ->orderBy('id','DESC')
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


}
