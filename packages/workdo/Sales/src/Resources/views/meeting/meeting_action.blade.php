@permission('meeting show')
    <div class="action-btn bg-warning ms-2">
        <a data-size="md" data-url="{{ route('meeting.show', $meeting->id) }}" data-ajax-popup="true" data-bs-toggle="tooltip"
            data-title="{{ __('Meeting Details') }}"title="{{ __('View') }}"
            class="mx-3 btn btn-sm d-inline-flex align-items-center text-white ">
            <i class="ti ti-eye"></i>
        </a>
    </div>
@endpermission
@permission('meeting edit')
    <div class="action-btn bg-info ms-2">
        <a href="{{ route('meeting.edit', $meeting->id) }}"
            class="mx-3 btn btn-sm d-inline-flex align-items-center text-white" data-bs-toggle="tooltip"
            data-title="{{ __('Edit Meeting') }}" title="{{ __('Edit') }}"><i class="ti ti-pencil"></i></a>
    </div>
@endpermission
@permission('meeting delete')
    <div class="action-btn bg-danger ms-2">
        {!! Form::open(['method' => 'DELETE', 'route' => ['meeting.destroy', $meeting->id]]) !!}
        <a href="#!" class="mx-3 btn btn-sm   align-items-center text-white show_confirm" data-bs-toggle="tooltip"
            title="{{__('Delete')}}" data-confirm="{{ __('Are You Sure?') }}"
            data-text="{{ __('This action can not be undone. Do you want to continue?') }}">
            <i class="ti ti-trash"></i>
        </a>
        {!! Form::close() !!}
    </div>
@endpermission
