
@if (module_is_active('SalesForce'))
    @include('sales-force::layouts.addHook', [
        'object' => $opportunities,
        'type' => 'Opportunity',
    ])
@endif
@permission('opportunities show')
    <div class="action-btn bg-warning ms-2">
        <a data-size="md" data-url="{{ route('opportunities.show', $opportunities->id) }}"
            data-bs-toggle="tooltip"title="{{ __('View') }}" data-ajax-popup="true"
            data-title="{{ __('Opportunities Details') }}"
            class="mx-3 btn btn-sm d-inline-flex align-items-center text-white ">
            <i class="ti ti-eye"></i>
        </a>
    </div>
@endpermission
@permission('opportunities edit')
    <div class="action-btn bg-info ms-2">
        <a href="{{ route('opportunities.edit', $opportunities->id) }}"
            class="mx-3 btn btn-sm d-inline-flex align-items-center text-white " data-bs-toggle="tooltip"
            title="{{ __('Edit') }}" data-title="{{ __('Opportunities Edit') }}"><i class="ti ti-pencil"></i></a>
    </div>
@endpermission
@permission('opportunities delete')
    <div class="action-btn bg-danger ms-2">
        {!! Form::open(['method' => 'DELETE', 'route' => ['opportunities.destroy', $opportunities->id]]) !!}
        <a href="#!" class="mx-3 btn btn-sm   align-items-center text-white show_confirm" data-bs-toggle="tooltip"
            title="{{__('Delete')}}" data-confirm="{{ __('Are You Sure?') }}"
            data-text="{{ __('This action can not be undone. Do you want to continue?') }}">
            <i class="ti ti-trash"></i>
        </a>
        {!! Form::close() !!}
    </div>
@endpermission
