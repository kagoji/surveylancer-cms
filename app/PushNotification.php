<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PushNotification extends Model
{

	protected $table='push_notifications';

    protected $fillable = [
        'push_message_id',
        'push_type',
        'push_content_detail',
        'push_status'
    ];

	/**
	* Android FCM Notification Send
	*
	* @param string $img_location, $slug, $img_ext
	* @return image_path.
	*/
	public static function AndroidFirbaseNotication($push_data,$push_type)
	{
	   $app_push_key = 'AAAAsSnjgao:APA91bEqEH73c7383cZ2VZEDld4m3HsY70mGKviNdP4C_avq2wwWMXwF_QtW5IcOa1B_l5b2ecsf79JzRQtignJYOtasxvScJTXmKNoSQY2Td9WGtnbfazPVwg0181IXUvamTuhFbOzI';
	   $d = date('Y-m-d H:i:s');
	   $url = "https://fcm.googleapis.com/fcm/send";
	   $headers = array('Content-Type:application/json','Authorization:key='.$app_push_key,'Content-Length:' .strlen(json_encode($push_data)));
	   $ch = curl_init($url);
	   curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
	   curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($push_data));
	   curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	   curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	   curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	   curl_setopt($ch, CURLOPT_TIMEOUT, 5);
	   curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
	   curl_setopt($ch, CURLOPT_BINARYTRANSFER, 1);
	   curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
	
	   $curl_response = curl_exec($ch);
	   curl_close($ch);
	
	   $logdata=PHP_EOL."Request : ".json_encode($push_data)."| PushType: $push_type | Response : ".$curl_response;
	   \App\System::CustomLogWritter("push_notification",'android_push_notification',$logdata);
	
	   return $curl_response;
	}
}

