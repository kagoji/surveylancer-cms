<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Campaign;
use App\Gift;
use Exception;
use File;
use Db;

class GiftController extends Controller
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
        if(isset($_GET['gift_status'])){
            $all_content =  \App\Gift::where(function($query){
                if(isset($_GET['gift_status'])){
                    $query->where(function ($q){
                        $q->where('gift_status', $_GET['gift_status']);
                    });
                }
            })
                ->orderBy('id','DESC')
                ->paginate(20);

            $gift_status = isset($_GET['gift_status'])? $_GET['gift_status']:0;

            $all_content->setPath(url('/gift/list'));
            $pagination = $all_content->appends(['gift_status' => $gift_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \App\Gift::orderBy('id','DESC')->paginate(20);
            $all_content->setPath(url('/gift/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] = \App\Gift::orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.gift.index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['campaign_info']=\App\Campaign::getAllPaidCampaign();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.gift.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'gift_name' => 'required',
            'gift_points' => 'required|numeric',
            // 'gift_amount' => 'numeric',
            // 'gift_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=480,height=270|max:1024',
        ]);

        if($v->passes()){

            try{


                $gift_name=$request->input('gift_name');
                $slug=explode(' ', strtolower($request->input('gift_name')));
                $gift_name_slug=implode('-', $slug);

                $gift_image="";
                $image_type="gift";

                if($request->file('gift_image')!=null){
                    #ImageUpload
                    $image_wide = $request->file('gift_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $gift_image=\App\Admin::CategoryImageUpload($img_location_wide,$img_ext_wide,$image_type,$gift_name);

                }

                $data['gift_name']=$gift_name;
                $data['gift_name_slug']=$gift_name_slug;
                $data['gift_image']=$gift_image;
                $data['gift_points']=$request->input('gift_points');
                $data['gift_get']=$request->input('gift_get');
                $data['gift_amount']=$request->input('gift_amount');
                $data['gift_campaign_id']=$request->input('gift_campaign_id');
                $data['is_virtual']=$request->input('is_virtual');
                $data['gift_details']=$request->input('gift_details');
                $data['gift_status']=0;
                $data['gift_created_by']=\Auth::user()->id;
                $data['gift_updated_by']=\Auth::user()->id;
               

                $gift_insert = \App\Gift::firstOrCreate(
                    [
                        'gift_name' => $data['gift_name'],
                    ],
                    $data
                );

                if($gift_insert->wasRecentlyCreated){

                    \App\System::EventLogWrite('insert,gift_tbl',json_encode($data));
                    return redirect()->back()->with('message','Gift Created Successfully');

                }else return redirect()->back()->with('errormessage','Gift already created.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in gift Upload');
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
        //check if this gift has any content published or not
        $content_exists =\App\Gift::where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['gift_status']=1;
            } else{
                $data['gift_status']=0;
            }
            $update=\DB::table('gift_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,gift_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,gift_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content. Please upload and publish any content to publish this content.';
        }

    }


    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['campaign_info']=\App\Campaign::getAllPaidCampaign();
        $data['edit'] = \App\Gift::where('id', $id)->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.gift.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'gift_name' => 'required',
            'gift_points' => 'required|numeric',
            // 'gift_amount' => 'numeric',
            // 'gift_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=480,height=270|max:1024',

        ]);

        if($v->passes()){

            try{

                $current_data= \App\Gift::where('id', $id)->first();

                if(!empty($current_data)){

	                $gift_name=$request->input('gift_name');
	                $slug=explode(' ', strtolower($request->input('gift_name')));
	                $gift_name_slug=implode('-', $slug);

                    $gift_image="";
                    $image_type="gift";

                    if($request->file('gift_image')!=null){
                        #PosterImageLong
                        $image_wide = $request->file('gift_image');
                        $img_location_wide=$image_wide->getRealPath();
                        $img_ext_wide=$image_wide->getClientOriginalExtension();
                        $gift_image=\App\Admin::CategoryImageUpload($img_location_wide,$img_ext_wide,$image_type,$gift_name);
                        if(File::exists($current_data->gift_image))
                        {
                            unlink($current_data->gift_image);
                        }
                    } else{
                        $gift_image = $current_data->gift_image;
                    }

	                
	                $data['gift_image']=$gift_image;
	                $data['gift_name']=$request->input('gift_name');
	                $data['gift_name_slug']=$gift_name_slug;
		            $data['gift_points']=$request->input('gift_points');
                    $data['gift_get']=$request->input('gift_get');
	                $data['gift_amount']=$request->input('gift_amount');
                    $data['gift_campaign_id']=$request->input('gift_campaign_id');
                    $data['is_virtual']=$request->input('is_virtual');
	                $data['gift_details']=$request->input('gift_details');
	                $data['gift_updated_by']=\Auth::user()->id;


	                $update=\App\Gift::where('id', $id)->update($data);

	                \App\System::EventLogWrite('update,gift_tbl',json_encode($data));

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
        $delete = \App\Gift::where('id',$id)->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,gift_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,gift_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }


}
