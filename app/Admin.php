<?php

namespace App;
use Image;
use Illuminate\Database\Eloquent\Model;
use PHPMailer\PHPMailer;

class Admin extends Model
{
    

    /**
     * Upload user image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function UserImageUpload($img_location, $email, $img_ext)
    {
        $filename  = $email.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext;
        if (!file_exists('images/user/admin/small/')) {
            mkdir('images/user/admin/small/', 0777, true);
        }
        $path2 = 'images/user/admin/small/' . $filename;
        Image::make($img_location)->resize(150, 150)->save($path2);
        return Request()->root().'/'.$path2;
    }


    /**
     * Upload common image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function CommonImageUpload($img_location, $img_ext_wide, $image_type, $name)
    {
        $filename  = $name.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext_wide;
        if (!file_exists('images/survey/'.$image_type.'/small/')) {
            mkdir('images/survey/'.$image_type.'/small/', 0777, true);
        }
        $path2 = 'images/survey/'.$image_type.'/small/' . $filename;
        Image::make($img_location)->save($path2);
        return Request()->root().'/'.$path2;
    }


    /**
     * Upload campaign image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function campaignImageUpload($img_location, $img_ext_wide, $image_type, $name)
    {
        $filename  = $name.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext_wide;
        if (!file_exists('images/survey/'.$image_type.'/small/')) {
            mkdir('images/survey/'.$image_type.'/small/', 0777, true);
        }
        $path2 = 'images/survey/'.$image_type.'/small/' . $filename;
        Image::make($img_location)->resize(480, 270)->save($path2);
        return $path2;
    }


    /**
     * Upload category image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function CategoryImageUpload($img_location, $img_ext_wide, $image_type, $name)
    {
        $filename  = $name.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext_wide;
        if (!file_exists('images/survey/'.$image_type.'/small/')) {
            mkdir('images/survey/'.$image_type.'/small/', 0777, true);
        }
        $path2 = 'images/survey/'.$image_type.'/small/' . $filename;
        Image::make($img_location)->resize(150, 150)->save($path2);

        return $path2;
    }



    /**
     * Upload question image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function QuestionImageUpload($img_location, $img_ext_wide, $question_title_slug)
    {
        $filename  = 'question_image'.'-'.time().'-'.rand(1111111,9999999).'.jpg';
        if (!file_exists('images/question/small/')) {
            mkdir('images/question/small/', 0777, true);
        }
        $path2 = 'images/question/small/'.$filename;
        Image::make($img_location)->save($path2);
        return Request()->root().'/'.$path2;
    }

    /**
     * Upload question option image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function QuestionOptionImageUpload($img_location, $img_ext_wide)
    {
        $filename  = 'question_option_image'.'-'.time().'-'.rand(1111111,9999999).'.jpg';
        if (!file_exists('images/question/option/')) {
            mkdir('images/question/option/', 0777, true);
        }
        $path2 = 'images/question/option/'.$filename;
        Image::make($img_location)->resize(150, 150)->save($path2);
        return Request()->root().'/'.$path2;
    }

    /**
     * Upload image_teaser
     *
     * @param string $img_location, $keywords_type, $img_ext
     * @return user image_teaser.
     * $category=album category/content category etc.
     */
    public static function poster_image($img_location, $keywords_type, $img_ext,$category)
    {
        $filename  = $keywords_type.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext;
        if($category=="album content"){
            if (!file_exists('poster-image/surveyer/')) {
                mkdir('poster-image/surveyer/', 0777, true);
            }
            $path = 'poster-image/surveyer/'.$filename;
        }
        if($category=="album"){
            if (!file_exists('poster-image/album/')) {
                mkdir('poster-image/album/', 0777, true);
            }
            $path = 'poster-image/album/'.$filename;
        }
        \Image::make($img_location)->save($path);
        return Request()->root().'/'.$path;
    }



    public static function multiArraySerach($search,$search_key,$array){

        foreach ($array as $key => $value) {
            if ($value[$search_key] == $search) {
                return $search;
            }
        }
        return null;
    }



    /********************************************
    ## AppProfileImageUpload
    *********************************************/

    public static function AppProfileImageUpload($FILE,$name_slug){

       try{
            $file = $FILE["user_profile_image"]['tmp_name'];

            $ext = explode('.',$FILE['user_profile_image']['name']);
            $file_ext   = array('jpg','png','gif','bmp','JPG','jpeg');
            $post_ext   = end($ext);
            $photo_name = explode(' ', trim(strtolower($FILE['user_profile_image']['name'])));
            $photo_name = implode('_', $photo_name);
            $photo_type = $FILE['user_profile_image']['type'];
            $photo_size = $FILE['user_profile_image']['size'];
            $photo_tmp  = $FILE['user_profile_image']['tmp_name'];
            $photo_error= $FILE['user_profile_image']['error'];
        
            if( in_array($post_ext,$file_ext) && ($photo_error == 0 )){

                $filename  = $name_slug.'-'.time().'-'.rand(1111111,9999999).'.'.$post_ext;

            /*directory create*/
            if (!file_exists('images/user/userprofile/'))
               mkdir('images/user/userprofile/', 0777, true);

            $path = public_path('images/user/userprofile/' . $filename);
            \Image::make($file)->resize(150, 150)->save($path);


            $user_profile_image=$filename;
            return Request()->root().'/'.$user_profile_image;

            }

        }catch(\Exception $e){

             $response["errors"]= [
                "statusCode"=> 501,
                "errorMessage"=> $e->getMessage(),
                "serverReferenceCode"=> date('Y-m-d H:i:s'),
            "file_system" =>$FILE,
            ];


            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            \App\System::ErrorLogWrite($message);
           
            return \Response::json($response);
        }

    }



    /**
     * Upload Slider image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function sliderImageUpload($img_location, $img_ext_wide, $name)
    {
        $filename  = $name.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext_wide;
        if (!file_exists('images/survey/slider/')) {
            mkdir('images/survey/slider/', 0777, true);
        }
        $path2 = 'images/survey/slider/' . $filename;
        Image::make($img_location)->resize(325, 183)->save($path2);

        return Request()->root().'/'.$path2;
    }


    /**
     * Upload News image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function newsImageUpload($img_location, $img_ext_wide, $name)
    {
        $filename  = $name.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext_wide;
        if (!file_exists('images/survey/news/')) {
            mkdir('images/survey/news/', 0777, true);
        }
        $path2 = 'images/survey/news/' . $filename;
        Image::make($img_location)->resize(480, 270)->save($path2);

        return Request()->root().'/'.$path2;
    }


    /********************************************
    ## AWS Mail
    *********************************************/
    public static function AWSMail($user_mail,$subject,$text){

        $now = date('Y-m-d H:i:s');
        // $user_mail= isset($_GET['user_mail']) ? $_GET['user_mail'] : '';
        $mail             = new PHPMailer\PHPMailer(); // create a n
        $mail->IsSMTP();
        $mail->SMTPDebug  = 1; // debugging: 1 = errors and messages, 2 = messages only
        $mail->SMTPAuth   = true; // authentication enabled
        $mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for Gmail
        $mail->Host       = "email-smtp.ap-south-1.amazonaws.com";
        $mail->Port       = 465; // or 587
        $mail->IsHTML(true);
        $mail->Username = "AKIAZ2MLFHMUVF5B6EER";
        $mail->Password = "BOqG70jAzuV/WQS+DTNbR4kniKPhGrc1NcQ1kLszH31L";
        $mail->SetFrom("test@surveylancer.com", 'Surveylancer');
        $mail->Subject = $subject;
        $mail->Body    = $text;
        $mail->AddAddress($user_mail);
        $success = $mail->Send();
        if ($success) {
            return 1;
        } else {
            return 0;
        }
    }


    /**
     * Upload Partner image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function partnerImageUpload($img_location, $img_ext_wide, $name)
    {
        $filename  = $name.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext_wide;
        if (!file_exists('images/survey/partner/')) {
            mkdir('images/survey/partner/', 0777, true);
        }
        $path2 = 'images/survey/partner/' . $filename;
        Image::make($img_location)->resize(150, 150)->save($path2);

        return Request()->root().'/'.$path2;
    }


    /**
     * Upload Slider Web image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function sliderWebImageUpload($img_location, $img_ext_wide, $name)
    {
        $filename  = $name.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext_wide;
        if (!file_exists('images/survey/slider/web/')) {
            mkdir('images/survey/slider/web/', 0777, true);
        }
        $path2 = 'images/survey/slider/web/' . $filename;
        Image::make($img_location)->resize(1520, 500)->save($path2);

        return Request()->root().'/'.$path2;
    }


    /**
     * Upload user image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function ApiUserImageUpload($img_location, $mobile, $img_ext)
    {
        $filename  = $mobile.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext;
        if (!file_exists('images/user/userprofile/')) {
            mkdir('images/user/userprofile/', 0777, true);
        }
        $path2 = 'images/user/userprofile/' . $filename;
        Image::make($img_location)->resize(150, 150)->save($path2);
        return $path2;
    }



    /**
     * Upload bank logo.
     *
     * @param string $img_location, $slug, $img_ext
     * @return bank logo image.
     */
    public static function CpvBankLogoUpload($img_location, $img_ext_wide, $image_type, $name)
    {
        $filename  = $name.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext_wide;
        if (!file_exists('images/cpv/'.$image_type)) {
            mkdir('images/cpv/'.$image_type, 0777, true);
        }
        $path2 = 'images/cpv/'.$image_type.'/'.$filename;
        Image::make($img_location)->resize(150, 150)->save($path2);

        return $path2;
    }
}
