<?php

namespace App\Http\Controllers;

use App\User;
use App\System;
use Illuminate\Http\Request;
use App\Jobs\BulkPushProcessJob;

class PushNotifyController extends Controller
{

    public function __construct()
    {
        $this->page_title = \Request::route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ?  $description['desc']:$this->page_title;
        \App\System::AccessLogWrite();

    }



    /********************************************
    ## EventOrNewsPushNotification
     *********************************************/
    public function EventOrNewsPushNotification()
    {
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.push.event-news-push',$data);
    }

    /********************************************
    ## EventOrNewsPushNotificationSend
     *********************************************/
    public function EventOrNewsPushNotificationSend(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $v = \Validator::make($request->all(), [
            'content_title'      => 'required',
            'content_desc'        => 'required',
        ]);

        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }

        try{

            $send_push_type='event';
            $push_title = $request->input('content_title');
            $push_content_detail = $request->input('content_desc');

            #PushImage
            if (!empty($request->file('content_filepath'))){

                $image = $request->file('content_filepath');
                $img_location=$image->getRealPath();
                $img_ext=$image->getClientOriginalExtension();
                $image_mobile=\App\PushNotify::CustomPushImage($img_location,$send_push_type,$img_ext);
                $content_filepath =$image_mobile;

            }else $content_filepath ='';

            #PushDataSend
            $send_push_type='event';

            $push_data =[
                'type' => $send_push_type,
                'title' => !empty($request->input('content_title'))?$request->input('content_title'):'',
                'message' => !empty($request->input('content_desc'))?$request->input('content_desc'):'',
                'image' => $content_filepath,
            ];
            #PushAlert
            $data = ['to'=>'/topics/globalSurveyLancer','data' =>$push_data];

            $push_alert_send = \App\PushNotify::FireBugPushData($data,$send_push_type);

            #PushInsert
            $result = json_decode($push_alert_send, false, 512, JSON_BIGINT_AS_STRING);
            $push_table_data['push_message_id'] = isset($result->message_id)?$result->message_id:0;

            if($push_table_data['push_message_id']==0)
                throw new \Exception('Notification Send Failed');
    
                $push_table_data['push_type'] = $send_push_type;
                $push_table_data['push_content_detail'] = json_encode($data);
                $push_table_data['push_status'] = isset($result->message_id)? 1:0;
                $push_table_data_insert = \App\PushNotification::firstorCreate(
                    [
                        'push_message_id'=>$push_table_data['push_message_id']
                    ],
                    $push_table_data
                );
                \App\System::EventLogWrite('insert,push_notification',json_encode($push_table_data_insert));

            return redirect()->back()->with('message','Push Alert Successfully Send.');


        }catch (\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage',$e->getMessage());
        }

    }


    /********************************************
    ## UserProfilePushNotificationList
     *********************************************/
    public function UserProfilePushNotificationList()
    {

        $all_content =  \App\PushNotify::whereNotIn('push_user_id',[-1])
                        ->leftJoin('users','push_notification_tbl.push_user_id','users.id')
                        ->orderBy('push_notification_tbl.id','DESC')
                        ->paginate(20);
                        

        $all_content->setPath(url('/user-profile/push/list'));
        $pagination = $all_content->render();
        $data['pagination'] = $pagination;
        $data['perPage'] = $all_content->perPage();
        $data['all_content'] = $all_content;

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.push.user-prodile-push-list',$data);
    }

    /********************************************
    ## AllPushNotificationList
     *********************************************/
    public function AllPushNotificationList()
    {

        $all_content =  \App\PushNotification::orderBy('id','DESC')->paginate(20);
                        
        $all_content->setPath(url('/all-notification/push/list'));
        $pagination = $all_content->render();
        $data['pagination'] = $pagination;
        $data['perPage'] = $all_content->perPage();
        $data['all_content'] = $all_content;

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;

//        echo '<pre>';
//        print_r($all_content);
//        exit;


        return view('pages.push.all-push-list',$data);
    }

    /********************************************
    ## CreateCampaignAlertPush
     *********************************************/
    public function CreateCampaignAlertPush()
    {
//        $data['all_district']=\App\Common::AllDistrict();
        $data['all_district']=\DB::table('districts')->orderBy('district_name')->get();
        $data['all_campaign'] = \DB::table('campaign_tbl')->whereIn('campaign_status', array('1','5'))->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
//
//        echo '<pre>';
//        print_r($data['all_district']);
//        exit;

        return view('pages.push.campaign-alert-push',$data);
    }

    public function AjaxGetUpazilla($district)
    {
//        return $district;
//        $data['upazillas'] = \App\Common::upzillaInfo($district);
        $data['upazillas'] = \DB::table('postcodes')->where('district_id',$district)->orderBy('postOffice')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.push.ajax-upazilla',$data);
    }


    /********************************************
    ## CampaignAlertPushNotificationSend
     *********************************************/
    public function CampaignAlertPushNotificationSend(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $v = \Validator::make($request->all(), [
            'campaign'      => 'required',
            'gender' => 'required',
            'age'        => 'required',
            'district'  => 'required',
        ]);

        if($v->passes()){


            try{

//                $getDistrictName = \DB::table('districts')->where('id',$request->input('district'))->first();
//
//                print_r($getDistrictName);
//                echo $getDistrictName->district_name;exit;

                $campaign_id = $request->input('campaign');
                $district = $request->input('district');
                $gender = $request->input('gender');
                $age = $request->input('age');

                $campaign_info = \App\Campaign::where('id',$campaign_id)->whereIn('campaign_status', array('1','5'))->first();

                if(!isset($campaign_info->id))
                    throw new \Exception('Campaign not found');

                #UserTOkenCollect
                $userlist = User::whereNotNull('users.firebase_token')->where('users.status','active')->whereIn('users.user_role', ['participate', 'surveyer'])
                ->join('participate_tbl','users.user_mobile','LIKE','participate_tbl.participate_mobile')
                ->where(function ($query) use($request){

                    if ($request->input('district') !='all') {
                        $getDistrictName = \DB::table('districts')->where('id',$request->input('district'))->first();
                        $query->where('participate_tbl.participate_district', 'LIKE',$getDistrictName->district_name);
                    }

                    if ($request->input('gender') !='all') {
                        $query->where('participate_tbl.participate_gender', 'LIKE',$request->input('gender'));
                    }

                    if ($request->input('age') !='all') {
                        $query->where('participate_tbl.participate_age', 'LIKE',$request->input('age'));
                    }

                    if ($request->input('post_code') !='all') {
                        $query->where('participate_tbl.participate_zone', 'LIKE',$request->input('post_code'));
                    }
                })->pluck('users.firebase_token');
        

                if(count($userlist)==0)
                    return redirect()->back()->with('message','Participate not found');
//                    throw new \Exception('Participate not found');

                #PushDataSend
                $send_push_type='survey';

                $push_data =[
                    'type' => $send_push_type,
                    'title' => (isset($campaign_info->campaign_title)&&!empty($campaign_info->campaign_title))? $campaign_info->campaign_title:'',
                    'message' => (isset($campaign_info->campaign_description)&&!empty($campaign_info->campaign_description))? $campaign_info->campaign_description:'',
                    'image' => (isset($campaign_info->campaign_image)&&!empty($campaign_info->campaign_image))? $campaign_info->campaign_image:'',
                    'campaign_id' => $campaign_id,
                ];
                #PushAlert
                $data = ['registration_ids'=>$userlist,'data' =>$push_data];

                $push_alert_send = \App\PushNotify::FireBugPushData($data,$send_push_type);

                #PushInsert
                $result = json_decode($push_alert_send, false, 512, JSON_BIGINT_AS_STRING);
                $push_table_data['push_message_id'] = isset($result->multicast_id)?$result->multicast_id:0;

                if(isset($result->success) &&($result->success<=0))
                    return redirect()->back()->with('message','Notification Send Failed');
//                    throw new \Exception('Notification Send Failed');
        
                 $push_table_data['push_type'] = $send_push_type;
                 $push_table_data['push_content_detail'] = json_encode($data);
                 $push_table_data['push_status'] = isset($result->success) &&($result->success>0)? 1:0;
                 $push_table_data_insert = \App\PushNotification::firstorCreate(
                     [
                         'push_message_id'=>$push_table_data['push_message_id']
                     ],
                     $push_table_data
                 );
                 \App\System::EventLogWrite('insert,push_notification',json_encode($push_table_data_insert));



                #JobProcess
                $job_data=['campaign_id'=>$campaign_id,'district'=>$district,'gender'=>$gender,'age'=>$age];
                
                dispatch(new BulkPushProcessJob($job_data,$push_table_data_insert,$result))->onQueue('push_process_queue');
                $message = "Job Start --> Campaign: $campaign_id | district: $district | gender: $gender | age: $age | push_message_id : $push_table_data[push_message_id]";

                System::CustomLogWritter('job','push_process_job',$message);
        

            if($push_table_data['push_status']==1){
                $message="Total User: ".count($userlist)." | Send: ".$result->success." | Failed: ".$result->failure;
                return redirect()->back()->with('message',$message);
            }else
                return redirect()->back()->with('errormessage','Push Sending Failed .');

               

            }catch (\Exception $e){

                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                //echo 'Something wrong in push';
                return redirect()->back()->with('errormessage',$message);
            }

        }else return redirect()->back()->withErrors($v)->withInput();

    }



    /********************************************
    ## LinkOrAppInstallPush
     *********************************************/
    public function LinkOrAppInstallPush()
    {
        $data['all_district']=\App\Common::AllDistrict();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.push.link-open-push',$data);
    }


    /********************************************
    ## LinkOrAppInstallPushSend
     *********************************************/
    public function LinkOrAppInstallPushSend(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $v = \Validator::make($request->all(), [
            'content_title'      => 'required',
            'content_link' => 'required',
            'content_desc'  => 'required',
        ]);

        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }

        try{
            
            $send_push_type='app_install';
            $push_title = $request->input('content_title');
            $push_content_detail = $request->input('content_desc');
            $push_content_link = $request->input('content_link');

            #PushImage
            if (!empty($request->file('content_filepath'))){

                $image = $request->file('content_filepath');
                $img_location=$image->getRealPath();
                $img_ext=$image->getClientOriginalExtension();
                $image_mobile=\App\PushNotify::CustomPushImage($img_location,$send_push_type,$img_ext);
                $content_filepath =$image_mobile;

            }else $content_filepath ='';

            #PushDataSend
            $send_push_type='app_install';

            $push_data =[
                'type' => $send_push_type,
                'title' => !empty($request->input('content_title'))?$request->input('content_title'):'',
                'message' => !empty($request->input('content_desc'))?$request->input('content_desc'):'',
                'image' => $content_filepath,
                'link' => !empty($request->input('content_link'))?$request->input('content_link'):'',
            ];
            #PushAlert
            $data = ['to'=>'/topics/globalSurveyLancer','data' =>$push_data];

            $push_alert_send = \App\PushNotify::FireBugPushData($data,$send_push_type);

            #PushInsert
            $result = json_decode($push_alert_send, false, 512, JSON_BIGINT_AS_STRING);
            $push_table_data['push_message_id'] = isset($result->message_id)?$result->message_id:0;

            if($push_table_data['push_message_id']==0)
                throw new \Exception('Notification Send Failed');
    
                $push_table_data['push_type'] = $send_push_type;
                $push_table_data['push_content_detail'] = json_encode($data);
                $push_table_data['push_status'] = isset($result->message_id)? 1:0;
                $push_table_data_insert = \App\PushNotification::firstorCreate(
                    [
                        'push_message_id'=>$push_table_data['push_message_id']
                    ],
                    $push_table_data
                );
                \App\System::EventLogWrite('insert,push_notification',json_encode($push_table_data_insert));

            return redirect()->back()->with('message','Push Alert Successfully Send.');


        }catch (\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage',$e->getMessage());
        }

    }

    /********************************************
    ## CampaignPushNotificationSend
     *********************************************/
    public function CampaignPushNotificationSend($campaign_id)
    {
        $now = date('Y-m-d H:i:s');

        

        try{
            $campaign_info = \App\Campaign::where('id',$campaign_id)->first();

            if(!empty($campaign_info)){

                $host_url = ['survey'=>'http://surveylancer.com'];

                $send_push_type='campaign';
                $service_name='survey';

                    $push_data =[
                        'campaign_id' => $campaign_id,
                        'type' => $send_push_type,
                        'title' => (isset($campaign_info->campaign_title)&&!empty($campaign_info->campaign_title))? $campaign_info->campaign_title:'',
                        'message' => (isset($campaign_info->campaign_description)&&!empty($campaign_info->campaign_description))? $campaign_info->campaign_description:'',
                        'big_image' => (isset($campaign_info->campaign_image)&&!empty($campaign_info->campaign_image))? $campaign_info->campaign_image:'',
                        // 'url' => (isset($campaign_info->id)&&!empty($campaign_info->id))? $campaign_info->id:'',
                        'district' => 'all',
                        'gender' => 'all',
                        'age' => 'all',
                    ];

                    #PushAlert
                    $data = ['to'=>'/topics/global','data' =>$push_data];

                    $push_alert_send = \App\PushNotify::FireBugPushData($data,$send_push_type);

                    #PushInsert
                    $result = json_decode($push_alert_send, false, 512, JSON_BIGINT_AS_STRING);
                    $push_table_data['push_message_id'] = isset($result->message_id)?$result->message_id:0;

                    if($push_table_data['push_message_id']==0)
                        throw new \Exception('Notification Send Failed');

                    

                    $push_table_data['push_type'] = $send_push_type;
                    $push_table_data['push_service'] = $service_name;
                    $push_table_data['push_key'] = $service_name;
                    $push_table_data['push_status'] = !empty($push_table_data['push_message_id'])? 1:0;
                    $push_table_data['push_title'] = !empty($data)? ((isset($campaign_info->campaign_title)&&!empty($campaign_info->campaign_title))? $campaign_info->campaign_title:''):'';
                    $push_table_data['push_campaign_id'] = !empty($data)? $campaign_id:'';
                    $push_table_data['push_image'] = !empty($data)? ((isset($campaign_info->campaign_image)&&!empty($campaign_info->campaign_image))? $campaign_info->campaign_image:''):'';
                    $push_table_data['push_content_detail'] = !empty($data)? ((isset($campaign_info->campaign_description)&&!empty($campaign_info->campaign_description))? $campaign_info->campaign_description:''):'';
                    // $push_table_data['push_content_detail'] = !empty($data)? json_encode($push_data):'';

                    $push_table_data_insert = \App\PushNotify::firstorCreate(
                        [
                            'push_message_id'=>$push_table_data['push_message_id']
                        ],
                        $push_table_data
                    );

                    \App\System::EventLogWrite('insert,push_notification_tbl',json_encode($push_data));


                if($push_table_data['push_status']==1)
                    echo 'Push Alert Successfully Send.';
                else echo 'Push Alert Sending Failed.';

            }else echo 'Invalid Camapign Push';

        }catch (\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            // echo $e->getMessage();
            echo 'Something wrong in push';
        }

    }



    







}
