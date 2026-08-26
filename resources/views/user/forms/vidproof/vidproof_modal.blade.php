<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <form class="form" id="add_edit_profile_vidproof" method="POST" action="{{ route('store.front.profile.vidproof', [$user->id]) }}">
            {{csrf_field()}}
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">{{__('Add Form')}}</h4>
            </div>
            @include('user.forms.vidproof.vidproof_form')
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="submitProfileVidproofForm();">{{__('Add Form')}} <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
            </div>
        </form>
    </div>
    <!-- /.modal-content --> 
</div>
<!-- /.modal-dialog -->