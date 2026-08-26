<?php

namespace App\Traits;

use DB;
use File;
use ImgUploader;
use App\School;
use Carbon\Carbon;

trait SchoolTrait
{

    private function deleteSchoolLogo($id)
    {
        try {
            $school = School::findOrFail($id);
            $image = $school->logo;
            if (!empty($image)) {
                File::delete(ImgUploader::real_public_path() . 'school_logos/thumb/' . $image);
                File::delete(ImgUploader::real_public_path() . 'school_logos/mid/' . $image);
                File::delete(ImgUploader::real_public_path() . 'school_logos/' . $image);
            }
            return 'ok';
        } catch (ModelNotFoundException $e) {
            return 'notok';
        }
    }

    private function getSchoolIdsAndNumJobs($limit = 16)
    {
        return DB::table('jobs')
                        ->select('school_id', DB::raw('COUNT(jobs.school_id) AS num_jobs'))
                        ->groupBy('school_id')
                        ->orderBy('num_jobs', 'DESC')
                        ->limit($limit)
                        ->get();
    }

    private function getIndustryIdsFromschools($limit = 16)
    {
        $schools = School::select('industry_id')->active()->whereHas('jobs', function ($query) {
                    $query->where('expiry_date', '>' ,Carbon::now())->active()->notExpire();
                })->withCount(['jobs' => function ($query) {
                        $query->active()->notExpire();
                    }])->get();

        $industries_array = [];
        foreach ($schools as $school) {
            if (isset($industries_array[$school->industry_id])) {
                $industries_array[$school->industry_id] = $industries_array[$school->industry_id] + $school->jobs_count;
            } else {
                $industries_array[$school->industry_id] = $school->jobs_count;
            }
        }
        arsort($industries_array);
        return array_slice($industries_array, 0, $limit - 1, true);
    }

    private function getSchoolSEO($school)
    {
        $title = $school->name;
		
		$description = 'School ';
        $keywords = '';

        $description .= ' ' . $school->name;
        $keywords .= $school->name . ',';

        $description .= ' ' . $school->getIndustry('industry');
        $keywords .= $school->getIndustry('industry') . ',';

        $description .= ' ' . $school->getOwnershipType('ownership_type');
        $keywords .= $school->getOwnershipType('ownership_type') . ',';

        $description .= ' ' . $school->location;
        $keywords .= $school->location . ',';

        //$description .= ' ' . $school->description;
        //$keywords .= $school->description . ',';

        $description .= ' ' . $school->getCountry('country');
        $keywords .= $school->getCountry('country') . ',';

        $description .= ' ' . $school->getState('state');
        $keywords .= $school->getState('state') . ',';

        $description .= ' ' . $school->getCity('city');
        $keywords .= $school->getCity('city') . ',';

        $seo = (object) array(
                    'seo_title' => $title,
                    'seo_description' => $description,
                    'seo_keywords' => $keywords,
                    'seo_other' => ''
        );
        return $seo;
    }

}
