<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{

    protected $table='report_tbl';

    protected $fillable = [
        'report_campaign_id',
        'report_campaign_title',
        'survey_start_date',
        'survey_end_date',
        'total_surveyer',
        'assign_surveyer',
        'target_participant',
        'number_of_participant',
        'completaion_status',
        'valid_participant',
        'surveyer_participant',
        'individual_participant',
        'anonymous_participant',
        'hidden_participant',
        'report_status',
        'report_created_by',
        'report_updated_by',
    ];
    
    /**
     * get all content.
     *
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = Report::orderBy('id','desc')->get();
        return $data;
    }
}
