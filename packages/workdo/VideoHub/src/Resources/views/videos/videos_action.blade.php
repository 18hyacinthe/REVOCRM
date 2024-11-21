@if (!empty($video->thumbnail))
    <div class="action-btn bg-secondary ms-2">
        <a href="{{ isset($video->thumbnail) && !empty($video->thumbnail) ? get_file($video->thumbnail) : asset('packages/workdo/VideoHub/src/Resources/assets/upload/thumbnail-not-found.png') }}"
            target=_blank class="btn btn-sm d-inline-flex align-items-center text-white "
            data-title="{{ __('View Thumbnail Image') }}" data-bs-toggle="tooltip"
            title="{{ __('View Thumbnail Image') }}"><i class="ti ti-crosshair"></i></a>
    </div>
@endif
@permission('video view')
    <div class="action-btn bg-warning ms-2">
        <a href="{{ route('videos.show', [$video->id]) }}" class="btn btn-sm d-inline-flex align-items-center text-white "
            data-title="{{ __('View') }}" data-bs-toggle="tooltip" title="{{ __('View') }}"><i
                class="ti ti-eye"></i></a>
    </div>
@endpermission
@permission('video edit')
    <div class="action-btn bg-info ms-2">
        <a data-size="md" data-url="{{ route('videos.edit', $video->id) }}"
            class="btn btn-sm d-inline-flex align-items-center text-white " data-ajax-popup="true" data-bs-toggle="tooltip"
            data-title="{{ __('Video Edit') }}" title="{{ __('Edit') }}"><i class="ti ti-pencil"></i></a>
    </div>
@endpermission
@permission('video delete')
    <div class="action-btn bg-danger ms-2">
        {!! Form::open(['method' => 'DELETE', 'route' => ['videos.destroy', $video->id]]) !!}
        <a href="#!" class="btn btn-sm   align-items-center text-white show_confirm" data-bs-toggle="tooltip"
        title="{{__('Delete')}}" data-confirm="{{ __('Are You Sure?') }}" data-text="{{ __('This action can not be undone. Do you want to continue?') }}">
            <i class="ti ti-trash"></i>
        </a>
        {!! Form::close() !!}
    </div>
@endpermission
