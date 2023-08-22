<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Slider;
use DB;
use File;

class SliderController extends Controller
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
        if(isset($_GET['slider_status'])){
            $all_content =  DB::table('slider_tbl')->where(function($query){
                if(isset($_GET['slider_status'])){
                    $query->where(function ($q){
                        $q->where('slider_status', $_GET['slider_status']);
                    });
                }
            })
                ->leftjoin('category_tbl', 'slider_tbl.slider_category', '=', 'category_tbl.id')
//                ->with('category')
                ->orderBy('slider_tbl.id','DESC')
                ->paginate(20);

            $slider_status = isset($_GET['slider_status'])? $_GET['slider_status']:0;

            $all_content->setPath(url('/slider/list'));
            $pagination = $all_content->appends(['slider_status' => $slider_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= DB::table('slider_tbl')->select('slider_tbl.*','category_tbl.category_name')->leftjoin('category_tbl', 'slider_tbl.slider_category', '=', 'category_tbl.id')->orderBy('slider_tbl.id','DESC')->paginate(20);
            $all_content->setPath(url('/slider/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

//        echo '<pre>';
//        print_r($all_content);exit;

        $data['all_data'] =  \App\Slider::orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.slider.list',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['all_campaign'] = \DB::table('category_tbl')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.slider.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'slider_title' => 'required',
            'slider_category' => 'required',
            // 'slider_url' => 'required',
//            'slider_web_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=1520,height=500|max:2048',
//            'slider_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=325,height=183|max:2048',
            'slider_web_image' => 'required|dimensions:width=1520,height=500|max:2048',
            'slider_image' => 'required|dimensions:width=325,height=183|max:2048',
        ]);




        if($v->passes()){
            

            try{

                $now = date('Y-m-d H:i:s');
                $slider_title=$request->input('slider_title');
                $slug=explode(' ', strtolower($request->input('slider_title')));
                $slider_name_slug=implode('-', $slug);
                $slider_web_image = "";
                $slider_image = "";
                if($request->file('slider_image')!=null){
                    #ImageUpload
                    $image_wide = $request->file('slider_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $slider_image=\App\Admin::sliderImageUpload($img_location_wide,$img_ext_wide,$slider_name_slug);
                }

                if($request->file('slider_web_image')!=null){
                    #ImageUpload
                    $image_wide = $request->file('slider_web_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $slider_web_image=\App\Admin::sliderWebImageUpload($img_location_wide,$img_ext_wide,$slider_name_slug);
                }

                $data['slider_title']=$request->input('slider_title');
                $data['slider_category']=$request->input('slider_category');
                $data['slider_url']=$request->input('slider_url');
                $data['slider_image']=$slider_image;
                $data['slider_web_image']=$slider_web_image;
                $data['slider_status']= 0;
                $data['slider_created_by'] = \Auth::user()->id;
                $data['slider_updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                $insert=\DB::table('slider_tbl')->insert($data);

                if($insert){

                    \App\System::EventLogWrite('insert,slider_tbl',json_encode($data));
                    return redirect()->back()->with('message','Slider Created Successfully');

                }else return redirect()->back()->with('errormessage','Slider already created.');

            }catch (\Exception $e){
        $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
        \App\System::ErrorLogWrite($message);
        return redirect()->back()->with('errormessage','Something wrong happend in Slider Upload');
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
            //check if this Slider has any content published or not
            $content_exists = \App\Slider::where('id',$id)->first();
            if($content_exists)
            {

                $success = \DB::transaction(function () use($content_exists, $id, $status) {

                    $now = date('Y-m-d H:i:s');

                    if($status=='1'){
                        $data['slider_status']=1;
                    } else{
                        $data['slider_status']=0;
                    }

                    $update=\App\Slider::where('id',$id)->update($data);

                    if(!$update){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('update,slider_tbl',json_encode($data));
                        \DB::commit();

                    }else{
                        \DB::rollback();

                        throw new Exception("Error Processing Request", 1);
                    }


                });

                echo 'Status updated successfully.';

            } else{
                echo 'There is no published content for this Slider. Please upload and publish any content to publish this content.';
            }


        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            echo 'Something wrong happend in Slider Upload';
        }


    }

    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['edit'] = \App\Slider::where('id', $id)->first();
        $data['all_campaign'] = \DB::table('category_tbl')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.slider.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'slider_title' => 'required',
            'slider_category' => 'required',
            // 'slider_url' => 'required',
//            'slider_image' => 'image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=325,height=183|max:2048',
//            'slider_web_image' => 'image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=1520,height=500|max:2048',
            'slider_web_image' => 'required|dimensions:width=1520,height=500|max:2048',
            'slider_image' => 'required|dimensions:width=325,height=183|max:2048',
        ]);

        try{

            if($v->passes()){

                $now = date('Y-m-d H:i:s');
                $slider_data=  \App\Slider::where('id', $id)->first();

                $slider_title=$request->input('slider_title');
                $slug=explode(' ', strtolower($request->input('slider_title')));
                $slider_name_slug=implode('-', $slug);

                if($request->file('slider_image')!=null){
                    #ImageUpload
                    $image_wide = $request->file('slider_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $slider_image=\App\Admin::sliderImageUpload($img_location_wide,$img_ext_wide,$slider_name_slug);

                    if(File::exists($slider_data->slider_image))
                    {
                        unlink($slider_data->slider_image);
                    }
                } else{
                    $slider_image = $slider_data->slider_image;
                }


                if($request->file('slider_web_image')!=null){
                    #ImageUpload
                    $image_wide = $request->file('slider_web_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $slider_web_image=\App\Admin::sliderWebImageUpload($img_location_wide,$img_ext_wide,$slider_name_slug);

                    if(File::exists($slider_data->slider_web_image))
                    {
                        unlink($slider_data->slider_web_image);
                    }
                } else{
                    $slider_web_image = $slider_data->slider_web_image;
                }

                $data['slider_title']=$request->input('slider_title');
                $data['slider_url']=$request->input('slider_url');
                $data['slider_category']=$request->input('slider_category');
                $data['slider_image']=$slider_image;
                $data['slider_web_image']=$slider_web_image;
                $data['slider_updated_by'] = \Auth::user()->id;
                $data['updated_at'] = $now;

                $update= \App\Slider::where('id', $id)->update($data);

                \App\System::EventLogWrite('update,slider_tbl',json_encode($data));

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
        $delete =  \App\Slider::where('id',$id)
            ->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,slider_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,slider_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }
}
