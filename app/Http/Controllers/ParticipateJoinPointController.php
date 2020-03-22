<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use File;
use App\ParticipateJoinPoint;;

class ParticipateJoinPointController extends Controller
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
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        $data['join_point_info'] = \App\ParticipateJoinPoint::orderby('id','desc')->first();
        return view('pages.participate-join-point.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            // 'point_type' => 'required',
            'points' => 'required|numeric',
            // 'date' => 'required',
        ]);

        if($v->passes()){

            try{

        		$join_point_info = \App\ParticipateJoinPoint::orderby('id','desc')->first();

                if(empty($join_point_info)){

	                $data['point_type']='join_point';
	                $data['points']=$request->input('points');
	                $data['date']=date('y-m-d');
	                $data['point_status']=1;
	               
	                $join_point_insert = \App\ParticipateJoinPoint::insert($data);

	                \App\System::EventLogWrite('insert,participate_join_point_tbl',json_encode($data));
	                return redirect()->back()->with('message','Join Point Created Successfully');

                }else{

	                $data['points']=$request->input('points');
	               
	                $join_point_update = \App\ParticipateJoinPoint::where('id', $join_point_info->id)->update($data);

	                \App\System::EventLogWrite('update,participate_join_point_tbl',json_encode($data));
	                return redirect()->back()->with('message','Join Point Update Successfully');
                }


            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in Join Point add');
            }
        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }
    }


}
