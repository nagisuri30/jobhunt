<?php



/* * ******  School Start ********** */

Route::get('list-schools', array_merge(['uses' => 'Admin\SchoolController@indexSchools'], $all_users))->name('list.schools');

Route::get('list-payment-history', array_merge(['uses' => 'Admin\SchoolController@indexSchoolsHistory'], $all_users))->name('list.payment.hostory');

Route::get('fetch-payment-history', array_merge(['uses' => 'Admin\SchoolController@fetchSchoolsHistory'], $all_users))->name('fetch.data.schoolsHistory');

Route::get('create-school', array_merge(['uses' => 'Admin\SchoolController@createSchool'], $all_users))->name('create.school');

Route::post('store-school', array_merge(['uses' => 'Admin\SchoolController@storeSchool'], $all_users))->name('store.school');

Route::get('edit-school/{id}', array_merge(['uses' => 'Admin\SchoolController@editSchool'], $all_users))->name('edit.school');

Route::put('update-school/{id}', array_merge(['uses' => 'Admin\SchoolController@updateSchool'], $all_users))->name('update.school');

Route::delete('delete-school', array_merge(['uses' => 'Admin\SchoolController@deleteSchool'], $all_users))->name('delete.school');

Route::get('fetch-schools', array_merge(['uses' => 'Admin\SchoolController@fetchSchoolsData'], $all_users))->name('fetch.data.schools');

Route::put('make-active-school', array_merge(['uses' => 'Admin\SchoolController@makeActiveSchool'], $all_users))->name('make.active.school');

Route::put('make-not-active-school', array_merge(['uses' => 'Admin\SchoolController@makeNotActiveSchool'], $all_users))->name('make.not.active.school');

Route::put('make-featured-school', array_merge(['uses' => 'Admin\SchoolController@makeFeaturedSchool'], $all_users))->name('make.featured.school');

Route::put('make-not-featured-school', array_merge(['uses' => 'Admin\SchoolController@makeNotFeaturedSchool'], $all_users))->name('make.not.featured.school');

/* * ****** End School ********** */