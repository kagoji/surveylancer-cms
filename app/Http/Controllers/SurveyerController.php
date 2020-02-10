<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Common;
use App\Surveyer;

class SurveyerController extends Controller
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
        if(isset($_GET['surveyer_status'])){
            $all_content =  \App\Surveyer::where(function($query){
                if(isset($_GET['surveyer_status']) && ($_GET['surveyer_status'] != '5')){
                    $query->where(function ($q){
                        $q->where('surveyer_status', $_GET['surveyer_status']);
                    });
                }
                if(isset($_GET['surveyer_district']) && ($_GET['surveyer_district'] != '0')){
                    $query->where(function ($q){
                        $q->where('surveyer_district', $_GET['surveyer_district']);
                    });  
                }
            })
                ->orderBy('id','DESC')
                ->paginate(20);

            $surveyer_status = isset($_GET['surveyer_status'])? $_GET['surveyer_status']:0;
            $surveyer_district = isset($_GET['surveyer_district'])? $_GET['surveyer_district']:0;

            $all_content->setPath(url('/surveyer/list'));
            $pagination = $all_content->appends(['surveyer_status' => $surveyer_status, 'surveyer_district' => $surveyer_district])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            
            $all_content=\App\Surveyer::orderBy('id','DESC')->paginate(20);
            $all_content->setPath(url('/surveyer/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] = \App\Surveyer::orderby('id','desc')->get();
        $data['all_district']=\App\Common::AllDistrict();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer.index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['all_district']=\App\Common::AllDistrict();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer.create',$data);
    }


    /********************************************
    ##  AjaxGetZone
     *********************************************/
    public function AjaxGetZone($district)
    {

        $data['zone_info'] =  \App\Zone::where('zone_district',$district)->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer.ajax-zone',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'surveyer_name' => 'required',
            'surveyer_email' => 'required|email',
            'surveyer_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
            'surveyer_join_date' => 'required',
            'surveyer_district' => 'required',
            'surveyer_post_code' => 'required',
            'surveyer_address' => 'required',
            'surveyer_nid' => 'required',
            'surveyer_zone' => 'required',
            // 'surveyer_profile_image' => 'required',
        ]);


        if($v->passes()){

            try{
                
                $success = \DB::transaction(function () use($request) {

            	    $surveyer_profile_image='';
            	    $image_type='surveyer';

                    $surveyer_name=$request->input('surveyer_name');
                    $slug=explode(' ', strtolower($request->input('surveyer_name')));
                    $surveyer_name_slug=implode('-', $slug);
                    $data['surveyer_name_slug']=$surveyer_name_slug;

                    if($request->file('surveyer_profile_image')!=null){
                        #Image
                        $image = $request->file('surveyer_profile_image');
                        $img_location=$image->getRealPath();
                        $img_ext=$image->getClientOriginalExtension();
                        $surveyer_profile_image=\App\Admin::CommonImageUpload($img_location,$img_ext,$image_type,$surveyer_name);
                    }

                    $data['surveyer_name']=$request->input('surveyer_name');
                    $data['surveyer_name_slug']=$surveyer_name_slug;
                    $data['surveyer_email']=$request->input('surveyer_email');
                    $data['surveyer_mobile']=$request->input('surveyer_mobile');
                    $data['surveyer_join_date']=$request->input('surveyer_join_date');
                    $data['surveyer_district']=$request->input('surveyer_district');
                    $data['surveyer_post_code']=$request->input('surveyer_post_code');
                    $data['surveyer_address']=$request->input('surveyer_address');
                    $data['surveyer_nid']=$request->input('surveyer_nid');
                    $data['surveyer_zone']=$request->input('surveyer_zone');
                    $data['surveyer_profile_image']=$surveyer_profile_image;
                    $data['surveyer_status']=0;
                    $data['surveyer_created_by']=\Auth::user()->id;
                    $data['surveyer_updated_by']=\Auth::user()->id;
                   

                    $surveyer_insert=\App\Surveyer::insertGetId($data);


                    /*$surveyer_insert = \App\Surveyer::firstOrCreate(
                        [
                            'surveyer_mobile' => $data['surveyer_mobile'],
                        ],
                        $data
                    );*/


                    $login_data['name']=ucwords($request->input('surveyer_name'));
                    $login_data['name_slug']=$surveyer_name_slug;
                    $login_data['user_type']='surveyer';
                    $login_data['user_role']='surveyer';
                    $login_data['email']=$request->input('surveyer_email');
                    $login_data['user_mobile']=$request->input('surveyer_mobile');
                    $login_data['user_profile_image']=$surveyer_profile_image;
                    $login_data['surveyer_id']=$surveyer_insert;
                    $login_data['login_status']='0';
                    $login_data['status']='active';
                    $login_data['password']=bcrypt($request->input('password'));
                    $login_data['plain_password']=$request->input('password');


                    $login_data_insert=\App\User::insertGetId($login_data);


                    if(!$surveyer_insert || !$login_data_insert ){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('insert,surveyer_tbl',json_encode($data));
                        \App\System::EventLogWrite('insert,users',json_encode($login_data));
                        \DB::commit();
                    }else{
                        \DB::rollback();
                        throw new Exception("Error Processing Request", 1);
                    }
                    
                });

                return redirect()->back()->with('message','Surveyer Created Successfully');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in surveyer Upload');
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
        //check if this surveyer has any content published or not
        $content_exists =\App\Surveyer::where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['surveyer_status']=1;
            } else{
                $data['surveyer_status']=0;
            }
            $update=\App\Surveyer::where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,surveyer_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,surveyer_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this surveyer. Please upload and publish any content to publish this content.';
        }

    }


    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['all_district']=\App\Common::AllDistrict();
        $data['all_zone']=\App\Zone::where('zone_status',1)->get();
        $data['edit'] = \App\Surveyer::where('id', $id)->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.surveyer.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'surveyer_name' => 'required',
            'surveyer_email' => 'required|email',
            'surveyer_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
            'surveyer_join_date' => 'required',
            'surveyer_district' => 'required',
            'surveyer_post_code' => 'required',
            'surveyer_address' => 'required',
            'surveyer_nid' => 'required',
            // 'surveyer_zone' => 'required',
            // 'surveyer_profile_image' => 'required',
        ]);

        if($v->passes()){

            try
            {

                $current_data= \App\Surveyer::where('id', $id)->first();

                if(!empty($current_data)){
	                
	        	    $surveyer_profile_image='';
	        	    $image_type='surveyer';

	                $surveyer_name=$request->input('surveyer_name');
	                $slug=explode(' ', strtolower($request->input('surveyer_name')));
	                $surveyer_name_slug=implode('-', $slug);
	                $data['surveyer_name_slug']=$surveyer_name_slug;

	                if($request->file('surveyer_profile_image')!=null){
	                    #PosterImageLong
	                    $image_wide = $request->file('surveyer_profile_image');
	                    $img_location_wide=$image_wide->getRealPath();
	                    $img_ext_wide=$image_wide->getClientOriginalExtension();
	                    $surveyer_profile_image=\App\Admin::CommonImageUpload($img_location_wide,$img_ext_wide,$image_type,$surveyer_name);
	                }else{
	                	$surveyer_profile_image=$current_data->surveyer_profile_image;
	                }

	                $data['surveyer_name']=$request->input('surveyer_name');
	                $data['surveyer_name_slug']=$surveyer_name_slug;
	                $data['surveyer_email']=$request->input('surveyer_email');
	                $data['surveyer_mobile']=$request->input('surveyer_mobile');
	                $data['surveyer_join_date']=$request->input('surveyer_join_date');
	                $data['surveyer_district']=$request->input('surveyer_district');
	                $data['surveyer_post_code']=$request->input('surveyer_post_code');
	                $data['surveyer_address']=$request->input('surveyer_address');
	                $data['surveyer_nid']=$request->input('surveyer_nid');
	                $data['surveyer_zone']=$request->input('surveyer_zone');
	                $data['surveyer_profile_image']=$surveyer_profile_image;
	                $data['surveyer_updated_by']=\Auth::user()->id;


	                $update=\App\Surveyer::where('id', $id)->update($data);

	                \App\System::EventLogWrite('update,surveyer_tbl',json_encode($data));

	                return redirect()->back()->with('message','Content Updated Successfully !!');
	                
	            }else return redirect()->back()->with('message','Content not found !!');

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
        $delete = \DB::table('surveyer_tbl')
            ->where('id',$id)
            ->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,surveyer_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,surveyer_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }


}
