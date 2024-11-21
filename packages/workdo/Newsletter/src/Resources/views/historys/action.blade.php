@permission('newsletter history show')
<div class="action-btn bg-warning ms-2">
    <a href="#" class="mx-3 btn btn-sm d-inline-flex align-items-center" title="{{__('View')}}" data-bs-toggle="tooltip" data-bs-placement="top" data-url="{{ route('newsletter-history.show',$newsletter->id) }}" data-ajax-popup="true" data-title="{{__('Mails Details')}}" data-size="xl"><span class="text-white"><i class="ti ti-eye"></i></span></a>
</div>
@endpermission


@permission('newsletter history delete')
<div class="action-btn bg-danger ms-2">
    {{Form::open(array('route'=>array('newsletter-history.destroy', $newsletter->id),'class' => 'm-0'))}}
    @method('DELETE')
        <a
            class="mx-3 btn btn-sm  align-items-center bs-pass-para show_confirm"
            data-bs-toggle="tooltip" title="" data-bs-original-title="Delete"
            aria-label="Delete" data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}"  data-confirm-yes="delete-form-{{$newsletter->id}}"><i
                class="ti ti-trash text-white text-white"></i></a>
    {{Form::close()}}
</div>
@endpermission
