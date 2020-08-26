<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SubscribeModel extends Model
{
	
    protected $table='subscriber_mail_tbl';

    protected $fillable = [
        'subscriber_date',
        'subscriber_email',
        'subscriber_status',
        'created_by',
        'updated_by'
    ];
    
    /**
     * get all content.
     *
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = SubscribeModel::where('subscriber_status',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }
}
