<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConditionalQuestionDetailsController extends Controller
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
        if(isset($_GET['conditional_question_status'])){
            $all_content =  \DB::table('conditional_question_details_tbl')->where(function($query){
                
                if(isset($_GET['conditional_question_status'])){
                    $query->where(function ($q){
                        $q->where('conditional_question_details_tbl.conditional_question_status', $_GET['conditional_question_status']);
                    });
                }

                if(isset($_GET['conditional_question_campaign_id']) && ($_GET['conditional_question_campaign_id'] != 0)){
                    $query->where(function ($q){
                        $q->where('conditional_question_details_tbl.conditional_question_campaign_id', $_GET['conditional_question_campaign_id']);
                    });
                }
            })
                ->join('question_tbl', 'question_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_id')
                ->orderBy('conditional_question_details_tbl.id','DESC')
                ->select( 'conditional_question_details_tbl.*', 
                    'question_tbl.id AS original_question_id',
                    'question_tbl.question_campaign_name',
                    'question_tbl.question_title',
                    'question_tbl.question_option_1',
                    'question_tbl.question_option_2',
                    'question_tbl.question_option_3',
                    'question_tbl.question_option_4',
                    'question_tbl.question_option_5',
                    'question_tbl.question_option_6',
                    'question_tbl.question_option_7',
                    'question_tbl.question_option_8',
                    'question_tbl.question_option_9',
                    'question_tbl.question_option_10',
                    'question_tbl.question_option_11'
                )
                ->paginate(20);

            $conditional_question_status = isset($_GET['conditional_question_status'])? $_GET['conditional_question_status']:0;
            $conditional_question_campaign_id = isset($_GET['conditional_question_campaign_id'])? $_GET['conditional_question_campaign_id']:'';

            $all_content->setPath(url('/conditional/question/list'));
            $pagination = $all_content->appends(['conditional_question_status' => $conditional_question_status, 'conditional_question_campaign_id' => $conditional_question_campaign_id ])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content=\DB::table('conditional_question_details_tbl')
                    ->join('question_tbl', 'question_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_id')
                    ->orderBy('conditional_question_details_tbl.id','DESC')
                    ->select('conditional_question_details_tbl.*',
                                            'question_tbl.id AS original_question_id',
                    'question_tbl.question_campaign_name',
                    'question_tbl.question_title',
                    'question_tbl.question_option_1',
                    'question_tbl.question_option_2',
                    'question_tbl.question_option_3',
                    'question_tbl.question_option_4',
                    'question_tbl.question_option_5',
                    'question_tbl.question_option_6',
                    'question_tbl.question_option_7',
                    'question_tbl.question_option_8',
                    'question_tbl.question_option_9',
                    'question_tbl.question_option_10',
                    'question_tbl.question_option_11'
                )
                    ->paginate(20);
            $all_content->setPath(url('/conditional/question/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_campaign'] =  \App\Campaign::orderby('id','desc')->where('is_conditional_question', 1)->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.conditional-question.index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create($campaign_id, $question_id)
    {
        try{

            $campaign_info = \DB::table('campaign_tbl')->whereNotIn('campaign_status', array('1','5'))->where('id',$campaign_id)->where('is_conditional_question',1)->first();
            $question_info=\DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id', '!=', $question_id)->get();
            $selected_question_info=\DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id',$question_id)->first();

            if(!empty($campaign_info) && !empty($question_info) && !empty($selected_question_info)){

                $data['campaign_info'] = $campaign_info;
                $data['question_info'] = $question_info;
                $data['selected_question_info'] = $selected_question_info;

                $data['campaign_id'] = $campaign_id;
                $data['question_id'] = $question_id;
                $data['page_title'] = $this->page_title;
                $data['page_desc'] = $this->page_desc;
                return view('pages.conditional-question.create',$data);

            }else return redirect()->back()->with('errormessage','You do not permission to allow this as a conditional question.');

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend in Conditional question Upload');
        }

    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'conditional_question_campaign_id' => 'required',
            'conditional_question_id' => 'required'
        ]);


        if($v->passes()){

            try{

                $now = date('Y-m-d H:i:s');
                $conditional_question_campaign_id=$request->input('conditional_question_campaign_id');
                $conditional_question_id=$request->input('conditional_question_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$conditional_question_campaign_id)->first();
                $questiin_info =\DB::table('question_tbl')->where('question_campaign_id',$conditional_question_campaign_id)->where('id',$conditional_question_id)->first();


                $data['conditional_question_campaign_id']=$conditional_question_campaign_id;
                $data['conditional_question_id']=$conditional_question_id;

                $data['question_for_option_1']=$request->input('question_for_option_1');
                $data['question_for_option_2']=$request->input('question_for_option_2');
                $data['question_for_option_3']=$request->input('question_for_option_3');
                $data['question_for_option_4']=$request->input('question_for_option_4');
                $data['question_for_option_5']=$request->input('question_for_option_5');
                $data['question_for_option_6']=$request->input('question_for_option_6');
                $data['question_for_option_7']=$request->input('question_for_option_7');
                $data['question_for_option_8']=$request->input('question_for_option_8');
                $data['question_for_option_9']=$request->input('question_for_option_9');
                $data['question_for_option_10']=$request->input('question_for_option_10');
                $data['question_for_option_11']=$request->input('question_for_option_11');
                $data['name_of_option_1']=$questiin_info->question_option_1;
                $data['name_of_option_2']=$questiin_info->question_option_2;
                $data['name_of_option_3']=$questiin_info->question_option_3;
                $data['name_of_option_4']=$questiin_info->question_option_4;
                $data['name_of_option_5']=$questiin_info->question_option_5;
                $data['name_of_option_6']=$questiin_info->question_option_6;
                $data['name_of_option_7']=$questiin_info->question_option_7;
                $data['name_of_option_8']=$questiin_info->question_option_8;
                $data['name_of_option_9']=$questiin_info->question_option_9;
                $data['name_of_option_10']=$questiin_info->question_option_10;
                $data['name_of_option_11']=$questiin_info->question_option_11;

                $data['conditional_question_status']=1;
                $data['question_created_by'] = \Auth::user()->id;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                // $conditional_question_insert=\DB::table('conditional_question_details_tbl')->insert($data);

                $conditional_question_insert = \App\ConditionalQuestionDetails::updateOrCreate(
                    [
                        'conditional_question_id' => $conditional_question_id,
                    ],
                    $data
                );


                if($conditional_question_insert){

                    \App\System::EventLogWrite('insert,conditional_question_details_tbl',json_encode($data));
                    return redirect()->back()->with('message','Conditional Question Created Successfully');

                }else return redirect()->back()->with('errormessage','ConditionalQuestion already created.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in Conditional question Upload');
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
        $content_exists =\DB::table('conditional_question_details_tbl')
        ->where('id',$id)
        ->first();

        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['conditional_question_status']='1';
                $data['updated_at']=$now;
            } else{
                $data['conditional_question_status']='0';
                $data['updated_at']=$now;
            }
            $update=\DB::table('conditional_question_details_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Status updated successfully.';
                \App\System::EventLogWrite('update,conditional_question_status|Status updated successfully.',$id);
            } else {
                echo 'Status did not update.';
                \App\System::EventLogWrite('update,conditional_question_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this questions.';
        }

    }


    /********************************************
    ##  Edit View
     *********************************************/
    public function Edit($id, $campaign_id, $question_id)
    {

        $conditional_question_info = \DB::table('conditional_question_details_tbl')
            ->join('question_tbl', 'question_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_id')
            ->where('conditional_question_details_tbl.id',$id)
            ->first();

        /*if(empty($conditional_question_info)){
            return redirect()->back()->with('errormessage','Invalid Info');
        }*/

        $data['campaign_info'] = \DB::table('campaign_tbl')
                                ->whereNotIn('campaign_status', array('1','5'))
                                ->where('id',$campaign_id)
                                ->first();

        if(empty($data['campaign_info'])){
            return redirect()->back()->with('errormessage','You do not permission to allow this as a conditional question.');
        }

        $data['question_info']=\DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id', '!=', $question_id)->get();
        $data['selected_question_info']=\DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id',$question_id)->first();
        $data['conditional_question_info'] = $conditional_question_info;
        $data['campaign_id'] = $campaign_id;
        $data['question_id'] = $question_id;
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.conditional-question.edit',$data);

    }

    /********************************************
    ##  Update
     *********************************************/
    public function Update(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'conditional_question_campaign_id' => 'required',
            'conditional_question_id' => 'required'
        ]);

        if($v->passes()){

            try{

                $now = date('Y-m-d H:i:s');
                $conditional_question_campaign_id=$request->input('conditional_question_campaign_id');
                $conditional_question_id=$request->input('conditional_question_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$conditional_question_campaign_id)->first();
                $questiin_info =\DB::table('question_tbl')->where('question_campaign_id',$conditional_question_campaign_id)->where('id',$conditional_question_id)->first();


                $data['conditional_question_campaign_id']=$conditional_question_campaign_id;
                $data['conditional_question_id']=$conditional_question_id;

                $data['question_for_option_1']=$request->input('question_for_option_1');
                $data['question_for_option_2']=$request->input('question_for_option_2');
                $data['question_for_option_3']=$request->input('question_for_option_3');
                $data['question_for_option_4']=$request->input('question_for_option_4');
                $data['question_for_option_5']=$request->input('question_for_option_5');
                $data['question_for_option_6']=$request->input('question_for_option_6');
                $data['question_for_option_7']=$request->input('question_for_option_7');
                $data['question_for_option_8']=$request->input('question_for_option_8');
                $data['question_for_option_9']=$request->input('question_for_option_9');
                $data['question_for_option_10']=$request->input('question_for_option_10');
                $data['question_for_option_11']=$request->input('question_for_option_11');
                $data['name_of_option_1']=$questiin_info->question_option_1;
                $data['name_of_option_2']=$questiin_info->question_option_2;
                $data['name_of_option_3']=$questiin_info->question_option_3;
                $data['name_of_option_4']=$questiin_info->question_option_4;
                $data['name_of_option_5']=$questiin_info->question_option_5;
                $data['name_of_option_6']=$questiin_info->question_option_6;
                $data['name_of_option_7']=$questiin_info->question_option_7;
                $data['name_of_option_8']=$questiin_info->question_option_8;
                $data['name_of_option_9']=$questiin_info->question_option_9;
                $data['name_of_option_10']=$questiin_info->question_option_10;
                $data['name_of_option_11']=$questiin_info->question_option_11;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['updated_at'] = $now;


                $conditional_question_update = \App\ConditionalQuestionDetails::updateOrCreate(
                    [
                        'conditional_question_id' => $conditional_question_id,
                    ],
                    $data
                );

                if($conditional_question_update){

                    \App\System::EventLogWrite('insert,conditional_question_details_tbl',json_encode($data));
                    return redirect()->back()->with('message','Conditional Question Updated Successfully');

                }else return redirect()->back()->with('errormessage','Conditional Question already updated.');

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

        $select_question_info =  \DB::table('conditional_question_details_tbl')
            ->where('id',$id)
            ->first();

        if(!empty($select_question_info)){

            $question_answer_info =  \DB::table('question_answer_tbl')->where('answer_question_id', $select_question_info->conditional_question_id)->first();

            if(!empty($question_answer_info)){
                echo 'You have already play this question.';
            }else{

                $delete = \DB::table('conditional_question_details_tbl')
                    ->where('id',$id)
                    ->delete();
                if($delete) {
                    \App\System::EventLogWrite('delete,conditional_question_details_tbl|Content deleted successfully.',$id);
                    echo 'Content deleted successfully.';
                } else {
                    \App\System::EventLogWrite('delete,conditional_question_details_tbl|Content did not delete.',$id);
                    echo 'Content did not delete successfully.';
                }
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
        $content_exists =\DB::table('conditional_question_details_tbl')->where('id',$id)->first();
        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['conditional_question_status']=1;
            } else{
                $data['conditional_question_status']=0;
            }
            $update=\DB::table('conditional_question_details_tbl')->where('id',$id)->update($data);

            if($update) {
                echo 'Description status updated successfully.';
                \App\System::EventLogWrite('update,conditional_question_status|Status updated successfully.',$id);
            } else {
                echo 'Description status did not update.';
                \App\System::EventLogWrite('update,conditional_question_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this questions. Please upload and publish any content to publish this content.';
        }

    }


    /********************************************
    ## getConditionalCampaignQuestionInfo
    *********************************************/

    public function getConditionalCampaignQuestionInfo(){
        $now=date('Y-m-d H:i:s');

        try{

            $userinfo = \Request::input('userinfo');

            if(isset($userinfo['campaign_id']) && !empty($userinfo['campaign_id'])){

                $campaign_id= $userinfo['campaign_id'];

                if(!empty($campaign_id)){

                    $question_info = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('question_position','asc')->get();

                    $all_content =  \DB::table('conditional_question_details_tbl')
                                ->where('conditional_question_details_tbl.conditional_question_status', 1)
                                ->where('conditional_question_details_tbl.conditional_question_campaign_id', $campaign_id)
                                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_campaign_id')
                                ->join('question_tbl', 'question_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_id')
                                ->orderBy('conditional_question_details_tbl.id','ASC')
                                ->select( 'conditional_question_details_tbl.*', 
                                    'campaign_tbl.campaign_name',
                                    'campaign_tbl.campaign_title',
                                    'question_tbl.id AS original_question_id',
                                    'question_tbl.question_campaign_name',
                                    'question_tbl.question_title'
                                )
                                ->get();


                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get all conditional question successfully",
                        "serverReferenceCode"=>$now
                    ];

                    $response["question_info"]=$question_info;
                    $response["conditional_question_info"]=$all_content;

                    \App\Api::ResponseLogWrite('Get all conditional question successfully',json_encode($response));
                    return \Response::json($response);


                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Campaign Id Required",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Campaign Id Required',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){

            $response["errors"]= [
                    "statusCode"=> 501,
                    "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }


    /********************************************
    ## getConditionalSingleQuestionInfo
    *********************************************/

    public function getConditionalSingleQuestionInfo(){
        $now=date('Y-m-d H:i:s');

        try{

            $userinfo = \Request::input('userinfo');

            if(!empty($userinfo)){

                $campaign_id= $userinfo['campaign_id'];
                $question_id= $userinfo['question_id'];

                if(!empty($campaign_id) && !empty($question_id)){

                    $question_info = \DB::table('question_tbl')->where('id',$question_id)->where('question_campaign_id',$campaign_id)->where('question_status','1')->orderby('question_position','asc')->first();

                    $all_content =  \DB::table('conditional_question_details_tbl')
                                ->where('conditional_question_details_tbl.conditional_question_status', 1)
                                ->where('conditional_question_details_tbl.conditional_question_campaign_id', $campaign_id)
                                ->where('conditional_question_details_tbl.conditional_question_id', $question_id)
                                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_campaign_id')
                                ->join('question_tbl', 'question_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_id')
                                ->orderBy('conditional_question_details_tbl.id','ASC')
                                ->select( 'conditional_question_details_tbl.*', 
                                    'campaign_tbl.campaign_name',
                                    'campaign_tbl.campaign_title',
                                    'question_tbl.id AS original_question_id',
                                    'question_tbl.question_campaign_name',
                                    'question_tbl.question_title'
                                )
                                ->first();


                    $response["success"]= [
                        "statusCode"=> 200,
                        "successMessage"=> "Get conditional question successfully",
                        "serverReferenceCode"=>$now
                    ];

                    $response["question_info"]=$question_info;
                    $response["conditional_question_info"]=$all_content;

                    \App\Api::ResponseLogWrite('Get conditional question successfully',json_encode($response));
                    return \Response::json($response);


                }else{

                    $response["errors"]= [
                            "statusCode"=> 403,
                            "errorMessage"=> "Campaign Id And Question Id Required",
                            "serverReferenceCode"=> $now
                        ];

                    \App\Api::ResponseLogWrite('Campaign Id And Question Id Required',json_encode($response));

                    return \Response::json($response);
                }

            }else{

                $response["errors"]= [
                        "statusCode"=> 403,
                        "errorMessage"=> "Invalid User Info",
                        "serverReferenceCode"=> $now
                    ];

                \App\Api::ResponseLogWrite('Invalid User Info',json_encode($response));

                return \Response::json($response);
            }

        }catch(\Exception $e){

            $response["errors"]= [
                    "statusCode"=> 501,
                    "errorMessage"=> "Missing or incorrect data, Sorry the requested resource does not exist",
                    "serverReferenceCode"=> $now,
                ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ApiErrorLogWrite($message);
            \App\Api::ResponseLogWrite($message,json_encode($response));
            return \Response::json($response);
        }


    }


}
