<?php

namespace App\Http\Controllers\Api;

use App\OTP;
use App\User;
use App\Common;
use App\System;
use App\Surveyer;
use Carbon\Carbon;
use App\Participate;
use App\Traits\APIResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SurveyAppAuthApiController extends Controller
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

    }

    /**
     * Particiapte Get Access Token
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function particiapteGetAccessToken(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $device_id = (System::SerialNumberCheck($request->device_id)) ?$request->device_id:"";

            if(empty($device_id))
                throw new \Exception("Device Id is Required.");
            
            $exitstingUser = User::where('device_id', $device_id)->where('user_role','participate')->orderby('id', 'desc')->first();
            $secretKey = Config('app.appToken');
            $tokenExpire = Config('app.tokenExpire');
            $refrshTokenExpire = Config('app.refrshTokenExpire');
            
            if(isset($exitstingUser->id)){

                if($exitstingUser->status=='active'){

                    #AccessToken 
                    $format = date('Y-m-d H:i:s')."::".$secretKey."::".$exitstingUser->id."::".date("Y-m-d H:i:s", strtotime(" + $tokenExpire minutes"));
                    $encrypToken = System::EncryptData($format);
                    $profile['access_token'] = $encrypToken;

                    #RefreshToken
                    $format = date('Y-m-d H:i:s')."::".$secretKey."::".$exitstingUser->id."::".date("Y-m-d H:i:s", strtotime(" + $refrshTokenExpire minutes"))."::refresh";
                    $encrypToken = System::EncryptData($format);
                    $profile['refresh_token'] = $encrypToken;

                    \App\System::APILogWrite($request->all(),$this->successResponse($profile,'Token has been generated successfully',200,$now));
                    return $this->successResponse($profile,'Token has been generated successfully',200,$now);

                }else{
                    throw new \Exception("Device Id access permission has been revoked.");
                }

            }else{

                $user = new User();

                $user->name = 'Unknown';
                $user->name_slug = 'unknown';
                $user->user_type = 'app';
                $user->user_role = 'participate';
                $user->device_id = $device_id;
                $user->password = \Hash::make('1234');
                $user->plain_password ='1234';
                $user->login_status ='1';
                $user->status ='active';
                $user->save();

                System::EventLogWrite('insert.users,particiapte',$user);

                #AccessToken 
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".$user->id."::".date("Y-m-d H:i:s", strtotime(" + $tokenExpire minutes"));
                $encrypToken = System::EncryptData($format);
                $profile['access_token'] = $encrypToken;

                #RefreshToken
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".$user->id."::".date("Y-m-d H:i:s", strtotime(" + $refrshTokenExpire minutes"))."::refresh";
                $encrypToken = System::EncryptData($format);
                $profile['refresh_token'] = $encrypToken;

                \App\System::APILogWrite($request->all(),$this->successResponse($profile,'Token has been generated successfully',200,$now));
                return $this->successResponse($profile,'Token has been generated successfully',200,$now);

            }

            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     * Particiapte Get Access Token
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function particiapteGetAccessTokenV2(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $device_id = $request->device_id ??"";

            if(empty($device_id))
                throw new \Exception("Device Id is Required.");
            
            
            $secretKey = Config('app.appToken');
            $tokenExpire = Config('app.tokenExpire');
            $refrshTokenExpire = Config('app.refrshTokenExpire');
            
            #GenerateUUID as device_id
            $device_id = Str::uuid();


            $user = new User();
            $user->name = 'Unknown';
            $user->name_slug = 'unknown';
            $user->user_type = 'app';
            $user->user_role = 'participate';
            $user->device_id = $device_id;
            $user->password = \Hash::make('1234');
            $user->plain_password ='1234';
            $user->login_status ='1';
            $user->status ='active';
            $user->save();

            System::EventLogWrite('insert.users,particiapte',$user);

            #AccessToken 
            $format = date('Y-m-d H:i:s')."::".$secretKey."::".$user->id."::".date("Y-m-d H:i:s", strtotime(" + $tokenExpire minutes"));
            $encrypToken = System::EncryptData($format);
            $profile['access_token'] = $encrypToken;

            #RefreshToken
            $format = date('Y-m-d H:i:s')."::".$secretKey."::".$user->id."::".date("Y-m-d H:i:s", strtotime(" + $refrshTokenExpire minutes"))."::refresh";
            $encrypToken = System::EncryptData($format);
            $profile['refresh_token'] = $encrypToken;
            $profile['device_id'] = $device_id;

            \App\System::APILogWrite($request->all(),$this->successResponse($profile,'Token has been generated successfully',200,$now));
            return $this->successResponse($profile,'Token has been generated successfully',200,$now);

            

            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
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
     * Particiapte Profile
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appUserProfile(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            return $this->successResponse($request->user,'Token has been generated successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     * Participate Authentication 
     * @param $mobile_number ;
     * @param $passowrd ;
     * @param $user_role ;
     * @param $device_id ;
     * @return $access_token
     */

     public function appUserAuthentication(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'user_mobile' => 'required|numeric',
                'password' => 'required',
                'device_id' => 'required',
                'user_role' => 'required|in:participate,surveyer',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->validationErrorResponse($validator->errors(),400,$now));
                return $this->validationErrorResponse($validator->errors(),400,$now);
            }

            //$device_id = (System::SerialNumberCheck($request->device_id)) ?$request->device_id:"";
            $device_id = $request->device_id ??"";
            $firebase_token = $request->firebase_token ??"";

            if(empty($device_id))
                throw new \Exception("Device Id is Required.");

            $credentials = [
                'user_mobile' => substr($request->input('user_mobile'),-11),
                'password'=>$request->input('password'),
                'user_role'=>$request->input('user_role'),
                'status'=> "active"
            ];

            if (Auth::attempt($credentials)) {

                #DeviceIdAndFIrebase
                if(!empty($firebase_token)){
                    $device_update = User::where('id',Auth::user()->id)->update(['device_id'=>$request->device_id,'firebase_token'=>$request->firebase_token]);
                }else $device_update = User::where('id',Auth::user()->id)->update(['device_id'=>$request->device_id]);
                

                $secretKey = Config('app.appToken');
                $tokenExpire = Config('app.tokenExpire');
                $refrshTokenExpire = Config('app.refrshTokenExpire');

                #AccessToken 
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $tokenExpire minutes"));
                $encrypToken = System::EncryptData($format);
                $profile['access_token'] = $encrypToken;

                #RefreshToken
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $refrshTokenExpire minutes"))."::refresh";
                $encrypToken = System::EncryptData($format);
                $profile['refresh_token'] = $encrypToken;

                #surveyer_id
                if($request->input('user_role')=='surveyer'){
                    $user_mobile =substr($request->input('user_mobile'),-11);
                    $sureyerInfo = Surveyer::where('surveyer_mobile',$user_mobile)->first();
                    if(isset($sureyerInfo->id))
                    {
                        $profile['surveyer_id'] = $sureyerInfo->id;
                    }
                }
                

                \App\System::APILogWrite($request->all(),$this->successResponse($profile,'Token has been generated successfully',200,$now));
                return $this->successResponse($profile,'Token has been generated successfully',200,$now);


    
            }else {
                System::APILogWrite($request->all(),$this->errorResponse("Incorrect combinations.Please try again.",401,$now));
                return $this->errorResponse("Incorrect combinations.Please try again.",401,$now);
            }   

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }


     /**
     * User Mobile OTP Send
     * @param $mobile_number ;
     * @param $user_role ;
     * @return 
     */

     public function appUserMobileOTPSend(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'user_mobile' => 'required|numeric',
                'user_role' => 'required|in:participate,surveyer',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->validationErrorResponse($validator->errors(),400,$now));
                return $this->validationErrorResponse($validator->errors(),400,$now);
            }

            $data['has_account'] = false;
            $user_mobile = substr($request->user_mobile, -11);
            $operator = System::MobileNumberVerifyed($user_mobile);

            if(empty($operator))
                throw new \Exception("Please enter 11 Digit Mobile Number.");
            
            $current_user_info = User::where('user_mobile', $user_mobile)->where('user_role',$request->user_role)->first();
            
            if(isset($current_user_info->id)){
                $data['has_account']=true;
                \App\System::APILogWrite($request->all(),$this->successResponse($data,'You already have an account. Please log in to continue',202,$now));
                return $this->successResponse($data,'You already have an account. Please log in to continue',202,$now);

            }
            
            $existing_participate_info = Participate::where('participate_mobile', $user_mobile)->first();
            
            if(isset($existing_participate_info->id)){
                $data['has_account']=true;
                \App\System::APILogWrite($request->all(),$this->successResponse($data,'You already have an account. Please log in to continue',503,$now));
                return $this->successResponse($data,'You already have an account. Please log in to continue',503,$now);
            }
            


            #OTP Send Request
            $now = date('Y-m-d H:i:s');
            $today = date('Y-m-d');
            $expired_time = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s") . " +5 minutes"));
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)->where('send_date', $today)->count();

            if ($client_otp_info <= 10) {

                $client_otp = mt_rand(1000, 9999);
                
                $message = 'Surveylancer verification code is ' . $client_otp;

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
                    'verify_status' => 0,
                    'otp_status' => '1',
                    'created_at' => $now,
                    'updated_at' => $now,
                );


                $client_otp_send = \DB::table('otp_tbl')->insert($client_otp_data_info);
                System::CustomLogWritter('smslog', 'otp_send_log', json_encode($client_otp_data_info));

                \App\System::APILogWrite($request->all(),$this->successResponse($data,'OTP has been send successfully',200,$now));
                return $this->successResponse($data,'OTP has been send successfully',200,$now);


            } else {
                throw new \Exception("Your today OTP limit is over, try at tomorrow.");
            }
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }


     /**
     * User Mobile OTP Verify
     * @param $mobile_number ;
     * @param $user_role ;
     * @param $otp_code ;
     * @return 
     */

     public function appUserMobileOTPVerify(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'user_mobile' => 'required|numeric',
                'otp_code' => 'required|numeric',
                'user_role' => 'required|in:participate,surveyer',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->validationErrorResponse($validator->errors(),400,$now));
                return $this->validationErrorResponse($validator->errors(),400,$now);
            }

            $data['has_account']= false;
            $user_mobile = substr($request->user_mobile, -11);
            $operator = System::MobileNumberVerifyed($user_mobile);

            if(empty($operator))
                throw new \Exception("Please enter 11 Digit Mobile Number.");

            #OTPVerify
            $client_otp_info = OTP::where('msisdn', $user_mobile)
                ->where('expired_time', '>=', $now)
                ->where('verify_status', 0)
                ->orderBy('id', 'desc')
                ->first();
            
            
            if (isset($client_otp_info) && !empty($client_otp_info) && ($client_otp_info->secret_key == trim($request->otp_code))) {
                
                $client_otp_info->verify_status=1;
                $client_otp_info->save();

                $existing_participate_info = Participate::where('participate_mobile', $user_mobile)->first();
            
                if(isset($existing_participate_info->id)){
                    $data['has_account']=true;
                    \App\System::APILogWrite($request->all(),$this->successResponse($data,'You already have an account. Please log in to continue',202,$now));
                    return $this->successResponse($data,'You already have an account. Please log in to continue',202,$now);
                }

                \App\System::APILogWrite($request->all(),$this->successResponse($data,'OTP has been verified successfully',200,$now));
                return $this->successResponse($data,'OTP has been verified successfully',200,$now);

            }else throw new \Exception("Incorrect OTP");
            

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

     public function appParticipateRegistration(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'user_name' => 'required|max:30',
                'user_mobile' => 'required|numeric',
                'password' => 'required|min:6',
                'device_id' => 'required',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->validationErrorResponse($validator->errors(),400,$now));
                return $this->validationErrorResponse($validator->errors(),400,$now);
            }

            //$device_id = (System::SerialNumberCheck($request->device_id)) ?$request->device_id:"";
            $device_id = $request->device_id ?? "";

            if(empty($device_id))
                throw new \Exception("Device Id is Required.");

            $user_mobile = substr($request->input('user_mobile'),-11);
            $join_points = Common::signUpRewardPoint();
            $participate_points_data = Common::profilePointsList();

            $participate_info = Participate::where('participate_mobile', $user_mobile)->first();
            $login_data_info = User::where('user_mobile', $user_mobile)->first();


            if(isset($participate_info->id) || isset($login_data_info->id))
                 throw new \Exception('You already have an account. Please log in to continue');


            $slug = explode(' ', strtolower($request->user_name));
            $surveyer_name_slug = implode('-', $slug);
            $profile_update_surveyer['surveyer_name_slug'] = $surveyer_name_slug;

            DB::beginTransaction();
            #ParticipateData
            $participate = new Participate();
            $participate->participate_mobile = $user_mobile;
            $participate->participate_name = $request->user_name;
            $participate->participate_name_slug = $surveyer_name_slug;
            $participate->participate_total_earn_points = $join_points;
            $participate->participate_join_date = date('Y-m-d');
            $participate->created_at = $now;
            $participate->save();
            System::EventLogWrite('Sign up Participate complete.', json_encode($participate));

            $profile['profile']=$participate;
           
            #userTableData
            $user = new User();
            $user->name = ucwords($request->user_name);
            $user->name_slug = $surveyer_name_slug;
            $user->user_mobile = $user_mobile;
            $user->password = bcrypt($request->password);
            $user->plain_password = $request->password;
            $user->user_type = 'app';
            $user->user_role = 'participate';
            $user->status = 'active';
            $user->login_status = '1';
            $user->profile_complete_percent = $participate_points_data['participate_name']+$participate_points_data['participate_mobile'];
            $user->device_id = $request->device_id;
            $user->created_at = $now;
            $user->save();

            System::EventLogWrite('Sign up User complete.', json_encode($user));

            DB::commit();
            $credentials = [
                'user_mobile' => $user_mobile,
                'password' => $request->password,
                'user_role'=>'participate',
                'status' => "active"
            ];

            if (Auth::attempt($credentials)) {
               
                $secretKey = Config('app.appToken');
                $tokenExpire = Config('app.tokenExpire');
                $refrshTokenExpire = Config('app.refrshTokenExpire');

                #AccessToken 
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $tokenExpire minutes"));
                $encrypToken = System::EncryptData($format);
                $profile['access_token'] = $encrypToken;

                #RefreshToken
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $refrshTokenExpire minutes"))."::refresh";
                $encrypToken = System::EncryptData($format);
                $profile['refresh_token'] = $encrypToken;

                \App\System::APILogWrite($request->all(),$this->successResponse($profile,'Participate registration completed successfully',200,$now));
                return $this->successResponse($profile,'Participate registration completed successfully',200,$now);


    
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
                'device_id' => 'required',
                'surveyer_date_of_birth' => 'required',
                'surveyer_gender' => 'required',
                'surveyer_age' => 'required',
                'surveyer_religion' => 'required',
                'surveyer_occupation' => 'required'
            ]);


            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->validationErrorResponse($validator->errors(),400,$now));
                return $this->validationErrorResponse($validator->errors(),400,$now);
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
            $participate->participate_date_of_birth= $request->surveyer_date_of_birth;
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

                #surveyer_id
                $profile['surveyer_id'] = $surveyer->id;
                 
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
     * Profile Logout
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appUserProfileLogout(Request $request){

        try{
            $now = date('Y-m-d H:i:s');
            #DeviceIdAndFIrebase
            $firebase_token_update = User::where('id',$request->user->id)->update(['firebase_token'=>""]);
            
            \App\System::APILogWrite($request->all(),$this->successResponse($firebase_token_update,'Profile logout successfully',200,$now));
            return $this->successResponse($firebase_token_update,'Profile logout successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     * User Forget Mobile  OTP Send
     * @param $mobile_number ;
     * @param $user_role ;
     * @return 
     */

     public function appUserForgetMobileOTPSend(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'user_mobile' => 'required|numeric',
                'user_role' => 'required|in:participate,surveyer',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->validationErrorResponse($validator->errors(),400,$now));
                return $this->validationErrorResponse($validator->errors(),400,$now);
            }

           
            $user_mobile = substr($request->user_mobile, -11);
            $operator = System::MobileNumberVerifyed($user_mobile);

            if(empty($operator))
                throw new \Exception("Please enter 11 Digit Mobile Number.");
            
            $current_user_info = User::where('user_mobile', $user_mobile)->where('user_role',$request->user_role)->where('status',"active")->first();
            
            if(!isset($current_user_info->id))
                throw new \Exception('No account found of this mobile number: '.$user_mobile.'. Please Sign up');
            
            $data['has_account']= true;
            $data['user_mobile']= $user_mobile;

            #OTP Send Request
            $now = date('Y-m-d H:i:s');
            $today = date('Y-m-d');
            $expired_time = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s") . " +5 minutes"));
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)->where('send_date', $today)->count();

            if ($client_otp_info <= 10) {

                $client_otp = mt_rand(1000, 9999);
                
                $message = 'Surveylancer verification code is ' . $client_otp;

                $otp_send = OTP::SendSMS($user_mobile, $message);

                
                $client_otp_data_info = array(
                    'msisdn' => $user_mobile,
                    'operator' => '',
                    'otp_for' => 'forget-password',
                    'secret_key' => $client_otp,
                    'send_date' => date('Y-m-d'),
                    'send_time' => $now,
                    'expired_time' => $expired_time,
                    'verify_status' => 0,
                    'otp_status' => '1',
                    'created_at' => $now,
                    'updated_at' => $now,
                );


                $client_otp_send = \DB::table('otp_tbl')->insert($client_otp_data_info);
                System::CustomLogWritter('smslog', 'otp_send_log', json_encode($client_otp_data_info));

                \App\System::APILogWrite($request->all(),$this->successResponse($data,'OTP has been send successfully',200,$now));
                return $this->successResponse($data,'OTP has been send successfully',200,$now);


            } else {
                throw new \Exception("Your today OTP limit is over, try at tomorrow.");
            }
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     * User Forget Mobile OTP Verify
     * @param $mobile_number ;
     * @param $user_role ;
     * @param $otp_code ;
     * @return 
     */

     public function appUserForgetMobileOTPVerify(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'user_mobile' => 'required|numeric',
                'otp_code' => 'required|numeric',
                'user_role' => 'required|in:participate,surveyer',
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->validationErrorResponse($validator->errors(),400,$now));
                return $this->validationErrorResponse($validator->errors(),400,$now);
            }

            $data['has_account']= true;
            $user_mobile = substr($request->user_mobile, -11);
            $operator = System::MobileNumberVerifyed($user_mobile);

            if(empty($operator))
                throw new \Exception("Please enter 11 Digit Mobile Number.");

            #usercheck 
            $current_user_info = User::where('user_mobile', $user_mobile)->where('user_role',$request->user_role)->where('status',"active")->first();
            
            if(!isset($current_user_info->id))
                throw new \Exception('No account found of this mobile number: '.$user_mobile.'. Please Sign up');
            

            #OTPVerify
            $client_otp_info = OTP::where('msisdn', $user_mobile)
                ->where('expired_time', '>=', $now)
                ->where('verify_status', 0)
                ->orderBy('id', 'desc')
                ->first();
            
            if (isset($client_otp_info) && !empty($client_otp_info) && ($client_otp_info->secret_key == trim($request->otp_code))) {
                
                $client_otp_info->verify_status=1;
                $client_otp_info->save();

                \App\System::APILogWrite($request->all(),$this->successResponse($data,'OTP has been verified successfully',200,$now));
                return $this->successResponse($data,'OTP has been verified successfully',200,$now);

            }else throw new \Exception("Incorrect OTP");
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }

     /**
     * User forget password reset
     * @param $mobile_number ;
     * @param $passowrd ;
     * @param $user_role ;
     * @param $device_id ;
     * @return $access_token
     */

     public function appUserForgetPasswordReset(Request $request){

        try{

            $now = date('Y-m-d H:i:s');

            $validator = Validator::make($request->all(), [
                'password' => 'required|min:4',
                'confirm_password' => 'required|same:password',
                'user_mobile' => 'required|numeric|digits:11',
                'user_role' => 'required|in:participate,surveyer'
            ]);

            if ($validator->fails()) {
                \App\System::APILogWrite($request->all(),$this->validationErrorResponse($validator->errors(),400,$now));
                return $this->validationErrorResponse($validator->errors(),400,$now);
            }

            $firebase_token = $request->firebase_token ??"";

            #usercheck 
            $current_user_info = User::where('user_mobile', $request->user_mobile)->where('user_role',$request->user_role)->where('status',"active")->first();
            
            if(!isset($current_user_info->id))
                throw new \Exception('No account found of this mobile number: '.$request->user_mobile.'. Please Sign up');

            #PasswordReset
            $current_user_info->password= bcrypt($request->password);
            $current_user_info->plain_password= $request->password;
            $current_user_info->updated_at= $now;
            $current_user_info->save();

            $user_mobile = substr($request->user_mobile, -11);
            $operator = System::MobileNumberVerifyed($user_mobile);

            if(empty($operator))
                throw new \Exception("Please enter 11 Digit Mobile Number.");

            $credentials = [
                'user_mobile' => substr($request->input('user_mobile'),-11),
                'password'=>$request->input('password'),
                'user_role'=>$request->input('user_role'),
                'status'=> "active"
            ];

            if (Auth::attempt($credentials)) {

                #DeviceIdAndFIrebase
                if(!empty($firebase_token)){
                    $device_update = User::where('id',Auth::user()->id)->update(['device_id'=>$request->device_id,'firebase_token'=>$request->firebase_token]);
                }
                

                $secretKey = Config('app.appToken');
                $tokenExpire = Config('app.tokenExpire');
                $refrshTokenExpire = Config('app.refrshTokenExpire');

                #AccessToken 
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $tokenExpire minutes"));
                $encrypToken = System::EncryptData($format);
                $profile['access_token'] = $encrypToken;

                #RefreshToken
                $format = date('Y-m-d H:i:s')."::".$secretKey."::".Auth::user()->id."::".date("Y-m-d H:i:s", strtotime(" + $refrshTokenExpire minutes"))."::refresh";
                $encrypToken = System::EncryptData($format);
                $profile['refresh_token'] = $encrypToken;

                \App\System::APILogWrite($request->all(),$this->successResponse($profile,'Password updated successfully',200,$now));
                return $this->successResponse($profile,'Password updated successfully',200,$now);


    
            }else {
                System::APILogWrite($request->all(),$this->errorResponse("Incorrect combinations.Please try again.",401,$now));
                return $this->errorResponse("Incorrect combinations.Please try again.",401,$now);
            }   

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }


     /**
     * appTokenRegenarate
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function appTokenRegenerate(Request $request){

        try{
            $now = date('Y-m-d H:i:s');
            $secretKey = Config('app.appToken');
            $format = \App\System::RandomStringNum(18)."::$secretKey::".date('YmdHis');
            $encrypToken = \App\System::EncryptData($format);
            $decrypToken = \App\System::DecryptData($encrypToken);

            $data['appToken'] = $encrypToken;

            return $this->successResponse($data,'App Token has been re-generated successfully',200,$now);
            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }


}
