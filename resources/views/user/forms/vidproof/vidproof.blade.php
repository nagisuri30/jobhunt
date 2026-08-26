<h5 id="vidproof" onclick="showVidproof();">{{__('Video Proof')}}</h5>
<div class="row">
    <div class="col-md-12">
        <div class="" id="vidproof_div"></div>
    </div>
</div>

<a href="javascript:;" class="prolinkadd" onclick="showProfileVidproofModal();"> {{__('Add Video')}} </a>
<hr>
<div class="modal" id="add_vidproof_modal" role="dialog"></div>
@push('css')
<style type="text/css">
    .datepicker>div {
        display: block;
    }
</style>

@endpush
@push('scripts') 
<script type="text/javascript">
    $(document).ready(function(){
        showVidproof();
    });

    /**************************************************/

    function showProfileVidproofModal(){
        $("#add_vidproof_modal").modal();
        loadProfileVidproofForm();
    }

    function loadProfileVidproofForm(){
        $.ajax({
        type: "POST",
                url: "{{ route('get.front.profile.vidproof.form', $user->id) }}",
                data: {"_token": "{{ csrf_token() }}"},
                datatype: 'json',
                success: function (json) {
                $("#add_vidproof_modal").html(json.html);
                }
        });
    }

    function submitProfileVidproofForm() {
        var form = $('#add_edit_profile_vidproof');
        var formData = new FormData();
        formData.append("id", $('#id').val());
        formData.append("_token", $('input[name=_token]').val());
        if (document.getElementById("vidproof_file").value != "") {
            formData.append("vidproof_file", $('#vidproof_file')[0].files[0]);
        }

        //form.attr('method'),

        $.ajax({
                url     : form.attr('action'),
                type    : 'POST',
                data    : formData,
                dataType: 'json',
                contentType: false,
                processData: false,
                success : function (json){
                $ ("#add_vidproof_modal").html(json.html);
                    showVidproof();
                },
                error: function(json){
                    if (json.status === 422) {
                        var resJSON = json.responseJSON;
                        $('.help-block').html('');
                        $.each(resJSON.errors, function (key, value) {
                        $('.' + key + '-error').html('<strong>' + value + '</strong>');
                        $('#div_' + key).addClass('has-error');
                        });
                    } else {
                        // Error
                        // Incorrect credentials
                        // alert('Incorrect credentials. Please try again.')
                    }
                }

        });

    }

    /*****************************************/

    function showProfileVidproofEditModal(vidproof_id){
        $("#add_vidproof_modal").modal();
        loadProfileVidproofEditForm(vidproof_id);
    }

    function loadProfileVidproofEditForm(vidproof_id){

        $.ajax({
            type: "POST",
                    url: "{{ route('get.front.profile.vidproof.edit.form', $user->id) }}",
                    data: {"vidproof_id": vidproof_id, "_token": "{{ csrf_token() }}"},
                    datatype: 'json',
                    success: function (json) {
                    $("#add_vidproof_modal").html(json.html);
                    }

            });
    }

    /*****************************************/

    function showVidproof() {
        $.post("{{ route('show.front.profile.vidproof', $user->id) }}", {user_id: {{$user->id}}, _method: 'POST', _token: '{{ csrf_token() }}'})
                .done(function (response) {
                    $('#vidproof_div').html(response);
                });
    }

    function delete_profile_vidproof(id) {
        var msg = "{{__('Are you sure! you want to delete?')}}";
        if (confirm(msg)) {
        $.post("{{ route('delete.front.profile.vidproof') }}", {id: id, _method: 'DELETE', _token: '{{ csrf_token() }}'})
            .done(function (response) {
            if (response == 'ok') {
                $('#vidproof_' + id).remove();
            } else {
                alert('Request Failed!');
            }
            });
        }
    }

</script>

@endpush

