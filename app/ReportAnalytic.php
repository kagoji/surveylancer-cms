<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReportAnalytic extends Model
{

    protected $table='report_analytic_tbl';

    protected $fillable = [
        'analytic_report_campaign_id',
        'analytic_report_campaign_title',
        'analytic_report_details_question_id',
        'analytic_report_details_question_title',
        'analytic_report_is_nps',
        'analytic_report_nps_value',
        'analytic_report_nps_percent_value',
        'analytic_report_nps_detractors',
        'analytic_report_nps_passives',
        'analytic_report_nps_promoters',
        'analytic_report_is_ces',
        'analytic_report_ces_value',
        'analytic_report_ces_difficult',
        'analytic_report_ces_moderate',
        'analytic_report_ces_easy',
        'analytic_report_is_csat',
        'analytic_report_csat_value',
        'analytic_report_status',
        'analytic_report_created_by',
        'analytic_report_updated_by',
    ];
    
    /**
     * get all content.
     *
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = ReportAnalytic::orderBy('id','desc')->get();
        return $data;
    }
}
