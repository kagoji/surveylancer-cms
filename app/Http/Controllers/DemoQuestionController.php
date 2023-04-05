<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use File;

class DemoQuestionController extends Controller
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
        if(isset($_GET['question_status'])){
            $all_content =  \DB::table('demo_question_tbl')->where(function($query){
                
                if(isset($_GET['question_status']) && ($_GET['question_status'] != 111)){
                    $query->where(function ($q){
                        $q->where('question_status', $_GET['question_status']);
                    });
                }

                if(isset($_GET['question_category']) && ($_GET['question_category'] != 0)){
                    $query->where(function ($q){
                        $q->where('question_category', $_GET['question_category']);
                    });
                }
            })
            	->join('category_tbl', 'category_tbl.id', '=', 'demo_question_tbl.question_category')
                ->orderBy('demo_question_tbl.id','DESC')
            	->select('demo_question_tbl.*','category_tbl.category_name')
                ->paginate(20);

            $question_status = isset($_GET['question_status'])? $_GET['question_status']:0;
            $question_category = isset($_GET['question_category'])? $_GET['question_category']:'';

            $all_content->setPath(url('/demo/question/list'));
            $pagination = $all_content->appends(['question_status' => $question_status, 'question_category' => $question_category ])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content=\DB::table('demo_question_tbl')
            	->join('category_tbl', 'category_tbl.id', '=', 'demo_question_tbl.question_category')
            	->orderBy('demo_question_tbl.id','DESC')
            	->select('demo_question_tbl.*','category_tbl.category_name')
            	->paginate(20);
            $all_content->setPath(url('/demo/question/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }


//                echo '<pre>';
//        print_r($data);exit;

        $data['category_info'] = \App\Category::getAllActiveContent();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.demo-question.index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
//        $data['category_info'] = \App\Category::getAllActiveContent();
        $data['category_info'] = \App\Category::getAllActiveContent();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.demo-question.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {

        $v = \Validator::make($request->all(), [
            'question_title' => 'required',
            'question_type' => 'required',
            'question_category' => 'required',
            'question_option_1' => 'required',
            'question_option_2' => 'required',
            'question_description' => 'max:190',
        ]);


        if($v->passes()){

            try{

            	$now = date('Y-m-d H:i:s');
                $question_category=$request->input('question_category');

                $category_info = \DB::table('category_tbl')->where('id',$question_category)->first();
                if(!empty($category_info)){
                    $question_category_name=$category_info->category_name;
                }else{
                    return redirect()->back()->with('errormessage','Invalid Category');
                }

                $question_title=$request->input('question_title');
                $slug=explode(' ', strtolower($request->input('question_title')));
                $question_title_slug=implode('-', $slug);

                if(!empty($request->file('question_image'))){

                    $image_wide = $request->file('question_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_image=\App\Admin::QuestionImageUpload($img_location_wide,$img_ext_wide,$question_title_slug);

                }else{
                    $question_image='';
                }

                if(!empty($request->input('question_option_1')) && !empty($request->file('question_option_1_image'))){

                    $image_wide = $request->file('question_option_1_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_1_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_1_image='';
                }

                if(!empty($request->input('question_option_2')) && !empty($request->file('question_option_2_image'))){

                    $image_wide = $request->file('question_option_2_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_2_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_2_image='';
                }

                if(!empty($request->input('question_option_3')) && !empty($request->file('question_option_3_image'))){

                    $image_wide = $request->file('question_option_3_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_3_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_3_image='';
                }

                if(!empty($request->input('question_option_4')) && !empty($request->file('question_option_4_image'))){

                    $image_wide = $request->file('question_option_4_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_4_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_4_image='';
                }

                if(!empty($request->input('question_option_5')) && !empty($request->file('question_option_5_image'))){

                    $image_wide = $request->file('question_option_5_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_5_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_5_image='';
                }

                $data['question_category']=$request->input('question_category');
                $data['question_category_name']=$question_category_name;
                $data['question_title']=$request->input('question_title');
                $data['question_type']=$request->input('question_type');
                $data['answer_type']=$request->input('answer_type');
                $data['question_option_1']=$request->input('question_option_1');
                $data['question_option_2']=$request->input('question_option_2');
                $data['question_option_3']=$request->input('question_option_3');
                $data['question_option_4']=$request->input('question_option_4');
                $data['question_option_5']=$request->input('question_option_5');
                $data['question_option_6']=$request->input('question_option_6');
                $data['question_option_7']=$request->input('question_option_7');
                $data['question_option_8']=$request->input('question_option_8');
                $data['question_option_9']=$request->input('question_option_9');
                $data['question_option_10']=$request->input('question_option_10');
                $data['question_option_11']=$request->input('question_option_11');
                $data['question_description']=$request->input('question_description');
                $data['question_image']=$question_image;
                $data['question_option_1_image']=$question_option_1_image;
                $data['question_option_2_image']=$question_option_2_image;
                $data['question_option_3_image']=$question_option_3_image;
                $data['question_option_4_image']=$question_option_4_image;
                $data['question_option_5_image']=$question_option_5_image;
                $data['question_status']=1;
                $data['created_by'] = \Auth::user()->id;
                $data['updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                $question_insert=\DB::table('demo_question_tbl')->insert($data);

                if($question_insert){

                    \App\System::EventLogWrite('insert,demo_question_tbl',json_encode($data));
                    return redirect()->back()->with('message','Question Created Successfully');

                }else return redirect()->back()->with('errormessage','Question already created.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in questions Upload');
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
        //check if this questions has any content published or not
        $content_exists =\DB::table('demo_question_tbl')->where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['question_status']=1;
            } else{
                $data['question_status']=0;
            }
            $update=\DB::table('demo_question_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,question_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,question_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this questions. Please upload and publish any content to publish this content.';
        }

    }


    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id)
    {
        $data['edit'] = \DB::table('demo_question_tbl')->where('id', $id)->first();
        $data['category_info'] = \App\Category::getAllActiveContent();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;


        return view('pages.demo-question.edit',$data);
    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
//        echo '<pre>';
//        print_r($request->all());exit;
        $v = \Validator::make($request->all(), [
            'question_title' => 'required',
            'question_type' => 'required',
            'question_category' => 'required',
            'question_option_1' => 'required',
            'question_option_2' => 'required',
            'question_description' => 'max:190',
        ]);

        if($v->passes()){

            try{

            	$now = date('Y-m-d H:i:s');

                $question_category=$request->input('question_category');

                $category_info = \DB::table('category_tbl')->where('id',$question_category)->first();
                if(!empty($category_info)){
                    $question_category_name=$category_info->category_name;
                }else{
                    return redirect()->back()->with('errormessage','Invalid Category');
                }

                $question_title=$request->input('question_title');
                $slug=explode(' ', strtolower($request->input('question_title')));
                $question_title_slug=implode('-', $slug);

                $question_data= \DB::table('demo_question_tbl')->where('id', $id)->first();

                if(!empty($request->file('question_image'))){

                    $image_wide = $request->file('question_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_image=\App\Admin::QuestionImageUpload($img_location_wide,$img_ext_wide,$question_title_slug);
						if(File::exists($question_data->question_image))
                        {
                            unlink($question_data->question_image);
                        }
                }else{
                    $question_image=$question_data->question_image;
                }

                if(!empty($request->input('question_option_1')) && !empty($request->file('question_option_1_image'))){

                    $image_wide = $request->file('question_option_1_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_1_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_1_image)){
                        unlink($question_data->question_option_1_image);
                    }
                }
                else{
                    $question_option_1_image=$question_data->question_option_1_image;
                }

                if(!empty($request->input('question_option_2')) && !empty($request->file('question_option_2_image'))){

                    $image_wide = $request->file('question_option_2_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_2_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_2_image)){
                        unlink($question_data->question_option_2_image);
                    }
                }
                else{
                    $question_option_2_image=$question_data->question_option_2_image;
                }

                if(!empty($request->input('question_option_3')) && !empty($request->file('question_option_3_image'))){

                    $image_wide = $request->file('question_option_3_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_3_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_3_image)){
                        unlink($question_data->question_option_3_image);
                    }
                }
                else{
                    $question_option_3_image=$question_data->question_option_3_image;
                }

                if(!empty($request->input('question_option_4')) && !empty($request->file('question_option_4_image'))){

                    $image_wide = $request->file('question_option_4_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_4_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_4_image)){
                        unlink($question_data->question_option_4_image);
                    }
                }
                else{
                    $question_option_4_image=$question_data->question_option_4_image;
                }

                if(!empty($request->input('question_option_5')) && !empty($request->file('question_option_5_image'))){

                    $image_wide = $request->file('question_option_5_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_5_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_5_image)){
                        unlink($question_data->question_option_5_image);
                    }
                }
                else{
                    $question_option_5_image=$question_data->question_option_5_image;
                }

                $data['question_category']=$request->input('question_category');
                $data['question_category_name']=$question_category_name;
                $data['question_title']=$request->input('question_title');
                $data['question_type']=$request->input('question_type');
                $data['answer_type']=$request->input('answer_type');
                $data['question_option_1']=$request->input('question_option_1');
                $data['question_option_2']=$request->input('question_option_2');
                $data['question_option_3']=$request->input('question_option_3');
                $data['question_option_4']=$request->input('question_option_4');
                $data['question_option_5']=$request->input('question_option_5');
                $data['question_option_6']=$request->input('question_option_6');
                $data['question_option_7']=$request->input('question_option_7');
                $data['question_option_8']=$request->input('question_option_8');
                $data['question_option_9']=$request->input('question_option_9');
                $data['question_option_10']=$request->input('question_option_10');
                $data['question_option_11']=$request->input('question_option_11');
                $data['question_option_1_image']=$question_option_1_image;
                $data['question_option_2_image']=$question_option_2_image;
                $data['question_option_3_image']=$question_option_3_image;
                $data['question_option_4_image']=$question_option_4_image;
                $data['question_option_5_image']=$question_option_5_image;
                $data['question_description']=$request->input('question_description');
                $data['question_image']=$question_image;
                $data['updated_by'] = \Auth::user()->id;
                $data['updated_at'] = $now;

                $update=\DB::table('demo_question_tbl')->where('id', $id)->update($data);

                \App\System::EventLogWrite('update,demo_question_tbl',json_encode($data));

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

        $select_question_info =  \DB::table('demo_question_tbl')->first();

        if(!empty($select_question_info)){

            $delete = \DB::table('demo_question_tbl')
                ->where('id',$id)
                ->delete();
            if($delete) {
                \App\System::EventLogWrite('delete,demo_question_tbl|Content deleted successfully.',$id);
                echo 'Content deleted successfully.';
            } else {
                \App\System::EventLogWrite('delete,demo_question_tbl|Content did not delete.',$id);
                echo 'Content did not delete successfully.';
            }

        }else{

            echo 'You do not have permission';

        }

    }


    /********************************************
    ## Change description status for individual.
     *********************************************/
    public function ChangeDescriptionStatus($id, $status)
    {
        //check if this questions has any content published or not
        $content_exists =\DB::table('demo_question_tbl')->where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['description_status']=1;
            } else{
                $data['description_status']=0;
            }
            $update=\DB::table('demo_question_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Description status updated successfully.';
                \App\System::EventLogWrite('update,description_status|Status updated successfully.',$id);
            } else {
                echo 'Description status did not update.';
                \App\System::EventLogWrite('update,description_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this questions. Please upload and publish any content to publish this content.';
        }

    }


}
