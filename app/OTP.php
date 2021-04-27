<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Classes\CustomLogger;

class OTP extends Model
{

    protected $table='otp_tbl';

    protected $fillable = [
        'msisdn',
        'operator',
        'otp_for',
        'secret_key',
        'send_time',
        'send_date',
        'expired_time',
        'verify_status',
        'otp_status',
        'otp_desc'
    ];


	/************************
	### SendSMS 
	************************/

	public static function SendSMS($mobileno,$text) {

		$plaintext=$text;
		$final_text = urlencode($text); 

		if (strlen($mobileno) == 10)
			$mobileno = "880" . $mobileno;
		if (strlen($mobileno) == 11)
			$mobileno = "88" . $mobileno;

		// $mobileno = "8801880195677";
		// $text ="hello";

		$curl_data = "&To=$mobileno&Message=$final_text";
	 

		// $url = "http://103.4.145.99/service/SDP/SMS_API/soap/send_sms.php?Username=follo&Password=follo28777&to=".$mobileno."&text=".$final_text."&category=28777&from=28777";

		#new api in 23/07/2020
		$url = "http://103.4.145.82/service/WebSMS/Client/A2P_API.php?Username=surveylancer&Password=Sur888v&From=8801847275229&To=".$mobileno."&Message=".$final_text;
		$ch = curl_init($url);
 
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$htmlText = curl_exec($ch);
		
		\App\OTP::SMSLogWrite($mobileno,$plaintext,$htmlText);
		curl_close($ch);
		
		//echo $htmlText;

		return $htmlText;
		// return true;
	}
	
	/********************************************
    ## SMSLogWrite 
    *********************************************/
    public static function SMSLogWrite($mobileno,$text,$delivery){
     
        /*$now = date('Y-m-d H:i:s');
        $sms_insert = [
                              
                                'received_mobile' => $mobileno,
                                'sms_body'   => $text,
								'delivery_report'=>$delivery,
                                'created_at'  => $now,
                                'updated_at'  => $now 

                        ];

         \DB::table('sms_log')->insert($sms_insert);*/

        /***********Text Log**************************/

        $message = $mobileno.'|'.$text.'|'.$delivery;

        \App\System::CustomLogWritter("smslog","sms_log",$message);

        return true;
    }



    /********************************************
    ## SendSMSForRegistration
    *********************************************/
    public static function SendSMSForRegistration($customer_mobile,$client_otp){

    	$message= 'Your verification code is '.$client_otp.', Please submit this code for verify your mobile number.';

        /*$response =\App\OTP::SendSMS($customer_mobile, $message);
    	return $response;*/



		$text = urlencode($message); 

		if (strlen($customer_mobile) == 10)
			$customer_mobile = "880" . $customer_mobile;
		if (strlen($customer_mobile) == 11)
			$customer_mobile = "88" . $customer_mobile;

		$curl_data = "&To=$customer_mobile&Message=$text";
	 

		#new api in 23/07/2020
		$url = "http://103.4.145.82/service/WebSMS/Client/A2P_API.php?Username=surveylancer&Password=Sur888v&From=8801847275229&To=".$customer_mobile."&Message=".$text;
		$ch = curl_init($url);
 
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$htmlText = curl_exec($ch);
		
		\App\OTP::SMSLogWrite($customer_mobile,$message,$htmlText);
		curl_close($ch);
		
		//echo $htmlText;

		return $htmlText;
		// return true;

    }



}
