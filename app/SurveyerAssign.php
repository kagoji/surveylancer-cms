<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SurveyerAssign extends Model
{
    
    protected $table='surveyer_assign_tbl';

    protected $fillable = [
        'assign_surveyer_id',
        'assign_surveyer_name',
        'assign_surveyer_mobile', #new
        'assign_campaign_id',
        'assign_campaign_name',
        'assign_zone',
        'assign_target',
        'complete_target', #new
        'surveyer_prize_amount',
        'surveyer_partial_amount', #new
        'surveyer_non_verified_amount', #new
        'validate_refference',
        'assign_campaign_complain',
        'assign_campaign_description',
        'success_status', #new
        'assign_status',
        'assign_created_by',
        'assign_updated_by'
    ];

    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent($count)
    {
        $data = SurveyerAssign::where('assign_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }

    /**
     * get Sureveyer Task Assign
     *
     * @param striing $user_mobile
     * @return mixed
     */

     public static function getSurveyerTaskAssignList($user_mobile)
     {
         $surveyer_assign_info =  SurveyerAssign::where('surveyer_assign_tbl.assign_surveyer_mobile',$user_mobile)
             ->orderby('id','desc')
             ->select('surveyer_assign_tbl.assign_campaign_id')
             ->get()->toArray();
 
         if(!empty($surveyer_assign_info)){
 
             $all_content =  Campaign::orderby('campaign_tbl.id','desc')
                 ->where('campaign_tbl.is_kiosk', 0)
                 ->join('surveyer_assign_tbl', 'surveyer_assign_tbl.assign_campaign_id', '=', 'campaign_tbl.id')
                 ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                 ->whereIn('campaign_tbl.id',$surveyer_assign_info)
                 ->where('surveyer_assign_tbl.assign_surveyer_mobile',$user_mobile)
                 ->where('campaign_tbl.campaign_for','!=', 'individual')
                 ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                 ->select('surveyer_assign_tbl.id AS surveyer_assign_id', 'campaign_tbl.*', 'surveyer_assign_tbl.assign_surveyer_name', 'surveyer_assign_tbl.assign_surveyer_mobile', 'surveyer_assign_tbl.assign_zone', 'surveyer_assign_tbl.assign_target', 'surveyer_assign_tbl.surveyer_prize_amount', 'surveyer_assign_tbl.validate_refference', 'surveyer_assign_tbl.success_status', 'surveyer_assign_tbl.assign_status', 'surveyer_assign_tbl.assign_campaign_complain', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                 ->get();
 
         }else{
             $all_content = [];
         }
 
 
         $total_participate = array();
         $campaign_participate=[];
         if (isset($all_content)&& count($all_content)>0){
             foreach ($all_content as $key => $list){
 
                 $total_participate =  CampaignParticipate::where('participate_campaign_id', $list->id)
                     ->where('campaign_participate_surveyer_mobile', $user_mobile)
                     ->count();
 
                 $campaign_participate[] = array(
                     'id' =>  $list->id,
                     'title' =>  isset($list->campaign_title)? $list->campaign_title : '',
                     'target_participate' =>isset($list->assign_target)? $list->assign_target : '',
                     'total_participate' => CampaignParticipate::getAllParticipate($list->id, $user_mobile),
                     'total_verified_participate' =>  CampaignParticipate::getAllVerifiedParticipate($list->id, $user_mobile),
                     'total_anonymous_participate' =>  CampaignParticipate::getAllAnonymousParticipate($list->id, $user_mobile)
                 );
 
             }
         }
 
         $response["all_content"]=$all_content;
         $response["campaign_participate"]=$campaign_participate;
 
         return $response;
 
     }
}
