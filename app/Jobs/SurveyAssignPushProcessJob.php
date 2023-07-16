<?php

namespace App\Jobs;

use App\User;
use App\System;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SurveyAssignPushProcessJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $survey_assign_id;
    public function __construct($survey_assign_id)
    {
        $this->survey_assign_id = $survey_assign_id;

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        

        try{

            #AssignInfoCheck
            $assign_info =\DB::table('surveyer_assign_tbl')->where('id',$this->survey_assign_id)->first();

            if(!isset($assign_info->id))
                throw new \Exception('Content Missing');

            #CampaignInfoCheck
            $campaign_info = \App\Campaign::where('id',$assign_info->assign_campaign_id)->whereIn('campaign_status', array('1','5'))->first();

            if(!isset($campaign_info->id))
                throw new \Exception('Campaign not found');
            
            #UserInfoCheck
            $user_info= User::where('user_mobile',$assign_info->assign_surveyer_mobile)->whereNotNull('users.firebase_token')->where('users.status','active')->whereIn('users.user_role', ['participate', 'surveyer'])->first();

            if(!isset($user_info->id))
                throw new \Exception('User not found');

            #PushDataSend
            $send_push_type='assign_survey';

            $push_data =[
                'type' => $send_push_type,
                'title' => (isset($campaign_info->campaign_title)&&!empty($campaign_info->campaign_title))? $campaign_info->campaign_title:'',
                'message' => (isset($campaign_info->campaign_description)&&!empty($campaign_info->campaign_description))? $campaign_info->campaign_description:'',
                'image' => (isset($campaign_info->campaign_image)&&!empty($campaign_info->campaign_image))? $campaign_info->campaign_image:'',
                'campaign_id' => $campaign_info->id,
            ];
            #PushAlert
            $data = ['to'=>$user_info->firebase_token,'data' =>$push_data];

            $push_alert_send = \App\PushNotify::FireBugPushData($data,$send_push_type);

            #PushInsert
            $result = json_decode($push_alert_send, false, 512, JSON_BIGINT_AS_STRING);
            $push_table_data['push_message_id'] = isset($result->multicast_id)?$result->multicast_id:0;

            if(isset($result->success) &&($result->success<=0))
                throw new \Exception('Notification Send Failed');
    
             $push_table_data['push_type'] = $send_push_type;
             $push_table_data['push_content_detail'] = json_encode($data);
             $push_table_data['push_status'] =  isset($result->success) &&($result->success>0)? 1:0;
             $push_table_data_insert = \App\PushNotification::firstorCreate(
                 [
                     'push_message_id'=>$push_table_data['push_message_id']
                 ],
                 $push_table_data
             );
             \App\System::EventLogWrite('insert,push_notification',json_encode($push_table_data_insert));


            #ProfileNotificationInsert
            $profile_push_table_data['push_message_id'] = $push_table_data['push_message_id'];
            $profile_push_table_data['push_user_id'] = $user_info->id;
            $profile_push_table_data['push_type'] = $send_push_type;
            $profile_push_table_data['push_service'] = $send_push_type;
            $profile_push_table_data['push_key'] = $send_push_type;
            $profile_push_table_data['push_status'] = $push_table_data['push_status'];
            $profile_push_table_data['push_title'] = !empty($push_data)? ((isset($campaign_info->campaign_title)&&!empty($campaign_info->campaign_title))? $campaign_info->campaign_title:''):'';
            $profile_push_table_data['push_campaign_id'] = !empty($push_data)? $campaign_info->id:'';
            $profile_push_table_data['push_image'] = !empty($push_data)? ((isset($campaign_info->campaign_image)&&!empty($campaign_info->campaign_image))? $campaign_info->campaign_image:''):'';
            $profile_push_table_data['push_content_detail'] = !empty($push_data)? ((isset($campaign_info->campaign_description)&&!empty($campaign_info->campaign_description))? $campaign_info->campaign_description:''):'';

            $profile_push_table_data_insert = \App\PushNotify::updateOrCreate(
                [
                    'push_user_id'=>$profile_push_table_data['push_user_id'],
                    'push_campaign_id'=>$profile_push_table_data['push_campaign_id']
                ],
                $profile_push_table_data
            );


            \App\System::EventLogWrite("insert,push_notification_tbl | user_id: $user_info->id",json_encode($profile_push_table_data_insert));

            $message = "Job end -->Complete |user_id: $user_info->id | survey_assign_id: $this->survey_assign_id";
            System::CustomLogWritter('job','push_process_job',$message);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine().", Request data".json_encode($this->survey_assign_id);
            \App\System::ErrorLogWrite($message);
            $message = "Job end -->Failed: $message | survey_assign_id: $this->survey_assign_id";
            System::CustomLogWritter('job','push_process_job',$message);
        }
    }
}
