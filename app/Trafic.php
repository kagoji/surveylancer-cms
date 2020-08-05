<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Trafic extends Model
{

    protected $table='trafic_tbl';

    protected $fillable = [
        'publisher_id',
        'click_id',
        'publisher_campaign_id',
        'publisher_msisdn',
        'click_date',
        'click_status'
    ];


    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = Trafic::orderBy('id','desc')->get();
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
        $data = Trafic::where('partner_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }
}
