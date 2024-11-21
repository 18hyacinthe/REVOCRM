@extends('layouts.main')
@section('page-title')
    {{ __('Manage Cases') }}
@endsection
@section('title')
   {{ __('Common Cases') }}
@endsection
@section('page-breadcrumb')
    {{__('Case')}}
@endsection
@push('scripts')
<script src="{{ asset('js/letter.avatar.js') }}"></script>
@endpush
@section('page-action')
<div>
    <a href="{{ route('commoncases.index') }}" class="btn btn-sm btn-primary btn-icon" data-bs-toggle="tooltip"
    title="{{ __('List View') }}">
    <i class="ti ti-list text-white"></i>
    </a>

    @permission('case create')
    <a href="#" data-size="lg" data-url="{{ route('commoncases.create', ['commoncases', 0]) }}" data-ajax-popup="true"
    data-bs-toggle="tooltip" data-title="{{ __('Create New Case') }}"title="{{ __('Create') }}" class="btn btn-sm btn-primary btn-icon">
    <i class="ti ti-plus"></i>
    </a>
    @endpermission
</div>
@endsection
@section('filter')
@endsection
@section('content')
<div class="row">
    @foreach ($commonCases as $commonCase)
        <div class="col-md-3">
            <div class="card">
                <div class="card-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                    </div>
                    <div class="card-header-right">
                        <div class="btn-group card-option">
                            <button type="button" class="btn dropdown-toggle"
                                data-bs-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="feather icon-more-vertical"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                @if (Laratrust::hasPermission('case show') || Laratrust::hasPermission('case edit') || Laratrust::hasPermission('case delete'))

                                @permission('case edit')
                                    <a href="{{ route('commoncases.edit', $commonCase->id) }}"
                                        class="dropdown-item" data-bs-whatever="{{ __('Edit Common case') }}"
                                        data-bs-toggle="tooltip" data-title="{{ __('Edit Common case') }}"><i class="ti ti-pencil"></i>
                                        {{ __('Edit') }}</a>
                                @endpermission
                                @permission('case show')
                                    <a href="#" data-url="{{ route('commoncases.show', $commonCase->id) }}"
                                        data-ajax-popup="true" data-size="md"class="dropdown-item"
                                        data-bs-whatever="{{ __('Common case Details') }}"
                                        data-bs-toggle="tooltip" data-title="{{ __('Cases Details') }}"><i class="ti ti-eye"></i>
                                        {{ __('Details') }}</a>
                                @endpermission

                                @permission('case delete')
                                {!! Form::open(['method' => 'DELETE', 'route' => ['commoncases.destroy', $commonCase->id]]) !!}
                                <a href="#!" class="dropdown-item  show_confirm" data-bs-toggle="tooltip"
                                data-confirm="{{ __('Are You Sure?') }}"
                                data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                data-confirm-no="Non" 
                                data-confirm-yes="{{ __('Yes') }}"
                                data-confirm-yes="delete-form-{{ $commonCase->id}}">
                                    <i class="ti ti-trash"></i>{{ __('Delete') }}
                                </a>
                                {!! Form::close() !!}

                                @endpermission
                                 @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2 justify-content-between">
                        <div class="col-12">
                            <div class="text-center client-box">
                                <div class="avatar-parent-child">
                                    <img alt="user-image" class="img-fluid rounded-circle" width="120px" @if (!empty($commonCase->attachments)) src="{{ check_file(get_file($commonCase->attachments)) ? get_file($commonCase->attachments) : get_file('uploads/users-avatar/avatar.png')}}" @else  src="{{ get_file('uploads/users-avatar/avatar.png')}}" @endif>
                                </div>
                                <h5 class="h6 mt-4 mb-1 text-primary">{{ $commonCase->name }}</h5>
                                <div class="mb-1"><a href="#" class="text-sm small text-muted" data-toggle="tooltip" data-placement="right"
                                    title="Account Name">{{ !empty($commonCase->accounts) ? $commonCase->accounts->name : '-' }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    <div class="col-md-3">

        <a href="#" class="btn-addnew-project"  data-ajax-popup="true" data-size="lg" data-title="{{ __('Create New Common case') }}" data-url="{{ route('commoncases.create', ['commoncases', 0]) }}" style="padding: 90px 10px;">
             <div class="badge bg-primary proj-add-icon">
                <i class="ti ti-plus"></i>
            </div>
            <h6 class="mt-4 mb-2">{{__('New Common case')}}</h6>
            <p class="text-muted text-center">{{__('Click here to add New Common case')}}</p>
        </a>
     </div>
</div>




@endsection
@push('scripts')
<script>
$(document).on('click', '.show_confirm', function(event) {
    event.preventDefault();

    let form = $(this).closest('form');
    let confirmText = $(this).attr('data-confirm') || 'Are You Sure?';
    let confirmDescription = $(this).attr('data-text') || 'This action cannot be undone. Do you want to continue?';
    let confirmNo = $(this).attr('data-confirm-no') || 'No';
    let confirmYes = $(this).attr('data-confirm-yes') || 'Yes';

    Swal.fire({
        title: confirmText,
        text: confirmDescription,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: confirmYes,
        cancelButtonText: confirmNo,
         customClass: {
        confirmButton: 'btn btn-success',  // Classe pour le bouton "Yes" en vert
        cancelButton: 'btn btn-danger'      // Classe pour le bouton "No" en rouge
        },
        buttonsStyling: false  // Nécessaire pour utiliser les classes personnalisées
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});


</script>
@endpush