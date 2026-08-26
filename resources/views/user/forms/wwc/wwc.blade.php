<h5 id="wwc" onclick="showWwc();">{{__('Working with Children Form')}}</h5>
<div class="row">
    <div class="col-md-12">
        <div class="" id="wwc_div"></div>
    </div>
</div>

<a href="javascript:;" class="prolinkadd" onclick="showProfileWwcModal();"> {{__('Add Form')}} </a>
<hr>
<div class="modal" id="add_wwc_modal" role="dialog"></div>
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
        showWwc();
    });

    /**************************************************/

    function showProfileWwcModal(){
        $("#add_wwc_modal").modal();
        loadProfileWwcForm();
    }

    function loadProfileWwcForm(){
        $.ajax({
        type: "POST",
                url: "{{ route('get.front.profile.wwc.form', $user->id) }}",
                data: {"_token": "{{ csrf_token() }}"},
                datatype: 'json',
                success: function (json) {
                $("#add_wwc_modal").html(json.html);
                }
        });
    }

    function submitProfileWwcForm() {
        var form = $('#add_edit_profile_wwc');
        var formData = new FormData();
        formData.append("id", $('#id').val());
        formData.append("_token", $('input[name=_token]').val());
        if (document.getElementById("wwc_file").value != "") {
            formData.append("wwc_file", $('#wwc_file')[0].files[0]);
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
                $ ("#add_wwc_modal").html(json.html);
                    showWwc();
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

    function showProfileWwcEditModal(wwc_id){
        $("#add_wwc_modal").modal();
        loadProfileWwcEditForm(wwc_id);
    }

    function loadProfileWwcEditForm(wwc_id){

        $.ajax({
            type: "POST",
                    url: "{{ route('get.front.profile.wwc.edit.form', $user->id) }}",
                    data: {"wwc_id": wwc_id, "_token": "{{ csrf_token() }}"},
                    datatype: 'json',
                    success: function (json) {
                    $("#add_wwc_modal").html(json.html);
                    }

            });
    }

    /*****************************************/

    function showWwc() {
        $.post("{{ route('show.front.profile.wwc', $user->id) }}", {user_id: {{$user->id}}, _method: 'POST', _token: '{{ csrf_token() }}'})
                .done(function (response) {
                    $('#wwc_div').html(response);
                });
    }

    function delete_profile_wwc(id) {
        var msg = "{{__('Are you sure! you want to delete?')}}";
        if (confirm(msg)) {
        $.post("{{ route('delete.front.profile.wwc') }}", {id: id, _method: 'DELETE', _token: '{{ csrf_token() }}'})
            .done(function (response) {
            if (response == 'ok') {
                $('#wwc_' + id).remove();
            } else {
                alert('Request Failed!');
            }
            });
        }
    }

</script>

@endpush

