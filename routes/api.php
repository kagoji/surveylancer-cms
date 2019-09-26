<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::group(['prefix' => '/v1','middleware' => ['api']], function() {


    #Token
    Route::get('/getAccessToken', array('as'=>'GetToken', 'uses'=>'ApiController@GetAccessToken'));
    #MSISDN CHECK
    Route::get('/getMSISDN', array('as'=>'getMSISDN', 'uses'=>'ApiController@GetMSISDN'));

	Route::get('getdata',function (){
        echo "Hello API";
    });

    Route::post('/imageupload', array('as'=>'image upload', 'uses'=>'ApiController@GetPhoto'));


    Route::post('imagedata',function (){


            $path =date('Y_m_d_H_is').".jpg";
            $requesinfo = \Request::input('requestinfo');
            $image = $requesinfo['user_profile_image'];

            $actualpath = url('/images/user/userprofile/').$path;
            $ifp = fopen('$actualpath', 'wb' );
        
            $effect = file_put_contents($path,base64_decode($image));
            fclose( $ifp ); 
            echo "Successfully Uploaded";

            /*$path =date('Y_m_d_H_is');

            $participate_name_slug="hello";

            $source = "https://image.shutterstock.com/image-photo/bright-spring-view-cameo-island-600w-1048185397.jpg"; 
            $source = "http://localhost/home/tarik/Desktop/Ramadan-1.jpg"; 

            $dest = "images/userprofile/surveyer/";
            if (!file_exists($dest)) {
                mkdir($dest, 0777, true);
            }

            $dest = "images/userprofile/surveyer/";
            $dest .= "/".$participate_name_slug."-".$path.".jpg";

            $file_ext = array('jpg','png','gif','bmp','JPG','jpeg');

            $infoPath =pathinfo(public_path($source));
            $extension = $infoPath['extension'];
            $size = getimagesize($source);
            list($width, $height, $type, $attr)= getimagesize($source);

            if(! in_array($extension, $file_ext) ){
              return null;
            }

            if(($width >=600) &&($height >=600) ){
              return null;
            }

            copy($source, $dest);

        return $dest;*/
    });


	Route::group(['middleware' => 'jwt-auth'], function () {
        

	   	Route::post('hello',function (){
	        echo "Hello All";
	    });

	   	Route::post('getdata',function (){
	        echo "Hello API";
	    });



        Route::post('/surveyLogin', array('as'=>'Surveyer Or Requester Login', 'uses'=>'ApiController@surveyLogin'));

        Route::post('/participateRegistration', array('as'=>'Participate Registration', 'uses'=>'ApiController@participateRegistration'));

    	Route::post('/participateProfileUpdate', array('as'=>'Participate Update', 'uses'=>'ApiController@participateProfileUpdate'));

    	Route::post('/getParticipateInfo', array('as'=>'Get Participate Info', 'uses'=>'ApiController@getParticipateInfo'));

    	Route::post('/getCampaignInfo', array('as'=>'Get Campaign Info', 'uses'=>'ApiController@getCampaignInfo'));//

        Route::post('/getCampaignDetails', array('as'=>'Get Campaign Details', 'uses'=>'ApiController@getCampaignDetails'));

        Route::post('/participateQuestionInfo', array('as'=>'Get Participate Question Info', 'uses'=>'ApiController@participateQuestionInfo')); //

        Route::post('/getParticipateQuestionInfo', array('as'=>'Get Participate Question Info', 'uses'=>'ApiController@getParticipateQuestionInfo')); //

        Route::post('/getCampaignQuestionInfo', array('as'=>'Get Campaign Question Info', 'uses'=>'ApiController@getCampaignQuestionInfo'));

        Route::post('/participateQuestionAnswerStore', array('as'=>'Participate Question Answer Store', 'uses'=>'ApiController@participateQuestionAnswerStore'));

        Route::post('/getCampaignParticipateInfo', array('as'=>'Get Campaign Participate Info', 'uses'=>'ApiController@getCampaignParticipateInfo'));

        Route::post('/getParticipateQuestionAnswerInfo', array('as'=>'Get Participate Question Answer Info', 'uses'=>'ApiController@getParticipateQuestionAnswerInfo'));







        Route::post('/surveyerRegistration', array('as'=>'Surveyer Registration', 'uses'=>'ApiController@surveyerRegistration'));

        Route::post('/surveyerUpdate', array('as'=>'Surveyer Update', 'uses'=>'ApiController@surveyerUpdate'));

        Route::post('/getSurveyerInfo', array('as'=>'Get Surveyer Info', 'uses'=>'ApiController@getSurveyerInfo'));

        Route::post('/getSurveyerCampaignInfo', array('as'=>'Get Surveyer Campaign Info', 'uses'=>'ApiController@getSurveyerCampaignInfo'));
        
        Route::post('/surveyerParticipateAddAndAssign', array('as'=>'Surveyer Participate Add And Assign', 'uses'=>'ApiController@surveyerParticipateAddAndAssign'));

        Route::post('/QuestionAnswerStore', array('as'=>'Question Answer Store', 'uses'=>'ApiController@QuestionAnswerStore'));

        Route::post('/getSurveyerPaymentInfo', array('as'=>'Get Surveyer Payment Info', 'uses'=>'ApiController@getSurveyerPaymentInfo'));

        Route::post('/getSurveyerAllContentCountdown', array('as'=>'Get Surveyer All Contenrt Countdown', 'uses'=>'ApiController@getSurveyerAllContentCountdown'));

        Route::post('/getSurveyerQuestionAnswerList', array('as'=>'Get Surveyer Question Answer List', 'uses'=>'ApiController@getSurveyerQuestionAnswerList'));






    	Route::post('/getAllSingleQuestionAnswer', array('as'=>'Get All Single Question Answer', 'uses'=>'ApiController@getAllSingleQuestionAnswer')); //

        Route::post('/getCampaignFirstQuestionInfo', array('as'=>'Get Campaign First Question Info', 'uses'=>'ApiController@getCampaignFirstQuestionInfo')); //

    	Route::post('/mainQuestionAnswerStore', array('as'=>'Main Question Answer Store', 'uses'=>'ApiController@mainQuestionAnswerStore')); //






        Route::post('/requesterRegistration', array('as'=>'Requester Registration', 'uses'=>'ApiController@requesterRegistration'));

        Route::post('/requesterUpdate', array('as'=>'Requester Registration', 'uses'=>'ApiController@requesterUpdate'));

        Route::post('/getRequesterInfo', array('as'=>'Requester Info', 'uses'=>'ApiController@getRequesterInfo'));

        Route::post('/RequesterCampaignAndPaymentList', array('as'=>'Requester Campaign And Payment List', 'uses'=>'ApiController@RequesterCampaignAndPaymentList'));

    	Route::post('/requesterAllContentCountdown', array('as'=>'Requester All Content Countdown', 'uses'=>'ApiController@requesterAllContentCountdown'));

    	Route::post('/getRequesterAllSingleQuestionAnswer', array('as'=>'Requester All Single Question Answer', 'uses'=>'ApiController@getRequesterAllSingleQuestionAnswer')); //

        Route::post('/anonymousQuestionAnswerStore', array('as'=>'Anonymous Question Answer Store', 'uses'=>'ApiController@anonymousQuestionAnswerStore'));



    	

	});

});

