<?php

namespace Workdo\CMMS\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Workdo\CMMS\Entities\Location;
use Workdo\CMMS\Entities\Workorder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CompleteWorkOrderTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $rowColumn = ['priority','location_id'];

        $dataTable = (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('priority', function (Workorder $workorder) {
                $prioritys = Workorder::priority();
                $html = '';
                foreach ($prioritys as $priority) {
                    if ($priority['priority'] == $workorder->priority) {
                        $html .= '<span class="badge bg-' . $priority['color'] . ' p-2 px-3 rounded">' . $workorder->priority . '</span>';
                    }
                }
                return $html;
            })
            ->editColumn('work_status', function (Workorder $workorder) {
                return !empty($workorder->work_status) ? $workorder->work_status : '-';
            })
            ->editColumn('location_id', function (Workorder $workorder) {
                return !empty($workorder->getLocation) ? $workorder->getLocation->name : '';
            })
            ->filterColumn('location_id', function ($query, $keyword) {
                $query->whereHas('getLocation', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%$keyword%");
                });
            });
        if (\Laratrust::hasPermission('workorder edit') || \Laratrust::hasPermission('workorder show') || Laratrust::hasPermission('workorder delete')) {
            $dataTable->addColumn('action', function (WorkOrder $workorder) {
                return view('cmms::workorder.action', compact('workorder'));
            });
        }
        return $dataTable->rawColumns(['action' , 'priority' , 'location_id']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Workorder $model, Request $request)
    {
        $currentLocation = Location::userCurrentLocation();
        if (\Auth::user()->type == "company") {
            $workorders = $model->where(['company_id' => creatorId(), 'workspace' => getActiveWorkSpace(), 'location_id' => $currentLocation, 'status' => 2])->with('getLocation');

        } else {
            $workorders = $model->whereRaw("FIND_IN_SET(" . \Auth::user()->id . ",sand_to)")->where('location_id', $currentLocation)->where('status', 2)->with('getLocation');
        }

        return $workorders;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $dataTable = $this->builder()
            ->setTableId('work-order-table')
            ->columns($this->getColumns())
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
        return [
            Column::make('id')->searchable(false)->visible(false)->exportable(false)->printable(false),
            Column::make('No')->title(__('No'))->data('DT_RowIndex')->name('DT_RowIndex')->searchable(false)->orderable(false),
            Column::make('wo_id')->title(__('Work Order Id')),
            Column::make('wo_name')->title(__('Work Order Name')),
            Column::make('priority')->title(__('Priority')),
            Column::make('instructions')->title(__('Instructions')),
            Column::make('work_status')->title(__('Status')),
            Column::make('location_id')->title(__('Location')),
        ];
        if (\Laratrust::hasPermission('workorder edit') || \Laratrust::hasPermission('workorder show') || Laratrust::hasPermission('workorder delete')){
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
        return 'Workorder_' . date('YmdHis');
    }
}
