<?php

namespace App\Traits;

use File;
use ImgUploader;
use Auth;
use DB;
use Input;
use Carbon\Carbon;
use Redirect;
use App\User;
use App\ProfileWwc;
use App\Http\Requests;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Requests\ProfileWwcFormRequest;
use App\Http\Requests\ProfileWwcFileFormRequest;


trait ProfileWwcTrait
{

    public function showProfileWwc(Request $request, $user_id)
    {
        $user = User::find($user_id);
        $html = '<div class="col-mid-12"><table class="table table-bordered table-condensed">';
        if (isset($user) && $user->profileWwc):
            foreach ($user->profileWwc as $wwc):
                $html .= '<tr id="wwc">
                            <td>' . ImgUploader::get_doc("wwc/$wwc->wwc_file", $wwc->wwc_file, "Working with Children Form") . '</td>
                            <td><a href="javascript:;" onclick="showProfileWwcEditModal(' . $wwc->id . ');" class="text text-warning">' . __('Edit') . '</a>&nbsp;|&nbsp;<a href="javascript:;" onclick="delete_profile_wwc(' . $wwc->id . ');" class="text text-danger">' . __('Delete') . '</a></td>
                        </tr>';
            endforeach;
        endif;

        echo $html . '</table></div>';
    }

    public function uploadWwcFile($request, $user_id)
    {
        $fileName = '';
        if ($request->hasFile('wwc_file')) {
            $wwc_file = $request->file('wwc_file');
            $fileName = ImgUploader::UploadDoc('wwc', $wwc_file, strval($user_id));
        }
        return $fileName;
    }

    public function getFrontProfileWwcForm(Request $request, $user_id)
    {
        $user = User::find($user_id);
        $returnHTML = view('user.forms.wwc.wwc_modal')->with('user', $user)->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    public function getProfileWwcForm(Request $request, $user_id)
    {
        $user = User::find($user_id);
        $returnHTML = view('admin.user.forms.wwc.wwc_modal')->with('user', $user)->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    public function storeProfileWwc(ProfileWwcFormRequest $request, $user_id)
    {

        $profileWwc = new ProfileWwc();
        $profileWwc = $this->assignWwcValues($profileWwc, $request, $user_id);
        $profileWwc->save();

        $returnHTML = view('admin.user.forms.wwc.wwc_thanks')->render();
        return response()->json(array('success' => true, 'status' => 200, 'html' => $returnHTML), 200);
    }

    public function storeFrontProfileWwc(ProfileWwcFormRequest $request, $user_id)
    {

        $profileWwc = new ProfileWwc();
        $profileWwc = $this->assignWwcValues($profileWwc, $request, $user_id);
        $profileWwc->save();

        $returnHTML = view('user.forms.wwc.wwc_thanks')->render();
        return response()->json(array('success' => true, 'status' => 200, 'html' => $returnHTML), 200);
    }

    private function assignWwcValues($profileWwc, $request, $user_id)
    {
        $profileWwc->user_id = $user_id;

        /*         * ************************************ */

        if ($request->hasFile('wwc_file') && $profileWwc->id > 0) {
            $this->deleteWwc($profileWwc->id);
        }
        $profileWwc->wwc_file = $this->uploadWwcFile($request, $user_id);

        return $profileWwc;
    }

    public function getProfileWwcEditForm(Request $request, $user_id)
    {
        $wwc_id = $request->input('wwc_id');
        $profileWwc = ProfileWwc::find($wwc_id);
        $user = User::find($user_id);
        $returnHTML = view('admin.user.forms.wwc.wwc_edit_modal')
                ->with('user', $user)
                ->with('profileWwc', $profileWwc)
                ->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    public function getFrontProfileWwcEditForm(Request $request, $user_id)
    {
        $wwc_id = $request->input('wwc_id');
        $profileWwc = ProfileWwc::find($wwc_id);
        $user = User::find($user_id);
        $returnHTML = view('user.forms.wwc.wwc_edit_modal')
                ->with('user', $user)
                ->with('profileWwc', $profileWwc)
                ->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    public function updateProfileWwc(ProfileWwcFormRequest $request, $wwc_id, $user_id)
    {

        $profileWwc = ProfileWwc::find($wwc_id);
        $profileWwc = $this->assignWwcValues($profileWwc, $request, $user_id);
        $profileWwc->update();

        $returnHTML = view('admin.user.forms.wwc.wwc_edit_thanks')->render();
        return response()->json(array('success' => true, 'status' => 200, 'html' => $returnHTML), 200);
    }

    public function updateFrontProfileWwc(ProfileWwcFormRequest $request, $wwc_id, $user_id)
    {

        $profileWwc = ProfileWwc::find($wwc_id);
        $profileWwc = $this->assignWwcValues($profileWwc, $request, $user_id);
        $profileWwc->update();

        $returnHTML = view('user.forms.wwc.wwc_edit_thanks')->render();
        return response()->json(array('success' => true, 'status' => 200, 'html' => $returnHTML), 200);
    }

    public function deleteProfileWwc(Request $request)
    {
        $id = $request->input('id');
        echo $this->removeProfileWwc($id);
    }

    private function removeProfileWwc($id)
    {
        try {
            $this->deleteWwc($id);
            $profileWwc = ProfileWwc::findOrFail($id);
            $profileWwc->delete();
            return 'ok';
        } catch (ModelNotFoundException $e) {
            return 'notok';
        }
    }

    private function deleteWwc($id)
    {
        try {
            $profileWwc = ProfileWwc::findOrFail($id);
            $file = $profileWwc->wwc_file;
            if (!empty($file)) {
                File::delete(ImgUploader::real_public_path() . 'wwc/' . $file);
            }
            return 'ok';
        } catch (ModelNotFoundException $e) {
            return 'notok';
        }
    }

}
