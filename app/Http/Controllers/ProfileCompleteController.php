<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use File;
use App\ProfileComplete;;

class ProfileCompleteController extends Controller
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
        $data['profile_complete_point_info'] = \App\ProfileComplete::orderby('id','desc')->first();
        return view('pages.profile-complete-point.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            // 'profile_complete_title' => 'required',
            'profile_complete_points' => 'required|numeric',
            // 'profile_complete_date' => 'required',
        ]);

        if($v->passes()){

            try{

        		$profile_complete_point_info = \App\ProfileComplete::orderby('id','desc')->first();

                if(empty($profile_complete_point_info)){

	                $data['profile_complete_title']='Profile Complete Points';
	                $data['profile_complete_points']=$request->input('profile_complete_points');
	                $data['profile_complete_date']=date('y-m-d');
	                $data['profile_complete_status']=1;
	               
	                $join_point_insert = \App\ProfileComplete::insert($data);

	                \App\System::EventLogWrite('insert,profile_complete_tbl',json_encode($data));
	                return redirect()->back()->with('message','Profile Complete Point Created Successfully');

                }else{

	                $data['profile_complete_points']=$request->input('profile_complete_points');
	               
	                $join_point_update = \App\ProfileComplete::where('id', $profile_complete_point_info->id)->update($data);

	                \App\System::EventLogWrite('update,profile_complete_tbl',json_encode($data));
	                return redirect()->back()->with('message','Profile Complete Point Update Successfully');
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
