<?php

namespace App\Http\Controllers;

use App\CpvBank;
use Dompdf\Cpdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Str;

class CpvBankController extends Controller
{
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = $request->route()->getAction();
        $this->page_desc = isset($description['desc']) ?  $description['desc'] : $this->page_title;
        \App\System::AccessLogWrite();
    }

    public function cpvBankList()
    {
        if(isset($_GET['bank_status'])){
            $all_content =  \App\CpvBank::where(function($query){
                if(isset($_GET['bank_status'])){
                    $query->where(function ($q){
                        $q->where('bank_status', $_GET['bank_status']);
                    });
                }
            })
                ->orderBy('id','DESC')
                ->paginate(10);

            $bank_status = isset($_GET['bank_status'])? $_GET['bank_status']:0;

            $all_content->setPath(url('/cpv/bank/list'));
            $pagination = $all_content->appends(['bank_status' => $bank_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \App\CpvBank::orderBy('id','DESC')->paginate(10);
            $all_content->setPath(url('/cpv/bank/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['all_data'] = \App\CpvBank::orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;

        return view('pages.cpv.banks', $data);
    }

    public function Store(Request $request){
        $validate = Validator::make($request->all(), [
            'bank_name' => 'required|unique:cpv_banks',
            'bank_prefix_code' => 'required',
            'bank_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024'
        ]);

        if($validate->passes()){
            try {
                $bank = new CpvBank();
                $bank->bank_name = $request->bank_name;
                $bank->bank_prefix_code = $request->bank_prefix_code;
                $bank->bank_status = 1;
                $bank->bank_logo = "";
                $image_type = "bank";

                $nameArray =explode(" ", $request->bank_name);
                $name = strtolower(implode("-",$nameArray));

                if($request->hasFile('bank_logo')){
                    #ImageUpload
                    $image_wide = $request->file('bank_logo');
                    $image_location_wide = $image_wide->getRealPath();
                    $image_ext_wide = $image_wide->getClientOriginalExtension();
                    $bank->bank_logo = asset(\App\Admin::CpvBankLogoUpload($image_location_wide,$image_ext_wide,$image_type, $name));
                }
                $bank->save();

                if($bank->wasRecentlyCreated){
                    \App\System::EventLogWrite('insert,cpv_banks',json_encode($bank));
                    return redirect()->back()->with('message','Bank Created Successfully');
                }else return redirect()->back()->with('errormessage','bank already created.');

            } catch (\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in bank created');
            }
        }else{
            return redirect()->back()->withErrors($validate)->withInput();
        }
    }

    public function Edit($id){
        $bank = CpvBank::findOrFail($id);
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.cpv.bank-edit', $data)->with('bank', $bank);
    }

    public function Update(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'bank_name' => 'required',
            'bank_prefix_code' => 'required',
            'bank_logo' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:1024'
        ]);

        if($validate->passes()){
            try {
                $current_data = CpvBank::where('id', $id)->first();

                if(!empty($current_data)){
                    $current_data->bank_name = $request->bank_name;
                    $current_data->bank_prefix_code = $request->bank_prefix_code;
                    $current_data->bank_status = $request->bank_status;
                    $image_type = "bank";
    
                    $nameArray =explode(" ", $request->bank_name);
                    $name = strtolower(implode("-",$nameArray));
    
                    if($request->bank_logo != null){
                        #ImageUpload
                        $image_wide = $request->file('bank_logo');
                        $image_location_wide = $image_wide->getRealPath();
                        $image_ext_wide = $image_wide->getClientOriginalExtension();
                        $current_data->bank_logo = asset(\App\Admin::CpvBankLogoUpload($image_location_wide,$image_ext_wide,$image_type, $name));
                        if(File::exists($current_data->bank_logo)){
                            unlink($current_data->bank_logo);
                        }
                    }else{
                        $current_data->bank_logo = $current_data->bank_logo;
                    }
                    $current_data->save();
    
                    \App\System::EventLogWrite('insert,cpv_banks',json_encode($current_data));
                    return redirect()->back()->with('message','Bank updated successfully');

                }else return redirect()->back()->with('errormessage','bank not found.');

            } catch (\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in bank updated');
            }
        }else{
            return redirect()->back()->withErrors($validate)->withInput();
        }
    }


    public function Delete($id)
    {
        $delete = \App\CpvBank::where('id',$id)->delete();
        if($delete) {
            \App\System::EventLogWrite('delete,cpv_banks|Content deleted successfully.',$id);
            echo 'Content deleted successfully.';
        } else {
            \App\System::EventLogWrite('delete,cpv_banks|Content did not delete.',$id);
            echo 'Content did not delete successfully.';
        }
    }

    public function ChangeStatus($id,$status){
        $bank = CpvBank::findOrFail($id);

            if(!empty($bank)){
                try {
                    $bank->bank_status = $status;
                    $bank->save();
                    \App\System::EventLogWrite('update,cpv_banks|Content published successfully.',$id);
                    echo 'Content published successfully.';
                } catch (\Exception $e) {
                    \App\System::EventLogWrite('update,cpv_banks|Content published successfully.',$id);
                    echo 'Content published successfully.';
                }
            }else return redirect()->back()->with('message', 'Bank not found!');
    }
}
