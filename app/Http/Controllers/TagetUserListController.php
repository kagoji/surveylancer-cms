<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\TagetUserList;
use Exception;
use File;

class TagetUserListController extends Controller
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
     * ## targetUserList
     *********************************************/
    public function targetUserList()
    {

        if(isset($_GET['target_status'])){

            $all_content =  \DB::table('taget_user_list_tbl')->where(function($query){
                
                if(isset($_GET['target_status'])){
                    $query->where(function ($q){
                        $q->where('taget_user_list_tbl.target_status', $_GET['target_status']);
                    });
                }

                if(isset($_GET['target_root_user']) && ($_GET['target_root_user'] != 0)){
                    $query->where(function ($q){
                        $q->where('taget_user_list_tbl.target_root_user', $_GET['target_root_user']);
                    });
                }
            })
                ->orderBy('taget_user_list_tbl.id','DESC')
                ->paginate(20);

            $target_status = isset($_GET['target_status'])? $_GET['target_status']:0;
            $target_root_user = isset($_GET['target_root_user'])? $_GET['target_root_user']:'';

            $all_content->setPath(url('/target/user/list'));
            $pagination = $all_content->appends(['target_status' => $target_status, 'target_root_user' => $target_root_user ])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{

            $all_content=\DB::table('taget_user_list_tbl')
                        ->orderBy('taget_user_list_tbl.id','DESC')
                        ->paginate(20);
            $all_content->setPath(url('/target/user/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_requester']= \App\Requester::where('requester_status','1')->get();
        $data['page_title'] = $this->page_title;
        return view('pages.target-user.index', $data);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function addTargetUser(Request $request)
    {

        $data['page_title'] = $this->page_title;
        return view('pages.target-user.create', $data);
    }

    /**
     * @param Request $request
     * @return $this|\Illuminate\Http\RedirectResponse
     */
    public function CSVTargetUserAdd(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $validator = Validator::make($request->all(), [
            'csv_file' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $csv_file = $request->file('csv_file');
        $data_info = array_map('str_getcsv', file($csv_file));
        $error_message = "Something went wrong!";
        DB::beginTransaction();

        try {



            for ($i = 2; $i < count($data_info); $i++) {

                $target_mobile = (isset($data_info[$i][1]) && is_numeric($data_info[$i][1]) && strlen($data_info[$i][1]) == 10) ? '0' . $data_info[$i][1] : '';
                $target_email = isset($data_info[$i][2]) ? $data_info[$i][2] : '';
                $target_root_user = (isset($data_info[$i][3]) && is_numeric($data_info[$i][3]) && strlen($data_info[$i][3]) == 10) ? '0' . $data_info[$i][3] : '';
                $target_district = isset($data_info[$i][4]) ? $data_info[$i][4] : '';
                $target_upazila = isset($data_info[$i][5]) ? $data_info[$i][5] : '';
                $target_postcode = isset($data_info[$i][6]) ? $data_info[$i][6] : '';
                $target_occupation = isset($data_info[$i][7]) ? $data_info[$i][7] : '';
                $target_age = isset($data_info[$i][8]) ? $data_info[$i][8] : '';
                $target_blood = isset($data_info[$i][9]) ? $data_info[$i][9] : '';
                $target_religion = isset($data_info[$i][10]) ? $data_info[$i][10] : '';
                $target_gender = isset($data_info[$i][11]) ? $data_info[$i][11] : '';
                $target_school = isset($data_info[$i][12]) ? $data_info[$i][12] : '';
                $target_collage = isset($data_info[$i][13]) ? $data_info[$i][13] : '';
                $target_university = isset($data_info[$i][14]) ? $data_info[$i][14] : '';
                $target_user_company = isset($data_info[$i][15]) ? $data_info[$i][15] : '';
                $target_user_designation = isset($data_info[$i][16]) ? $data_info[$i][16] : '';
                $target_user_salary = isset($data_info[$i][17]) ? $data_info[$i][17] : '';
                $target_marital_status = isset($data_info[$i][18]) ? $data_info[$i][18] : '';
                $target_user_has_child = isset($data_info[$i][19]) ? $data_info[$i][19] : '';

                if (empty($target_mobile)) {
                    $error_message = "Empty or invalid mobile number.";
                    throw new Exception("Error Processing Request", 1);
                }

                $unique_title_info = \App\TagetUserList::where('target_mobile', $target_mobile)->first();

                if (!empty($unique_title_info)) {
                    $error_message = $target_mobile . ", is already exist.";
                    throw new Exception("Error Processing Request", 1);
                }

                $data_st = array(
                    'target_mobile' => $target_mobile,
                    'target_email' => $target_email,
                    'target_root_user' => $target_root_user,
                    'target_district' => $target_district,
                    'target_upazila' => $target_upazila,
                    'target_postcode' => $target_postcode,
                    'target_occupation' => $target_occupation,
                    'target_age' => $target_age,
                    'target_blood' => $target_blood,
                    'target_religion' => $target_religion,
                    'target_gender' => $target_gender,
                    'target_school' => $target_school,
                    'target_collage' => $target_collage,
                    'target_university' => $target_university,
                    'target_user_company' => $target_user_company,
                    'target_user_designation' => $target_user_designation,
                    'target_user_salary' => $target_user_salary,
                    'target_marital_status' => $target_marital_status,
                    'target_user_has_child' => $target_user_has_child,
                    'target_status' => '1',
                    'target_user_created_by' => \Auth::user()->id,
                    'target_user_updated_by' => \Auth::user()->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                );

                \App\TagetUserList::create($data_st);
                // \App\System::EventLogWrite('insert,taget_user_list_tbl',json_encode($data_st));
            }

            DB::commit();
            return redirect()->back()->with('message', 'Target user has been added successfully.');

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($request, $message);
            DB::rollback();
            return redirect()->back()->with('errormessage', $error_message);
        }
    }


    /********************************************
     * ## userTargetCustomerList
     *********************************************/
    public function userTargetCustomerList()
    {
        $target_root_user = isset($_GET['target_root_user'])? $_GET['target_root_user'] : 0;
        $all_content=\DB::table('taget_user_list_tbl')
                    /*->where(function($query){
                        if(isset($_GET['target_root_user']) && ($_GET['target_root_user'] != 0)){
                            $query->where(function ($q){
                                $q->where('taget_user_list_tbl.target_root_user', $_GET['target_root_user']);
                            });
                        }
                    })*/
                    ->orderBy('taget_user_list_tbl.id','DESC')
                    ->where('taget_user_list_tbl.target_root_user', $target_root_user)
                    ->get();

        if(isset($all_content) && !empty($all_content) && count($all_content)>0){
            foreach ($all_content as $key => $value) {

                var_dump($value);
                echo "<br/><br/><br/>";

            }
        }else{
            echo "Customer does not found";
        }


    }




}
