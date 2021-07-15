<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReportOptionDetails extends Model
{

    protected $table='report_option_details_tbl';

    protected $fillable = [
        'option_details_question_id',
        'option_details_question_title',
        'option_details_option',
        'option_details_option_title',
        'option_details_answer_count',
        'question_answer_anonymous_count',
        'option_details_age',
        'option_details_profession',
        'option_details_gender',
        'option_details_location',
        'option_details_status',
        'option_details_created_by',
        'option_details_updated_by',
    ];
    /**
     * get all content.
     *
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = ReportOptionDetails::orderBy('id','desc')->get();
        return $data;
    }
}
