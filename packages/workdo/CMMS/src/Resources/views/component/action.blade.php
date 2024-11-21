@permission('components show')
<div class="action-btn bg-warning ms-2">
    <a class="mx-3 btn btn-sm  align-items-center"
        href="{{ route('component.show', $component->id) }}"
        data-toggle="tooltip" title="{{ __('View') }}"
        data-title="{{ __('View Component') }}">
        <i class="ti ti-eye text-white"></i>
    </a>
</div>
@endpermission
@permission('components edit')
<div class="action-btn bg-info ms-2">
    <a class="mx-3 btn btn-sm  align-items-center"
        data-url="{{ route('component.edit', $component->id) }}"
        data-ajax-popup="true" data-size="lg" data-toggle="tooltip"
        title="{{ __('Edit') }}"
        data-title="{{ __('Edit Component') }}">
        <i class="ti ti-pencil text-white"></i>
    </a>
</div>
@endpermission
@permission('components delete')
<div class="action-btn bg-danger ms-2">
    {{ Form::open(['route' => ['component.destroy', $component->id], 'class' => 'm-0']) }}
    @method('DELETE')
    <a class="mx-3 btn btn-sm  align-items-center bs-pass-para show_confirm"
        data-toggle="tooltip" title="Delete" aria-label="Delete"
        data-confirm="{{ __('Are You Sure?') }}"
        data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
        data-confirm-yes="delete-form-{{ $component->id }}"><i
            class="ti ti-trash text-white text-white"></i></a>
    {{ Form::close() }}
</div>
@endpermission