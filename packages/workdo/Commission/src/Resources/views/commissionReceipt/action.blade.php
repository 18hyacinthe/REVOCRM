<a href="#"
    data-url="{{ route('commission.receipt', $commissionReceipt->id) }}"
    data-size="lg" data-ajax-popup="true" class=" btn-sm btn btn-warning"
    data-bs-toggle="tooltip"
    title="{{ __('Commission Receipt') }}">{{ __('Receipt') }}</a>


@if ($commissionReceipt->status == 0)
    <a href="{{ route('commission.receipt.payment', encrypt($commissionReceipt->id)) }}"
        class="btn-sm btn btn-primary" data-bs-toggle="tooltip"
        title="{{ __('Click To Paid') }}">{{ __('Click To Paid') }}</a>
@endif
@permission('commission receipt delete')
    <div class="action-btn bg-danger ms-3">
        {!! Form::open([
            'method' => 'DELETE',
            'route' => ['commission-receipt.destroy', $commissionReceipt->id],
            'id' => 'delete-form-' . $commissionReceipt->id,
        ]) !!}
        <a class="btn btn-danger btn-sm align-items-center bs-pass-para show_confirm"
            data-bs-toggle="tooltip"
            title="{{ __('Delete') }}">{{ __('Delete') }}</a>
        {!! Form::close() !!}
    </div>
@endpermission
