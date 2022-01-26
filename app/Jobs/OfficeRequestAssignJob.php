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
use Illuminate\Support\Facades\DB;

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

         #If find current job and status pendig set statu timeout and send notification to next user
        if(isset($currentUserJob) && $currentUserJob->process_status == 0){
            $currentUserJob->process_status = 3;
            $currentUserJob->save();

            $triedUsers = OfficeRequestProcessInfo::where('cpv_request_id', $this->request_id)->get()->pluck('cpv_suveyer_id')->toArray() ?? [];
            $users = array_values(array_diff($this->suverys, $triedUsers));
            $nextUserId = $users[0] ?? false;

            if($nextUserId){
                OfficeRequestAssignJob::dispatch($this->request_id, $this->suverys, $nextUserId)->delay(Carbon::now());
                \App\System::EventLogWrite('Job dispatch for next user,jobs',$nextUserId);
            }else{
                if (isset($currentRequest) && $currentRequest->cpv_request_status != 'completed') {
                    $currentRequestJob->status = 2;
                    $currentRequestJob->save();
                }
                info('No valid office user anymore');
                return;
            }
            return;
        }

        #If find current job and status accept assign request to surveyer
        if(isset($currentUserJob) && $currentUserJob->process_status == 1){
            $request = CpvRequest::where('id', $this->request_id)->first();
            $surveryer = Surveyer::where('id', $this->currentSurveyer)->first();


            try {
                DB::beginTransaction();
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
                DB::commit();
                \App\System::EventLogWrite('insert,cpv_surveyer_assigns',json_encode($cpvAssign));

                if($cpvAssign->cpv_assign_status == 'accepted'){
                    OldOfficeRequestAssignProcessJob::dispatch($this->request_id, $this->suverys, $this->currentSurveyer)->delay(now()->addSeconds(60));
                    \App\System::EventLogWrite('Request accept and job dispatched for accepted request process,jobs',now());
                    return;
                }

            } catch (\Exception $e) {
                DB::rollBack();
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in dispatching job');
            }
            
        }

        #If find current job and status reject assign request to next surveyer
        if(isset($currentUserJob) && $currentUserJob->process_status == 2){
            $triedUsers = OfficeRequestProcessInfo::where('cpv_request_id', $this->request_id)->get()->pluck('cpv_suveyer_id')->toArray() ?? [];

            $users = array_values(array_diff($this->suverys, $triedUsers));
            $nextUserId = $users[0] ?? false;

            if(isset($nextUserId) && !empty($users)){
                OfficeRequestAssignJob::dispatch($this->request_id, $this->suverys, $nextUserId)->delay(Carbon::now());
                \App\System::EventLogWrite('Request reject and job dispatched for reject request,jobs',now());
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
                DB::beginTransaction();

                $userJob = new OfficeRequestProcessInfo();
                $userJob->cpv_suveyer_id = $this->currentSurveyer;
                $userJob->cpv_request_id = $this->request_id;
                $userJob->process_status = 0;
                $userJob->request_processes_id = $currentRequestJob->id;
                $userJob->save();
                
                DB::commit();

                OfficeRequestAssignJob::dispatch($this->request_id, $this->suverys, $this->currentSurveyer)->delay(Carbon::now()->addSeconds(30));
                \App\System::EventLogWrite('Insert request process info and job dispatched,office_request_process_infos',json_encode($userJob));
                return;
            } catch (\Throwable $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in dispatching job');
            }
            
        }
    }
}
