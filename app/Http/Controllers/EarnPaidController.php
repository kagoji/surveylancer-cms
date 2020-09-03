<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class EarnPaidController extends Controller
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
    ## Show the list of participate all Content
     *********************************************/
    public function getParticipateAllContent()
    {
        if(isset($_GET['earn_paid_status'])){
            $all_content =  \DB::table('earn_paid_tbl')->where(function($query){
                if(isset($_GET['earn_paid_status']) && ($_GET['earn_paid_status'] != '5')){
                    $query->where(function ($q){
                        $q->where('earn_paid_status', $_GET['earn_paid_status']);
                    });
                }
            })
                ->where('earn_paid_user_type', 'participate')
                ->where('earn_paid_campaign_id', NULL)
                ->orderBy('earn_paid_tbl.id','DESC')
                ->paginate(20);

            $earn_paid_status = isset($_GET['earn_paid_status'])? $_GET['earn_paid_status']:0;

            $all_content->setPath(url('/participate/earn/payment/list'));
            $pagination = $all_content->appends(['earn_paid_status' => $earn_paid_status ])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content=\DB::table('earn_paid_tbl')
                        ->where('earn_paid_user_type', 'participate')
                        ->where('earn_paid_campaign_id', NULL)
                        ->orderBy('earn_paid_tbl.id','DESC')
                        ->paginate(20);
            $all_content->setPath(url('/participate/earn/payment/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] = \DB::table('earn_paid_tbl')
                        ->where('earn_paid_user_type', 'participate')
                        ->where('earn_paid_campaign_id', NULL)
                        ->orderby('earn_paid_tbl.id','desc')
                        ->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.earn.participate-list',$data);
    }


    /********************************************
    ## Show the list of participate campaign wise all Content
     *********************************************/
    public function getParticipateCampaignWiseAllContent()
    {
        if(isset($_GET['earn_paid_campaign_id'])){
            $all_content =  \DB::table('earn_paid_tbl')->where(function($query){
                if(isset($_GET['earn_paid_campaign_id']) && !empty($_GET['earn_paid_campaign_id'])){
                    $query->where(function ($q){
                        $q->where('earn_paid_tbl.earn_paid_campaign_id', $_GET['earn_paid_campaign_id']);
                    });
                }
            })
                ->where('earn_paid_tbl.earn_paid_user_type', 'participate')
                ->where('earn_paid_tbl.earn_paid_campaign_id', '!=', NULL)
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'earn_paid_tbl.earn_paid_campaign_id')
                ->select('earn_paid_tbl.*','campaign_tbl.id AS campaign_id','campaign_tbl.campaign_title')
                ->orderBy('earn_paid_tbl.id','DESC')
                ->paginate(2);

            $earn_paid_campaign_id = isset($_GET['earn_paid_campaign_id'])? $_GET['earn_paid_campaign_id']:0;

            $all_content->setPath(url('/participate/campaign-wise/payment/list'));
            $pagination = $all_content->appends(['earn_paid_campaign_id' => $earn_paid_campaign_id ])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content=\DB::table('earn_paid_tbl')
                        ->where('earn_paid_tbl.earn_paid_user_type', 'participate')
                        ->where('earn_paid_tbl.earn_paid_campaign_id', '!=', NULL)
                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'earn_paid_tbl.earn_paid_campaign_id')
                        ->select('earn_paid_tbl.*','campaign_tbl.id AS campaign_id','campaign_tbl.campaign_title')
                        ->orderBy('earn_paid_tbl.id','DESC')
                        ->paginate(2);
            $all_content->setPath(url('/participate/campaign-wise/payment/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }
        $data['campaign_info'] = \App\Campaign::getAllPaidCampaign();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.earn.participate-campaign-wise-list',$data);
    }

    /********************************************
    ## Show the list of surveyer all Content
     *********************************************/
    public function getSurveyerAllContent()
    {
        if(isset($_GET['earn_paid_status'])){
            $all_content =  \DB::table('earn_paid_tbl')->where(function($query){
                if(isset($_GET['earn_paid_status']) && ($_GET['earn_paid_status'] != '5')){
                    $query->where(function ($q){
                        $q->where('earn_paid_status', $_GET['earn_paid_status']);
                    });
                }

            })
                ->where('earn_paid_user_type', 'surveyer')
                ->orderBy('earn_paid_tbl.id','DESC')
                ->paginate(20);

            $earn_paid_status = isset($_GET['earn_paid_status'])? $_GET['earn_paid_status']:0;

            $all_content->setPath(url('/surveyer/earn/payment/list'));
            $pagination = $all_content->appends(['earn_paid_status' => $earn_paid_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content=\DB::table('earn_paid_tbl')
                        ->where('earn_paid_user_type', 'surveyer')
                        ->orderBy('earn_paid_tbl.id','DESC')
                        ->paginate(20);
            $all_content->setPath(url('/surveyer/earn/payment/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] = \DB::table('earn_paid_tbl')
                        ->where('earn_paid_user_type', 'surveyer')
                        ->orderby('earn_paid_tbl.id','desc')
                        ->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.earn.surveyer-list',$data);
    }

    /********************************************
    ##  Create
     *********************************************/
    public function Create()
    {
        $data['all_surveyer'] = \App\Surveyer::where('surveyer_status','1')->orderby('id','desc')->get();
        $data['all_participate'] = \App\Participate::where('participate_status','1')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.earn.create',$data);
    }


    /********************************************
    ##  AjaxPaymentUserType
     *********************************************/
    public function AjaxPaymentUserType($user_type)
    {
        if($user_type == 'surveyer'){
            $data['all_surveyer'] = \App\Surveyer::where('surveyer_status','1')->orderby('id','desc')->get();
        }else if($user_type == 'participate'){
            $data['all_participate'] = \App\Participate::where('participate_status','1')->orderby('id','desc')->get();
        }
        $data['user_type'] = $user_type;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.earn.ajax-user-type',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'earn_paid_user_type' => 'required',
            /*'earn_paid_surveyer_id' => 'required',
            'earn_paid_surveyer_mobile' => 'required',
            'earn_paid_participate_id' => 'required',
            'earn_paid_participate_mobile' => 'required',*/
            'earn_paid_date' => 'required',
            'earn_paid_payment_type' => 'required',
            'earn_paid_amount' => 'required|numeric',
            'payment_transaction_id' => 'required',
        ]);


        if($v->passes()){

            try{

                $earn_paid_surveyer_id = $request->input('earn_paid_surveyer_id');
                $earn_paid_participate_id = $request->input('earn_paid_participate_id');

                if(!empty($earn_paid_surveyer_id) || !empty($earn_paid_participate_id)){

                    $success = \DB::transaction(function () use($request){

                        $earn_paid_surveyer_id = $request->input('earn_paid_surveyer_id');
                        $earn_paid_participate_id = $request->input('earn_paid_participate_id');

                        $surveyer_info=\DB::table('surveyer_tbl')->where('id', $earn_paid_surveyer_id)->first();

                        if(!empty($surveyer_info)){
                           $earn_paid_surveyer_mobile= $surveyer_info->surveyer_mobile;
                        }else{
                            $earn_paid_surveyer_mobile=NULL;
                        }

                        $participater_info=\DB::table('participate_tbl')->where('id', $earn_paid_participate_id)->first();
                        if(!empty($participater_info)){
                           $earn_paid_participate_mobile= $participater_info->participate_mobile;
                        }else{
                            $earn_paid_participate_mobile=NULL;
                        }



                        $earn_paid_user_type = $request->input('earn_paid_user_type');
                        $data['earn_paid_user_type']=$request->input('earn_paid_user_type');
                        $data['earn_paid_surveyer_id']=$request->input('earn_paid_surveyer_id');
                        $data['earn_paid_surveyer_mobile']=$earn_paid_surveyer_mobile;
                        $data['earn_paid_participate_id']=$request->input('earn_paid_participate_id');
                        $data['earn_paid_participate_mobile']=$earn_paid_participate_mobile;
                        $data['participate_paid_points']=$request->input('participate_paid_points');
                        $data['earn_paid_date']=$request->input('earn_paid_date');
                        $data['earn_paid_payment_type']=$request->input('earn_paid_payment_type');
                        $data['earn_paid_amount']=$request->input('earn_paid_amount');
                        $data['payment_transaction_id']=$request->input('payment_transaction_id');
                        $data['earn_paid_description']=$request->input('earn_paid_description');
                        $data['earn_paid_status']= 1;
                        $data['earn_paid_created_by'] = \Auth::user()->id;
                        $data['earn_paid_updated_by'] = \Auth::user()->id;

                        $insert=\DB::table('earn_paid_tbl')->insert($data);


                        if($earn_paid_user_type == 'surveyer'){

                            $surveyer_data['surveyer_total_paid']=($surveyer_info->surveyer_total_paid) + ($data['earn_paid_amount']);
                            $surveyer_data['surveyer_updated_by'] = \Auth::user()->id;

                            $surveyer_update=\DB::table('surveyer_tbl')->where('id', $earn_paid_surveyer_id)->update($surveyer_data);

                            if(!$surveyer_update || !$insert ){
                                $error=1;
                            }

                        }elseif($earn_paid_user_type == 'participate'){

                            $participate_data['participate_total_paid_earn']=($participater_info->participate_total_paid_earn) + ($data['earn_paid_amount']);

                            $participate_data['participate_total_paid_points']=($participater_info->participate_total_paid_points) + ($data['participate_paid_points']);

                            $participate_data['participate_updated_by'] = \Auth::user()->id;

                            $participate_update=\DB::table('participate_tbl')->where('id', $earn_paid_participate_id)->update($participate_data);

                            if(!$participate_update || !$insert ){
                                $error=1;
                            }

                        }



                        if(!isset($error)){
                               
                            if($earn_paid_user_type == 'surveyer'){
                                \App\System::EventLogWrite('update,surveyer_tbl',json_encode($surveyer_data));
                            }elseif($earn_paid_user_type == 'participate'){
                                \App\System::EventLogWrite('update,participate_tbl',json_encode($participate_data));
                            }
                            \App\System::EventLogWrite('update,earn_paid_tbl',json_encode($data));
                            \DB::commit();
                            
                        }else{
                            \DB::rollback();
                            throw new Exception("Error Processing Request", 1);
                        }


                    });

                    return redirect()->back()->with('message','Earn Paid Created Successfully');
                    
                }else{
                    return redirect()->back()->with('errormessage','Participate or surveyer id required.');
                }

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in earn paid');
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
        $content_exists =\DB::table('earn_paid_tbl')->where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['earn_paid_status']=1;
                $data['earn_paid_date']=date('Y-m-d');
            } else{
                $data['earn_paid_status']=0;
            }
            $update=\DB::table('earn_paid_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,earn_paid_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,earn_paid_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this earn payment. Please upload and publish any content to publish this content.';
        }

    }

    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['edit'] = \App\EarnPaid::where('id', $id)->first();
        $data['all_surveyer'] = \App\Surveyer::where('surveyer_status','1')->orderby('id','desc')->get();
        $data['all_participate'] = \App\Participate::where('participate_status','1')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.earn.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'earn_paid_user_type' => 'required',
            /*'earn_paid_surveyer_id' => 'required',
            'earn_paid_surveyer_mobile' => 'required',
            'earn_paid_participate_id' => 'required',
            'earn_paid_participate_mobile' => 'required',*/
            'earn_paid_date' => 'required',
            'earn_paid_payment_type' => 'required',
            'earn_paid_amount' => 'required',
            'payment_transaction_id' => 'required',
        ]);

        if($v->passes()){

            try{

                $current_data= \DB::table('earn_paid_tbl')->where('id', $id)->first();

                if(empty($current_data))
                return redirect()->back()->with('message','Content Not Found !!');

                $success = \DB::transaction(function () use($request, $current_data, $id){

                    $earn_paid_surveyer_id = $request->input('earn_paid_surveyer_id');
                    $earn_paid_participate_id = $request->input('earn_paid_participate_id');

                        $surveyer_info=\DB::table('surveyer_tbl')->where('id', $earn_paid_surveyer_id)->first();
                        if(!empty($surveyer_info)){
                           $earn_paid_surveyer_mobile= $surveyer_info->surveyer_mobile;
                        }else{
                            $earn_paid_surveyer_mobile=NULL;
                        }

                        $participater_info=\DB::table('participate_tbl')->where('id', $earn_paid_participate_id)->first();
                        if(!empty($participater_info)){
                           $earn_paid_participate_mobile= $participater_info->participate_mobile;
                        }else{
                            $earn_paid_participate_mobile=NULL;
                        }

                    $earn_paid_user_type = $request->input('earn_paid_user_type');
                    $data['earn_paid_user_type']=$request->input('earn_paid_user_type');
                    $data['earn_paid_surveyer_id']=$request->input('earn_paid_surveyer_id');
                    $data['earn_paid_surveyer_mobile']=$earn_paid_surveyer_mobile;
                    $data['earn_paid_participate_id']=$request->input('earn_paid_participate_id');
                    $data['earn_paid_participate_mobile']=$earn_paid_participate_mobile;
                    $data['participate_paid_points']=$request->input('participate_paid_points');
                    $data['earn_paid_date']=$request->input('earn_paid_date');
                    $data['earn_paid_payment_type']=$request->input('earn_paid_payment_type');
                    $data['earn_paid_amount']=$request->input('earn_paid_amount');
                    $data['payment_transaction_id']=$request->input('payment_transaction_id');
                    $data['earn_paid_description']=$request->input('earn_paid_description');
                    $data['earn_paid_updated_by'] = \Auth::user()->id;
                    $data['updated_at'] = date('Y-m-d H:i:s');

                    $update=\DB::table('earn_paid_tbl')->where('id', $id)->update($data);


                    if($earn_paid_user_type == 'surveyer'){

                        $surveyer_info=\DB::table('surveyer_tbl')->where('id', $earn_paid_surveyer_id)->first();
                        $surveyer_data['surveyer_total_paid']=($surveyer_info->surveyer_total_paid) + ($data['earn_paid_amount']) - ($current_data->earn_paid_amount);
                        $surveyer_data['surveyer_updated_by'] = \Auth::user()->id;
                        $surveyer_data['updated_at'] = date('Y-m-d H:i:s');

                        $surveyer_update=\DB::table('surveyer_tbl')->where('id', $earn_paid_surveyer_id)->update($surveyer_data);

                        if(!$surveyer_update || !$update ){
                            $error=1;
                        }

                    }elseif($earn_paid_user_type == 'participate'){

                        $participater_info=\DB::table('participate_tbl')->where('id', $earn_paid_participate_id)->first();
                        $participate_data['participate_total_paid_earn']=($participater_info->participate_total_paid_earn) + ($data['earn_paid_amount']) - ($current_data->earn_paid_amount) ;
                        $participate_data['participate_total_paid_points'] = ($participater_info->participate_total_paid_points) + ($data['participate_paid_points']) - ($current_data->participate_paid_points);
                        $participate_data['participate_updated_by'] = \Auth::user()->id;
                        $participate_data['updated_at'] = date('Y-m-d H:i:s');


                        $participate_update=\DB::table('participate_tbl')->where('id', $earn_paid_participate_id)->update($participate_data);

                        if(!$participate_update || !$update ){
                            $error=1;
                        }

                    }


                    if(!isset($error)){
                                            
                        if($current_data->earn_paid_user_type == 'surveyer'){
                            \App\System::EventLogWrite('update,surveyer_tbl',json_encode($surveyer_data));
                        }elseif($current_data->earn_paid_user_type == 'participate'){
                            \App\System::EventLogWrite('update,participate_tbl',json_encode($participate_data));
                        }
                        \App\System::EventLogWrite('update,earn_paid_tbl',json_encode($data));
                        \DB::commit();
                        
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }
                });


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
        try{

            $current_data= \DB::table('earn_paid_tbl')->where('id', $id)->first();
            if(empty($current_data))
            return redirect()->back()->with('message','Content Not Found !!');

            $success = \DB::transaction(function () use($current_data, $id){

                $delete = \DB::table('earn_paid_tbl')
                    ->where('id',$id)
                    ->delete();

                if($current_data->earn_paid_user_type == 'surveyer'){

                    $surveyer_info=\DB::table('surveyer_tbl')->where('id', $current_data->earn_paid_surveyer_id)->first();
                    $surveyer_data['surveyer_total_paid']=($surveyer_info->surveyer_total_paid) - ($current_data->earn_paid_amount);
                    $surveyer_data['surveyer_updated_by'] = \Auth::user()->id;

                    $surveyer_update=\DB::table('surveyer_tbl')->where('id', $current_data->earn_paid_surveyer_id)->update($surveyer_data);

                    if(!$surveyer_update || !$delete ){
                        $error=1;
                    }

                }elseif($current_data->earn_paid_user_type == 'participate'){

                    $participater_info=\DB::table('participate_tbl')->where('id', $current_data->earn_paid_participate_id)->first();
                    $participate_data['participate_total_paid_earn']=($participater_info->participate_total_paid_earn) - ($current_data->earn_paid_amount) ;
                    $participate_data['participate_total_paid_points']=($participater_info->participate_total_paid_points) - ($current_data->participate_paid_points) ;
                    $participate_data['participate_updated_by'] = \Auth::user()->id;

                    $participate_update=\DB::table('participate_tbl')->where('id', $current_data->earn_paid_participate_id)->update($participate_data);

                    if(!$participate_update || !$delete ){
                        $error=1;
                    }

                }


                if(!isset($error)){

                    if($current_data->earn_paid_user_type == 'surveyer'){
                        \App\System::EventLogWrite('update,surveyer_tbl',json_encode($surveyer_data));
                    }elseif($current_data->earn_paid_user_type == 'participate'){
                        \App\System::EventLogWrite('update,participate_tbl',json_encode($participate_data));
                    }

                    \App\System::EventLogWrite('delete,earn_paid_tbl',json_encode($delete));
                    \DB::commit();
                    
                }else{
                    \DB::rollback();
                    throw new Exception("Error Processing Request", 1);
                }
            });


                echo 'Content deleted successfully.';

        }catch (\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            echo 'Content can not deleted successfully.';
        }

    }




}
