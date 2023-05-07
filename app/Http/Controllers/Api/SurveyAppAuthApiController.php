<?php

namespace App\Http\Controllers\Api;

use App\OTP;
use App\User;
use App\System;
use Carbon\Carbon;
use App\Participate;
use App\Traits\APIResponse;
use Illuminate\Http\Request;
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
            
            $exitstingUser = User::where('device_id', $device_id)->first();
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

            if($currentDate->gt($expiryDate)) {
                throw new \Exception('Refresh Token is Expired');
            }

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
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            $device_id = (System::SerialNumberCheck($request->device_id)) ?$request->device_id:"";

            if(empty($device_id))
                throw new \Exception("Device Id is Required.");

            $credentials = [
                'user_mobile' => substr($request->input('user_mobile'),-11),
                'password'=>$request->input('password'),
                'user_role'=>$request->input('user_role'),
                'status'=> "active"
            ];

            if (Auth::attempt($credentials)) {

                #DeviceId 
                $device_update = User::where('id',Auth::user()->id)->update(['device_id'=>$request->device_id]);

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
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            $data['has_account'] = false;
            $user_mobile = substr($request->user_mobile, -11);
            $operator = System::MobileNumberVerifyed($user_mobile);

            if(empty($operator))
                throw new \Exception("Please enter 11 Digit Mobile Number.");
            
            $current_user_info = User::where('user_mobile', $user_mobile)->first();
            
            if(isset($current_user_info->id)){
                $data['has_account']=true;
                \App\System::APILogWrite($request->all(),$this->successResponse($data,'You already have an account. Please log in to continue',503,$now));
                return $this->successResponse($data,'You already have an account. Please log in to continue',503,$now);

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
                    'verify_status' => $verify_status,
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
                \App\System::APILogWrite($request->all(),$this->errorResponse($validator->errors(),400,$now));
                return $this->errorResponse($validator->errors(),400,$now);
            }

            $data['has_account']= false;
            $user_mobile = substr($request->user_mobile, -11);
            $operator = System::MobileNumberVerifyed($user_mobile);

            if(empty($operator))
                throw new \Exception("Please enter 11 Digit Mobile Number.");

            #OTPVerify
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)
                ->where('expired_time', '>=', $now)
                ->orderBy('id', 'desc')
                ->first();
            
            
            if (isset($client_otp_info) && !empty($client_otp_info) && ($client_otp_info->secret_key == trim($request->otp_code))) {
                
                $existing_participate_info = Participate::where('participate_mobile', $user_mobile)->first();
            
                if(isset($existing_participate_info->id)){
                    $data['has_account']=true;
                    \App\System::APILogWrite($request->all(),$this->successResponse($data,'You already have an account. Please log in to continue',503,$now));
                    return $this->successResponse($data,'You already have an account. Please log in to continue',503,$now);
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


     



}
