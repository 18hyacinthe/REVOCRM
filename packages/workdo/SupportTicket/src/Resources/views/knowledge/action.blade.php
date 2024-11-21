@permission('knowledgebase edit')
<div class="action-btn bg-info ms-2">
    <a data-ajax-popup="true" data-size="lg"
        data-title="{{ __('Edit Knowledge') }}"
        data-url="{{ route('support-ticket-knowledge.edit', $knowledge->id) }}"
        data-toggle="tooltip" title="{{ __('Edit') }}"
        class="mx-3 btn btn-sm d-inline-flex align-items-center"
        data-toggle="tooltip"><span class="text-white"> <i
                class="ti ti-pencil"></i></span></a>
</div>
@endpermission
@permission('knowledgebase delete')
<div class="action-btn bg-danger ms-2">
    <form method="POST"
        action="{{ route('support-ticket-knowledge.destroy', $knowledge->id) }}"
        id="user-form-{{ $knowledge->id }}">
        @csrf
        @method('DELETE')
        <input name="_method" type="hidden" value="DELETE">
        <button type="button"
            class="mx-3 btn btn-sm d-inline-flex align-items-center show_confirm"
            data-toggle="tooltip" title="{{ __('Delete') }}">
            <span class="text-white"> <i class="ti ti-trash"></i></span>
        </button>
    </form>
</div>
@endpermission
