<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    
    protected $table='partner_tbl';

    protected $fillable = [
        'partner_name',
        'owner_name',
        'partner_mobile',
        'partner_email',
        'partner_tin',
        'partner_trade_lisence',
        'partner_total_campaign',
        'partner_logo',
        'partner_status',
        'partner_created_by',
        'partner_updated_by'
    ];


    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = Partner::orderBy('id','desc')->get();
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
        $data = Partner::where('partner_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }
}
