@extends('layouts.main')
@section('page-title')
    {{ __('Manage Payslip') }}
@endsection
@section('page-breadcrumb')
    {{ __('Payslip') }}
@endsection
@section('content')
    <div class="row">
        <!-- Form for Generating Payslips -->
        <div class="col-sm-12 col-lg-12 col-xl-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    {{ Form::open(['route' => ['payslip.store'], 'method' => 'POST', 'id' => 'payslip_form']) }}
                    <div class="d-flex row align-items-center justify-content-end">
                        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-12 col-12 mx-2">
                            <div class="btn-box">
                                {{ Form::label('month', __('Select Month'), ['class' => 'form-label']) }}
                                {{ Form::select('month', $month, date('m'), ['class' => 'form-control', 'id' => 'month']) }}
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-12 col-12 mx-2">
                            <div class="btn-box">
                                {{ Form::label('year', __('Select Year'), ['class' => 'form-label']) }}
                                {{ Form::select('year', $year, date('Y'), ['class' => 'form-control']) }}
                            </div>
                        </div>
                        <div class="col-auto float-end ms-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Generate Payslip') }}
                            </button>
                            @stack('addButtonHook')
                        </div>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
        
        <!-- Form for Searching Payslips -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <form>
                        <div class="d-flex align-items-center justify-content-start">
                            <h5>{{ __('Find Employee Payslip') }}</h5>
                        </div>
                        <div class="d-flex align-items-center justify-content-end">
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-12 col-12 mx-2">
                                <div class="btn-box">
                                    {{ Form::select('month', $month, date('m'), ['class' => 'form-control month_date', 'tabindex' => '-1', 'aria-hidden' => 'true']) }}
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-12 col-12 mx-2">
                                <div class="btn-box">
                                    {{ Form::select('year', $years, date('Y'), ['class' => 'form-control year_date']) }}
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="pc-dt-render-column-cells">
                            <thead>
                                <tr>
                                    <th>{{ __('Employee Id') }}</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Payroll Type') }}</th>
                                    <th>{{ __('Salary') }}</th>
                                    <th>{{ __('Net Salary') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Table body will be populated by AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [ basic-table ] end -->
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        function fetchPayslips() {
            var month = $(".month_date").val();
            var year = $(".year_date").val();

            if (month === '') {
                month = '{{ date('m', strtotime('last month')) }}';
                year = '{{ date('Y') }}';
            }

            var datePicker = year + '-' + month;

            $.ajax({
                url: '{{ route('payslip.search_json') }}',
                type: 'POST',
                data: {
                    "datePicker": datePicker,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(data) {
                    var tr = '';
                    if (data.length > 0) {
                        $.each(data, function(indexInArray, valueOfElement) {
                            var status = valueOfElement[6] === 'Paid'
                                ? '<div class="badge bg-success p-2 px-3 rounded"><a href="#" class="text-white">{{ __('Paid') }}</a></div>'
                                : '<div class="badge bg-danger p-2 px-3 rounded"><a href="#" class="text-white">{{ __('UnPaid') }}</a></div>';

                            var payslip = valueOfElement[7] != 0
                                ? '<button class="btn btn-warning btn-sm" data-url="{{ url('payslip/pdf/') }}/' + valueOfElement[0] + '/' + datePicker + '" data-size="lg" data-ajax-popup="true" data-title="{{ __('Employee Payslip') }}">{{ __('Payslip') }}</button>'
                                : '';

                            var clickToPaid = valueOfElement[6] === 'UnPaid' && valueOfElement[7] != 0
                                ? '<button class="btn btn-primary btn-sm" data-url="{{ url('payslip/paysalary/') }}/' + valueOfElement[0] + '/' + datePicker + '">{{ __('Click To Paid') }}</button>'
                                : '';

                            var edit = valueOfElement[7] != 0 && valueOfElement[6] === 'UnPaid'
                                ? '<button class="btn btn-info btn-sm" data-url="{{ url('payslip/editemployee/') }}/' + valueOfElement[7] + '" data-ajax-popup="true" data-size="lg" data-title="{{ __('Edit Employee salary') }}">{{ __('Edit') }}</button>'
                                : '';

                            var deleted = valueOfElement[7] != 0
                                ? '<button class="btn btn-danger btn-sm payslip_delete" data-url="{{ route('payslip.delete', ':id') }}'.replace(':id', valueOfElement[7]) + '">{{ __('Delete') }}</button>'
                                : '';

                            tr += '<tr>' +
                                '<td> <a class="btn btn-outline-primary btn-sm" href="' + valueOfElement['url'] + '">' + valueOfElement[1] + '</a></td>' +
                                '<td>' + valueOfElement[2] + '</td>' +
                                '<td>' + valueOfElement[3] + '</td>' +
                                '<td>' + valueOfElement[4] + '</td>' +
                                '<td>' + valueOfElement[5] + '</td>' +
                                '<td>' + status + '</td>' +
                                '<td>' + payslip + clickToPaid + edit + deleted + '</td>' +
                                '</tr>';
                        });
                    } else {
                        var colspan = $('#pc-dt-render-column-cells thead tr th').length;
                        tr = '<tr><td class="dataTables-empty" colspan="' + colspan + '">{{ __('No entries found') }}</td></tr>';
                    }

                    $('#pc-dt-render-column-cells tbody').html(tr);
                    var table = document.querySelector("#pc-dt-render-column-cells");
                    new simpleDatatables.DataTable(table);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error); // Debugging: Log AJAX errors
                }
            });
        }

        // Initial fetch
        fetchPayslips();

        // Fetch data when filters change
        $(document).on("change", ".month_date, .year_date", function() {
            fetchPayslips();
        });

        // Handle delete button click
        $(document).on("click", ".payslip_delete", function() {
            var confirmation = confirm("{{ __('Are you sure you want to delete this payslip?') }}");
            var url = $(this).data('url');
            if (confirmation) {
                $.ajax({
                    type: "GET",
                    url: url,
                    dataType: "JSON",
                    success: function(data) {
                        toastrs('{{ __('Success') }}', '{{ __('Payslip Deleted Successfully') }}', 'success');
                        setTimeout(function() {
                            location.reload();
                        }, 800);
                    },
                    error: function(xhr, status, error) {
                        console.error('Delete Error:', status, error); // Debugging: Log delete errors
                    }
                });
            }
        });
    });
</script>
@endpush
