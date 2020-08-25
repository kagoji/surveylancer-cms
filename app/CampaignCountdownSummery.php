<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CampaignCountdownSummery extends Model
{

    protected $table='campaign_countdown_summery_tbl';

    protected $fillable = [
        'countdown_date',
        'countdown_campaign_id',
        'countdown_requester_id',
        'countdown_requester_mobile',
        'total_participate',
        'total_field_participate',
        'total_individual_participate',
        'total_anonymous_participate',
        'total_assign_surveyer',
        'countdown_campaign_start_date',
        'countdown_campaign_end_date',
        'countdown_campaign_target',
        'countdown_summery_status',
        'created_by',
        'updated_by'
    ];

    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent($count)
    {
        $data = CampaignCountdownSummery::where('earn_paid_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }
    
}
