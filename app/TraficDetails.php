<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TraficDetails extends Model
{

    protected $table='trafic_details_tbl';

    protected $fillable = [
        'summery_date',
        'partner_id',
        'partner_campaign_id',
        'total_visitor',
        'total_sign_up',
        'trafic_details_status'
    ];

    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = TraficDetails::orderBy('id','desc')->get();
        return $data;
    }

    /**
     * get all active content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllActiveContent($count)
    {
        $data = TraficDetails::where('partner_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }
}
