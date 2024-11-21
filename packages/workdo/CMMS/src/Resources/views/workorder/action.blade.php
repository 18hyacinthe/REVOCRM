@permission('workorder show')
<div class="action-btn bg-warning ms-2">
    <a  class="mx-3 btn btn-sm  align-items-center"
        href="{{ route('workorder.show', $workorder->id) }}"
         data-bs-toggle="tooltip" title=""
        data-title="{{ __('View Workorder') }}"
        data-bs-original-title="{{ __('View') }}">
        <i class="ti ti-eye text-white"></i>
    </a>
</div>
@endpermission
@permission('workorder edit')
<div class="action-btn bg-info ms-2">
    <a  class="mx-3 btn btn-sm  align-items-center"
        data-url="{{ route('workorder.edit', $workorder->id) }}"
        data-ajax-popup="true" data-size="md" data-bs-toggle="tooltip" title=""
        data-title="{{ __('Edit Workorder') }}"
        data-bs-original-title="{{ __('Edit') }}">
        <i class="ti ti-pencil text-white"></i>
    </a>
</div>
@endpermission
@permission('workorder delete')
<div class="action-btn bg-danger ms-2">
    {{Form::open(array('route'=>array('workorder.destroy', $workorder->id),'class' => 'm-0'))}}
    @method('DELETE')
        <a
            class="mx-3 btn btn-sm  align-items-center bs-pass-para show_confirm"
            data-bs-toggle="tooltip" title="" data-bs-original-title="Delete"
            aria-label="Delete" data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}"  data-confirm-yes="delete-form-{{$workorder->id}}"><i
                class="ti ti-trash text-white text-white"></i></a>
    {{Form::close()}}
</div>
@endpermission