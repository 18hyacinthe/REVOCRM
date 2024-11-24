<?php

namespace Workdo\Commission\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Workdo\Commission\Entities\CommissionReceipt;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class CommissionReceiptDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $rowColumn = ['commission_str', 'agent', 'commissionplan_id', 'status'];
        $dataTable = (new EloquentDataTable($query))
        ->addIndexColumn()
        ->editColumn('commission_str',function(CommissionReceipt $commissionReceipt){
            return $commissionReceipt->commissionModule ? $commissionReceipt->commissionModule->submodule ?? '-' : '-';
        })
        ->filterColumn('commission_str', function ($query, $keyword) {
            $query->whereHas('commissionModule', function ($q) use ($keyword) {
                $q->where('submodule', 'like', "%$keyword%");
            });
        })
        ->editColumn('agent',function(CommissionReceipt $commissionReceipt){
            return $commissionReceipt->agentUser ? $commissionReceipt->agentUser->name ?? '-' : '-';
        })
        ->filterColumn('agent', function ($query, $keyword) {
            $query->whereHas('agentUser', function ($q) use ($keyword) {
                $q->where('name', 'like', "%$keyword%");
            });
        })
        ->editColumn('commissionplan_id',function(CommissionReceipt $commissionReceipt){
            return $commissionReceipt->CommissionPlan ? $commissionReceipt->CommissionPlan->commission_type ?? '-' : '-';
        })
        ->filterColumn('commissionplan_id', function ($query, $keyword) {
            $query->whereHas('CommissionPlan', function ($q) use ($keyword) {
                $q->where('commission_type', 'like', "%$keyword%");
            });
        })
        ->editColumn('status',function(CommissionReceipt $commissionReceipt){
            $html = '';
            if(isset($commissionReceipt->status)){
                $html = '<span class="badge bg-danger p-2 px-3 rounded"
                    style="width: 91px;">
                    '. __(CommissionReceipt::$status[$commissionReceipt->status]) .'</span>';
            }else{
                $html = '<span class="badge bg-danger p-2 px-3 rounded"
                        style="width: 91px;">
                        '. __('Unpaid') .'</span>';
            }
            return $html;
        })
        ->filterColumn('status', function ($query, $keyword) {
            if (stripos('Unpaid', $keyword) !== false) {
                $query->where('status', 0);
            }
            elseif (stripos('Paid', $keyword) !== false) {
                $query->orWhere('status', 1);
            }
        });

        if (\Laratrust::hasPermission('commission receipt delete'))
        {
            $dataTable->addColumn('action',function($commissionReceipt){
                return view('commission::commissionReceipt.action',compact('commissionReceipt'));
            });
            $rowColumn[] = 'action';
        }
        return $dataTable->rawColumns($rowColumn);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(CommissionReceipt $model): QueryBuilder
    {
        $model = $model->where('created_by', '=', creatorId())->where('workspace', '=', getActiveWorkSpace());
       return $model;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $dataTable = $this->builder()
            ->setTableId('commission-receipt-table')
            ->columns($this->getColumns())
            // ->minifiedAjax()
            ->orderBy(0)
            ->language([
                "paginate" => [
                    "next" => '<i class="ti ti-chevron-right"></i>',
                    "previous" => '<i class="ti ti-chevron-left"></i>'
                ],
                'lengthMenu' => __("_MENU_") . __('Entries Per Page'),
                "searchPlaceholder" => __('Search...'),
                "search" => "",
                "info" => __('Showing _START_ to _END_ of _TOTAL_ entries')
            ])
            ->initComplete('function() {
                var table = this;
                var searchInput = $(\'#\'+table.api().table().container().id+\' label input[type="search"]\');
                searchInput.removeClass(\'form-control form-control-sm\');
                searchInput.addClass(\'dataTable-input\');
                var select = $(table.api().table().container()).find(".dataTables_length select").removeClass(\'custom-select custom-select-sm form-control form-control-sm\').addClass(\'dataTable-selector\');
            }');

        $exportButtonConfig = [
            'extend' => 'collection',
            'className' => 'btn btn-light-secondary me-1 dropdown-toggle',
            'text' => '<i class="ti ti-download"></i> ' . __('Export'),
            'buttons' => [
                [
                    'extend' => 'print',
                    'text' => '<i class="fas fa-print"></i> ' . __('Print'),
                    'className' => 'btn btn-light text-primary dropdown-item',
                    'exportOptions' => ['columns' => [0, 1, 3]],
                ],
                [
                    'extend' => 'csv',
                    'text' => '<i class="fas fa-file-csv"></i> ' . __('CSV'),
                    'className' => 'btn btn-light text-primary dropdown-item',
                    'exportOptions' => ['columns' => [0, 1, 3]],
                ],
                [
                    'extend' => 'excel',
                    'text' => '<i class="fas fa-file-excel"></i> ' . __('Excel'),
                    'className' => 'btn btn-light text-primary dropdown-item',
                    'exportOptions' => ['columns' => [0, 1, 3]],
                ],
            ],
        ];

        $buttonsConfig = array_merge([
            $exportButtonConfig,
            [
                'extend' => 'reset',
                'className' => 'btn btn-light-danger me-1',
            ],
            [
                'extend' => 'reload',
                'className' => 'btn btn-light-warning',
            ],
        ]);

        $dataTable->parameters([
            "dom" =>  "
        <'dataTable-top'<'dataTable-dropdown page-dropdown'l><'dataTable-botton table-btn dataTable-search tb-search  d-flex justify-content-end gap-2'Bf>>
        <'dataTable-container'<'col-sm-12'tr>>
        <'dataTable-bottom row'<'col-5'i><'col-7'p>>",
            'buttons' => $buttonsConfig,
            "drawCallback" => 'function( settings ) {
                var tooltipTriggerList = [].slice.call(
                    document.querySelectorAll("[data-bs-toggle=tooltip]")
                  );
                  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                  });
                  var popoverTriggerList = [].slice.call(
                    document.querySelectorAll("[data-bs-toggle=popover]")
                  );
                  var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                    return new bootstrap.Popover(popoverTriggerEl);
                  });
                  var toastElList = [].slice.call(document.querySelectorAll(".toast"));
                  var toastList = toastElList.map(function (toastEl) {
                    return new bootstrap.Toast(toastEl);
                  });
            }'
        ]);

        $dataTable->language([
            'buttons' => [
                'create' => __('Create'),
                'export' => __('Export'),
                'print' => __('Print'),
                'reset' => __('Reset'),
                'reload' => __('Reload'),
                'excel' => __('Excel'),
                'csv' => __('CSV'),
            ]
        ]);

        return $dataTable;
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        $column = [
            Column::make('id')->searchable(false)->visible(false)->exportable(false)->printable(false),
            Column::make('No')->title(__('No'))->data('DT_RowIndex')->name('DT_RowIndex')->searchable(false)->orderable(false),
            Column::make('commission_str')->title(__('Commission Structure')),
            Column::make('agent')->title(__('Agent')),
            Column::make('commissionplan_id')->title(__('Commission type')),
            Column::make('amount')->title(__('Amount')),
            Column::make('status')->title(__('Status')),
        ];

        if (\Laratrust::hasPermission('commission receipt delete'))
        {
            $action = [
                Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
            ];

            $column = array_merge($column,$action);
        }

        return $column;
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}
