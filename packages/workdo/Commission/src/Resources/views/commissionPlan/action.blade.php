@permission('commission plan edit')
    <div class="action-btn bg-info ms-2">
        <a  class="mx-3 btn btn-sm align-items-center" href="{{ route('commission-plan.edit',$commissionPlan->id) }}" data-bs-toggle="tooltip" title="{{__('Edit')}}">
            <i class="ti ti-pencil text-white"></i>
        </a>
    </div>
@endpermission
@permission('commission plan delete')
    <div class="action-btn bg-danger ms-2">
        {!! Form::open(['method' => 'DELETE', 'route' => ['commission-plan.destroy', $commissionPlan->id],'id'=>'delete-form-'.$commissionPlan->id]) !!}
        <a  class="mx-3 btn btn-sm  align-items-center bs-pass-para show_confirm" data-bs-toggle="tooltip" title="{{__('Delete')}}"><i class="ti ti-trash text-white text-white"></i></a>
        {!! Form::close() !!}
    </div>
@endpermission
