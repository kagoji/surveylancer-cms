<?php

namespace App\Http\Controllers\Api;

use App\User;
use App\System;
use Carbon\Carbon;
use App\Traits\APIResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SurveyAppApiController extends Controller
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


}
