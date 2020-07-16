<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    
    protected $table='news_tbl';

    protected $fillable = [
        'news_date',
        'news_type',
        'author',
        'news_title',
        'news_details',
        'news_image',
        'news_web_image',
        'news_special',
        'news_status',
        'news_created_by',
        'news_updated_by'
    ];
    
    /**
     * get all content.
     *
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = News::where('news_status',1)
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
        $data = News::where('news_status',1)
            ->where('id',$id)
            ->first();
        return $data;
    }
    
}
