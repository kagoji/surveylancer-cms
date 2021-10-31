<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\System;
use App\Admin;
use Exception;
use App\Question;
use File;
use DB;
use Image;
use Cache;
use Illuminate\Support\Facades\Config;

class ApiControllerV2 extends Controller
{

	public function __construct(){

        $this->page_title = \Request::route()->getName();
        \App\System::AccessLogWrite();
    }


    /********************************************
    ## GetAccessToken
     *********************************************/
    public function GetAccessToken(Request $request){

        $now=date('Y-m-d H:i:s');

        try{


            $accessinfo = \Request::input('accessinfo');

            $imei_no= isset($accessinfo['imei_no']) ? \App\Api::IMEIChecker($accessinfo['imei_no']):'';
            $app_key= isset($accessinfo['user_app_key']) ? \App\Api::AppKeyChecker($accessinfo['user_app_key']):'';
            $user_mobile= isset($accessinfo['user_mobile']) ? \App\Api::AppKeyChecker($accessinfo['user_mobile']):'';
            $email= isset($accessinfo['email']) ? \App\Api::AppKeyChecker($accessinfo['email']):'';



            $app_key = $request->input('user_app_key');
            $imei_no = $request->input('imei_no');

            /*if(empty($app_key))
                throw new \Exception("User APP Key is Required.");

            if(empty($imei_no))
                throw new \Exception("Imei no Key is Required.");*/




                if(!empty($request->input('user_mobile'))){

                    $user_mobile = substr($request->input('user_mobile'), -11);

                    $mobile_num_count=strlen($user_mobile);
                }

                if(!empty($app_key) && !empty($imei_no)){


                    $data['login_status'] = 0;
                    $data['status'] = 'active';


                    $current_user =\DB::table('users')->where('user_imei_info', $imei_no)->first();

                    if(empty($current_user)){


                        $data['name'] = 'Unknown';
                        $data['name_slug'] = 'unknown';
                        $data['user_type'] = 'app';
                        $data['user_role'] = 'app';
                        $data['user_app_key'] = $app_key;
                        $data['user_imei_info'] = $imei_no;
                        $data['user_profile_image'] = '';
                        $data['email'] = $email;
                        $data['password']=\Hash::make('1234');
                        $data['plain_password']='1234';
                        $data['user_mobile'] = $user_mobile;

                        $user_info =\DB::table('users')->insert($data);


                        if($user_info)

                            $success_message ="Registration Successfully Completed";

                        else $success_message ="Already Registered";

                        #ForToken
                        $response["iTunes"]= 1;
                        $data['password']='1234';

                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> $success_message,
                            "serverReferenceCode"=>$now
                        ];

                    }else{

                        // $update_data['user_mobile'] = $user_mobile;
                        $update_data['user_app_key'] = !empty($request->input('user_app_key'))?$request->input('user_app_key'): $current_user->user_app_key;
                        $update_data['user_imei_info'] = !empty($request->input('user_imei_info'))?$request->input('user_imei_info'): $current_user->user_app_key;

                        if(!empty($request->input('user_mobile')))
                            $update_data['user_mobile']=$user_mobile;

                        $update_data['user_profile_image'] = '';

                        $user_info =\DB::table('users')->where('user_imei_info', $imei_no)->update($update_data);


                        $response["iTunes"]= 1;
                        $data['user_mobile'] = $user_mobile;
                        // $data['user_imei_info'] = $current_user->user_imei_info;
                        $data['password']=$current_user->plain_password;
                        $response["success"]= [
                                "statusCode"=> 200,
                                "successMessage"=> "Already Register User",
                                "serverReferenceCode"=> $now
                            ];

                    }



                    if(!$token = \JWTAuth::attempt($data))
                    // if(!$token = auth('api')->attempt($data))
                        throw new \Exception("Something Wrong In Token");


                    $response["token"]= $token;

                    \App\System::APILogWrite(\Request::all(),$response);
                    return \Response::json($response);

                }else{

                    $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> 'App key and imei no required.',
                        "serverReferenceCode"=>$now
                    ];

                    \App\System::APILogWrite(\Request::all(),$response);
                    return \Response::json($response);

                }


        }catch(\Exception $e){
            $response["errors"]= [
                "statusCode"=> 501,
                "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                // "errorMessage"=> $e->getMessage(),
                "serverReferenceCode"=> $now,
            ];

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\System::APILogWrite(\Request::all(),$response);
            return \Response::json($response);
        }
    }



    /********************************************
    ## GetMSISDN
     *********************************************/

    public function GetMSISDN(){

        if(isset($_SERVER['USER_IDENTITY_FORWARD_MSISDN']))
        {
            $mobile_number = trim($_SERVER['HTTP_X_UP_CALLING_LINE_ID']);
        }
        else if(isset($_SERVER['HTTP_MSISDN']))
        {
            $mobile_number = trim($_SERVER['HTTP_MSISDN']);
        }
        else if(isset($_SERVER['HTTP_X_FH_MSISDN']))
        {
            $mobile_number = trim($_SERVER['HTTP_X_FH_MSISDN']);
        }
        else if(isset($_SERVER['HTTP_X_HTS_CLID']))
        {
            $mobile_number = trim($_SERVER['HTTP_X_HTS_CLID']);
        }
        else if(isset($_SERVER['HTTP_X_UP_CALLING_LINE_ID']))
        {
            $mobile_number = trim($_SERVER['HTTP_X_UP_CALLING_LINE_ID']);
        }
        else if(isset($_SERVER['HTTP-ALL-RAW']))
        {
            $mobile_number = trim($_SERVER['HTTP-ALL-RAW']);
        }
        else if(isset($_SERVER['HTTP-HOST']))
        {
            $mobile_number = trim($_SERVER['HTTP-HOST']);
        }
        else if(isset($_SERVER['x-msisdn']))
        {
            $mobile_number = trim($_SERVER['x-msisdn']);
        }
        else if(isset($_SERVER['HTTP-x-msisdn']))
        {
            $mobile_number = trim($_SERVER['HTTP-x-msisdn']);
        }
        else if(isset($_SERVER['x-h3g-msisdn']))
        {
            $mobile_number = trim($_SERVER['x-h3g-msisdn']);
        }
        else if(isset($_SERVER['HTTP-x-h3g-msisdn']))
        {
            $mobile_number = trim($_SERVER['HTTP-x-h3g-msisdn']);
        }
        else if(isset($_SERVER['HTTP-X-MSISDN-Alias']))
        {
            $mobile_number = trim($_SERVER['HTTP-X-MSISDN-Alias']);
        }
        else if(isset($_SERVER['X-MSISDN-Alias']))
        {
            $mobile_number = trim($_SERVER['X-MSISDN-Alias']);
        }
        else if(isset($_SERVER['HTTP-x-h3g-msisdn']))
        {
            $mobile_number = trim($_SERVER['HTTP-x-h3g-msisdn']);
        }
        else if(isset($_SERVER['HTTP-msisdn']))
        {
            $mobile_number = trim($_SERVER['HTTP-msisdn']);
        }
        else if(isset($_SERVER['msisdn']))
        {
            $mobile_number = trim($_SERVER['msisdn']);
        }
        else if(isset($_SERVER['MSISDN']))
        {
            $mobile_number = trim($_SERVER['MSISDN']);
        }
        else if(isset($_SERVER['X-WAP-PROFILE']))
        {
            $mobile_number = trim($_SERVER['X-WAP-PROFILE']);
        }

        else if(isset($_SERVER['X-UP-CALLING-LINE-ID ']))
        {
            $mobile_number = trim($_SERVER['X-UP-CALLING-LINE-ID ']);
        }
        else if(isset($_SERVER['X-H3G-MSISDN']))
        {
            $mobile_number = trim($_SERVER['X-H3G-MSISDN']);
        }
        else if(isset($_SERVER['X-FH-MSISDN ']))
        {
            $mobile_number = trim($_SERVER['X-FH-MSISDN ']);
        }
        else if(isset($_SERVER['X-MSP-MSISDN']))
        {
            $mobile_number = trim($_SERVER['X-MSP-MSISDN']);
        }
        else if(isset($_SERVER['X-INTERNET-MSISDN']))
        {
            $mobile_number = trim($_SERVER['X-INTERNET-MSISDN']);
        }
        else if(isset($_SERVER['X_MSISDN']))
        {
            $mobile_number = trim($_SERVER['X_MSISDN']);
        }
        else if(isset($_SERVER['HTTP_X_MSISDN']))
        {
            $mobile_number = trim($_SERVER['HTTP_X_MSISDN']);
        }

        if (isset($mobile_number)) {

            // $response =\App\Subscription::MnpIPBlockCheck($mobile_number);
            $response = ['msisdn'=>$mobile_number,'operator'=>'Unknown'];
            \App\System::APILogWrite(\Request::all(),$response);
            return \Response::json($response);

        } else {
            return response()->json(['msisdn'=>'NO_MSISDN','operator'=>'Unknown']);
            // $response = ['msisdn'=>'NO_MSISDN','operator'=>'Unknown'];
        }

        /*\App\System::APILogWrite(\Request::all(),$response);
        return \Response::json($response);*/

    }




    /********************************************
    ## otpSend
    *********************************************/
    public function otpSend(){

        try{
            $now=date('Y-m-d H:i:s');
            $today=date('Y-m-d');
            $expired_time = date("Y-m-d H:i:s",strtotime(date("Y-m-d H:i:s")." +5 minutes"));

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['access_token']) ? trim($accessinfo['access_token']):'';

            // if(!empty($accessinfo) && !empty($userinfo)){
            if(!empty($userinfo)){

                $user_mobile = $userinfo['user_mobile'];

                if(is_numeric($user_mobile) && strlen($user_mobile)==11){
                    $client_otp_info =\DB::table('otp_tbl')->where('msisdn', $user_mobile)->where('send_date', $today)->count();

                    if($client_otp_info <= 10){

                        $client_otp=mt_rand(1000, 9999);
                        // $message= 'Your verification code is '.$client_otp.', Please submit this code for verify your mobile number.';
                        $message= 'Surveylancer verification code is '.$client_otp;

                        // $otp_send=\App\OTP::SendSMSForRegistration($user_mobile,$client_otp);
                        $otp_send=\App\OTP::SendSMS($user_mobile,$message);

                        $verify_status = ($otp_send)? 1: 0;
                        $client_otp_data_info=array(
                            'msisdn' =>$user_mobile,
                            'operator' => '',
                            'otp_for' => 'registration',
                            'secret_key' =>$client_otp,
                            'send_date' =>date('Y-m-d'),
                            'send_time' =>$now,
                            'expired_time' =>$expired_time,
                            'verify_status' =>$verify_status,
                            'otp_status' =>'1',
                            'created_at' => $now,
                            'updated_at' => $now,
                            );


                        $client_otp_send =\DB::table('otp_tbl')->insert($client_otp_data_info);


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Code Send Successfully, Now submit confirmation code for varify your mobile number ".$otp_send,
                            "serverReferenceCode"=>$now
                        ];

                        \App\Api::ResponseLogWrite('insert,otp_tbl',json_encode($response));


                        return \Response::json($response);

                    }else{

                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Today limit is over, try tomorrow.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Today limit is over, try tomorrow.',json_encode($response));

                        return \Response::json($response);
                    }


                }else{

                    $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid Mobile No",
                        "serverReferenceCode"=> $now
                    ];

                    \App\Api::ResponseLogWrite('Invalid Mobile No',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "IMEI Number or Access Token is invalid",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('IMEI Number or Access Token is invalid',json_encode($response));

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
    ## otpVerify
    *********************************************/
    public function otpVerify(){

        try{
            $now=date('Y-m-d H:i:s');
            $today=date('Y-m-d');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['access_token']) ? trim($accessinfo['access_token']):'';

            // if(!empty($accessinfo) && !empty($userinfo)){
            if(!empty($userinfo)){

                $user_mobile = $userinfo['user_mobile'];
                $otp = $userinfo['otp'];

                if(!empty($otp) && is_numeric($user_mobile) && strlen($user_mobile)==11){

                    $client_otp_info =\DB::table('otp_tbl')->where('msisdn', $user_mobile)
                    ->where('expired_time', '>=', $now)
                    ->orderBy('id','desc')
                    ->first();

                    if(isset($client_otp_info) && !empty($client_otp_info) && ($client_otp_info->secret_key == $otp)){

                    // $response["client_otp_info"]= $client_otp_info;

                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Mobile number verify successfully",
                            "serverReferenceCode"=>$now
                        ];

                        // \App\Api::ResponseLogWrite('Mobile number verify successfully',json_encode($response));

                        return \Response::json($response);

                    }else{

                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid OTP",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Invalid OTP',json_encode($response));

                        return \Response::json($response);
                    }

                }else{

                    $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid Mobile No Or OTP",
                        "serverReferenceCode"=> $now
                    ];

                    \App\Api::ResponseLogWrite('Invalid Mobile No',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "IMEI Number or Access Token is invalid",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('IMEI Number or Access Token is invalid',json_encode($response));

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
    ## participateRegistration
    *********************************************/

    public function participateRegistration(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');



            if( !empty($userinfo)){

                $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

                $participate_mobile=$userinfo['participate_mobile'];

                if(!empty($participate_mobile) && is_numeric($participate_mobile) && strlen($participate_mobile)==11){


                    $existing_participate_info=\DB::table('participate_tbl')->where('participate_mobile', $participate_mobile)->first();

                    if(empty($existing_participate_info)){


                        $success = \DB::transaction(function () use($userinfo, $participate_mobile, $accessinfo, $now, $imei_no, $existing_participate_info) {


                            $participate_profile_image='';
                            $image_type='participate';

                            $participate_name=isset($userinfo['participate_name'])? $userinfo['participate_name'] : 'Unknown';
                            $participate_email=$userinfo['participate_email'];
                            $slug=explode(' ', strtolower($participate_name));
                            $participate_name_slug=implode('-', $slug);
                            $password=isset($userinfo['password'])? $userinfo['password'] : '123456';

                            // $participate_info=\DB::table('participate_tbl')->where('participate_mobile',$userinfo['participate_mobile'])->first();
                            $participate_info=$existing_participate_info;

                            if(!empty($participate_info)){

                                $participate_profile_image= isset($participate_info->participate_profile_image)?$participate_info->participate_profile_image : '';
                            }
                            else{
                                $participate_profile_image='';
                            }

                            $join_points = \App\ParticipateJoinPoint::getCurrentPoint();
                            $participate_registration_confirm=array(
                                'participate_name' => $participate_name,
                                'participate_name_slug' => $participate_name_slug,
                                'participate_email' => $userinfo['participate_email'],
                                'participate_mobile' =>$userinfo['participate_mobile'],
                                'participate_status' => 1,
                                'participate_age' => $userinfo['participate_age'],
                                'participate_join_date' =>$userinfo['participate_join_date'],
                                'participate_district' => $userinfo['participate_district'],
                                'participate_post_code' => $userinfo['participate_post_code'],
                                'participate_address' =>$userinfo['participate_address'],
                                'participate_nid' => $userinfo['participate_nid'],
                                'participate_gender' => $userinfo['participate_gender'],
                                'participate_religion' => $userinfo['participate_religion'],
                                'participate_occupation' => $userinfo['participate_occupation'],
                                'participate_zone' => $userinfo['participate_zone'],
                                'agreed_user' =>'0',
                                'participate_profile_image' => $participate_profile_image,
                                'participate_total_earn_points' => $join_points,
                                'created_at' => $now,
                                'updated_at' => $now,
                            );



                            $participate_registration_update=array(
                                'participate_name' => $participate_name,
                                'participate_name_slug' => $participate_name_slug,
                                'participate_email' => $userinfo['participate_email'],
                                'participate_mobile' =>$userinfo['participate_mobile'],
                                'participate_age' => $userinfo['participate_age'],
                                'participate_join_date' =>$userinfo['participate_join_date'],
                                'participate_district' => $userinfo['participate_district'],
                                'participate_post_code' => $userinfo['participate_post_code'],
                                'participate_address' =>$userinfo['participate_address'],
                                'participate_nid' => $userinfo['participate_nid'],
                                'participate_gender' => $userinfo['participate_gender'],
                                'participate_religion' => $userinfo['participate_religion'],
                                'participate_occupation' => $userinfo['participate_occupation'],
                                'participate_zone' => $userinfo['participate_zone'],
                                'participate_profile_image' => $participate_profile_image,
                                'updated_at' => $now,
                            );


                            if(empty($participate_info)){

                                $participate_registration_info=\DB::table('participate_tbl')->insertGetId($participate_registration_confirm);
                                \App\System::ApiEventLogWrite('insert,participate_tbl',json_encode($participate_registration_confirm));


                            }else{

                                $participate_registration_info=\DB::table('participate_tbl')->where('participate_mobile',$userinfo['participate_mobile'])->update($participate_registration_confirm);
                                \App\System::ApiEventLogWrite('update,participate_tbl',json_encode($participate_registration_confirm));


                            }


                            $login_data['name']=ucwords($participate_name);
                            $login_data['name_slug']=$participate_name_slug;
                            $login_data['user_type']='app';
                            $login_data['user_role']='participate';
                            $login_data['user_imei_info']=$imei_no;
                            $login_data['email']=$userinfo['participate_email'];
                            $login_data['user_mobile']=$participate_mobile;
                            // $login_data['user_mobile']=$userinfo['participate_mobile'];
                            // $login_data['user_profile_image']=$participate_profile_image;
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
                            $login_update_data['user_imei_info']=$imei_no;
                            // $login_update_data['email']=$userinfo['participate_email'];
                            // $login_update_data['user_mobile']=$userinfo['participate_mobile'];
                            // $login_update_data['user_profile_image']=$participate_profile_image;
                            $login_update_data['updated_at']=$now;


                            // $login_data_info=\App\User::where('user_imei_info',$imei_no)->first();
                            $login_data_mobile_info=\App\User::where('user_mobile',$participate_mobile)->first();

                            if(!empty($login_data_mobile_info)){
                                $login_data_insert=\App\User::where('user_mobile',$participate_mobile)->update($login_update_data);
                            /*}else if(!empty($login_data_info)){
                                $login_data_insert=\App\User::where('user_imei_info',$imei_no)->update($login_data);*/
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
                            "successMessage"=> "Registration Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $response["participateinfo"] =\DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();

                        \App\Api::ResponseLogWrite('Registration Successfully',json_encode($response));
                        return \Response::json($response);



                    }else{

                        $response["success"]= [
                                "statusCode"=> 200,
                                "successMessage"=> "Participate already registerd.",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Participate already registerd.',json_encode($response));

                        return \Response::json($response);
                    }



                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Mobile Number.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Mobile Number.',json_encode($response));

                    return \Response::json($response);
                }


            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "IMEI Number or Access Token is invalid",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('IMEI Number or Access Token is invalid',json_encode($response));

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
    ## surveyLogin
    *********************************************/
    public function surveyLogin(){

        $now=date('Y-m-d H:i:s');
        try{

            $accessinfo = \Request::input('accessinfo');
            $logininfo = \Request::input('userinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            if( !empty($logininfo)){

                    $user_mobile = $logininfo['user_mobile'];
                    $password = $logininfo['password'];
                    // $user_role = $logininfo['user_role'];

                    $current_user_info=\DB::table('users')
                        ->where('user_mobile',$user_mobile)
                        // ->where('user_role', $user_role)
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
                            // ->where('user_role', $user_role)
                            ->select('users.id','users.name', 'users.email',  'users.user_mobile', 'users.district', 'users.nid', 'users.user_role', 'users.surveyer_id', 'users.requester_id')
                            ->where('status','active')
                            ->first();


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Successfully Logged In.",
                            "serverReferenceCode"=>$now
                        ];

                        $response["logininfo"]= $update_user_info;

                        $requestlog_update_data=[
                            "request_response"=>json_encode($response),
                            "updated_at"=>$now,
                        ];


                        \App\Api::ResponseLogWrite('Successfully Logged In.',json_encode($response));

                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Incorrect password. Please try again.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Incorrect password. Please try again.',json_encode($response));

                        return \Response::json($response);
                    }

                }else{
                    $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid user or blocked user.",
                        "serverReferenceCode"=> $now
                    ];

                    \App\Api::ResponseLogWrite('Invalid user or blocked user.',json_encode($response));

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
    ## participateProfileUpdate
    *********************************************/

    public function participateProfileUpdate(){
        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');


            if( !empty($userinfo)){

                $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

                $participate_mobile=$userinfo['participate_mobile'];

                $user_data_info=\App\User::where('user_mobile',$participate_mobile)->first();

                $participate_info=\DB::table('participate_tbl')->where('participate_mobile',$userinfo['participate_mobile'])->first();

                if(!empty($user_data_info) && !empty($participate_info)){

                        // $participate_registration_update['participate_mobile']=$userinfo['participate_mobile'];

                        $point1=10;
                        $point2=0;
                        $point3=0;
                        $point4=0;
                        $point5=0;
                        $point6=0;
                        $point7=0;
                        $point8=0;
                        $point9=0;
                        $point10=0;
                        $point11=0;

                        if(!empty($userinfo['participate_name'])){

                            $participate_name=$userinfo['participate_name'];
                            $slug=explode(' ', strtolower($userinfo['participate_name']));
                            $participate_name_slug=implode('-', $slug);

                            $participate_registration_update['participate_name']=$userinfo['participate_name'];
                            $participate_registration_update['participate_name_slug']=$participate_name_slug;

                            $login_data['name']=ucwords($userinfo['participate_name']);
                            $login_data['name_slug']=$participate_name_slug;
                            $point2=10;
                        }
                        if(!empty($userinfo['participate_email'])){
                            $participate_registration_update['participate_email']=$userinfo['participate_email'];
                            $login_data['email']=$userinfo['participate_email'];
                            $point3=10;
                        }
                        if(!empty($userinfo['participate_district'])){
                            $participate_registration_update['participate_district']=$userinfo['participate_district'];
                            $point4=10;
                        }
                        if(!empty($userinfo['participate_post_code'])){
                            $participate_registration_update['participate_post_code']=$userinfo['participate_post_code'];
                            // $point5=5;
                            $point5=10;
                        }
                        if(!empty($userinfo['participate_address'])){
                            $participate_registration_update['participate_address']=$userinfo['participate_address'];
                            $point6=10;
                        }
                        if(!empty($userinfo['participate_nid'])){
                            $participate_registration_update['participate_nid']=$userinfo['participate_nid'];
                            // $point7=5;
                            $point7=0;
                        }
                        if(!empty($userinfo['participate_gender'])){
                            $participate_registration_update['participate_gender']=$userinfo['participate_gender'];
                            $point8=10;
                        }
                        if(!empty($userinfo['participate_religion'])){
                            $participate_registration_update['participate_religion']=$userinfo['participate_religion'];
                            $point9=10;
                        }
                        if(!empty($userinfo['participate_occupation'])){
                            $participate_registration_update['participate_occupation']=$userinfo['participate_occupation'];
                        }
                        if(!empty($userinfo['participate_zone'])){
                            $participate_registration_update['participate_zone']=$userinfo['participate_zone'];
                            $point10=10;
                        }
                        if(!empty($userinfo['participate_date_of_birth'])){

                            $participate_date_of_birth = (isset($userinfo['participate_date_of_birth']) && !empty($userinfo['participate_date_of_birth']))?  date("Y-m-d", strtotime($userinfo['participate_date_of_birth'])) : NULL;
                            if(!empty($participate_date_of_birth)){
                                $participate_age = \App\Common::ageCalculate($participate_date_of_birth);
                            }else{
                                $participate_age = isset($userinfo['participate_age'])? $userinfo['participate_age'] : '';
                            }

                            $participate_registration_update['participate_date_of_birth']=$userinfo['participate_date_of_birth'];
                            if(!empty($participate_age)){
                                $participate_registration_update['participate_age']=$participate_age;
                                $point11=10;
                            }
                        }
                        if(!empty($userinfo['participate_school'])){
                            $participate_registration_update['participate_school']=$userinfo['participate_school'];
                        }
                        if(!empty($userinfo['participate_collage'])){
                            $participate_registration_update['participate_collage']=$userinfo['participate_collage'];
                        }
                        if(!empty($userinfo['participate_university'])){
                            $participate_registration_update['participate_university']=$userinfo['participate_university'];
                        }
                        if(!empty($userinfo['participate_company'])){
                            $participate_registration_update['participate_company']=$userinfo['participate_company'];
                        }
                        if(!empty($userinfo['participate_designation'])){
                            $participate_registration_update['participate_designation']=$userinfo['participate_designation'];
                        }
                        if(!empty($userinfo['participate_family_member'])){
                            $participate_registration_update['participate_family_member']=$userinfo['participate_family_member'];
                        }
                        if(!empty($userinfo['participate_family_details'])){
                            $participate_registration_update['participate_family_details']=$userinfo['participate_family_details'];
                        }

                        $participate_registration_update['updated_at']=$now;

                        $totalPoint=$point1+$point2+$point3+$point4+$point5+$point6+$point7+$point8+$point9+$point10+$point11;
                        $profile_complete_point_info= \App\ProfileComplete::getCurrentPoint();

                        /*$participate_info=\DB::table('participate_tbl')->where('participate_mobile',$userinfo['participate_mobile'])->first();
                        $image_type='participate';
                        $participate_profile_image= isset($participate_info->participate_profile_image)?$participate_info->participate_profile_image : '';*/

                        /*$participate_registration_update=array(
                            'participate_registration_update' => $userinfo['participate_name'],
                            'participate_name_slug' => $participate_name_slug,
                            'participate_email' => $userinfo['participate_email'],
                            'participate_mobile' =>$userinfo['participate_mobile'],
                            'participate_district' => $userinfo['participate_district'],
                            'participate_post_code' => $userinfo['participate_post_code'],
                            'participate_address' =>$userinfo['participate_address'],
                            'participate_nid' => $userinfo['participate_nid'],
                            'participate_gender' => $userinfo['participate_gender'],
                            'participate_religion' => $userinfo['participate_religion'],
                            'participate_occupation' => $userinfo['participate_occupation'],
                            'participate_zone' => $userinfo['participate_zone'],
                            'participate_profile_image' => $participate_profile_image,
                            'participate_date_of_birth' => $participate_date_of_birth,
                            'participate_age' => $participate_age,
                            'participate_school' => $userinfo['participate_school'],
                            'participate_collage' => $userinfo['participate_collage'],
                            'participate_university' => $userinfo['participate_university'],
                            'participate_company' => $userinfo['participate_company'],
                            'participate_designation' => $userinfo['participate_designation'],
                            'participate_family_member' => $userinfo['participate_family_member'],
                            'participate_family_details' => $userinfo['participate_family_details'],
                            'updated_at' => $now,
                        );*/

                        if(isset($user_data_info->profile_complete_status) && ($user_data_info->profile_complete_status != '1')){

                            $login_data['profile_complete_percent']=$totalPoint;
                            if($totalPoint == 100){
                                $participate_registration_update['participate_total_earn_points']=($participate_info->participate_total_earn_points)+($profile_complete_point_info);
                                $login_data['profile_complete_status']=1;
                            }

                        }

                        $participate_registration_info=\DB::table('participate_tbl')->where('participate_mobile',$userinfo['participate_mobile'])->update($participate_registration_update);

                        #18-10-2020 start
                        $login_data['password']=isset($userinfo['password'])? bcrypt($userinfo['password']) : $user_data_info->password;
                        $login_data['plain_password']=isset($userinfo['plain_password'])? $userinfo['plain_password'] : $user_data_info->plain_password;
                        #18-10-2020 end

                        $login_data['updated_at']=$now;

                        $login_data_insert=\App\User::where('user_mobile',$participate_mobile)->update($login_data);


                        \App\System::ApiEventLogWrite('update, participate_tbl',json_encode($participate_registration_update));
                         \App\System::ApiEventLogWrite('update, users',json_encode($login_data));


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Profile Update Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $response["participateinfo"] =\DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();

                        \App\Api::ResponseLogWrite('Profile Update Successfully',json_encode($response));
                        return \Response::json($response);


                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid User.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid User.',json_encode($response));

                    return \Response::json($response);
                }


            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "IMEI Number or Access Token is invalid",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('IMEI Number or Access Token is invalid',json_encode($response));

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
    ## getParticipateInfo
    *********************************************/

    public function getParticipateInfo(){


        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($userinfo)){

                $participate_mobile=$userinfo['participate_mobile'];

                $get_participate_info = Cache::remember('participate_info_details_'. $participate_mobile, 2, function () use($participate_mobile, $now) {

                    $participate_info=\DB::table('participate_tbl')
                    ->where('participate_mobile', $participate_mobile)
                    ->first();

                    $user_data_info=\App\User::where('user_mobile',$participate_mobile)->first();

                    if( !empty($participate_info)){

                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Get Participate Info Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $response["participateinfo"]=$participate_info;

                        $response["profile_complete_percent"]=isset($user_data_info->profile_complete_percent)? $user_data_info->profile_complete_percent :'';

                        \App\System::APILogWrite(\Request::all(),$response);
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

                });

                return $get_participate_info;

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
    ## getCampaignInfo
    *********************************************/

    public function getCampaignInfo(){


        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(!empty($userinfo)){

                $participate_mobile=$userinfo['participate_mobile'];

                $get_campaign_info = Cache::remember('campaign_info_details', 10, function () use($participate_mobile, $now) {

                    /*$participate_info=\DB::table('participate_tbl')
                        ->where('participate_mobile', $participate_mobile)
                        ->first();*/

                    $campaign_info= \App\Campaign::where('campaign_status',1)
                        ->where('campaign_tbl.is_kiosk', 0)
                        ->where('campaign_tbl.is_hidden_campaign', '0')
                        ->where('campaign_tbl.campaign_for','!=', 'surveyer')
                        ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                        /*->select('campaign_tbl.campaign_category','campaign_tbl.campaign_title','campaign_tbl.campaign_name','campaign_tbl.campaign_requester_name','campaign_tbl.campaign_start_date','campaign_tbl.campaign_end_date','campaign_tbl.campaign_image','campaign_tbl.campaign_description','campaign_tbl.campaign_target_user','campaign_tbl.campaign_for','campaign_tbl.campaign_status','campaign_tbl.campaign_is_in_general','campaign_tbl.is_disclose','category_tbl.id','category_tbl.category_name')
                        ->orderBy('id','DESC')*/
                        ->select('campaign_tbl.*','category_tbl.id  AS category_id','category_tbl.category_name')
                        ->orderBy('campaign_tbl.id','DESC')
                        ->get();

                    if( !empty($campaign_info)){

                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Get Campaign Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $response["campaign_info"]=$campaign_info;


                        \App\Api::ResponseLogWrite('Get Campaign Successfully',json_encode($response));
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

                });

                return $get_campaign_info;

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
    ## getCampaignParticipateInfo
    *********************************************/

    public function getCampaignParticipateInfo(){


        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($userinfo)){

                $participate_mobile=$userinfo['participate_mobile'];

                $get_campaign_participate_info = Cache::remember('campaign_participate_info_details_'. $participate_mobile, 1, function () use($participate_mobile, $now) {

                    $all_campaign_participate_info= \App\CampaignParticipate::where('campaign_participate_mobile', $participate_mobile)->get();

                    if(!empty($all_campaign_participate_info) && count($all_campaign_participate_info)>0){

                        $all_content= \App\CampaignParticipate::where('campaign_participate_mobile', $participate_mobile)
                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                        ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                        ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.*', 'campaign_participate_tbl.*','category_tbl.id AS category_id','category_tbl.category_name')
                        ->orderBy('campaign_participate_tbl.id','DESC')->get();
                        $response["campaign_participate_info"]=$all_content;


                    }else {
                        $response["campaign_participate_info"]="There are no participate campaign info";

                    }

                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get Campaign Participate Successfully.",
                        "serverReferenceCode"=>$now
                    ];

                    \App\Api::ResponseLogWrite('Get Campaign Participate Successfully',json_encode($response));
                    return \Response::json($response);

                });

                return $get_campaign_participate_info;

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
    ## getParticipateQuestionAnswerInfo
    *********************************************/

    public function getParticipateQuestionAnswerInfo(){

        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(isset($userinfo['participate_mobile']) && !empty($userinfo['participate_mobile']) && isset($campaigninfo['campaign_id']) && !empty($campaigninfo['campaign_id'])){

                $campaign_id=$campaigninfo['campaign_id'];
                $participate_mobile=$userinfo['participate_mobile'];

                $get_participate_question_answer_info = Cache::remember('participate_question_answer__info_details_'. $participate_mobile .'-'.$campaign_id, 1, function () use($participate_mobile, $campaign_id, $now) {

                    $campaign_info= \App\Campaign::where('id', $campaign_id)->where('campaign_tbl.is_hidden_campaign', '0')->first();
                    $all_content= \App\QuestionAnswer::where('answer_campaign_id', $campaign_id)->where('answer_participate_mobile', $participate_mobile)->orderBy('id','ASC')->get();

                    if( !empty($campaign_info) &&  !empty($all_content)){


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Get question answer info successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $response["campaign_info"]=$campaign_info;
                        $response["question_answer_info"]=$all_content;


                        \App\Api::ResponseLogWrite('Get question answer info successfully',json_encode($response));
                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Camapign or empty question info",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Camapign or empty question info',json_encode($response));

                        return \Response::json($response);
                    }

                });

                return $get_participate_question_answer_info;

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User Or Campaign Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User Or Campaign Info',json_encode($response));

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
    ## getCampaignDetails
    *********************************************/

    public function getCampaignDetails(){

        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $cache_key = 'get_campaign_detail';

            $get_campaign_details = Cache::remember('get_campaign_detail', 30, function() use($now){

                $all_content= \App\Campaign::where('campaign_status',1)
                ->where('campaign_tbl.is_kiosk', 0)
                ->where('campaign_tbl.is_hidden_campaign', '0')
                ->where('campaign_tbl.campaign_for','!=', 'surveyer')
                ->select('id AS campaign_id','campaign_category','campaign_title','campaign_name','campaign_requester_name','campaign_start_date','campaign_end_date','campaign_image','campaign_description','campaign_target_user','campaign_for','campaign_status')
                ->orderBy('id','DESC')->get();

                $all_zone=\App\Zone::where('zone_status',1)->get();
                $all_district=\App\Common::AllDistrict();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get all campaign successfully",
                    "serverReferenceCode"=>$now
                ];

                $response["campaign_info"]=$all_content;
                $response["zone_info"]=$all_zone;
                $response["district_info"]=$all_district;


                \App\Api::ResponseLogWrite('Get all campaign successfully',json_encode($response));

                return $response;
            });

            return \Response::json($get_campaign_details);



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
    ## getParticipateQuestionInfo
    *********************************************/

    public function getParticipateQuestionInfo(){

        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($userinfo)){

                $campaign_id=$campaigninfo['campaign_id'];

                $participate_mobile=$userinfo['participate_mobile'];

                $get_participate_question_info = Cache::remember('participate_question_info_details_'. $campaign_id, 10, function () use($campaign_id, $participate_mobile, $now) {

                    $response['select_campaign_info'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();


                    $response['all_question_info'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();

                    $response['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();

                    $response['all_district_info']=\App\Common::AllDistrict();
                    $response['all_zone_info']=\App\Zone::where('zone_status',1)->get();

                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get question info successfully.",
                        "serverReferenceCode"=>$now
                    ];

                    \App\Api::ResponseLogWrite('Get question info successfully',json_encode($response));
                    return \Response::json($response);

                });

                return $get_participate_question_info;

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
    ## participateQuestionAnswerStore
    *********************************************/

    public function participateQuestionAnswerStore(){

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

                // $current_question_info = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();

                // $total_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                // $select_campaign = \DB::table('campaign_tbl')->where('id',$answer_campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();

                $current_question_info = \DB::table('question_tbl')
                                            ->where('question_tbl.question_campaign_id',$answer_campaign_id)
                                            ->where('question_tbl.question_position',$question_position)
                                            ->where('question_tbl.question_status','1')
                                            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                                            ->select('question_tbl.*','campaign_tbl.campaign_name')
                                            ->orderby('question_tbl.id','desc')
                                            ->first();
                $select_campaign = $current_question_info;

                if(isset($current_question_info)){

                // if(isset($select_campaign)){

                    // $success = \DB::transaction(function () use($campaign_participate_mobile, $answer_question_position, $current_question_info, $question_position, $total_question, $answer_campaign_id, $now, $select_campaign, $questionanswerinfo, $campaigninfo) {
                    $success = \DB::transaction(function () use($campaign_participate_mobile, $answer_question_position, $current_question_info, $question_position, $answer_campaign_id, $now, $select_campaign, $questionanswerinfo, $campaigninfo) {


                        $select_participate = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->first();


                        $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->first();

                        // $select_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                        $select_question = $current_question_info;
                        $question_id = $select_question->id;
                        $question_point = isset($select_question->question_points)? $select_question->question_points : 0;

                        // $all_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();


                        if(isset($select_question) && empty($campaign_participate_info)){

                            $question_id = $select_question->id;
                            $question_point = $select_question->question_points;

                            $campaign_participate_data['participate_campaign_id']=$answer_campaign_id;
                            $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                            $campaign_participate_data['campaign_participate_mobile']=$campaign_participate_mobile;
                            $campaign_participate_data['campaign_participate_occupation']=$select_participate->participate_occupation;
                            $campaign_participate_data['campaign_participate_age']=$select_participate->participate_age;
                            $campaign_participate_data['campaign_participate_district']=$select_participate->participate_district;
                            $campaign_participate_data['campaign_participate_post_code']=$select_participate->participate_post_code;
                            $campaign_participate_data['campaign_participate_zone']=$select_participate->participate_zone;
                            $campaign_participate_data['campaign_participate_address']=$select_participate->participate_address;

                            $campaign_participate_data['campaign_participate_longitude']= isset($campaigninfo['campaign_participate_longitude']) ? $campaigninfo['campaign_participate_longitude'] : '';
                            $campaign_participate_data['campaign_participate_latitude'] = isset( $campaigninfo['campaign_participate_latitude'] ) ? $campaigninfo['campaign_participate_latitude'] : '';
                            $campaign_participate_data['disclose_name']= isset($campaigninfo['disclose_name']) && (($campaigninfo['disclose_name']) == '1') ? 1 : 0;
                            $campaign_participate_data['permission_for_analysis']= isset($campaigninfo['permission_for_analysis']) && (($campaigninfo['permission_for_analysis']) == '1') ? 1 : 0;

                            // $campaign_participate_data['participate_prize_amount']=0;
                            $campaign_participate_data['campaign_participate_status']=1;
                            $campaign_participate_data['updated_at']=$now;


                            // $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_mobile',$campaign_participate_mobile)->first();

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

                        $question_answer_data['question_answer_option_5']=isset($questionanswerinfo['question_option_5'])? $questionanswerinfo['question_option_5'] : '';
                        $question_answer_data['question_answer_option_6']=isset($questionanswerinfo['question_option_6'])? $questionanswerinfo['question_option_6'] : '';
                        $question_answer_data['question_answer_option_7']=isset($questionanswerinfo['question_option_7'])? $questionanswerinfo['question_option_7'] : '';
                        $question_answer_data['question_answer_option_8']=isset($questionanswerinfo['question_option_8'])? $questionanswerinfo['question_option_8'] : '';
                        $question_answer_data['question_answer_option_9']=isset($questionanswerinfo['question_option_9'])? $questionanswerinfo['question_option_9'] : '';
                        $question_answer_data['question_answer_option_10']=isset($questionanswerinfo['question_option_10'])? $questionanswerinfo['question_option_10'] : '';
                        $question_answer_data['question_answer_option_11']=isset($questionanswerinfo['question_option_11'])? $questionanswerinfo['question_option_11'] : '';
                        $question_answer_data['question_answer_text_value']=isset($questionanswerinfo['question_answer_text_value'])? $questionanswerinfo['question_answer_text_value'] : '';

                        // $question_answer_data['question_answer_text_value']=$questionanswerinfo['question_option_new'];
                        $question_answer_data['question_answer_status']=0;
                        $question_answer_data['updated_at']=$now;


                        $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$answer_campaign_id)->where('answer_participate_mobile',$campaign_participate_mobile)->first();

                        if(!empty($question_answer_info)){

                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                        }else{



                            $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$campaign_participate_mobile)->first();

                            if(!empty($participate_info) && !empty($question_point)){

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
    ## participateQuestionInfo
    *********************************************/

    public function participateQuestionInfo(){


        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($userinfo)){

                $campaign_id=$campaigninfo['campaign_id'];

                $question_position=$campaigninfo['question_position'];

                $participate_mobile=$userinfo['participate_mobile'];

                $response['select_campaign'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->where('campaign_tbl.campaign_for','!=', 'surveyer')->orderby('id','desc')->first();

                $response['select_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();

                $response['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();

                $response['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();

                $response['all_district']=\App\Common::AllDistrict();
                $response['all_zone']=\App\Zone::where('zone_status',1)->get();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get question info successfully.",
                    "serverReferenceCode"=>$now
                ];


                \App\Api::ResponseLogWrite('Get question info successfully',json_encode($response));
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
    ## surveyerRegistration
    *********************************************/

    public function surveyerRegistration(){
        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');


            if( !empty($userinfo)){

                $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

                $surveyer_mobile=$userinfo['surveyer_mobile'];


                if(!empty($surveyer_mobile)){

                    if(is_numeric($surveyer_mobile) && strlen($surveyer_mobile) == 11){

                        $surveyer_info =\App\Surveyer::where('surveyer_mobile',$surveyer_mobile)->first();

                    if(empty($surveyer_info)){


                        $success = \DB::transaction(function () use($accessinfo, $userinfo, $surveyer_info, $now, $surveyer_mobile, $imei_no) {

                            $surveyer_profile_image='';
                            $image_type='surveyer';


                            $surveyer_name=$userinfo['surveyer_name'];

                            $slug=explode(' ', strtolower($userinfo['surveyer_name']));
                            $surveyer_name_slug=implode('-', $slug);
                            $data['surveyer_name_slug']=$surveyer_name_slug;


                            if(!empty($surveyer_info)){

                                $surveyer_profile_image= isset($surveyer_info->surveyer_profile_image)?$surveyer_info->surveyer_profile_image : '';
                            }
                            else{
                                $surveyer_profile_image= '';
                            }


                            $data['surveyer_name']=$userinfo['surveyer_name'];
                            $data['surveyer_name_slug']=$surveyer_name_slug;
                            $data['surveyer_email']=$userinfo['surveyer_email'];
                            $data['surveyer_mobile']=$userinfo['surveyer_mobile'];
                            $data['surveyer_join_date']=isset($userinfo['surveyer_join_date'])? $userinfo['surveyer_join_date']: date('Y-m-d');
                            $data['surveyer_district']=$userinfo['surveyer_district'];
                            $data['surveyer_post_code']=$userinfo['surveyer_post_code'];
                            $data['surveyer_address']=$userinfo['surveyer_address'];
                            $data['surveyer_nid']=$userinfo['surveyer_nid'];
                            $data['surveyer_zone']=$userinfo['surveyer_zone'];
                            $data['surveyer_profile_image']=$surveyer_profile_image;
                            $data['surveyer_status']=1;
                            $data['created_at']=$now;
                            $data['updated_at']=$now;

                            if(!empty($surveyer_info)){
                                $surveyer_insert=\App\Surveyer::where('surveyer_mobile', $surveyer_info->surveyer_mobile)->update($data);

                            }else{
                                $surveyer_insert=\App\Surveyer::insertGetId($data);
                                $surveyer_info=\App\Surveyer::where('id', $surveyer_insert)->first();
                            }

                            $login_data['name']=ucwords($userinfo['surveyer_name']);
                            $login_data['name_slug']=$surveyer_name_slug;
                            $login_data['user_type']='app';
                            $login_data['user_role']='surveyer';
                            $login_data['user_imei_info']=$imei_no;
                            $login_data['email']=$userinfo['surveyer_email'];
                            // $login_data['user_mobile']=$userinfo['surveyer_mobile'];
                            $login_data['user_mobile']=$surveyer_mobile;

                            $login_data['surveyer_id']=$surveyer_insert;
                            $login_data['login_status']='0';
                            $login_data['status']='active';
                            $login_data['password']=bcrypt($userinfo['password']);
                            $login_data['plain_password']=$userinfo['password'];
                            $login_data['updated_at']=$now;

                            $login_data_info=\App\User::where('user_imei_info',$imei_no)->first();
                            $login_data_mobile_info=\App\User::where('user_mobile',$surveyer_mobile)->first();
                            if(!empty($login_data_mobile_info)){
                                $login_data_insert=\App\User::where('user_mobile',$surveyer_mobile)->update($login_data);
                            /*}else if(!empty($login_data_info)){
                                $login_data_insert=\App\User::where('user_imei_info',$imei_no)->update($login_data);*/
                            }else{
                                $login_data['partner_id']=isset($userinfo['publisher_id'])? $userinfo['publisher_id'] : '';
                                $login_data['created_at']=$now;
                                $login_data_insert=\App\User::insert($login_data);
                            }


                            $participate_registration_confirm=array(
                                'participate_name' => $userinfo['surveyer_name'],
                                'participate_name_slug' => $surveyer_name_slug,
                                'participate_email' => $userinfo['surveyer_email'],
                                'participate_mobile' =>$userinfo['surveyer_mobile'],
                                'participate_status' => 1,
                                'participate_age' => $userinfo['surveyer_age'],
                                'participate_join_date' =>isset($userinfo['surveyer_join_date'])? $userinfo['surveyer_join_date']: date('Y-m-d'),
                                'participate_district' => $userinfo['surveyer_district'],
                                'participate_post_code' => $userinfo['surveyer_post_code'],
                                'participate_address' =>$userinfo['surveyer_address'],
                                'participate_nid' => $userinfo['surveyer_nid'],
                                'participate_gender' => $userinfo['surveyer_gender'],
                                'participate_religion' => $userinfo['surveyer_religion'],
                                'participate_occupation' => $userinfo['surveyer_occupation'],
                                'participate_zone' => $userinfo['surveyer_zone'],
                                'agreed_user' =>'0',
                                'participate_profile_image' => $surveyer_profile_image,
                                'created_at' => $now,
                                'updated_at' => $now,
                            );



                            $participate_registration_update=array(
                                'participate_name' => $userinfo['surveyer_name'],
                                'participate_name_slug' => $surveyer_name_slug,
                                'participate_email' => $userinfo['surveyer_email'],
                                'participate_mobile' =>$userinfo['surveyer_mobile'],
                                'participate_age' => $userinfo['surveyer_age'],
                                'participate_join_date' =>isset($userinfo['surveyer_join_date'])? $userinfo['surveyer_join_date']: date('Y-m-d'),
                                'participate_district' => $userinfo['surveyer_district'],
                                'participate_post_code' => $userinfo['surveyer_post_code'],
                                'participate_address' =>$userinfo['surveyer_address'],
                                'participate_nid' => $userinfo['surveyer_nid'],
                                'participate_gender' => $userinfo['surveyer_gender'],
                                'participate_religion' => $userinfo['surveyer_religion'],
                                'participate_occupation' => $userinfo['surveyer_occupation'],
                                'participate_zone' => $userinfo['surveyer_zone'],
                                'participate_profile_image' => $surveyer_profile_image,
                                'updated_at' => $now,
                            );

                            $participate_info =  \App\Participate::where('participate_mobile',$userinfo['surveyer_mobile'])->first();

                            if(empty($participate_info)){

                                $participate_registration_info=\DB::table('participate_tbl')->insertGetId($participate_registration_confirm);
                                \App\System::ApiEventLogWrite('insert,participate_tbl',json_encode($participate_registration_confirm));


                            }else{

                                $participate_registration_info=\DB::table('participate_tbl')->where('participate_mobile',$userinfo['surveyer_mobile'])->update($participate_registration_confirm);
                                \App\System::ApiEventLogWrite('update,participate_tbl',json_encode($participate_registration_confirm));


                            }


                            if(!$surveyer_insert || !$login_data_insert || !$participate_registration_info ){
                                $error=1;
                            }

                            if(!isset($error)){
                                \App\System::ApiEventLogWrite('insert,surveyer_tbl',json_encode($data));
                                \App\System::ApiEventLogWrite('insert,users',json_encode($login_data));
                                \DB::commit();
                            }else{
                                \DB::rollback();
                                throw new Exception("Error Processing Request", 1);
                            }

                        });


                        $response["surveyerinfo"] =\App\Surveyer::where('surveyer_mobile',$surveyer_mobile)->first();


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Surveyer Created Successfully.",
                            "serverReferenceCode"=>$now
                        ];



                        \App\Api::ResponseLogWrite('Surveyer Created Successfully',json_encode($response));
                        return \Response::json($response);



                    }else{

                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Already registered surveyer.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Already registered surveyer.',json_encode($response));

                        return \Response::json($response);
                    }



                    }else{

                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid mobile number, please provide 11 digit number.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Invalid mobile number, please provide 11 digit number.',json_encode($response));

                        return \Response::json($response);
                    }



                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Please Provide  Mobile Number.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Please Provide  Mobile Number.',json_encode($response));

                    return \Response::json($response);
                }


            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "IMEI Number or Access Token is invalid",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('IMEI Number or Access Token is invalid',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){

            $response["errors"]= [
                    "statusCode"=> 501,
                    "errorMessage"=> 'Missing or incorrect data, Sorry the requested resource does not exist',
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }




    /********************************************
    ## surveyerUpdate
    *********************************************/

    public function surveyerUpdate(){
        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');


            if( !empty($userinfo)){


                $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

                $surveyer_mobile=$userinfo['surveyer_mobile'];


                $participate_info =  \App\Participate::where('participate_mobile',$userinfo['surveyer_mobile'])->first();

                $login_data_info=\App\User::where('user_mobile',$surveyer_mobile)->first();

                $surveyer_info =\App\Surveyer::where('surveyer_mobile',$surveyer_mobile)->first();


                if(!empty($surveyer_info) || !empty($participate_info) || !empty($login_data_info)){

                    if(is_numeric($surveyer_mobile) && strlen($surveyer_mobile) == 11){

                            $surveyer_profile_image='';
                            $image_type='surveyer';

                            $point1=10;
                            $point2=0;
                            $point3=0;
                            $point4=0;
                            $point5=0;
                            $point6=0;
                            $point7=0;
                            $point8=0;
                            $point9=0;
                            $point10=0;
                            $point11=0;

                            if(!empty($userinfo['surveyer_name'])){
                                $point2=10;
                            }
                            if(!empty($userinfo['surveyer_email'])){
                                $point3=10;
                            }
                            if(!empty($userinfo['surveyer_district'])){
                                $point4=10;
                            }
                            if(!empty($userinfo['surveyer_post_code'])){
                                // $point5=5;
                                $point5=10;
                            }
                            if(!empty($userinfo['surveyer_address'])){
                                $point6=10;
                            }
                            if(!empty($userinfo['surveyer_nid'])){
                                // $point7=5;
                                $point7=0;
                            }
                            if(!empty($userinfo['surveyer_gender'])){
                                $point8=10;
                            }
                            if(!empty($userinfo['surveyer_religion'])){
                                $point9=10;
                            }
                            if(!empty($userinfo['surveyer_zone'])){
                                $point10=10;
                            }
                            if(!empty($userinfo['surveyer_age'])){
                                $point11=10;
                            }

                            $totalPoint=$point1+$point2+$point3+$point4+$point5+$point6+$point7+$point8+$point9+$point10+$point11;

                            $profile_complete_point_info= \App\ProfileComplete::getCurrentPoint();

                            if(isset($login_data_info->profile_complete_status) && ($login_data_info->profile_complete_status != '1')){

                                $login_data['profile_complete_percent']=$totalPoint;
                                if($totalPoint == 100){
                                    $participate_registration_update['participate_total_earn_points']=($participate_info->participate_total_earn_points)+($profile_complete_point_info);
                                    $login_data['profile_complete_status']=1;
                                }

                            }


                            $surveyer_name=$userinfo['surveyer_name'];

                            $slug=explode(' ', strtolower($userinfo['surveyer_name']));
                            $surveyer_name_slug=implode('-', $slug);
                            $data['surveyer_name_slug']=$surveyer_name_slug;


                            $surveyer_profile_image= isset($surveyer_info->surveyer_profile_image)?$surveyer_info->surveyer_profile_image : '';


                            $data['surveyer_name']=$userinfo['surveyer_name'];
                            $data['surveyer_name_slug']=$surveyer_name_slug;
                            $data['surveyer_email']=$userinfo['surveyer_email'];
                            // $data['surveyer_mobile']=$userinfo['surveyer_mobile'];
                            $data['surveyer_district']=$userinfo['surveyer_district'];
                            $data['surveyer_post_code']=$userinfo['surveyer_post_code'];
                            $data['surveyer_address']=$userinfo['surveyer_address'];
                            $data['surveyer_nid']=$userinfo['surveyer_nid'];
                            $data['surveyer_zone']=$userinfo['surveyer_zone'];
                            // $data['surveyer_profile_image']=$surveyer_profile_image;
                            $data['surveyer_updated_by']=$surveyer_info->id;
                            $data['updated_at']=$now;



                            $surveyer_update=\App\Surveyer::where('surveyer_mobile', $surveyer_info->surveyer_mobile)->update($data);



                            $participate_registration_update=array(
                                'participate_name' => $userinfo['surveyer_name'],
                                'participate_name_slug' => $surveyer_name_slug,
                                'participate_email' => $userinfo['surveyer_email'],
                                // 'participate_mobile' =>$userinfo['surveyer_mobile'],
                                'participate_age' => $userinfo['surveyer_age'],
                                'participate_district' => $userinfo['surveyer_district'],
                                'participate_post_code' => $userinfo['surveyer_post_code'],
                                'participate_address' =>$userinfo['surveyer_address'],
                                'participate_nid' => $userinfo['surveyer_nid'],
                                'participate_gender' => $userinfo['surveyer_gender'],
                                'participate_religion' => $userinfo['surveyer_religion'],
                                'participate_occupation' => $userinfo['surveyer_occupation'],
                                'participate_zone' => $userinfo['surveyer_zone'],
                                // 'participate_profile_image' => $surveyer_profile_image,
                                'updated_at' => $now,
                            );



                            $participate_update_info=\DB::table('participate_tbl')->where('participate_mobile',$userinfo['surveyer_mobile'])->update($participate_registration_update);



                            $login_data['name']=ucwords($userinfo['surveyer_name']);
                            $login_data['name_slug']=$surveyer_name_slug;
                            // $login_data['user_type']='app';
                            // $login_data['user_role']='surveyer';

                            // $login_data['email']=$userinfo['surveyer_email'];
                            // $login_data['user_mobile']=$userinfo['surveyer_mobile'];

                            // $login_data['surveyer_id']=$surveyer_info->id;
                            $login_data['updated_at']=$now;


                            $login_data_update=\App\User::where('user_mobile',$surveyer_mobile)->update($login_data);


                            \App\System::ApiEventLogWrite('update,surveyer_tbl',json_encode($data));
                            \App\System::ApiEventLogWrite('update,participate_tbl',json_encode($participate_registration_update));
                            \App\System::ApiEventLogWrite('update,users',json_encode($login_data));




                            $response["surveyerinfo"] =\App\Surveyer::where('surveyer_mobile',$surveyer_mobile)->first();


                            $response["success"]= [
                                "statusCode"=> 200,
                                "successMessage"=> "Surveyer Updated Successfully.",
                                "serverReferenceCode"=>$now
                            ];



                        \App\Api::ResponseLogWrite('Surveyer Updated Successfully',json_encode($response));
                        return \Response::json($response);



                    }else{

                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid mobile number, please provide 11 digit number.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Invalid mobile number, please provide 11 digit number.',json_encode($response));

                        return \Response::json($response);
                    }



                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid User.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid User.',json_encode($response));

                    return \Response::json($response);
                }


            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "IMEI Number or Access Token is invalid",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('IMEI Number or Access Token is invalid',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){

            $response["errors"]= [
                    "statusCode"=> 501,
                    "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    // "errorMessage"=> $e->getMessage(),
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }




    /********************************************
    ## getSurveyerInfo
    *********************************************/

    public function getSurveyerInfo(){


        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(isset($userinfo['surveyer_mobile']) && !empty($userinfo['surveyer_mobile'])){

                $surveyer_mobile=$userinfo['surveyer_mobile'];

                $get_surveyer_info = Cache::remember('surveyer_info_details_'. $surveyer_mobile, 2, function () use($surveyer_mobile, $now) {

                    $surveyer_info=\DB::table('surveyer_tbl')
                    ->where('surveyer_tbl.surveyer_mobile', $surveyer_mobile)
                    ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'surveyer_tbl.surveyer_mobile')
                    ->select('surveyer_tbl.*','participate_tbl.participate_age','participate_tbl.participate_gender','participate_tbl.participate_religion','participate_tbl.participate_occupation','participate_tbl.participate_school','participate_tbl.participate_collage','participate_tbl.participate_university','participate_tbl.participate_family_member','participate_tbl.participate_family_details','participate_tbl.participate_company','participate_tbl.participate_designation')
                    ->first();

                    $user_data_info=\App\User::where('user_mobile',$surveyer_mobile)->first();

                    if( !empty($surveyer_info)){


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Get Surveyer Info Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $response["surveyerinfo"]=$surveyer_info;

                        $response["profile_complete_percent"]=isset($user_data_info->profile_complete_percent)? $user_data_info->profile_complete_percent :'';


                        \App\System::APILogWrite(\Request::all(),$response);
                        return \Response::json($response);

                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Surveyer Info",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Surveyer Info',json_encode($response));

                        return \Response::json($response);
                    }

                });

                return $get_surveyer_info;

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
    ## getSurveyerCampaignInfo
    *********************************************/

    public function getSurveyerCampaignInfo(){


        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(isset($userinfo['surveyer_mobile']) && !empty($userinfo['surveyer_mobile'])){

                $surveyer_mobile=$userinfo['surveyer_mobile'];

                $get_surveyer_campaign_info = Cache::remember('surveyer_campaign_info_details_'. $surveyer_mobile, 1, function () use($surveyer_mobile, $now) {

                    $surveyer_assign_info =  \App\SurveyerAssign::
                        where('surveyer_assign_tbl.assign_surveyer_mobile',$surveyer_mobile)
                        ->orderby('id','desc')
                        ->select('surveyer_assign_tbl.assign_campaign_id')
                        ->get()->toArray();

                    if(!empty($surveyer_assign_info)){

                        $all_content =  \App\Campaign::orderby('campaign_tbl.id','desc')
                        ->where('campaign_tbl.is_kiosk', 0)
                        ->where('campaign_tbl.is_hidden_campaign', '0')
                        ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_campaign_id', '=', 'campaign_tbl.id')
                        ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                        ->whereIn('campaign_tbl.id',$surveyer_assign_info)
                        ->where('surveyer_assign_tbl.assign_surveyer_mobile',$surveyer_mobile)
                        ->where('campaign_tbl.campaign_for','!=', 'individual')
                        ->select('surveyer_assign_tbl.id AS surveyer_assign_id', 'campaign_tbl.*', 'surveyer_assign_tbl.assign_surveyer_name', 'surveyer_assign_tbl.assign_surveyer_mobile', 'surveyer_assign_tbl.assign_zone', 'surveyer_assign_tbl.assign_target', 'surveyer_assign_tbl.surveyer_prize_amount', 'surveyer_assign_tbl.validate_refference', 'surveyer_assign_tbl.success_status', 'surveyer_assign_tbl.assign_status', 'surveyer_assign_tbl.assign_campaign_complain', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                        ->get();

                    }else{
                        $all_content = '';
                    }

                    $total_participate = array();
                    $campaign_participate = array();

                    // if (isset($all_content) && count($all_content)>0){
                    if (isset($all_content) && !empty($all_content)){
                        foreach ($all_content as $key => $list){

                            $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $list->id)
                                ->where('campaign_participate_surveyer_mobile', $surveyer_mobile)
                                ->count();

                            $campaign_participate[] = array(
                                'id' =>  $list->id,
                                'title' =>  isset($list->campaign_title)? $list->campaign_title : '',
                                'target_participate' =>isset($list->assign_target)? $list->assign_target : '',
                                'total_participate' => \App\CampaignParticipate::getAllParticipate($list->id, $surveyer_mobile),
                                'total_verified_participate' =>  \App\CampaignParticipate::getAllVerifiedParticipate($list->id, $surveyer_mobile),
                                'total_anonymous_participate' =>  \App\CampaignParticipate::getAllAnonymousParticipate($list->id, $surveyer_mobile)
                            );

                        }
                    }

                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get Surveyer Campaign Info Successfully.",
                        "serverReferenceCode"=>$now
                    ];

                    $response["all_content"]=$all_content;
                    $response["campaign_participate"]=$campaign_participate;

                    \App\System::APILogWrite(\Request::all(),$response);
                    return \Response::json($response);

                });

                return $get_surveyer_campaign_info;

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
    ## getAllContentCountdown
    *********************************************/

    public function getSurveyerAllContentCountdown(){


        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(!empty($userinfo) && !empty($campaigninfo)){

                $surveyer_mobile=$userinfo['surveyer_mobile'];
                $campaign_id=$campaigninfo['campaign_id'];

                $surveyer_info = \App\Surveyer::where('surveyer_mobile',$surveyer_mobile)->first();

                if(!empty($surveyer_info)){


                    $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_surveyer_mobile', $surveyer_mobile)
                        ->count();

                    $total_valid_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_surveyer_mobile', $surveyer_mobile)
                        ->where('complete_participation', "1")
                        ->count();


                    $numberOfQuestions = \DB::table('question_answer_tbl')
                        ->where('answer_campaign_id', $campaign_id)
                        ->where('answer_surveyer_id', $surveyer_info->id)
                        ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
                        ->groupBy('answer_question_id','question_answer_title')
                        ->get();


                    $all_content =  \App\QuestionAnswer::where('question_answer_tbl.answer_campaign_id', $campaign_id)
                        ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_surveyer_id', '=', 'question_answer_tbl.answer_surveyer_id')
                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                        ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                        ->where('surveyer_assign_tbl.assign_surveyer_mobile',$surveyer_mobile)
                        ->where('surveyer_assign_tbl.assign_campaign_id',$campaign_id)
                        ->orderBy('question_answer_tbl.id','DESC')
                        // ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
                        ->select('question_answer_tbl.id AS question_answer_id',
                         'campaign_tbl.campaign_name' ,
                         'campaign_tbl.campaign_category' ,
                         'campaign_tbl.campaign_title' ,
                         'campaign_tbl.campaign_requester_name' ,
                         'campaign_tbl.campaign_start_date' ,
                         'campaign_tbl.campaign_end_date' ,
                         'campaign_tbl.campaign_cost_for_surveyer' ,
                         'campaign_tbl.campaign_prize_amount' ,
                         'campaign_tbl.campaign_physical_prize' ,
                         'campaign_tbl.campaign_total_num_of_zone' ,
                         'campaign_tbl.campaign_description' ,
                         'campaign_tbl.campaign_for' ,
                         'campaign_tbl.campaign_published_status' ,
                         'campaign_tbl.campaign_payment_status' ,
                         'campaign_tbl.campaign_status' ,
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


                    $response["total_participate"]=$total_participate;
                    $response["total_valid_participate"]=$total_valid_participate;
                    $response["numberOfQuestions"]=$numberOfQuestions;

                    $response["all_content"]=$all_content;


                    $surveyer_assign_info =  \App\SurveyerAssign::where('surveyer_assign_tbl.assign_surveyer_mobile',$surveyer_mobile)
                    ->orderby('id','desc')
                    ->select('surveyer_assign_tbl.assign_campaign_id')
                    ->get()->toArray();

                    if(!empty($surveyer_assign_info)){

                        $all_campaign =  \App\Campaign::orderby('id','desc')
                        ->where('campaign_tbl.is_kiosk', 0)
                        ->where('campaign_tbl.is_hidden_campaign', '0')
                        ->whereIn('campaign_tbl.id',$surveyer_assign_info)
                        ->get();
                        $response["all_campaign"]=$all_campaign;

                    }



                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get Surveyer Info Successfully.",
                        "serverReferenceCode"=>$now
                    ];


                    \App\System::APILogWrite(\Request::all(),$response);
                    return \Response::json($response);


                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Surveyer Info",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Surveyer Info',json_encode($response));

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
    ## getAllSingleQuestionAnswer
    *********************************************/

    public function getAllSingleQuestionAnswer(){


        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $questioninfo = \Request::input('questioninfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $surveyer_mobile=$userinfo['surveyer_mobile'];


            if(!empty($userinfo) && !empty($questioninfo)){

                $answer_question_id = $questioninfo['answer_question_id'];
                $total_content= \DB::table('question_answer_tbl')
                    ->where('answer_question_id',$answer_question_id)->count();
                $response['total_content'] = $total_content;

                $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                $response['question_answer_option_1'] = $question_answer_option_1;

                $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                $response['question_answer_option_2'] = $question_answer_option_2;


                $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                $response['question_answer_option_3'] = $question_answer_option_3;


                $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                $response['question_answer_option_4'] = $question_answer_option_4;


                $response['question_answer_option_5'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();

                $response['question_answer_option_6'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();

                $response['question_answer_option_7'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();

                $response['question_answer_option_8'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();

                $response['question_answer_option_9'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();

                $response['question_answer_option_10'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();

                $response['question_answer_option_11'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();


                $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                $response['question_answer_text_value'] = $question_answer_text_value;

                $all_content= \DB::table('question_answer_tbl')
                    ->where('answer_question_id',$answer_question_id)
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                    ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                    ->orderBy('question_answer_tbl.id','DESC')
                    ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
                    ->get();

                $response['all_content'] = $all_content;

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get Surveyer Info Successfully.",
                    "serverReferenceCode"=>$now
                ];

                $response["all_content"]=$all_content;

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
    ## getSurveyerPaymentInfo
    *********************************************/

    public function getSurveyerPaymentInfo(){


        try{

            $now=date('Y-m-d H:i:s');

            $page = (isset($_REQUEST['page'])&&!empty($_REQUEST['page']))? $_REQUEST['page']:0;
            $content_count = (isset($_GET['content_count']) && is_numeric($_GET['content_count']))? $_GET['content_count']:1;

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $surveyer_mobile=$userinfo['surveyer_mobile'];


            if(!empty($userinfo['surveyer_mobile'])){

                $all_content= \App\EarnPaid::where('earn_paid_surveyer_mobile', $surveyer_mobile)
                                ->orderBy('id','DESC')
                                ->paginate($content_count);

                $all_content->appends(
                    [
                        'content_count' => $content_count,
                    ]
                )->render();

                $nextPageUrl = $all_content->nextPageUrl();

                // if(count($all_content)==0)
                //     throw new \Exception("No data available.");

                $response["all_content"]=$all_content;
                $response["nextPageUrl"]=$nextPageUrl;

                $response['surveyer_info'] =  \App\Surveyer::where('surveyer_mobile', $surveyer_mobile)->orderby('id','desc')->first();

                $response['surveyer_assign_info'] =  \App\SurveyerAssign::where('assign_surveyer_mobile', $surveyer_mobile)->select('surveyer_assign_tbl.id', 'surveyer_assign_tbl.assign_surveyer_mobile', 'surveyer_assign_tbl.assign_campaign_id' , 'surveyer_assign_tbl.assign_campaign_name', 'surveyer_assign_tbl.assign_target', 'surveyer_assign_tbl.surveyer_prize_amount', 'surveyer_assign_tbl.validate_refference', 'surveyer_assign_tbl.assign_status', 'surveyer_assign_tbl.success_status')->orderby('id','desc')->get();


                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get Surveyer Payment Info Successfully.",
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
    ## getSurveyerQuestionAnswerList
    *********************************************/

    public function getSurveyerQuestionAnswerList(){


        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';



            if(!empty($userinfo)){

                $surveyer_mobile=$userinfo['surveyer_mobile'];

                $get_surveyer_question_answer_info = Cache::remember('surveyer_question_answer_details_'. $surveyer_mobile, 2, function () use($surveyer_mobile, $now) {

                    $surveyer_info =  \App\Surveyer::
                        where('surveyer_mobile',$surveyer_mobile)
                        ->first();

                    if(!empty($surveyer_info)){

                        $all_content=\DB::table('question_answer_tbl')
                                        ->where('question_answer_tbl.answer_surveyer_id',$surveyer_info->id)
                                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                                        ->join('surveyer_tbl', 'surveyer_tbl.id', '=', 'question_answer_tbl.answer_surveyer_id')
                                        ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                                        ->orderBy('question_answer_tbl.id','DESC')
                                        ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*', 'surveyer_tbl.*', 'question_tbl.*', 'question_answer_tbl.*')
                                        // ->select('question_answer_tbl*',DB::raw('count(*) as num'))
                                        // ->groupBy('question_answer_tbl.answer_campaign_id')
                                        ->get();

                        $response['all_content'] = $all_content;

                        $surveyer_assign_info =  \App\SurveyerAssign::
                            where('surveyer_assign_tbl.assign_surveyer_mobile',$surveyer_mobile)
                            ->orderby('id','desc')
                            ->select('surveyer_assign_tbl.id')
                            ->get()->toArray();

                        if(!empty($surveyer_assign_info)){

                            $response['all_campaign'] =  \App\Campaign::orderby('id','desc')
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->where('campaign_tbl.is_hidden_campaign', '0')
                            ->where('campaign_tbl.campaign_for','!=', 'individual')
                            ->whereIn('campaign_tbl.id',$surveyer_assign_info)
                            ->get();
                        }

                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Get Surveyer Info Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        \App\System::APILogWrite(\Request::all(),$response);
                        return \Response::json($response);

                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Surveyer",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                        return \Response::json($response);
                    }

                });

                return $get_surveyer_question_answer_info;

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
    ## getCampaignFirstQuestionInfo
    *********************************************/

    public function getCampaignFirstQuestionInfo(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';



            if(!empty($userinfo) && !empty($campaigninfo)  && !empty($answerinfo)){


                $surveyer_mobile=$userinfo['surveyer_mobile'];
                $participate_mobile=$userinfo['participate_mobile'];
                $campaign_id=$campaigninfo['campaign_id'];


                $response['participate_info'] =  \App\Participate::where('participate_mobile',$participate_mobile)->first();

                $response['select_surveyer'] = \DB::table('surveyer_tbl')->where('surveyer_mobile',$surveyer_mobile)->first();
                $response['select_campaign'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->first();
                $response['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();
                $response['select_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position','1')->where('question_status','1')->orderby('id','desc')->first();
                $response['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();

                $response['all_district']=\App\Common::AllDistrict();
                $response['all_zone']=\App\Zone::where('zone_status',1)->get();
                $response['campaign_participate_mobile'] = $participate_mobile;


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
    ## mainQuestionAnswerStore
    *********************************************/

    public function mainQuestionAnswerStore(){
        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');
            $answerinfo = \Request::input('answerinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(!empty($userinfo) && !empty($campaigninfo)  && !empty($answerinfo)){



                $question_position=$answerinfo['question_position'];
                $campaign_id=$campaigninfo['campaign_id'];


                $next_question = \DB::table('question_tbl')
                    ->where('question_campaign_id',$campaign_id)
                    ->where('question_position',$question_position)
                    ->where('question_status','1')
                    ->first();

                if(!empty($next_question)){

                    $success = \DB::transaction(function () use($userinfo, $campaigninfo, $answerinfo, $accessinfo, $next_question, $campaign_id, $question_position, $now, $imei_no) {

                        $surveyer_mobile=$userinfo['surveyer_mobile'];
                        $participate_mobile=$campaigninfo['participate_mobile'];
                        $surveyer_id=$answerinfo['surveyer_id'];

                        $campaign_participate_longitude = isset($answerinfo['campaign_participate_longitude']) ? $answerinfo['campaign_participate_longitude'] : '';
                        $campaign_participate_latitude = isset( $answerinfo['campaign_participate_latitude'] ) ? $answerinfo['campaign_participate_latitude'] : '';


                        $select_surveyer = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
                        $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
                        $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                        $all_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();


                        $question_id = $select_question->id;

                        $participate_info = \App\Participate::where('participate_mobile', $participate_mobile)->first();

                        if(!empty($participate_mobile) && empty($participate_info)){

                            $participate_profile_image='';
                            $image_type='participate';

                            $participate_name=$answerinfo['participate_name'];

                            $slug=explode(' ', strtolower($answerinfo['participate_name']));
                            $participate_name_slug=implode('-', $slug);
                            $data['participate_name_slug']=$participate_name_slug;

                            /*if($request->file('participate_profile_image')!=null){
                                #ImageUpload
                                $image_wide = $request->file('participate_profile_image');
                                $img_location_wide=$image_wide->getRealPath();
                                $img_ext_wide=$image_wide->getClientOriginalExtension();
                                $participate_profile_image=\App\Admin::CommonImageUpload($img_location_wide,$img_ext_wide,$image_type,$participate_name);
                            }*/

                            $data['participate_name']=$answerinfo['participate_name'];
                            $data['participate_name_slug']=$participate_name_slug;
                            $data['participate_email']=$answerinfo['participate_email'];
                            $data['participate_mobile']=$answerinfo['participate_mobile'];
                            $data['participate_age']=$answerinfo['participate_age'];
                            $data['participate_join_date']=$answerinfo['participate_join_date'];
                            $data['participate_district']=$answerinfo['participate_district'];
                            $data['participate_post_code']=$answerinfo['participate_post_code'];
                            $data['participate_address']=$answerinfo['participate_address'];
                            $data['participate_nid']=$answerinfo['participate_nid'];
                            $data['participate_gender']=$answerinfo['participate_gender'];
                            $data['participate_religion']=$answerinfo['participate_religion'];
                            $data['participate_occupation']=$answerinfo['participate_occupation'];
                            $data['participate_zone']=$answerinfo['participate_zone'];
                            $data['participate_profile_image']=$participate_profile_image;
                            $data['participate_updated_by']=$surveyer_id;
                            $data['updated_at']=$now;



                            $participate_insertOrUpdate = \App\Participate::updateOrCreate(
                                [
                                    'participate_mobile' => $data['participate_mobile'],
                                ],
                                $data
                            );


                            if(!$participate_insertOrUpdate){
                                $error=1;
                            }

                            \App\System::ApiEventLogWrite('insert,participate_tbl',json_encode($data));

                        }




                        $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$participate_mobile)->first();

                        if(empty($campaign_participate_info)){

                            $campaign_participate_data['participate_campaign_id']=$campaign_id;
                            $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;

                            $campaign_participate_data['campaign_participate_mobile']=$answerinfo['participate_mobile'];
                            $campaign_participate_data['campaign_participate_surveyer_mobile']=$surveyer_mobile;
                            $campaign_participate_data['campaign_participate_anonymous']=$imei_no;
                            $campaign_participate_data['campaign_participate_occupation']=$answerinfo['participate_occupation'];
                            $campaign_participate_data['campaign_participate_age']=$answerinfo['participate_age'];
                            $campaign_participate_data['campaign_participate_district']=$answerinfo['participate_district'];
                            $campaign_participate_data['campaign_participate_post_code']=$answerinfo['participate_post_code'];
                            $campaign_participate_data['campaign_participate_zone']=$answerinfo['participate_zone'];
                            $campaign_participate_data['campaign_participate_address']=$answerinfo['participate_address'];
                            $campaign_participate_data['participate_prize_amount']=$answerinfo['participate_prize_amount'];

                            $campaign_participate_data['campaign_participate_longitude']=$campaign_participate_longitude;
                            $campaign_participate_data['campaign_participate_latitude']=$campaign_participate_latitude;

                            $campaign_participate_data['campaign_participate_status']=1;
                            $campaign_participate_data['campaign_participate_updated_by']=$surveyer_id;
                            $campaign_participate_data['updated_at']=$now;
                            $campaign_participate_data['permission_for_analysis']= isset($answerinfo['permission_for_analysis']) && (($answerinfo['permission_for_analysis']) == '1') ? 1 : 0;




                            $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$answerinfo['participate_mobile'])->first();

                            if(!empty($campaign_participate_info)){

                                $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                            }else{

                                $campaign_participate_data['created_at']=$now;
                                $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                            }


                            if(!$campaign_participate_insertOrUpdate){
                                $error=1;
                            }
                            \App\System::ApiEventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                        }



                        $question_answer_data['answer_surveyer_id']=$surveyer_id;
                        $question_answer_data['answer_campaign_id']=$campaign_id;
                        $question_answer_data['answer_question_id']=$question_id;

                        $question_answer_data['answer_participate_mobile']=$answerinfo['participate_mobile'];
                        $question_answer_data['question_answer_type']=$select_question->question_type;
                        $question_answer_data['question_answer_title']=$select_question->question_title;
                        //$question_answer_data['question_answer_title']=$answerinfo['question_answer_title'];
                        $question_answer_data['question_answer_option_1']=$answerinfo['question_option_1'];
                        $question_answer_data['question_answer_option_2']=$answerinfo['question_option_2'];
                        $question_answer_data['question_answer_option_3']=$answerinfo['question_option_3'];
                        $question_answer_data['question_answer_option_4']=$answerinfo['question_option_4'];

                        $question_answer_data['question_answer_option_5']= isset($answerinfo['question_option_5'])? $answerinfo['question_option_5'] : '';
                        $question_answer_data['question_answer_option_6']= isset($answerinfo['question_option_6'])? $answerinfo['question_option_6'] : '';
                        $question_answer_data['question_answer_option_7']= isset($answerinfo['question_option_7'])? $answerinfo['question_option_7'] : '';
                        $question_answer_data['question_answer_option_8']= isset($answerinfo['question_option_8'])? $answerinfo['question_option_8'] : '';
                        $question_answer_data['question_answer_option_9']= isset($answerinfo['question_option_9'])? $answerinfo['question_option_9'] : '';
                        $question_answer_data['question_answer_option_10']= isset($answerinfo['question_option_10'])? $answerinfo['question_option_10'] : '';
                        $question_answer_data['question_answer_option_11']= isset($answerinfo['question_option_11'])? $answerinfo['question_option_11'] : '';
                        $question_answer_data['question_answer_text_value']= isset($answerinfo['question_answer_text_value'])? $answerinfo['question_answer_text_value'] : '';

                        // $question_answer_data['question_answer_text_value']=$answerinfo['question_option_new'];
                        $question_answer_data['question_answer_status']=0;
                        $question_answer_data['question_answer_created_by']=$surveyer_id;
                        $question_answer_data['updated_at']=$now;




                        $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$answerinfo['participate_mobile'])->first();

                        if(!empty($question_answer_info)){

                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                        }else{

                            $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$answerinfo['participate_mobile'])->first();

                            if(!empty($participate_info)){

                                $participate_points=($participate_info->participate_total_earn_points)+($select_question->question_points);

                                $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',$answerinfo['participate_mobile'])->update(array( 'participate_total_earn_points' => $participate_points));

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

                            }elseif(!empty($imei_no)){

                                $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_anonymous',$imei_no)->update(array( 'complete_participation' => '1'));
                            }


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
                        "successMessage"=> "Question Answer Successfully.",
                        "serverReferenceCode"=>$now
                    ];


                    \App\System::APILogWrite(\Request::all(),$response);
                    return \Response::json($response);

                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid question",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                    return \Response::json($response);
                }



            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User or invalid campaign or invalid question",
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
    ## getCampaignQuestionInfo
    *********************************************/

    public function getCampaignQuestionInfo(){


        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $campaigninfo = \Request::input('campaigninfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            if(!empty($campaigninfo)){

                $campaign_id=$campaigninfo['campaign_id'];

                $get_campaign_questions_info = Cache::remember('campaign_questions_info_details_'. $campaign_id, 10, function () use($campaign_id, $now) {

                    $response['select_campaign'] = \DB::table('campaign_tbl')
                                            ->where('campaign_tbl.id',$campaign_id)
                                            ->where('campaign_tbl.is_hidden_campaign', '0')
                                            ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                                            ->select('campaign_tbl.*','category_tbl.category_name','category_tbl.id AS category_id')
                                            ->first();

                    $response['all_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();
                    $response['total_question'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->count();

                    $response['all_district']=\App\Common::AllDistrict();
                    $response['all_zone']=\App\Zone::where('zone_status',1)->get();

                    /*#trafic control
                    $publisher_id=isset($campaigninfo['publisher_id'])? $campaigninfo['publisher_id'] : '';
                    $click_id=isset($campaigninfo['click_id'])? $campaigninfo['click_id'] : '';
                    $click_date=date('Y-m-d');
                    if(!empty($campaign_id) && !empty($publisher_id) && !empty($click_id)){

                        $trafic_data_info = \DB::table('trafic_tbl')->where('publisher_id',$publisher_id)->where('publisher_campaign_id',$publisher_campaign_id)->where('click_id',$click_id)->first();

                        if(!empty($trafic_data_info)){

                            $trafic_data['publisher_id']=$publisher_id;
                            $trafic_data['click_id']=$click_id;
                            $trafic_data['publisher_campaign_id'] = $campaign_id;
                            $trafic_data['click_date']=$click_date;
                            $trafic_data['click_status']='1';
                            $trafic_data['created_at']=$now;
                            $trafic_data['updated_at']=$now;

                            $trafic_data_insert = \DB::table('trafic_tbl')->insert($trafic_data);
                        }

                    }
                    #trafic control end*/


                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get Campaign Question Successfully.",
                        "serverReferenceCode"=>$now
                    ];


                    \App\System::APILogWrite(\Request::all(),$response);
                    return \Response::json($response);

                });

                return $get_campaign_questions_info;

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User or invalid campaign",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User or invalid campaign',json_encode($response));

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
    ## matrixQuestionInfo
    *********************************************/

    public function matrixQuestionInfo(){


        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');

            if( !empty($campaigninfo['campaign_id'])){

                $campaign_id=$campaigninfo['campaign_id'];

                $get_matrix_question_info = Cache::remember('matrix_question_details_'. $campaign_id, 2, function () use($campaign_id, $now) {

                    $response['select_campaign'] = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->where('campaign_tbl.campaign_for','!=', 'surveyer')->orderby('id','desc')->first();

                    $response['all_question_onfo'] = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('id','desc')->get();

                    $response['set_wise_question'] = Question::where('question_campaign_id',$campaign_id)
                                                ->where('question_status','1')
                                                ->select("matrix_question_set", DB::raw("count(*) as user_count"))
                                                ->groupBy('matrix_question_set')
                                                ->get();

                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get question info successfully.",
                        "serverReferenceCode"=>$now
                    ];


                    \App\Api::ResponseLogWrite('Get question info successfully',json_encode($response));
                    return \Response::json($response);

                });

                return $get_matrix_question_info;

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid parameter Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid parameter Info',json_encode($response));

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
    ## surveyerParticipateAddAndAssign
    *********************************************/
    public function surveyerParticipateAddAndAssign(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');
            $answerinfo = \Request::input('answerinfo');


            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(!empty($userinfo) && !empty($campaigninfo) ){

                    $campaign_id=$campaigninfo['campaign_id'];

                    $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();

                    $campaign_participate_count = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_surveyer_mobile',$userinfo['surveyer_mobile'])->where('campaign_participate_mobile','!=', NULL)->count();

                    $assign_surveyer_info =  \App\SurveyerAssign::where('assign_campaign_id', $campaign_id)->where('assign_surveyer_mobile',$userinfo['surveyer_mobile'])->first();

                    $paid_campaign= isset($select_campaign->is_paid_campaign)? $select_campaign->is_paid_campaign : 0;
                    $campaign_target= isset($select_campaign->campaign_target_user)? $select_campaign->campaign_target_user : 0;
                    $surveyer_target= isset($assign_surveyer_info->assign_target)? $assign_surveyer_info->assign_target : 0;


                    if(($paid_campaign == 1) && ($surveyer_target >= $campaign_participate_count)){

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Your target data is fullfill.",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                        return \Response::json($response);

                    }else{


                        if(!empty($select_campaign)){

                            $participate_mobile_no=$campaigninfo['participate_mobile'];
                            $campaign_participate_anonymous=uniqid();

                            $success = \DB::transaction(function () use($userinfo, $campaigninfo, $answerinfo, $accessinfo, $campaign_id, $select_campaign, $now, $imei_no, $campaign_participate_anonymous) {

                                $surveyer_mobile=$userinfo['surveyer_mobile'];
                                $participate_mobile=$campaigninfo['participate_mobile'];


                                $participate_info = \App\Participate::where('participate_mobile', $participate_mobile)->first();
                                $surveyer_info = \App\Surveyer::where('surveyer_mobile', $surveyer_mobile)->first();

                                if(!empty($participate_mobile) && empty($participate_info)){

                                    $participate_profile_image='';
                                    $image_type='participate';

                                    $participate_name=$answerinfo['participate_name'];

                                    $slug=explode(' ', strtolower($answerinfo['participate_name']));
                                    $participate_name_slug=implode('-', $slug);
                                    $data['participate_name_slug']=$participate_name_slug;

                                    $data['participate_name']=$answerinfo['participate_name'];
                                    $data['participate_name_slug']=$participate_name_slug;
                                    $data['participate_email']=$answerinfo['participate_email'];
                                    $data['participate_mobile']=$campaigninfo['participate_mobile'];
                                    $data['participate_age']=$answerinfo['participate_age'];
                                    $data['participate_join_date']=$answerinfo['participate_join_date'];
                                    $data['participate_district']=$answerinfo['participate_district'];
                                    $data['participate_post_code']=$answerinfo['participate_post_code'];
                                    $data['participate_address']=$answerinfo['participate_address'];
                                    $data['participate_nid']=$answerinfo['participate_nid'];
                                    $data['participate_gender']=$answerinfo['participate_gender'];
                                    $data['participate_religion']=$answerinfo['participate_religion'];
                                    $data['participate_occupation']=$answerinfo['participate_occupation'];
                                    $data['participate_zone']=$answerinfo['participate_zone'];
                                    $data['participate_updated_by']=$surveyer_info->id;
                                    $data['updated_at']=$now;



                                    $participate_insertOrUpdate = \App\Participate::updateOrCreate(
                                        [
                                            'participate_mobile' => $data['participate_mobile'],
                                        ],
                                        $data
                                    );


                                    if(!$participate_insertOrUpdate){
                                        $error=1;
                                    }

                                    \App\System::ApiEventLogWrite('insert,participate_tbl',json_encode($data));

                                }


                                $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$participate_mobile)->first();

                                $participate_details_info = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();

                                if(empty($campaign_participate_info)){

                                    $campaign_participate_data['participate_campaign_id']=$campaign_id;
                                    $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;


                                    $campaign_participate_data['campaign_participate_mobile']=$participate_mobile;
                                    $campaign_participate_data['campaign_participate_surveyer_mobile']=$surveyer_mobile;
                                    // $campaign_participate_data['campaign_participate_anonymous'] = $imei_no.date('Y-m-d H');
                                    $campaign_participate_data['campaign_participate_anonymous'] = $campaign_participate_anonymous;
                                    $campaign_participate_data['campaign_participate_occupation']=$participate_details_info->participate_occupation;
                                    $campaign_participate_data['campaign_participate_age']=$participate_details_info->participate_age;
                                    $campaign_participate_data['campaign_participate_district']=$participate_details_info->participate_district;
                                    $campaign_participate_data['campaign_participate_post_code']=$participate_details_info->participate_post_code;
                                    $campaign_participate_data['campaign_participate_zone']=$participate_details_info->participate_zone;
                                    $campaign_participate_data['campaign_participate_address']=$participate_details_info->participate_address;
                                    $campaign_participate_data['participate_prize_amount']=$select_campaign->campaign_prize_amount;

                                    $campaign_participate_data['campaign_participate_longitude']= isset($answerinfo['campaign_participate_longitude']) ? $answerinfo['campaign_participate_longitude'] : '';
                                    $campaign_participate_data['campaign_participate_latitude'] = isset( $answerinfo['campaign_participate_latitude'] ) ? $answerinfo['campaign_participate_latitude'] : '';

                                    $campaign_participate_data['disclose_name']= isset($answerinfo['disclose_name']) && (($answerinfo['disclose_name']) == '1') ? 1 : 0;
                                    $campaign_participate_data['permission_for_analysis']= isset($answerinfo['permission_for_analysis']) && (($answerinfo['permission_for_analysis']) == '1') ? 1 : 0;
                                    $campaign_participate_data['campaign_participate_status']=1;
                                    $campaign_participate_data['campaign_participate_updated_by']=$surveyer_info->id;
                                    $campaign_participate_data['updated_at']=$now;



                                    // $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$campaigninfo['participate_mobile'])->first();

                                    if(!empty($campaign_participate_info)){

                                        $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                                    }else{

                                        $campaign_participate_data['created_at']=$now;
                                        $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->insert($campaign_participate_data);

                                        #02-09-2020
                                        $gift_info= \App\Gift::where('gift_status',1)
                                                            // ->where('is_virtual', 0)
                                                            ->where('gift_campaign_id', $campaign_id)
                                                            ->first();

                                        if(!empty($gift_info)){

                                            $data['earn_paid_user_type']='participate';
                                            $data['earn_paid_participate_id']=$participate_details_info->id;
                                            $data['earn_paid_participate_mobile']=$participate_mobile;
                                            $data['participate_paid_points']=$gift_info->gift_points;
                                            $data['earn_paid_date']=date('Y-m-d');
                                            $data['earn_paid_payment_type']='gift';
                                            $data['request_gift_id']=$gift_info->id;
                                            $data['earn_paid_campaign_id']=$campaign_id;
                                            $data['earn_paid_amount']=!empty($gift_info->gift_amount)? $gift_info->gift_amount : 0;
                                            $data['payment_transaction_id']='';
                                            $data['earn_paid_for']='Paid campaign gift';
                                            $data['earn_paid_description']='Paid campaign gift';
                                            $data['earn_paid_status']= 1;
                                            $data['earn_paid_created_by'] = \Auth::user()->id;
                                            $data['earn_paid_updated_by'] = \Auth::user()->id;
                                            $data['created_at'] = $now;
                                            $data['updated_at'] = $now;

                                            $insert=\DB::table('earn_paid_tbl')->insert($data);

                                            if(!$insert ){
                                                $error=1;
                                            }
                                            \App\System::EventLogWrite('update,earn_paid_tbl',json_encode($data));


                                        }
                                        #02-09-2020 end


                                    }


                                    if(!$campaign_participate_insertOrUpdate){
                                        $error=1;
                                    }

                                    \App\System::ApiEventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                                }


                                if(!isset($error)){
                                    \DB::commit();


                                }else{
                                    \DB::rollback();
                                    throw new Exception("Error Processing Request", 1);
                                }


                            });

                            $response["participate_mobile"]= $participate_mobile_no;
                            $response["campaign_participate_anonymous"]=  $campaign_participate_anonymous;

                            $response["success"]= [
                                "statusCode"=> 200,
                                "successMessage"=> "Participate add and assign to camapaigin  successfully.",
                                "serverReferenceCode"=>$now
                            ];


                            \App\System::APILogWrite(\Request::all(),$response);
                            return \Response::json($response);



                        }else{

                            $response["errors"]= [
                                    "statusCode"=> 403,
                                    "errorMessage"=> "Invalid campaign",
                                    "serverReferenceCode"=> $now
                                ];

                            \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                            return \Response::json($response);
                        }


                    }


            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User or invalid campaign or invalid question",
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
    ## QuestionAnswerStore
    *********************************************/

    public function QuestionAnswerStore(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');
            $answerinfo = \Request::input('answerinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';



            if(!empty($userinfo) && !empty($campaigninfo)  && !empty($answerinfo)){

                $surveyer_mobile=$userinfo['surveyer_mobile'];
                $campaign_id=$answerinfo['answer_campaign_id'];
                $participate_mobile=isset($campaigninfo['participate_mobile'])? $campaigninfo['participate_mobile'] : '';
                $campaign_participate_anonymous=isset($campaigninfo['campaign_participate_anonymous'])? $campaigninfo['campaign_participate_anonymous'] : '';
                $question_position = $answerinfo['answer_question_position'];


                $question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->first();
                $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();
                $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('campaign_participate_mobile',$participate_mobile)->where('participate_campaign_id',$campaign_id)->first();

                // $campaign_participate_anonymous_info = \DB::table('campaign_participate_tbl')->where('campaign_participate_anonymous', $campaign_participate_anonymous)->where('participate_campaign_id', $campaign_id)->first();

                $select_surveyer = \DB::table('surveyer_tbl')
                                ->where('surveyer_tbl.surveyer_mobile', $surveyer_mobile)
                                ->join('users', 'users.surveyer_id', '=', 'surveyer_tbl.id')
                                ->select('surveyer_tbl.*', 'users.id AS user_id')
                                ->first();

                if(!empty($select_surveyer)){

                    if(!empty($question_info) && !empty($participate_info) &&  !empty($campaign_participate_info)){


                        // $total_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                        $participate_mobile = $campaigninfo['participate_mobile'];

                        // $success = \DB::transaction(function () use($total_question, $participate_mobile, $campaigninfo, $answerinfo, $userinfo, $accessinfo, $question_info, $now, $imei_no, $surveyer_mobile, $select_surveyer) {
                        $success = \DB::transaction(function () use($participate_mobile, $campaigninfo, $answerinfo, $userinfo, $accessinfo, $question_info, $now, $imei_no, $surveyer_mobile, $select_surveyer) {

                            $campaign_id = $answerinfo['answer_campaign_id'];
                            $question_position = $answerinfo['answer_question_position'];


                                $surveyer_id = isset($select_surveyer->id)? $select_surveyer->id : '';
                                $user_id = isset($select_surveyer->user_id)? $select_surveyer->user_id : '';

                                $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
                                $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                                $all_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();

                                $question_id = $select_question->id;
                                $question_points = $select_question->question_points;

                                $question_answer_data['answer_campaign_id']=$campaign_id;
                                $question_answer_data['answer_surveyer_id']=$surveyer_id;
                                $question_answer_data['answer_question_id']=$question_id;

                                $question_answer_data['answer_participate_mobile'] = $participate_mobile;
                                $question_answer_data['question_answer_type'] = $select_question->question_type;
                                $question_answer_data['question_answer_title']= $select_question->question_title;
                                // $question_answer_data['question_answer_title'] = $answerinfo['question_answer_title'];
                                $question_answer_data['question_answer_option_1'] = $answerinfo['question_option_1'];
                                $question_answer_data['question_answer_option_2'] = $answerinfo['question_option_2'];
                                $question_answer_data['question_answer_option_3'] = $answerinfo['question_option_3'];
                                $question_answer_data['question_answer_option_4'] = $answerinfo['question_option_4'];

                                $question_answer_data['question_answer_option_5'] = isset($answerinfo['question_option_5'])? $answerinfo['question_option_5'] : '';
                                $question_answer_data['question_answer_option_6'] = isset($answerinfo['question_option_6'])? $answerinfo['question_option_6'] : '';
                                $question_answer_data['question_answer_option_7'] = isset($answerinfo['question_option_7'])? $answerinfo['question_option_7'] : '';
                                $question_answer_data['question_answer_option_8'] = isset($answerinfo['question_option_8'])? $answerinfo['question_option_8'] : '';
                                $question_answer_data['question_answer_option_9'] = isset($answerinfo['question_option_9'])? $answerinfo['question_option_9'] : '';
                                $question_answer_data['question_answer_option_10'] = isset($answerinfo['question_option_10'])? $answerinfo['question_option_10'] : '';
                                $question_answer_data['question_answer_option_11'] = isset($answerinfo['question_option_11'])? $answerinfo['question_option_11'] : '';
                                $question_answer_data['question_answer_text_value'] = isset($answerinfo['question_answer_text_value'])? $answerinfo['question_answer_text_value'] : '';

                                // $question_answer_data['question_answer_text_value'] = $answerinfo['question_option_new'];
                                $question_answer_data['question_answer_status'] = 0;
                                $question_answer_data['question_answer_updated_by']=$user_id;
                                $question_answer_data['updated_at']=$now;

                                $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_mobile',$participate_mobile)->first();

                                if(!empty($question_answer_info)){

                                    $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                                }else{


                                    $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->first();

                                    if(!empty($participate_info) && !empty($question_points)){

                                        $participate_points=($participate_info->participate_total_earn_points)+($select_question->question_points);

                                        $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',$participate_mobile)->update(array( 'participate_total_earn_points' => $participate_points));

                                        if(!$participate_point_update){
                                            $error=1;
                                        }
                                    }

                                    $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                                }


                                $last_question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->orderby('question_position','desc')->first();

                                if(($last_question_info->id) == ($question_info->id)){


                                    if(!empty($participate_mobile)){

                                        $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',$participate_mobile)->update(array( 'complete_participation' => '1'));

                                    }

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
                            "successMessage"=> "Question Answer Successfully.",
                            "serverReferenceCode"=>$now
                        ];


                        \App\System::APILogWrite(\Request::all(),$response);
                        return \Response::json($response);

                    // }elseif(!empty($question_info) && !empty($campaign_participate_anonymous_info)){
                    }elseif(!empty($question_info)){

                        // $total_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();

                        // $success = \DB::transaction(function () use($total_question, $participate_mobile, $campaigninfo, $answerinfo, $userinfo, $accessinfo, $question_info, $now, $imei_no, $surveyer_mobile, $campaign_participate_anonymous) {
                        $success = \DB::transaction(function () use($participate_mobile, $campaigninfo, $answerinfo, $userinfo, $accessinfo, $question_info, $now, $imei_no, $surveyer_mobile, $campaign_participate_anonymous) {

                            $campaign_id = $answerinfo['answer_campaign_id'];
                            $question_position = $answerinfo['answer_question_position'];

                                $select_surveyer = \DB::table('surveyer_tbl')
                                    ->where('surveyer_tbl.surveyer_mobile',$surveyer_mobile)
                                    ->join('users', 'users.surveyer_id', '=', 'surveyer_tbl.id')
                                    ->select('surveyer_tbl.*', 'users.id AS user_id')
                                    ->first();
                                $surveyer_id = isset($select_surveyer->id)? $select_surveyer->id : '';
                                $user_id = isset($select_surveyer->user_id)? $select_surveyer->user_id : '';


                                $select_surveyer = \DB::table('surveyer_tbl')->where('id',$surveyer_id)->where('surveyer_status','1')->orderby('id','desc')->first();
                                $select_campaign = \DB::table('campaign_tbl')->where('id',$campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();
                                $select_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                                // $all_question = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();

                                $question_id = $select_question->id;

                                $question_answer_data['answer_campaign_id']=$campaign_id;
                                $question_answer_data['answer_surveyer_id']=$surveyer_id;
                                $question_answer_data['answer_question_id']=$question_id;

                                // $question_answer_data['answer_participate_mobile'] = $participate_mobile;
                                // $question_answer_data['answer_participate_anonymous'] = $imei_no.date('Y-m-d H');
                                $question_answer_data['answer_participate_anonymous'] = $campaign_participate_anonymous;
                                $question_answer_data['question_answer_type'] = $select_question->question_type;
                                $question_answer_data['question_answer_title']= $select_question->question_title;
                                $question_answer_data['question_answer_option_1'] = $answerinfo['question_option_1'];
                                $question_answer_data['question_answer_option_2'] = $answerinfo['question_option_2'];
                                $question_answer_data['question_answer_option_3'] = $answerinfo['question_option_3'];
                                $question_answer_data['question_answer_option_4'] = $answerinfo['question_option_4'];

                                $question_answer_data['question_answer_option_5']= isset($answerinfo['question_option_5'])? $answerinfo['question_option_5'] : '';
                                $question_answer_data['question_answer_option_6']= isset($answerinfo['question_option_6'])? $answerinfo['question_option_6'] : '';
                                $question_answer_data['question_answer_option_7']= isset($answerinfo['question_option_7'])? $answerinfo['question_option_7'] : '';
                                $question_answer_data['question_answer_option_8']= isset($answerinfo['question_option_8'])? $answerinfo['question_option_8'] : '';
                                $question_answer_data['question_answer_option_9']= isset($answerinfo['question_option_9'])? $answerinfo['question_option_9'] : '';
                                $question_answer_data['question_answer_option_10']= isset($answerinfo['question_option_10'])? $answerinfo['question_option_10'] : '';
                                $question_answer_data['question_answer_option_11']= isset($answerinfo['question_option_11'])? $answerinfo['question_option_11'] : '';
                                $question_answer_data['question_answer_text_value']= isset($answerinfo['question_answer_text_value'])? $answerinfo['question_answer_text_value'] : '';

                                // $question_answer_data['question_answer_text_value'] = $answerinfo['question_option_new'];
                                $question_answer_data['question_answer_status'] = 0;
                                $question_answer_data['question_answer_updated_by']=$user_id;
                                $question_answer_data['updated_at']=$now;

                                // $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_anonymous',$imei_no.date('Y-m-d H'))->first();

                                $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$campaign_id)->where('answer_participate_anonymous',$campaign_participate_anonymous)->first();

                                if(!empty($question_answer_info)){

                                    $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                                }else{

                                    $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                                }


                                /*$last_question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->orderby('question_position','desc')->first();

                                if(($last_question_info->id) == ($question_info->id)){


                                    // $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_anonymous',$imei_no.date('Y-m-d H'))->update(array( 'complete_participation' => '1'));
                                    $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$campaign_id)->where('campaign_participate_anonymous',$campaign_participate_anonymous)->update(array( 'complete_participation' => '1'));


                                }*/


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
                            "successMessage"=> "Question Answer Successfully.",
                            "serverReferenceCode"=>$now
                        ];


                        \App\System::APILogWrite(\Request::all(),$response);
                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid question or invalid participate or please assign participate to campaign",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                        return \Response::json($response);
                    }


                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Surveyer Info",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Surveyer Info',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User or invalid campaign or invalid question",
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
    ## requesterRegistration
    *********************************************/

    public function requesterRegistration(){
        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($userinfo)){

                $requester_mobile=$userinfo['requester_mobile'];

                if(is_numeric($requester_mobile) && strlen($requester_mobile) == 11){


                    $requester_info =\App\Requester::where('requester_mobile',$requester_mobile)->first();

                    if(empty($requester_info)){

                        $success = \DB::transaction(function () use($requester_info, $now, $requester_mobile, $accessinfo, $userinfo, $imei_no) {

                            $requester_profile_image='';
                            $image_type='requester';

                            $requester_name=$userinfo['requester_name'];

                            $slug=explode(' ', strtolower($userinfo['requester_name']));
                            $requester_name_slug=implode('-', $slug);
                            $data['requester_name_slug']=$requester_name_slug;


                            if(!empty($requester_info)){

                                $requester_profile_image= isset($requester_info->requester_profile_image)?$requester_info->requester_profile_image : '';

                            }
                            else{
                                $requester_profile_image='';
                            }


                            $data['requester_name']=$userinfo['requester_name'];
                            $data['requester_name_slug']=$requester_name_slug;
                            $data['requester_email']=$userinfo['requester_email'];
                            $data['requester_mobile']=$userinfo['requester_mobile'];
                            $data['requester_join_date']=$userinfo['requester_join_date'];
                            $data['requester_district']=$userinfo['requester_district'];
                            $data['requester_post_code']=$userinfo['requester_post_code'];
                            $data['requester_address']=$userinfo['requester_address'];
                            $data['requester_nid']=$userinfo['requester_nid'];
                            $data['requester_profile_image']=$requester_profile_image;
                            $data['requester_status']=0;
                            $data['created_at']=$now;
                            $data['updated_at']=$now;


                            $requester_insert=\App\Requester::insertGetId($data);


                            $login_data['name']=ucwords($userinfo['requester_name']);
                            $login_data['name_slug']=$requester_name_slug;
                            $login_data['user_type']='app';
                            $login_data['user_role']='requester';
                            $login_data['user_imei_info']=$imei_no;
                            $login_data['email']=$userinfo['requester_email'];
                            $login_data['user_mobile']=$userinfo['requester_mobile'];
                            $login_data['user_profile_image']=$requester_profile_image;
                            $login_data['requester_id']=$requester_insert;
                            $login_data['login_status']='0';
                            $login_data['status']='active';
                            $login_data['password']=bcrypt($userinfo['password']);
                            $login_data['plain_password']=$userinfo['password'];


                            $login_data_info = \App\User::where('user_imei_info',$imei_no)->first();

                            $login_data_mobile_info=\App\User::where('user_mobile',$requester_mobile)->first();
                            if(!empty($login_data_mobile_info)){
                                $login_data_insert=\App\User::where('user_mobile',$requester_mobile)->update($login_data);
                            /*}else if(!empty($login_data_info)){

                                $login_data_insert=\DB::table('users')->where('user_imei_info',$imei_no)->update($login_data);*/
                            }else{

                                $login_data_insert=\DB::table('users')->insertGetId($login_data);
                            }

                            $participate_registration_confirm=array(
                                'participate_name' => $userinfo['requester_name'],
                                'participate_name_slug' => $requester_name_slug,
                                'participate_email' => $userinfo['requester_email'],
                                'participate_mobile' =>$userinfo['requester_mobile'],
                                'participate_status' => 1,
                                'participate_age' => $userinfo['requester_age'],
                                'participate_join_date' =>$userinfo['requester_join_date'],
                                'participate_district' => $userinfo['requester_district'],
                                'participate_post_code' => $userinfo['requester_post_code'],
                                'participate_address' =>$userinfo['requester_address'],
                                'participate_nid' => $userinfo['requester_nid'],
                                'participate_gender' => $userinfo['requester_gender'],
                                'participate_religion' => $userinfo['requester_religion'],
                                'participate_occupation' => $userinfo['requester_occupation'],
                                'participate_zone' => $userinfo['requester_zone'],
                                'participate_profile_image' => $requester_profile_image,
                                'participate_updated_by' => $requester_insert,
                                'updated_at' => $now,
                            );


                            $participate_info =  \App\Participate::where('participate_mobile',$userinfo['requester_mobile'])->first();

                            if(empty($participate_info)){

                                $participate_registration_info=\DB::table('participate_tbl')->insertGetId($participate_registration_confirm);


                            }else{

                                $participate_registration_info=\DB::table('participate_tbl')->where('participate_mobile',$userinfo['requester_mobile'])->update($participate_registration_confirm);
                            }




                            if(!$requester_insert || !$login_data_insert || !$participate_registration_info){
                                $error=1;
                            }

                            if(!isset($error)){
                                \App\System::ApiEventLogWrite('insert,requester_tbl',json_encode($data));
                                \App\System::ApiEventLogWrite('insert,participate_tbl',json_encode($participate_registration_confirm));
                                \App\System::ApiEventLogWrite('insert,users',json_encode($login_data));
                                \DB::commit();
                            }else{
                                \DB::rollback();
                                throw new Exception("Error Processing Request", 1);
                            }

                        });



                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Requester Created Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $requester_info =\App\Requester::where('requester_mobile',$requester_mobile)->first();

                        $response["requester_info"]=$requester_info;


                        \App\Api::ResponseLogWrite('Requester Created Successfully',json_encode($response));
                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Already you are registerd.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Invalid Mobile Number.',json_encode($response));

                        return \Response::json($response);
                    }



                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Mobile Number.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Mobile Number.',json_encode($response));

                    return \Response::json($response);
                }


            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "IMEI Number or Access Token is invalid",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('IMEI Number or Access Token is invalid',json_encode($response));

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
    ## requesterUpdate
    *********************************************/

    public function requesterUpdate(){
        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($userinfo)){

                $requester_mobile=$userinfo['requester_mobile'];


                if(is_numeric($requester_mobile) && strlen($requester_mobile) == 11){


                    $requester_info =\App\Requester::where('requester_mobile',$requester_mobile)->first();

                    if(!empty($requester_info)){


                            $image_type='requester';

                            $requester_name=$userinfo['requester_name'];

                            $slug=explode(' ', strtolower($userinfo['requester_name']));
                            $requester_name_slug=implode('-', $slug);
                            $data['requester_name_slug']=$requester_name_slug;


                            $requester_profile_image= isset($requester_info->requester_profile_image)?$requester_info->requester_profile_image : '';


                            $data['requester_name']=$userinfo['requester_name'];
                            $data['requester_name_slug']=$requester_name_slug;
                            $data['requester_email']=$userinfo['requester_email'];
                            $data['requester_district']=$userinfo['requester_district'];
                            $data['requester_post_code']=$userinfo['requester_post_code'];
                            $data['requester_address']=$userinfo['requester_address'];
                            $data['requester_nid']=$userinfo['requester_nid'];
                            $data['requester_profile_image']=$requester_profile_image;
                            $data['requester_status']=0;
                            $data['updated_at']=$now;

                            $requester_insert=\App\Requester::where('requester_mobile',$userinfo['requester_mobile'])->update($data);


                            $login_data['name']=ucwords($userinfo['requester_name']);
                            $login_data['name_slug']=$requester_name_slug;
                            // $login_data['user_type']='app';
                            // $login_data['user_role']='requester';
                            // $login_data['email']=$userinfo['requester_email'];
                            $login_data['user_profile_image']=$requester_profile_image;
                            // $login_data['requester_id']=$requester_info->id;
                            $login_data['updated_at']=$now;



                            $login_data_info = \App\User::where('user_mobile',$userinfo['requester_mobile'])->first();


                            $login_data_insert=\DB::table('users')->where('user_mobile',$userinfo['requester_mobile'])->update($login_data);


                            $participate_registration_confirm=array(
                                'participate_name' => $userinfo['requester_name'],
                                'participate_name_slug' => $requester_name_slug,
                                'participate_email' => $userinfo['requester_email'],
                                'participate_age' => $userinfo['requester_age'],
                                'participate_district' => $userinfo['requester_district'],
                                'participate_post_code' => $userinfo['requester_post_code'],
                                'participate_address' =>$userinfo['requester_address'],
                                'participate_nid' => $userinfo['requester_nid'],
                                'participate_gender' => $userinfo['requester_gender'],
                                'participate_religion' => $userinfo['requester_religion'],
                                'participate_occupation' => $userinfo['requester_occupation'],
                                'participate_zone' => $userinfo['requester_zone'],
                                'participate_profile_image' => $requester_profile_image,
                                'updated_at' => $now,
                            );


                            $participate_info =  \App\Participate::where('participate_mobile',$userinfo['requester_mobile'])->first();


                                $participate_registration_info=\DB::table('participate_tbl')->where('participate_mobile',$userinfo['requester_mobile'])->update($participate_registration_confirm);

                                \App\System::ApiEventLogWrite('update,requester_tbl',json_encode($data));
                                \App\System::ApiEventLogWrite('update,participate_tbl',json_encode($participate_registration_confirm));
                                \App\System::ApiEventLogWrite('update,users',json_encode($login_data));





                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Requester Updated Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $requester_info =\App\Requester::where('requester_mobile',$requester_mobile)->first();

                        $response["requester_info"]=$requester_info;


                        \App\Api::ResponseLogWrite('Requester Updated Successfully',json_encode($response));
                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Mobile Number.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Invalid Mobile Number.',json_encode($response));

                        return \Response::json($response);
                    }



                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Mobile Number.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Mobile Number.',json_encode($response));

                    return \Response::json($response);
                }


            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "IMEI Number or Access Token is invalid",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('IMEI Number or Access Token is invalid',json_encode($response));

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
    ## getRequesterInfo
    *********************************************/

    public function getRequesterInfo(){


        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($userinfo)){

                $requester_mobile=$userinfo['requester_mobile'];

                $get_requester_info = Cache::remember('requester_info_details_'. $requester_mobile, 10, function () use($requester_mobile, $now) {

                    $requester_info=\DB::table('requester_tbl')
                    ->where('requester_mobile', $requester_mobile)
                    ->first();

                    if( !empty($requester_info)){


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Get Requester Info Successfully.",
                            "serverReferenceCode"=>$now
                        ];

                        $response["requesterinfo"]=$requester_info;

                        \App\System::APILogWrite(\Request::all(),$response);
                        return \Response::json($response);

                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Requester Info",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Requester Info',json_encode($response));

                        return \Response::json($response);
                    }

                });

                return $get_requester_info;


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
    ## requesterAllContentCountdown
    *********************************************/

    public function requesterAllContentCountdown(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(!empty($userinfo)){

                $campaign_id=$userinfo['campaign_id'];
                $requester_id=$userinfo['requester_id'];

                $get_requester_all_content_info = Cache::remember('requester_all_content_info_details_'. $campaign_id, 10, function () use($campaign_id, $requester_id, $now) {

                    if(isset($campaign_id)){

                        $assign_surveyer_info =  \App\SurveyerAssign::where('assign_campaign_id', $campaign_id)->get();

                        $total_assign_surveyer =  \App\SurveyerAssign::where('assign_campaign_id', $campaign_id)->count();

                        $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)->count();

                        $total_valid_participate =  \App\CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('complete_participation', "1")->count();


                        $numberOfQuestions = \DB::table('question_answer_tbl')
                            ->where('answer_campaign_id', $campaign_id)
                            ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
                            ->groupBy('answer_question_id','question_answer_title')
                            ->get();


                        $all_content =  \App\QuestionAnswer::where('question_answer_tbl.answer_campaign_id', $campaign_id)
                            // ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_surveyer_id', '=', 'question_answer_tbl.answer_surveyer_id')
                            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                            ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                            ->orderBy('question_answer_tbl.id','DESC')
                            // ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
                            ->select('question_answer_tbl.id AS question_answer_id',
                             'campaign_tbl.campaign_name' ,
                             'campaign_tbl.campaign_category' ,
                             'campaign_tbl.campaign_title' ,
                             'campaign_tbl.campaign_requester_name' ,
                             'campaign_tbl.campaign_start_date' ,
                             'campaign_tbl.campaign_end_date' ,
                             'campaign_tbl.campaign_cost_for_surveyer' ,
                             'campaign_tbl.campaign_prize_amount' ,
                             'campaign_tbl.campaign_physical_prize' ,
                             'campaign_tbl.campaign_total_num_of_zone' ,
                             'campaign_tbl.campaign_description' ,
                             'campaign_tbl.campaign_for' ,
                             'campaign_tbl.campaign_published_status' ,
                             'campaign_tbl.campaign_payment_status' ,
                             'campaign_tbl.campaign_status' ,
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
                             'question_answer_tbl.*')
                            ->get();

                        $response["total_assign_surveyer"]=$total_assign_surveyer;
                        $response["total_participate"]=$total_participate;
                        $response["total_valid_participate"]=$total_valid_participate;
                        $response["numberOfQuestions"]=$numberOfQuestions;
                        $response["all_content"]=$all_content;

                    }

                    $response['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_id', $requester_id)->get();

                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Question Answer Successfully.",
                        "serverReferenceCode"=>$now
                    ];


                    \App\System::APILogWrite(\Request::all(),$response);
                    return \Response::json($response);

                });

                return $get_requester_all_content_info;

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User or invalid campaign",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User or invalid campaign',json_encode($response));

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
    ## getRequesterAllSingleQuestionAnswer
    *********************************************/

    public function getRequesterAllSingleQuestionAnswer(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(!empty($userinfo)){

                $campaign_id=$userinfo['campaign_id'];
                $requester_id=$userinfo['requester_id'];
                $answer_question_id=$userinfo['answer_question_id'];

                $total_content= \DB::table('question_answer_tbl')
                    ->where('answer_question_id',$answer_question_id)->count();
                $response['total_content'] = $total_content;

                $question_answer_option_1 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_1','!=', '')->count();
                $response['question_answer_option_1'] = $question_answer_option_1;

                $question_answer_option_2 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_2','!=', '')->count();
                $response['question_answer_option_2'] = $question_answer_option_2;


                $question_answer_option_3 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_3','!=', '')->count();
                $response['question_answer_option_3'] = $question_answer_option_3;


                $question_answer_option_4 = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_4','!=', '')->count();
                $response['question_answer_option_4'] = $question_answer_option_4;


                $response['question_answer_option_5'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_5','!=', '')->count();

                $response['question_answer_option_6'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_6','!=', '')->count();

                $response['question_answer_option_7'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_7','!=', '')->count();

                $response['question_answer_option_8'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_8','!=', '')->count();

                $response['question_answer_option_9'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_9','!=', '')->count();

                $response['question_answer_option_10'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_10','!=', '')->count();

                $response['question_answer_option_11'] = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_option_11','!=', '')->count();


                $question_answer_text_value = \DB::table('question_answer_tbl')->where('answer_question_id', $answer_question_id)->where('question_answer_text_value','!=', '')->count();
                $response['question_answer_text_value'] = $question_answer_text_value;

                $all_content= \DB::table('question_answer_tbl')
                    ->where('answer_question_id',$answer_question_id)
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                    ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                    ->orderBy('question_answer_tbl.id','DESC')
                    ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
                    ->get();

                $response['all_content'] = $all_content;



                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Question Answer Successfully.",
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

                \App\Api::ResponseLogWrite('Invalid User or invalid campaign',json_encode($response));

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
    ## RequesterCampaignList
    *********************************************/

    public function RequesterCampaignList(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if(!empty($userinfo)){

                $requester_id=$userinfo['requester_id'];

                $response['all_campaign_list'] =  \App\Campaign::where('campaign_tbl.campaign_requester_id',$requester_id)
                                                                ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                                                                ->select('campaign_tbl.*','category_tbl.category_name','category_tbl.id AS category_id')
                                                                ->orderby('campaign_tbl.id','desc')
                                                                ->get();

                $response['all_payment_list']= \App\CampaignPayment::where('payment_requester_id',$requester_id)->orderBy('id','DESC')->get();

                $response['requester_info'] =  \App\Requester::where('id', $requester_id)->orderby('id','desc')->first();


                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get Requester All Successfully.",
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

                \App\Api::ResponseLogWrite('Invalid User or invalid campaign',json_encode($response));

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
    ## anonymousQuestionAnswerStore
    *********************************************/

    public function anonymousQuestionAnswerStore(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $campaigninfo = \Request::input('campaigninfo');
            $questionanswerinfo = \Request::input('questionanswerinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            if( !empty($accessinfo) &&  !empty($campaigninfo) &&  !empty($questionanswerinfo)){

                $campaign_participate_anonymous = isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $answer_campaign_id=$campaigninfo['campaign_id'];

                $question_position=$questionanswerinfo['question_position'];

                $current_question_info = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();

                // $total_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->select(DB::raw('count(*) as user_count'))->get();


                // $success = \DB::transaction(function () use($campaign_participate_anonymous, $current_question_info, $question_position, $total_question, $answer_campaign_id, $questionanswerinfo, $now) {
                $success = \DB::transaction(function () use($campaign_participate_anonymous, $current_question_info, $question_position, $answer_campaign_id, $questionanswerinfo, $now) {


                    $select_campaign = \DB::table('campaign_tbl')->where('id',$answer_campaign_id)->where('campaign_status','1')->orderby('id','desc')->first();

                    // $select_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_position',$question_position)->where('question_status','1')->orderby('id','desc')->first();
                    $select_question = $current_question_info;

                    $all_question = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();


                    if(!empty($select_question)){

                        $question_id = $select_question->id;

                        $campaign_participate_data['participate_campaign_id']=$answer_campaign_id;
                        $campaign_participate_data['participate_campaign_name']=$select_campaign->campaign_name;
                        $campaign_participate_data['campaign_participate_anonymous']=$campaign_participate_anonymous;
                        /*$campaign_participate_data['campaign_participate_occupation']="";
                        $campaign_participate_data['campaign_participate_age']="";
                        $campaign_participate_data['campaign_participate_district']="";
                        $campaign_participate_data['campaign_participate_post_code']="";
                        $campaign_participate_data['campaign_participate_zone']="";
                        $campaign_participate_data['campaign_participate_address']="";*/

                        $campaign_participate_data['campaign_participate_longitude']= isset($campaigninfo['campaign_participate_longitude']) ? $campaigninfo['campaign_participate_longitude'] : '';
                        $campaign_participate_data['campaign_participate_latitude'] = isset( $campaigninfo['campaign_participate_latitude'] ) ? $campaigninfo['campaign_participate_latitude'] : '';
                        $campaign_participate_data['disclose_name']=1;
                        $campaign_participate_data['campaign_participate_status']=1;
                        $campaign_participate_data['updated_at']=$now;
                        $campaign_participate_data['permission_for_analysis']= isset($campaigninfo['permission_for_analysis']) && (($campaigninfo['permission_for_analysis']) == '1') ? 1 : 0;

                        $campaign_participate_info = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_anonymous',$campaign_participate_anonymous)->first();

                        if(!empty($campaign_participate_info)){

                            $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->where('id',$campaign_participate_info->id)->update($campaign_participate_data);

                        }else{

                            $campaign_participate_data['created_at']=$now;

                            $campaign_participate_insertOrUpdate = \App\CampaignParticipate::updateOrCreate(
                                [
                                    'campaign_participate_anonymous' => $campaign_participate_anonymous,
                                ],
                                $campaign_participate_data
                            );
                            // $campaign_participate_insertOrUpdate=\DB::table('campaign_participate_tbl')->updateOrCreate($campaign_participate_data);

                        }

                        if(!$campaign_participate_insertOrUpdate){
                            // $error=1;
                        }

                        if(!isset($error)){
                            \App\System::ApiEventLogWrite('insert,campaign_participate_tbl',json_encode($campaign_participate_data));
                        }


                        $question_answer_data['answer_campaign_id']=$answer_campaign_id;
                        $question_answer_data['answer_question_id']=$question_id;
                        $question_answer_data['answer_participate_anonymous']=$campaign_participate_anonymous; #new
                        $question_answer_data['question_answer_type']=$select_question->question_type;
                        $question_answer_data['question_answer_title']= $select_question->question_title;
                        // $question_answer_data['question_answer_title']=$questionanswerinfo['question_answer_title'];
                        $question_answer_data['question_answer_option_1']=$questionanswerinfo['question_option_1'];
                        $question_answer_data['question_answer_option_2']=$questionanswerinfo['question_option_2'];
                        $question_answer_data['question_answer_option_3']=$questionanswerinfo['question_option_3'];
                        $question_answer_data['question_answer_option_4']=$questionanswerinfo['question_option_4'];

                        $question_answer_data['question_answer_option_5'] = isset($questionanswerinfo['question_option_5'])? $questionanswerinfo['question_option_5'] : '';
                        $question_answer_data['question_answer_option_6'] = isset($questionanswerinfo['question_option_6'])? $questionanswerinfo['question_option_6'] : '';
                        $question_answer_data['question_answer_option_7'] = isset($questionanswerinfo['question_option_7'])? $questionanswerinfo['question_option_7'] : '';
                        $question_answer_data['question_answer_option_8'] = isset($questionanswerinfo['question_option_8'])? $questionanswerinfo['question_option_8'] : '';
                        $question_answer_data['question_answer_option_9'] = isset($questionanswerinfo['question_option_9'])? $questionanswerinfo['question_option_9'] : '';
                        $question_answer_data['question_answer_option_10'] = isset($questionanswerinfo['question_option_10'])? $questionanswerinfo['question_option_10'] : '';
                        $question_answer_data['question_answer_option_11'] = isset($questionanswerinfo['question_option_11'])? $questionanswerinfo['question_option_11'] : '';
                        $question_answer_data['question_answer_text_value'] = isset($questionanswerinfo['question_answer_text_value'])? $questionanswerinfo['question_answer_text_value'] : '';

                        // $question_answer_data['question_answer_text_value']=$questionanswerinfo['question_option_new'];
                        $question_answer_data['question_answer_status']=0;
                        $question_answer_data['updated_at']=$now;

                        $question_answer_info = \DB::table('question_answer_tbl')->where('answer_question_id',$question_id)->where('answer_campaign_id',$answer_campaign_id)->where('answer_participate_anonymous',$campaign_participate_anonymous)->first();

                        if(!empty($question_answer_info)){

                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->where('id',$question_answer_info->id)->update($question_answer_data);

                        }else{

                            $question_answer_insertOrUpdate=\DB::table('question_answer_tbl')->insert($question_answer_data);

                        }


                        $last_question_info = \DB::table('question_tbl')->where('question_campaign_id',$answer_campaign_id)->orderby('question_position','desc')->first();

                        if(($last_question_info->id) == ($select_question->id)){

                            $campaign_participation_complete = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_anonymous',$campaign_participate_anonymous)->update(array( 'complete_participation' => '1'));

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
    ## userImageUpload
    *********************************************/
    public function userImageUpload(Request $request){


        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            $file_name =$request->file('user_image');
            $user_mobile =$request->input('mobile');

            $user_info=\DB::table('users')->where('user_mobile',$user_mobile)->first();


            if(!empty($user_mobile) && !empty($user_info)){

                if(!empty($file_name)){

                    $date =date('Y_m_d_H_is');

                    $file_name =$request->file('user_image');
                    $mobile =$request->input('mobile');

                    $file = $_FILES["user_image"]['tmp_name'];
                    $ext = explode('.',$_FILES['user_image']['name']);
                    $file_ext   = array('jpg','png','gif','bmp','JPG','jpeg');
                    $post_ext   = end($ext);
                    $photo_size = $_FILES['user_image']['size'];
                    list($width, $height, $type, $attr)= getimagesize($file_name);

                    if((($width >=600) && ($height >= 600)) && (! in_array($post_ext, $file_ext)) && ($photo_size >= 3145728)){
                      return null;
                    }else{

                        if (!file_exists('images/user/userprofile/'))
                           mkdir('images/user/userprofile/', 0777, true);
                        $filename="user_image_".$date.'.jpg';
                        // $old_photoURL=url('/images/user/userprofile/'.$filename);




                        #ImageUpload
                        $image_wide = $request->file('user_image');
                        $img_location_wide=$image_wide->getRealPath();
                        $img_ext_wide=$image_wide->getClientOriginalExtension();
                        $final_image=\App\Admin::ApiUserImageUpload($img_location_wide,$mobile,$img_ext_wide);
                        $photoURL=url($final_image);

                        if(File::exists($user_info->user_profile_image))
                        {
                            unlink($user_info->user_profile_image);
                        }


                        /*$path =$request->file('user_image')->move(public_path("images/user/userprofile/"), $filename);
                        if(File::exists($user_info->user_profile_image))
                        {
                            unlink($user_info->user_profile_image);
                        }*/
                        // return $photoURL;
                    }


                    if(!empty($photoURL)){

                        $user_image_update_data=array(
                            'user_profile_image' => $photoURL,
                            'updated_at' => $now,
                        );

                        $user_image_update = \DB::table('users')->where('user_mobile',$user_mobile)->update($user_image_update_data);


                        $participate_image_update_data=array(
                            'participate_profile_image' => $photoURL,
                            'updated_at' => $now,
                        );
                        $participate_image_update = \DB::table('participate_tbl')->where('participate_mobile',$user_mobile)->update($participate_image_update_data);

                        if(($user_info->user_role) == "surveyer"){

                            $surveyer_image_update_data=array(
                                'surveyer_profile_image' => $photoURL,
                                'updated_at' => $now,
                            );
                            $surveyer_image_update = \DB::table('surveyer_tbl')->where('surveyer_mobile',$user_mobile)->update($surveyer_image_update_data);
                        }

                        if(($user_info->user_role) == "requester"){

                            $requester_image_update_data=array(
                                'requester_profile_image' => $photoURL,
                                'updated_at' => $now,
                            );

                            $requester_image_update = \DB::table('requester_tbl')->where('requester_mobile',$user_mobile)->update($requester_image_update_data);
                        }

                        $response['image_url']=\DB::table('users')->where('user_mobile',$user_mobile)->select('users.user_profile_image')->first();

                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Image Upload successfully.",
                            "serverReferenceCode"=>$now
                        ];


                        \App\Api::ResponseLogWrite('Image Upload successfully.',json_encode($response));
                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid image info.",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid image info.',json_encode($response));

                        return \Response::json($response);
                    }

                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Please upload image.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Please upload image.',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Please provide valid mobile no and upload image.",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Please provide valid mobile no and upload image.',json_encode($response));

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
    ## userIndentify
    *********************************************/
    public function userIndentify(){

        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $logininfo = \Request::input('userinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            if(isset($logininfo['user_mobile']) && !empty($logininfo['user_mobile'])){

                $user_mobile = $logininfo['user_mobile'];

                $get_user_identify_info = Cache::remember('user_identify_info_details_'. $user_mobile, 2, function () use($user_mobile, $now) {

                    $current_user_info=\DB::table('users')->where('user_mobile',$user_mobile)->select('users.id','users.name', 'users.email',  'users.user_mobile', 'users.district', 'users.nid', 'users.user_role', 'users.surveyer_id', 'users.requester_id')->first();

                    if(!empty($current_user_info)){

                            $response["success"]= [
                                "statusCode"=> 200,
                                "successMessage"=> "User found successfully.",
                                "serverReferenceCode"=>$now
                            ];

                            $response["logininfo"]= $current_user_info;


                            \App\Api::ResponseLogWrite('User found successfully.',json_encode($response));

                            return \Response::json($response);


                    }else{
                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid user.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('Invalid user.',json_encode($response));

                        return \Response::json($response);
                    }

                });

                return $get_user_identify_info;

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Please provide user mobile.",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Please provide user mobile',json_encode($response));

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
    ## getCampaignQuestionPointByParticipate
    *********************************************/

    public function getCampaignQuestionPointByParticipate(){

        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $all_point_details_info = array();

            if(isset($userinfo['participate_mobile']) && !empty($userinfo['participate_mobile'])){

                $participate_mobile=$userinfo['participate_mobile'];

                $get_CampaignQuestionPointByParticipate_info = Cache::remember('CampaignQuestionPointByParticipate_info_details_'. $participate_mobile, 10, function () use($participate_mobile, $all_point_details_info, $now) {

                    $participate_info=\DB::table('participate_tbl')
                        ->where('participate_mobile', $participate_mobile)
                        ->select(
                            'participate_tbl.participate_name',
                            'participate_tbl.participate_email',
                            'participate_tbl.participate_mobile',
                            'participate_tbl.participate_total_earn_points',
                            'participate_tbl.participate_total_paid_points',
                            'participate_tbl.participate_district',
                            'participate_tbl.participate_post_code',
                            'participate_tbl.participate_gender',
                            'participate_tbl.participate_religion',
                            'participate_tbl.participate_occupation',
                            'participate_tbl.participate_address'
                        )
                        ->first();

                    $participate_campaign_info_query= \DB::table('campaign_participate_tbl')
                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                        ->where('campaign_participate_tbl.campaign_participate_mobile',$participate_mobile)
                        ->select('campaign_tbl.*','campaign_participate_tbl.campaign_participate_mobile')
                        ->orderby('campaign_tbl.id', 'ASC');

                    $participate_campaign_info=$participate_campaign_info_query->get();

                    if(!empty($participate_campaign_info) && !empty($participate_info)){


                        if(!empty($participate_campaign_info) && count($participate_campaign_info) > 0){

                            foreach ($participate_campaign_info as $key => $campaign) {

                                $total_campaign_question_point = \DB::table('question_tbl')
                                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                                    ->where('question_tbl.question_campaign_id',$campaign->id)
                                    ->select('question_tbl.*','campaign_tbl.campaign_name')
                                    ->sum('question_tbl.question_points');

                                $total_campaign_question_earn_point = \DB::table('question_tbl')
                                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                                    ->join('question_answer_tbl', 'question_answer_tbl.answer_question_id', '=', 'question_tbl.id')
                                    ->where('question_tbl.question_campaign_id',$campaign->id)
                                    ->where('question_answer_tbl.answer_campaign_id',$campaign->id)
                                    ->where('question_answer_tbl.answer_participate_mobile',$participate_mobile)
                                    ->select(
                                        'campaign_tbl.campaign_name',
                                        'question_tbl.*',
                                        'question_answer_tbl.answer_participate_mobile',
                                        'question_answer_tbl.answer_participate_anonymous',
                                        'question_answer_tbl.question_answer_option_1',
                                        'question_answer_tbl.question_answer_option_2',
                                        'question_answer_tbl.question_answer_option_3',
                                        'question_answer_tbl.question_answer_option_4',
                                        'question_answer_tbl.question_answer_option_5',
                                        'question_answer_tbl.question_answer_option_6',
                                        'question_answer_tbl.question_answer_option_7',
                                        'question_answer_tbl.question_answer_option_8',
                                        'question_answer_tbl.question_answer_option_9',
                                        'question_answer_tbl.question_answer_option_10',
                                        'question_answer_tbl.question_answer_option_11',
                                        'question_answer_tbl.question_answer_text_value'
                                    )
                                    ->sum('question_tbl.question_points');


                                $point_details_info= array(
                                    'campaign_id' => isset($campaign->id)? $campaign->id : '',
                                    'campaign_name' => isset($campaign->campaign_name)? $campaign->campaign_name : '',
                                    'total_campaign_question_point' => $total_campaign_question_point,
                                    'total_campaign_question_earn_point' => $total_campaign_question_earn_point,
                                    'point_percent' => ($total_campaign_question_earn_point*100)/$total_campaign_question_point,
                                );

                                $all_point_details_info[] = $point_details_info;

                            }
                        }


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Get all campaign point info successfully.",
                            "serverReferenceCode"=>$now
                        ];


                        $response["num_of_campaign"]=isset($participate_campaign_info)? count($participate_campaign_info) : 0;

                        $response["participate_info"]=$participate_info;

                        $response["all_point_details_info"]=$all_point_details_info;

                        $response["participate_campaign_info"]=$participate_campaign_info;


                        \App\Api::ResponseLogWrite('Get campaign point info successfully.',json_encode($response));
                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Participate Or Camapign Info",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Participate Or Camapign Info',json_encode($response));

                        return \Response::json($response);
                    }

                });

                return $get_CampaignQuestionPointByParticipate_info;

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
    ## getParticipateLevel
    *********************************************/

    public function getParticipateLevel(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $all_select_campaign = array();
            $participate_level = 0 ;
            $participate_level_by = 10 ;

            if( !empty($userinfo)){

                $participate_mobile=$userinfo['participate_mobile'];

                $get_participate_level_info = Cache::remember('participate_level_info_details_'. $participate_mobile, 2, function () use($participate_mobile, $all_select_campaign, $participate_level, $participate_level_by, $now) {

                    $participate_info=\DB::table('participate_tbl')
                        ->where('participate_mobile', $participate_mobile)
                        ->select(
                            'participate_tbl.participate_name',
                            'participate_tbl.participate_email',
                            'participate_tbl.participate_mobile',
                            'participate_tbl.participate_total_earn_points',
                            'participate_tbl.participate_total_paid_points',
                            'participate_tbl.participate_district',
                            'participate_tbl.participate_post_code',
                            'participate_tbl.participate_gender',
                            'participate_tbl.participate_religion',
                            'participate_tbl.participate_occupation',
                            'participate_tbl.participate_address'
                        )
                        ->first();


                    $participate_campaign_info= \DB::table('campaign_participate_tbl')
                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                        ->where('campaign_participate_tbl.campaign_participate_mobile',$participate_mobile)
                        ->select('campaign_tbl.*','campaign_participate_tbl.campaign_participate_mobile')
                        ->orderby('campaign_tbl.id', 'ASC')
                        ->get();

                    if(!empty($participate_campaign_info)  && (count($participate_campaign_info) > 0) && !empty($participate_info)){


                        foreach ($participate_campaign_info as $key => $campaign) {

                            $all_select_campaign[] = $campaign->id;

                        }

                        $total_campaign_question = \DB::table('question_tbl')
                                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                                ->whereIn('question_tbl.question_campaign_id', $all_select_campaign)
                                ->select('question_tbl.*','campaign_tbl.campaign_name')
                                ->count();


                        $total_participate_question = \DB::table('question_tbl')
                                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                                ->join('question_answer_tbl', 'question_answer_tbl.answer_question_id', '=', 'question_tbl.id')
                                ->where('question_answer_tbl.answer_participate_mobile',$participate_mobile)
                                ->select(
                                    'campaign_tbl.campaign_name',
                                    'question_tbl.*',
                                    'question_answer_tbl.answer_participate_mobile',
                                    'question_answer_tbl.answer_participate_anonymous',
                                    'question_answer_tbl.question_answer_option_1',
                                    'question_answer_tbl.question_answer_option_2',
                                    'question_answer_tbl.question_answer_option_3',
                                    'question_answer_tbl.question_answer_option_4',
                                    'question_answer_tbl.question_answer_option_5',
                                    'question_answer_tbl.question_answer_option_6',
                                    'question_answer_tbl.question_answer_option_7',
                                    'question_answer_tbl.question_answer_option_8',
                                    'question_answer_tbl.question_answer_option_9',
                                    'question_answer_tbl.question_answer_option_10',
                                    'question_answer_tbl.question_answer_option_11',
                                    'question_answer_tbl.question_answer_text_value'
                                )
                                ->count();


                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Get participate level successfully.",
                            "serverReferenceCode"=>$now
                        ];



                        $response["total_participate_campaign"]=isset($participate_campaign_info)? count($participate_campaign_info) : 0;

                        $response["total_campaign_question"]=$total_campaign_question;

                        $response["total_participate_question"]=$total_participate_question;

                        $response["participate_level"] = (int)($total_participate_question/$participate_level_by);

                        $response["new_level_percent"] = ($total_participate_question%$participate_level_by)*$participate_level_by;

                        $response["participate_info"]=$participate_info;


                        \App\Api::ResponseLogWrite('Get participate level successfully.',json_encode($response));
                        return \Response::json($response);


                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid Participate Or Camapign Info",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid Participate Or Camapign Info',json_encode($response));

                        return \Response::json($response);
                    }


                });

                return $get_participate_level_info;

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
    ## getCategoryInfo
    *********************************************/
    public function getCategoryInfo(){

        $now=date('Y-m-d H:i:s');
        try{

            $accessinfo = \Request::input('accessinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $cache_key = 'get_category_info';

            $get_category_info = Cache::remember('get_category_info', 30, function() use($now){

                $category_details_info = array();

                $category_info=\App\Category::where('category_status', '1')->get();

                if(!empty($category_info)){
                	foreach ($category_info as $key => $value) {

                		$total_campaign =\App\Campaign::where('campaign_tbl.campaign_category', $value->id)->where('campaign_tbl.is_hidden_campaign', '0')->count();
                		$total_active_campaign =\App\Campaign::where('campaign_status',1)
                                                ->where('campaign_tbl.is_hidden_campaign', '0')
                                                ->where('campaign_tbl.campaign_category', $value->id)
                                                ->where('campaign_tbl.is_kiosk', 0)
                                                ->count();

                		$category_details_info[] = array(
                			'id' => $value->id,
                			'category_name' => $value->category_name,
                			'category_image' => $value->category_image,
                			'total_campaign' => $total_campaign,
                			'total_active_campaign' => $total_active_campaign
                		);

                	}
                }

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Category found successfully.",
                    "serverReferenceCode"=>$now
                ];

                $response["categoryinfo"]= $category_details_info;


                \App\Api::ResponseLogWrite('Category found successfully.',json_encode($response));

                return $response;

            });

            return \Response::json($get_category_info);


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
    ## getCategoryCampaignInfo
    *********************************************/

    public function getCategoryCampaignInfo(){

        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $categoryinfo = \Request::input('categoryinfo');

            if(!empty($categoryinfo)){

                $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';
                $category_id= $categoryinfo['category_id'];

	            if(!empty($category_id)){

                    $get_category_campaign_info = Cache::remember('category_campaign_info_details_'. $category_id, 5, function () use($category_id, $now) {

    	                $all_content= \App\Campaign::where('campaign_status',1)
                        ->where('campaign_tbl.campaign_category', $category_id)
    	                ->where('campaign_tbl.campaign_for','!=', 'surveyer')
                        ->where('campaign_tbl.is_kiosk','!=', '1')
                        ->where('campaign_tbl.is_hidden_campaign', '0')
                        ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
    	                ->select('campaign_tbl.id AS campaign_id','campaign_tbl.campaign_category','campaign_tbl.campaign_title','campaign_tbl.campaign_name','campaign_tbl.campaign_requester_name','campaign_tbl.campaign_start_date','campaign_tbl.campaign_end_date','campaign_tbl.campaign_image','campaign_tbl.campaign_description','campaign_tbl.campaign_target_user','campaign_tbl.campaign_for','campaign_tbl.campaign_status','campaign_tbl.is_disclose','category_tbl.category_name','category_tbl.id AS category_id')
    	                ->orderBy('campaign_tbl.id','DESC')
                        ->get();

    	                // $all_zone=\App\Zone::where('zone_status',1)->get();
    	                // $all_district=\App\Common::AllDistrict();

    	                $response["success"]= [
    	                    "statusCode"=> 200,
    	                    "successMessage"=> "Get all campaign successfully",
    	                    "serverReferenceCode"=>$now
    	                ];

    	                $response["campaign_info"]=$all_content;
    	                // $response["zone_info"]=$all_zone;
    	                // $response["district_info"]=$all_district;


    	                \App\Api::ResponseLogWrite('Get all campaign successfully',json_encode($response));
    	                return \Response::json($response);

                    });

                    return $get_category_campaign_info;

	            }else{

	                $response["errors"]= [
	                        "statusCode"=> 403,
	                        "errorMessage"=> "Category Id Required",
	                        "serverReferenceCode"=> $now
	                    ];

	                \App\Api::ResponseLogWrite('Category Id Required',json_encode($response));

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
    ## getCampaignSliderInfo
    *********************************************/

    public function getCampaignSliderInfo(){

        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $get_campaign_slider_info = Cache::remember('campaign_slider_info_details', 10, function () use($now) {

                $all_content= \App\Campaign::where('campaign_tbl.campaign_status',1)
                ->where('campaign_tbl.campaign_for','!=', 'surveyer')
                ->where('campaign_tbl.is_kiosk', 0)
                ->where('campaign_tbl.is_hidden_campaign', '0')
                ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                ->select('campaign_tbl.id AS campaign_id','campaign_tbl.campaign_category','campaign_tbl.campaign_title','campaign_tbl.campaign_name','campaign_tbl.campaign_image','category_tbl.id','category_tbl.category_name')
                ->orderBy('campaign_tbl.id','DESC')
                ->take(5)
                ->get();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get all active campaign successfully",
                    "serverReferenceCode"=>$now
                ];

                $response["campaign_info"]=$all_content;

                \App\Api::ResponseLogWrite('Get all campaign successfully',json_encode($response));
                return \Response::json($response);

            });

            return $get_campaign_slider_info;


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
    ## getGiftInfo
    *********************************************/

    public function getGiftInfo(){

        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $get_all_gift_info = Cache::remember('all_gift_details', 10, function () use($now) {

                $all_content= \App\Gift::where('gift_status',1)
                ->where('gift_campaign_id', NULL)
                ->select('id AS gift_id','gift_name','gift_points','gift_amount','gift_image','gift_details','gift_get')
                ->orderBy('id','DESC')
                // ->take(5)
                ->get();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get all gift successfully",
                    "serverReferenceCode"=>$now
                ];

                $response["gift_info"]=$all_content;

                \App\Api::ResponseLogWrite('Get all gift successfully',json_encode($response));
                return \Response::json($response);

            });

            return $get_all_gift_info;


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
    ## getParticipateGiftClaim
    *********************************************/

    public function getParticipateGiftClaim(Request $request){
        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            if(!empty($userinfo)){

                $imei_no = isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $access_token = isset($accessinfo['token']) ? trim($accessinfo['token']):'';
                $participate_mobile = $userinfo['participate_mobile'];
                $request_gift_id = $userinfo['request_gift_id'];
                $earn_paid_description = $userinfo['earn_paid_description'];

                $existing_participate_info=\DB::table('participate_tbl')->where('participate_mobile', $participate_mobile)->first();
                $gift_info= \App\Gift::where('gift_status',1)->where('id', $request_gift_id)->where('gift_campaign_id', NULL)->first();

                if(!empty($participate_mobile) && !empty($existing_participate_info) && !empty($gift_info)){

                    $gift_points= $gift_info->gift_points;
                    $participate_earn_points= $existing_participate_info->participate_total_earn_points;
                    $participate_paid_points= $existing_participate_info->participate_total_paid_points;
                    $participate_points= $participate_earn_points - $participate_paid_points;

                    if($participate_points >= $gift_points){

                        $success = \DB::transaction(function () use($request, $existing_participate_info, $gift_info, $participate_mobile, $request_gift_id, $earn_paid_description, $now){

                            $data['earn_paid_user_type']='participate';
                            $data['earn_paid_participate_id']=$existing_participate_info->id;
                            $data['earn_paid_participate_mobile']=$participate_mobile;
                            $data['participate_paid_points']=$gift_info->gift_points;
                            $data['earn_paid_date']=date('Y-m-d');
                            $data['earn_paid_payment_type']='gift';
                            $data['request_gift_id']=$request_gift_id;
                            $data['earn_paid_amount']=!empty($gift_info->gift_amount)? $gift_info->gift_amount : 0;
                            $data['payment_transaction_id']='';
                            $data['earn_paid_description']=$earn_paid_description;
                            $data['earn_paid_status']= 0;
                            $data['earn_paid_created_by'] = \Auth::user()->id;
                            $data['earn_paid_updated_by'] = \Auth::user()->id;
                            // $data['created_at'] = $now;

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

                            $success_message = "Congratulations!  You have successfully claimed ".(isset($gift_info->gift_name)? $gift_info->gift_name : '').". ".(isset($gift_info->gift_points)? $gift_info->gift_points : '') ." Points have been deducted from your account. Typically it requires " .(isset($gift_info->gift_get)? $gift_info->gift_get : '') . " days to get the gift. Keep in touch.";

                            $response["success"]= [
                                "statusCode"=> 200,
                                // "successMessage"=> "Earn Paid request Successfully.",
                                "successMessage"=> $success_message,
                                "serverReferenceCode"=>$now
                            ];

                            \App\Api::ResponseLogWrite($success_message, json_encode($response));
                            return \Response::json($response);


                    }else{
                        $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "You do not have sufficient points.",
                            "serverReferenceCode"=> $now
                        ];

                        \App\Api::ResponseLogWrite('You do not have sufficient points.',json_encode($response));

                        return \Response::json($response);
                    }


                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid participate or gift info",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Participate',json_encode($response));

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
    ## getParticipateGiftHistory
    *********************************************/

    public function getParticipateGiftHistory(){
        $now=date('Y-m-d H:i:s');

        try{

            $page = (isset($_REQUEST['page'])&&!empty($_REQUEST['page']))? $_REQUEST['page']:0;
            $content_count = (isset($_GET['content_count']) && is_numeric($_GET['content_count']))? $_GET['content_count']:10;

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            if(!empty($userinfo)){

                $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';
                $participate_mobile= $userinfo['participate_mobile'];

                $existing_participate_info=\DB::table('participate_tbl')->where('participate_mobile', $participate_mobile)->first();

                if(!empty($participate_mobile) && !empty($existing_participate_info)){

                    $all_content=\DB::table('earn_paid_tbl')
                            ->where('earn_paid_tbl.earn_paid_user_type', 'participate')
                            ->where('earn_paid_tbl.earn_paid_participate_mobile', $participate_mobile)
                            ->join('gift_tbl', 'gift_tbl.id', '=', 'earn_paid_tbl.request_gift_id')
                            ->select('earn_paid_tbl.id','earn_paid_tbl.earn_paid_user_type','earn_paid_tbl.earn_paid_participate_mobile','earn_paid_tbl.request_gift_id','earn_paid_tbl.participate_paid_points','earn_paid_tbl.earn_paid_payment_type','earn_paid_tbl.earn_paid_description','earn_paid_tbl.earn_paid_date','earn_paid_tbl.earn_paid_status','gift_tbl.gift_name','gift_tbl.gift_points','gift_tbl.gift_amount','gift_tbl.gift_image','gift_tbl.gift_get','gift_tbl.gift_campaign_id')
                            ->where('gift_campaign_id', NULL)
                            ->orderBy('earn_paid_tbl.id','DESC')
                            // ->take(20)
                            // ->get();
                            ->paginate($content_count);

                    $all_content->appends(
                        [
                            'content_count' => $content_count,
                        ]
                    )->render();

                    $nextPageUrl = $all_content->nextPageUrl();

                    if(count($all_content)==0)
                        throw new \Exception("No data available for gift history.");

                    $response["gift_history_info"]=$all_content;
                    $response["nextPageUrl"]=$nextPageUrl;

                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get all gift history successfully",
                        "serverReferenceCode"=>$now
                    ];


                    \App\Api::ResponseLogWrite('Get all gift history successfully',json_encode($response));
                    return \Response::json($response);


                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Participate",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Participate',json_encode($response));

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
                    // "errorMessage"=> $e->getMessage(),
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
    ## getPushHistory
    *********************************************/

    public function getPushHistory(){
        $now=date('Y-m-d H:i:s');

        try{

            $page = (isset($_REQUEST['page'])&&!empty($_REQUEST['page']))? $_REQUEST['page']:0;
            $content_count = (isset($_GET['content_count']) && is_numeric($_GET['content_count']))? $_GET['content_count']:20;

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');


                $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

                /*$all_content=\DB::table('push_notification_tbl')
                        ->orderBy('id','DESC')
                        // ->get();
                        ->paginate($content_count);

                $all_content->appends(
                    [
                        'content_count' => $content_count,
                    ]
                )->render();

                $nextPageUrl = $all_content->nextPageUrl();

                if(count($all_content)==0)
                    throw new \Exception("No data available for push history.");

                $response["push_history_info"]=$all_content;
                $response["nextPageUrl"]=$nextPageUrl;*/

                $all_content=\DB::table('push_notification_tbl')
                        ->orderBy('id','DESC')
                        ->limit(20)
                        ->get();

                $response["push_history_info"]=$all_content;

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get all push history successfully",
                    "serverReferenceCode"=>$now
                ];


                \App\Api::ResponseLogWrite('Get all push history successfully',json_encode($response));
                return \Response::json($response);



        }catch(\Exception $e){

            $response["errors"]= [
                    "statusCode"=> 501,
                    "errorMessage"=> $e->getMessage(),
                    // "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }

    }


    /********************************************
    ## getInGeneralCampaignInfo
    *********************************************/

    public function getInGeneralCampaignInfo(){


        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $get_general_campaign_info = Cache::remember('general_campaign_info_details', 10, function () use($now) {

                $campaign_info= \App\Campaign::where('campaign_status',1)
                    ->where('campaign_tbl.campaign_is_in_general', 1)
                    ->where('campaign_tbl.is_kiosk', 0)
                    ->where('campaign_tbl.is_hidden_campaign', '0')
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.campaign_category','campaign_tbl.campaign_title','campaign_tbl.campaign_name','campaign_tbl.campaign_requester_name','campaign_tbl.campaign_start_date','campaign_tbl.campaign_end_date','campaign_tbl.campaign_image','campaign_tbl.campaign_description','campaign_tbl.campaign_target_user','campaign_tbl.campaign_for','campaign_tbl.campaign_status','category_tbl.id','category_tbl.category_name')
                    ->orderBy('id','DESC')
                    ->get();

                if( !empty($campaign_info)){

                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get Campaign Successfully.",
                        "serverReferenceCode"=>$now
                    ];

                    $response["campaign_info"]=$campaign_info;


                    \App\Api::ResponseLogWrite('Get Campaign Successfully',json_encode($response));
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

            });

            return $get_general_campaign_info;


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
    ## getParticipateJoinPointInfo
    *********************************************/

    public function getParticipateJoinPointInfo(){


        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $get_participate_joint_point_info = Cache::remember('participate_joint_point_info_details', 10, function () use($now) {


                $participate_join_point_info= \App\ParticipateJoinPoint::getCurrentPoint();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get Participate Join Point Successfully.",
                    "serverReferenceCode"=>$now
                ];

                $response["participate_join_point_info"]= !empty($participate_join_point_info)? $participate_join_point_info : 0;


                \App\Api::ResponseLogWrite('Get Participate Join Point Successfully',json_encode($response));
                return \Response::json($response);

            });

            return $get_participate_joint_point_info;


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
    ## passwordChange
    *********************************************/

    public function passwordChange(){

        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');

            if( !empty($userinfo)){

                $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
                $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

                $user_mobile = $userinfo['user_mobile'];
                $password = $userinfo['password'];
                $confirm_password = $userinfo['confirm_password'];

                if(!empty($user_mobile) && is_numeric($user_mobile) && strlen($user_mobile)==11){

                    $user_info=\App\User::where('user_mobile',$user_mobile)->first();

                    if(!empty($password) && !empty($confirm_password) && ($password == $confirm_password)){

                        if(!empty($user_info)){

                            $update_data['password']=bcrypt($userinfo['password']);
                            $update_data['plain_password']=$userinfo['password'];
                            $update_data['updated_at']=$now;

                            $password_update_info=\App\User::where('user_mobile',$user_mobile)->update($update_data);

                            $response["success"]= [
                                "statusCode"=> 200,
                                "successMessage"=> "Password change successful.",
                                "serverReferenceCode"=>$now
                            ];

                            // $response["user_info"]=\App\User::where('user_mobile',$user_mobile)->first();

                            \App\Api::ResponseLogWrite('Password change successful.',json_encode($response));
                            return \Response::json($response);

                        }else{

                            $response["errors"]= [
                                    "statusCode"=> 403,
                                    "errorMessage"=> "Invalid User.",
                                    "serverReferenceCode"=> $now
                                ];

                            \App\Api::ResponseLogWrite('Invalid User.',json_encode($response));

                            return \Response::json($response);
                        }

                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Password does not match.",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Password does not match.',json_encode($response));

                        return \Response::json($response);
                    }

                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Invalid Mobile Number.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Invalid Mobile Number.',json_encode($response));

                    return \Response::json($response);
                }


            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "IMEI Number or Access Token is invalid",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('IMEI Number or Access Token is invalid',json_encode($response));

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
    ## getNewsInfo
    *********************************************/

    public function getNewsInfo(){

        try{

            $now=date('Y-m-d H:i:s');

            $accessinfo = \Request::input('accessinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $cache_key = 'get_news_info';

            $get_news_info = Cache::remember('get_news_info', 30, function() use($now){


                $all_content= \App\News::getAllContent();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get all news successfully",
                    "serverReferenceCode"=>$now
                ];

                $response["news_info"]=$all_content;

                \App\Api::ResponseLogWrite('Get all news successfully',json_encode($response));
                return $response;
            });

            return \Response::json($get_news_info);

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
    ## getSliderInfo
    *********************************************/

    public function getSliderInfo(){
        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $cache_key = 'get_slider_detail';

            $get_slider_detail = Cache::remember('get_slider_detail', 30, function() use($now){

                $all_content= \App\Slider::getAllApiContent();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get all slider successfully",
                    "serverReferenceCode"=>$now
                ];

                $response["news_info"]=$all_content;

                \App\Api::ResponseLogWrite('Get all slider successfully',json_encode($response));
                return $response;
            });
            return \Response::json($response);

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
    ## getHomeDetailsInfo
    *********************************************/

    public function getHomeDetailsInfo(){

        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';

            $cache_key = 'get_home_detail';

            $get_home_detail = Cache::remember('get_home_detail', 30, function() use($now){

                $all_campaign= \App\Campaign::count();
                $all_participate= \App\Participate::count();
                $all_surveyer= \App\Surveyer::count();
                $all_requester= \App\Requester::count();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get all content successfully",
                    "serverReferenceCode"=>$now
                ];

                $response["all_campaign"]=$all_campaign;
                $response["all_surveyer"]=$all_surveyer;
                $response["all_requester"]=$all_requester;
                $response["all_participate"]=$all_participate;

                \App\Api::ResponseLogWrite('Get all content successfully',json_encode($response));
                return $response;
            });

            return \Response::json($get_home_detail);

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
    ## webUserImageUpload
    *********************************************/
    public function webUserImageUpload(Request $request){


        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            $file_name =$request->file('user_image');
            $user_mobile =$request->input('mobile');

            $user_info=\DB::table('users')->where('user_mobile',$user_mobile)->first();


            if(!empty($user_mobile) && !empty($user_info)){
                if(!empty($file_name)){

                    $date =date('Y_m_d_H_is');

                    $file_name =$request->file('user_image');
                    $mobile =$request->input('mobile');

                    $file = $_FILES["user_image"]['tmp_name'];
                    $ext = explode('.',$_FILES['user_image']['name']);
                    $file_ext   = array('jpg','png','gif','bmp','JPG','jpeg');
                    $post_ext   = end($ext);
                    $photo_size = $_FILES['user_image']['size'];
                    list($width, $height, $type, $attr)= getimagesize($file_name);

                    if((($width >=600) && ($height >= 600)) && (! in_array($post_ext, $file_ext)) && ($photo_size >= 3145728)){
                      return null;
                    }else{

                        if (!file_exists('images/user/userprofile/'))
                           mkdir('images/user/userprofile/', 0777, true);
                        $filename="user_image_".$date.'.jpg';
                        $photoURL=url('/images/user/userprofile/'.$filename);
                        $path =$request->file('user_image')->move(public_path("images/user/userprofile/"), $filename);
                        if(File::exists($user_info->user_profile_image))
                        {
                            unlink($user_info->user_profile_image);
                        }
                        // return $photoURL;



                        #ImageUpload
                        // $image_wide = $request->file('user_image');
                        // $img_location_wide=$image_wide->getRealPath();
                        // $img_ext_wide=$image_wide->getClientOriginalExtension();
                        // $final_image=\App\Admin::ApiUserImageUpload($img_location_wide,$mobile,$img_ext_wide);
                        // $photoURL=url($final_image);

                        // if(File::exists($user_info->user_profile_image))
                        // {
                        //     unlink($user_info->user_profile_image);
                        // }


                    }


                    if(!empty($photoURL)){

                        $user_image_update_data=array(
                            'user_profile_image' => $photoURL,
                            'updated_at' => $now,
                        );

                        $user_image_update = \DB::table('users')->where('user_mobile',$user_mobile)->update($user_image_update_data);


                        $participate_image_update_data=array(
                            'participate_profile_image' => $photoURL,
                            'updated_at' => $now,
                        );
                        $participate_image_update = \DB::table('participate_tbl')->where('participate_mobile',$user_mobile)->update($participate_image_update_data);

                        if(($user_info->user_role) == "surveyer"){

                            $surveyer_image_update_data=array(
                                'surveyer_profile_image' => $photoURL,
                                'updated_at' => $now,
                            );
                            $surveyer_image_update = \DB::table('surveyer_tbl')->where('surveyer_mobile',$user_mobile)->update($surveyer_image_update_data);
                        }

                        if(($user_info->user_role) == "requester"){

                            $requester_image_update_data=array(
                                'requester_profile_image' => $photoURL,
                                'updated_at' => $now,
                            );

                            $requester_image_update = \DB::table('requester_tbl')->where('requester_mobile',$user_mobile)->update($requester_image_update_data);
                        }

                        $response['image_url']=\DB::table('users')->where('user_mobile',$user_mobile)->select('users.user_profile_image')->first();

                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Image Upload successfully.",
                            "serverReferenceCode"=>$now
                        ];


                        \App\Api::ResponseLogWrite('Image Upload successfully.',json_encode($response));
                        // return \Response::json($response);
                        // return redirect()->back()->with('message','Image Upload successfully.');
                        // return redirect('https://surveylancer.com/profile')->with('message','Image Upload successfully.');
                        return redirect('https://surveylancer.com/profile');


                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid image info.",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid image info.',json_encode($response));

                        // return \Response::json($response);
                        return redirect()->back()->with('errormessage','Invalid image info.');


                    }

                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Please upload image.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Please upload image.',json_encode($response));

                    // return \Response::json($response);
                    return redirect()->back()->with('errormessage','Please upload image.');

                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Please provide valid mobile no and upload image.",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Please provide valid mobile no and upload image.',json_encode($response));

                // return \Response::json($response);
                return redirect()->back()->with('errormessage','Please provide valid mobile no and upload image.');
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
            // return \Response::json($response);
            return redirect()->back()->with('errormessage','Missing or incorrect data, Sorry the requested resource does not exist.');
        }

    }


    /********************************************
    ## testuserImageUpload
    *********************************************/
    public function testuserImageUpload(Request $request){


        $now=date('Y-m-d H:i:s');

        try{

            $accessinfo = \Request::input('accessinfo');

            $imei_no= isset($accessinfo['imei_no']) ? trim($accessinfo['imei_no']):'';
            $access_token= isset($accessinfo['token']) ? trim($accessinfo['token']):'';


            $file_name =$request->file('user_image');
            $user_mobile =$request->input('mobile');

            $user_info=\DB::table('users')->where('user_mobile',$user_mobile)->first();


            if(!empty($user_mobile) && !empty($user_info)){
                if(!empty($file_name)){

                    $date =date('Y_m_d_H_is');

                    $file_name =$request->file('user_image');
                    $mobile =$request->input('mobile');

                    $file = $_FILES["user_image"]['tmp_name'];
                    $ext = explode('.',$_FILES['user_image']['name']);
                    $file_ext   = array('jpg','png','gif','bmp','JPG','jpeg');
                    $post_ext   = end($ext);
                    $photo_size = $_FILES['user_image']['size'];
                    list($width, $height, $type, $attr)= getimagesize($file_name);

                    if((($width >=600) && ($height >= 600)) && (! in_array($post_ext, $file_ext)) && ($photo_size >= 3145728)){
                      return null;
                    }else{
                        /*if (!file_exists('images/user/userprofile/'))
                           mkdir('images/user/userprofile/', 0777, true);
                        $filename="user_image_".$date.'.jpg';
                        $photoURL=url('/images/user/userprofile/'.$filename);
                        $path =$request->file('user_image')->move(public_path("images/user/userprofile/"), $filename);
                        if(File::exists($user_info->user_profile_image))
                        {
                            unlink($user_info->user_profile_image);
                        }*/
                        // return $photoURL;


                        #ImageUpload
                        $image_wide = $request->file('user_image');
                        $img_location_wide=$image_wide->getRealPath();
                        $img_ext_wide=$image_wide->getClientOriginalExtension();
                        $final_image=\App\Admin::ApiUserImageUpload($img_location_wide,$mobile,$img_ext_wide);
                        $photoURL=url($final_image);

                        if(File::exists($user_info->user_profile_image))
                        {
                            unlink($user_info->user_profile_image);
                        }

                    }


                    if(!empty($photoURL)){

                        $user_image_update_data=array(
                            'user_profile_image' => $photoURL,
                            'updated_at' => $now,
                        );

                        $user_image_update = \DB::table('users')->where('user_mobile',$user_mobile)->update($user_image_update_data);


                        $participate_image_update_data=array(
                            'participate_profile_image' => $photoURL,
                            'updated_at' => $now,
                        );
                        $participate_image_update = \DB::table('participate_tbl')->where('participate_mobile',$user_mobile)->update($participate_image_update_data);

                        if(($user_info->user_role) == "surveyer"){

                            $surveyer_image_update_data=array(
                                'surveyer_profile_image' => $photoURL,
                                'updated_at' => $now,
                            );
                            $surveyer_image_update = \DB::table('surveyer_tbl')->where('surveyer_mobile',$user_mobile)->update($surveyer_image_update_data);
                        }

                        if(($user_info->user_role) == "requester"){

                            $requester_image_update_data=array(
                                'requester_profile_image' => $photoURL,
                                'updated_at' => $now,
                            );

                            $requester_image_update = \DB::table('requester_tbl')->where('requester_mobile',$user_mobile)->update($requester_image_update_data);
                        }

                        $response['image_url']=\DB::table('users')->where('user_mobile',$user_mobile)->select('users.user_profile_image')->first();

                        $response["success"]= [
                            "statusCode"=> 200,
                            "successMessage"=> "Image Upload successfully.",
                            "serverReferenceCode"=>$now
                        ];


                        \App\Api::ResponseLogWrite('Image Upload successfully.',json_encode($response));
                        return \Response::json($response);

                    }else{

                        $response["errors"]= [
                                "statusCode"=> 403,
                                "errorMessage"=> "Invalid image info.",
                                "serverReferenceCode"=> $now
                            ];

                        \App\Api::ResponseLogWrite('Invalid image info.',json_encode($response));

                        return \Response::json($response);

                    }

                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Please upload image.",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Please upload image.',json_encode($response));

                    return \Response::json($response);

                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Please provide valid mobile no and upload image.",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Please provide valid mobile no and upload image.',json_encode($response));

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
    ## subscribeEmail
    *********************************************/

    public function subscribeEmail(){

        $now=date('Y-m-d H:i:s');

        try{

            $userinfo = \Request::input('userinfo');
            $subscriber_email = isset($userinfo['subscriber_email'])? $userinfo['subscriber_email'] : '';

            if(!empty($userinfo) && !empty($subscriber_email)){

                $update_data['subscriber_date']=date('Y-m-d');
                $update_data['subscriber_email']=$userinfo['subscriber_email'];
                $update_data['updated_at']=$now;

                $subscriber_info= \App\SubscribeModel::where('subscriber_email',$userinfo['subscriber_email'])->first();

                if(empty($subscriber_info)){
                    $update_data['subscriber_status']='1';
                    $update_data['created_at']=$now;

                    $subscriber_insert= \DB::table('subscriber_mail_tbl')->insert($update_data);
                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Email subscribed successfully.",
                        "serverReferenceCode"=>$now
                    ];

                }else{
                    // $subscriber_update= \DB::table('subscriber_mail_tbl')->where('subscriber_email',$userinfo['subscriber_email'])->update($update_data);
                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Email already subscribed.",
                        "serverReferenceCode"=>$now
                    ];
                }

                \App\Api::ResponseLogWrite('Email subscribed successfully.',json_encode($response));
                return \Response::json($response);

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid Email.",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid Email.',json_encode($response));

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
    ## requirementInfo
    *********************************************/

    public function requirementInfo(){

        $now=date('Y-m-d H:i:s');

        try{

            $get_requirement_detail = Cache::remember('get_requirement_detail', 30, function() use($now){

                $response["districtInfo"] = \App\Common::AllDistrict();
                $response["upzillaInfo"] = \App\Common::allUpzillaInfo();
                $response["postcodeInfo"] = \App\Common::postcodeInfo();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Get all requirement successfully.",
                    "serverReferenceCode"=>$now
                ];

                \App\Api::ResponseLogWrite('Get all requirement successfully.',json_encode($response));
                return \Response::json($response);
            });

            return $get_requirement_detail;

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
    ## multipleQuestionAnswerInfo
    *********************************************/

    public function multipleQuestionAnswerInfo(){


        try{

            $now=date('Y-m-d H:i:s');
            $accessinfo = \Request::input('accessinfo');
            $userinfo = \Request::input('userinfo');
            $campaigninfo = \Request::input('campaigninfo');
            $questionanswerinfo = \Request::input('answerinfo');
            $questionidinfo = \Request::input('questionidinfo');

            if( !empty($userinfo) &&  !empty($campaigninfo) &&  !empty($questionidinfo)){

                $answer_campaign_id=$campaigninfo['campaign_id'];
                $all_question_id=$questionidinfo['question_id'];
                $campaign_participate_mobile=$userinfo['participate_mobile'];

                // $campaign_participate_anonymous = System::DeviceMacAddress();
                $campaign_participate_anonymous = "";

                $campaign_check = \DB::table('campaign_participate_tbl')->where('participate_campaign_id', $answer_campaign_id)->where('campaign_participate_mobile', $campaign_participate_mobile)->first();

                $anonymous = 0;
                if (isset($campaign_check->id))
                    $anonymous = 1;

                $participate_info = \DB::table('participate_tbl')->where('participate_mobile', $campaign_participate_mobile)->first();

                $all_question_answer_data = [];
                $total_earn_points = 0;

                \DB::beginTransaction();
                if (!empty($all_question_id)) {

                    foreach ($all_question_id as $key => $question) {

                        $questionanswerinfo = \Request::input('answerinfo'.$question);

                        $question_info = \DB::table('question_tbl')
                                        ->where('question_tbl.question_campaign_id',$answer_campaign_id)
                                        ->where('question_tbl.id',$question)
                                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                                        ->select('question_tbl.*','campaign_tbl.campaign_name','campaign_tbl.campaign_title')
                                        ->first();


                        $question_answer_data = [];
                        #GetAnswerOption
                        $question_answer_array = 'question_' . $question;

                        if (!empty($question_info) && !empty($questionanswerinfo)) {

                            $total_earn_points = $total_earn_points + $question_info->question_points;

                            $question_answer_data['answer_campaign_id'] = $answer_campaign_id;
                            $question_answer_data['answer_question_id'] = $question;

                            // if ($anonymous == 0)
                            if (!empty($campaign_participate_mobile))
                                $question_answer_data['answer_participate_mobile'] = $campaign_participate_mobile;
                            else
                                $campaign_participate_data['answer_participate_anonymous'] = $campaign_participate_anonymous;


                            $question_answer_data['question_answer_type'] = isset($question_info->question_type) ? $question_info->question_type : '';
                            $question_answer_data['question_answer_title'] = isset($question_info->question_title) ? $question_info->question_title : '';

                            $question_answer_data['question_answer_status'] = 0;
                            $question_answer_data['updated_at'] = $now;

                            $question_answer_data['question_answer_option_1'] = $questionanswerinfo['question_option_1'];
                            $question_answer_data['question_answer_option_2'] = $questionanswerinfo['question_option_2'];
                            $question_answer_data['question_answer_option_3'] = $questionanswerinfo['question_option_3'];
                            $question_answer_data['question_answer_option_4'] = $questionanswerinfo['question_option_4'];
                            $question_answer_data['question_answer_option_5'] = isset($questionanswerinfo['question_option_5'])? $questionanswerinfo['question_option_5'] : '';
                            $question_answer_data['question_answer_option_6'] = isset($questionanswerinfo['question_option_6'])? $questionanswerinfo['question_option_6'] : '';
                            $question_answer_data['question_answer_option_7'] = isset($questionanswerinfo['question_option_7'])? $questionanswerinfo['question_option_7'] : '';
                            $question_answer_data['question_answer_option_8'] = isset($questionanswerinfo['question_option_8'])? $questionanswerinfo['question_option_8'] : '';
                            $question_answer_data['question_answer_option_9'] = isset($questionanswerinfo['question_option_9'])? $questionanswerinfo['question_option_9'] : '';
                            $question_answer_data['question_answer_option_10'] = isset($questionanswerinfo['question_option_10'])? $questionanswerinfo['question_option_10'] : '';
                            $question_answer_data['question_answer_option_11'] = isset($questionanswerinfo['question_option_11'])? $questionanswerinfo['question_option_11'] : '';
                            $question_answer_data['question_answer_text_value'] = isset($questionanswerinfo['question_answer_text_value'])? $questionanswerinfo['question_answer_text_value'] : '';

                            $all_question_answer_data[] = $question_answer_data;

                            $question_answer_submit = \App\QuestionAnswer::updateOrCreate(
                                [
                                    'answer_participate_mobile' => $campaign_participate_mobile,
                                    'answer_question_id' => $question,
                                ],
                                $question_answer_data
                            );
                            System::EventLogWrite('Insert.QuestionAnswer Table', json_encode($question_answer_data));
                        }

                    }
                }

                #AnswerSubmit
                if (count($all_question_answer_data) > 0) {

                    $select_campaign = \DB::table('campaign_tbl')->where('id',$answer_campaign_id)->first();

                    #CampaingParticaipateInsert
                    $campaign_participate_data['participate_campaign_id'] = $answer_campaign_id;
                    $campaign_participate_data['participate_campaign_name'] = $select_campaign->campaign_title;
                    $campaign_participate_data['campaign_participate_status'] = 1;
                    $campaign_participate_data['complete_participation'] = count($all_question_answer_data) == count($all_question_id) ? 1 : 0;
                    $campaign_participate_data['participate_prize_amount'] = $total_earn_points;
                    $campaign_participate_data['updated_at'] = $now;
                    $campaign_participate_data['permission_for_analysis'] = isset($campaigninfo['permission_for_analysis']) && (($campaigninfo['permission_for_analysis']) == '1') ? 1 : 0;
                    $campaign_participate_data['created_at'] = $now;


                    if ($anonymous == 0) {

                        $campaign_participate_data['campaign_participate_mobile'] = $campaign_participate_mobile;
                        $campaign_participate_data['campaign_participate_occupation'] = $participate_info->participate_occupation;
                        $campaign_participate_data['campaign_participate_age'] = $participate_info->participate_age;
                        $campaign_participate_data['campaign_participate_district'] = $participate_info->participate_district;
                        $campaign_participate_data['campaign_participate_post_code'] = $participate_info->participate_post_code;
                        $campaign_participate_data['campaign_participate_zone'] = $participate_info->participate_zone;
                        $campaign_participate_data['campaign_participate_address'] = $participate_info->participate_address;
                        $campaign_participate_data['disclose_name'] = isset($campaigninfo['disclose_name']) && (($campaigninfo['disclose_name']) == '1') ? 1 : 0;;

                        $campaign_participate_insertOrUpdate = \App\CampaignParticipate::updateOrCreate(
                            [
                                'campaign_participate_mobile' => $campaign_participate_data['campaign_participate_mobile'],
                                'participate_campaign_id' => $answer_campaign_id,
                            ],
                            $campaign_participate_data
                        );

                        #QuestionPointUpdate
                        $participate_points = ($participate_info->participate_total_earn_points) + ($total_earn_points);
                        $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile', $campaign_participate_mobile)->update(array('participate_total_earn_points' => $participate_points));

                        System::EventLogWrite('Update.Participate Points', $participate_points);


                    } else {

                        $campaign_participate_data['campaign_participate_anonymous'] = $campaign_participate_anonymous;
                        $campaign_participate_data['disclose_name'] = 1;
                        $campaign_participate_insertOrUpdate = \App\CampaignParticipate::updateOrCreate(
                            [
                                'campaign_participate_anonymous' => $campaign_participate_anonymous,
                                'participate_campaign_id' => $answer_campaign_id,
                            ],
                            $campaign_participate_data
                        );

                    }

                    System::EventLogWrite('Insert.CampaginParticiapte Table', json_encode($campaign_participate_insertOrUpdate));

                }

                \DB::commit();

                $response["success"]= [
                    "statusCode"=> 200,
                    "successMessage"=> "Question Answer Submitted Successfully.",
                    "serverReferenceCode"=>$now
                ];


                \App\System::APILogWrite('Question Answer Submitted Successfully',$response);
                return \Response::json($response);



            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid parameter info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid parameter info',json_encode($response));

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


    /**
     * Get Survey Question Url
     * @param token
     * @param campaigninfo
     * @return Json
     */

    public function getSurveyQuestionUrl(){
        try{


            $now=date('Y-m-d H:i:s');
            $userinfo = auth()->user();
            $campaigninfo = \Request::input('campaigninfo');

            if(empty(auth()->user()->user_mobile)){

                $response["errors"]= [
                    "statusCode"=> 403,
                    "errorMessage"=> "Participate Mobile number is not added.",
                    "serverReferenceCode"=> $now
                ];

                \App\Api::ResponseLogWrite('Participate Mobile number is not added.',json_encode($response));
                \App\System::APILogWrite("Participate Mobile number is not added.",$response);

                return \Response::json($response);
            }

            if( !empty(auth()->user()) &&  !empty($campaigninfo) ){

                $campaign_id=$campaigninfo['campaign_id'];


                $campaign_check = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', auth()->user()->user_mobile)->first();

                if (isset($campaign_check->id)){

                    $response["errors"]= [
                        "statusCode"=> 403,
                        "campaign_id" => $campaign_id,
                        "successMessage"=> "You have already completed the survey",
                        "serverReferenceCode"=>$now
                    ];

                    \App\System::APILogWrite('You have already completed the survey',$response);
                    return \Response::json($response);
                }

                $campaign_info = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->where('campaign_tbl.is_conditional_question','!=', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();

                if(!isset($campaign_info->id)){

                    $response["errors"]= [
                        "statusCode"=> 403,
                        "successMessage"=> "Invalid Campaign ",
                        "campaign_id" => $campaign_id,
                        "serverReferenceCode"=>$now
                    ];

                    \App\System::APILogWrite('You have already completed the survey',$response);
                    return \Response::json($response);

                }


                $survey_question_site_url = Config('app.survey_question_site_url');
                $question_url = $survey_question_site_url.'app-campaign-question/user-'.base64_encode('maz_'.auth()->user()->id).'/campaign-'.base64_encode('maz_'.$campaign_id);

                $response["success"]= [
                    "statusCode"=> 200,
                    "question_url" => $question_url,
                    "campaign_id" => $campaign_id,
                    "successMessage"=> "Question URL generated Successfully.",
                    "serverReferenceCode"=>$now
                ];


                \App\System::APILogWrite("Question URl generated Successfully.",$response);
                \App\Api::ResponseLogWrite("Question URl generated Successfully.",json_encode($response));
                return \Response::json($response);

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid parameter info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid parameter info',json_encode($response));
                \App\System::APILogWrite("Invalid parameter info",$response);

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
