@extends('layouts.main')
@section('breadcrumb')
@endsection
@section('page-title')
    {{ __('Dashboard') }}
@endsection

@section('page-breadcrumb')
    {{ __('Sales')}}
@endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="row">
            @if (\Auth::user()->type == 'company')
            <div class="col-xxl-7">
                <div class="row">
                    <!-- Les cartes ici -->
                    @php
                        $cardData = [
                            ['icon' => 'ti ti-user', 'title' => __('Total User'), 'value' => $data['totalUser'], 'bg' => 'bg-warning'],
                            ['icon' => 'ti ti-building', 'title' => __('Total Account'), 'value' => $data['totalAccount'], 'bg' => 'bg-success'],
                            ['icon' => 'fas fa-id-badge', 'title' => __('Total Contact'), 'value' => $data['totalContact'], 'bg' => 'bg-danger'],
                            ['icon' => 'ti ti-currency-dollar-singapore', 'title' => __('Total Opportunities'), 'value' => $data['totalOpportunities'], 'bg' => 'bg-info'],
                            ['icon' => 'ti ti-receipt', 'title' => __('Total Invoices'), 'value' => $data['totalInvoice'], 'bg' => 'bg-primary'],
                            ['icon' => 'ti ti-file-invoice', 'title' => __('Total Salesorder'), 'value' => $data['totalSalesorder'], 'bg' => 'bg-secondary']
                        ];
                    @endphp

                    @foreach($cardData as $card)
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="theme-avtar {{ $card['bg'] }}">
                                        <i class="{{ $card['icon'] }}"></i>
                                    </div>
                                    <p class="text-muted text-sm mt-4 mb-2"></p>
                                    <h6 class="mb-3">{{ $card['title'] }}</h6>
                                    <h3 class="mb-0">{{ $card['value'] }} </h3>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if (\Auth::user()->type == 'company')
            <div class="col-xxl-5">
                <div class="card">
                    <div class="card-header">
                        <h5>{{__('Facture'.' '.'&'.' '.'Devis'.' '.'&'.' '.'Commande de vente')}}</h5>
                    </div>
                    <div class="card-body adj_card">
                        <div id="traffic-chart"></div>
                    </div>
                </div>
            </div>
            @endif
            @if (\Auth::user()->type != 'company')
            <div class="col-xxl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>{{__('Invoice'.' '.'&'.' '.'Quote'.' '.'&'.' '.'Sales Order')}}</h5>
                    </div>
                    <div class="card-body">
                        <div id="traffic-chart"></div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Les sections "Invoice Overview", "Quote Overview", et "Sales Order Overview" -->
            <div class="col-xxl-12">
                <div class="row">
                    @php
                        $sections = [
                            'invoice' => ['title' => __('Invoice Overview')],
                            'quote' => ['title' => __('Quote Overview')],
                            'salesOrder' => ['title' => __('Sales Order Overview')],
                        ];
                    @endphp

                    @foreach($sections as $key => $section)
                        <div class="col-xl-4 col-md-6">
                            <div class="card" style="min-height:205px;">
                                <div class="card-header">
                                    <h5>{{ $section['title'] }}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="progress">
                                        @foreach($data[$key] as $item)
                                            @php
                                                $color = $data['invoiceColor'][$item['status']] ?? 'default';
                                            @endphp
                                            <div class="progress-bar bg-{{ $color }}" role="progressbar" style="width: {{ $item['percentage'] }}%" aria-valuenow="{{ $item['percentage'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        @endforeach
                                    </div>
                                    <div class="row mt-3">
                                        @forelse($data[$key] as $item)
                                            @php
                                                $color = $data['invoiceColor'][$item['status']] ?? 'default';
                                            @endphp
                                            <div class="col-md-6 text-justify">
                                                <span class="text-sm text-{{ $color }}">●</span>
                                                <small>{{ $item['data'].' '.__($item['status']) }} (<a href="#" class="text-sm text-muted">{{ number_format($item['percentage'], '2') }}%</a>)</small>
                                            </div>
                                        @empty
                                            <div class="col-md-12 text-center mt-3">
                                                <h6>{{ __($section['title'] . ' record not found') }}</h6>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
<script>
    (function () {
        var options = {
            chart: {
                height: 250,
                type: 'area',
                toolbar: {
                    show: false,
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                width: 2,
                curve: 'smooth'
            },
            series: [
                {
                name: "{{__('Quote')}}",
                data:  {!! json_encode($data['lineChartData']['quoteAmount']) !!}
            }, {
                name: "{{__('Invoice')}}",
                data: {!! json_encode($data['lineChartData']['invoiceAmount']) !!}
            }, {
                name: "{{__('Sales Order')}}",
                 data: {!! json_encode($data['lineChartData']['salesorderAmount']) !!}
            }
            ],
            xaxis: {
                categories: {!! json_encode($data['lineChartData']['day']) !!},
                title: {
                    text: "{{__('Days')}}"
                }
            },
            colors: ['#453b85', '#FF3A6E', '#3ec9d6'],
            grid: {
                strokeDashArray: 2,
            },
            legend: {
                show: true,
                position: 'top',
                horizontalAlign: 'right',
            },
            yaxis: {
                min: 100,
                title: {
                    text: '{{__('Amount')}}'
                },
            }
        };
        var chart = new ApexCharts(document.querySelector("#traffic-chart"), options);
        chart.render();
    })();
</script>
@endpush
