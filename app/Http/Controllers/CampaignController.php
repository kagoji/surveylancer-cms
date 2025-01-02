<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Requester;
use App\Campaign;
use Exception;
use DB;
use File;

class CampaignController extends Controller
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
        if(isset($_GET['campaign_status'])){
            $all_content =  \App\Campaign::where(function($query){
                if(isset($_GET['campaign_status'])){
                    $query->where(function ($q){
                        $q->where('campaign_tbl.campaign_status', $_GET['campaign_status']);
                    });
                }
            })
            ->leftJoin('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
            ->select('campaign_tbl.*','category_tbl.category_name')
            ->orderBy('campaign_tbl.id','DESC')
            ->paginate(20);

            $campaign_status = isset($_GET['campaign_status'])? $_GET['campaign_status']:0;

            $all_content->setPath(url('/campaign/list'));
            $pagination = $all_content->appends(['campaign_status' => $campaign_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \App\Campaign::orderBy('campaign_tbl.id','DESC')
            ->leftJoin('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
            ->select('campaign_tbl.*','category_tbl.category_name')
            ->paginate(20);
            $all_content->setPath(url('/campaign/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] =  \App\Campaign::orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.campaign.list',$data); 
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['all_requester'] = \App\User::where('user_role','client')->where('status','active')->orderby('id','desc')->get();
        $data['districts'] = DB::table('districts')->orderBy('district_name')->get();
        $data['all_category'] = \App\Category::where('category_status','1')->orderby('id','desc')->get();
        $data['template_category'] = \App\TemplateCategory::where('template_category_status','1')->orderby('id','desc')->get();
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
            'is_login_required' => 'required',
            'campaign_description' => 'max:191',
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

                $requester_info = \App\User::where('user_role','client')->where('id',$campaign_requester_id)->first();

                if(!empty($requester_info)){
                    $campaign_requester_name=$requester_info->name;
                    $campaign_requester_mobile=$requester_info->user_mobile;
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
                    $campaign_image=Request()->root().'/'.\App\Admin::campaignImageUpload($img_location_wide,$img_ext_wide,$image_type,$campaign_name_slug);
                }

//                $campaign_zone = if(isset($request->input('campaign_zone')))?implode(",", $request->input('campaign_zone'):'';
                $campaign_zone = isset($request->campaign_zone)?implode(",", $request->campaign_zone):'';
                $campaign_postcode = isset($request->campaign_postcode)?implode(",", $request->campaign_postcode):'';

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
                $data['campaign_zone'] = $campaign_zone;
                $data['campaign_postcode'] = $campaign_postcode;
                $data['campaign_total_num_of_zone']=$request->input('campaign_total_num_of_zone');
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_description']=$request->input('campaign_description');
                $data['campaign_is_in_general']=!empty($request->input('campaign_is_in_general')) && ($request->input('campaign_is_in_general') != '')? $request->input('campaign_is_in_general') : 0;
                $data['is_paid_campaign']=!empty($request->input('is_paid_campaign')) && ($request->input('is_paid_campaign') != '')? $request->input('is_paid_campaign') : 0;
                $data['is_hidden_campaign']=!empty($request->input('is_hidden_campaign')) && ($request->input('is_hidden_campaign') != '')? $request->input('is_hidden_campaign') : 0;
                $data['is_disclose']=!empty($request->input('is_disclose')) && ($request->input('is_disclose') != '')? $request->input('is_disclose') : 0;
                $data['is_kiosk']= !empty($request->input('is_kiosk')) && ($request->input('is_kiosk') != '')? $request->input('is_kiosk') : 0;
                $data['is_conditional_question']= !empty($request->input('is_conditional_question')) && ($request->input('is_conditional_question') != '')? $request->input('is_conditional_question') : 0;
                $data['target_user_type']=$request->input('target_user_type');
                $data['is_login_required']=$request->input('is_login_required');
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
    ## Change publish status for individual.
     *********************************************/
    public function ChangePublishStatus($id, $status)
    {

        try{

            //check if this campaign has any content published or not
            $content_exists = \App\Campaign::where('id',$id)->first();
            if($content_exists)
            {

                $success = \DB::transaction(function () use($content_exists, $id, $status) {


                    $requester_info = \App\Requester::where('id',$content_exists->campaign_requester_id)->first();

                    if($content_exists->campaign_status == '2'){

                        $update_data['requester_total_invest']=$requester_info->requester_total_invest + $content_exists->campaign_total_cost;
                        $update_data['requester_number_of_campaign']=$requester_info->requester_number_of_campaign + 1;
                        $requester_update= \App\Requester::where('id', $requester_info->id)->update($update_data);

                        if(!$requester_update){
                            $error=1;
                        }

                    }

                    $now = date('Y-m-d H:i:s');

                    if($status=='1'){
                        $data['campaign_status']=1;
                    } else if($status=='5'){
                        $data['campaign_status']=5;
                    } else{
                        $data['campaign_status']=0;
                    }

                    $update=\App\Campaign::where('id',$id)->update($data);

                    if(!$update){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('update,campaign_tbl',json_encode($data));
                        \DB::commit();

                    }else{
                        \DB::rollback();

                        throw new Exception("Error Processing Request", 1);
                    }



                });

                echo 'Status updated successfully.';

            } else{
                echo 'There is no published content for this campaign. Please upload and publish any content to publish this content.';
            }


        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            echo 'Something wrong happend in campaign Upload';
        }


    }

    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['edit'] = \App\Campaign::where('id', $id)->first();
        $data['districts'] = DB::table('districts')->orderBy('district_name')->get();
        $data['postcodes'] = DB::table('postcodes')->orderBy('postCode')->get();
        $data['all_requester'] = \App\User::where('user_role','client')->where('status','active')->orderby('id','desc')->get();
        $data['all_category'] = \App\Category::where('category_status','1')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.campaign.edit',$data);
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
            'is_login_required' => 'required',
            'campaign_description' => 'max:191', 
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

                $requester_info = \App\User::where('user_role','client')->where('id',$campaign_requester_id)->first();

                if(!empty($requester_info)){
                    $campaign_requester_name=$requester_info->name;
                    $campaign_requester_mobile=$requester_info->user_mobile;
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
                    $campaign_image=Request()->root().'/'.\App\Admin::campaignImageUpload($img_location_wide,$img_ext_wide,$image_type,$campaign_name_slug);
                    if(File::exists($campaign_data->campaign_image))
                    {
                        unlink($campaign_data->campaign_image);
                    }
                } else{
                    $campaign_image = $campaign_data->campaign_image;
                }

                $campaign_zone = isset($request->campaign_zone)?implode(",", $request->campaign_zone):'';
                $campaign_postcode = isset($request->campaign_postcode)?implode(",", $request->campaign_postcode):'';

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
                $data['campaign_zone']=$campaign_zone;
                $data['campaign_postcode']=$campaign_postcode;
                $data['campaign_total_num_of_zone']=$request->input('campaign_total_num_of_zone');
                $data['campaign_cost_for_surveyer']=$request->input('campaign_cost_for_surveyer');
                $data['campaign_description']=$request->input('campaign_description');
                $data['is_login_required']=$request->input('is_login_required');

               /* $data['campaign_is_in_general']=!empty($request->input('campaign_is_in_general')) && ($request->input('campaign_is_in_general') != '')? $request->input('campaign_is_in_general') : 0;
                $data['is_paid_campaign']=!empty($request->input('is_paid_campaign')) && ($request->input('is_paid_campaign') != '')? $request->input('is_paid_campaign') : 0;
                $data['is_hidden_campaign']=!empty($request->input('is_hidden_campaign')) && ($request->input('is_hidden_campaign') != '')? $request->input('is_hidden_campaign') : 0;
                $data['is_disclose']=!empty($request->input('is_disclose')) && ($request->input('is_disclose') != '')? $request->input('is_disclose') : 0;
                $data['is_kiosk']= !empty($request->input('is_kiosk')) && ($request->input('is_kiosk') != '')? $request->input('is_kiosk') : 0;
                $data['is_conditional_question']= !empty($request->input('is_conditional_question')) && ($request->input('is_conditional_question') != '')? $request->input('is_conditional_question') : 0;
                */

                $data['campaign_is_in_general'] = $request->input('campaign_is_in_general')?? 0;
                $data['is_paid_campaign'] = $request->input('is_paid_campaign')?? 0;
                $data['is_hidden_campaign'] = $request->input('is_hidden_campaign')?? 0;
                $data['is_disclose'] = $request->input('is_disclose')?? 0;
                $data['is_conditional_question'] = $request->input('is_conditional_question')?? 0;

                $data['target_user_type']=$request->input('target_user_type');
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

    /********************************************
    ## Delete
     *********************************************/
    public function Delete($id)
    {
        $delete =  \App\Campaign::where('id',$id)
            ->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,campaign_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,campaign_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }



    /********************************************
    ##  Create From Demo
     *********************************************/
    public function CreateFromDemo()
    {
        $category_id= isset($_GET['category'])? $_GET['category'] : '';
        $data['category_info'] = \App\TemplateCategory::where('template_category_status','1')->where('id',$category_id)->first();
        $data['all_requester'] = \App\Requester::where('requester_status','1')->orderby('id','desc')->get();
        $data['all_category'] = \App\Category::where('category_status','1')->orderby('id','desc')->get();
        $data['all_demo_question'] =\DB::table('demo_question_tbl')->where('question_category', $category_id)->orderBy('demo_question_tbl.id','ASC')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.campaign.create-with-question',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function StoreForDemo(Request $request)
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
            'all_question_id' => 'required',
        ]);


        if($v->passes()){
            
            try{

                $success = \DB::transaction(function () use($request) {

                    $campaign_image="";
                    $image_type="campaign";
                    $now = date('Y-m-d H:i:s');

                    $campaign_name=$request->input('campaign_name');
                    $all_question_id=$request->input('all_question_id');


                    $question_title=$request->input('question_title');
                    $question_option_1=$request->input('question_option_1');
                    $question_option_2=$request->input('question_option_2');
                    $question_option_3=$request->input('question_option_3');
                    $question_option_4=$request->input('question_option_4');
                    $question_option_5=$request->input('question_option_5');
                    $question_option_6=$request->input('question_option_6');
                    $question_option_7=$request->input('question_option_7');
                    $question_option_8=$request->input('question_option_8');
                    $question_option_9=$request->input('question_option_9');
                    $question_option_10=$request->input('question_option_10');
                    $question_option_11=$request->input('question_option_11');
                    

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
                    $data['campaign_is_in_general']=!empty($request->input('campaign_is_in_general')) && ($request->input('campaign_is_in_general') != '')? $request->input('campaign_is_in_general') : 0;
                    $data['is_paid_campaign']=!empty($request->input('is_paid_campaign')) && ($request->input('is_paid_campaign') != '')? $request->input('is_paid_campaign') : 0;
                    $data['is_hidden_campaign']= !empty($request->input('is_hidden_campaign')) && ($request->input('is_hidden_campaign') != '')? $request->input('is_hidden_campaign') : 0;
                    $data['is_conditional_question']= !empty($request->input('is_conditional_question')) && ($request->input('is_conditional_question') != '')? $request->input('is_conditional_question') : 0;
                    $data['is_disclose']=!empty($request->input('is_disclose')) && ($request->input('is_disclose') != '')? $request->input('is_disclose') : 0;
                    $data['is_kiosk']=!empty($request->input('is_kiosk')) && ($request->input('is_kiosk') != '')? $request->input('is_kiosk') : 0;
                    $data['target_user_type']=$request->input('target_user_type');
                    $data['campaign_published_status']= 0;
                    $data['campaign_status']= 0;
                    $data['campaign_image'] = $campaign_image;
                    $data['campaign_created_by'] = \Auth::user()->id;
                    $data['campaign_updated_by'] = \Auth::user()->id;
                    $data['created_at'] = $now;
                    $data['updated_at'] = $now;

                    $campaign_insert=\DB::table('campaign_tbl')->insertGetId($data);

                    if(!$campaign_insert){
                        $error=1;
                    }

                    #question insert

                    if (!empty($all_question_id)) {
                        foreach ($all_question_id as $key => $demo_question) {

                            $demo_question_info=\DB::table('demo_question_tbl')->where('id',$demo_question)->first();

                            if(!empty($demo_question_info)){

                                $question_data['question_campaign_name']=$campaign_name;
                                $question_data['question_campaign_id']=$campaign_insert;
                                $question_data['question_title']=$question_title[$demo_question];
                                $question_data['question_type']=$demo_question_info->question_type;
                                $question_data['question_position']=$key+1;
                                $question_data['question_option_1']=$question_option_1[$demo_question];
                                $question_data['question_option_2']=$question_option_2[$demo_question];
                                $question_data['question_option_3']=$question_option_3[$demo_question];
                                $question_data['question_option_4']=$question_option_4[$demo_question];
                                $question_data['question_option_5']=$question_option_5[$demo_question];
                                $question_data['question_option_6']=$question_option_6[$demo_question];
                                $question_data['question_option_7']=$question_option_7[$demo_question];
                                $question_data['question_option_8']=$question_option_8[$demo_question];
                                $question_data['question_option_9']=$question_option_9[$demo_question];
                                $question_data['question_option_10']=$question_option_10[$demo_question];
                                $question_data['question_option_11']=$question_option_11[$demo_question];
                                $question_data['question_points']=0;
                                $question_data['question_description']=$demo_question_info->question_description;
                                // $question_data['question_special']=1;
                                // $question_data['question_answer_editable']=1;
                                $question_data['question_image']=$demo_question_info->question_image;
                                $question_data['question_published_status']=0;
                                $question_data['question_status']=1;
                                $question_data['question_created_by'] = \Auth::user()->id;
                                $question_data['question_updated_by'] = \Auth::user()->id;
                                $question_data['created_at'] = $now;
                                $question_data['updated_at'] = $now;

                                $question_insert=\DB::table('question_tbl')->insert($question_data);

                                if(!$question_insert){
                                    $error=1;
                                }

                            }

                        }
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('insert,campaign_tbl',json_encode($data));
                        \App\System::EventLogWrite('insert,question_tbl',json_encode($all_question_id));

                        \DB::commit();

                    }else{
                        \DB::rollback();

                        throw new Exception("Error Processing Request", 1);
                    }

                });

                return redirect()->back()->with('message','Campaign Created Successfully');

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
    ## Show the list of all Content
     *********************************************/
    public function getAllReport()
    {

        $all_content= \App\Report::orderBy('id','DESC')->paginate(20);
        $all_content->setPath(url('/all/report/list'));
        $pagination = $all_content->render();
        $data['perPage'] = $all_content->perPage();
        $data['pagination'] = $pagination;
        $data['all_content'] = $all_content;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.campaign.report-list',$data);
    }


}
