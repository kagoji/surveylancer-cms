<?php

namespace App;

use DateTime;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\Model;

/*******************************
#
## System Model
#
 *******************************/

class System extends Model
{


    /********************************************
    ## CustomLogWritter
     *********************************************/

    public static function CustomLogWritter($log_dir,$file_type_name,$message){

        if (!file_exists(storage_path($log_dir)))
            mkdir(storage_path($log_dir), 0777, true);

        $logFile= storage_path($log_dir.'/'.$file_type_name)."_".date("d_m_Y").".txt";
        $time = date("d-m-Y H:i:s");
        $file = fopen($logFile, (file_exists($logFile)) ? 'a' : 'w');
        fwrite($file,"$time - $file_type_name --> $message\n");

        fclose($file);

        return true;
    }

    /********************************************
    ## RandomStringNum
     *********************************************/
    public static function RandomStringNum($length)
    {
        $key = '';
        $keys = array_merge(range(0, 9), range('a', 'z'), range(0, 9), range('A', 'Z'));
        for ($i = 0; $i < $length; $i++) {
            $key .= $keys[array_rand($keys)];
        }
        return $key;
    }


    /********************************************
    ## AccessLogWrite
     *********************************************/
    public static function AccessLogWrite(){

        $page_title = \Request::route()->getName();
        $page_url   = \Request::fullUrl();
        $client_ip  = \App\System::get_client_ip();
        $client = \App\System::getBrowser();


        if(\Auth::check()){
            $user_id=  \Auth::user()->id;
        }else
            $user_id= 'user';


        $now = date('Y-m-d H:i:s');
        $access_data = [

            'access_client_ip' => $client_ip,
            'access_user_id'   => $user_id,
            'access_browser'   => isset($client['userAgent'])?$client['userAgent']:'',
            'access_platform'  => isset($client['platform'])?$client['platform']:'',
            'access_message'   => $page_title.','.$page_url,
        ];


        #TextLog
        $message = $client_ip.'|'.$user_id.'|'.$page_title.'|'.$page_url.'|'.$client['userAgent'].'|'.$client['platform'];
        \App\System::CustomLogWritter("access_log","access_log",$message);



        return true;

    }

    /********************************************
    ## EventLogWrite
     *********************************************/
    public static function EventLogWrite($event_type,$event_data){

        $page_url   = \Request::fullUrl();
        $client_ip  = \App\System::get_client_ip();
        $client 	= \App\System::getBrowser();

        if(\Auth::check())
            $user_id = \Auth::user()->id;
        else
            $user_id = 'user';

        $now = date('Y-m-d H:i:s');
        $event_insert = [

            'event_client_ip' => $client_ip,
            'event_user_id'   => $user_id,
            'event_request_url' => $page_url,
            'event_type'  => $event_type,
            'event_data'  => $event_data,
            'event_browser'  => isset($client['userAgent'])?$client['userAgent']:'',
            'event_platform'  => isset($client['platform'])?$client['platform']:''

        ];


        /***********Text Log**************************/

        $message = $client_ip.'|'.$user_id.'|'.$page_url.'|'.$event_type.'|'.$event_data;

        \App\System::CustomLogWritter("eventlog","event_log",$message);



        return true;

    }

    /********************************************
    ## ErrorLogWrite
     *********************************************/
    public static function ErrorLogWrite($error_data){

        $page_url   = \Request::fullUrl();
        $client_ip  = \App\System::get_client_ip();
        $client = \App\System::getBrowser();

        if(\Auth::check())
            $user_id = \Auth::user()->id;
        else
            $user_id = 'user';


        $now = date('Y-m-d H:i:s');
        $error_insert = [
            'error_client_ip' => $client_ip,
            'error_user_id'   => $user_id,
            'error_request_url' => $page_url,
            'error_data'  => $error_data,
            'error_browser'  => isset($client['userAgent'])?$client['userAgent']:'',
            'error_platform'  => isset($client['platform'])?$client['platform']:''

        ];


        /***********Text Log**************************/

        $message = $client_ip.'|'.$user_id.'|'.$page_url.'|'.$error_data;

        \App\System::CustomLogWritter("errorlog","error_log",$message);



        return true;

    }

    /********************************************
    ## AuthLogWrite
     *********************************************/
    public static function AuthLogWrite($auth_status){
        $client_ip  = \App\System::get_client_ip();
        $client = \App\System::getBrowser();

        if(\Auth::check()){

            $user_id = \Auth::user()->id;

            if($auth_status=='login')
                $auth_type = "LogIn";
            else $auth_type = "LogOut";



            $now = date('Y-m-d H:i:s');
            $auth_insert = [

                'auth_client_ip' => $client_ip,
                'auth_user_id'   => $user_id,
                'auth_browser'   => $client['browser'],
                'auth_platform'  => $client['platform'],
                'auth_type'      => $auth_type,
            ];


            #AuthTextLog
            $message = $client_ip.'|'.$user_id.'|'.$auth_type.'|'.$client['browser'].'|'.$client['platform'];
            \App\System::CustomLogWritter("authlog","auth_log",$message);

        }

        return true;

    }

    /********************************************
    ## APILogWrite
     *********************************************/
    public static function APILogWrite($resquest_data,$request_response){

        $page_title = \Request::route()->getName();
        $page_url   = \Request::fullUrl();
        $client_ip  = \App\System::get_client_ip();
        $client     = \App\System::getBrowser();


        if(\Auth::check())
            $user_id = \Auth::user()->id;
        else
            $user_id = 'user';


       // $response_type = isset($request_response['status'])&&$request_response['status']=='success'? 'success':'errors';
        $response_type = 'success';

        $now = date('Y-m-d H:i:s');
        $api_data = [
            'api_client_ip' => $client_ip,
            'api_user_id'   => $user_id,
            'api_browser'   => $client['browser'],
            'api_platform'  => $client['platform'],
            'api_url'       => $page_url,
            'api_request'      => json_encode($resquest_data),
            'api_response_type'     => $response_type,
            'api_response'  => json_encode($request_response),
        ];



        /***********Text Log**************************/
        $message = PHP_EOL."Request : ".$client_ip.'|'.$user_id.'|'.$page_title.'|'.$page_url.'| '.json_encode($resquest_data).' |'.$client['browser'].'|'.$client['platform']."-->>Response : ".json_encode($request_response);

        \App\System::CustomLogWritter("apilog","api_log",$message);


        return true;

    }


    /********************************************
    ## get_client_ip
     *********************************************/
    public static function get_client_ip() {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if(getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if(getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if(getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if(getenv('HTTP_FORWARDED'))
            $ipaddress = getenv('HTTP_FORWARDED');
        else if(getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';

        if($ipaddress=='::1')
            $ipaddress = getHostByName(getHostName());

        return $ipaddress;
    }



    /********************************************
    ## getBrowser
     *********************************************/

    public static function getBrowser(){

        $u_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT']:'Unknown';
        $bname = 'Unknown';
        $platform = 'Unknown';
        $version= '';

        //First get the platform?
        if(preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $u_agent)){

            preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $u_agent,$matches);

            $platform = $matches[0];

        }
        elseif (preg_match('/linux/i', $u_agent)) {
            $platform = 'linux';

        }elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
            $platform = 'mac';
        } elseif(preg_match('/windows|win32/i', $u_agent)) {
            $platform = 'windows';
        } else {
            $platform = 'Unknown';
        }

        // Next get the name of the useragent yes seperately and for good reason
        if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)) {
            $bname = 'Internet Explorer';
            $ub = "MSIE";
        } elseif(preg_match('/Firefox/i',$u_agent)) {
            $bname = 'Mozilla Firefox';
            $ub = "Firefox";
        } elseif(preg_match('/Chrome/i',$u_agent)) {
            $bname = 'Google Chrome';
            $ub = "Chrome";
        } elseif(preg_match('/Safari/i',$u_agent)) {
            $bname = 'Apple Safari';
            $ub = "Safari";
        } elseif(preg_match('/Opera/i',$u_agent)) {
            $bname = 'Opera';
            $ub = "Opera";
        } elseif(preg_match('/Netscape/i',$u_agent)) {
            $bname = 'Netscape';
            $ub = "Netscape";
        } else {
            $bname = 'Netscape';
            $ub='Unknown';
        }

        // finally get the correct version number
        $known = array('Version', $ub, 'other');
        $pattern = '#(?<browser>' . join('|', $known) .
            ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
        if (!preg_match_all($pattern, $u_agent, $matches)) {
            // we have no matching number just continue
        }
        // see how many we have
        $i = count($matches['browser']);
        if ($i != 1) {
            //we will have two since we are not using 'other' argument yet
            //see if version is before or after the name
            if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
                $version= isset($matches['version'][0])?$matches['version'][0]:'';
            } else {
                $version= isset($matches['version'][1]) ? $matches['version'][1]:'';
            }
        }
        else {
            $version= isset($matches['version'][0])?$matches['version'][0]:'';
        }

        // check if we have a number
        if ($version==null || $version=="") {$version="?";}

        return array(
            'userAgent' => $u_agent,
            'browser'   => $bname,
            'version'   => $version,
            'platform'  => $platform,
        );
    }


    /********************************************
    ## ForgotPasswordEmail
     *********************************************/
    public static function ForgotPasswordEmail($users_id,$reset_url){



        $now = date('Y-m-d H:i:s');

        try{

            $user_info=\App\User::where('id',$users_id)->first();

            if(isset($user_info)){
                $users_id=$user_info->id;
                $users_type=$user_info->user_type;
                $users_email=$user_info->email;

            }else{
                return \Redirect::back()->with('message',"Invalid User ID!");
            }

            $data['user_info'] = $user_info;
            $data['reset_url'] = $reset_url;

            $user_email = $users_email;
            $user_name = $user_info->name;


            \Mail::send('forgot.forget-password-mail', $data, function($message) use ($user_email,$user_name) {

                $message->to($user_email,$user_name)->subject('Password Recovery');

            });

            \App\System::EventLogWrite('send-mail,forget-password-verification',json_encode($data));
            \Session::flash('errormessage', 'Please check your inbox!');
            return true;

        }catch (\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            \Session::flash('errormessage', $e->getMessage());
            return false;
        }

    }





    /**********************************************************
    ## MSISDNTrack
     *************************************************************/

    public static function MSISDNTrack(){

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

            return $mobile_number;

        } else {
            return 'NO_MSISDN';
        }
    }

    /**********************************************************
    ## MobileDesktopPlatformCheck
     *************************************************************/

    public static function MobileDesktopPlatformCheck(){

        $_SERVER['ALL_HTTP'] = isset($_SERVER['ALL_HTTP']) ? $_SERVER['ALL_HTTP'] : '';

        $mobile_browser = '0';

        $agent = isset($_SERVER['HTTP_USER_AGENT'])?strtolower($_SERVER['HTTP_USER_AGENT']):'';

        if(preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|iphone|ipad|ipod|android|xoom)/i', $agent))
            $mobile_browser++;

        if((isset($_SERVER['HTTP_ACCEPT'])) and (strpos(strtolower($_SERVER['HTTP_ACCEPT']),'application/vnd.wap.xhtml+xml') !== false))
            $mobile_browser++;

        if (strpos(strtolower($agent),' ppc;')>0) {
            $mobile_browser++;
        }
        if(isset($_SERVER['HTTP_X_WAP_PROFILE']))
            $mobile_browser++;

        if(isset($_SERVER['HTTP_PROFILE']))
            $mobile_browser++;

        $mobile_ua = substr($agent,0,4);
        $mobile_agents = array(
            'w3c ','acs-','alav','alca','amoi','audi','avan','benq','bird','blac',
            'blaz','brew','cell','cldc','cmd-','dang','doco','eric','hipt','inno',
            'ipaq','java','jigs','kddi','keji','leno','lg-c','lg-d','lg-g','lge-',
            'maui','maxo','midp','mits','mmef','mobi','mot-','moto','mwbp','nec-',
            'newt','noki','oper','palm','pana','pant','phil','play','port','prox',
            'qwap','sage','sams','sany','sch-','sec-','send','seri','sgh-','shar',
            'sie-','siem','smal','smar','sony','sph-','symb','t-mo','teli','tim-',
            'tosh','tsm-','upg1','upsi','vk-v','voda','wap-','wapa','wapi','wapp',
            'wapr','webc','winw','xda','xda-'
        );

        if(in_array($mobile_ua, $mobile_agents))
            $mobile_browser++;

        if(strpos(strtolower($_SERVER['ALL_HTTP']), 'operamini') !== false)
            $mobile_browser++;
        //if((strpos(strtolower($_SERVER['HTTP_USER_AGENT']), ‘windows’) !== false) && (strpos(strtolower($_SERVER['HTTP_USER_AGENT']), ‘phone’) !== true))
        // Pre-final check to reset everything if the user is on Windows
        if(strpos($agent, 'windows') !== false)
            $mobile_browser=0;

        // But WP7 is also Windows, with a slightly different characteristic
        if(strpos($agent, 'windows phone') !== false)
            $mobile_browser++;
        if (strpos(strtolower($_SERVER['HTTP_USER_AGENT']),'windows ce')>0) {
            $mobile_browser++;
        }
        else if (strpos(strtolower($_SERVER['HTTP_USER_AGENT']),'windows')>0) {
            $mobile_browser=0;
        }

        if (strpos(strtolower($_SERVER['HTTP_USER_AGENT']),'iemobile')>0) {
            $mobile_browser++;
        }

        if($mobile_browser >0)
            return 'mobile';
        else
            return 'desktop';
    }


    /**********************************************************
    ## MultiArraySerach
     *************************************************************/

    public static function MultiArraySerach($search,$search_key,$array){

        foreach ($array as $key => $value) {
            if ($value[$search_key] == $search) {
                return $key;
            }
        }
        return -1;
    }


    /**********************************************************
    ## NumberHide
     *************************************************************/
    public static function  NumberHide($phone)
    {
        $lenth = strlen(trim($phone));
        $result = substr($phone, 0, 4);
        $result .= "*****";
        $result .= substr($phone, -4, 4);
        return $result;

    }

    /********************************************
    ## EncryptData
     *********************************************/

    public static function EncryptData($plaintext){
        $secretKey = 'myName070233SurvyeLtech';
        // $cipher = 'AES-128-CBC';
        // $iv = "a1b2c3d4e5f6g7h8";
        // $ciphertext = openssl_encrypt($plaintext, $cipher, $secretKey, $options=0, $iv);

        $ciphertext = Crypt::encryptString($plaintext, $secretKey);

        return $ciphertext;
    }


    /********************************************
    ## DecryptData
     *********************************************/

    public static function DecryptData($ciphertext){

        $secretKey = 'myName070233SurvyeLtech';
        // $cipher = 'AES-128-CBC';
        // $iv = "a1b2c3d4e5f6g7h8";

        // $entities = array('%21', '%2A', '%27', '%28', '%29', '%3B', '%3A', '%40', '%26', '%3D', '%2B', '%24', '%2C', '%2F', '%3F', '%25', '%23', '%5B', '%5D');
        // $replacements = array('!', '*', "'", "(", ")", ";", ":", "@", "&", "=", "+", "$", ",", "/", "?", "%", "#", "[", "]");
        // $ciphertext_filter=str_replace($entities, $replacements, $ciphertext);

        // $ciphertext_filter = (urlencode(urldecode($ciphertext_filter)) === $ciphertext_filter)?urldecode($ciphertext_filter):$ciphertext_filter;


        // $original_plaintext = openssl_decrypt($ciphertext_filter, $cipher, $secretKey, $options=0, $iv);

        $original_plaintext = Crypt::decryptString($ciphertext, $secretKey);

        return $original_plaintext;
    }


    /********************************************
    ## RemainingDay
     *********************************************/
    public static function RemainingDay($start,$end)
    {
        $date1 = new DateTime($start);  //current date or any date
        $date2 = new DateTime($end);   //Future date
        $diff = $date2->diff($date1)->format("%a");  //find difference
        $days = intval($diff);   //rounding days
        return $days;
    }


    /*************************************
     ## TimeDifferenceCal
     *************************************/

    public static function TimeDifferenceCal($date){
        $seconds  = strtotime(date('Y-m-d H:i:s')) - strtotime($date);

        $months = floor($seconds / (3600*24*30));
        $day = floor($seconds / (3600*24));
        $hours = floor($seconds / 3600);
        $mins = floor(($seconds - ($hours*3600)) / 60);
        $secs = floor($seconds % 60);

        if($seconds < 60)
            $time = $secs." seconds ago";
        else if($seconds < 60*60 )
            $time = $mins." min ago";
        else if($seconds < 24*60*60)
            $time = $hours." hours ago";
        else if($seconds < 24*60*60)
            $time = $day." day ago";
        else
            $time = $months." month ago";

        return $time;
    }

    /********************************************
    ## GetBenglaDate
     *********************************************/
    public static function GetBenglaDate($timestamp){


        $currentDate = date("j F Y", strtotime($timestamp));
        $engDATE = array(1,2,3,4,5,6,7,8,9,0,'January','February','March','April','May','June','July','August','September','October','November','December','Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday');
        $bangDATE = array('১','২','৩','৪','৫','৬','৭','৮','৯','০','জানুয়ারী','ফেব্রুয়ারী','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর','শনিবার','রবিবার','সোমবার','মঙ্গলবার','
        বুধবার','বৃহস্পতিবার','শুক্রবার'
        );


        $convertedDATE = str_replace($engDATE, $bangDATE, $currentDate);

        return $convertedDATE;

    }


    /********************************************
    ## CurrectImageSize
     *********************************************/
    public static function CurrectImageSize($maxwidth,$maxheight,$current){

        list($width, $height) = getimagesize($current);

        return ( ($width == $maxwidth) && ($height == $maxheight) );
    }




    /********************************************
    ## BanglaToEnglish
     *********************************************/
    public static function EnglishToBangla($number){

        $bang = array('১','২','৩','৪','৫','৬','৭','৮','৯','০');
        $eng = array(1,2,3,4,5,6,7,8,9,0);


        $convertednumber = str_replace($eng,$bang, $number);

        return $convertednumber;
    }



    /********************************************
    ## BanglaPagination
     *********************************************/
    public static function BanglaPagination($currentpaginate){

        $eng = array(1,2,3,4,5,6,7,8,9,0);
        $bang = array('১','২','৩','৪','৫','৬','৭','৮','৯','০');

        $firstconvertion = str_replace($eng, $bang, $currentpaginate);
        $page = preg_match_all("/<a.*?href\s*=\s*['\"](.*?)['\"]/", $firstconvertion, $matches);

        $replace = str_replace($bang,$eng,$matches[0]);

        $final_repalce = str_replace($matches[0], $replace, $firstconvertion);

        return $final_repalce;

    }

     /********************************************
    ## ApiErrorLogWrite
     *********************************************/
    public static function ApiErrorLogWrite($error_data){

        $page_url   = \Request::fullUrl();
        $client_ip  = \App\System::get_client_ip();


        if(\Auth::check())
            $user_id = \Auth::user()->id;
        else
            $user_id = 'user';

        $now = date('Y-m-d H:i:s');

        /***********Text Log**************************/

        $message = $client_ip.'|'.$user_id.'|'.$page_url.'|'.$error_data;

        \App\System::CustomLogWritter("apierrorlog","api_error_log",$message);

        return true;

    }

     /**********************************************************
    ## Function for MobileNumberVerifyed
     *************************************************************/

    public static function MobileNumberVerifyed($mobileno){

        $mobileno = preg_replace("/^[^0-9]*(88)?0/", "", $mobileno);
        if (strncmp($mobileno, '11', 2) == 0) {
            $op = 'citycell';
        } else if (strncmp($mobileno, '15', 2) == 0) {
            $op = 'teletalk';
        } else if (strncmp($mobileno, '16', 2) == 0) {
            $op = 'airtel';
        } else if (strncmp($mobileno, '17', 2) == 0) {
            $op = 'gp';
        }else if (strncmp($mobileno, '13', 2) == 0) {
            $op = 'gp';
        } else if (strncmp($mobileno, '18', 2) == 0) {
            $op = 'robi';
        } else if (strncmp($mobileno, '19', 2) == 0) {
            $op = 'blink';
        }else if (strncmp($mobileno, '14', 2) == 0) {
            $op = 'blink';
        }else {
            return 0;
        }
        return $op;
    }

    /**********************************************************
    ## Function for Device Serial Check
     *************************************************************/
    public static function SerialNumberCheck($serial_number) {
        // Serial number must be between 5 and 20 characters long
        if (strlen($serial_number) < 5 || strlen($serial_number) > 20) {
          return false;
        }
        
        // Serial number must only contain letters, digits, and hyphens
        if (!preg_match('/^[a-zA-Z0-9-]+$/', $serial_number)) {
          return false;
        }
        
        return true;
      }


      /**********************************************************
    ## MultiArraySerach
     *************************************************************/

    public static function MultiArraySearchForValue($search,$array){
        foreach ($array as $value) {
            if($value==$search)
                return true;
        }
        return false;
    }



####################### End #####################################
}
