<?php

namespace App\Jobs;

use App\CpvAppToken;
use App\CpvRequest;
use App\CpvSurveyerAssign;
use App\OfficeRequestProcess;
use App\OfficeRequestProcessInfo;
use App\PushNotification;
use App\RequestProcessInfo;
use App\Surveyer;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OldOfficeRequestAssignJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $request_id;
    protected $suverys = [];
    protected $currentSurveyer;
    protected $cpvRequestAcceptTime;
    protected $cpvRequestCompleteTime;


    public function __construct($request_id, $suverys = [], $currentSurveyer = 1)
    {
        $this->request_id = $request_id;
        $this->suverys = $suverys;
        $this->currentSurveyer = $currentSurveyer;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        #Request accept time
        $this->cpvRequestAcceptTime = env("CPV_RQUEST_ACCEPT_DURATION", "2");
        $this->cpvRequestCompleteTime = env("CPV_RQUEST_COMPLETE_DURATION", "2");
        info('Old office job processing id-',[$this->request_id, $this->suverys]);

        $currentRequest = CpvRequest::where('id', $this->request_id)->latest()->first();
        $currentRequestJob = OfficeRequestProcess::where('cpv_request_id', $this->request_id)->where('status', 1)->latest()->first();

        $currentUserJob = OfficeRequestProcessInfo::where('cpv_request_id', $this->request_id)
            ->where( 'cpv_suveyer_id', $this->currentSurveyer)
            ->where('request_processes_id', $currentRequestJob->id)
            ->latest()->first();

        #If find current job and it's status pendig set status timeout and send notification to next user
        if(isset($currentUserJob) && $currentUserJob->process_status == 0){
            $currentUserJob->process_status = 3;
            $currentUserJob->save();

            $triedUsers = OfficeRequestProcessInfo::where('cpv_request_id', $this->request_id)->where('request_processes_id', $currentRequestJob->id)->get()->pluck('cpv_suveyer_id')->toArray() ?? [];
            $users = array_values(array_diff($this->suverys, $triedUsers));
            $nextUserId = $users[0] ?? false;

            if(isset($nextUserId) && !empty($users)){
                dispatch(new OldOfficeRequestAssignJob($this->request_id, $this->suverys, $nextUserId));
                \App\System::EventLogWrite('Job dispatched for next user,jobs',$nextUserId);
            }else{
                if (isset($currentRequest) && $currentRequest->cpv_request_status != 'completed') {
                    $currentRequestJob->status = 2;
                    $currentRequestJob->save();
                }
                info('No valid user anymore');
                return;
            }

            info('Job dispatched for next user', [$nextUserId]);
            return;
        }

        #If find current job and status accept assign request to surveyer
        if(isset($currentUserJob) && $currentUserJob->process_status == 1){
            $request = CpvRequest::where('id', $this->request_id)->first();
            $surveryer = Surveyer::where('id', $this->currentSurveyer)->first();


            try {

                $cpvAssign = new CpvSurveyerAssign();
                $cpvAssign->cpv_assign_request_id = $this->request_id;
                $cpvAssign->cpv_assign_bank_id = $request->cpv_customer_bank_id;
                $cpvAssign->cpv_assign_bank_name = $request->cpv_customer_bank_name;
                $cpvAssign->cpv_assign_surveyer_id = $surveryer->id;
                $cpvAssign->cpv_assign_surveyer_mobile = $surveryer->surveyer_mobile;
                $cpvAssign->cpv_assign_applicant_photo = $request->cpv_applicant_photo;
                $cpvAssign->cpv_assign_surveyer_name = $surveryer->surveyer_name;
                $cpvAssign->cpv_assign_purpose_type = $request->cpv_purpose_type;
                $cpvAssign->cpv_assign_task_type = 'office';
                $cpvAssign->cpv_assign_applicant_name = $request->cpv_applicant_name;
                $cpvAssign->cpv_assign_applicant_mobile = $request->cpv_applicant_mobile;
                $cpvAssign->cpv_assign_complete_deadline = $request->cpv_complete_deadline;
                $cpvAssign->cpv_assign_status = 'accepted';
                $cpvAssign->save();

                \App\System::EventLogWrite('insert,cpv_surveyer_assigns',json_encode($cpvAssign));
    
                if($request->cpv_request_status == 'accepted'){
                    dispatch(new OldOfficeRequestAssignProcessJob($this->request_id, $this->suverys, $this->currentSurveyer))->delay(now()->addMinutes($this->cpvRequestCompleteTime));
                    \App\System::EventLogWrite('Request accept and job dispatched for accepted request,jobs',now());
                    info('Old office request accept and job dispatched', [now()]);
                    return;
                }
            } catch (\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in dispatching job');
            }
           
            
        }

        #If find current job and status reject assign request to next surveyer
        if(isset($currentUserJob) && $currentUserJob->process_status == 2){
            $triedUsers = OfficeRequestProcessInfo::where('cpv_request_id', $this->request_id)
                ->where('request_processes_id', $currentRequestJob->id)
                ->get()->pluck('cpv_suveyer_id')->toArray() ?? [];
            info('Old reject tried users',[$triedUsers]);

            $users = array_values(array_diff($this->suverys, $triedUsers));
            $nextUserId = $users[0] ?? false;

            if(isset($nextUserId) && !empty($users)){
                dispatch(new OldOfficeRequestAssignJob($this->request_id, $this->suverys, $nextUserId));
                \App\System::EventLogWrite('Request reject and job dispatched for next user,jobs',now());
                info('Old office request reject and job dispatched for next user',[ now()]);
            }else{
                if (isset($currentRequest) && $currentRequest->cpv_request_status != 'completed') {
                    $currentRequestJob->status = 2;
                    $currentRequestJob->save();
                }
                info('No valid user anymore 2');
                return;
            }
        }


        #If no process found insert new process
        if(!isset($currentUserJob) && isset($currentRequestJob)){
            try {

                $sameSurveyer = RequestProcessInfo::where('cpv_suveyer_id', $this->currentSurveyer)->latest()->first();

                if($sameSurveyer && $sameSurveyer->process_status === 0){
                    dispatch(new OldOfficeRequestAssignJob($this->request_id, $this->suverys, $this->currentSurveyer))->delay(Carbon::now()->addMinutes($this->cpvRequestAcceptTime));
                    return;
                }

                $userJob = new OfficeRequestProcessInfo();
                $userJob->cpv_suveyer_id = $this->currentSurveyer;
                $userJob->cpv_request_id = $this->request_id;
                $userJob->process_status = 0;
                $userJob->request_processes_id = $currentRequestJob->id;
                $userJob->save();


                $token = CpvAppToken::where('surveyer_id', $this->currentSurveyer)->first();

                $postdata['to'] = $token->app_key;
                $postdata['notification']['title'] ="Hi there your have a notification";
                $postdata['notification']['click_action'] ="CALLINGACTIVITY";
                $postdata['notification']['body'] ="Surveyer office request notification";
                $postdata['notification']['sound'] ="default";
                $postdata['data']['request_id'] =$this->request_id;
                $postdata['data']['title'] ="Office Survey Request";
                $postdata['data']['request_type'] ="office";
                $postdata['data']['surveyer_id'] =$this->currentSurveyer;

                PushNotification::AndroidFirbaseNotication($postdata, 'push_notification');
                $pushNofication = new PushNotification();
                $pushNofication->push_type = 'cpv-surveyer-notification';
                $pushNofication->push_content_detail = 'Cpv Surveyer Residence Request Notification';
                $pushNofication->push_status = 1;
                $pushNofication->save();

                
                dispatch(new OldOfficeRequestAssignJob($this->request_id, $this->suverys, $this->currentSurveyer))->delay(Carbon::now()->addMinutes($this->cpvRequestAcceptTime));
                \App\System::EventLogWrite('Insert request process info and job dispatched,office_request_process_infos',json_encode($userJob));
                info('Dispatch old office job for next user-',[$this->request_id, $this->suverys]);
                return;
            } catch (\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in dispatching job');
            }
            
        }

    }
}
