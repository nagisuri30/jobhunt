<form class="form" id="add_edit_profile_wwc" method="POST" action="{{ route('store.profile.wwc', [$user->id]) }}" target="wwc_iframe">{{ csrf_field() }}
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
        <h4 class="modal-title">{{__('Add Working with Children form')}}</h4>
    </div>
    <div class="modal-body">
        <div class="form-body">
            <div class="form-group" id="div_name">

            @if(isset($profilewwc))
            <div class="form-group">
                {{ImgUploader::print_doc("wwc/$profilewwc->wwc_file")}}
            </div>
            @endif

            <div class="form-group" id="div_wwc_file">
                <label for="wwc_file" class="bold">{{__('WWC File')}}</label>
                <input class="form-control" id="wwc_file" name="wwc_file" type="file">
                <span class="help-block wwc_file-error"></span> </div>

        <div class="modal-footer">
            <button type="button" class="btn dark btn-outline" data-dismiss="modal">{{__('Close')}}</button>
            <button type="submit" class="btn btn-large btn-primary">{{__('Add Form')}} <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></button>
        </div>
</form>
