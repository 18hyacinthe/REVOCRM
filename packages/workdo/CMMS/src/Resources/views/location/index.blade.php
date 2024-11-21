@extends('layouts.main')
@section('page-title')
    {{ __('Manage Location') }}
@endsection
@section('page-breadcrumb')
    {{ __('Location') }}
@endsection

@push('css')
@include('layouts.includes.datatable-css')
    <link rel="stylesheet" href="{{ asset('packages/workdo/CMMS/src/Resources/assets/custom/css/custom.css') }}">
@endpush

@section('page-action')
    <div>
        @permission('location create')
            <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-size="md" data-title="{{ __('Create New Location') }}"
                data-url="{{ route('location.create') }}" data-toggle="tooltip" title="{{ __('Create') }}">
                <i class="ti ti-plus text-white"></i>
            </a>
        @endpermission
    </div>
@endsection
@section('content')
    <div class="row">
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
    <script type="text/javascript" src="{{ asset('packages/workdo/CMMS/src/Resources/assets/custom/js/jquery.qrcode.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('packages/workdo/CMMS/src/Resources/assets/custom/js/qrcode.js') }}">
    </script>
@endpush
