<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Gift extends Model
{
    
    protected $table='gift_tbl';

    protected $fillable = [
        'gift_name',
        'gift_name_slug',
        'gift_points',
        'gift_amount',
        'gift_image',
        'gift_details',
        'gift_get',
        'gift_campaign_id',
        'is_virtual',
        'gift_status',
        'gift_created_by',
        'gift_updated_by'
    ];
    
    /**
     * get all content.
     *
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = Gift::where('gift_status',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }

    /**
     * @param  $id
     * get single content.
     *
     * @return mixed
     */
    public static function getSingleContent($id)
    {
        $data = Gift::where('gift_status',1)
            ->where('id',$id)
            ->first();
        return $data;
    }
}
