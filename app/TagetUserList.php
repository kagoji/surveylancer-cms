<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TagetUserList extends Model
{
    
    protected $table='taget_user_list_tbl';

    protected $fillable = [
		'target_mobile',
		'target_email',
		'target_root_user',
		'target_district',
		'target_upazila',
		'target_postcode',
		'target_occupation',
		'target_age',
		'target_blood',
		'target_religion',
		'target_gender',
		'target_school',
		'target_collage',
		'target_university',
		'target_user_company',
		'target_user_designation',
		'target_user_salary',
		'target_marital_status',
		'target_user_has_child',
		'target_status',
        'target_user_created_by',
        'target_user_updated_by'
    ];

    /**
     * get all active content.
     *
     * @return mixed
     */
    public static function getAllActiveContent()
    {
        $data = TagetUserList::where('target_status',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }
}
