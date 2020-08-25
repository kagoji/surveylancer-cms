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
    ## Show the list of all Content
     *********************************************/
    public function getAllContentCountdown()
    {

        $date= date('Y-m-d');
        $final_date = date('Y-m-d', strtotime($date. ' - 0 days'));
        $final_from_date = $final_date.' 00:00:00';
        $final_to_date = $final_date.' 23:59:59';

        if(isset($_GET['search_campaign_id'])){

            $campaign_info =  \App\Campaign::where('id',$_GET['search_campaign_id'])->first();

            $total_assign_surveyer =  $total_assign_surveyer =  \App\SurveyerAssign::where('assign_campaign_id', $_GET['search_campaign_id'])->count();

            $total_participate =  \App\CampaignParticipate::where(function($query){
                if(isset($_GET['search_campaign_id'])){
                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                    });
                }
            })
                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                ->count();

			$final_date = date('Y-m-d', strtotime($date. ' - 0 days'));


            $total_valid_participate =  \App\CampaignParticipate::where(function($query){
                if(isset($_GET['search_campaign_id'])){
                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                    });
                }
            })
                ->where('complete_participation', "1")
                // ->where('campaign_participate_tbl.campaign_participate_mobile','!=',Null)
                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                ->count();



            $total_field_participate =  \App\CampaignParticipate::where(function($query){
                if(isset($_GET['search_campaign_id'])){
                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                    });
                }
            })
                ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile','!=',Null)
                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                ->count();


            $total_anonymous_participate =  \App\CampaignParticipate::where(function($query){
                if(isset($_GET['search_campaign_id'])){
                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                    });
                }
            })
                ->where('campaign_participate_tbl.campaign_participate_mobile',Null)
                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                ->count();



            $total_hidden_participate =  \App\CampaignParticipate::where(function($query){
                if(isset($_GET['search_campaign_id'])){
                    $query->where(function ($q){
                        $q->where('participate_campaign_id', $_GET['search_campaign_id']);
                    });
                }
            })
                ->where('campaign_participate_tbl.disclose_name','1')
                ->whereBetween('created_at', [$final_from_date, $final_to_date])
                ->count();


            $numberOfQuestions = \DB::table('question_answer_tbl')
                ->where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('answer_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })
                ->select('answer_question_id','question_answer_title',DB::raw('count(*) as num'))
                ->groupBy('answer_question_id','question_answer_title')
                ->get();

            $data['countdown_date']=$countdown_date;
            $data['countdown_campaign_id']=$countdown_campaign_id;
            $data['countdown_requester_id']=$countdown_requester_id;
            $data['countdown_requester_mobile']=$countdown_requester_mobile;
            $data['total_participate']=$total_participate;
            $data['total_field_participate']=$total_field_participate;
            $data['total_individual_participate']=$total_individual_participate;
            $data['total_anonymous_participate']=$total_anonymous_participate;
            $data['total_assign_surveyer']=$total_assign_surveyer;
            $data['countdown_campaign_start_date']=$countdown_campaign_start_date;
            $data['countdown_campaign_end_date']=$countdown_campaign_end_date;
            $data['countdown_campaign_target']=$countdown_campaign_target;
            $data['countdown_summery_status']=1;
            $data['campaign_created_by'] = \Auth::user()->id;
            $data['campaign_updated_by'] = \Auth::user()->id;

            $campaign_insert = \App\CampaignCountdownSummery::insert($data);

            if($campaign_insert){

                \App\System::EventLogWrite('insert,campaign_countdown_summery_tbl',json_encode($data));
                return redirect()->back()->with('message','Campaign day wise countdown Successfully');

            }else return redirect()->back()->with('errormessage','Campaign day wise countdown already created.');




            /*$all_content =  \App\QuestionAnswer::where(function($query){
                    if(isset($_GET['search_campaign_id'])){
                        $query->where(function ($q){
                            $q->where('answer_campaign_id', $_GET['search_campaign_id']);
                        });
                    }
                })
                // ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_surveyer_id', '=', 'question_answer_tbl.answer_surveyer_id')
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_answer_tbl.answer_campaign_id')
                ->join('question_tbl', 'question_tbl.id', '=', 'question_answer_tbl.answer_question_id')
                ->orderBy('question_answer_tbl.id','DESC')
                ->select('question_answer_tbl.id AS question_answer_id', 'campaign_tbl.*' , 'question_tbl.*', 'question_answer_tbl.*')
                ->paginate(20);

            $search_campaign_id = isset($_GET['search_campaign_id'])? $_GET['search_campaign_id']:0;

            $all_content->setPath(url('/admin/campaign/participate/countdown'));
            $pagination = $all_content->appends(['search_campaign_id' => $search_campaign_id])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;*/

        }

        $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question-answer.countdown',$data);
    }


    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['all_requester'] = \App\Requester::where('requester_status','1')->orderby('id','desc')->get();
        $data['all_category'] = \App\Category::where('category_status','1')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.campaign.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'campaign_name' => 'required',
            'campaign_category' => 'required',
            'campaign_requester_id' => 'required',
            'campaign_for' => 'required',
            'campaign_create_date' => 'required',
            'campaign_start_date' => 'required',
            'campaign_end_date' => 'required',
            'campaign_num_of_days' => 'required',
            'campaign_total_cost' => 'required',
            'campaign_target_user' => 'required',
            // 'campaign_title' => 'required',
            // 'campaign_cost_for_surveyer' => 'required',
            // 'campaign_zone' => 'required',
            // 'campaign_total_num_of_zone' => 'required',
            // 'campaign_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=480,height=270|max:1024',
        ]);


        if($v->passes()){
            
            $campaign_image="";
            $image_type="campaign";

            try{

                $campaign_name=$request->input('campaign_name');


                $campaign_requester_id=$request->input('campaign_requester_id');

                $requester_info = \App\Requester::where('id',$campaign_requester_id)->first();

                if(!empty($requester_info)){
                    $campaign_requester_name=$requester_info->requester_name;
                    $campaign_requester_mobile=$requester_info->requester_mobile;
                }else{
                    return redirect()->back()->with('errormessage','Something wrong happend in campaign Upload');
                }


                $data['campaign_name']=$request->input('campaign_name');
                $slug=explode(' ', strtolower($request->input('campaign_name')));
                $campaign_name_slug=implode('-', $slug);

                if($request->file('campaign_image')!=null){
                    #ImageUpload
                    $image_wide = $request->file('campaign_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $campaign_image=\App\Admin::campaignImageUpload($img_location_wide,$img_ext_wide,$image_type,$campaign_name_slug);

                }

                $data['campaign_name_slug']=$campaign_name_slug;
                $data['campaign_title']=$request->input('campaign_title');
                $data['campaign_category']=$request->input('campaign_category');
                $data['campaign_requester_id']=$request->input('campaign_requester_id');
                $data['campaign_for']=$request->input('campaign_for');
                $data['campaign_requester_name']=$campaign_requester_name;
                $data['campaign_requester_mobile']=$campaign_requester_mobile;
                $data['campaign_create_date']=$request->input('campaign_create_date');
                $data['campaign_start_date']=$request->input('campaign_start_date');
                $data['campaign_end_date']=$request->input('campaign_end_date');
                $data['campaign_num_of_days']=$request->input('campaign_num_of_days');
                $data['campaign_unique_code']= time().'-'.mt_rand();
                $data['campaign_total_cost']=$request->input('campaign_total_cost');
                $data['campaign_total_cost_paid']=0;
                $data['campaign_target_user']=$request->input('campaign_target_user');
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_prize_amount']=$request->input('campaign_prize_amount');
                $data['campaign_physical_prize']=$request->input('campaign_physical_prize');
                $data['campaign_zone']=$request->input('campaign_zone');
                $data['campaign_total_num_of_zone']=$request->input('campaign_total_num_of_zone');
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_description']=$request->input('campaign_description');
                $data['campaign_is_in_general']=$request->input('campaign_is_in_general');
                $data['is_disclose']=$request->input('is_disclose');
                $data['campaign_published_status']= 0;
                $data['campaign_status']= 0;
                $data['campaign_image'] = $campaign_image;
                $data['campaign_created_by'] = \Auth::user()->id;
                $data['campaign_updated_by'] = \Auth::user()->id;

                // $insert=\DB::table('campaign_tbl')->insert($data);

                $campaign_insert = \App\Campaign::firstOrCreate(
                    [
                        'campaign_name' => $data['campaign_name'],
                    ],
                    $data
                );

                if($campaign_insert->wasRecentlyCreated){

                    \App\System::EventLogWrite('insert,campaign_tbl',json_encode($data));
                    return redirect()->back()->with('message','Campaign Created Successfully');

                }else return redirect()->back()->with('errormessage','Campaign already created.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in campaign Upload');
            }

        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }
    }


    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'campaign_name' => 'required',
            'campaign_category' => 'required',
            'campaign_requester_id' => 'required',
            'campaign_for' => 'required',
            'campaign_start_date' => 'required',
            'campaign_end_date' => 'required',
            'campaign_num_of_days' => 'required',
            'campaign_total_cost' => 'required',
            'campaign_target_user' => 'required',
            // 'campaign_title' => 'required',
            // 'campaign_cost_for_surveyer' => 'required',
            // 'campaign_zone' => 'required',
            // 'campaign_total_num_of_zone' => 'required',
            // 'campaign_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=480,height=270|max:1024',
        ]);

        try{

            if($v->passes()){

                $campaign_image="";
                $image_type="campaign";

                $campaign_data=  \App\Campaign::where('id', $id)->first();

                $campaign_name=$request->input('campaign_name');

                $campaign_requester_id=$request->input('campaign_requester_id');

                $requester_info = \App\Requester::where('id',$campaign_requester_id)->first();

                if(!empty($requester_info)){
                    $campaign_requester_name=$requester_info->requester_name;
                    $campaign_requester_mobile=$requester_info->requester_mobile;
                }else{
                    return redirect()->back()->with('errormessage','Something wrong happend in campaign Upload');
                }


                $data['campaign_name']=$request->input('campaign_name');
                $slug=explode(' ', strtolower($request->input('campaign_name')));
                $campaign_name_slug=implode('-', $slug);

                if($request->file('campaign_image')!=null){
                    #PosterImageLong
                    $image_wide = $request->file('campaign_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $campaign_image=\App\Admin::campaignImageUpload($img_location_wide,$img_ext_wide,$image_type,$campaign_name_slug);
                    if(File::exists($campaign_data->campaign_image))
                    {
                        unlink($campaign_data->campaign_image);
                    }
                } else{
                    $campaign_image = $campaign_data->campaign_image;
                }

                $data['campaign_name_slug']=$campaign_name_slug;
                $data['campaign_title']=$request->input('campaign_title');
                $data['campaign_category']=$request->input('campaign_category');
                $data['campaign_requester_id']=$request->input('campaign_requester_id');
                $data['campaign_for']=$request->input('campaign_for');
                $data['campaign_requester_name']=$campaign_requester_name;
                $data['campaign_requester_mobile']=$campaign_requester_mobile;
                $data['campaign_start_date']=$request->input('campaign_start_date');
                $data['campaign_end_date']=$request->input('campaign_end_date');
                $data['campaign_num_of_days']=$request->input('campaign_num_of_days');
                $data['campaign_total_cost']=$request->input('campaign_total_cost');
                $data['campaign_total_cost_paid']=0;
                $data['campaign_target_user']=$request->input('campaign_target_user');
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_prize_amount']=$request->input('campaign_prize_amount');
                $data['campaign_physical_prize']=$request->input('campaign_physical_prize');
                $data['campaign_zone']=$request->input('campaign_zone');
                $data['campaign_total_num_of_zone']=$request->input('campaign_total_num_of_zone');
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_description']=$request->input('campaign_description');
                $data['campaign_is_in_general']=$request->input('campaign_is_in_general');
                $data['is_disclose']=$request->input('is_disclose');
                $data['campaign_image'] = $campaign_image;
                $data['campaign_updated_by'] = \Auth::user()->id;

                $update= \App\Campaign::where('id', $id)->update($data);

                \App\System::EventLogWrite('update,campaign_tbl',json_encode($data));

                return redirect()->back()->with('message','Content Updated Successfully !!');

            }else return redirect()->back()->withErrors($v)->withInput();
            
        }catch (\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend in Content Update !!');
        }
    }


}
