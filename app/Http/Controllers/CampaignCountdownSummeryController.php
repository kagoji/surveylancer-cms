<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CampaignCountdownSummery;
use Exception;
use File;
use Db;

class CampaignCountdownSummeryController extends Controller
{
    
    /**
     * Class constructor.
     * get current route name for page title
     *
     * @param Request $request;
     */
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ?  $description['desc']:$this->page_title;
        // \App\System::AccessLogWrite();
    }


    /********************************************
    ##  dateWiseList
     *********************************************/
    public function dateWiseList()
    {
        $data['all_requester'] = \App\Requester::where('requester_status','1')->orderby('id','desc')->get();

        if(isset($_GET['search_campaign_id'])){
            $data['campaign_countdown_info'] = \App\CampaignCountdownSummery::where('countdown_campaign_id', $_GET['search_campaign_id'])->get();
            $data['campaign_info'] = \App\Campaign::where('id',$_GET['search_campaign_id'])->first();
        }

        $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.campaign-countdown-summery.list',$data);
    }

    /********************************************
    ## Show the list of all Content
     *********************************************/
    public function getAllContentCountdown()
    {

        try{

            $date= date('Y-m-d');
            $countdown_campaign_id=$_GET['search_campaign_id'];
            if(isset($countdown_campaign_id) && !empty($countdown_campaign_id)){

                $campaign_info =  \App\Campaign::where('id',$countdown_campaign_id)->first();

                $total_assign_surveyer =  $total_assign_surveyer =  \App\SurveyerAssign::where('assign_campaign_id', $countdown_campaign_id)->count();

    	        if(!empty($campaign_info)){

            		$start_date = $campaign_info->campaign_start_date;
                    $end_date = $campaign_info->campaign_end_date;
                    $countdown_campaign_start_date = $campaign_info->campaign_start_date;
                    $countdown_campaign_end_date = $campaign_info->campaign_end_date;
                    $countdown_requester_id = $campaign_info->campaign_requester_id;
    				$countdown_requester_mobile = $campaign_info->campaign_requester_mobile;
                    $countdown_campaign_target = $campaign_info->campaign_target_user;

    		        while (strtotime($start_date) <= strtotime($end_date)) {

                        $countdown_date = $start_date;

    			        $final_from_date = $countdown_date.' 00:00:00';
    			        $final_to_date = $countdown_date.' 23:59:59';
    					$start_date = date ("Y-m-d", strtotime("+1 day", strtotime($countdown_date)));

                        $campaign_summery_info = \App\CampaignCountdownSummery::where('countdown_date', $countdown_date)->where('countdown_campaign_id', $countdown_campaign_id)->first();

                        if(empty($campaign_summery_info) && ($countdown_date < $date)){

        		            $total_participate =  \App\CampaignParticipate::where(function($query){
        		                if(isset($countdown_campaign_id)){
        		                    $query->where(function ($q){
        		                        $q->where('participate_campaign_id', $countdown_campaign_id);
        		                    });
        		                }
        		            })
        		                ->whereBetween('created_at', [$final_from_date, $final_to_date])
        		                ->count();


        		            $total_valid_participate =  \App\CampaignParticipate::where(function($query){
        		                if(isset($countdown_campaign_id)){
        		                    $query->where(function ($q){
        		                        $q->where('participate_campaign_id', $countdown_campaign_id);
        		                    });
        		                }
        		            })
        		                ->where('complete_participation', "1")
        		                // ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
        		                ->whereBetween('created_at', [$final_from_date, $final_to_date])
        		                ->count();



        		            $total_field_participate =  \App\CampaignParticipate::where(function($query){
        		                if(isset($countdown_campaign_id)){
        		                    $query->where(function ($q){
        		                        $q->where('participate_campaign_id', $countdown_campaign_id);
        		                    });
        		                }
        		            })
        		                ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','!=',Null)
        		                ->whereBetween('created_at', [$final_from_date, $final_to_date])
        		                ->count();


        		            $total_anonymous_participate =  \App\CampaignParticipate::where(function($query){
        		                if(isset($countdown_campaign_id)){
        		                    $query->where(function ($q){
        		                        $q->where('participate_campaign_id', $countdown_campaign_id);
        		                    });
        		                }
        		            })
        		                ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
        		                ->whereBetween('created_at', [$final_from_date, $final_to_date])
        		                ->count();



        		            $total_hidden_participate =  \App\CampaignParticipate::where(function($query){
        		                if(isset($countdown_campaign_id)){
        		                    $query->where(function ($q){
        		                        $q->where('participate_campaign_id', $countdown_campaign_id);
        		                    });
        		                }
        		            })
        		                ->where('campaign_participate_tbl.disclose_name','1')
        		                ->whereBetween('created_at', [$final_from_date, $final_to_date])
        		                ->count();

        		            $data['countdown_date']=$countdown_date;
        		            $data['countdown_campaign_id']=$countdown_campaign_id;
        		            $data['countdown_requester_id']=$countdown_requester_id;
        		            $data['countdown_requester_mobile']=$countdown_requester_mobile;
        		            $data['total_participate']=$total_participate;
        		            $data['total_field_participate']=$total_field_participate;
        		            $data['total_individual_participate']=$total_participate- $total_field_participate;
        		            $data['total_anonymous_participate']=$total_anonymous_participate;
        		            $data['total_assign_surveyer']=$total_assign_surveyer;
        		            $data['countdown_campaign_start_date']=$countdown_campaign_start_date;
        		            $data['countdown_campaign_end_date']=$countdown_campaign_end_date;
        		            $data['countdown_campaign_target']=$countdown_campaign_target;
        		            $data['countdown_summery_status']=1;
        		            $data['created_by'] = \Auth::user()->id;
        		            $data['updated_by'] = \Auth::user()->id;

        		            $campaign_insert = \App\CampaignCountdownSummery::insert($data);

                            // $update= \App\Campaign::where('id', $id)->update($data);

        		            // if($campaign_insert){

        		            //     \App\System::EventLogWrite('insert,campaign_countdown_summery_tbl',json_encode($data));
        		            //     return redirect()->back()->with('message','Campaign day wise countdown Successfully');

        		            // }else return redirect()->back()->with('errormessage','Campaign day wise countdown already created.');

                        }
                        /*else{
                           return redirect()->back()->with('errormessage','Campaign day wise countdown already created.'); 
                        } */               
    		        }
                    return redirect()->back()->with('message','Campaign day wise countdown Successfully');

    	        } return redirect()->back()->with('errormessage','Invalid Campaign Info.');

        	} return redirect()->back()->with('errormessage','Invalid Campaign Id.');


        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }

    }



    /********************************************
    ## requesterList
     *********************************************/
    public function requesterList()
    {

        if(isset($_GET['search_campaign_id'])){
            $data['campaign_countdown_info'] = \App\CampaignCountdownSummery::where('countdown_campaign_id', $_GET['search_campaign_id'])
            ->where('countdown_requester_id',\Auth::user()->requester_id)
            ->get();
            $data['campaign_info'] = \App\Campaign::where('id',$_GET['search_campaign_id'])->where('campaign_requester_mobile',\Auth::user()->user_mobile)->first();
            if(empty($data['campaign_info'])){
                return redirect()->back()->with('errormessage','You dont have permission to access this.');
            }

        }

        $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('campaign_requester_mobile',\Auth::user()->user_mobile)->get();

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.campaign-countdown-summery.requester-list',$data);
    }

    /********************************************
    ## Show the list of Requester all Content
     *********************************************/
    public function getRequesterAllContentCountdown()
    {

        try{

            $date= date('Y-m-d');
            $countdown_campaign_id=$_GET['search_campaign_id'];
            if(isset($countdown_campaign_id) && !empty($countdown_campaign_id)){

                $campaign_info =  \App\Campaign::where('id',$countdown_campaign_id)->where('campaign_requester_mobile',\Auth::user()->user_mobile)->first();

                $total_assign_surveyer =  $total_assign_surveyer =  \App\SurveyerAssign::where('assign_campaign_id', $countdown_campaign_id)->count();

                if(!empty($campaign_info)){

                    $start_date = $campaign_info->campaign_start_date;
                    $end_date = $campaign_info->campaign_end_date;
                    $countdown_campaign_start_date = $campaign_info->campaign_start_date;
                    $countdown_campaign_end_date = $campaign_info->campaign_end_date;
                    $countdown_requester_id = $campaign_info->campaign_requester_id;
                    $countdown_requester_mobile = $campaign_info->campaign_requester_mobile;
                    $countdown_campaign_target = $campaign_info->campaign_target_user;

                    while (strtotime($start_date) <= strtotime($end_date)) {

                        $countdown_date = $start_date;

                        $final_from_date = $countdown_date.' 00:00:00';
                        $final_to_date = $countdown_date.' 23:59:59';
                        $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($countdown_date)));

                        $campaign_summery_info = \App\CampaignCountdownSummery::where('countdown_date', $countdown_date)->where('countdown_campaign_id', $countdown_campaign_id)->first();

                        if(empty($campaign_summery_info) && ($countdown_date < $date)){

                            $total_participate =  \App\CampaignParticipate::where(function($query){
                                if(isset($countdown_campaign_id)){
                                    $query->where(function ($q){
                                        $q->where('participate_campaign_id', $countdown_campaign_id);
                                    });
                                }
                            })
                                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                                ->count();


                            $total_valid_participate =  \App\CampaignParticipate::where(function($query){
                                if(isset($countdown_campaign_id)){
                                    $query->where(function ($q){
                                        $q->where('participate_campaign_id', $countdown_campaign_id);
                                    });
                                }
                            })
                                ->where('complete_participation', "1")
                                // ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
                                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                                ->count();



                            $total_field_participate =  \App\CampaignParticipate::where(function($query){
                                if(isset($countdown_campaign_id)){
                                    $query->where(function ($q){
                                        $q->where('participate_campaign_id', $countdown_campaign_id);
                                    });
                                }
                            })
                                ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','!=',Null)
                                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                                ->count();


                            $total_anonymous_participate =  \App\CampaignParticipate::where(function($query){
                                if(isset($countdown_campaign_id)){
                                    $query->where(function ($q){
                                        $q->where('participate_campaign_id', $countdown_campaign_id);
                                    });
                                }
                            })
                                ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
                                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                                ->count();



                            $total_hidden_participate =  \App\CampaignParticipate::where(function($query){
                                if(isset($countdown_campaign_id)){
                                    $query->where(function ($q){
                                        $q->where('participate_campaign_id', $countdown_campaign_id);
                                    });
                                }
                            })
                                ->where('campaign_participate_tbl.disclose_name','1')
                                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                                ->count();

                            $data['countdown_date']=$countdown_date;
                            $data['countdown_campaign_id']=$countdown_campaign_id;
                            $data['countdown_requester_id']=$countdown_requester_id;
                            $data['countdown_requester_mobile']=$countdown_requester_mobile;
                            $data['total_participate']=$total_participate;
                            $data['total_field_participate']=$total_field_participate;
                            $data['total_individual_participate']=$total_participate- $total_field_participate;
                            $data['total_anonymous_participate']=$total_anonymous_participate;
                            $data['total_assign_surveyer']=$total_assign_surveyer;
                            $data['countdown_campaign_start_date']=$countdown_campaign_start_date;
                            $data['countdown_campaign_end_date']=$countdown_campaign_end_date;
                            $data['countdown_campaign_target']=$countdown_campaign_target;
                            $data['countdown_summery_status']=1;
                            $data['created_by'] = \Auth::user()->id;
                            $data['updated_by'] = \Auth::user()->id;

                            $campaign_insert = \App\CampaignCountdownSummery::insert($data);

                            // $update= \App\Campaign::where('id', $id)->update($data);

                            // if($campaign_insert){

                            //     \App\System::EventLogWrite('insert,campaign_countdown_summery_tbl',json_encode($data));
                            //     return redirect()->back()->with('message','Campaign day wise countdown Successfully');

                            // }else return redirect()->back()->with('errormessage','Campaign day wise countdown already created.');

                        }
                        /*else{
                           return redirect()->back()->with('errormessage','Campaign day wise countdown already created.'); 
                        } */               
                    }
                    return redirect()->back()->with('message','Campaign day wise countdown Successfully');

                } return redirect()->back()->with('errormessage','Invalid Campaign Info.');

            } return redirect()->back()->with('errormessage','Invalid Campaign Id.');


        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }

    }



}
