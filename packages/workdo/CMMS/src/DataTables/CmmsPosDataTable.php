<?php

namespace Workdo\CMMS\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Workdo\CMMS\Entities\CmmsPos;
use Workdo\CMMS\Entities\Location;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CmmsPosDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $rowColumn = ['user_id','supplier_id','location_id'];

        $dataTable = (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('user_id', function (CmmsPos $pos) {
                return !empty($pos->userName) ? $pos->userName->name : '';
            })
            ->filterColumn('user_id', function ($query, $keyword) {
                $query->whereHas('userName', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%$keyword%");
                });
            })
            ->editColumn('supplier_id', function (CmmsPos $pos) {
                return !empty($pos->supplierName) ? $pos->supplierName->name : '';
            })
            ->filterColumn('supplier_id', function ($query, $keyword) {
                $query->whereHas('supplierName', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%$keyword%");
                });
            })
            ->editColumn('location_id', function (CmmsPos $pos) {
                return !empty($pos->getLocation) ? $pos->getLocation->name : '';
            })
            ->filterColumn('location_id', function ($query, $keyword) {
                $query->whereHas('getLocation', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%$keyword%");
                });
            });

        if (\Laratrust::hasPermission('POs purchase order edit') || Laratrust::hasPermission('POs purchase order delete')) {
            $dataTable->addColumn('action', function (CmmsPos $pos) {
                return view('cmms::pos.action', compact('pos'));
            });
            $rowColumn[] = 'action';
        }
        return $dataTable->rawColumns($rowColumn);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(CmmsPos $model): QueryBuilder
    {
        $currentLocation = Location::userCurrentLocation();

        if (\Auth::user()->type == 'company') {
            $pos = $model->where(['company_id' => creatorId(), 'workspace' => getActiveWorkSpace(), 'location_id' => $currentLocation]);
        } else {
            $pos = $model->where(['company_id' => creatorId(), 'workspace' => getActiveWorkSpace(), 'location_id' => $currentLocation, 'user_id' => \Auth::user()->id]);
        }

        return $pos;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $dataTable = $this->builder()
            ->setTableId('cmms-pos-table')
            ->columns($this->getColumns())
            // ->minifiedAjax()
            ->orderBy(0)
            ->language([
                "paginate" => [
                    "next" => '<i class="ti ti-chevron-right"></i>',
                    "previous" => '<i class="ti ti-chevron-left"></i>',
                ],
                'lengthMenu' => __("_MENU_") . __('Entries Per Page'),
                "searchPlaceholder" => __('Search...'),
                "search" => "",
                "info" => __('Showing _START_ to _END_ of _TOTAL_ entries'),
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
            "dom" => "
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
            }',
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
            ],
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
            Column::make('supplier_id')->title(__('Supplier Name')),
            Column::make('user_id')->title(__('User Name')),
            Column::make('location_id')->title(__('Location')),
            Column::make('pos_date')->title(__('Purchase Order Date')),
            Column::make('delivery_date')->title(__('Expected Delivery Date')),
        ];

        if (\Laratrust::hasPermission('POs purchase order edit') ||
            \Laratrust::hasPermission('POs purchase order delete')) {
            $action = [
                Column::computed('action')
                    ->title(__('Action'))
                    ->exportable(false)
                    ->printable(false)
                    ->width(60)
                    ->addClass('text-center'),
            ];

            $column = array_merge($column, $action);
        }

        return $column;
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Cmms_Pos_' . date('YmdHis');
    }
}
