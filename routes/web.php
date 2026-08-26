<?php

/*
  |--------------------------------------------------------------------------
  | Web Routes
  |--------------------------------------------------------------------------
  |
  | Here is where you can register web routes for your application. These
  | routes are loaded by the RouteServiceProvider within a group which
  | contains the "web" middleware group. Now create something great!
  |
 */

$real_path = realpath(__DIR__) . DIRECTORY_SEPARATOR . 'front_routes' . DIRECTORY_SEPARATOR;

/* * ******** IndexController ************ */
Route::get('/', 'IndexController@index')->name('index');
Route::get('/check-time', 'IndexController@checkTime')->name('check-time');
Route::post('set-locale', 'IndexController@setLocale')->name('set.locale');


/* * ******** HomeController ************ */
Route::get('home', 'HomeController@index')->name('home');

/* * ******** TypeAheadController ******* */
Route::get('typeahead-currency_codes', 'TypeAheadController@typeAheadCurrencyCodes')->name('typeahead.currency_codes');

/* * ******** FaqController ******* */
Route::get('faq', 'FaqController@index')->name('faq');

/* * ******** CronController ******* */
Route::get('check-package-validity', 'CronController@checkPackageValidity');

/* * ******** Verification ******* */
Route::get('email-verification/error', 'Auth\RegisterController@getVerificationError')->name('email-verification.error');
Route::get('email-verification/check/{token}', 'Auth\RegisterController@getVerification')->name('email-verification.check');
Route::get('school-email-verification/error', 'School\Auth\RegisterController@getVerificationError')->name('school.email-verification.error');
Route::get('school-email-verification/check/{token}', 'School\Auth\RegisterController@getVerification')->name('school.email-verification.check');
/* * ***************************** */

// Sociallite Start

// OAuth Routes
Route::get('login/jobseeker/{provider}', 'Auth\LoginController@redirectToProvider');
Route::get('login/jobseeker/{provider}/callback', 'Auth\LoginController@handleProviderCallback');
Route::get('login/employer/{provider}', 'School\Auth\LoginController@redirectToProvider');
Route::get('login/employer/{provider}/callback', 'School\Auth\LoginController@handleProviderCallback');

// Sociallite End
/* * ***************************** */

Route::post('tinymce-image_upload-front', 'TinyMceController@uploadImage')->name('tinymce.image_upload.front');
Route::get('cronjob/send-alerts', 'AlertCronController@index')->name('send-alerts');
Route::post('subscribe-newsletter', 'SubscriptionController@getSubscription')->name('subscribe.newsletter');

/* * ******** OrderController ************ */
include_once($real_path . 'order.php');

/* * ******** CmsController ************ */
include_once($real_path . 'cms.php');

/* * ******** JobController ************ */
include_once($real_path . 'job.php');

/* * ******** ContactController ************ */
include_once($real_path . 'contact.php');

/* * ******** SchoolController ************ */
include_once($real_path . 'school.php');

/* * ******** AjaxController ************ */
include_once($real_path . 'ajax.php');

/* * ******** UserController ************ */
include_once($real_path . 'site_user.php');

/* * ******** User Auth ************ */
Auth::routes();

/* * ******** School Auth ************ */
include_once($real_path . 'school_auth.php');

/* * ******** Admin Auth ************ */
include_once($real_path . 'admin_auth.php');

Route::get('blog', 'BlogController@index')->name('blogs');
Route::get('blog/search', 'BlogController@search')->name('blog-search');
Route::get('blog/{slug}', 'BlogController@details')->name('blog-detail');
Route::get('/blog/category/{blog}', 'BlogController@categories')->name('blog-category');
Route::get('/school-change-message-status', 'SchoolMessagesController@change_message_status')->name('school-change-message-status');
Route::get('/seeker-change-message-status', 'Job\SeekerSendController@change_message_status')->name('seeker-change-message-status');
Route::get('/sitemap', 'SitemapController@index');
Route::get('/sitemap/schools', 'SitemapController@schools');
Route::get('job8', 'Job8Controller@job8')->name('job8');
Route::get('cronjob/delete-jobs', 'Job8Controller@delete_jobs')->name('delete-jobs');
Route::get('cronjob/amend-jobs', 'Job8Controller@amend_jobs')->name('amend-jobs');
Route::get('cronjob/set-count-industry', 'Job8Controller@set_count_industry')->name('set_count_industry');
Route::get('cronjob/set-total-count', 'Job8Controller@set_total_count')->name('set_total_count');
Route::get('cronjob/set-total-country', 'Job8Controller@set_count_country')->name('set_count_country');
Route::get('cronjob/set-total-schools', 'Job8Controller@set_count_school')->name('set_count_school');
Route::get('cronjob/set-total-jobType', 'Job8Controller@set_count_jobType')->name('set_count_jobType');
Route::get('cronjob/remove-duplicates', 'Job8Controller@remove_duplicates')->name('remove_duplicates');
Route::get('cronjob/set-count-school', 'Job8Controller@set_count_school')->name('set_count_school');
Route::get('cronjob/remove-duplicate-schools', 'Job8Controller@remove_duplicates')->name('remove-duplicate-schools');
Route::get('cronjob/recover-schools', 'Job8Controller@recover_schools')->name('recover-schools');
Route::get('cronjob/recover-jobs', 'Job8Controller@recover_jobs')->name('recover-jobs');
Route::get('set-location', 'Job8Controller@set_location')->name('set_location');
Route::post('ajax_upload_file','FilerController::class@upload')->name('filer.image-upload');
Route::post('ajax_remove_file','FilerController::class@fileDestroy')->name('filer.image-remove');

Route::get('/clear-cache', function () {

  $exitCode = Artisan::call('config:clear');
  $exitCode = Artisan::call('cache:clear');
  $exitCode = Artisan::call('config:cache');
  return 'DONE'; //Return anything

});


/* * ******** School Register ************ */
Route::get('school_register', 'School\Auth\RegisterController@showSchoolRegistrationForm')->name('school_register');

/* * ******** Educator Register ************ */
Route::get('educator_register', 'Auth\RegisterController@showEducatorRegistrationForm')->name('educator_register');

/* * ******** Thank You ************ */
Route::get('thankyou', 'Auth\RegisterController@showThankYou')->name('thankyou');

/* * ******** Full Calender ************ */
include_once($real_path . 'fullcalendar.php');