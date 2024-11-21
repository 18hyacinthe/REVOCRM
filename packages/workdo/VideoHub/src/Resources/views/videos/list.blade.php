@extends('layouts.main')
@section('page-title')
    {{ __('Manage Video Hub') }}
@endsection

@push('css')
    @include('layouts.includes.datatable-css')
@endpush

@section('page-breadcrumb')
    {{ __('Video Hub') }}
@endsection

@section('page-action')
    <div>
        <a href="{{ route('videos.index') }}" class="btn btn-sm btn-primary"
            data-bs-toggle="tooltip"title="{{ __('Grid View') }}">
            <i class="ti ti-layout-grid text-white"></i>
        </a>
        @permission('video create')
            <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="{{ __('Add Video') }}" data-ajax-popup="true"
                data-url="{{ route('videos.create') }}" data-size="md" data-title="{{ __('Add New Video') }}">
                <i class="ti ti-plus"></i>
            </a>
        @endpermission
    </div>
@endsection

@section('content')
<div class="raw">
    <div class="col-sm-12">
        <div class=" multi-collapse mt-2" id="multiCollapseExample1">
            <div class="card">
                <div class="card-body">
                    <div class="row d-flex align-items-center justify-content-end">
                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12 mb-2 relatedsubfields d-none"
                            id="relatedsubfields"></div>
                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12 mr-2 getsubfields d-none"
                            id="getsubfields"></div>
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 mr-2">
                            <div class="btn-box">
                                <label for="filter"><b>{{ __('Module') }}</b></label>
                                <select class="form-control modules " name="filter" id="module" tabindex="-1"
                                    aria-hidden="true">
                                    <option value="">{{ __('Select Module') }}</option>
                                    @foreach ($modules as $module)
                                        @foreach ($active_modules as $active_module)
                                            @if (Module_Alias_Name($active_module) == $module)
                                                @php
                                                    if ($module == 'Product Service') {
                                                        $module = 'Items';
                                                    } elseif ($module == 'Insurance Management') {
                                                        $module = 'Insurance';
                                                    } elseif ($module == 'Property Management') {
                                                        $module = 'Property Manage';
                                                    } elseif ($module == 'Rental Management') {
                                                        $module = 'Rental';
                                                    } elseif ($module == 'Business Process Mapping') {
                                                        $module = 'Business Mapping';
                                                    }
                                                @endphp
                                                <option value="{{ $module }}"
                                                    {{ isset(request()->filter) && request()->filter == $module ? 'selected' : '' }}>
                                                    {{ $module }}
                                                </option>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-auto mt-4">
                            <div class="row">
                                <div class="col-auto">
                                    <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip"
                                        title="{{ __('Apply') }}" id="applyfilter"
                                        data-original-title="{{ __('apply') }}">
                                        <span class="btn-inner--icon"><i class="ti ti-search"></i></span>
                                    </a>
                                    <a href="#!" class="btn btn-sm btn-danger " data-bs-toggle="tooltip"
                                        title="{{ __('Reset') }}" id="clearfilter"
                                        data-original-title="{{ __('Reset') }}">
                                        <span class="btn-inner--icon"><i
                                                class="ti ti-trash-off text-white-off "></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
</div>
@endsection


@push('scripts')
    @include('layouts.includes.datatable-js')
    {{ $dataTable->scripts() }}

    <script>
        $(document).ready(function(){
            var checkModuleValue = $("select[name=filter]").val();
            if (checkModuleValue == null) {
                $('#getsubfields').empty();
                $('.sub_modules').empty();
                $('#relatedsubfields').empty();
            }
            $(document).on("change", "#module", function() {
                if ($(this).val() == 'Items') {
                    var modules = 'Product Service';
                } else if ($(this).val() == 'Insurance') {
                    var modules = 'Insurance Management';
                } else if ($(this).val() == 'Property Manage') {
                    var modules = 'Property Management';
                } else if ($(this).val() == 'Rental') {
                    var modules = 'Rental Management';
                } else if ($(this).val() == 'Business Mapping') {
                    var modules = 'Business Process Mapping';
                } else {
                    var modules = $(this).val();
                }
                var urlSub = "{{ !empty($_GET['sub_module']) ? $_GET['sub_module'] : '' }}";
    
                $.ajax({
                    url: '{{ route('videos.modules') }}',
                    type: 'POST',
                    data: {
                        "module": modules,
                    },
                    success: function(data) {
                        $('#getsubfields').empty();
                        $('.sub_modules').empty();
                        $('#relatedsubfields').empty();
                        var emp_selct = `
                            <label class='form-label'><b>${(data.module == 'Product Service') ? 'Item Type' : 'Sub Module'}</b></label>
                            <select class="form-control sub_modules mt-1" name="sub_module" id="sub_module" placeholder="Select Sub Module"></select>
                        `;
                        $('#getsubfields').html(emp_selct);
    
                        if (data.module == 'Product Service') {
                            $('.sub_modules').append(
                                '<option value="0"> {{ __('Select Item Type') }} </option>');
                        } else {
                            $('.sub_modules').append(
                                '<option value="0"> {{ __('Select Sub Module') }} </option>');
                        }
                        $.each(data.video_modules, function(key, value) {
    
                            $('.sub_modules').append('<option value="' + key + '" ' + (key ==
                                    urlSub ? 'selected' : '') + '>' + value +
                                '</option>');
    
                            $('select[name="sub_module"]').trigger('change');
                            $('select[name="sub_module"]').change(function() {
                                var selectValue = $(this).val();
                                console.log(selectValue);
    
                                if (selectValue != '') {
                                    $('.relatedsubfields').removeClass('d-none');
                                } else {
                                    $('.relatedsubfields').addClass('d-none');
                                }
                            });
    
                            if (!value) {
                                $('#getsubfields').empty();
                                field(key, 'nonSubModule');
                            }
                        })
                    },
                });
            });
    
            $(document).on("change", ".sub_modules", function() {
                field($(this), 'subModule');
            });
    
            function field(sub_module, type) {
                if (type == "nonSubModule") {
                    $('.getsubfields').addClass('d-none');
                    $('.relatedsubfields').removeClass('d-none');
                }
                (type == 'subModule') ? sub_module = sub_module.val(): sub_module = sub_module;
                var itemId = "{{ !empty($_GET['item']) ? $_GET['item'] : '' }}";
    
                $.ajax({
                    url: '{{ route('videos.getfield') }}',
                    type: 'POST',
                    data: {
                        "module": sub_module,
                        "itemId": itemId,
                    },
                    success: function(data) {
                        $('#relatedsubfields').empty();
                        $('#relatedsubfields').append(data.html)
    
                    },
                });
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            $('select[name="filter"][id="module"]').prop('selected', true);

            $('select[name="filter"]').trigger("change");
        });
        $('select[name="filter"]').change(function() {
            var selectValue = $('select[name="filter"]:selected').val();

            if (selectValue != '') {
                $('.getsubfields').removeClass('d-none');
            } else {
                $('.getsubfields').addClass('d-none');
            }
        });
    </script>
@endpush
