<?php

namespace App\Http\Controllers;

use App\CpvBank;
use App\CpvCustomer;
use App\Http\Requests\CpvCustomerCreateRequest;
use App\System;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CpvCustomerController extends Controller
{

    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = $request->route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    public function mangeCustomers()
    {
        if(isset($_GET['cpv_customer_status'])){
            $all_content =  \App\CpvCustomer::where(function($query){
                if(isset($_GET['cpv_customer_status'])){
                    $query->where(function ($q){
                        $q->where('cpv_customer_status', $_GET['cpv_customer_status']);
                    });
                }
            })
                ->orderBy('id','DESC')
                ->paginate(10);

            $cpv_customer_status = isset($_GET['cpv_customer_status'])? $_GET['cpv_customer_status']:0;

            $all_content->setPath(url('/cpv/customer/list'));
            $pagination = $all_content->appends(['cpv_customer_status' => $cpv_customer_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \App\CpvCustomer::orderBy('id','DESC')->paginate(10);
            $all_content->setPath(url('/cpv/customer/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['banks'] = CpvBank::orderBy('id', 'desc')->get();
        $data['all_data'] = \App\CpvCustomer::orderby('id','desc')->get();
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;

        return view('pages.cpv.customer', $data);
    }

    public function Create(CpvCustomerCreateRequest $request)
    {
        try {
            $slug = explode(" ", $request->cpvCustomerName);
            $name_slug = strtolower(implode("-",$slug));

            $user_data['name'] = $request->cpvCustomerName;
            $user_data['user_role'] = "cpv-customer";
            $user_data['name_slug'] = $name_slug;
            $user_data['user_type'] = "cpv-customer";
            $user_data['email'] = $request->email;
            $user_data['login_status'] = '0';
            $user_data['status'] = 'active';
            $user_data['password']=Hash::make('1234');
            $user_data['user_mobile']=$request->cpvCustomerContactNumber;

            $user_insert= User::firstOrCreate(
                [
                    'email' => $user_data['email']
                ],$user_data
            );

            //Find customer selected bank name
            $bank = CpvBank::where('id', $request->cpvBankName)->firstOrFail();

            $cpvCustomer = new CpvCustomer();
            $cpvCustomer->cpvCustomerName = $request->cpvCustomerName;
            $cpvCustomer->cpvUserId = isset($user_insert->id)?$user_insert->id:-1;
            $cpvCustomer->cpvBankId = $request->cpvBankName;
            $cpvCustomer->cpvBankName = $bank->bank_name;
            $cpvCustomer->email = $request->email;
            $cpvCustomer->cpv_customer_status = 1;
            $cpvCustomer->cpvCustomerContactNumber = $request->cpvCustomerContactNumber;
            $cpvCustomer->save();
            return redirect()->back()->with('message',"Customer Account Created Successfully !");
        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage',"Customer Already Exist !");
        }
    }

    public function Edit($id)
    {
        $data['banks'] = CpvBank::all();
        $data['edit'] = CpvCustomer::where('id', $id)->first();
        if(!$data['edit']){
            return redirect()->back()->with('message', 'Customer not found!');
        }
        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.cpv.customer-edit',$data);
    }

    public function Update(Request $request, $id)
    {
        $validate = Validator::make($request->all(),[
            'cpvCustomerName' => 'required|string',
            'cpvCustomerContactNumber' => 'required|regex:/^[^0-9]*(88)?0/|max:11',
            'email' => 'required|email|unique:cpv_customers,email,'.$id,
        ]);
        if($validate->passes()){
            try {
                $customer = CpvCustomer::where('id', $id)->first();

                //Find customer selected bank name
                $bank = CpvBank::where('id', $request->cpvBankName)->first();

                if($customer != null){
                    $customer->cpvBankId = $request->cpvBankName;
                    $customer->cpvBankName = $bank->bank_name;
                    $customer->cpvCustomerName = $request->cpvCustomerName;
                    $customer->cpvCustomerContactNumber = $request->cpvCustomerContactNumber;
                    $customer->cpv_customer_status = $request->cpv_customer_status;
                    $customer->email = $request->email;
                    $customer->save();
    
                    \App\System::EventLogWrite('update,cpv_customers',json_encode($customer));
                    return redirect()->back()->with('message','Content Updated Successfully!!');

                }else return redirect()->back()->with('message','Content did not found!!');

            } catch (\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in Content Update !!');
            }
        }

    }

    public function ChangeStatus($id,$status){
        $bank = CpvCustomer::findOrFail($id);

            if(!empty($bank)){
                try {
                    $bank->cpv_customer_status = $status;
                    $bank->save();
                    echo 'Status changed successfully.';
                    \App\System::EventLogWrite('change_status,cpv_customers|Status changed successfully.',$id);
                } catch (\Exception $e) {
                    echo 'Status did not changed.';
                    \App\System::EventLogWrite('change_status,cpv_customers|Status did not changed.',$id);
                }
            }else return redirect()->back()->with('message', 'Bank not found!');
    }

    public function Delete($id)
    {
        $delete = CpvCustomer::where('id', $id)->delete();
        if($delete){
            \App\System::EventLogWrite('delete,cpv_customers|Content deleted successfully!.',$id);
            echo 'Content deleted successfully.';
        }else{
            \App\System::EventLogWrite('delete,cpv_customers|Content did not delete.',$id);
            echo 'Content deleted successfully.';
        }
    }
}
