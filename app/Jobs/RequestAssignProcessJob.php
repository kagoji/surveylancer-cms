<?php

namespace App\Jobs;

use App\CpvRequest;
use App\CpvSurveyerAssign;
use App\RequestProcess;
use App\RequestProcessInfo;
use finfo;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class RequestAssignProcessJob implements ShouldQueue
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
        $oldJobRquest = RequestProcess::where('cpv_request_id', $this->request_id)->where('status', 2)->latest()->first();
        $cpvAssign = CpvSurveyerAssign::where('cpv_assign_request_id', $this->request_id)
            ->where('cpv_assign_surveyer_id', $this->currentSurveyer)
            ->where('cpv_assign_task_type', 'residence')
            ->latest()->first();
        
        $currentRequestJob = RequestProcess::where('cpv_request_id', $this->request_id)->where('status', 1)->latest()->first();

        if(isset($cpvAssign) && $cpvAssign->cpv_assign_status == 'completed'){
            info('Request completed',[ now()]);
            \App\System::EventLogWrite('Request completed,jobs',now());
            $currentRequestJob->status = 0;
            $currentRequestJob->save();

            $currentRequest->cpv_request_status = 'completed';
            $currentRequest->save();
            return;
        }else{
            $cpvAssign->delete();

            if (isset($currentRequestJob)) {
                $triedUsers = RequestProcessInfo::where('cpv_request_id', $this->request_id)
                    ->where('request_processes_id', $currentRequestJob->id)
                    ->get()->pluck('cpv_suveyer_id')->toArray() ?? [];
                $users = array_values(array_diff($this->suverys, $triedUsers));
            }

            $nextUserId = $users[0] ?? false;

            if($nextUserId){
                if(isset($oldJobRquest)){
                    dispatch(new OldRquestProcessJob($this->request_id, $this->suverys, $nextUserId))->onQueue('default');
                    // OldRquestProcessJob::dispatch($this->request_id, $this->suverys, $nextUserId)->onQueue('default');
                    \App\System::EventLogWrite('Request not completed job dispatch for old request,jobs',now());
                }else{
                    dispatch(new RequestAssignJob($this->request_id, $this->suverys, $nextUserId))->onQueue('default');
                    // RequestAssignJob::dispatch($this->request_id, $this->suverys, $nextUserId)->onQueue('default');
                    \App\System::EventLogWrite('Request not completed job dispatch for new request,jobs',now());
                    info('Request not completed and job dispatched for next user',[ now()]);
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
