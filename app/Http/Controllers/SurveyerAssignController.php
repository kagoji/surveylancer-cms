<?php

namespace App\Http\Controllers;

use App\Jobs\SurveyAssignPushProcessJob;
use App\System;
use Illuminate\Http\Request;

class SurveyerAssignController extends Controller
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
    public function getAllContent()
    {
        if(isset($_GET['assign_status'])){
            $all_content =  \DB::table('surveyer_assign_tbl')->where(function($query){
                if(isset($_GET['assign_status']) && ($_GET['assign_status'] != '5')){
                    $query->where(function ($q){
                        $q->where('assign_status', $_GET['assign_status']);
                    });
                }

                if(isset($_GET['assign_campaign_id']) && ($_GET['assign_campaign_id'] != 0) ){
                    $query->where(function ($q){
                        $q->where('assign_campaign_id', $_GET['assign_campaign_id']);
                    });
                }
            })
                ->orderBy('id','DESC')
                ->paginate(20);

            $assign_status = isset($_GET['assign_status'])? $_GET['assign_status']:0;
            $assign_campaign_id = isset($_GET['assign_campaign_id'])? $_GET['assign_campaign_id']:0;

            $all_content->setPath(url('/surveyer/assign/list'));
            $pagination = $all_content->appends(['assign_status' => $assign_status, 'assign_campaign_id'=> $assign_campaign_id])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
        	
            $all_content=\DB::table('surveyer_assign_tbl')->orderBy('id','DESC')->paginate(20);
            $all_content->setPath(url('/surveyer/assign/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }
        $data['all_campaign'] = \App\Campaign::where('campaign_status','1')->orderby('id','desc')->get();
        $data['all_data'] = \DB::table('surveyer_assign_tbl')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.assign.index',$data);
    }

    /********************************************
    ##  Create
     *********************************************/
    public function Create()
    {
        $data['all_campaign'] = \App\Campaign::where('campaign_status','1')->orderby('id','desc')->get();
        $data['all_surveyer'] = \App\Surveyer::where('surveyer_status','1')->orderby('id','desc')->get();
//        $data['all_district']=\App\Common::AllDistrict();
        $data['all_district']=\DB::table('districts')->orderBy('district_name')->get();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.assign.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {

        $v = \Validator::make($request->all(), [
            'assign_surveyer_id' => 'required',
            // 'assign_surveyer_name' => 'required',
            'assign_campaign_id' => 'required',
            // 'assign_campaign_name' => 'required',
            'surveyer_zone' => 'required',
            'assign_target' => 'required',
            'surveyer_prize_amount' => 'required',
            // 'assign_campaign_description' => 'required',
        ]);


        if($v->passes()){

            try{

                $assign_campaign_id=$request->input('assign_campaign_id');
                $assign_surveyer_id=$request->input('assign_surveyer_id');

                $campaign_info = \App\Campaign::where('id',$assign_campaign_id)->first();
                $surveyer_info = \App\Surveyer::where('id',$assign_surveyer_id)->first();

                $surveyer_campaign_assign_info=\DB::table('surveyer_assign_tbl')
                ->where('assign_surveyer_mobile', $surveyer_info->surveyer_mobile)
                ->where('assign_campaign_id', $assign_campaign_id)
                ->first();
                if(!empty($surveyer_campaign_assign_info)){
                    return redirect()->back()->with('errormessage','Campaign Assign Already exist.');
                }

                $getDistrictName = \DB::table('districts')->where('id',$request->input('surveyer_district'))->first();


                $data['assign_surveyer_id']=$request->input('assign_surveyer_id');
                $data['assign_surveyer_name']=$surveyer_info->surveyer_name;
                $data['assign_surveyer_mobile']=$surveyer_info->surveyer_mobile;
                $data['assign_campaign_id']=$request->input('assign_campaign_id');
                $data['assign_campaign_name']=$campaign_info->campaign_name;
                $data['assign_zone']=$request->input('surveyer_zone');
                $data['assign_target']=$request->input('assign_target');
                $data['surveyer_prize_amount']=$request->input('surveyer_prize_amount');
                $data['surveyer_partial_amount']=$request->input('surveyer_partial_amount');
                $data['surveyer_non_verified_amount']=$request->input('surveyer_non_verified_amount');
                $data['surveyer_prize_amount']=$request->input('surveyer_prize_amount');
                $data['assign_campaign_description']=$request->input('assign_campaign_description');
                $data['assign_status']= 0;
                $data['assign_created_by'] = \Auth::user()->id;
                $data['assign_updated_by'] = \Auth::user()->id;

                $insert=\DB::table('surveyer_assign_tbl')->insert($data);

                \App\System::EventLogWrite('insert,surveyer_assign_tbl',json_encode($data));
                return redirect()->back()->with('message','Campaign Assign Successfully');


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
    ## Change publish status for individual.
     *********************************************/
    public function ChangePublishStatus($id, $status)
    {
        //check if this campaign payment has any content published or not
        $content_data =\DB::table('surveyer_assign_tbl')->where('id',$id)->first();
        if($content_data)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['assign_status']=1;

                #JobProcess
                $survey_assign_id = $id;
                dispatch(new SurveyAssignPushProcessJob($survey_assign_id))->onQueue('push_process_queue');
                $message = "Job Start --> survey_assign_id: $survey_assign_id";
                System::CustomLogWritter('job','push_process_job',$message);

            } else{
                $data['assign_status']=0;
            }

            $update=\DB::table('surveyer_assign_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,assign_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,assign_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this content. Please upload and publish any content to publish this content.';
        }

    }



    /********************************************
    ## Success Confirm for individual.
     *********************************************/
    public function SuccessConfirm($id, $status)
    {

        $now = date('Y-m-d H:i:s');

        $current_data =\DB::table('surveyer_assign_tbl')->where('id',$id)->first();

        if($current_data)
        {
            try{

                $success = \DB::transaction(function () use($id, $status, $current_data){

                    $assign_surveyer_id=$current_data->assign_surveyer_id;
                    $surveyer_preivious_earn=$current_data->surveyer_prize_amount;
                    $current_surveyer_data =\DB::table('surveyer_tbl')->where('id',$assign_surveyer_id)->first();


                    $data['success_status']=1;
                    $surveyer_data['surveyer_total_earn']=$surveyer_preivious_earn + $current_surveyer_data->surveyer_total_earn;
                    $surveyer_data['surveyer_total_success_participate']=$current_surveyer_data->surveyer_total_success_participate + 1;

                    
                    $surveyer_assign_update=\DB::table('surveyer_assign_tbl')->where('id',$id)->update($data);
                    $surveyer_update=\DB::table('surveyer_tbl')->where('id',$assign_surveyer_id)->update($surveyer_data);



                    if(!$surveyer_assign_update || !$surveyer_update ){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('update,surveyer_assign_tbl',json_encode($data));
                        \App\System::EventLogWrite('update,surveyer_tbl',json_encode($surveyer_data));
                        \DB::commit();
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }
                });

                echo 'Success Status updated successfully.';

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                echo 'Something wrong happend in Success Published.';

            }

        } else{
            echo 'There is no assign content for this campaign. Please assign any campaign to publish this ststus.';
        }

    }


    /********************************************
    ## Success partial Confirm for individual.
     *********************************************/
    public function partialSuccessConfirm($id, $status)
    {

        $now = date('Y-m-d H:i:s');

        $current_data =\DB::table('surveyer_assign_tbl')->where('id',$id)->first();

        if($current_data)
        {
            try{

                $success = \DB::transaction(function () use($id, $status, $current_data){

                    $assign_surveyer_id=$current_data->assign_surveyer_id;
                    $surveyer_preivious_earn=$current_data->surveyer_partial_amount;
                    $current_surveyer_data =\DB::table('surveyer_tbl')->where('id',$assign_surveyer_id)->first();


                    $data['success_status']=2;
                    $surveyer_data['surveyer_total_earn']=$surveyer_preivious_earn + $current_surveyer_data->surveyer_total_earn;
                    $surveyer_data['surveyer_total_success_participate']=$current_surveyer_data->surveyer_total_success_participate + 1;

                    
                    $surveyer_assign_update=\DB::table('surveyer_assign_tbl')->where('id',$id)->update($data);
                    $surveyer_update=\DB::table('surveyer_tbl')->where('id',$assign_surveyer_id)->update($surveyer_data);



                    if(!$surveyer_assign_update || !$surveyer_update ){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('update,surveyer_assign_tbl',json_encode($data));
                        \App\System::EventLogWrite('update,surveyer_tbl',json_encode($surveyer_data));
                        \DB::commit();
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }
                });

                echo 'Success Status updated successfully.';

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                echo 'Something wrong happend in Success Published.';

            }

        } else{
            echo 'There is no assign content for this campaign. Please assign any campaign to publish this ststus.';
        }

    }


    /********************************************
    ## Success Non Verified Confirm for individual.
     *********************************************/
    public function nonVerifiedSuccessConfirm($id, $status)
    {

        $now = date('Y-m-d H:i:s');

        $current_data =\DB::table('surveyer_assign_tbl')->where('id',$id)->first();

        if($current_data)
        {
            try{

                $success = \DB::transaction(function () use($id, $status, $current_data){

                    $assign_surveyer_id=$current_data->assign_surveyer_id;
                    $surveyer_preivious_earn=$current_data->surveyer_non_verified_amount;
                    $current_surveyer_data =\DB::table('surveyer_tbl')->where('id',$assign_surveyer_id)->first();


                    $data['success_status']=3;
                    $surveyer_data['surveyer_total_earn']=$surveyer_preivious_earn + $current_surveyer_data->surveyer_total_earn;
                    $surveyer_data['surveyer_total_success_participate']=$current_surveyer_data->surveyer_total_success_participate + 1;

                    
                    $surveyer_assign_update=\DB::table('surveyer_assign_tbl')->where('id',$id)->update($data);
                    $surveyer_update=\DB::table('surveyer_tbl')->where('id',$assign_surveyer_id)->update($surveyer_data);



                    if(!$surveyer_assign_update || !$surveyer_update ){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('update,surveyer_assign_tbl',json_encode($data));
                        \App\System::EventLogWrite('update,surveyer_tbl',json_encode($surveyer_data));
                        \DB::commit();
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }
                });

                echo 'Success Status updated successfully.';

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                echo 'Something wrong happend in Success Published.';

            }

        } else{
            echo 'There is no assign content for this campaign. Please assign any campaign to publish this ststus.';
        }

    }


    /********************************************
    ## Success Undo Confirm for individual.
     *********************************************/
    public function UndoSuccessConfirm($id, $success_status)
    {

        $now = date('Y-m-d H:i:s');

        $current_data =\DB::table('surveyer_assign_tbl')->where('id',$id)->first();

        if($current_data)
        {
            try{

                $success = \DB::transaction(function () use($id, $success_status, $current_data, $now){

                    $assign_surveyer_id=$current_data->assign_surveyer_id;

                    $current_surveyer_data =\DB::table('surveyer_tbl')->where('id',$assign_surveyer_id)->first();

                    if($success_status == 1){
                        $surveyer_preivious_earn=$current_data->surveyer_prize_amount;
                        $surveyer_data['surveyer_total_earn']=$current_surveyer_data->surveyer_total_earn -$surveyer_preivious_earn;
                        $surveyer_data['surveyer_total_success_participate']=$current_surveyer_data->surveyer_total_success_participate - 1;
                    }elseif($success_status == 2){  
                        $surveyer_preivious_earn=$current_data->surveyer_partial_amount;
                        $surveyer_data['surveyer_total_earn']=$current_surveyer_data->surveyer_total_earn - $surveyer_preivious_earn;
                        $surveyer_data['surveyer_total_success_participate']=$current_surveyer_data->surveyer_total_success_participate - 1;
                    }elseif($success_status == 3){  
                        $surveyer_preivious_earn=$current_data->surveyer_non_verified_amount;
                        $surveyer_data['surveyer_total_earn']=$current_surveyer_data->surveyer_total_earn - $surveyer_preivious_earn;
                        $surveyer_data['surveyer_total_success_participate']=$current_surveyer_data->surveyer_total_success_participate - 1;
                    }

                    $data['success_status']=0;
                    $surveyer_data['updated_at']=$now;
                    
                    $surveyer_assign_update=\DB::table('surveyer_assign_tbl')->where('id',$id)->update($data);
                    $surveyer_update=\DB::table('surveyer_tbl')->where('id',$assign_surveyer_id)->update($surveyer_data);


                    if(!$surveyer_assign_update || !$surveyer_update ){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('update,surveyer_assign_tbl',json_encode($data));
                        \App\System::EventLogWrite('update,surveyer_tbl',json_encode($surveyer_data));
                        \DB::commit();
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }
                });

                echo 'Success Status updated successfully.';

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                echo 'Something wrong happend in Success Published.';

            }

        } else{
            echo 'There is no assign content for this campaign. Please assign any campaign to publish this ststus.';
        }

    }



    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['edit'] = \App\SurveyerAssign::where('id', $id)->first();
        $data['all_campaign'] = \App\Campaign::where('campaign_status','1')->orderby('id','desc')->get();
        $data['all_surveyer'] = \App\Surveyer::where('surveyer_status','1')->orderby('id','desc')->get();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['all_zone']=\DB::table('postcodes')->orderBy('postOffice')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.assign.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'assign_surveyer_id' => 'required',
            // 'assign_surveyer_name' => 'required',
            'assign_campaign_id' => 'required',
            // 'assign_campaign_name' => 'required',
            'assign_zone' => 'required',
            'assign_target' => 'required',
            'surveyer_prize_amount' => 'required',
            // 'assign_campaign_description' => 'required',
        ]);

        if($v->passes()){

            try{

                $current_data= \DB::table('surveyer_assign_tbl')->where('id', $id)->first();

                if(empty($current_data))
				return redirect()->back()->with('message','Content Not Found !!');


                $assign_campaign_id=$request->input('assign_campaign_id');
                $assign_surveyer_id=$request->input('assign_surveyer_id');

                $campaign_info = \App\Campaign::where('id',$assign_campaign_id)->first();
                $surveyer_info = \App\Surveyer::where('id',$assign_surveyer_id)->first();

                $data['assign_surveyer_id']=$request->input('assign_surveyer_id');
                $data['assign_surveyer_name']=$surveyer_info->surveyer_name;
                $data['assign_surveyer_mobile']=$surveyer_info->surveyer_mobile;
                $data['assign_campaign_id']=$request->input('assign_campaign_id');
                $data['assign_campaign_name']=$campaign_info->campaign_name;
                $data['assign_zone']=$request->input('assign_zone');
                $data['assign_target']=$request->input('assign_target');
                $data['surveyer_prize_amount']=$request->input('surveyer_prize_amount');
                $data['surveyer_partial_amount']=$request->input('surveyer_partial_amount');
                $data['surveyer_non_verified_amount']=$request->input('surveyer_non_verified_amount');
                $data['assign_campaign_description']=$request->input('assign_campaign_description');
                $data['assign_updated_by'] = \Auth::user()->id;

                $update=\DB::table('surveyer_assign_tbl')->where('id', $id)->update($data);

                \App\System::EventLogWrite('update,surveyer_assign_tbl',json_encode($data));

                return redirect()->back()->with('message','Content Updated Successfully !!');

            }catch (\Exception $e){

                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in Content Update !!');
            }
        }else return redirect()->back()->withErrors($v)->withInput();
    }

    /********************************************
    ## Delete
     *********************************************/
    public function Delete($id)
    {
        $delete = \DB::table('surveyer_assign_tbl')
            ->where('id',$id)
            ->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,surveyer_assign_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,surveyer_assign_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }


}
