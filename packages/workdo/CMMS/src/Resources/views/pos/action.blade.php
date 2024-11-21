@permission('POs purchase order edit')
<div class="action-btn bg-info ms-2">
    <a href="{{ route('cmms_pos.edit', \Crypt::encrypt($pos->id)) }}"
        class="mx-3 btn btn-sm d-inline-flex align-items-center"
        data-bs-whatever="{{ __('Edit POs') }}"
        data-bs-toggle="tooltip" title="{{ __('Edit') }}"
        data-bs-original-title="{{ __('Edit POs') }}"> <span
            class="text-white"> <i class="ti ti-pencil"></i></span></a>
</div>
@endpermission
@permission('POs purchase order delete')
<div class="action-btn bg-danger ms-2">
    {!! Form::open(['method' => 'DELETE', 'route' => ['cmms_pos.destroy', $pos->id], 'class' => 'm-0']) !!}

    <a href="#!"
        class="mx-3 btn btn-sm d-inline-flex align-items-center show_confirm ">
        <i class="ti ti-trash text-white" data-bs-toggle="tooltip"
            data-bs-original-title="{{ __('Delete') }}"></i>
    </a>
    {!! Form::close() !!}
</div>
@endpermission
