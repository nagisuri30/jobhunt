<?php



namespace App\Http\Controllers\Admin;



use Hash;

use File;

use ImgUploader;

use Auth;

use DB;

use Input;

use Redirect;

use App\Package;

use App\School;

use App\Country;

use App\State;

use App\City;

use App\Industry;

use App\OwnershipType;

use Carbon\Carbon;

use App\Helpers\MiscHelper;

use App\Helpers\DataArrayHelper;

use App\Http\Requests;

use Illuminate\Http\Request;

use Illuminate\Database\Eloquent\ModelNotFoundException;

use DataTables;

use App\Http\Requests\SchoolFormRequest;

use App\Http\Controllers\Controller;

use App\Traits\SchoolTrait;

use App\Traits\SchoolPackageTrait;

use Illuminate\Support\Str;



class SchoolController extends Controller

{



    use SchoolTrait;

    use SchoolPackageTrait;



    /**

     * Create a new controller instance.

     *

     * @return void

     */

    public function __construct()

    {

        //

    }



    public function indexSchools()

    {

        return view('admin.school.index');

    }

    public function indexSchoolsHistory()

    {
        $packages = Package::where('package_for','employer')->pluck('package_title','id')->toArray();
        return view('admin.school.payment_history')->with('packages',$packages);

    }

    public function fetchSchoolsHistory(Request $request)

    {

        $schools = School::select('*');

        return Datatables::of($schools)

                        ->filter(function ($query) use ($request) {

                            if ($request->has('name') && !empty($request->name)) {

                                $query->where('schools.name', 'like', "%{$request->get('name')}%");

                            }

                            if ($request->has('payment_method') && !empty($request->payment_method)) {

                                $query->where('schools.payment_method', 'like', "%{$request->get('payment_method')}%");

                            }

                            if ($request->has('package') && !empty($request->package)) {

                                $query->where('schools.package_id',$request->get('package'));

                            }

                            $query->where('package_start_date','!=','')->orderBy('package_start_date', 'DESC');

                            
                           

                        })

                        ->addColumn('payment_method', function ($schools) {

                            return $schools->payment_method;

                        })

                        ->addColumn('package', function ($schools) {
                            $package = Package::findOrFail($schools->package_id);
                            return $package->package_title;

                        })

                        ->addColumn('package_start_date', function ($schools) {
                            
                            return date('d-m-Y',strtotime($schools->package_start_date));

                        })

                        ->addColumn('package_end_date', function ($schools) {
                            
                            return date('d-m-Y',strtotime($schools->package_end_date));

                        })


                        ->rawColumns(['package_start_date', 'package_end_date'])

                        ->setRowId(function($schools) {

                            return 'schoolDtRow' . $schools->id;

                        })

                        ->make(true);

        //$query = $dataTable->getQuery()->get();

        //return $query;

    }

    public function createSchool()

    {

        $countries = DataArrayHelper::defaultCountriesArray();

        $industries = DataArrayHelper::defaultIndustriesArray();

        $ownershipTypes = DataArrayHelper::defaultOwnershipTypesArray();

        $packages = Package::select('id', DB::raw("CONCAT(`package_title`, ', $', `package_price`, ', Days:', `package_num_days`, ', Listings:', `package_num_listings`) AS package_detail"))->where('package_for', 'like', 'employer')->pluck('package_detail', 'id')->toArray();



        return view('admin.school.add')

                        ->with('countries', $countries)

                        ->with('industries', $industries)

                        ->with('ownershipTypes', $ownershipTypes)

                        ->with('packages', $packages);

    }



    public function storeSchool(SchoolFormRequest $request)

    {

        $school = new School();

        /*         * **************************************** */

        if ($request->hasFile('logo')) {

            $image = $request->file('logo');

            $fileName = ImgUploader::UploadImage('school_logos', $image, $request->input('name'), 300, 300, false);

            $school->logo = $fileName;

        }

        /*         * ************************************** */

        $school->name = $request->input('name');

        $school->email = $request->input('email');

        if (!empty($request->input('password'))) {

            $school->password = Hash::make($request->input('password'));

        }

        $school->deligate = $request->input('deligate');

        $school->industry_id = $request->input('industry_id');

        $school->ownership_type_id = $request->input('ownership_type_id');

        $school->description = $request->input('description');

        $school->location = $request->input('location');

        $school->student_enrollments = $request->input('student_enrollments');

        $school->abn = $request->input('abn');

        $school->map = $request->input('map');

        $school->no_of_offices = $request->input('no_of_offices');

        $website = $request->input('website');

        $school->website = (false === strpos($website, 'http')) ? 'http://' . $website : $website;

        $school->no_of_employees = $request->input('no_of_employees');

        $school->established_in = $request->input('established_in');

        $school->fax = $request->input('fax');

        $school->phone = $request->input('phone');

        $school->facebook = $request->input('facebook');

        $school->twitter = $request->input('twitter');

        $school->linkedin = $request->input('linkedin');

        $school->google_plus = $request->input('google_plus');

        $school->pinterest = $request->input('pinterest');

        $school->country_id = $request->input('country_id');

        $school->state_id = $request->input('state_id');

        $school->city_id = $request->input('city_id');

        $school->is_active = $request->input('is_active');

        $school->is_featured = $request->input('is_featured');

        $school->save();

        /*         * ******************************* */

        $school->slug = Str::slug($school->name, '-') . '-' . $school->id;

        /*         * ******************************* */

        $school->update();

        /*         * ************************************ */

        if ($request->has('school_package_id') && $request->input('school_package_id') > 0) {

            $package_id = $request->input('school_package_id');

            $package = Package::find($package_id);

            $this->addSchoolPackage($school, $package);

        }

        /*         * ************************************ */

        flash('School has been added!')->success();

        return \Redirect::route('edit.school', array($school->id));

    }



    public function editSchool($id)

    {

        $countries = DataArrayHelper::defaultCountriesArray();

        $industries = DataArrayHelper::defaultIndustriesArray();

        $ownershipTypes = DataArrayHelper::defaultOwnershipTypesArray();



        $school = School::findOrFail($id);

        if ($school->package_id > 0) {

            $package = Package::find($school->package_id);

            $packages = Package::select('id', DB::raw("CONCAT(`package_title`, ', $', `package_price`, ', Days:', `package_num_days`, ', Listings:', `package_num_listings`) AS package_detail"))->where('package_for', 'like', 'employer')->where('id', '<>', $school->package_id)->where('package_price', '>=', $package->package_price)->pluck('package_detail', 'id')->toArray();

        } else {

            $packages = Package::select('id', DB::raw("CONCAT(`package_title`, ', $', `package_price`, ', Days:', `package_num_days`, ', Listings:', `package_num_listings`) AS package_detail"))->where('package_for', 'like', 'employer')->pluck('package_detail', 'id')->toArray();

        }



        return view('admin.school.edit')

                        ->with('school', $school)

                        ->with('countries', $countries)

                        ->with('industries', $industries)

                        ->with('ownershipTypes', $ownershipTypes)

                        ->with('packages', $packages);

    }



    public function updateSchool($id, SchoolFormRequest $request)

    {

        $school = School::findOrFail($id);

        /*         * **************************************** */

        if ($request->hasFile('logo')) {

            $is_deleted = $this->deleteSchoolLogo($school->id);

            $image = $request->file('logo');

            $fileName = ImgUploader::UploadImage('school_logos', $image, $request->input('name'), 300, 300, false);

            $school->logo = $fileName;

        }

        /*         * ************************************** */

        $school->name = $request->input('name');

        $school->email = $request->input('email');

        if (!empty($request->input('password'))) {

            $school->password = Hash::make($request->input('password'));

        }

        $school->deligate = $request->input('deligate');

        $school->industry_id = $request->input('industry_id');

        $school->ownership_type_id = $request->input('ownership_type_id');

        $school->description = $request->input('description');

        $school->location = $request->input('location');

        $school->student_enrollments = $request->input('student_enrollments');

        $school->abn = $request->input('abn');

        $school->map = $request->input('map');

        $school->no_of_offices = $request->input('no_of_offices');

        $website = $request->input('website');

        $school->website = (false === strpos($website, 'http')) ? 'http://' . $website : $website;

        $school->no_of_employees = $request->input('no_of_employees');

        $school->established_in = $request->input('established_in');

        $school->fax = $request->input('fax');

        $school->phone = $request->input('phone');

        $school->facebook = $request->input('facebook');

        $school->twitter = $request->input('twitter');

        $school->linkedin = $request->input('linkedin');

        $school->google_plus = $request->input('google_plus');

        $school->pinterest = $request->input('pinterest');

        $school->country_id = $request->input('country_id');

        $school->state_id = $request->input('state_id');

        $school->city_id = $request->input('city_id');

        $school->is_active = $request->input('is_active');

        $school->is_featured = $request->input('is_featured');



        $school->slug = Str::slug($school->name, '-') . '-' . $school->id;

        $school->update();



        /*         * ************************************ */

        if ($request->has('school_package_id') && $request->input('school_package_id') > 0) {

            $package_id = $request->input('school_package_id');

            $package = Package::find($package_id);

            if ($school->package_id > 0) {

                $this->updateSchoolPackage($school, $package);

            } else {

                $this->addSchoolPackage($school, $package);

            }

        }

        /*         * ************************************ */

        flash('School has been updated!')->success();

        return \Redirect::route('edit.school', array($school->id));

    }



    public function deleteSchool(Request $request)

    {

        $id = $request->input('id');

        try {

            $school = School::findOrFail($id);

            $this->deleteSchoolLogo($school->id);

            $school->delete();

            return 'ok';

        } catch (ModelNotFoundException $e) {

            return 'notok';

        }

    }



    public function fetchSchoolsData(Request $request)

    {

        
        $schools = School::select([

                    'schools.id',

                    'schools.name',

                    'schools.email',

                    'schools.password',

                    'schools.deligate',

                    'schools.industry_id',

                    'schools.ownership_type_id',

                    'schools.description',

                    'schools.location',

                    'schools.student_enrollments',

                    'schools.abn',

                    'schools.no_of_offices',

                    'schools.website',

                    'schools.no_of_employees',

                    'schools.established_in',

                    'schools.fax',

                    'schools.phone',

                    'schools.logo',

                    'schools.country_id',

                    'schools.state_id',

                    'schools.city_id',

                    'schools.is_active',

                    'schools.is_featured',

        ]);


        return Datatables::of($schools)

                        ->filter(function ($query) use ($request) {

                            if ($request->has('name') && !empty($request->name)) {

                                $query->where('schools.name', 'like', "%{$request->get('name')}%");

                            }

                            if ($request->has('email') && !empty($request->email)) {

                                $query->where('schools.email', 'like', "%{$request->get('email')}%");

                            }

                            if ($request->has('is_active') && $request->is_active != -1) {

                                $query->where('schools.is_active', '=', "{$request->get('is_active')}");

                            }

                            if ($request->has('is_featured') && $request->is_featured != -1) {

                                $query->where('schools.is_featured', '=', "{$request->get('is_featured')}");

                            }

                        })

                        ->addColumn('is_active', function ($schools) {

                            return ((bool) $schools->is_active) ? 'Yes' : 'No';

                        })

                        ->addColumn('is_featured', function ($schools) {

                            return ((bool) $schools->is_featured) ? 'Yes' : 'No';

                        })

                        ->addColumn('action', function ($schools) {

                            /*                             * ************************* */

                            $activeTxt = 'Make Active';

                            $activeHref = 'makeActive(' . $schools->id . ');';

                            $activeIcon = 'square-o';

                            if ((int) $schools->is_active == 1) {

                                $activeTxt = 'Make InActive';

                                $activeHref = 'makeNotActive(' . $schools->id . ');';

                                $activeIcon = 'check-square-o';

                            }

                            /*                             * ************************* */

                            $featuredTxt = 'Make Featured';

                            $featuredHref = 'makeFeatured(' . $schools->id . ');';

                            $featuredIcon = 'square-o';

                            if ((int) $schools->is_featured == 1) {

                                $featuredTxt = 'Make Not Featured';

                                $featuredHref = 'makeNotFeatured(' . $schools->id . ');';

                                $featuredIcon = 'check-square-o';

                            }

                            return '

				<div class="btn-group">

					<button class="btn btn-warning dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Action

						<i class="fa fa-angle-down"></i>

					</button>

					<ul class="dropdown-menu">

						<li>

							<a href="' . route('list.jobs', ['school_id' => $schools->id]) . '" target="_blank"><i class="fa fa-list" aria-hidden="true"></i>List Jobs</a>

						</li>

						

						<li>

							<a href="' . route('edit.school', ['id' => $schools->id]) . '"><i class="fa fa-pencil" aria-hidden="true"></i>Edit</a>

						</li>						

						<li>

							<a href="javascript:void(0);" onclick="deleteSchool(' . $schools->id . ');" class=""><i class="fa fa-trash-o" aria-hidden="true"></i>Delete</a>

						</li>

						

<li><a href="javascript:void(0);" onClick="' . $activeHref . '" id="onclickActive' . $schools->id . '"><i class="fa fa-' . $activeIcon . '" aria-hidden="true"></i>' . $activeTxt . '</a></li>

						

<li><a href="javascript:void(0);" onClick="' . $featuredHref . '" id="onclickFeatured' . $schools->id . '"><i class="fa fa-' . $featuredIcon . '" aria-hidden="true"></i>' . $featuredTxt . '</a></li>

					</ul>

				</div>';

                        })

                        ->rawColumns(['action', 'is_active', 'is_featured'])

                        ->setRowId(function($schools) {

                            return 'schoolDtRow' . $schools->id;

                        })

                        ->make(true);

        //$query = $dataTable->getQuery()->get();

        //return $query;

    }



    public function makeActiveSchool(Request $request)

    {

        $id = $request->input('id');

        try {

            $school = School::findOrFail($id);

            $school->is_active = 1;

            $school->update();

            echo 'ok';

        } catch (ModelNotFoundException $e) {

            echo 'notok';

        }

    }



    public function makeNotActiveSchool(Request $request)

    {

        $id = $request->input('id');

        try {

            $school = School::findOrFail($id);

            $school->is_active = 0;

            $school->update();

            echo 'ok';

        } catch (ModelNotFoundException $e) {

            echo 'notok';

        }

    }



    public function makeFeaturedSchool(Request $request)

    {

        $id = $request->input('id');

        try {

            $school = School::findOrFail($id);

            $school->is_featured = 1;

            $school->update();

            echo 'ok';

        } catch (ModelNotFoundException $e) {

            echo 'notok';

        }

    }



    public function makeNotFeaturedSchool(Request $request)

    {

        $id = $request->input('id');

        try {

            $school = School::findOrFail($id);

            $school->is_featured = 0;

            $school->update();

            echo 'ok';

        } catch (ModelNotFoundException $e) {

            echo 'notok';

        }

    }



}

