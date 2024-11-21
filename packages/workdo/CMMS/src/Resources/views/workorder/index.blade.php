@extends('layouts.main')
@section('page-title')
    {{ __('Manage Work Order') }}
@endsection
@section('page-breadcrumb')
{{ __('Work Order') }}
@endsection

@push('css')
    @include('layouts.includes.datatable-css')
    <link rel="stylesheet" href="{{ asset('packages/workdo/CMMS/src/Resources/assets/dropzone/dist/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ asset('packages/workdo/CMMS/src/Resources/assets/custom/css/custom.css') }}">
@endpush

@section('page-action')
<div>
    <div class="text-end">
        <div class="d-flex justify-content-end drp-languages">
            @if($locations->isempty())
            @else
                <ul class="list-unstyled mb-0 m-2">
                    <li class="dropdown dash-h-item drp-language">
                        <a class="dash-head-link dropdown-toggle arrow-none me-0 custom_btn location_name" data-bs-toggle="dropdown"
                        href="#" role="button" aria-haspopup="false" aria-expanded="false"
                        id="dropdownLanguage">
                            <i class="ti ti-current-location text-primary me-2"></i>
                            @foreach ($locations as $key => $value)
                            <span
                                class="drp-text hide-mob">{{ $currentLocation == $key ? Str::ucfirst($value) : '' }}</span>
                            @endforeach
                                <i class="ti ti-chevron-down drp-arrow nocolor ms-3"></i>
                        </a>
                        <div class="dropdown-menu dash-h-dropdown dropdown-menu-end"
                            aria-labelledby="dropdownLanguage">
                            @foreach ($locations as $key => $value)
                                <a href="{{ route('change-location', $key) }}"
                                class="dropdown-item {{ $currentLocation == $key? 'text-primary' : '' }}">{{ Str::ucfirst($value) }}</a>
                            @endforeach
                        </div>
                    </li>
                </ul>
            @endif
            <ul class="list-unstyled mb-0 mt-2 ms-2">
                <li class="dropdown dash-h-item drp-language">
                    @permission('workorder import')
                        <a  class="btn btn-sm btn-primary" data-ajax-popup="true" data-size="md" data-title="{{ __('Import WOs') }}" data-url="{{route('workorder_import')}}" data-toggle="tooltip" title="{{ __('Import WOs') }}">
                            <i class="ti ti-file-import"></i>
                        </a>
                    @endpermission
                </li>
            </ul>
            <ul class="list-unstyled mb-0 mt-2 ms-2">
                <li class="dropdown dash-h-item drp-language">
                    @permission('workorder create')
                        <a  class="btn btn-sm btn-primary" data-ajax-popup="true" data-size="lg" data-title="{{ __('Create New Work Order') }}" data-url="{{route('workorder.create')}}" data-toggle="tooltip" title="{{ __('Create') }}">
                            <i class="ti ti-plus text-white"></i>
                        </a>
                    @endpermission
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
@section('content')
<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 d-flex Palign-items-center justify-content-end mb-3">
        <div class="row">
            <div class="btn-group btn-group-toggle" data-toggle="buttons" aria-label="Basic radio toggle button group">
                <label class="btn btn-primary month-label">
                    <a href="{{ route('workorder.index') }}" class="text-white"> {{ __('Open') }} </a>
                </label>

                <label class="btn btn-primary year-label active">
                    <a href="{{ route('workorder.complete.task') }}" class="text-white">{{ __('Completed') }}</a>
                </label>
            </div>
        </div>
    </div>

    <div class="col-sm-12">
        <div class="card">
            <div class="card-body table-border-style">
                <div class="table-responsive">
                    {{ $dataTable->table(['width' => '100%']) }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('layouts.includes.datatable-js')
{{ $dataTable->scripts() }}
@endpush
