<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TemplateCategory extends Model
{
    
    protected $table='template_category_tbl';

    protected $fillable = [
        'template_category_name',
        'template_category_name_slug',
        'template_category_status',
        'template_created_by',
        'template_updated_by'
    ];

    /**
     * get all active content.
     *
     * @return mixed
     */
    public static function getAllActiveContent()
    {
        $data = TemplateCategory::where('template_category_status',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }
}
