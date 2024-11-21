@permission('question edit')
    <div class="action-btn bg-info ms-2">
        <a data-url="{{ route('questions.edit', $question->id) }}" data-size="lg" data-ajax-popup="true"
            data-bs-toggle="tooltip"data-title="{{ __('Update Questions') }}" title="{{ __('Update') }}"
            class="mx-3 btn btn-sm  align-items-center">
            <i class="ti ti-pencil text-white"></i>
        </a>
    </div>
@endpermission
@permission('question delete')
    <div class="action-btn bg-danger ms-2">
        {{ Form::open(['route' => ['questions.destroy', $question->id], 'class' => 'm-0']) }}
        @method('DELETE')
        <a class="mx-3 btn btn-sm  align-items-center bs-pass-para show_confirm" data-bs-toggle="tooltip" title="{{ __('Delete') }}"
            data-bs-original-title="Delete" aria-label="Delete" data-confirm="{{ __('Are You Sure?') }}"
            data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
            data-confirm-yes="delete-form-{{ $question->id }}"><i class="ti ti-trash text-white text-white"></i></a>

        {{ Form::close() }}
    </div>
@endpermission
