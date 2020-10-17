<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CampaignParticipate extends Model
{
    
    protected $table='campaign_participate_tbl';

    protected $fillable = [
        'participate_campaign_id',
        'participate_campaign_name',
        'campaign_participate_mobile',
        'campaign_participate_surveyer_mobile',
        'campaign_participate_anonymous',
        'campaign_participate_occupation',
        'campaign_participate_age',
        'campaign_participate_district',
        'campaign_participate_post_code',
        'campaign_participate_zone',
        'campaign_participate_address',
        'campaign_participate_longitude',
        'campaign_participate_latitude',
        'participate_prize_amount',
        'complete_participation',
        'disclose_name',
        'permission_for_analysis',
        'campaign_participate_status',
        'campaign_participate_created_by',
        'campaign_participate_updated_by'
    ];
    
    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent($count)
    {
        $data = CampaignParticipate::where('payment_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }

    /**
     * get all Participate.
     *
     * @param $assign_campaign_id
     * @param $assign_surveyer_mobile
     * @return mixed
     */
    public static function getAllParticipate($assign_campaign_id, $assign_surveyer_mobile)
    {

        $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $assign_campaign_id)
            ->where('campaign_participate_surveyer_mobile', $assign_surveyer_mobile)
            ->count();
        return $total_participate;
    }


    /**
     * get all content.
     *
     * @param $assign_campaign_id
     * @param $assign_surveyer_mobile
     * @return mixed
     */
    public static function getAllValidParticipate($assign_campaign_id, $assign_surveyer_mobile)
    {

        $total_valid_participate =  \App\CampaignParticipate::where('participate_campaign_id', $assign_campaign_id)
            ->where('campaign_participate_surveyer_mobile', $assign_surveyer_mobile)
            ->where('complete_participation', "1")
            ->count();
        return $total_valid_participate;
    }


    /**
     * get all Anonymous Participate.
     *
     * @param $assign_campaign_id
     * @param $assign_surveyer_mobile
     * @return mixed
     */
    public static function getAllAnonymousParticipate($assign_campaign_id, $assign_surveyer_mobile)
    {

        $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $assign_campaign_id)
            ->where('campaign_participate_surveyer_mobile', $assign_surveyer_mobile)
            ->where('campaign_participate_mobile', NULL)
            ->count();
        return $total_participate;
    }


    /**
     * get all verified Participate.
     *
     * @param $assign_campaign_id
     * @param $assign_surveyer_mobile
     * @return mixed
     */
    public static function getAllVerifiedParticipate($assign_campaign_id, $assign_surveyer_mobile)
    {

        $total_participate =  \App\CampaignParticipate::where('participate_campaign_id', $assign_campaign_id)
            ->where('campaign_participate_surveyer_mobile', $assign_surveyer_mobile)
            ->where('campaign_participate_mobile','!=', NULL)
            ->count();
        return $total_participate;
    }





}
