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
        $cpvAssign = CpvSurveyerAssign::where('cpv_assign_request_id', $this->request_id)->latest()->first();
        info('Old job request',[$oldJobRquest]);
        
        $currentRequestJob = RequestProcess::where('cpv_request_id', $this->request_id)->where('status', 1)->latest()->first();
        info('Current job request',[$currentRequestJob]);

        if($cpvAssign->cpv_assign_status == 'completed'){
            info('Task completed');
            $currentRequestJob->status = 0;
            $currentRequestJob->save();

            $currentRequest->cpv_request_status = 'completed';
            $currentRequest->save();
            return;
        }else{
            info('Task not completed',[now()]);

            $cpvAssign->delete();

            if (isset($currentRequestJob)) {
                $triedUsers = RequestProcessInfo::where('cpv_request_id', $this->request_id)
                    ->where('request_processes_id', $currentRequestJob->id)
                    ->get()->pluck('cpv_suveyer_id')->toArray() ?? [];
                info('Current job tried users',[$triedUsers]);
                $users = array_values(array_diff($this->suverys, $triedUsers));
                info('Current users',[$users]);
            }

            $nextUserId = $users[0] ?? false;
            info('Next users', [$nextUserId]);

            if($nextUserId){
                if(isset($oldJobRquest)){
                    info('task not completed job for old request');
                    OldRquestProcessJob::dispatch($this->request_id, $this->suverys, $nextUserId)->delay(now());
                }else{
                    info('task not completed job for new request');
                    RequestAssignJob::dispatch($this->request_id, $this->suverys, $nextUserId)->delay(now());
                }
            }else{
                if (isset($cpvAssign) && $cpvAssign->cpv_assign_status != 'completed') {
                    $currentRequestJob->status = 2;
                    $currentRequestJob->save();
                }
            }
        }
    }
}
