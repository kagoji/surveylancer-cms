<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TraficSum extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trafic:sum';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Daily trafic summery add';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {


        $date= date('Y-m-d');
        $final_date = date('Y-m-d', strtotime($date. ' - 0 days'));
        $final_from_date = $final_date.' 00:00:00';
        $final_to_date = $final_date.' 23:59:59';

        $all_content =  \App\Trafic::where('click_date',$final_date)->get();

        $publisher_info = \App\Trafic::where('click_date',$final_date)->select('publisher_id')->distinct()->get();

        if(!empty($publisher_info)){
            foreach ($publisher_info as $key => $value) {

                $campaign_info = \App\Trafic::where('click_date',$final_date)->where('publisher_id', $value->publisher_id)->select('publisher_campaign_id')->distinct()->get();

                if(!empty($campaign_info)){
                    foreach ($campaign_info as $key2 => $list) {

                        $total_visitor = 0;
                        $total_sign_up = 0;
                        $trafic_info = \App\Trafic::where('click_date',$final_date)
                            ->where('publisher_campaign_id', $list->publisher_campaign_id)
                            ->where('publisher_id', $value->publisher_id)
                            ->get();

                        $total_visitor = \App\Trafic::where('click_date',$final_date)
                            ->where('publisher_campaign_id', $list->publisher_campaign_id)
                            ->where('publisher_id', $value->publisher_id)
                            ->count();


                        $total_sign_up = \DB::table('users')
                            ->where('partner_id', $value->publisher_id)
                            ->whereBetween('created_at', [$final_from_date, $final_to_date])
                            ->count();

                        $content_exists =\App\TraficDetails::where('summery_date',$final_date)
                            ->where('partner_id',$value->publisher_id)
                            ->where('partner_campaign_id',$list->publisher_campaign_id)
                            ->first();

                        $data['summery_date']=$final_date;
                        $data['partner_id']=$value->publisher_id;
                        $data['partner_campaign_id']=$list->publisher_campaign_id;
                        $data['total_visitor']=$total_visitor;
                        $data['total_sign_up']=$total_sign_up;
                        $data['trafic_details_status']='1';

                        if($content_exists)
                        {
                            $update=\App\TraficDetails::where('id',$content_exists->id)->update($data);

                        }else{
                            $insert=\App\TraficDetails::insert($data);
                        }

                    }
                }

            }
        }

        $this->info('All trafic summery add successfully');
    }
}
