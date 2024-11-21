@extends('layouts.main')
@section('page-title')
    {{ __('Backup & Restore') }}
@endsection
@section('page-breadcrumb')
    {{ __('Backup And Restore') }}
@endsection
@push('css')
    @include('layouts.includes.datatable-css')
    <link rel="stylesheet" href="{{ asset('packages/workdo/BackupRestore/src/Resources/assets/css/custom.css') }}">
@endpush
@section('page-action')
<div>
    @permission('backup&restore create')
        <a class="btn btn-sm btn-primary m-1" data-ajax-popup="true" data-size="md"
            data-title="{{ __('Create New Backup') }}" data-url="{{ route('backuprestore.create') }}" data-bs-toggle="tooltip"
            data-bs-original-title="{{ __('Create New Backup') }}">
            <i class="ti ti-plus"></i>
        </a>
    @endpermission
</div>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <h5></h5>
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