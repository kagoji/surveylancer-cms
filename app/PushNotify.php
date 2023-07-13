<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PushNotify extends Model
{
    
	/**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'push_notification_tbl';

    protected $guarded = [];
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    /*protected $fillable = [
        'push_message_id',
        'push_type',
        'push_service',
        'push_title',
        'push_campaign_id',
        'push_image',
        'push_content_detail',
        'district',
        'gender',
        'age',
        'push_key',
        'push_status'
    ];*/


    /********************************************
    ## CustomPushImage
     *********************************************/
    public static function CustomPushImage($img_location, $keywords_type, $img_ext)
    {
        $filename  = $keywords_type.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext;

        if (!file_exists('images/push-notification/'.$keywords_type.'/')) {
            mkdir('images/push-notification/'.$keywords_type.'/', 0777, true);
        }
        $path = 'images/push-notification/'.$keywords_type.'/'. $filename;
        \Image::make($img_location)->save($path);

        $image_host_path = 'http://cms.surveylancer.com/'.$path;
        return asset($path);
    }


    /********************************************
    ## FireBugPushData
     *********************************************/
    public static function FireBugPushData($push_data,$push_type)
    {

        $service_name='survey';

        // $host_url = 'AAAAQrlGScA:APA91bGzREVCNpZLnrcvBKZtVxe60K-1BtwDtjctGubbgbXDQblPJsfYXQ5cqq8oan4NfbsENPdmVbTCHDCiJkR-7Ga8fxXXZQW4Jz13dnDatO5I4hLUJQEuvH8IldhtipXPNM1-30YN'; //rajon;
        
        //$host_url = 'AAAAxkR6Bi8:APA91bGaIEIx-rIsUgRaMmJ1yFRR8FbSjLau4wQFa4EzS_3deG70OOFdSKrQGMYwBJOacPjPOTy24lE4IqvlDMfG7XdIM9T2gVj3wHCcfFUaxc4wCoXrDn8_HHWOgsqaEUzH2BfSegoq'; #final by surveylancer.lt@gmail.com
        
        $host_url = 'AAAAre5MQHk:APA91bFFEyBC-lz1zAmmbgjILmUXH_nqtdhZFbFdvRuczZS5T2tUkSnNL7DcCuMK_YA-zUYXC_a5NEe6Q4D6avAPb-C1aDWKuUleXfhTGgOBCZUlbi0av-NBG2advkNRrmdEI6qoMuXf'; #final by shohel new App

        $app_push_key = isset($host_url) && !empty($host_url)? $host_url :'';

        if(!empty($app_push_key)){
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

            $logdata=PHP_EOL."Request : ".json_encode($push_data)."| Response : ".$curl_response;
            \App\System::CustomLogWritter("push_notification",'push_notification_log',$logdata);

            return $curl_response;

        }else{
            $response = 'Push key empty or Invalid';
            $logdata=PHP_EOL."Request : ".json_encode($push_data)."| Response : ".$response;
            \App\System::CustomLogWritter("push_notification",'push_notification_log',$logdata);

            return $response;
        }

    }







}
