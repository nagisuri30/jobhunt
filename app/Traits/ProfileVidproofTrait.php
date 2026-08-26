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
use App\ProfileVidproof;
use App\Http\Requests;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Requests\ProfileVidproofFormRequest;


trait ProfileVidproofTrait
{

    public function showProfileVidproof(Request $request, $user_id)
    {
        $user = User::find($user_id);
        $html = '<div class="col-mid-12"><table class="table table-bordered table-condensed">';
        if (isset($user) && $user->profileVidproof):
            foreach ($user->profileVidproof as $vidproof):
                $extension = pathinfo($vidproof->vidproof_file, PATHINFO_EXTENSION);;
                $html .= '<tr id="vidproof">
                            <td>' . ImgUploader::get_doc("vidproof/$vidproof->vidproof_file", $vidproof->vidproof_file, "Video Proof") 
                            .'<br><video width="320" height="240" controls>
                                <source src="vidproof/'.$vidproof->vidproof_file.'" type="video/'.$extension.'">
                                Your browser does not support the video tag.
                            </video></td>
                            <td><a href="javascript:;" onclick="showProfileVidproofEditModal(' . $vidproof->id . ');" class="text text-warning">' . __('Edit') . '</a>&nbsp;|&nbsp;<a href="javascript:;" onclick="delete_profile_vidproof(' . $vidproof->id . ');" class="text text-danger">' . __('Delete') . '</a></td>
                        </tr>';
            endforeach;
        endif;

        echo $html . '</table></div>';
    }

    public function uploadVidproofFile($request, $user_id)
    {
        $fileName = '';
        if ($request->hasFile('vidproof_file')) {
            $vidproof_file = $request->file('vidproof_file');
            $fileName = ImgUploader::UploadDoc('vidproof', $vidproof_file, strval($user_id));
        }
        return $fileName;
    }

    public function getFrontProfileVidproofForm(Request $request, $user_id)
    {
        $user = User::find($user_id);
        $returnHTML = view('user.forms.vidproof.vidproof_modal')->with('user', $user)->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    public function getProfileVidproofForm(Request $request, $user_id)
    {
        $user = User::find($user_id);
        $returnHTML = view('admin.user.forms.vidproof.vidproof_modal')->with('user', $user)->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    public function storeProfileVidproof(ProfileVidproofFormRequest $request, $user_id)
    {

        $profileVidproof = new ProfileVidproof();
        $profileVidproof = $this->assignVidproofValues($profileVidproof, $request, $user_id);
        $profileVidproof->save();

        $returnHTML = view('admin.user.forms.vidproof.vidproof_thanks')->render();
        return response()->json(array('success' => true, 'status' => 200, 'html' => $returnHTML), 200);
    }

    public function storeFrontProfileVidproof(ProfileVidproofFormRequest $request, $user_id)
    {

        $profileVidproof = new ProfileVidproof();
        $profileVidproof = $this->assignVidproofValues($profileVidproof, $request, $user_id);
        $profileVidproof->save();

        $returnHTML = view('user.forms.vidproof.vidproof_thanks')->render();
        return response()->json(array('success' => true, 'status' => 200, 'html' => $returnHTML), 200);
    }

    private function assignVidproofValues($profileVidproof, $request, $user_id)
    {
        $profileVidproof->user_id = $user_id;

        /*         * ************************************ */

        if ($request->hasFile('vidproof_file') && $profileVidproof->id > 0) {
            $this->deleteVidproof($profileVidproof->id);
        }
        $profileVidproof->vidproof_file = $this->uploadVidproofFile($request, $user_id);

        return $profileVidproof;
    }

    public function getProfileVidproofEditForm(Request $request, $user_id)
    {
        $vidproof_id = $request->input('vidproof_id');
        $profileVidproof = ProfileVidproof::find($vidproof_id);
        $user = User::find($user_id);
        $returnHTML = view('admin.user.forms.vidproof.vidproof_edit_modal')
                ->with('user', $user)
                ->with('profileVidproof', $profileVidproof)
                ->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    public function getFrontProfileVidproofEditForm(Request $request, $user_id)
    {
        $vidproof_id = $request->input('vidproof_id');
        $profileVidproof = ProfileVidproof::find($vidproof_id);
        $user = User::find($user_id);
        $returnHTML = view('user.forms.vidproof.vidproof_edit_modal')
                ->with('user', $user)
                ->with('profileVidproof', $profileVidproof)
                ->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    public function updateProfileVidproof(ProfileVidproofFormRequest $request, $vidproof_id, $user_id)
    {

        $profileVidproof = ProfileVidproof::find($vidproof_id);
        $profileVidproof = $this->assignVidproofValues($profileVidproof, $request, $user_id);
        $profileVidproof->update();

        $returnHTML = view('admin.user.forms.vidproof.vidproof_edit_thanks')->render();
        return response()->json(array('success' => true, 'status' => 200, 'html' => $returnHTML), 200);
    }

    public function updateFrontProfileVidproof(ProfileVidproofFormRequest $request, $vidproof_id, $user_id)
    {

        $profileVidproof = ProfileVidproof::find($vidproof_id);
        $profileVidproof = $this->assignVidproofValues($profileVidproof, $request, $user_id);
        $profileVidproof->update();

        $returnHTML = view('user.forms.vidproof.vidproof_edit_thanks')->render();
        return response()->json(array('success' => true, 'status' => 200, 'html' => $returnHTML), 200);
    }

    public function deleteProfileVidproof(Request $request)
    {
        $id = $request->input('id');
        echo $this->removeProfileVidproof($id);
    }

    private function removeProfileVidproof($id)
    {
        try {
            $this->deleteVidproof($id);
            $profileVidproof = ProfileVidproof::findOrFail($id);
            $profileVidproof->delete();
            return 'ok';
        } catch (ModelNotFoundException $e) {
            return 'notok';
        }
    }

    private function deleteVidproof($id)
    {
        try {
            $profileVidproof = ProfileVidproof::findOrFail($id);
            $file = $profileVidproof->vidproof_file;
            if (!empty($file)) {
                File::delete(ImgUploader::real_public_path() . 'vidproof/' . $file);
            }
            return 'ok';
        } catch (ModelNotFoundException $e) {
            return 'notok';
        }
    }

}
