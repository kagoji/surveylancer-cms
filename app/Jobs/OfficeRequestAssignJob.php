<?php

namespace App\Jobs;

use App\CpvQuestionAnswerProvider;
use App\CpvRequest;
use App\CpvSurveyerAssign;
use App\OfficeRequestProcess;
use App\OfficeRequestProcessInfo;
use App\Surveyer;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Carbon;

class OfficeRequestAssignJob implements ShouldQueue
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
        info('Office job processing id-',[$this->request_id, $this->suverys]);
        info('Current office surveyers',[$this->currentSurveyer]);


        if(!count($this->suverys)){
            info('No valid users');
            return;
        }

        $currentRequest = CpvRequest::where('id', $this->request_id)->first();
        $currentRequestJob = OfficeRequestProcess::where('cpv_request_id', $this->request_id)->where('status', 1)->latest()->first();
       
        $currentUserJob = OfficeRequestProcessInfo::where('cpv_request_id', $this->request_id)->where('cpv_suveyer_id', $this->currentSurveyer)->latest()->first();

        if(isset($currentUserJob) && $currentUserJob->process_status == 0){
            $currentUserJob->process_status = 3;
            $currentUserJob->save();

            $triedUsers = OfficeRequestProcessInfo::where('cpv_request_id', $this->request_id)->get()->pluck('cpv_suveyer_id')->toArray() ?? [];
            $users = array_values(array_diff($this->suverys, $triedUsers));
            $nextUserId = $users[0] ?? false;

            if($nextUserId){
                OfficeRequestAssignJob::dispatch($this->request_id, $this->suverys, $nextUserId)->delay(Carbon::now());
            }else{
                if (isset($currentRequest) && $currentRequest->cpv_request_status != 'completed') {
                    $currentRequestJob->status = 2;
                    $currentRequestJob->save();
                }
                info('No valid office user anymore');
                return;
            }

            info('Office job dispatched for next user', [$nextUserId]);
            return;
        }

        if(isset($currentUserJob) && $currentUserJob->process_status == 1){
            $request = CpvRequest::where('id', $this->request_id)->first();
            $surveryer = Surveyer::where('id', $this->currentSurveyer)->first();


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


            if($cpvAssign->cpv_assign_status == 'accepted'){
                OldOfficeRequestAssignProcessJob::dispatch($this->request_id, $this->suverys, $this->currentSurveyer)->delay(now()->addSeconds(60));
                info('Office job dispatched for accepted task', [now()]);
                return;
            }
            
        }

        if(isset($currentUserJob) && $currentUserJob->process_status == 2){
            $triedUsers = OfficeRequestProcessInfo::where('cpv_request_id', $this->request_id)->get()->pluck('cpv_suveyer_id')->toArray() ?? [];
            info('Reject tried users',[$triedUsers]);

            $users = array_values(array_diff($this->suverys, $triedUsers));
            info('Reject users',[$users]);
            $nextUserId = $users[0] ?? false;
            info('Reject next user',[$nextUserId]);

            if(isset($nextUserId) && !empty($users)){
                OfficeRequestAssignJob::dispatch($this->request_id, $this->suverys, $nextUserId)->delay(Carbon::now());
                info('Job dispatched for rejected task',[now()]);
            }else{
                if (isset($currentRequest) && $currentRequest->cpv_request_status != 'completed') {
                    $currentRequestJob->status = 2;
                    $currentRequestJob->save();
                }
                info('No valid user anymore 2');
                return;
            }
        }


        if(!isset($currentUserJob)){
            $userJob = new OfficeRequestProcessInfo();
            $userJob->cpv_suveyer_id = $this->currentSurveyer;
            $userJob->cpv_request_id = $this->request_id;
            $userJob->process_status = 0;
            $userJob->request_processes_id = $currentRequestJob->id;
            $userJob->save();
            OfficeRequestAssignJob::dispatch($this->request_id, $this->suverys, $this->currentSurveyer)->delay(Carbon::now()->addSeconds(30));
            info('Office job dispatched for new user', [now()]);
            info('<================>'.PHP_EOL);
            return;
        }
    }
}
