<?php



namespace App\Traits;



use DB;

use Carbon\Carbon;

use App\School;



trait SchoolPackageTrait

{



    public function addSchoolPackage($school, $package,$method='')

    {

        $now = Carbon::now();

        $school->package_id = $package->id;

        $school->package_start_date = $now;

        $school->package_end_date = $now->addDays($package->package_num_days);

        $school->jobs_quota = $package->package_num_listings;

        $school->availed_jobs_quota = 0;

        $school->payment_method = $method;

        $school->update();

    }

    public function addSchoolSearchPackage($school, $package,$method='')

    {

        $now = Carbon::now();

        $school->cvs_package_id = $package->id;

        $school->cvs_package_start_date = $now;

        $school->cvs_package_end_date = $now->addDays($package->package_num_days);

        $school->cvs_quota = $package->package_num_listings;

        $school->availed_cvs_quota = 0;

        $school->payment_method = $method;

        $school->update();

       

    }

    public function updateSchoolPackage($school, $package,$method='')

    {

        $package_end_date = $school->package_end_date;

        $current_end_date = Carbon::createFromDate($package_end_date->format('Y'), $package_end_date->format('m'), $package_end_date->format('d'));



        $school->package_id = $package->id;

        $school->package_end_date = $current_end_date->addDays($package->package_num_days);

        $school->jobs_quota = ($school->jobs_quota - $school->availed_jobs_quota) + $package->package_num_listings;

        $school->availed_jobs_quota = 0;

        $school->payment_method = $method;

        $school->update();

    }

    public function updateSchoolSearchPackage($school, $package,$method='')

    {

        $cvs_package_end_date = $school->cvs_package_end_date;

        $current_end_date = Carbon::createFromDate(Carbon::parse($cvs_package_end_date)->format('Y'), Carbon::parse($cvs_package_end_date)->format('m'), Carbon::parse($cvs_package_end_date)->format('d'));



        $school->cvs_package_id = $package->id;

        $school->cvs_package_end_date = $current_end_date->addDays($package->package_num_days);

        $school->cvs_quota = ($school->cvs_quota - $school->availed_cvs_quota) + $package->package_num_listings;

        $school->payment_method = $method;

        $school->availed_cvs_quota = 0;

        $school->update();

    }



}

