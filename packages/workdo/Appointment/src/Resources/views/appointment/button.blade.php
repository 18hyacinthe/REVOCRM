@permission('schedule show')
    <div class="action-btn bg-black ms-2">
        <a href="{{ route('schedules.show', \Crypt::encrypt($appointment->id)) }}" data-title="{{ __('Schedule Details') }}"
            data-bs-toggle="tooltip" title="{{ __('Schedule Show') }}" class="mx-3 btn btn-sm align-items-center"
            data-bs-original-title="{{ __('Schedule Show') }}">
            <i class="ti ti-eye text-white"></i>
        </a>
    </div>
@endpermission
@permission('appointments copy link')
    <div class="action-btn bg-primary ms-2">
        <a data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Click to copy link') }}"
            class="mx-3 btn btn-sm d-inline-flex align-items-center cp_link"
            data-link="{{ route('appointments', [$workspace->slug, \Crypt::encrypt($appointment->id)]) }}"data-toggle="tooltip"
            data-original-title="{{ __('Click to copy link') }}"><i class="ti ti-link text-white"></i>
        </a>
    </div>
@endpermission
@permission('appointments show')
    <div class="action-btn bg-warning ms-2">
        <a data-url="{{ route('appointments.show', $appointment->id) }}" data-size="lg" data-ajax-popup="true"
            data-bs-toggle="tooltip" data-title="{{ __('Appointment Details') }}"title="{{ __('Appointment Show') }}"
            class="mx-3 btn btn-sm  align-items-center">
            <i class="ti ti-eye text-white"></i>
        </a>
    </div>
@endpermission
@permission('appointments edit')
    <div class="action-btn bg-info ms-2">
        <a data-url="{{ route('appointments.edit', $appointment->id) }}" data-size="lg" data-ajax-popup="true"
            data-bs-toggle="tooltip"data-title="{{ __('Update Appointment') }}" title="{{ __('Update') }}"
            class="mx-3 btn btn-sm  align-items-center">
            <i class="ti ti-pencil text-white"></i>
        </a>
    </div>
@endpermission
@permission('appointments delete')
    <div class="action-btn bg-danger ms-2">
        {{ Form::open(['route' => ['appointments.destroy', $appointment->id], 'class' => 'm-0']) }}
        @method('DELETE')
        <a class="mx-3 btn btn-sm  align-items-center bs-pass-para show_confirm" data-bs-toggle="tooltip" title="{{ __('Delete') }}"
            data-bs-original-title="Delete" aria-label="Delete" data-confirm="{{ __('Are You Sure?') }}"
            data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
            data-confirm-yes="delete-form-{{ $appointment->id }}"><i class="ti ti-trash text-white text-white"></i></a>
        {{ Form::close() }}
    </div>
@endpermission

<script>
    $(document).ready(function() {
        $('.cp_link').on('click', function() {
            var value = $(this).attr('data-link');
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val(value).select();
            document.execCommand("copy");
            $temp.remove();
            toastrs('Success', '{{ __('Link Copy on Clipboard') }}', 'success')
        });
    });
</script>
