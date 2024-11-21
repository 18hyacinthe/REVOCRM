@permission('schedule show')
    @if ($schedule->status == 'Approved')
        <div class="action-btn bg-dark ms-2">
            <a data-url="{{ URL::to('schedules/' . \Crypt::encrypt($schedule->id) . '/action') }}" data-size="md"
                data-ajax-popup="true" data-bs-toggle="tooltip"data-title="{{ __('Manage Schedule Details') }}"
                title="{{ __('Schedule Status Confirm') }}" class="mx-3 btn btn-sm  align-items-center">
                <i class="ti ti-eye text-white"></i>
            </a>
        </div>
    @else
        <div class="action-btn bg-primary ms-2">
            <a data-url="{{ URL::to('schedules/' . \Crypt::encrypt($schedule->id) . '/action') }}" data-size="md"
                data-ajax-popup="true" data-bs-toggle="tooltip"data-title="{{ __('Manage Schedule Details') }}"
                title="{{ __('Schedule Action') }}" class="mx-3 btn btn-sm  align-items-center">
                <i class="ti ti-caret-right text-white"></i>
            </a>
        </div>
    @endif
@endpermission
@if ($schedule->status == 'Pending')
    @if (!empty($schedule->id))
        @permission('schedule delete')
            <div class="action-btn bg-danger ms-2">
                {{ Form::open(['route' => ['schedules.destroy', \Crypt::encrypt($schedule->id)], 'class' => 'm-0']) }}
                @method('DELETE')
                <a class="mx-3 btn btn-sm  align-items-center bs-pass-para show_confirm" data-bs-toggle="tooltip"
                    title="{{ __('Delete') }}" data-bs-original-title="Delete" aria-label="Delete"
                    data-confirm="{{ __('Are You Sure?') }}"
                    data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                    data-confirm-yes="delete-form-{{ $schedule->id }}"><i
                        class="ti ti-trash text-white text-white"></i></a>

                {{ Form::close() }}
            </div>
        @endpermission
    @endif
@endif