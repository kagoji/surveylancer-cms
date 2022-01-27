<?php

namespace App\Jobs;

use App\CpvRequest;
use App\CpvSurveyerAssign;
use App\OfficeRequestProcess;
use App\OfficeRequestProcessInfo;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class OldOfficeRequestAssignProcessJob implements ShouldQueue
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
        $currentRequest = CpvRequest::where('id', $this->request_id)->first();
        $oldJobRquest = OfficeRequestProcess::where('cpv_request_id', $this->request_id)->where('status', 2)->latest()->first();
        $cpvAssign = CpvSurveyerAssign::where('cpv_assign_request_id', $this->request_id)
            ->where('cpv_assign_surveyer_id', $this->currentSurveyer)
            ->where('cpv_assign_task_type', 'office')
            ->latest()->first();
        
        $currentRequestJob = OfficeRequestProcess::where('cpv_request_id', $this->request_id)->where('status', 1)->latest()->first();

        if(isset($cpvAssign) && $cpvAssign->cpv_assign_status == 'completed'){
            \App\System::EventLogWrite('Request completed,jobs',now());
            $currentRequestJob->status = 0;
            $currentRequestJob->save();

            $currentRequest->cpv_request_status = 'completed';
            $currentRequest->save();
            return;
        }else{
            \App\System::EventLogWrite('Request not completed,jobs',now());
            $cpvAssign->delete();

            if (isset($currentRequestJob)) {
                $triedUsers = OfficeRequestProcessInfo::where('cpv_request_id', $this->request_id)
                    ->where('request_processes_id', $currentRequestJob->id)
                    ->get()->pluck('cpv_suveyer_id')->toArray() ?? [];
                $users = array_values(array_diff($this->suverys, $triedUsers));
            }

            $nextUserId = $users[0] ?? false;

            if($nextUserId){
                if(isset($oldJobRquest)){
                    dispatch(new OldOfficeRequestAssignJob($this->request_id, $this->suverys, $nextUserId))->onQueue('default');
                    // OldOfficeRequestAssignJob::dispatch($this->request_id, $this->suverys, $nextUserId)->onQueue('default');
                    \App\System::EventLogWrite('Office request not completed job for old request,jobs',now());
                }else{
                    dispatch(new OfficeRequestAssignJob($this->request_id, $this->suverys, $nextUserId))->onQueue('default');
                    // OfficeRequestAssignJob::dispatch($this->request_id, $this->suverys, $nextUserId)->onQueue('default');
                    \App\System::EventLogWrite('Office request not completed job for new request,jobs',now());
                }
            }else{
                if (isset($cpvAssign) && $cpvAssign->cpv_request_status != 'completed') {
                    $currentRequestJob->status = 2;
                    $currentRequestJob->save();
                }
            }
        }
    }
}
