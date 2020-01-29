<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    
    protected $table='category_tbl';

    protected $fillable = [
        'category_name',
        'category_name_slug',
        'category_image',
        'category_status',
        'category_created_by',
        'category_updated_by'
    ];

    /**
     * get all active content.
     *
     * @return mixed
     */
    public static function getAllActiveContent()
    {
        $data = Category::where('category_status',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }
    
}
