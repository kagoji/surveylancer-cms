<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OTPController extends Controller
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
        if(isset($_GET['verify_status'])){
            $all_content =  \DB::table('otp_tbl')->where(function($query){
                if(isset($_GET['verify_status'])){
                    $query->where(function ($q){
                        $q->where('verify_status', $_GET['verify_status']);
                    });
                }
            })
                ->orderBy('id','DESC')
                ->paginate(20);

            $verify_status = isset($_GET['verify_status'])? $_GET['verify_status']:0;

            $all_content->setPath(url('/otp/list'));
            $pagination = $all_content->appends(['verify_status' => $verify_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \DB::table('otp_tbl')->orderBy('id','DESC')->paginate(20);
            $all_content->setPath(url('/otp/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.sms.index',$data);
    }

    /********************************************
    ##  Create View
     *********************************************/
    public function Create()
    {
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.sms.create',$data);
    }

    /********************************************
    ##  Store
     *********************************************/
    public function Store(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'msisdn' => 'required|max:11',
            'text' => 'required',
        ]);


        if($v->passes()){

            try{

            	$now = date('Y-m-d H:i:s');
                $msisdn=$request->input('msisdn');
                $formatted_msisdn = substr($msisdn, -11);

	            if((substr($formatted_msisdn,0,2)=='01') && (strlen($formatted_msisdn) == 11) ) {

	                $text=$request->input('text');
					$otp_send = \App\OTP::SendSMS($msisdn, $text);

	                if($otp_send){

		                $client_otp_data_info=array(
		                    'msisdn' =>$msisdn,
		                    'operator' => '',
		                    'otp_for' => 'message',
		                    'secret_key' =>$text,
		                    'send_time' =>$now,
		                    'expired_time' =>date('Y-m-d'),
		                    'verify_status' =>1,
		                    'created_at' => $now,
		                    'updated_at' => $now,
		                    );


		                $client_otp_send =\DB::table('otp_tbl')->insert($client_otp_data_info);

	                    \App\System::EventLogWrite('insert,otp_tbl',json_encode($client_otp_data_info));
	                    return redirect()->back()->with('message','OTP Send Successfully');

	                }else return redirect()->back()->with('errormessage','OTP not send.');

	            }else return redirect()->back()->with('errormessage','Invalid mobile number.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in otm send');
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
        //check if this otp has any content published or not
        $content =\DB::table('otp_tbl')->where('id',$id)->first();
        if($content)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='0'){
                $data['verify_status']=1;
            } else{
                $data['verify_status']=0;
            }

    		$otp_send = \App\OTP::SendSMS($content->msisdn, $content->secret_key);

            if($otp_send){
	            $update=\DB::table('otp_tbl')->where('id',$id)->update($data);

	            if($update) {
	                echo 'otp send successfully.';
	                \App\System::EventLogWrite('update,verify_status|otp send successfully.',$id);
	            } else {
	                echo 'otp did not send.';
	                \App\System::EventLogWrite('update,verify_status|otp did not send.',$id);
	            }
	        }
        } else{
            echo 'There is invalid content.';
        }

    }


    /********************************************
    ## Delete
     *********************************************/
    public function Delete($id)
    {
        $delete = \DB::table('otp_tbl')->where('id',$id)->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,otp_tbl|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,otp_tbl|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }



    /********************************************
    ##  User Basis SMS Page
     *********************************************/
    public function UserBasisSMSPage()
    {
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.sms.user-basis',$data);
    }

    /********************************************
    ##  UserBasisSendSMS
     *********************************************/
    public function UserBasisSendSMS(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'select_user_type' => 'required|max:11',
            'text' => 'required',
        ]);


        if($v->passes()){

            try{

                $now = date('Y-m-d H:i:s');
                $select_user_type=$request->input('select_user_type');
                $text=$request->input('text');

                if($select_user_type == 'participate'){

                    $participate_info = \App\Participate::where('participate_status',1)
                        ->whereNotNull('participate_mobile')
                        ->orderBy('id','desc')
                        ->get();

                    foreach ($participate_info as $key => $value) {

                        $msisdn = isset($value->participate_mobile)? $value->participate_mobile : '';
                        $formatted_msisdn = substr($msisdn, -11);

                        if((substr($formatted_msisdn,0,2)=='01') && (strlen($formatted_msisdn) == 11) ) {

                            $text=$request->input('text');
                            $otp_send = \App\OTP::SendSMS($formatted_msisdn, $text);

                            if($otp_send){

                                $client_otp_data_info=array(
                                    'msisdn' =>$formatted_msisdn,
                                    'operator' => '',
                                    'otp_for' => 'participate',
                                    'secret_key' =>$text,
                                    'send_time' =>$now,
                                    'expired_time' =>date('Y-m-d'),
                                    'verify_status' =>1,
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                    );

                                $client_otp_send =\DB::table('otp_tbl')->insert($client_otp_data_info);
                                \App\System::CustomLogWritter("user-basis-sms",'message',json_encode($client_otp_data_info));
                            }
                        }

                    }

                    return redirect()->back()->with('message','Participate SMS Send Successfully');

                }elseif($select_user_type == 'surveyer'){

                    $surveyer_info = \App\Surveyer::where('surveyer_status',1)
                        ->whereNotNull('surveyer_mobile')
                        ->orderBy('id','desc')
                        ->get();

                    foreach ($surveyer_info as $key => $value) {

                        $msisdn = isset($value->surveyer_mobile)? $value->surveyer_mobile : '';
                        $formatted_msisdn = substr($msisdn, -11);

                        if((substr($formatted_msisdn,0,2)=='01') && (strlen($formatted_msisdn) == 11) ) {

                            $text=$request->input('text');
                            $otp_send = \App\OTP::SendSMS($formatted_msisdn, $text);

                            if($otp_send){

                                $client_otp_data_info=array(
                                    'msisdn' =>$formatted_msisdn,
                                    'operator' => '',
                                    'otp_for' => 'surveyer',
                                    'secret_key' =>$text,
                                    'send_time' =>$now,
                                    'expired_time' =>date('Y-m-d'),
                                    'verify_status' =>1,
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                    );

                                $client_otp_send =\DB::table('otp_tbl')->insert($client_otp_data_info);
                                \App\System::CustomLogWritter("user-basis-sms",'message',json_encode($client_otp_data_info));

                            }
                        }

                    }

                    return redirect()->back()->with('message','Survoyer SMS Send Successfully');


                }elseif($select_user_type == 'requester'){

                    $requester_info = \App\Requester::where('requester_status',1)
                        ->whereNotNull('requester_mobile')
                        ->orderBy('id','desc')
                        ->get();

                    foreach ($requester_info as $key => $value) {

                        $msisdn = isset($value->requester_mobile)? $value->requester_mobile : '';
                        $formatted_msisdn = substr($msisdn, -11);

                        if((substr($formatted_msisdn,0,2)=='01') && (strlen($formatted_msisdn) == 11) ) {

                            $text=$request->input('text');
                            $otp_send = \App\OTP::SendSMS($formatted_msisdn, $text);

                            if($otp_send){

                                $client_otp_data_info=array(
                                    'msisdn' =>$formatted_msisdn,
                                    'operator' => '',
                                    'otp_for' => 'requester',
                                    'secret_key' =>$text,
                                    'send_time' =>$now,
                                    'expired_time' =>date('Y-m-d'),
                                    'verify_status' =>1,
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                    );

                                $client_otp_send =\DB::table('otp_tbl')->insert($client_otp_data_info);
                                \App\System::CustomLogWritter("user-basis-sms",'message',json_encode($client_otp_data_info));
                            }
                        }

                    }

                    return redirect()->back()->with('message','Requester SMS Send Successfully');
                }else{
                    return redirect()->back()->with('errormessage','Something missing!');
                }


            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in otm send');
            }
        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }
    }




}
