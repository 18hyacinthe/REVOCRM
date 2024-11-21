{{ Form::open(['route' => 'backuprestore.store', 'method' => 'post', 'id' => 'submitBackup', 'class'=>'submit-room needs-validation','novalidate']) }}
<div class="modal-body">
    <div class="row">
        {{-- For Database --}}
        <div class="col-md-5 mb-3">
            <label for="database_switch">{{ __('Database Backup') }}</label>
            <div class="form-check form-switch custom-switch-v1 float-end">
                <input type="checkbox" name="database" class="form-check-input input-primary pointer" value="on" id="database_switch">
            </div>
        </div>
        <div class="col-md-12 database_name_field"  style="display: none;">
            <div class="form-group">
                {{ Form::label('database_name', __('Database Name'), ['class' => 'col-form-label']) }}
                {{ Form::text('database_name', null, ['class' => 'form-control database_name', 'id' => 'database_name', 'placeholder' => __('Enter Database Name')]) }}
            </div>
        </div>

        {{-- For Files --}}
        <div class="col-md-5 mb-3">
            <label for="file_switch">{{ __('Files Backup') }}</label>
            <div class="form-check form-switch custom-switch-v1 float-end">
                <input type="checkbox" name="database" class="form-check-input input-primary pointer" value="on" id="file_switch">
            </div>
        </div>
        <div class="col-md-12 file_name_field"  style="display: none;">
            <div class="form-group">
                {{ Form::label('file_name', __('File Name'), ['class' => 'col-form-label']) }}
                {{ Form::text('file_name', null, ['class' => 'form-control file_name', 'id' => 'file_name', 'placeholder' => __('Enter File Name')]) }}
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-light" id="cancel" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
    <button class="btn btn-primary" type="button" disabled="" id="backing_up" style="display: none;">
        <span class="spinner-border spinner-border-sm" role="status"></span>
        {{ __('Backing Up...') }}
    </button>
    <button type="submit" id="submitForm" value="{{ __('Backup') }}" class="btn btn-primary"> {{ __('Backup') }}
    </button>
    <div class="row col-md-12 text-end">
        <span class="refresh_note" id="refresh_note"
            style="display: none;">{{ __('Note: Do not refresh the page until the backup is complete.') }}</span>
    </div>
</div>
{{Form::close()}}
<script>
    // For Database
    $(document).on('change', '#database_switch', function() {
        if ($(this).is(':checked')) {
            $(".database_name_field").show();
            $('#database_name').attr("required",true);

        } else {
            $(".database_name_field").hide();
            $('#database_name').removeAttr("required");
        }
    });
</script>

<script>
    // For Files
    $(document).on('change', '#file_switch', function() {
        if ($(this).is(':checked')) {
            $(".file_name_field").show();
            $('#file_name').attr("required",true);

        } else {
            $(".file_name_field").hide();
            $('#file_name').removeAttr("required");
        }
    });
</script>

<script>
    $(document).on("submit", "#submitBackup", function (event) {
        event.preventDefault();
        var database_name   = $("#database_name").val();
        var file_name       = $("#file_name").val();
        var database        = $("#database_switch").prop('checked') ? 'on' : 'off';
        var files           = $("#file_switch").prop('checked') ? 'on' : 'off';

        if (database == 'off' && files == 'off') {
            toastrs('Error', '{{ __('Please select an option.') }}', 'error');
            $('#submitForm').attr('disabled', false);
            return false;
        }
        $.ajax({
            url: '{{ route('backuprestore.store') }}',
            beforeSend: function() {
                $("#backing_up").show();
                $("#refresh_note").show();
                $("#submitForm").hide();
                $("#cancel").hide();
            },
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                database_name: database_name,
                file_name: file_name,
                database: database,
                files: files
            },
            type: 'POST',
            success: function(data) {
                $("#backing_up").hide();
                $("#submitForm").show();
                $(".btn-close").click();
                location.reload();
            }
        })
    });
</script>
