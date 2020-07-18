<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\News;
use DB;
use File;

class NewsController extends Controller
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
        if(isset($_GET['news_status'])){
            $all_content =  \App\News::where(function($query){
                if(isset($_GET['news_status'])){
                    $query->where(function ($q){
                        $q->where('news_status', $_GET['news_status']);
                    });
                }
            })
                ->orderBy('id','DESC')
                ->paginate(20);

            $news_status = isset($_GET['news_status'])? $_GET['news_status']:0;

            $all_content->setPath(url('/news/list'));
            $pagination = $all_content->appends(['news_status' => $news_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \App\News::orderBy('id','DESC')->paginate(20);
            $all_content->setPath(url('/news/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] =  \App\News::orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.news.list',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.news.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'news_title' => 'required',
            'news_details' => 'required',
            // 'author' => 'required',
            // 'news_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=480,height=270|max:1024',
            'news_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ]);

        if($v->passes()){

            try{

	            $now = date('Y-m-d H:i:s');
	            $news_image="";
	            $news_type="general";
	            $news_date=date('Y-m-d');

                $slug=explode(' ', strtolower($request->input('news_title')));
                $news_title_slug=implode('-', $slug);

                if($request->file('news_image')!=null){
                    #ImageUpload
                    $image_wide = $request->file('news_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $news_image=\App\Admin::newsImageUpload($img_location_wide,$img_ext_wide,$news_title_slug);
                }

                $news_special=$request->input('news_special');

                $data['news_title']=$request->input('news_title');
                $data['author']=$request->input('author');
                $data['news_details']=$request->input('news_details');
                $data['news_special']= !empty($news_special)? $news_special : '0';
                $data['news_type']=$news_type;
                $data['news_date']=$news_date;
                $data['news_image']=$news_image;
                $data['news_web_image']=$news_image;
                $data['news_status']= 0;
                $data['news_created_by'] = \Auth::user()->id;
                $data['news_updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                // $insert=\DB::table('news_tbl')->insert($data);

                $news_insert = \App\News::firstOrCreate(
                    [
                        'news_title' => $data['news_title'],
                    ],
                    $data
                );

                if($news_insert->wasRecentlyCreated){

                    \App\System::EventLogWrite('insert,news_tbl',json_encode($data));
                    return redirect()->back()->with('message','News Created Successfully');

                }else return redirect()->back()->with('errormessage','News already created.');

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

            //check if this news has any content published or not
            $content_exists = \App\News::where('id',$id)->first();
            if($content_exists)
            {

                $success = \DB::transaction(function () use($content_exists, $id, $status) {

                    $now = date('Y-m-d H:i:s');

                    if($status=='1'){
                        $data['news_status']=1;
                    } else{
                        $data['news_status']=0;
                    }

                    $update=\App\News::where('id',$id)->update($data);

                    if(!$update){
                        $error=1;
                    }

                    if(!isset($error)){
                        \App\System::EventLogWrite('update,news_tbl',json_encode($data));
                        \DB::commit();

                    }else{
                        \DB::rollback();

                        throw new Exception("Error Processing Request", 1);
                    }



                });

                echo 'Status updated successfully.';

            } else{
                echo 'There is no published content for this news. Please upload and publish any content to publish this content.';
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
        $data['edit'] = \App\News::where('id', $id)->first();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.news.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'news_title' => 'required',
            'news_details' => 'required',
            // 'author' => 'required',
            // 'news_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|dimensions:width=480,height=270|max:1024',
        ]);

        try{

            if($v->passes()){

                $news_data=  \App\News::where('id', $id)->first();
	            $now = date('Y-m-d H:i:s');
	            $news_image="";
	            $news_type="general";
	            $news_date=date('Y-m-d');

                $slug=explode(' ', strtolower($request->input('news_title')));
                $news_title_slug=implode('-', $slug);

                if($request->file('news_image')!=null){
                    #ImageUpload
                    $image_wide = $request->file('news_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $news_image=\App\Admin::newsImageUpload($img_location_wide,$img_ext_wide,$news_title_slug);

                    if(File::exists($news_data->news_image))
                    {
                        unlink($news_data->news_image);
                    }
                } else{
                    $news_image = $news_data->news_image;
                }
                
                $news_special = $request->input('news_special');
                $data['news_title']=$request->input('news_title');
                $data['author']=$request->input('author');
                $data['news_details']=$request->input('news_details');
                $data['news_special']= !empty($news_special)? $news_special : '0';
                $data['news_type']=$news_type;
                $data['news_date']=$news_date;
                $data['news_image']=$news_image;
                $data['news_web_image']=$news_image;
                $data['news_updated_by'] = \Auth::user()->id;
                $data['updated_at'] = $now;

                $update= \App\News::where('id', $id)->update($data);

                \App\System::EventLogWrite('update,news_tbl',json_encode($data));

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
        $delete =  \App\News::where('id',$id)
            ->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,news_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,news_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }

}
