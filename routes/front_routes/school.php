<?php
Route::get('school-packages', 'School\SchoolController@resume_search_packages')->name('school.packages');
Route::get('unloced-seekers', 'School\SchoolController@unlocked_users')->name('school.unloced-users');
Route::get('unlock/{user}', 'School\SchoolController@unlock')->name('school.unlock');
Route::get('school-home', 'School\SchoolController@index')->name('school.home');
Route::get('schools', 'School\SchoolsController@school_listing')->name('school.listing');
Route::get('school-profile', 'School\SchoolController@schoolProfile')->name('school.profile');
Route::put('update-school-profile', 'School\SchoolController@updateSchoolProfile')->name('update.school.profile');
Route::get('posted-jobs', 'School\SchoolController@postedJobs')->name('posted.jobs');
Route::get('school/{slug}', 'School\SchoolController@schoolDetail')->name('school.detail');
Route::post('contact-school-message-send', 'School\SchoolController@sendContactForm')->name('contact.school.message.send');
Route::post('contact-applicant-message-send', 'School\SchoolController@sendApplicantContactForm')->name('contact.applicant.message.send');
Route::get('list-applied-users/{job_id}', 'School\SchoolController@listAppliedUsers')->name('list.applied.users');
Route::get('list-hired-users/{job_id}', 'School\SchoolController@listHiredUsers')->name('list.hired.users');
Route::get('list-favourite-applied-users/{job_id}', 'School\SchoolController@listFavouriteAppliedUsers')->name('list.favourite.applied.users');
Route::get('add-to-favourite-applicant/{application_id}/{user_id}/{job_id}/{school_id}', 'School\SchoolController@addToFavouriteApplicant')->name('add.to.favourite.applicant');
Route::get('remove-from-favourite-applicant/{application_id}/{user_id}/{job_id}/{school_id}', 'School\SchoolController@removeFromFavouriteApplicant')->name('remove.from.favourite.applicant');
Route::get('hire-from-favourite-applicant/{application_id}/{user_id}/{job_id}/{school_id}', 'School\SchoolController@hireFromFavouriteApplicant')->name('hire.from.favourite.applicant');


Route::get('removed-from-hired-applicant/{application_id}/{user_id}/{job_id}/{school_id}', 'School\SchoolController@removehireFromFavouriteApplicant')->name('remove.hire.from.favourite.applicant');
Route::get('applicant-profile/{application_id}', 'School\SchoolController@applicantProfile')->name('applicant.profile');
Route::get('reject-applicant-profile/{application_id}', 'School\SchoolController@rejectApplicantProfile')->name('reject.applicant.profile');
Route::get('user-profile/{id}', 'School\SchoolController@userProfile')->name('user.profile');
Route::get('school-followers', 'School\SchoolController@schoolFollowers')->name('school.followers');
/* Route::get('school-messages', 'School\SchoolController@schoolMessages')->name('school.messages'); */
Route::post('submit-message-seeker', 'SchoolMessagesController@submitnew_message_seeker')->name('submit-message-seeker');

Route::get('school-messages', 'SchoolMessagesController@all_messages')->name('school.messages');
Route::get('append-messages', 'SchoolMessagesController@append_messages')->name('append-message');
Route::get('append-only-messages', 'SchoolMessagesController@appendonly_messages')->name('append-only-message');
Route::post('school-submit-messages', 'SchoolMessagesController@submit_message')->name('school.submit-message');
Route::get('school-message-detail/{id}', 'School\SchoolController@schoolMessageDetail')->name('school.message.detail');
