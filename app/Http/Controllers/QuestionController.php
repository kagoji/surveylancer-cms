<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use File;

class QuestionController extends Controller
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
            $all_content =  \DB::table('question_tbl')->where(function($query){
                
                if(isset($_GET['question_status'])){
                    $query->where(function ($q){
                        $q->where('question_tbl.question_status', $_GET['question_status']);
                    });
                }

                if(isset($_GET['question_campaign_id']) && ($_GET['question_campaign_id'] != 0)){
                    $query->where(function ($q){
                        $q->where('question_tbl.question_campaign_id', $_GET['question_campaign_id']);
                    });
                }
            })
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                ->select('question_tbl.*','campaign_tbl.campaign_name','campaign_tbl.campaign_title','campaign_tbl.campaign_start_date','campaign_tbl.campaign_end_date','campaign_tbl.is_conditional_question')
                ->orderBy('question_tbl.id','DESC')
                ->paginate(20);

            $question_status = isset($_GET['question_status'])? $_GET['question_status']:0;
            $question_name = isset($_GET['question_name'])? $_GET['question_name']:'';
            $question_campaign_id = isset($_GET['question_campaign_id'])? $_GET['question_campaign_id']:'';

            $all_content->setPath(url('/question/list'));
            $pagination = $all_content->appends(['question_status' => $question_status, 'question_campaign_id' => $question_campaign_id ])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content=\DB::table('question_tbl')
                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                        ->select('question_tbl.*','campaign_tbl.campaign_name','campaign_tbl.campaign_title','campaign_tbl.campaign_start_date','campaign_tbl.campaign_end_date','campaign_tbl.is_conditional_question')
                        ->orderBy('question_tbl.id','DESC')
                        ->paginate(20);
            $all_content->setPath(url('/question/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->get();
        $data['all_data'] = \DB::table('question_tbl')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question.index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['all_campaign'] = \DB::table('campaign_tbl')->whereNotIn('campaign_status', array('1','5'))->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
//        return 'ok';
        $v = \Validator::make($request->all(), [
            'question_title' => 'required',
            'question_type' => 'required',
            'question_answer_type' => 'required',
            'question_campaign_id' => 'required',
            'question_position' => 'required',
            /*'question_option_1' => 'required',
            'question_option_2' => 'required',
            'question_option_3' => 'required',*/
            'question_points' => 'required',
            'question_description' => 'max:190',
        ]);


        if($v->passes()){

            try{

                $now = date('Y-m-d H:i:s');
                $question_campaign_id=$request->input('question_campaign_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$question_campaign_id)->first();
                if(!empty($campaign_info)){
                    $question_campaign_name=$campaign_info->campaign_name;
                }else{
                    return redirect()->back()->with('errormessage','Invalid Campaign');
                }

                if(!empty($request->input('question_answer_type')) && ($request->input('question_answer_type') == 'mcq')){

                    if(empty($request->input('question_option_1')) && empty($request->input('question_option_2'))){
                        return redirect()->back()->with('errormessage','Question option is required.');
                    }

                }

                $question_title=$request->input('question_title');
                $slug=explode(' ', strtolower($request->input('question_title')));
                $question_title_slug=implode('-', $slug);

                if(!empty($request->file('question_image'))){

                    $image_wide = $request->file('question_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_image=\App\Admin::QuestionImageUpload($img_location_wide,$img_ext_wide,$question_title_slug);

                }
                else{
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

                if(!empty($request->input('question_option_6')) && !empty($request->file('question_option_6_image'))){

                    $image_wide = $request->file('question_option_6_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_6_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_6_image='';
                }
                
                if(!empty($request->input('question_option_7')) && !empty($request->file('question_option_7_image'))){

                    $image_wide = $request->file('question_option_7_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_7_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_7_image='';
                }

                if(!empty($request->input('question_option_8')) && !empty($request->file('question_option_8_image'))){

                    $image_wide = $request->file('question_option_8_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_8_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_8_image='';
                }

                if(!empty($request->input('question_option_9')) && !empty($request->file('question_option_9_image'))){

                    $image_wide = $request->file('question_option_9_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_9_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_9_image='';
                }

                if(!empty($request->input('question_option_10')) && !empty($request->file('question_option_10_image'))){

                    $image_wide = $request->file('question_option_10_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_10_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_10_image='';
                }
                
                if(!empty($request->input('question_option_11')) && !empty($request->file('question_option_11_image'))){

                    $image_wide = $request->file('question_option_11_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_11_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                }
                else{
                    $question_option_11_image='';
                }
                

                $data['question_title']=$request->input('question_title');
                $data['question_type']=$request->input('question_type');
                $data['answer_type']=$request->input('question_answer_type');
                $data['matrix_question_set']=$request->input('matrix_question_set');
                $data['matrix_set_title']=$request->input('matrix_set_title');
                $data['is_matrix_title']=$request->input('is_matrix_title');
                $data['question_campaign_name']=$question_campaign_name;
                $data['question_campaign_id']=$request->input('question_campaign_id');
                $data['question_position']=$request->input('question_position');
                $data['question_special']=$request->input('question_special');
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
                $data['question_option_new']=$request->input('question_option_new');
                $data['question_points']=$request->input('question_points');
                $data['question_description']=$request->input('question_description');
                $data['question_answer_editable']=$request->input('question_answer_editable');
                $data['is_nps']=$request->input('is_nps');
                $data['is_ces']=$request->input('is_ces');
                $data['is_csat']=$request->input('is_csat');
                $data['question_image']=$question_image;
                $data['question_option_1_image']=$question_option_1_image;
                $data['question_option_2_image']=$question_option_2_image;
                $data['question_option_3_image']=$question_option_3_image;
                $data['question_option_4_image']=$question_option_4_image;
                $data['question_option_5_image']=$question_option_5_image;
                $data['question_option_6_image']=$question_option_6_image;
                $data['question_option_7_image']=$question_option_7_image;
                $data['question_option_8_image']=$question_option_8_image;
                $data['question_option_9_image']=$question_option_9_image;
                $data['question_option_10_image']=$question_option_10_image;
                $data['question_option_11_image']=$question_option_11_image;
                $data['question_published_status']=0;
                $data['question_status']=1;
                $data['question_created_by'] = \Auth::user()->id;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                $question_insert=\DB::table('question_tbl')->insert($data);

                if($question_insert){

                    \App\System::EventLogWrite('insert,question_tbl',json_encode($data));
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
        $content_exists =\DB::table('question_tbl')->where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['question_status']=1;
            } else{
                $data['question_status']=0;
            }
            $update=\DB::table('question_tbl')->where('id',$id)->update($data);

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

        $select_campaign_info =  \DB::table('question_tbl')
            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
            ->where('question_tbl.id', $id)
            ->whereIn('campaign_tbl.campaign_status', array('1','5'))
            ->orderby('campaign_tbl.id','desc')
            ->first();

        if(empty($select_campaign_info)){

            $data['edit'] = \DB::table('question_tbl')->where('id', $id)->first();
            $data['all_campaign'] = \DB::table('campaign_tbl')->whereNotIn('campaign_status', array('1','5'))->orderby('id','desc')->get();
            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;
            return view('pages.question.edit',$data);

        }else{
            return redirect()->back()->with('errormessage','You do not have permission');
        }

    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'question_title' => 'required',
            'question_type' => 'required',
            'question_answer_type' => 'required',
            'question_campaign_id' => 'required',
            'question_position' => 'required',
            /*'question_option_1' => 'required',
            'question_option_2' => 'required',
            'question_option_3' => 'required',*/
            'question_points' => 'required',
            'question_description' => 'max:190',
        ]);

        if($v->passes()){

            try{
                $now = date('Y-m-d H:i:s');
                $question_campaign_id=$request->input('question_campaign_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$question_campaign_id)->first();
                if(!empty($campaign_info)){
                    $question_campaign_name=$campaign_info->campaign_name;
                }else{
                    return redirect()->back()->with('errormessage','Invalid Campaign');
                }

                $question_data= \DB::table('question_tbl')->where('id', $id)->first();

                if(!empty($request->input('question_answer_type')) && ($request->input('question_answer_type') == 'mcq')){

                    if(empty($request->input('question_option_1')) && empty($request->input('question_option_2'))){
                        return redirect()->back()->with('errormessage','Question option is required.');
                    }

                }

                $question_title=$request->input('question_title');
                $slug=explode(' ', strtolower($request->input('question_title')));
                $question_title_slug=implode('-', $slug);

                if(!empty($request->file('question_image'))){

                    $image_wide = $request->file('question_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_image=\App\Admin::QuestionImageUpload($img_location_wide,$img_ext_wide,$question_title_slug);

                    if(File::exists($question_data->question_image)){
                        unlink($question_data->question_image);
                    }
                }
                else{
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

                if(!empty($request->input('question_option_6')) && !empty($request->file('question_option_6_image'))){

                    $image_wide = $request->file('question_option_6_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_6_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_6_image)){
                        unlink($question_data->question_option_6_image);
                    }
                }
                else{
                    $question_option_6_image=$question_data->question_option_6_image;
                }
                
                if(!empty($request->input('question_option_7')) && !empty($request->file('question_option_7_image'))){

                    $image_wide = $request->file('question_option_7_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_7_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_7_image)){
                        unlink($question_data->question_option_7_image);
                    }
                }
                else{
                    $question_option_7_image=$question_data->question_option_7_image;
                }

                if(!empty($request->input('question_option_8')) && !empty($request->file('question_option_8_image'))){

                    $image_wide = $request->file('question_option_8_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_8_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_8_image)){
                        unlink($question_data->question_option_8_image);
                    }
                }
                else{
                    $question_option_8_image=$question_data->question_option_8_image;
                }

                if(!empty($request->input('question_option_9')) && !empty($request->file('question_option_9_image'))){

                    $image_wide = $request->file('question_option_9_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_9_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_9_image)){
                        unlink($question_data->question_option_9_image);
                    }
                }
                else{
                    $question_option_9_image=$question_data->question_option_9_image;
                }

                if(!empty($request->input('question_option_10')) && !empty($request->file('question_option_10_image'))){

                    $image_wide = $request->file('question_option_10_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_10_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_10_image)){
                        unlink($question_data->question_option_10_image);
                    }
                }
                else{
                    $question_option_10_image=$question_data->question_option_10_image;
                }
                
                if(!empty($request->input('question_option_11')) && !empty($request->file('question_option_11_image'))){

                    $image_wide = $request->file('question_option_11_image');
                    $img_location_wide=$image_wide->getRealPath();
                    $img_ext_wide=$image_wide->getClientOriginalExtension();
                    $question_option_11_image=\App\Admin::QuestionOptionImageUpload($img_location_wide,$img_ext_wide);

                    if(File::exists($question_data->question_option_11_image)){
                        unlink($question_data->question_option_11_image);
                    }
                }
                else{
                    $question_option_11_image=$question_data->question_option_11_image;
                }
                

                $data['question_title']=$request->input('question_title');
                $data['question_type']=$request->input('question_type');
                $data['answer_type']=$request->input('question_answer_type');
                $data['matrix_question_set']=$request->input('matrix_question_set');
                $data['matrix_set_title']=$request->input('matrix_set_title');
                $data['is_matrix_title']=$request->input('is_matrix_title');
                $data['question_campaign_name']=$question_campaign_name;
                $data['question_campaign_id']=$request->input('question_campaign_id');
                $data['question_position']=$request->input('question_position');
                $data['question_special']=$request->input('question_special');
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
                $data['question_option_new']=$request->input('question_option_new');
                $data['question_points']=$request->input('question_points');
                $data['question_description']=$request->input('question_description');
                $data['question_answer_editable']=$request->input('question_answer_editable');
                $data['is_nps']=$request->input('is_nps');
                $data['is_ces']=$request->input('is_ces');
                $data['is_csat']=$request->input('is_csat');
                $data['question_image']=$question_image;
                $data['question_option_1_image']=$question_option_1_image;
                $data['question_option_2_image']=$question_option_2_image;
                $data['question_option_3_image']=$question_option_3_image;
                $data['question_option_4_image']=$question_option_4_image;
                $data['question_option_5_image']=$question_option_5_image;
                $data['question_option_6_image']=$question_option_6_image;
                $data['question_option_7_image']=$question_option_7_image;
                $data['question_option_8_image']=$question_option_8_image;
                $data['question_option_9_image']=$question_option_9_image;
                $data['question_option_10_image']=$question_option_10_image;
                $data['question_option_11_image']=$question_option_11_image;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['updated_at'] = $now;

                $update=\DB::table('question_tbl')->where('id', $id)->update($data);

                \App\System::EventLogWrite('update,question_tbl',json_encode($data));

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

        $select_campaign_info =  \DB::table('question_tbl')
            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
            ->where('question_tbl.id', $id)
            ->whereIn('campaign_tbl.campaign_status', array('1','5'))
            ->orderby('campaign_tbl.id','desc')
            ->first();

        $question_answer_info =  \DB::table('question_answer_tbl')->where('answer_question_id',$id)->first();

        if(!empty($question_answer_info)){
            echo 'You have already play this question.';
        }else{

            if(empty($select_campaign_info)){

                $delete = \DB::table('question_tbl')
                    ->where('id',$id)
                    ->delete();
                if($delete) {
                    \App\System::EventLogWrite('delete,question_tbl|Content deleted successfully.',$id);
                    echo 'Content deleted successfully.';
                } else {
                    \App\System::EventLogWrite('delete,question_tbl|Content did not delete.',$id);
                    echo 'Content did not delete successfully.';
                }

            }else{

                echo 'You do not have permission';

            }
        }

    }


    /********************************************
    ## Change description status for individual.
     *********************************************/
    public function ChangeDescriptionStatus($id, $status)
    {
        //check if this questions has any content published or not
        $content_exists =\DB::table('question_tbl')->where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['description_status']=1;
            } else{
                $data['description_status']=0;
            }
            $update=\DB::table('question_tbl')->where('id',$id)->update($data);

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




    /********************************************
    ##  TextQuestionCreate View
     *********************************************/
    public function TextQuestionCreate()
    {
        $data['all_campaign'] = \DB::table('campaign_tbl')->orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.question.text',$data);
    }

    /********************************************
    ##  TextQuestionStore
     *********************************************/
    public function TextQuestionStore(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'question_campaign_id' => 'required',
            'question_answer_type' => 'required',
            'text_description' => 'max:190',
        ]);

        try{

            if($v->passes()){

                $now = date('Y-m-d H:i:s');
                $question_campaign_id=$request->input('question_campaign_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$question_campaign_id)->first();

                $latest_question_info = \DB::table('question_tbl')->where('question_campaign_id',$question_campaign_id)->orderby('question_position','DESC')->first();

                $question_position = isset($latest_question_info->question_position)? $latest_question_info->question_position+1 : 0;

                if(!empty($campaign_info)){
                    $question_campaign_name=$campaign_info->campaign_name;
                }else{
                    return redirect()->back()->with('errormessage','Invalid Campaign');
                }

                $text_description=$request->input('text_description');

                $final_text_description=nl2br($text_description);
         
                $all_option_info =explode('<br />', $final_text_description);
           
                $question_title = isset($all_option_info[0])? trim($all_option_info[0] ): '';
                $question_option_1 = isset($all_option_info[1])? trim($all_option_info[1] ): '';
                $question_option_2 = isset($all_option_info[2])? trim($all_option_info[2] ): '';
                $question_option_3 = isset($all_option_info[3])? trim($all_option_info[3] ): '';
                $question_option_4 = isset($all_option_info[4])? trim($all_option_info[4] ): '';
                $question_option_5 = isset($all_option_info[5])? trim($all_option_info[5] ): '';
                $question_option_6 = isset($all_option_info[6])? trim($all_option_info[6] ): '';
                $question_option_7 = isset($all_option_info[7])? trim($all_option_info[7] ): '';
                $question_option_8 = isset($all_option_info[8])? trim($all_option_info[8] ): '';
                $question_option_9 = isset($all_option_info[9])? trim($all_option_info[9] ): '';
                $question_option_10 = isset($all_option_info[10])? trim($all_option_info[10]) : '';
                $question_option_11 = isset($all_option_info[11])? trim($all_option_info[11]) : '';

                if(empty($question_title) || empty($question_option_1) || empty($question_option_2)){
                    return redirect()->back()->with('errormessage','Invalid title or option');
                }

                $data['question_title']=$question_title;
                $data['question_type']= $request->input('question_type');
                $data['answer_type']= $request->input('question_answer_type');
                $data['question_campaign_name']=$question_campaign_name;
                $data['question_campaign_id']=$question_campaign_id;
                $data['question_position']=$question_position;
                $data['question_option_1']=$question_option_1;
                $data['question_option_2']=$question_option_2;
                $data['question_option_3']=$question_option_3;
                $data['question_option_4']=$question_option_4;
                $data['question_option_5']=$question_option_5;
                $data['question_option_6']=$question_option_6;
                $data['question_option_7']=$question_option_7;
                $data['question_option_8']=$question_option_8;
                $data['question_option_9']=$question_option_9;
                $data['question_option_10']=$question_option_10;
                $data['question_option_11']=$question_option_11;
                // $data['question_special']=$request->input('question_special');
                // $data['question_option_new']=$request->input('question_option_new');
                // $data['question_points']=$request->input('question_points');
                // $data['question_description']=$request->input('question_description');
                // $data['question_answer_editable']=$request->input('question_answer_editable');
                // $data['is_nps']=$request->input('is_nps');
                // $data['is_ces']=$request->input('is_ces');
                // $data['is_csat']=$request->input('is_csat');
                // $data['question_image']=$question_image;
                $data['question_published_status']=0;
                $data['question_status']=0;
                $data['question_created_by'] = \Auth::user()->id;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                $question_insert=\DB::table('question_tbl')->insert($data);

                if($question_insert){

                    \App\System::EventLogWrite('insert,question_tbl',json_encode($data));
                    return redirect()->back()->with('message','Question Created Successfully');

                }else return redirect()->back()->with('errormessage','Question already created.');

            } else{
                return redirect()->back()->withErrors($v)->withInput();
            }

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend in questions Upload');
        }
    }




}
