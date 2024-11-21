<td class="Action">
    <span>
        @permission('documents create')
            @if (\Auth::user()->type == 'company')
                <div class="action-btn bg-info ms-2">
                    <a data-size="lg" title="{{ __('Edit') }}" data-url="{{ route('documents.copy', $document->id) }}"
                        data-ajax-popup="true" data-title="{{ __('Duplicate') }}"
                        class="mx-3 btn btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip"
                        data-bs-placement="top">
                        <i class="ti ti-copy text-white"></i></a>
                </div>
            @endif
        @endpermission
        @permission('documents show')
            <div class="action-btn bg-warning ms-2">
                <a href="{{ route('documents.show', $document->id) }}"
                    class="mx-3 btn btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip"
                    data-bs-placement="top" title="{{ __('View') }}"><i class="ti ti-eye text-white"></i></a>
            </div>
        @endpermission
        @permission('documents edit')
            <div class="action-btn bg-info ms-2">
                <a data-size="lg" title="{{ __('Edit') }}" data-url="{{ route('documents.edit', $document->id) }}"
                    data-ajax-popup="true" data-title="{{ __('Edit Document') }}"
                    class="mx-3 btn btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip"
                    data-bs-placement="top">
                    <i class="ti ti-pencil text-white"></i></a>
            </div>
        @endpermission
        @permission('documents delete')
            <div class="action-btn bg-danger ms-2">
                {!! Form::open(['method' => 'DELETE', 'route' => ['documents.destroy', $document->id]]) !!}
                <a href="#!" title="{{ __('Delete') }}"
                    class="mx-3 btn btn-sm d-inline-flex align-items-center show_confirm" data-bs-toggle="tooltip"
                    data-bs-placement="top">
                    <span class="text-white"><i class="ti ti-trash"></i></span>
                </a>
                {!! Form::close() !!}
            </div>
        @endpermission
    </span>
</td>
