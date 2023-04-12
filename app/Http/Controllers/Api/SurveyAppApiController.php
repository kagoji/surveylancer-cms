<?php

namespace App\Http\Controllers\Api;

use App\User;
use App\System;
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
        //dd($request);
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
            
            if(isset($exitstingUser->id)){

                if($exitstingUser->status=='active'){

                    #AccessToken 
                    $format = date('Y-m-d H:i:s')."|".$secretKey."|".$exitstingUser->id."|".date("Y-m-d H:i:s", strtotime(" + $tokenExpire hours"));
                    $encrypToken = System::EncryptData($format);
                    $profile['access_token'] = $encrypToken;

                    #RefreshToken
                    $format = date('Y-m-d H:i:s')."|refresh-".$secretKey."|".$exitstingUser->id."|".date("Y-m-d H:i:s", strtotime(" + $tokenExpire hours"));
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
            }

            

        }catch(\Exception $e){
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,400,$now));
            return $this->errorResponse($e->getMessage(),400,$now);
        }
     }


}
