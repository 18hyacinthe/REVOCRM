@if (check_file($fileShare->file_path))
<div class="action-btn bg-primary ms-2">
    <a class="mx-3 btn btn-sm align-items-center"
        href="{{ get_file($fileShare->file_path) }}" download>
        <i class="ti ti-download text-white"></i>
    </a>
</div>
@endif
<div class="action-btn bg-primary ms-2">
    <a href="#"
        class="mx-3 btn btn-sm d-inline-flex align-items-center"
        id="{{ route('file.shared.link', \Illuminate\Support\Facades\Crypt::encrypt($fileShare->id)) }}"
        onclick="copyToClipboard(this)" data-bs-toggle="tooltip"
        data-title="{{ __('Click to copy link') }}"
        title="{{ __('copy link') }}"><span
            class="btn-inner--icon text-white"><i
                class="ti ti-file"></i></span></a>
</div>

@permission('files edit')
    <div class="action-btn bg-info ms-2">
        <a class="mx-3 btn btn-sm align-items-center"
            data-url="{{ route('files.edit', $fileShare->id) }}"
            data-ajax-popup="true" data-size="md"
            data-title="{{ __('Edit File') }}" data-bs-toggle="tooltip"
            title="{{ __('Edit') }}"
            data-original-title="{{ __('Edit') }}">
            <i class="ti ti-pencil text-white"></i>
        </a>
    </div>
@endpermission
@permission('files delete')
    <div class="action-btn bg-danger ms-2">
        {!! Form::open(['method' => 'DELETE', 'route' => ['files.destroy', $fileShare->id]]) !!}
        <a href="#!"
            class="mx-3 btn btn-sm d-inline-flex align-items-center show_confirm"
            data-bs-toggle="tooltip" data-bs-placement="top"
            title="{{ __('Delete') }}">
            <span class="text-white"> <i class="ti ti-trash"></i></span>
            {!! Form::close() !!}
    </div>
@endpermission