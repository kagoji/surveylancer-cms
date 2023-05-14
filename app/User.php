<?php

namespace App;

use Image;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    // protected $fillable = [
    //     'name',
    //     'name_slug',
    //     'user_type',
    //     'user_role',
    //     'user_mobile',
    //     'user_app_key',
    //     'user_imei_info',
    //     'user_profile_image',
    //     'login_status',
    //     'profile_complete_percent',
    //     'profile_complete_status',
    //     'status',
    //     'last_login',
    //     'email',
    //     'password',
    //     'partner_id'
    // ];

    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password','plain_password', 'remember_token',
    ];
    /**
     * Change login status according to $status.
     *
     * @param string $status
     * @return mixed
     */

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }


    public static function LogInStatusUpdate($status)
    {
        if(\Auth::check()){
            if($status=='login') {
                $change_status=1;
            } else {
                $change_status=0;
            }
            $loginstatuschange = \App\User::where('email',\Auth::user()->email)->update(array('login_status'=>$change_status));
            return $loginstatuschange;
        }
    }

    /**
     * Upload user image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function UserImageUpload($img_location, $mobile, $img_ext)
    {
        $filename  = $mobile.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext;
        if (!file_exists('images/user/small/')) {
            mkdir('images/user/small/', 0777, true);
        }
        $path2 = 'images/user/small/' . $filename;
        Image::make($img_location)->resize(400,400)->save($path2);
        return asset($path2);
    }


}