<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ParticipateJoinPoint extends Model
{
    
    protected $table='participate_join_point_tbl';

    protected $fillable = [
        'point_type',
        'points',
        'date',
        'point_status'
    ];
    
    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = ParticipateJoinPoint::orderBy('id','desc')->get();
        return $data;
    }

    /**
     * get current point.
     *
     * @param int $count
     * @return mixed
     */
    public static function getCurrentPoint()
    {
        $data = ParticipateJoinPoint::orderBy('id','desc')->where('point_status','1')->first();
        return !empty($data)? $data->points : 0 ;
    }

}
