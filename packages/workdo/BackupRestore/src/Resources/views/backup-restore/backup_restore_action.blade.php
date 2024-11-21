@if (check_file('uploads/Files_Backup') || check_file('uploads/Database_Backup'))
    @if (check_file('uploads/Files_Backup' . '/' . $backup->file_name) ||
            check_file('uploads/Database_Backup' . '/' . $backup->file_name))
        @if ($backup->type == 'File')
            <div class="action-btn bg-primary ms-2">
                <a href="{{ get_file('uploads/Files_Backup') . '/' . $backup->file_name }}" download=""
                    class="m-0 p-1 btn btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip"
                    title="{{ __('Download') }}">
                    <span class="text-white"><i class="ti ti-download"></i></span> </a>
            </div>
        @endif
        @if ($backup->type == 'Database')
            <div class="action-btn bg-primary ms-2">
                <a href="{{ get_file('uploads/Database_Backup') . '/' . $backup->file_name }}" download=""
                    class="m-0 p-1 btn btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip"
                    title="{{ __('Download') }}">
                    <span class="text-white"><i class="ti ti-download"></i></span> </a>
            </div>
        @endif
    @endif
@endif

@permission('backup&restore delete')
    <div class="action-btn bg-danger ms-2">
        {!! Form::open(['method' => 'DELETE', 'route' => ['backuprestore.destroy', $backup->id]]) !!}
        <a href="#!" class="btn btn-sm align-items-center text-white show_confirm" data-bs-toggle="tooltip"
            title='Delete' data-confirm="{{ __('Are You Sure?') }}"
            data-text="{{ __('This action can not be undone. Do you want to continue?') }}">
            <i class="ti ti-trash"></i>
        </a>
        {!! Form::close() !!}
    </div>
@endpermission
