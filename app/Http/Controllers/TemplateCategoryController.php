<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use File;

class TemplateCategoryController extends Controller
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
        if(isset($_GET['template_category_status'])){
            $all_content =  \App\TemplateCategory::where(function($query){
                if(isset($_GET['template_category_status'])){
                    $query->where(function ($q){
                        $q->where('template_category_status', $_GET['template_category_status']);
                    });
                }
            })
                ->orderBy('id','DESC')
                ->paginate(20);

            $template_category_status = isset($_GET['template_category_status'])? $_GET['template_category_status']:0;

            $all_content->setPath(url('/category/list'));
            $pagination = $all_content->appends(['template_category_status' => $template_category_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \App\TemplateCategory::orderBy('id','DESC')->paginate(20);
            $all_content->setPath(url('/category/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] = \App\TemplateCategory::orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.template.index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.template.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'template_category_name' => 'required',
        ]);

        if($v->passes()){

            try{
        		$now=date('Y-m-d H:i:s');
                $template_category_name=$request->input('template_category_name');
                $slug=explode(' ', strtolower($request->input('template_category_name')));
                $template_category_name_slug=implode('-', $slug);
                $data['template_category_name_slug']=$template_category_name_slug;
                $data['template_category_name']=$request->input('template_category_name');
                $data['template_category_status']=1;
                $data['template_created_by']=\Auth::user()->id;
                $data['template_updated_by']=\Auth::user()->id;
                $data['created_at']=$now;
                $data['updated_at']=$now;

                $category_insert = \App\TemplateCategory::firstOrCreate(
                    [
                        'template_category_name' => $data['template_category_name'],
                    ],
                    $data
                );

                if($category_insert->wasRecentlyCreated){

                    \App\System::EventLogWrite('insert,template_category_tbl',json_encode($data));
                    return redirect()->back()->with('message','Template Created Successfully');

                }else return redirect()->back()->with('errormessage','Template already created.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in template Upload');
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
        //check if this category has any content published or not
        $content_exists =\App\TemplateCategory::where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['template_category_status']=1;
            } else{
                $data['template_category_status']=0;
            }
            $update=\DB::table('template_category_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,template_category_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,template_category_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this category. Please upload and publish any content to publish this content.';
        }

    }


    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['edit'] = \App\TemplateCategory::where('id', $id)->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.template.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'template_category_name' => 'required',
        ]);

        if($v->passes()){

            try{
        		$now=date('Y-m-d H:i:s');
                $current_data= \App\TemplateCategory::where('id', $id)->first();

                if(!empty($current_data)){

	                $template_category_name=$request->input('template_category_name');
	                $slug=explode(' ', strtolower($request->input('template_category_name')));
	                $template_category_name_slug=implode('-', $slug);
	                
	                $data['template_category_name']=$request->input('template_category_name');
	                $data['template_category_name_slug']=$template_category_name_slug;
	                $data['template_updated_by']=\Auth::user()->id;
                	$data['updated_at']=$now;

	                $update=\App\TemplateCategory::where('id', $id)->update($data);

	                \App\System::EventLogWrite('update,template_category_tbl',json_encode($data));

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
        $delete = \App\TemplateCategory::where('id',$id)->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,template_category_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,template_category_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }
}
