<?php

namespace App\Http\Middleware;

use Closure;
use App\System;
use App\Traits\APIResponse;

class AppToken
{
    use APIResponse;
    
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        try{

            $secretKey = Config('app.appToken');
            $now= date('Y-m-d H:i:s');
            $encrypToken = request()->bearerToken();

            if(empty($encrypToken ))
                throw new \Exception('Authorization needed');

            $decrypToken = System::DecryptData($encrypToken);
            $token = explode('::',$decrypToken);

            if(!is_array($token))
                throw new \Exception('Invalid Token');
            elseif(isset($token[1]) && !empty($token[1]) && ($token[1]==trim($secretKey))){
                return $next($request);
            }else{
                throw new \Exception('Authorization failed');
            }

        } catch (\Exception $e) {
           
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            System::APILogWrite($request->all(),$this->errorResponse($message,401,$now));
            return $this->errorResponse($e->getMessage(),401,$now);
        }
    }
}
