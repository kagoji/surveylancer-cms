<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteSurveyerProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Jobs\TestRouteJob;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Arr;

Route::get('/york', function () {
    //return view('welcome');

    echo env('DB_DATABASE','');
});


      Route::get('all/logout',function (){
        \Auth::logout();
      });

      Route::get('/login',array('as'=>'LogIn' , 'uses' =>'SystemAuthController@authLogin'));



      Route::get('/test/sms',array('as'=>'Excel' , 'uses' =>'AdminController@TestSMS'));
      Route::get('/hello/excel',array('as'=>'Excel' , 'uses' =>'AdminController@TestExcel'));
      Route::get('/test/pdf',array('as'=>'PDF' , 'uses' =>'AdminController@TestPdf'));
      Route::get('/test/postcode',array('as'=>'Postcode' , 'uses' =>'AdminController@TestPostcodes'));
	// Route::get('/login',array('as'=>'LogIn' , 'uses' =>'SystemController@LoginPage'));
	Route::post('/login',array('as'=>'LogIn' , 'uses' =>'SystemController@AuthenticationCheck'));


	#Admin logut
	Route::get('/logout/{name_slug}',array('as'=>'Logout' , 'uses' =>'SystemController@Logout'));

	#Enternal Error Page
	Route::get('/error/request',array('as'=>'Error 404', 'desc'=>'internal & data error', 'uses'=>'SystemController@ErrorRequestPage'));
	#Errors Page
	Route::get('/errors/page',array('as'=>'Errors Page', 'desc'=>'view & detail', 'uses'=>'SystemController@Page404'));

      Route::get('/',array('as'=>'LogIn' , 'uses' =>'SystemAuthController@authLogin'));

	Route::get('/auth',array('as'=>'Sign in', 'uses' =>'SystemAuthController@authLogin'));
	Route::get('/auth/login',array('as'=>'Sign in', 'uses' =>'SystemAuthController@authLogin'));
	Route::post('auth/post/login',array('as'=>'Sign in' , 'uses' =>'SystemAuthController@authPostLogin'));
	Route::post('auth/registration',array('as'=>'Registration' , 'uses' =>'SystemAuthController@authRegistration'));
	Route::post('auth/forget/password',array('as'=>'Forgot Password' , 'uses' =>'SystemAuthController@authForgotPasswordConfirm'));
	Route::get('auth/set/new/password/{user_id}/verify',array('as'=>'Forgot Password Verify' , 'uses' =>'SystemAuthController@authSystemForgotPasswordVerification'));
	Route::post('auth/post/new/password/',array('as'=>'New Password Submit' , 'uses' =>'SystemAuthController@authSystemNewPasswordPost'));
      Route::get('auth/admin/logout/{email}',array('as'=>'Logout' , 'uses' =>'SystemAuthController@authLogout'));
      Route::get('/logout',array('as'=>'Logout' , 'uses' =>'SystemAuthController@authLogout'));

      #ChangeUserStatus
      Route::get('admin/change/user/status/{user_id}/{status}',array('as'=>'Change User Status' , 'uses' =>'AdminController@ChangeUserStatus'));



      #mail
      Route::get('/send/general/mail',array('as'=>'mail' , 'uses' =>'AdminController@sendMail'));
      Route::get('/mail/page',array('as'=>'Mail Page' , 'uses' =>'AdminController@mailPage'));
      Route::get('/send/mail',array('as'=>'Send Mail' , 'uses' =>'AdminController@sendAllTypeMail'));
      Route::get('/user/type/update',array('as'=>'User Type Update' , 'uses' =>'AdminController@userTypeUpdate'));

      #subscriber mail
      Route::get('/subscriber/mail',array('as'=>'mail' , 'uses' =>'AdminController@subscriberMailPage'));
      Route::get('/subscriber/mail/send',array('as'=>'Mail Page' , 'uses' =>'AdminController@sendMailForSubscriber'));



      ######### FOR WEB ##########
      Route::get('/portal/otp/verify',array('as'=>'Portal OTP Verify' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateOTPVerify'));

      Route::get('/portal/final/redirect/page-{number}',array('as'=>'Portal Final OTP Verify' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateFinalOTPVerify'));

      Route::get('/portal/participate/registration',array('as'=>'Participate Registration' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateRegistration'));

      Route::get('/portal/participate/edit',array('as'=>'Participate Edit' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateEdit'));

      Route::post('/portal/participate/update',array('as'=>'Participate Update' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateUpdate'));

      Route::get('/portal/ajax/get/zone/by/district-{district}',array('as'=>'Portal Ajax Get Zone' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@PortalAjaxGetZone'));

      Route::post('/portal/participate/registration/save',array('as'=>'Registration Confirm' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@RegistrationConfirm'));

      Route::get('/portal/login',array('as'=>'Participate Login' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateLogin'));

      Route::post('/portal/login',array('as'=>'Participate Login' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipatePostLogin'));

      Route::get('/portal/participate/logout',array('as'=>'Participate Forget Cookie' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateForgetCookie'));

      Route::get('/profile',array('as'=>'Participate Profile' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateProfile'));

      Route::get('/main/home',array('as'=>'Home' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@getCategory'));

      Route::get('/home/category-{id}',array('as'=>'Campaign Category' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@getCategoryCampaign'));

      #ParticipateQuestionAnswer
      Route::get('/portal/answer/{participate_mobile}/{campaign_id}/{question_position}',array('as'=>'Participate Answer' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateQuestionAnswer'));
      #ParticipateQuestionAnswerStore
      Route::post('/portal/answer/save/{participate_mobile}/{campaign_id}',array('as'=>'Participate Answer Store' , 'desc'=>'entry & edit', 'uses' =>'PortalHomeController@ParticipateQuestionAnswerStore'));

      Route::get('/portal/gift/list',array('as'=>'Portal Gift List' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@getGiftInfo'));

      Route::get('/portal/gift/claim/{gift_id}',array('as'=>'Portal Gift Claim' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@giftClaim'));

      Route::get('/earn',array('as'=>'Participate Earn' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@ParticipateEarn'));

      Route::get('/contact/page',array('as'=>'Contact page' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@getContact'));
      Route::post('/contact/confirm',array('as'=>'Contact confirm' , 'desc'=>'entry & Edit', 'uses' =>'PortalHomeController@contactMessageSend'));

      ######### FOR WEB ##########





      #PortalCampaign
      // Route::get('/participate/registration',array('as'=>'Participate Registration' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@ParticipateRegistration'));

      #PortalAjaxGetZone
      // Route::get('/portal/ajax/get/zone/by/district-{district}',array('as'=>'Portal Ajax Get Zone' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@PortalAjaxGetZone'));

      // Route::post('/participate/registration/save',array('as'=>'Registration Confirm' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@RegistrationConfirm'));

      // Route::get('/participate/profile',array('as'=>'Participate Profile' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@ParticipateProfile'));

      // Route::get('/participate/login',array('as'=>'Participate Login' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@ParticipateLogin'));

      // Route::post('/participate/login',array('as'=>'Participate Login' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@ParticipatePostLogin'));

      // Route::get('/participate/earn',array('as'=>'Participate Earn' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@ParticipateEarn'));

      // Route::get('/participate/home',array('as'=>'Campaign' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@getAllCampaign'));

      // Route::get('/home',array('as'=>'Home' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@getCategory'));

      // Route::get('/participate/home/category-{id}',array('as'=>'Campaign Category' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@getCategoryCampaign'));

      // Route::get('/portal/participate/list',array('as'=>'Participate List' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@getParticipateCampaignList'));

      // Route::get('/portal/participate/campaign/details/{campaign_id}',array('as'=>'Participate Campaign List' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@getParticipateCampaigndetails'));

            // Route::get('/campaign/details',array('as'=>'Campaign Details' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@getCampaignDetails'));

      #Create
      // Route::get('/campaign/question/answer/{campaign_id}/{question_position}',array('as'=>'Question Answer Create' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@FirstQuestionAnswer'));

      // Route::get('/campaign/all/question/answer/{participate_mobile}/{campaign_id}/{question_position}',array('as'=>'All Question Answer Create' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@QuestionAnswer'));

      #Store
      // Route::post('/campaign/question/answer/save/{campaign_id}/{question_position}',array('as'=>'Question Answer Save' , 'desc'=>'entry & edit', 'uses' =>'PortalController@Store'));

      // Route::post('/campaign/question/answer/save/{participate_mobile}/{campaign_id}/{question_position}',array('as'=>'Question Answer Save' , 'desc'=>'entry & edit', 'uses' =>'PortalController@QuestionAnswerStore'));


      #ParticipateQuestionAnswer
      // Route::get('/participate/answer/{participate_mobile}/{campaign_id}/{question_position}',array('as'=>'Participate Answer' , 'desc'=>'entry & Edit', 'uses' =>'PortalController@ParticipateQuestionAnswer'));

      #ParticipateQuestionAnswerStore
      // Route::post('/participate/answer/save/{participate_mobile}/{campaign_id}',array('as'=>'Participate Answer Store' , 'desc'=>'entry & edit', 'uses' =>'PortalController@ParticipateQuestionAnswerStore'));










/*
#####################
## Admins Module
######################
*/
Route::group(['middleware' => ['admin_auth']], function () {

      Route::get('/test/job', function () {
          dispatch((new TestRouteJob())->onQueue('default'));
          return 'Done';
      });

      Route::get('/dashboard',array('as'=>'Dashboard' , 'uses' =>'SystemAuthController@Dashboard'));

      Route::get('/admin/dashboard',array('as'=>'Admin Dashboard' , 'uses' =>'SystemAuthController@Dashboard'));

      Route::get('/admin/profile',array('as'=>'Admin Profile' , 'uses' =>'AdminController@Profile'));

      Route::get('/admin/user/management',array('as'=>'Admin User management' , 'uses' =>'AdminController@UserManagement'));

      Route::post('/admin/user/create',array('as'=>'Admin User create' , 'uses' =>'AdminController@CreateUser'));

      Route::post('admin/profile/update',array('as'=>'Profile Update' , 'uses' =>'AdminController@ProfileUpdate'));

      Route::post('admin/profile/image/update',array('as'=>'Profile Image Update' , 'uses' =>'AdminController@ProfileImageUpdate'));

      Route::post('admin/change/password',array('as'=>'User  Password' , 'uses' =>'AdminController@UserChangePassword'));

      Route::get('change/password/by/admin',array('as'=>'User Password Change By admin' , 'uses' =>'AdminController@PasswordChangePage'));

      Route::post('change/password/by/admin',array('as'=>'User Password Change By admin' , 'uses' =>'AdminController@PasswordChangeByAdmin'));


      /*################
      ## Category Settings
      #################*/

      #getAllContent
      Route::get('/category/list',array('as'=>'Category List' , 'desc'=>'entry & Edit', 'uses' =>'CategoryController@getAllContent'));
      #Create
      Route::get('/category/create',array('as'=>'Category Create' , 'desc'=>'entry & edit', 'uses' =>'CategoryController@Create'));
      #Store
      Route::post('/category/save',array('as'=>'Category Save' , 'desc'=>'entry & edit', 'uses' =>'CategoryController@Store'));
      #ChangeStatus
      Route::get('/category/change/status/{id}/{status}',array('as'=>'Category Status Change' , 'desc'=>'entry & edit', 'uses' =>'CategoryController@ChangePublishStatus'));
      #Edit
      Route::get('/category/edit/id-{id}',array('as'=>'Category Edit' , 'desc'=>'entry & edit', 'uses' =>'CategoryController@Edit'));
      #Update
      Route::post('/category/update/id-{id}',array('as'=>'Category Update' , 'desc'=>'entry & edit', 'uses' =>'CategoryController@Update'));
      #Delete
      // Route::get('/category/delete/id-{id}',array('as'=>'Category Delete' , 'desc'=>'entry & edit', 'uses' =>'CategoryController@Delete'));


      /*################
      ## Gift Settings
      #################*/

      #getAllContent
      Route::get('/gift/list',array('as'=>'Gift List' , 'desc'=>'entry & Edit', 'uses' =>'GiftController@getAllContent'));
      #Create
      Route::get('/gift/create',array('as'=>'Gift Create' , 'desc'=>'entry & edit', 'uses' =>'GiftController@Create'));
      #Store
      Route::post('/gift/save',array('as'=>'Gift Save' , 'desc'=>'entry & edit', 'uses' =>'GiftController@Store'));
      #ChangeStatus
      Route::get('/gift/change/status/{id}/{status}',array('as'=>'Gift Status Change' , 'desc'=>'entry & edit', 'uses' =>'GiftController@ChangePublishStatus'));
      #Edit
      Route::get('/gift/edit/id-{id}',array('as'=>'Gift Edit' , 'desc'=>'entry & edit', 'uses' =>'GiftController@Edit'));
      #Update
      Route::post('/gift/update/id-{id}',array('as'=>'Gift Update' , 'desc'=>'entry & edit', 'uses' =>'GiftController@Update'));
      #Delete
      Route::get('/gift/delete/id-{id}',array('as'=>'Gift Delete' , 'desc'=>'entry & edit', 'uses' =>'GiftController@Delete'));



      /*################
      ## Slider Settings
      #################*/

      #getAllContent
      Route::get('/slider/list',array('as'=>'Slider List' , 'desc'=>'entry & Edit', 'uses' =>'SliderController@getAllContent'));
      #Create
      Route::get('/slider/create',array('as'=>'Slider Create' , 'desc'=>'entry & edit', 'uses' =>'SliderController@Create'));
      #Store
      Route::post('/slider/save',array('as'=>'Slider Save' , 'desc'=>'entry & edit', 'uses' =>'SliderController@Store'));
      #ChangeStatus
      Route::get('/slider/change/status/{id}/{status}',array('as'=>'Slider Status Change' , 'desc'=>'entry & edit', 'uses' =>'SliderController@ChangePublishStatus'));
      #Edit
      Route::get('/slider/edit/id-{id}',array('as'=>'Slider Edit' , 'desc'=>'entry & edit', 'uses' =>'SliderController@Edit'));
      #Update
      Route::post('/slider/update/id-{id}',array('as'=>'Slider Update' , 'desc'=>'entry & edit', 'uses' =>'SliderController@Update'));
      #Delete
      Route::get('/slider/delete/id-{id}',array('as'=>'Slider Delete' , 'desc'=>'entry & edit', 'uses' =>'SliderController@Delete'));



      /*################
      ## News Settings
      #################*/

      #getAllContent
      Route::get('/news/list',array('as'=>'News List' , 'desc'=>'entry & Edit', 'uses' =>'NewsController@getAllContent'));
      #Create
      Route::get('/news/create',array('as'=>'News Create' , 'desc'=>'entry & edit', 'uses' =>'NewsController@Create'));
      #Store
      Route::post('/news/save',array('as'=>'News Save' , 'desc'=>'entry & edit', 'uses' =>'NewsController@Store'));
      #ChangeStatus
      Route::get('/news/change/status/{id}/{status}',array('as'=>'News Status Change' , 'desc'=>'entry & edit', 'uses' =>'NewsController@ChangePublishStatus'));
      #Edit
      Route::get('/news/edit/id-{id}',array('as'=>'News Edit' , 'desc'=>'entry & edit', 'uses' =>'NewsController@Edit'));
      #Update
      Route::post('/news/update/id-{id}',array('as'=>'News Update' , 'desc'=>'entry & edit', 'uses' =>'NewsController@Update'));
      #Delete
      Route::get('/news/delete/id-{id}',array('as'=>'News Delete' , 'desc'=>'entry & edit', 'uses' =>'NewsController@Delete'));


      /*################
      ## SMS Settings
      #################*/

      #getAllContent
      Route::get('/sms/list',array('as'=>'SMS List' , 'desc'=>'entry & Edit', 'uses' =>'OTPController@getAllContent'));
      #Create
      Route::get('/sms/send',array('as'=>'SMS Send' , 'desc'=>'entry & edit', 'uses' =>'OTPController@Create'));
      #Store
      Route::post('/sms/save',array('as'=>'SMS Save' , 'desc'=>'entry & edit', 'uses' =>'OTPController@Store'));
      #ChangeStatus
      Route::get('/sms/change/status/{id}/{status}',array('as'=>'OTP Status Change' , 'desc'=>'entry & edit', 'uses' =>'OTPController@ChangePublishStatus'));
      #Delete
      Route::get('/sms/delete/id-{id}',array('as'=>'SMS Delete' , 'desc'=>'entry & edit', 'uses' =>'OTPController@Delete'));

      #User Basis SMS Create
      Route::get('/user/basis/sms/page',array('as'=>'User Basis SMS Page' , 'desc'=>'entry & edit', 'uses' =>'OTPController@UserBasisSMSPage'));
      #Store
      Route::post('/user/basis/send/sms',array('as'=>'User Basis Send SMS' , 'desc'=>'entry & edit', 'uses' =>'OTPController@UserBasisSendSMS'));

      /*################
      ## Join Point Settings
      #################*/

      #Create
      Route::get('/participate/join/point/create',array('as'=>'Participate Join Point Create' , 'desc'=>'entry & edit', 'uses' =>'ParticipateJoinPointController@Create'));
      #Store
      Route::post('/participate/join/point/save',array('as'=>'Participate Join Point Save' , 'desc'=>'entry & edit', 'uses' =>'ParticipateJoinPointController@Store'));



      /*################
      ## Profile Complete Settings
      #################*/

      #Create
      Route::get('/profile/complete/point/create',array('as'=>'Profile Complete Point Create' , 'desc'=>'entry & edit', 'uses' =>'ProfileCompleteController@Create'));
      #Store
      Route::post('/profile/complete/point/save',array('as'=>'Profile Complete Point Save' , 'desc'=>'entry & edit', 'uses' =>'ProfileCompleteController@Store'));




      /*################
      ## Zone Settings
      #################*/

      #getAllContent
      Route::get('/zone/list',array('as'=>'Zone List' , 'desc'=>'entry & Edit', 'uses' =>'ZoneController@getAllContent'));
      #Create
      Route::get('/zone/create',array('as'=>'Zone Create' , 'desc'=>'entry & edit', 'uses' =>'ZoneController@Create'));
      #Store
      Route::post('/zone/save',array('as'=>'Zone Save' , 'desc'=>'entry & edit', 'uses' =>'ZoneController@Store'));

      Route::get('/zone/store/by/array',array('as'=>'Zone Store By Array' , 'desc'=>'entry & edit', 'uses' =>'ZoneController@zoneStoreByArray'));
      #ChangeStatus
      Route::get('/zone/change/status/{id}/{status}',array('as'=>'Zone Status Change' , 'desc'=>'entry & edit', 'uses' =>'ZoneController@ChangePublishStatus'));
      #Edit
      Route::get('/zone/edit/id-{id}',array('as'=>'Zone Edit' , 'desc'=>'entry & edit', 'uses' =>'ZoneController@Edit'));
      #Update
      Route::post('/zone/update/id-{id}',array('as'=>'Zone Update' , 'desc'=>'entry & edit', 'uses' =>'ZoneController@Update'));
      #Delete
      Route::get('/zone/delete/id-{id}',array('as'=>'Zone Delete' , 'desc'=>'entry & edit', 'uses' =>'ZoneController@Delete'));




      /*################
      ## Surveyer Settings
      #################*/

      #getAllContent
      Route::get('/surveyer/list',array('as'=>'Get All Surveyor Content' , 'desc'=>'entry & Edit', 'uses' =>'SurveyerController@getAllContent'));
      #getAllPendingContent
      Route::get('/surveyer/pending/list',array('as'=>'Get All Pending Surveyor Content' , 'desc'=>'entry & Edit', 'uses' =>'SurveyerController@getAllPendingContent'));
      #Create
      Route::get('/surveyer/create',array('as'=>'Surveyor Create' , 'desc'=>'entry & edit', 'uses' =>'SurveyerController@Create'));
      #AjaxGetZone
      Route::get('/surveyer/ajax/get/zone/by/district-{district}',array('as'=>'Get Zone' , 'desc'=>'entry & Edit', 'uses' =>'SurveyerController@AjaxGetZone'));
      #Store
      Route::post('/surveyer/save',array('as'=>'Surveyor Save' , 'desc'=>'entry & edit', 'uses' =>'SurveyerController@Store'));
      #ChangeStatus
      Route::get('/surveyer/change/status/{id}/{status}',array('as'=>'Surveyor Status Change' , 'desc'=>'entry & edit', 'uses' =>'SurveyerController@ChangePublishStatus'));
      #Edit
      Route::get('/surveyer/edit/id-{id}',array('as'=>'Surveyor Edit' , 'desc'=>'entry & edit', 'uses' =>'SurveyerController@Edit'));
      #Update
      Route::post('/surveyer/update/id-{id}',array('as'=>'Surveyor Update' , 'desc'=>'entry & edit', 'uses' =>'SurveyerController@Update'));
      #Delete
      Route::get('/surveyer/delete/id-{id}',array('as'=>'Surveyor Delete' , 'desc'=>'entry & edit', 'uses' =>'SurveyerController@Delete'));




      /*################
      ## Requester Settings
      #################*/

      #getAllContent
      Route::get('/requester/list',array('as'=>'Get All Requester Content' , 'desc'=>'entry & Edit', 'uses' =>'RequesterController@getAllContent'));
      #Create
      Route::get('/requester/create',array('as'=>'Requester Create' , 'desc'=>'entry & edit', 'uses' =>'RequesterController@Create'));
      #Store
      Route::post('/requester/save',array('as'=>'Requester Save' , 'desc'=>'entry & edit', 'uses' =>'RequesterController@Store'));
      #ChangeStatus
      Route::get('/requester/change/status/{id}/{status}',array('as'=>'Requester Status Change' , 'desc'=>'entry & edit', 'uses' =>'RequesterController@ChangePublishStatus'));
      #Edit
      Route::get('/requester/edit/id-{id}',array('as'=>'Requester Edit' , 'desc'=>'entry & edit', 'uses' =>'RequesterController@Edit'));
      #Update
      Route::post('/requester/update/id-{id}',array('as'=>'Requester Update' , 'desc'=>'entry & edit', 'uses' =>'RequesterController@Update'));
      #Delete
      Route::get('/requester/delete/id-{id}',array('as'=>'Requester Delete' , 'desc'=>'entry & edit', 'uses' =>'RequesterController@Delete'));




      /*################
      ## Participate Settings
      #################*/

      #getAllContent
      Route::get('/participate/list',array('as'=>'Get All Participate Content' , 'desc'=>'entry & Edit', 'uses' =>'ParticipateController@getAllContent'));
      #Create
      Route::get('/participate/create',array('as'=>'Participate Create' , 'desc'=>'entry & edit', 'uses' =>'ParticipateController@Create'));
      #Store
      Route::post('/participate/save',array('as'=>'Participate Save' , 'desc'=>'entry & edit', 'uses' =>'ParticipateController@Store'));
      #ChangeStatus
      Route::get('/participate/change/status/{id}/{status}',array('as'=>'Participate Status Change' , 'desc'=>'entry & edit', 'uses' =>'ParticipateController@ChangePublishStatus'));
      #Edit
      Route::get('/participate/edit/id-{id}',array('as'=>'Participate Edit' , 'desc'=>'entry & edit', 'uses' =>'ParticipateController@Edit'));
      #Update
      Route::post('/participate/update/id-{id}',array('as'=>'Participate Update' , 'desc'=>'entry & edit', 'uses' =>'ParticipateController@Update'));
      #Delete
      Route::get('/participate/delete/id-{id}',array('as'=>'Participate Delete' , 'desc'=>'entry & edit', 'uses' =>'ParticipateController@Delete'));


      /*################
      ## Campaign Settings
      #################*/

      #getAllContent
      Route::get('/campaign/list',array('as'=>'Get All Campaign Content' , 'desc'=>'entry & Edit', 'uses' =>'CampaignController@getAllContent'));
      #Create
      Route::get('/campaign/create',array('as'=>'Campaign Create' , 'desc'=>'entry & edit', 'uses' =>'CampaignController@Create'));
      #Store
      Route::post('/campaign/save',array('as'=>'Campaign Save' , 'desc'=>'entry & edit', 'uses' =>'CampaignController@Store'));
      #ChangeStatus
      Route::get('/campaign/change/status/{id}/{status}',array('as'=>'Campaign Status Change' , 'desc'=>'entry & edit', 'uses' =>'CampaignController@ChangePublishStatus'));
      #Edit
      Route::get('/campaign/edit/id-{id}',array('as'=>'Campaign Edit' , 'desc'=>'entry & edit', 'uses' =>'CampaignController@Edit'));
      #Update
      Route::post('/campaign/update/id-{id}',array('as'=>'Campaign Update' , 'desc'=>'entry & edit', 'uses' =>'CampaignController@Update'));
      #Delete
      Route::get('/campaign/delete/id-{id}',array('as'=>'Campaign Delete' , 'desc'=>'entry & edit', 'uses' =>'CampaignController@Delete'));


      Route::get('/campaign/participate/list',array('as'=>'Campaign Participate List' , 'desc'=>'entry & Edit', 'uses' =>'QuestionAnswerController@getCampaignParticipateList'));
      Route::get('/campaign/participate/export',array('as'=>'Campaign Participate List' , 'desc'=>'entry & Edit', 'uses' =>'QuestionAnswerController@exportCampaignParticipateList'));

      #CreateFromDemo
      Route::get('/demo/campaign/create',array('as'=>'Demo Campaign Create' , 'desc'=>'entry & edit', 'uses' =>'CampaignController@CreateFromDemo'));
      #StoreForDemo
      Route::post('/demo/campaign/save',array('as'=>'Campaign Save' , 'desc'=>'entry & edit', 'uses' =>'CampaignController@StoreForDemo'));

      #AllReport
      Route::get('/all/report/list',array('as'=>'All Report List' , 'desc'=>'entry & edit', 'uses' =>'CampaignController@getAllReport'));

       ##Postcode for Campaign
       Route::get('/get-zip-code-by-district/{district}','ZoneController@getZipCodeByDistrict');

      /*################
      ## Campaign Payment Settings
      #################*/

      #CampaignPaymentList
      Route::get('/campaign/payment/list',array('as'=>'Campaign Payment List' , 'desc'=>'entry & edit', 'uses' =>'PaymentController@CampaignPaymentList'));

      #CampaignPayment
      Route::get('/campaign/payment',array('as'=>'Campaign Payment' , 'desc'=>'entry & edit', 'uses' =>'PaymentController@CampaignPayment'));

      #CampaignPaymentStore
      Route::post('/campaign/payment/save',array('as'=>'Campaign Payment Save' , 'desc'=>'entry & edit', 'uses' =>'PaymentController@CampaignPaymentStore'));

      #CampaignPaymentChangeStatus
      Route::get('/campaign/payment/change/status/{id}/{status}',array('as'=>'Campaign Payment Status Change' , 'desc'=>'entry & edit', 'uses' =>'PaymentController@ChangeCampaignPaymentStatus'));

      #CampaignPaymentEdit
      Route::get('/campaign/payment/edit/id-{id}',array('as'=>'Campaign Payment Edit' , 'desc'=>'entry & edit', 'uses' =>'PaymentController@CampaignPaymentEdit'));

      #CampaignPaymentUpdate
      Route::post('/campaign/payment/update/id-{id}',array('as'=>'Campaign Payment Update' , 'desc'=>'entry & edit', 'uses' =>'PaymentController@CampaignPaymentUpdate'));

      #CampaignPaymentDelete
      Route::get('/campaign/payment/delete/id-{id}',array('as'=>'Campaign Payment Delete' , 'desc'=>'entry & edit', 'uses' =>'PaymentController@CampaignPaymentDelete'));



      /*################
      ## Surveyer Assign Settings
      #################*/

      #getAllContent
      Route::get('/surveyer/assign/list',array('as'=>'Surveyor Assign List' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@getAllContent'));

      #Create
      Route::get('/surveyer/assign',array('as'=>'Surveyor Assign' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@Create'));

      #Store
      Route::post('/surveyer/assign/save',array('as'=>'Surveyor Assign Save' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@Store'));
      #ChangeStatus
      Route::get('/surveyer/assign/change/status/{id}/{status}',array('as'=>'Surveyer Status Change' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@ChangePublishStatus'));
      #Edit
      Route::get('/surveyer/assign/edit/id-{id}',array('as'=>'Surveyor Assign Edit' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@Edit'));
      #Update
      Route::post('/surveyer/assign/update/id-{id}',array('as'=>'Surveyor Assign Update' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@Update'));
      #Delete
      Route::get('/surveyer/assign/delete/id-{id}',array('as'=>'Surveyor Assign Delete' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@Delete'));

      #SuccessConfirm
      Route::get('/surveyer/success/confirm/{id}/{status}',array('as'=>'Surveyer Success Confirm' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@SuccessConfirm'));

      Route::get('/surveyer/partial/success/confirm/{id}/{status}',array('as'=>'Surveyer partial Success Confirm' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@partialSuccessConfirm'));

      Route::get('/surveyer/non-verified/success/confirm/{id}/{status}',array('as'=>'Surveyer Non Verified Success Confirm' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@nonVerifiedSuccessConfirm'));

      Route::get('/surveyer/undo/success/confirm/{id}/{status}',array('as'=>'Surveyer Undo Success Confirm' , 'desc'=>'entry & edit', 'uses' =>'SurveyerAssignController@UndoSuccessConfirm'));





      /*################
      ## Earn Payment Settings
      #################*/

      #getAllContent
      Route::get('/participate/earn/payment/list',array('as'=>'Participate Earn Payment List' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@getParticipateAllContent'));

      Route::get('/participate/campaign-wise/payment/list',array('as'=>'Participate Direct Earn List' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@getParticipateCampaignWiseAllContent'));

      Route::get('/surveyer/earn/payment/list',array('as'=>'Survey Earn Payment List' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@getSurveyerAllContent'));

      #Create
      Route::get('/earn/payment',array('as'=>'Earn Payment' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@Create'));

      #AjaxTypeSelect
      Route::get('/ajax/payment/user/{user_type}',array('as'=>'Ajax Payment User Type' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@AjaxPaymentUserType'));

      #Store
      Route::post('/earn/payment/save',array('as'=>'Earn Payment Save' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@Store'));

      #ChangePublishStatus
      Route::get('/earn/payment/change/status/{id}/{status}',array('as'=>'Earn Payment Status Change' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@ChangePublishStatus'));

      #Edit
      Route::get('/earn/payment/edit/id-{id}',array('as'=>'Earn Payment Edit' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@Edit'));

      #Update
      Route::post('/earn/payment/update/id-{id}',array('as'=>'Earn Payment Update' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@Update'));

      #Delete
      Route::get('/earn/payment/delete/id-{id}',array('as'=>'Earn Payment Delete' , 'desc'=>'entry & edit', 'uses' =>'EarnPaidController@Delete'));




      /*################
      ## Question Settings
      #################*/

      #getAllContent
      Route::get('/question/list',array('as'=>'Get All Question Content' , 'desc'=>'entry & Edit', 'uses' =>'QuestionController@getAllContent'));
      #Create
      Route::get('/question/create',array('as'=>'Question Create' , 'desc'=>'entry & edit', 'uses' =>'QuestionController@Create'));
      #Store
      Route::post('/question/save',array('as'=>'Question Save' , 'desc'=>'entry & edit', 'uses' =>'QuestionController@Store'));
      #ChangeStatus
      Route::get('/question/change/status/{id}/{status}',array('as'=>'Question Status Change' , 'desc'=>'entry & edit', 'uses' =>'QuestionController@ChangePublishStatus'));
      #Edit
      Route::get('/question/edit/id-{id}',array('as'=>'Question Edit' , 'desc'=>'entry & edit', 'uses' =>'QuestionController@Edit'));
      #Update
      Route::post('/question/update/id-{id}',array('as'=>'Question Update' , 'desc'=>'entry & edit', 'uses' =>'QuestionController@Update'));
      #Delete
      Route::get('/question/delete/id-{id}',array('as'=>'Question Delete' , 'desc'=>'entry & edit', 'uses' =>'QuestionController@Delete'));

      #ChangeDescriptionStatus
      Route::get('/question/change/description/status/{id}/{status}',array('as'=>'Question Description Status Change' , 'desc'=>'entry & edit', 'uses' =>'QuestionController@ChangeDescriptionStatus'));

      #Create
      Route::get('/text/question',array('as'=>'Text Question Create' , 'desc'=>'entry & edit', 'uses' =>'QuestionController@TextQuestionCreate'));
      #Store
      Route::post('/text/question/save',array('as'=>'Text Question Save' , 'desc'=>'entry & edit', 'uses' =>'QuestionController@TextQuestionStore'));


      /*#######################
      ## Question Answer Settings
      #########################*/

      #getAllCampaign
      Route::get('/participate/campaign/list',array('as'=>'Active Campaign List' , 'desc'=>'entry & Edit', 'uses' =>'QuestionAnswerController@getAllCampaign'));

      #getAllContent
      Route::get('/question/answer/list',array('as'=>'Question Answer List' , 'desc'=>'entry & Edit', 'uses' =>'QuestionAnswerController@getAllContent'));

      Route::get('/question/audio/answer/list',array('as'=>'Question Audio Answer List' , 'desc'=>'entry & Edit', 'uses' =>'QuestionAnswerController@getAllAudioContent'));

      #Create
      Route::get('/question/answer/{surveyer_id}/{campaign_id}/{question_position}',array('as'=>'Question Answer Create' , 'desc'=>'entry & Edit', 'uses' =>'QuestionAnswerController@FirstQuestionAnswer'));

      Route::get('/all/question/answer/{participate_mobile}/{surveyer_id}/{campaign_id}/{question_position}',array('as'=>'All Question Answer Create' , 'desc'=>'entry & Edit', 'uses' =>'QuestionAnswerController@QuestionAnswer'));

      #Store
      Route::post('/question/answer/save/{surveyer_id}/{campaign_id}/{question_position}',array('as'=>'Question Answer Save' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@Store'));

      Route::post('/question/answer/save/{participate_mobile}/{surveyer_id}/{campaign_id}/{question_position}',array('as'=>'Question Answer Save' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@QuestionAnswerStore'));

      #ChangeStatus
      Route::get('/question/answer/change/status/{id}/{status}',array('as'=>'Question Answer Status Change' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@ChangePublishStatus'));

      #ChangeValidateStatus
      Route::get('/question/answer/validate/status/{id}/{status}',array('as'=>'Question Answer Validate Status' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@ChangeValidateStatus'));

      #Edit
      Route::get('/question/answer/edit/id-{id}',array('as'=>'Question Answer Edit' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@Edit'));
      #Update
      Route::post('/question/answer/update/id-{id}',array('as'=>'Question Answer Update' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@Update'));
      #Delete
      Route::get('/question/answer/delete/id-{id}',array('as'=>'Question Answer Delete' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@Delete'));

      #Campaign Participate Countdown
      Route::get('/admin/campaign/participate/countdown',array('as'=>'Campaign Survey Countdown' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@getAllContentCountdown'));

      Route::get('/question/campaign/participate/countdown',array('as'=>'Campaign Survey Countdown' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@getAllQuestionContentCountdown'));
      #Final Report
      Route::get('/campaign/final/report',array('as'=>'Campaign Final Report' , 'desc'=>'entry & edit', 'uses' =>'AllReportController@getCampaignFinalReport'));


      Route::get('/text/question/answer/participate/countdown',array('as'=>'Text Question Answer Countdown' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@textQuestionReport'));

      Route::get('/ajax/get/text/question/by/campaign-{campaign_id}',array('as'=>'Text Question List' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@AjaxGetTextQuestion'));



      #Campaign Report Genarate
      Route::get('/campaign/report/genarate',array('as'=>'Campaign Report Genarate' , 'desc'=>'entry & edit', 'uses' =>'AllReportController@generateAllReport'));

      Route::get('/question/details/report/genarate',array('as'=>'Question Details Report Genarate' , 'desc'=>'entry & edit', 'uses' =>'AllReportController@generateQuestionDetailsReport'));

      Route::get('/question/details/info',array('as'=>'Question Details Info' , 'desc'=>'entry & edit', 'uses' =>'AllReportController@getQuestionDetailsFinalReport'));


      #Campaign Answer Question

    Route::get('/campaign/excel/{campaign_id}',array('as'=>'Campaign Excel' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@CampaignExcelReportNew'));

      Route::get('/admin/campaign/participate/question-{question_id}',array('as'=>'Campaign Participate' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@getAllSingleQuestionAnswer'));

      Route::get('/admin/campaign/excel/{campaign_id}',array('as'=>'Campaign Excel' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@CampaignExcelReport'));

      Route::get('/all/admin/campaign/participate/question-{question_id}/{option}',array('as'=>'Campaign Wise Participate Count' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@getCategoryPercentForSingleQuestionAnswer'));



      #ParticipateQuestionAnswer
      Route::get('/participate/question/answer/{participate_mobile}/{campaign_id}/{question_position}',array('as'=>'Participate Question Answer' , 'desc'=>'entry & Edit', 'uses' =>'QuestionAnswerController@ParticipateQuestionAnswer'));

      #ParticipateQuestionAnswerStore
      Route::post('/participate/question/answer/save/{participate_mobile}/{campaign_id}',array('as'=>'Participate Question Answer Store' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@ParticipateQuestionAnswerStore'));

      /**
       * 
       * Push Notifications
       */

      #User Profile Push List
      Route::get('/user-profile/push/list', array('as' => 'User Profile Push Send List', 'desc'=>'User Profile Push Send List','uses' => 'PushNotifyController@UserProfilePushNotificationList'));

      #All Notification Push List
      Route::get('/all-notification/push/list', array('as' => 'All Notification Push Send List', 'desc'=>'All Notification Push Send List','uses' => 'PushNotifyController@AllPushNotificationList'));

      #Campaign Alert Push Send
      Route::get('/campaign/alert/push/send', array('as' => 'Survey Alert Push Send', 'desc'=>'Survey Alert Push Send','uses' => 'PushNotifyController@CreateCampaignAlertPush'));
      Route::get('/campaign/alert/push/district-{district}',array('as'=>'Ajax Get Upazilla' , 'desc'=>'entry & Edit', 'uses' =>'PushNotifyController@AjaxGetUpazilla'));
      Route::post('/campaign/alert/push/send', array('as' => 'Survey Alert Push Send', 'desc'=>'Survey Alert Push Send','uses' => 'PushNotifyController@CampaignAlertPushNotificationSend'));

      #Event or News Push Send
      Route::get('/event-news/push/send', array('as' => 'Event or News Push Send', 'desc'=>'Event or News Push Send','uses' => 'PushNotifyController@EventOrNewsPushNotification'));
      Route::post('/event-news/push/send', array('as' => 'Event or News Push Send', 'desc'=>'Event or News Push Send','uses' => 'PushNotifyController@EventOrNewsPushNotificationSend'));

      #Add Link Open Push
      Route::get('/link-open/push/send', array('as' => 'Link Open Push Send', 'desc'=>'Link Open Push Send','uses' => 'PushNotifyController@LinkOrAppInstallPush'));
      Route::post('/link-open/push/send', array('as' => 'Link Open Push Send', 'desc'=>'Link Open Push Send','uses' => 'PushNotifyController@LinkOrAppInstallPushSend'));




      /*################
      ## Partner Settings
      #################*/

      #getAllContent
      Route::get('/partner/list',array('as'=>'Partner List' , 'desc'=>'entry & Edit', 'uses' =>'PartnerController@getAllContent'));
      #Create
      Route::get('/partner/create',array('as'=>'Partner Create' , 'desc'=>'entry & edit', 'uses' =>'PartnerController@Create'));
      #Store
      Route::post('/partner/save',array('as'=>'Partner Save' , 'desc'=>'entry & edit', 'uses' =>'PartnerController@Store'));
      #ChangeStatus
      Route::get('/partner/change/status/{id}/{status}',array('as'=>'Partner Status Change' , 'desc'=>'entry & edit', 'uses' =>'PartnerController@ChangePublishStatus'));
      #Edit
      Route::get('/partner/edit/id-{id}',array('as'=>'Partner Edit' , 'desc'=>'entry & edit', 'uses' =>'PartnerController@Edit'));
      #Update
      Route::post('/partner/update/id-{id}',array('as'=>'Partner Update' , 'desc'=>'entry & edit', 'uses' =>'PartnerController@Update'));
      #Delete
      Route::get('/partner/delete/id-{id}',array('as'=>'Partner Delete' , 'desc'=>'entry & edit', 'uses' =>'PartnerController@Delete'));

      /*################
      ## User Destroy
      #################*/
      Route::get('/userDestroy',array('as'=>'User Destroy' , 'desc'=>'entry & edit', 'uses' =>'AdminController@userDestroy'));

      Route::get('/userIdentify',array('as'=>'User Identify' , 'desc'=>'entry & edit', 'uses' =>'AdminController@userIdentify'));

      Route::get('/delete/question/answer/id-{id}',array('as'=>'Question Answer Delete' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@QuestionAnswerDelete'));


      #trafic
      Route::get('/admin/trafic/countdown',array('as'=>'Trafic Countdown' , 'desc'=>'entry & edit', 'uses' =>'AdminPartnerController@getAdminAllContentCountdown'));

      #Subscriber 
      Route::get('/subscriber/list',array('as'=>'Subscriber List' , 'desc'=>'entry & edit', 'uses' =>'SubscriberControleer@getAllContent'));
      Route::post('/subcriber/user/search',array('as'=>'Subscriber List' , 'desc'=>'entry & edit', 'uses' =>'SubscriberControleer@getAllSearchContent'));


      #SurveyCountSummery
      Route::get('/date/wise/survey/countdown',array('as'=>'Date Wise Campaign Countdown' , 'desc'=>'entry & edit', 'uses' =>'CampaignCountdownSummeryController@dateWiseList'));

      Route::get('/add/date/wise/survey/countdown',array('as'=>'Add Date Wise Campaign Countdown' , 'desc'=>'entry & edit', 'uses' =>'CampaignCountdownSummeryController@getAllContentCountdown'));


      /*################
      ## Analatic Report
      #################*/
      Route::get('/nps/report',array('as'=>'NPS Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@NpsReport'));

      Route::get('/ces/report',array('as'=>'CES Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@CesReport'));

      Route::get('/csat/report',array('as'=>'CSAT Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@CsatReport'));

      Route::get('/ajax/get/question/by/campaign-{campaign_id}',array('as'=>'Question List' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@AjaxGetQuestion'));

      Route::get('/corelation/report',array('as'=>'Corelation Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@CorelationReport'));

      Route::get('/ajax/get/answer/by/question-{question_id}',array('as'=>'Answer List' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@AjaxGetAnswer'));

      Route::get('/corelation/user/details/{campaign_id}/{question_id}/{option}/{independent_question}/{independent_option}',array('as'=>'Corelation Wise Participate' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@CorelationUserDetails'));

      Route::get('/final/nps/report',array('as'=>'NPS Report' , 'desc'=>'entry & edit', 'uses' =>'AllReportController@getNPSFinalReport'));

      Route::get('/final/ces/report',array('as'=>'CES Report' , 'desc'=>'entry & edit', 'uses' =>'AllReportController@getCESFinalReport'));

      Route::get('/final/csat/report',array('as'=>'CSAT Report' , 'desc'=>'entry & edit', 'uses' =>'AllReportController@getCSATFinalReport'));


      /*################
      ## Template Category Settings
      #################*/

      #getAllContent
      Route::get('/template/category/list',array('as'=>'Template Category List' , 'desc'=>'entry & Edit', 'uses' =>'TemplateCategoryController@getAllContent'));
      #Create
      Route::get('/template/category/create',array('as'=>'Template Category Create' , 'desc'=>'entry & edit', 'uses' =>'TemplateCategoryController@Create'));
      #Store
      Route::post('/template/category/save',array('as'=>'Template Category Save' , 'desc'=>'entry & edit', 'uses' =>'TemplateCategoryController@Store'));
      #ChangeStatus
      Route::get('/template/category/change/status/{id}/{status}',array('as'=>'Template Category Status Change' , 'desc'=>'entry & edit', 'uses' =>'TemplateCategoryController@ChangePublishStatus'));
      #Edit
      Route::get('/template/category/edit/id-{id}',array('as'=>'Template Category Edit' , 'desc'=>'entry & edit', 'uses' =>'TemplateCategoryController@Edit'));
      #Update
      Route::post('/template/category/update/id-{id}',array('as'=>'Template Category Update' , 'desc'=>'entry & edit', 'uses' =>'TemplateCategoryController@Update'));
      #Delete
      Route::get('/template/category/delete/id-{id}',array('as'=>'Template Category Delete' , 'desc'=>'entry & edit', 'uses' =>'TemplateCategoryController@Delete'));



      /*################
      ## Demo Question Settings
      #################*/

      #getAllContent
      Route::get('/demo/question/list',array('as'=>'Get All Demo Question Content' , 'desc'=>'entry & Edit', 'uses' =>'DemoQuestionController@getAllContent'));
      #Create
      Route::get('/demo/question/create',array('as'=>'Demo Question Create' , 'desc'=>'entry & edit', 'uses' =>'DemoQuestionController@Create'));
      #Store
      Route::post('/demo/question/save',array('as'=>'Demo Question Save' , 'desc'=>'entry & edit', 'uses' =>'DemoQuestionController@Store'));
      #ChangeStatus
      Route::get('/demo/question/change/status/{id}/{status}',array('as'=>'Demo Question Status Change' , 'desc'=>'entry & edit', 'uses' =>'DemoQuestionController@ChangePublishStatus'));
      #Edit
      Route::get('/demo/question/edit/id-{id}',array('as'=>'Demo Question Edit' , 'desc'=>'entry & edit', 'uses' =>'DemoQuestionController@Edit'));
      #Update
      Route::post('/demo/question/update/id-{id}',array('as'=>'Demo Question Update' , 'desc'=>'entry & edit', 'uses' =>'DemoQuestionController@Update'));
      #Delete
      Route::get('/demo/question/delete/id-{id}',array('as'=>'Demo Question Delete' , 'desc'=>'entry & edit', 'uses' =>'DemoQuestionController@Delete'));

      #ChangeDescriptionStatus
      Route::get('/demo/question/change/description/status/{id}/{status}',array('as'=>'Demo Question Description Status Change' , 'desc'=>'entry & edit', 'uses' =>'DemoQuestionController@ChangeDescriptionStatus'));


      /*################
      ## Conditional Question Settings
      #################*/

      #getAllContent
      Route::get('/conditional/question/list',array('as'=>'Get All Conditional Question Content' , 'desc'=>'entry & Edit', 'uses' =>'ConditionalQuestionDetailsController@getAllContent'));
      #Create
      Route::get('/conditional/question/create/{campaign_id}/{question_id}',array('as'=>'Conditional Question Create' , 'desc'=>'entry & edit', 'uses' =>'ConditionalQuestionDetailsController@Create'));
      #Store
      Route::post('/conditional/question/save',array('as'=>'Conditional Question Save' , 'desc'=>'entry & edit', 'uses' =>'ConditionalQuestionDetailsController@Store'));

      #ChangeStatus
      Route::get('/conditional/question/change/status/{id}/{status}',array('as'=>'Conditional Question Status Change' , 'desc'=>'entry & edit', 'uses' =>'ConditionalQuestionDetailsController@ChangePublishStatus'));
      #Edit
      Route::get('/conditional/question/edit/id-{id}/{campaign_id}/{question_id}',array('as'=>'Conditional Question Edit' , 'desc'=>'entry & edit', 'uses' =>'ConditionalQuestionDetailsController@Edit'));
      #Update
      Route::post('/conditional/question/update/id-{id}/{campaign_id}/{question_id}',array('as'=>'Conditional Question Update' , 'desc'=>'entry & edit', 'uses' =>'ConditionalQuestionDetailsController@Update'));
      #Delete
      Route::get('/conditional/question/delete/id-{id}',array('as'=>'Conditional Question Delete' , 'desc'=>'entry & edit', 'uses' =>'ConditionalQuestionDetailsController@Delete'));


      /*################
      ## Target User Info
      #################*/

      #getAllContent
      Route::get('/target/user/list',array('as'=>'Target Customer List' , 'desc'=>'entry & Edit', 'uses' =>'TagetUserListController@targetUserList'));
      #Create
      Route::get('/target/user/create',array('as'=>'Target Customer Create' , 'desc'=>'entry & edit', 'uses' =>'TagetUserListController@addTargetUser'));
      #Store
      Route::post('/target/user/save',array('as'=>'Target User Save' , 'desc'=>'entry & edit', 'uses' =>'TagetUserListController@CSVTargetUserAdd'));

      Route::get('/target/user/info',array('as'=>'Select Target User Info' , 'desc'=>'entry & edit', 'uses' =>'TagetUserListController@userTargetCustomerList'));


      /*################
      ## Cpv Banks
      #################*/

      #getAllContent
      Route::get('/cpv/bank/list', array( 'as' => 'Mange Cpv Bank','desc' => 'Entry & Edit','uses' => 'CpvBankController@cpvBankList')); 
      #Store
      Route::post('/cpv/bank/save', array( 'as' => 'Cpv Bank Save','desc' => 'Entry & Edit','uses' => 'CpvBankController@Store'));
      #Edit
      Route::get('/cpv/bank/edit/{id}', array( 'as' => 'Cpv Bank Edit','desc' => 'Entry & Edit','uses' => 'CpvBankController@Edit'));
      #Update
      Route::post('/cpv/bank/update/{id}', array( 'as' => 'Cpv Bank Update','desc' => 'Entry & Edit','uses' => 'CpvBankController@Update'));
      #Delete
      Route::get('/cpv/bank/delete/{id}', array( 'as' => 'Cpv Bank Delete','desc' => 'Entry & Edit','uses' => 'CpvBankController@Delete'));
      #ChangeStatus
      Route::get('/cpv/bank/change/status/{id}/{status}', array( 'as' => 'Cpv Bank Status','desc' => 'Entry & Edit','uses' => 'CpvBankController@ChangeStatus'));


      /*################
      ## Cpv Customer Settings
      #################*/

      #Manage customers
      Route::get('/cpv/customer/list', array('as' => 'Cpv Customer', 'desc' => 'Entry & Edit', 'uses' => 'CpvCustomerController@mangeCustomers'));
      #Create Cpv Customer

      Route::post('/cpv/customer/save', array('as' => 'Cpv Customer', 'desc' => 'Entry & Edit', 'uses' => 'CpvCustomerController@Create'));

      #Edit Customer
      Route::get('/cpv/customer/edit/{id}',array('as' => 'Cpv Customer', 'desc' => 'Entry & Edit', 'uses' => 'CpvCustomerController@Edit'));

      #Update customer
      Route::post('/cpv/customer/update/{id}', array('as' => 'Cpv Customer', 'desc' => 'Entry & Edit', 'uses' => 'CpvCustomerController@Update'));

      #Delete Cpv Customer
      Route::get('/cpv/customer/delete/{id}', array('as' => 'Cpv Customer', 'desc' => 'Entry & Edit', 'uses' => 'CpvCustomerController@Delete'));

      #Change Status
      Route::get('/cpv/customer/change/status/{id}/{status}', array('as' => 'Cpv Customer', 'desc' => 'Entry & Edit', 'uses' => 'CpvCustomerController@changeStatus'));


      /*################
      ## Cpv Question
      #################*/

      #Create
      Route::get('/cpv/question/create', array('as' => 'Cpv Question Create', 'desc' => 'Entry & Edit', 'uses' => 'CpvQuestionController@Create'));

      #Store
      Route::post('/cpv/question/store', array('as' => 'Cpv Question Create', 'desc' => 'Entry & Edit', 'uses' => 'CpvQuestionController@Store'));

      #GetAllQuestion
      Route::get('/cpv/question/list', array('as' => 'Cpv Questions List', 'desc' => 'Entry & Edit', 'uses' => 'CpvQuestionController@GetAllQuestion'));

      #Edit
      Route::get('/cpv/question/edit/{id}', array('as' => 'Cpv Question Edit', 'desc' => 'Delete', 'uses' => 'CpvQuestionController@Edit'));

      #Update
      Route::post('/cpv/question/update/{id}', array('as' => 'Cpv Question Update', 'desc' => 'Delete', 'uses' => 'CpvQuestionController@Update'));

      #Delete
      Route::get('/cpv/question/delete/{id}', array('as' => 'Cpv Question Delete', 'desc' => 'Delete', 'uses' => 'CpvQuestionController@Delete'));

      #ChangeStatus
      Route::get('/cpv/question/change/status/{id}/{status}', array('as' => 'Cpv Question Update Status', 'desc' => 'Delete', 'uses' => 'CpvQuestionController@ChangeStatus'));


      /*################
      ## Cpv Requests
      #################*/
      Route::get('/cpv/requests/list', array('as' => 'Cpv Requests', 'desc' => 'Request List', 'uses' => 'CpvRequestController@getAllRequest'));
      Route::get('/cpv/request/provider/ans/{id}', array('as' => 'Cpv Provider Ans', 'desc' => 'Delete', 'uses' => 'CpvRequestController@getProviderAns'));
      Route::get('/cpv/request/consumer/ans/{id}', array('as' => 'Cpv Consumer Ans', 'desc' => 'Delete', 'uses' => 'CpvRequestController@getConsumerAns'));
      Route::post('/cpv/request/assign/{id}', array('as' => 'Cpv Requests', 'desc' => 'Assign request', 'uses' => 'CpvRequestController@assignRequest'));
});

      #DemoTraficAdd
      Route::get('/trafic/add',array('as'=>'Trafic add' , 'desc'=>'entry & edit', 'uses' =>'AdminPartnerController@traficSummery'));
      #TraficSummeryAdd
      Route::get('/trafic/summery',array('as'=>'Trafic Summery' , 'desc'=>'entry & edit', 'uses' =>'AdminPartnerController@traficAddSummery'));


      #Campaign Push
      Route::get('/campaign-push/{campaign_id}/send', array('as' => 'Campaign Push Notification', 'desc'=>'Campaign Push Notification','uses' => 'PushNotifyController@CampaignPushNotificationSend'));




/*
#####################
## Requester Module
######################
*/
Route::group(['middleware' => ['requester_auth']], function () {

      Route::get('/requester/dashboard',array('as'=>'Requester Dashboard' , 'uses' =>'AdminRequesterController@Dashboard'));

      Route::get('/requester/self/learning',array('as'=>'Requester Self Learning' , 'uses' =>'AdminRequesterController@requesterSelfLearning'));

      Route::get('/requester/profile',array('as'=>'Requester Profile' , 'uses' =>'AdminRequesterController@Profile'));

      Route::post('requester/profile/update',array('as'=>'Profile Update' , 'uses' =>'AdminRequesterController@ProfileUpdate'));

      Route::post('requester/profile/image/update',array('as'=>'Profile Image Update' , 'uses' =>'AdminRequesterController@ProfileImageUpdate'));

      Route::post('requester/change/password',array('as'=>'User Change Password' , 'uses' =>'AdminRequesterController@UserChangePassword'));


      /*################
      ## Campaign Settings
      #################*/

      #getAllContent
      Route::get('/requester/campaign/list',array('as'=>'Get All Campaign Content' , 'desc'=>'entry & Edit', 'uses' =>'AdminRequesterController@getAllContent'));
      #Create
      Route::get('/requester/campaign/create',array('as'=>'Campaign Create' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@Create'));
      #Store
      Route::post('/requester/campaign/save',array('as'=>'Campaign Save' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@Store'));

      #Edit
      Route::get('/requester/campaign/edit/id-{id}',array('as'=>'Campaign Edit' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@Edit'));
      #Update
      Route::post('/requester/campaign/update/id-{id}',array('as'=>'Campaign Update' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@Update'));
      #Delete
      Route::get('/requester/campaign/delete/id-{id}',array('as'=>'Campaign Delete' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@Delete'));

      Route::get('/requester/campaign/change/status/{id}/{status}',array('as'=>'Requester Campaign Status Change' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@ChangePublishStatus'));

      Route::get('/ajax/get/campaign/details/{id}',array('as'=>'Requester Campaign Details' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@AjaxCampaignDetails'));


      #RequesterCreateFromDemo
      Route::get('/requester/demo/campaign/create',array('as'=>'Requester Demo Campaign Create' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@CreateCampaignFromDemo'));
      #RequesterStoreForDemo
      Route::post('/requester/demo/campaign/save',array('as'=>'Requester Demo Campaign Save' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@StoreForDemo'));



      #Campaign Participate Countdown
      Route::get('/campaign/participate/countdown',array('as'=>'Campaign Participate Countdown' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@getAllContentCountdown'));

      Route::get('/requester/campaign/participate/countdown',array('as'=>'Campaign Participate Countdown' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@getAllQuestionContentCountdown'));

      Route::get('/requester/campaign/participate/question-{question_id}/{option}',array('as'=>'Category Wise Participate Count By Requester' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@getCategoryPercentForSingleQuestionAnswer'));

      Route::get('/requester/text/question/answer/participate/countdown',array('as'=>'Text Answer Campaign Countdown' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@textQuestionReport'));

      Route::get('/requester/ajax/get/text/question/by/campaign-{campaign_id}',array('as'=>'Text Question List' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@AjaxGetTextQuestion'));



      #Campaign Answer Question
      Route::get('/campaign/participate/question-{question_id}',array('as'=>'Campaign Participate' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@getAllSingleQuestionAnswer'));

      #Requester Payment List
      Route::get('/requester/payment/list',array('as'=>'Requester Payment List' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@RequesterPaymentList'));

      Route::get('/requester/campaign/excel/{campaign_id}',array('as'=>'Requester Excel Report' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@RequesterCampaignExcelReport'));

      Route::get('/all/campaign/participate/question-{question_id}/{option}',array('as'=>'Category Wise Participate Count By Requester' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@getCategoryPercentForSingleQuestionAnswer'));


      /*################
      ## Question Settings
      #################*/

      #getAllContent
      Route::get('/requester/question/list',array('as'=>'Get All Question Content' , 'desc'=>'entry & Edit', 'uses' =>'AdminRequesterController@getAllQuestion'));
      #Create
      Route::get('/requester/question/create',array('as'=>'Requester Question Create' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@QuestionCreate'));
      #Store
      Route::post('/requester/question/save',array('as'=>'Question Save' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@QuestionStore'));
      #ChangeStatus
      Route::get('/requester/question/change/status/{id}/{status}',array('as'=>'Question Status Change' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@ChangeQuestionPublishStatus'));
      #Edit
      Route::get('/requester/question/edit/id-{id}',array('as'=>'Question Edit' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@QuestionEdit'));
      #Update
      Route::post('/requester/question/update/id-{id}',array('as'=>'Question Update' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@QuestionUpdate'));
      #Delete
      Route::get('/requester/question/delete/id-{id}',array('as'=>'Question Delete' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@QuestionDelete'));

      #Create
      Route::get('/requester/text/question',array('as'=>'Requester Text Question Create' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@TextQuestionCreate'));
      #Store
      Route::post('/requester/text/question/save',array('as'=>'Requester Text Question Save' , 'desc'=>'entry & edit', 'uses' =>'AdminRequesterController@TextQuestionStore'));



      #SurveyCountSummery
      Route::get('/requester/date/wise/survey/countdown',array('as'=>'Date Wise Requester Campaign Countdown' , 'desc'=>'entry & edit', 'uses' =>'CampaignCountdownSummeryController@requesterList'));

      Route::get('/requester/add/date/wise/survey/countdown',array('as'=>'Add Date Wise Requester Survey Countdown' , 'desc'=>'entry & edit', 'uses' =>'CampaignCountdownSummeryController@getRequesterAllContentCountdown'));

      #analaytic report
      Route::get('/requester/nps/report',array('as'=>'Requester NPS Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@RequesterNpsReport'));

      Route::get('/requester/ces/report',array('as'=>'Requester CES Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@RequesterCesReport'));

      Route::get('/requester/csat/report',array('as'=>'Requester CSAT Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@RequesterCsatReport'));

      Route::get('/ajax/get/question/by/requester/campaign-{campaign_id}',array('as'=>'Question List' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@AjaxGetQuestion'));


      Route::get('/requester/corelation/report',array('as'=>'Requester Corelation Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@RequesterCorelationReport'));

      Route::get('/requester/ajax/get/answer/by/question-{question_id}',array('as'=>'Requester Answer List' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@RequesterAjaxGetAnswer'));

      Route::get('/requester/corelation/user/details/{campaign_id}/{question_id}/{option}/{independent_question}/{independent_option}',array('as'=>'Requester Corelation Wise Participate' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@RequesterCorelationUserDetails'));

      #final report
      Route::get('/requester/campaign/final/report',array('as'=>'Campaign Status' , 'desc'=>'entry & edit', 'uses' =>'RequesterAllReportController@getCampaignFinalReport'));

      Route::get('/requester/campaign/report/genarate',array('as'=>'Campaign Report Generate' , 'desc'=>'entry & edit', 'uses' =>'RequesterAllReportController@generateAllReport'));

      Route::get('/requester/final/nps/report',array('as'=>'NPS Report' , 'desc'=>'entry & edit', 'uses' =>'RequesterAllReportController@getNPSFinalReport'));

      Route::get('/requester/final/ces/report',array('as'=>'CES Report' , 'desc'=>'entry & edit', 'uses' =>'RequesterAllReportController@getCESFinalReport'));

      Route::get('/requester/final/csat/report',array('as'=>'CSAT Report' , 'desc'=>'entry & edit', 'uses' =>'RequesterAllReportController@getCSATFinalReport'));

});


/*
#####################
## Surveyer Module
######################
*/
Route::group(['middleware' => ['surveyer_auth']], function () {

      Route::get('/surveyer/dashboard',array('as'=>'Surveyer Dashboard' , 'uses' =>'AdminSurveyerController@Dashboard'));

      Route::get('/surveyer/profile',array('as'=>'Surveyer Profile' , 'uses' =>'AdminSurveyerController@Profile'));

      Route::post('surveyer/profile/update',array('as'=>'Profile Update' , 'uses' =>'AdminSurveyerController@ProfileUpdate'));

      Route::post('surveyer/profile/image/update',array('as'=>'Profile Image Update' , 'uses' =>'AdminSurveyerController@ProfileImageUpdate'));

      Route::post('surveyer/change/password',array('as'=>'User Change Password' , 'uses' =>'AdminSurveyerController@UserChangePassword'));


      /*#######################
      ## Question Answer Settings
      #########################*/

      #getAllCampaign
      Route::get('/surveyer/participate/campaign/list',array('as'=>'Active Campaign List' , 'desc'=>'entry & Edit', 'uses' =>'AdminSurveyerController@getAllCampaign'));

      #Campaign Participate Countdown
      Route::get('/surveyer/participate/countdown',array('as'=>'Surveyer Campaign Participate Countdown' , 'desc'=>'entry & edit', 'uses' =>'AdminSurveyerController@getAllContentCountdown'));

      #Campaign Answer Question
      Route::get('/surveyer/participate/question-{question_id}',array('as'=>'Surveyer Participate' , 'desc'=>'entry & edit', 'uses' =>'AdminSurveyerController@getAllSingleQuestionAnswer'));

      #Surveyer Payment List
      Route::get('/surveyer/payment/list',array('as'=>'Surveyer Payment List' , 'desc'=>'entry & edit', 'uses' =>'AdminSurveyerController@SurveyerPaymentList'));






      #getAllContent
      Route::get('/surveyer/question/answer/list',array('as'=>'Surveyer Campaign Answer List' , 'desc'=>'entry & Edit', 'uses' =>'AdminSurveyerController@getAllContent'));

      #Create
      Route::get('/surveyer/question/answer/{surveyer_id}/{campaign_id}/{question_position}',array('as'=>'Question Answer Create' , 'desc'=>'entry & Edit', 'uses' =>'AdminSurveyerController@FirstQuestionAnswer'));

      #AjaxGetZone
      Route::get('/ajax/get/zone/by/district-{district}',array('as'=>'Ajax Get Zone' , 'desc'=>'entry & Edit', 'uses' =>'AdminSurveyerController@AjaxGetZone'));

      Route::get('/surveyer/all/question/answer/{participate_mobile}/{surveyer_id}/{campaign_id}/{question_position}',array('as'=>'All Question Answer Create' , 'desc'=>'entry & Edit', 'uses' =>'AdminSurveyerController@QuestionAnswer'));

      #Store
      Route::post('/surveyer/question/answer/save/{surveyer_id}/{campaign_id}/{question_position}',array('as'=>'Question Answer Save' , 'desc'=>'entry & edit', 'uses' =>'AdminSurveyerController@Store'));

      Route::post('/surveyer/question/answer/save/{participate_mobile}/{surveyer_id}/{campaign_id}/{question_position}',array('as'=>'Question Answer Save' , 'desc'=>'entry & edit', 'uses' =>'AdminSurveyerController@QuestionAnswerStore'));

      #ChangeStatus
      Route::get('/surveyer/question/answer/change/status/{id}/{status}',array('as'=>'Question Answer Status Change' , 'desc'=>'entry & edit', 'uses' =>'AdminSurveyerController@ChangePublishStatus'));



});

/*
#####################
## Partner Module
######################
*/
Route::group(['middleware' => ['partner_auth']], function () {

      Route::get('/partner/dashboard',array('as'=>'Partner Dashboard' , 'uses' =>'AdminPartnerController@Dashboard'));

      Route::get('/partner/profile',array('as'=>'Partner Profile' , 'uses' =>'AdminPartnerController@Profile'));

      Route::post('/partner/profile/update',array('as'=>'Profile Update' , 'uses' =>'AdminPartnerController@ProfileUpdate'));

      Route::post('/partner/profile/image/update',array('as'=>'Profile Image Update' , 'uses' =>'AdminPartnerController@ProfileImageUpdate'));

      Route::post('/partner/change/password',array('as'=>'User Change Password' , 'uses' =>'AdminPartnerController@UserChangePassword'));



      #Campaign Trafic Countdown
      Route::get('/trafic/countdown',array('as'=>'Trafic Countdown' , 'desc'=>'entry & edit', 'uses' =>'AdminPartnerController@getAllContentCountdown'));

      #Requester Payment List
      Route::get('/Partner/campaign/excel/{campaign_id}',array('as'=>'Excel Report' , 'desc'=>'entry & edit', 'uses' =>'AdminPartnerController@RequesterCampaignExcelReport'));

});

      Route::get('/test/chart',array('as'=>'chart' , 'uses' =>'AdminController@chart'));
      Route::get('/test/table',array('as'=>'table' , 'uses' =>'AdminController@table'));
      Route::get('/user/point',array('as'=>'User Point' , 'uses' =>'AdminController@userPointCount'));


Route::get('/app-tokenDD', function () {
      $secretKey = Config('app.appToken');
      $format = \App\System::RandomStringNum(18)."::$secretKey::".date('YmdHis');
      $encrypToken = \App\System::EncryptData($format);
      $decrypToken = \App\System::DecryptData($encrypToken);
      
      echo "$encrypToken";
      // echo "<br>";
      // echo "$decrypToken";
});


### Cash Clear ####

Route::get('/portal-cache-clear',function(){

    try {

        $exitCode = Artisan::call('config:cache');
        $exitCode = Artisan::call('cache:clear');
        $exitCode = Artisan::call('view:clear');

        echo "cache clear successfully completed";


    } catch (\Exception $e) {
        $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
        echo $$message;
    }


});

##################### END OF Common Auth #######################################




