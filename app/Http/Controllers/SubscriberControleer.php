<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Slider;
use DB;
use File;

class SubscriberControleer extends Controller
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
        if(isset($_GET['subscriber_status'])){
            $all_content =  \App\SubscribeModel::where(function($query){
                if(isset($_GET['subscriber_status'])){
                    $query->where(function ($q){
                        $q->where('subscriber_status', $_GET['subscriber_status']);
                    });
                }
            })
                ->orderBy('id','DESC')
                ->paginate(20);

            $subscriber_status = isset($_GET['subscriber_status'])? $_GET['subscriber_status']:0;

            $all_content->setPath(url('/subscriber/list'));
            $pagination = $all_content->appends(['subscriber_status' => $subscriber_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;

        } else{
            $all_content= \App\SubscribeModel::orderBy('id','DESC')->paginate(20);
            $all_content->setPath(url('/subscriber/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;

        }

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.subscriber.list',$data);
    }

    public function getAllSearchContent(Request $request)
    {
        // return $request->subcriber_email; exit;
        if(isset($request->subcriber_email)){           
            $all_content =  \App\SubscribeModel::where('subscriber_email', $request->subcriber_email)
                ->orderBy('id','DESC')
                ->paginate(20);

            $subscriber_status = isset($_GET['subscriber_status'])? $_GET['subscriber_status']:0;

            $all_content->setPath(url('/subcriber/user/search'));
            $pagination = $all_content->appends(['subscriber_status' => $subscriber_status])->render();
            $data['pagination'] = $pagination;
            $data['perPage'] = $all_content->perPage();
            $data['all_content'] = $all_content;
        

        // echo '<pre>';
        // print_r($all_content);
        // exit;

        } else{
            $all_content= \App\SubscribeModel::orderBy('id','DESC')->paginate(20);
            $all_content->setPath(url('/subscriber/list'));
            $pagination = $all_content->render();
            $data['perPage'] = $all_content->perPage();
            $data['pagination'] = $pagination;
            $data['all_content'] = $all_content;
            // echo 'dddsds';

        }

        $data['page_title'] = $this->page_title;
        $data['page_desc'] = $this->page_desc;
        return view('pages.subscriber.list',$data);
    }
}
