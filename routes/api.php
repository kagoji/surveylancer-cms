<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

/*################
### App V1
##################*/

Route::group(['prefix' => 'app/v1','middleware' => ['api']], function() {
    #AppTokenReset
    Route::get('/appTokenReset', array('as'=>'AppTokenReset', 'uses'=>'Api\SurveyAppAuthApiController@appTokenRegenerate'));
});



Route::group(['prefix' => 'app/v1','middleware' => ['api','appToken']], function() {

    #ParticipateAccess Token
    Route::get('/getAccessToken', array('as'=>'ParticipateGetToken', 'uses'=>'Api\SurveyAppAuthApiController@particiapteGetAccessTokenV2'));
    #RefreshToken
    //Route::get('/refreshToken', array('as'=>'RefreshToken', 'uses'=>'Api\SurveyAppAuthApiController@getRefreshToken'));


    #Login
    Route::post('/user/login', array('as'=>'User Authentication', 'uses'=>'Api\SurveyAppAuthApiController@appUserAuthentication'));
    Route::post('/user/otp-send', array('as'=>'User OTP Send', 'uses'=>'Api\SurveyAppAuthApiController@appUserMobileOTPSend'));
    Route::post('/user/otp-verify', array('as'=>'User OTP Verify', 'uses'=>'Api\SurveyAppAuthApiController@appUserMobileOTPVerify'));

    #ForgetPassword
    Route::post('/user/forget/otp-send', array('as'=>'User Forget OTP Send', 'uses'=>'Api\SurveyAppAuthApiController@appUserForgetMobileOTPSend'));
    Route::post('/user/forget/otp-verify', array('as'=>'User Forget OTP Verify', 'uses'=>'Api\SurveyAppAuthApiController@appUserForgetMobileOTPVerify'));
    Route::post('/user/forget/password/reset', array('as'=>'User Forget Password Reset', 'uses'=>'Api\SurveyAppAuthApiController@appUserForgetPasswordReset'));

    #Participate
    Route::post('/signup-participate', array('as'=>'Participate Registration', 'uses'=>'Api\SurveyAppAuthApiController@appParticipateRegistration'));

    #Participate
    Route::post('/signup-surveyer', array('as'=>'Surveyer Registration', 'uses'=>'Api\SurveyAppAuthApiController@appSurveyorRegistration'));

    #AccessTOken
    Route::group(['middleware' => 'accessToken'], function () {

        /*################
        ### Common App V1
        ##################*/

        #Logout
        Route::get('/user/logout', array('as'=>'Logout', 'uses'=>'Api\SurveyAppAuthApiController@appUserProfileLogout'));

        #Profile
        Route::post('/profile-image/upload', array('as'=>'Profile Image Upload', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appUserProfileImageUpload'));

        #categorySurveyList
        Route::get('/category/survey-{category_id}/list', array('as'=>'Category Survey List', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appParticipateCategorySurveyList'));

        #HistoryList
        Route::get('/history/list', array('as'=>'Survey Participate History List', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appUserParticipateHistoryList'));

        #HistoryList
        Route::get('/history/details/{campaign_id}', array('as'=>'Survey Participate History Details', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appUserParticipateHistoryDetails'));

        #RewardList
        Route::get('/reward/list', array('as'=>'Survey Reward List', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appUserRewardList'));

        #RewardHistoryList
        Route::get('/reward-claim/history/list', array('as'=>'Survey Reward List', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appUserRewardClaimHistory'));

        #RewardClaim
        Route::post('/reward-claim/{gift_id}', array('as'=>'Survey Reward Claim', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appUserRewardClaimRequestSubmit'));
        
        #GetSurveyCampaignQuestion
        //Route::get('/survey/campaign-{campaign_id}/question', array('as'=>'Survey Campaign Question', 'uses'=>'Api\SurveyAppCommonApiController@appSurveyCampaignQuestion'));
        //Route::post('/survey/campaign-{campaign_id}/question/answer', array('as'=>'Survey Campaign Question Answer', 'uses'=>'Api\SurveyAppCommonApiController@appSurveyCampaignQuestionAnswerSubmit'));
        Route::post('/survey/audio/question', array('as'=>'Survey Campaign Audio Question', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appSurveyCampaignAudioQuestionAnswerSubmit'));

        #v2
        Route::get('/survey/campaign-{campaign_id}/question', array('as'=>'Survey Campaign Question', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appSurveyCampaignQuestion'));
        Route::post('/survey/campaign-{campaign_id}/question/answer', array('as'=>'Survey Campaign Question Answer', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appSurveyCampaignQuestionAnswerSubmit'));


        #NotificationList
        Route::get('/notificatio/list', array('as'=>'Notification List', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appUserNotificationList'));


      /*##########################
        ### Participate App V1
        ##########################*/
        #ParticipateRoute
        Route::group(['prefix' => '/participate'], function() {

            #RefreshToken
            Route::get('/refreshToken', array('as'=>'RefreshToken', 'uses'=>'Api\SurveyAppParticipateApiController@getRefreshToken'));

    
            #HomePage
            Route::get('/home', array('as'=>'Participate Home', 'uses'=>'Api\SurveyAppParticipateApiController@appParticipateHome'));

            #Profile
            Route::get('/profile', array('as'=>'Profile', 'uses'=>'Api\SurveyAppParticipateApiController@appParticipateProfile'));

            #ProfileUpdate
            Route::post('/profile/update', array('as'=>'Surveyer Profile Update', 'uses'=>'Api\SurveyAppParticipateApiController@appParticipateProfileUpdate'));

           
            
        });

      /*########################
        ### Surveyer App V1
        ########################*/
        #SurveyerRoute
        Route::group(['prefix' => '/surveyer'], function() {

            #RefreshToken
            Route::get('/refreshToken', array('as'=>'RefreshToken', 'uses'=>'Api\SurveyAppSurveyorApiController@getRefreshToken'));

            #HomePage
            Route::get('/home', array('as'=>'Surveyer Home', 'uses'=>'Api\SurveyAppSurveyorApiController@appSurveyorHome'));

            #Profile
            Route::get('/profile', array('as'=>'Profile', 'uses'=>'Api\SurveyAppSurveyorApiController@appSurveyerProfile'));
            
            #ProfileUpdate
            Route::post('/profile/update', array('as'=>'Surveyer Profile Update', 'uses'=>'Api\SurveyAppSurveyorApiController@appSurveyerProfileUpdate'));

            #AssignHistoryList
            Route::get('/assign-history/list', array('as'=>'Surveyer Assign History List', 'uses'=>'Api\SurveyAppSurveyorApiController@appSurveyerAssignHistoryList'));

            #AssignHistoryListDetails
            Route::get('/assign-history/details/{campaign_id}', array('as'=>'Surveyer Assign History Details', 'uses'=>'Api\SurveyAppSurveyorApiController@appSurveyerAssignHistoryDetails'));
        
            #AssignCampaignParticipationAdd
            Route::post('/assign-campaign/campaign-{campaign_id}/participate-info/add', array('as'=>'Surveyer Assign Campaign ParticipateInfo Add', 'uses'=>'Api\SurveyAppSurveyorApiController@appSurveyerAssignCampaignParticipateInfoAdd'));

            #AssignCampaignParticipationQuestion
            Route::get('/assign-campaign/campaign-{campaign_id}/participate-{participate_id}/question', array('as'=>'Surveyer Assign Campaign Participate Question', 'uses'=>'Api\SurveyAppSurveyorApiController@appSurveyerAssignCampaignParticipateQuestion'));

            Route::post('/assign-campaign/campaign-{campaign_id}/participate-{participate_id}/question/answer', array('as'=>'Surveyer Assign Campaign Participate Question Answer', 'uses'=>'Api\SurveyAppSurveyorApiController@appSurveyerAssignCampaignParticipateQuestionAnswerSubmit'));


        
        });




    });
});


Route::group(['prefix' => '/v1','middleware' => ['api']], function() {


    #Token
    Route::get('/getAccessToken', array('as'=>'GetToken', 'uses'=>'ApiController@GetAccessToken'));
    #MSISDN CHECK
    Route::get('/getMSISDN', array('as'=>'getMSISDN', 'uses'=>'ApiController@GetMSISDN'));

	Route::get('getdata',function (){
        echo "Hello API";
    });


	Route::group(['middleware' => 'jwt-auth'], function () {


	   	Route::get('hello',function (){
	        echo "Hello All";
	    });

        

        Route::post('/surveyLogin', array('as'=>'Surveyer Or Requester Login', 'uses'=>'ApiController@surveyLogin'));

        Route::post('/otpSend', array('as'=>'OTP Send', 'uses'=>'ApiController@otpSend'));

        Route::post('/participateRegistration', array('as'=>'Participate Registration', 'uses'=>'ApiController@participateRegistration'));

    	Route::post('/participateProfileUpdate', array('as'=>'Participate Update', 'uses'=>'ApiController@participateProfileUpdate'));

    	Route::post('/getParticipateInfo', array('as'=>'Get Participate Info', 'uses'=>'ApiController@getParticipateInfo'));

        Route::post('/getCampaignDetails', array('as'=>'Get Campaign Details', 'uses'=>'ApiController@getCampaignDetails'));



        Route::post('/getCampaignInfo', array('as'=>'Get Campaign Info', 'uses'=>'ApiController@getCampaignInfo'));//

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

        Route::post('/RequesterCampaignList', array('as'=>'Requester Campaign And Payment List', 'uses'=>'ApiController@RequesterCampaignList'));

    	Route::post('/requesterAllContentCountdown', array('as'=>'Requester All Content Countdown', 'uses'=>'ApiController@requesterAllContentCountdown'));

    	Route::post('/getRequesterAllSingleQuestionAnswer', array('as'=>'Requester All Single Question Answer', 'uses'=>'ApiController@getRequesterAllSingleQuestionAnswer')); //

        Route::post('/anonymousQuestionAnswerStore', array('as'=>'Anonymous Question Answer Store', 'uses'=>'ApiController@anonymousQuestionAnswerStore'));



        Route::post('/userImageUpload', array('as'=>'User Image Upload', 'uses'=>'ApiController@userImageUpload'));

        Route::post('/userIndentify', array('as'=>'User Identify', 'uses'=>'ApiController@userIndentify'));

        Route::post('/getCampaignQuestionPointByParticipate', array('as'=>'Campaign Question Point By Participate', 'uses'=>'ApiController@getCampaignQuestionPointByParticipate'));

        Route::post('/getParticipateLevel', array('as'=>'Participate Level', 'uses'=>'ApiController@getParticipateLevel'));



	});

});



Route::group(['prefix' => '/v2','middleware' => ['api']], function() {


    #Token
    Route::get('/getAccessToken', array('as'=>'GetToken', 'uses'=>'ApiControllerV2@GetAccessToken'));
    #MSISDN CHECK
    Route::get('/getMSISDN', array('as'=>'getMSISDN', 'uses'=>'ApiControllerV2@GetMSISDN'));

    Route::get('getdata',function (){
        echo "Hello API";
    });


    Route::group(['middleware' => 'jwt-auth'], function () {


        Route::post('hello',function (){
            echo "Hello All";
        });

        

        Route::post('/surveyLogin', array('as'=>'Surveyer Or Requester Login', 'uses'=>'ApiControllerV2@surveyLogin'));

        Route::post('/otpSend', array('as'=>'OTP Send', 'uses'=>'ApiControllerV2@otpSend'));

        Route::post('/otpVerify', array('as'=>'OTP Verify', 'uses'=>'ApiControllerV2@otpVerify'));

        Route::post('/participateRegistration', array('as'=>'Participate Registration', 'uses'=>'ApiControllerV2@participateRegistration'));

        Route::post('/participateProfileUpdate', array('as'=>'Participate Update', 'uses'=>'ApiControllerV2@participateProfileUpdate'));

        Route::post('/getParticipateInfo', array('as'=>'Get Participate Info', 'uses'=>'ApiControllerV2@getParticipateInfo'));

        Route::post('/getCampaignDetails', array('as'=>'Get Campaign Details', 'uses'=>'ApiControllerV2@getCampaignDetails'));



        Route::post('/getCampaignInfo', array('as'=>'Get Campaign Info', 'uses'=>'ApiControllerV2@getCampaignInfo'));//

        Route::post('/participateQuestionInfo', array('as'=>'Get Participate Question Info', 'uses'=>'ApiControllerV2@participateQuestionInfo')); //

        Route::post('/getParticipateQuestionInfo', array('as'=>'Get Participate Question Info', 'uses'=>'ApiControllerV2@getParticipateQuestionInfo')); //



        Route::post('/getCampaignQuestionInfo', array('as'=>'Get Campaign Question Info', 'uses'=>'ApiControllerV2@getCampaignQuestionInfo'));

        Route::post('/matrixQuestionInfo', array('as'=>'Get Matrix Question Info', 'uses'=>'ApiControllerV2@matrixQuestionInfo'));

        Route::post('/participateQuestionAnswerStore', array('as'=>'Participate Question Answer Store', 'uses'=>'ApiControllerV2@participateQuestionAnswerStore'));

        Route::post('/getCampaignParticipateInfo', array('as'=>'Get Campaign Participate Info', 'uses'=>'ApiControllerV2@getCampaignParticipateInfo'));

        Route::post('/getParticipateQuestionAnswerInfo', array('as'=>'Get Participate Question Answer Info', 'uses'=>'ApiControllerV2@getParticipateQuestionAnswerInfo'));





        Route::post('/surveyerRegistration', array('as'=>'Surveyer Registration', 'uses'=>'ApiControllerV2@surveyerRegistration'));

        Route::post('/surveyerUpdate', array('as'=>'Surveyer Update', 'uses'=>'ApiControllerV2@surveyerUpdate'));

        Route::post('/getSurveyerInfo', array('as'=>'Get Surveyer Info', 'uses'=>'ApiControllerV2@getSurveyerInfo'));

        Route::post('/getSurveyerCampaignInfo', array('as'=>'Get Surveyer Campaign Info', 'uses'=>'ApiControllerV2@getSurveyerCampaignInfo'));

        Route::post('/surveyerParticipateAddAndAssign', array('as'=>'Surveyer Participate Add And Assign', 'uses'=>'ApiControllerV2@surveyerParticipateAddAndAssign'));

        Route::post('/QuestionAnswerStore', array('as'=>'Question Answer Store', 'uses'=>'ApiControllerV2@QuestionAnswerStore'));

        Route::post('/getSurveyerPaymentInfo', array('as'=>'Get Surveyer Payment Info', 'uses'=>'ApiControllerV2@getSurveyerPaymentInfo'));

        Route::post('/getSurveyerAllContentCountdown', array('as'=>'Get Surveyer All Contenrt Countdown', 'uses'=>'ApiControllerV2@getSurveyerAllContentCountdown'));

        Route::post('/getSurveyerQuestionAnswerList', array('as'=>'Get Surveyer Question Answer List', 'uses'=>'ApiControllerV2@getSurveyerQuestionAnswerList'));




        Route::post('/getAllSingleQuestionAnswer', array('as'=>'Get All Single Question Answer', 'uses'=>'ApiControllerV2@getAllSingleQuestionAnswer')); //

        Route::post('/getCampaignFirstQuestionInfo', array('as'=>'Get Campaign First Question Info', 'uses'=>'ApiControllerV2@getCampaignFirstQuestionInfo')); //

        Route::post('/mainQuestionAnswerStore', array('as'=>'Main Question Answer Store', 'uses'=>'ApiControllerV2@mainQuestionAnswerStore')); //




        Route::post('/requesterRegistration', array('as'=>'Requester Registration', 'uses'=>'ApiControllerV2@requesterRegistration'));

        Route::post('/requesterUpdate', array('as'=>'Requester Registration', 'uses'=>'ApiControllerV2@requesterUpdate'));

        Route::post('/getRequesterInfo', array('as'=>'Requester Info', 'uses'=>'ApiControllerV2@getRequesterInfo'));

        Route::post('/RequesterCampaignList', array('as'=>'Requester Campaign And Payment List', 'uses'=>'ApiControllerV2@RequesterCampaignList'));

        Route::post('/requesterAllContentCountdown', array('as'=>'Requester All Content Countdown', 'uses'=>'ApiControllerV2@requesterAllContentCountdown'));

        Route::post('/getRequesterAllSingleQuestionAnswer', array('as'=>'Requester All Single Question Answer', 'uses'=>'ApiControllerV2@getRequesterAllSingleQuestionAnswer')); //

        Route::post('/anonymousQuestionAnswerStore', array('as'=>'Anonymous Question Answer Store', 'uses'=>'ApiControllerV2@anonymousQuestionAnswerStore'));



        Route::post('/userImageUpload', array('as'=>'User Image Upload', 'uses'=>'ApiControllerV2@userImageUpload'));

        Route::post('/userIndentify', array('as'=>'User Identify', 'uses'=>'ApiControllerV2@userIndentify'));

        Route::post('/getCampaignQuestionPointByParticipate', array('as'=>'Campaign Question Point By Participate', 'uses'=>'ApiControllerV2@getCampaignQuestionPointByParticipate'));

        Route::post('/getParticipateLevel', array('as'=>'Participate Level', 'uses'=>'ApiControllerV2@getParticipateLevel'));





        Route::post('/getCategoryInfo', array('as'=>'Get Category Info', 'uses'=>'ApiControllerV2@getCategoryInfo'));

        Route::post('/getCategoryCampaignInfo', array('as'=>'Get Category Campaign Info', 'uses'=>'ApiControllerV2@getCategoryCampaignInfo'));

        Route::post('/getCampaignSliderInfo', array('as'=>'Get Campaign Slider Info', 'uses'=>'ApiControllerV2@getCampaignSliderInfo'));

        Route::post('/getGiftInfo', array('as'=>'Get Gift Info', 'uses'=>'ApiControllerV2@getGiftInfo'));

        Route::post('/getParticipateGiftClaim', array('as'=>'Get Gift Claim Info', 'uses'=>'ApiControllerV2@getParticipateGiftClaim'));

        Route::post('/getParticipateGiftHistory', array('as'=>'Get Gift History Info', 'uses'=>'ApiControllerV2@getParticipateGiftHistory'));

        Route::post('/getPushHistory', array('as'=>'Get Push History Info', 'uses'=>'ApiControllerV2@getPushHistory'));


        Route::post('/getInGeneralCampaignInfo', array('as'=>'Get In General Campaign Info', 'uses'=>'ApiControllerV2@getInGeneralCampaignInfo'));

        Route::post('/getParticipateJoinPointInfo', array('as'=>'Get Participate Join Point Info', 'uses'=>'ApiControllerV2@getParticipateJoinPointInfo'));


        Route::post('/passwordChange', array('as'=>'Password Change', 'uses'=>'ApiControllerV2@passwordChange'));

        #requester
        Route::post('/requesterLogin', array('as'=>'Requester Login', 'uses'=>'RequesterApiController@requesterLogin'));
        Route::post('/getRequesterCampaignInfo', array('as'=>'Get Requester Campaign Info', 'uses'=>'RequesterApiController@getRequesterCampaignInfo'));
        Route::post('/getRequesterCampaignQuestionInfo', array('as'=>'Get Requester Campaign Question Info', 'uses'=>'RequesterApiController@getRequesterCampaignQuestionInfo'));
        Route::post('/kioskPerticipateAdd', array('as'=>'kiosk Perticipate Add', 'uses'=>'RequesterApiController@kioskPerticipateAdd'));
        Route::post('/kioskQuestionAnswerStore', array('as'=>'Kiosk Question Answer Store', 'uses'=>'RequesterApiController@kioskQuestionAnswerStore'));

        #SurveyQuestionURLGenerate
        Route::post('/get-survey-question-url',array('as'=>'Get Survey Question Url', 'uses'=>'ApiControllerV2@getSurveyQuestionUrl'));

    });


        Route::post('/getNewsInfo', array('as'=>'News Info', 'uses'=>'ApiControllerV2@getNewsInfo'));

        Route::post('/getSliderInfo', array('as'=>'Slider Info', 'uses'=>'ApiControllerV2@getSliderInfo'));

        Route::post('/getHomeDetailsInfo', array('as'=>'Home Details Info', 'uses'=>'ApiControllerV2@getHomeDetailsInfo'));

        #TraficSummeryAdd
        Route::get('/trafic/summery', array('as'=>'Trafic Summery', 'uses'=>'AdminPartnerController@traficAddSummery'));

        Route::post('/webUserImageUpload', array('as'=>'User Image Upload', 'uses'=>'ApiControllerV2@webUserImageUpload'));

        Route::post('/testuserImageUpload', array('as'=>'User Image Upload', 'uses'=>'ApiControllerV2@testuserImageUpload'));

        Route::post('/subscribeEmail', array('as'=>'Subscribe Email', 'uses'=>'ApiControllerV2@subscribeEmail'));

        Route::post('/requirementInfo', array('as'=>'Requirement Info', 'uses'=>'ApiControllerV2@requirementInfo'));


        Route::get('/test', array('as'=>'Kiosk Question Answer Store', 'uses'=>'RequesterApiController@test'));


        // Route::post('/kioskParticipateAddInCampaign', array('as'=>'Participate Assign In Campaign', 'uses'=>'RequesterApiController@kioskParticipateAddInCampaign'));

        Route::post('/kioskAudioQuestionAnswerStore', array('as'=>'Audio Question Answer Store', 'uses'=>'RequesterApiController@kioskAudioQuestionAnswerStore'));
        Route::post('/anonymousKioskAudioQuestionAnswerStore', array('as'=>'Anonymous Audio Question Answer Store', 'uses'=>'RequesterApiController@anonymousKioskAudioQuestionAnswerStore'));

        Route::post('/getConditionalCampaignQuestionInfo', array('as'=>'Get Conditional Campaign Question Info', 'uses'=>'ConditionalQuestionDetailsController@getConditionalCampaignQuestionInfo'));
        Route::post('/getConditionalSingleQuestionInfo', array('as'=>'Get Conditional Single Question Info', 'uses'=>'ConditionalQuestionDetailsController@getConditionalSingleQuestionInfo'));

        Route::post('/multipleQuestionAnswerInfo', array('as'=>'Multiple Question Answer Info', 'uses'=>'ApiControllerV2@multipleQuestionAnswerInfo'));


        


});

Route::group(['prefix' => '/v3','middleware' => ['api']], function() {


        Route::get('/getNewsInfo', array('as'=>'News Info', 'uses'=>'ApiControllerV2@getNewsInfo'));

        Route::get('/getSliderInfo', array('as'=>'Slider Info', 'uses'=>'ApiControllerV2@getSliderInfo'));

        Route::get('/getHomeDetailsInfo', array('as'=>'Home Details Info', 'uses'=>'ApiControllerV2@getHomeDetailsInfo'));

        Route::get('/requirementInfo', array('as'=>'Requirement Info', 'uses'=>'ApiControllerV2@requirementInfo'));

        Route::get('/getCampaignDetails', array('as'=>'Get Campaign Details', 'uses'=>'ApiControllerV2@getCampaignDetails'));

});

