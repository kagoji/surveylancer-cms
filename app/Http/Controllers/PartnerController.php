<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Partner;
use Exception;
use File;
use Db;

class PartnerController extends Controller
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
        if(isset($_GET['partner_status'])){
            $all_content =  \App\Partner::where(function($query){
                if(isset($_GET['partner_status'])){
                    $query->where(function ($q){
                        $q->where('partner_status', $_GET['partner_status']);
                    });
                }
            })
                ->orderBy('id','DESC')
                ->paginate(20);

            $partner_status = isset($_GET['partner_status'])? $_GET['partner_status']:0;

            $all_content->setPath(url('/partner/list'));
            $pagination = $all_content->appends(['partner_status' => $partner_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \App\Partner::orderBy('id','DESC')->paginate(20);
            $all_content->setPath(url('/partner/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] = \App\Partner::orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.partner.index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.partner.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'partner_name' => 'required',
            'partner_email' => 'required|unique:partner_tbl,partner_email',
            'partner_mobile' => 'required',
            // 'partner_logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=150,height=150|max:1024',
            'partner_mobile' => 'Required|regex:/^[^0-9]*(88)?0/|max:11',
            'password' => 'required',
            'repeat_password' => 'required|in_array:password',
        ]);

        if($v->passes()){

            try{
                
                $now = date('Y-m-d H:i:s');
                $partner_name=$request->input('partner_name');
                $slug=explode(' ', strtolower($request->input('partner_name')));
                $partner_name_slug=implode('-', $slug);

                $partner_image="";
                $image_type="partner";

                if($request->file('partner_logo')!=null){
                    #ImageUpload
                    $image_wide = $request->file('partner_logo');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $partner_image=\App\Admin::partnerImageUpload($img_location_wide,$img_ext_wide,$image_type,$partner_name);

                }

                $data['partner_name']=$partner_name;
                $data['owner_name']=$request->input('owner_name');
                $data['partner_mobile']=$request->input('partner_mobile');
                $data['partner_email']=$request->input('partner_email');
                $data['partner_tin']=$request->input('partner_tin');
                $data['partner_trade_lisence']=$request->input('partner_trade_lisence');
                $data['partner_logo']=$partner_image;
                $data['partner_status']=0;
                $data['partner_created_by']=\Auth::user()->id;
                $data['partner_updated_by']=\Auth::user()->id;

                $partner_insert=\App\Partner::insertGetId($data);

                $login_data['name']=ucwords($partner_name);
                $login_data['name_slug']=$partner_name_slug;
                $login_data['user_type']='partner';
                $login_data['user_role']='partner';
                $login_data['email']=$request->input('partner_email');
                $login_data['user_mobile']=$request->input('partner_mobile');
                $login_data['user_profile_image']=$partner_image;
                $login_data['partner_id']=$partner_insert;
                $login_data['login_status']='0';
                $login_data['status']='active';
                $login_data['password']=bcrypt($request->input('password'));
                $login_data['plain_password']=$request->input('password');
                $login_data['created_at']=$now;
                $login_data['updated_at']=$now;

                $login_data_insert=\App\User::insertGetId($login_data);

                if($partner_insert){

                    \App\System::EventLogWrite('insert,partner_tbl',json_encode($data));
                    \App\System::EventLogWrite('insert,users',json_encode($login_data));
                    return redirect()->back()->with('message','Partner Created Successfully');

                }else return redirect()->back()->with('errormessage','Partner already created.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in partner add');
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
        //check if this partner has any content published or not
        $content_exists =\App\Partner::where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['partner_status']=1;
            } else{
                $data['partner_status']=0;
            }
            $update=\DB::table('partner_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,partner_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,partner_status|Status did not updated.',$id);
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
        $data['edit'] = \App\Partner::where('id', $id)->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.partner.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'partner_name' => 'required',
            'partner_email' => 'required',
            'partner_mobile' => 'required',
            // 'partner_logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=150,height=150|max:1024',

        ]);

        if($v->passes()){

            try{

                $current_data= \App\Partner::where('id', $id)->first();

                if(!empty($current_data)){

	                $partner_name=$request->input('partner_name');
	                $slug=explode(' ', strtolower($request->input('partner_name')));
	                $partner_name_slug=implode('-', $slug);

                    $partner_image="";
                    $image_type="partner";

                    if($request->file('partner_logo')!=null){
                        #PosterImageLong
                        $image_wide = $request->file('partner_logo');
                        $img_location_wide=$image_wide->getRealPath();
                        $img_ext_wide=$image_wide->getClientOriginalExtension();
                        $partner_image=\App\Admin::partnerImageUpload($img_location_wide,$img_ext_wide,$image_type,$partner_name);
                        if(File::exists($current_data->partner_image))
                        {
                            unlink($current_data->partner_image);
                        }
                    } else{
                        $partner_image = $current_data->partner_image;
                    }

	                
	                $data['partner_logo']=$partner_image;
	                $data['partner_name']=$request->input('partner_name');
	                $data['owner_name']=$request->input('owner_name');
	                $data['partner_mobile']=$request->input('partner_mobile');
	                $data['partner_email']=$request->input('partner_email');
	                $data['partner_tin']=$request->input('partner_tin');
	                $data['partner_trade_lisence']=$request->input('partner_trade_lisence');
	                $data['partner_updated_by']=\Auth::user()->id;


	                $update=\App\Partner::where('id', $id)->update($data);

	                \App\System::EventLogWrite('update,partner_tbl',json_encode($data));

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
        $delete = \App\Partner::where('id',$id)->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,partner_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,partner_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }
}
