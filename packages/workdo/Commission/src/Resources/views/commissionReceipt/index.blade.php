@extends('layouts.main')
@push('css')
    @include('layouts.includes.datatable-css')
@endpush
@section('page-title')
    {{ __('Manage Commission Receipt') }}
@endsection
@section('page-breadcrumb')
    {{ __('Commission Receipt') }}
@endsection

@section('page-action')
    <div>
        @permission('commission receipt create')
        <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="{{ __('Create') }}" data-ajax-popup="true"
            data-url="{{ route('commission-receipt.create') }}" data-size="md"  data-title="{{ __('Create Commission Receipt') }}">
            <i class="ti ti-plus"></i>
        </a>
        @endpermission
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive overflow_hidden">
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
