<?php

namespace App\Jobs;

use App\User;
use App\System;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class BulkPushProcessJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $job_data;
    protected $push_data;
    protected $push_result;
    public function __construct($job_data,$push_data,$push_result)
    {
        $this->job_data = $job_data;
        $this->push_data = $push_data;
        $this->push_result = $push_result;

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try{
        
            $job_info = $this->job_data;
            System::CustomLogWritter('temp','job_info',json_encode($job_info));
            $campaign_info = \App\Campaign::where('id',$job_info['campaign_id'])->whereIn('campaign_status', array('1','5'))->first();

            #UserTOkenCollect
            $userlist = User::whereNotNull('users.firebase_token')->where('users.status','active')->whereIn('users.user_role', ['participate', 'surveyer'])
            ->join('participate_tbl','users.user_mobile','LIKE','participate_tbl.participate_mobile')
            ->where(function ($query) use($job_info) {

                if ($job_info['district'] !='all') {
                    $query->where('participate_tbl.participate_district', 'LIKE',$job_info['district']);
                }

                if ($job_info['gender'] !='all') {
                    $query->where('participate_tbl.participate_gender', 'LIKE',$job_info['gender']);
                }

                if ($job_info['age'] !='all') {
                    $query->where('participate_tbl.participate_age', 'LIKE',$job_info['age']);
                }
            })
            ->select('users.*')
            ->get();

            

            #Results
            $results= $this->push_result->results;

            foreach($userlist as $key => $user){
                
                $push_table_data['push_message_id'] = isset($results[$key]->message_id)?$results[$key]->message_id:0;
                $push_table_data['push_user_id'] = $user->id;
                $push_table_data['push_type'] = $this->push_data->push_type;
                $push_table_data['push_service'] = $this->push_data->push_type;
                $push_table_data['push_key'] = $this->push_data->push_type;
                $push_table_data['push_status'] = isset($results[$key]->message_id)?1:0;
                $push_table_data['push_title'] = !empty($this->push_data)? ((isset($campaign_info->campaign_title)&&!empty($campaign_info->campaign_title))? $campaign_info->campaign_title:''):'';
                $push_table_data['push_campaign_id'] = !empty($this->push_data)? $job_info['campaign_id']:'';
                $push_table_data['push_image'] = !empty($this->push_data)? ((isset($campaign_info->campaign_image)&&!empty($campaign_info->campaign_image))? $campaign_info->campaign_image:''):'';
                $push_table_data['push_content_detail'] = !empty($this->push_data)? ((isset($campaign_info->campaign_description)&&!empty($campaign_info->campaign_description))? $campaign_info->campaign_description:''):'';
                $push_table_data['district'] = !empty($this->push_data)? ((isset($job_info['district'])&&!empty($job_info['district']))? $job_info['district']:''):'';
                $push_table_data['gender'] = !empty($this->push_data)? ((isset($job_info['gender'])&&!empty($job_info['gender']))? $job_info['gender']:''):'';
                $push_table_data['age'] = !empty($this->push_data)? ((isset($job_info['age'])&&!empty($job_info['age']))? $job_info['age']:''):'';

                $push_table_data_insert = \App\PushNotify::updateOrCreate(
                    [
                        'push_user_id'=>$push_table_data['push_user_id'],
                        'push_campaign_id'=>$push_table_data['push_campaign_id']
                    ],
                    $push_table_data
                );


                \App\System::EventLogWrite("insert,push_notification_tbl | user_id: $user->id",json_encode($push_table_data_insert));
            }

            $message = "Job end --> Campaign: $job_info[campaign_id] | district: $job_info[district] | gender: $job_info[gender] | age: $job_info[age] | push_message_id : $this->push_data->push_message_id";

            System::CustomLogWritter('job','push_process_job',$message);


        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine().", Request data".json_encode($job_info);
            \App\System::ErrorLogWrite($message);
            $message = "Job end -->Failed: $message | Campaign: $job_info[campaign_id] | district: $job_info[district] | gender: $job_info[gender] | age: $job_info[age]";
            System::CustomLogWritter('job','push_process_job',$message);
        }
    }
}
