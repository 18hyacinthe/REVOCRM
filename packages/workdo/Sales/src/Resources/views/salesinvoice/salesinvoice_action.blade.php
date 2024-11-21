@permission('salesinvoice create')
    <div class="action-btn bg-secondary ms-2">
        {!! Form::open([
            'method' => 'get',
            'route' => ['salesinvoice.duplicate', $invoice->id],
            'id' => 'duplicate-form-' . $invoice->id,
        ]) !!}

        <a href="#" class="mx-3 btn btn-sm align-items-center text-white show_confirm" data-bs-toggle="tooltip"
            title="{{ __('Duplicate') }}" data-toggle="tooltip" data-original-title="{{ __('Delete') }}"
            data-confirm="{{ __('You want to confirm this action') }}"
            data-text="{{ __('Press Yes to continue or No to go back') }}"
            data-confirm-yes="document.getElementById('duplicate-form-{{ $invoice->id }}').submit();">
            <i class="ti ti-copy"></i>
            {!! Form::close() !!}
        </a>
    </div>
@endpermission
@permission('salesinvoice edit')
    <div class="action-btn bg-info ms-2">
        <a href="{{ route('salesinvoice.edit', $invoice->id) }}" data-bs-toggle="tooltip" title="{{ __('Edit') }}"
            class="mx-3 btn btn-sm align-items-center text-white " data-title="{{ __('Edit Invoice') }}"><i
                class="ti ti-pencil"></i></a>
    </div>
@endpermission
@permission('salesinvoice delete')
    <div class="action-btn bg-danger ms-2">
        {!! Form::open(['method' => 'DELETE', 'route' => ['salesinvoice.destroy', $invoice->id]]) !!}
        <a href="#!" class="mx-3 btn btn-sm   align-items-center text-white show_confirm" data-bs-toggle="tooltip"
            title="{{__('Delete')}}" data-confirm="{{ __('Are You Sure?') }}"
            data-text="{{ __('This action can not be undone. Do you want to continue?') }}">
            <i class="ti ti-trash"></i>
        </a>
        {!! Form::close() !!}
    </div>
@endpermission
