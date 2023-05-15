<?php

namespace App\Http\Middleware;

use Closure;
use App\User;
use App\System;
use Carbon\Carbon;
use App\Traits\APIResponse;

class AccessToken
{
    
    use APIResponse;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @token Format "CreateDate::Secretkey::userId::expiredate"
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        try{

            $now= date('Y-m-d H:i:s');
            $secretKey = Config('app.appToken');
            $encrypToken = request()->bearerToken();

            if(empty($encrypToken ))
                throw new \Exception('Authorization needed');

            $decrypToken = System::DecryptData($encrypToken);
            $token = explode('::',$decrypToken);

            if(!is_array($token))
                throw new \Exception('Authorization Token needed');

            if(!isset($token[1]) || empty($token[1]) || ($token[1]!=trim($secretKey)))
                throw new \Exception('Authorization Token not mached');

            
            if(!isset($token[3]) || empty($token[3]))
                throw new \Exception('Invalid Authorization Token format');

            #TokenExpired
            $expiryDate = Carbon::parse($token[3]);
            $currentDate = Carbon::now();

            if(!isset($token[4]) || empty($token[4]) || ($token[4]!='refresh')){

                if($currentDate->gt($expiryDate)) {
                    throw new \Exception('Token is Expired');
                }
            }

            #TokenCheck
            $user = User::find($token[2]);
            if(!isset($user->id))
                throw new \Exception('Access Token Invalid');
            
            #UserAdd
            $request->merge(['user' => $user]);
            return $next($request);


        } catch (\Exception $e) {
           
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            \App\System::APILogWrite($request->all(), $this->errorResponse($e->getMessage(),403,$now));
            return $this->errorResponse($e->getMessage(),403,$now);
        }
    }
}
