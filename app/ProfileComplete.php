<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProfileComplete extends Model
{
    
    protected $table='profile_complete_tbl';

    protected $fillable = [
        'profile_complete_title',
        'profile_complete_points',
        'profile_complete_date',
        'profile_complete_status'
    ];
    
    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = ProfileComplete::orderBy('id','desc')->get();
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
        $data = ProfileComplete::orderBy('id','desc')->where('profile_complete_status','1')->first();
        return !empty($data)? $data->profile_complete_points : 0 ;
    }
}
