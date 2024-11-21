<?php

namespace Workdo\VideoHub\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Workdo\VideoHub\Entities\VideoHubVideo;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class VideoHubDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $rowColumn = ['title', 'module', 'description'];
        $dataTable = (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('title', function (VideoHubVideo $video) {
                $html = '';
                if (\Laratrust::hasPermission('video view')) {
                    $html.= '<h5 class="mb-2">
                    <a href="'. route('videos.show', $video->id) .'">'. wordwrap($video->title ?? '',50,"<br>\n") .'</a>
                    </h5>';
                } else {
                    $html.= '<h5 class="mb-2">
                    <a href="#">'. wordwrap($video->title ?? '',50,"<br>\n") .'</a>
                    </h5>';
                }
                return $html;
            })
            ->editColumn('module', function (VideoHubVideo $video) {
                return $video->module_name ?? '-';
            })
            ->editColumn('description', function (VideoHubVideo $video) {
                return wordwrap($video->description ?? '',100,"<br>\n");
            });
            if (\Laratrust::hasPermission('video view') || 
                \Laratrust::hasPermission('video edit') || 
                \Laratrust::hasPermission('video delete')) {
                    $dataTable->addColumn('action', function (VideoHubVideo $video) {
                        return view('video-hub::videos.videos_action', compact('video'));
                    });
                    $rowColumn[] = 'action';
            }
            return $dataTable->rawColumns($rowColumn);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(VideoHubVideo $model,Request $request): QueryBuilder
    {
        $creatorId = creatorId();
        $getActiveWorkSpace = getActiveWorkSpace();
        $filter_module      = $request->filter;
        if ($request->filter == 'Items') {
            $filter_module = 'Product Service';
        } elseif ($request->filter == 'Insurance') {
            $filter_module = 'Insurance Management';
        } elseif ($request->filter == 'Property Manage') {
            $filter_module = 'Property Management';
        } elseif ($request->filter == 'Rental') {
            $filter_module = 'Rental Management';
        } elseif ($request->filter == 'Business Mapping') {
            $filter_module = 'Business Process Mapping';
        }

        $videos = $model->select('video_hub_videos.*','add_ons.name as module_name')
                    ->join('add_ons', 'video_hub_videos.module', '=', 'add_ons.name')
                    ->groupBy('video_hub_videos.id','video_hub_videos.module', 'add_ons.name')
                    ->where('video_hub_videos.created_by', $creatorId)
                    ->where('video_hub_videos.workspace', $getActiveWorkSpace);

        if (!empty($filter_module)) {
            $videos = $model->select('video_hub_videos.*','add_ons.name as module_name')
                        ->join('add_ons', 'video_hub_videos.module', '=', 'add_ons.name')
                        ->groupBy('video_hub_videos.id','video_hub_videos.module', 'add_ons.name')
                        ->where('video_hub_videos.created_by', $creatorId)
                        ->where('video_hub_videos.workspace', $getActiveWorkSpace)
                        ->where('video_hub_videos.module', '=', $filter_module);
        }
        if (!empty($request->sub_module)) {
            $videos = $model->select('video_hub_videos.*','add_ons.name as module_name')
                        ->join('add_ons', 'video_hub_videos.module', '=', 'add_ons.name')
                        ->groupBy('video_hub_videos.id','video_hub_videos.module', 'add_ons.name')
                        ->where('video_hub_videos.created_by', $creatorId)
                        ->where('video_hub_videos.workspace', $getActiveWorkSpace)
                        ->where('video_hub_videos.module', '=', $filter_module)
                        ->where('video_hub_videos.sub_module_id', '=', $request->sub_module);
        }
        if (!empty($request->item)) {
            if ($filter_module == 'Project' || $filter_module == 'Property Management' || $filter_module == 'Sales Agent'||$filter_module == 'Legal Case Management'||$filter_module == 'Movie Show Booking System') {
                $videos = $model->select('video_hub_videos.*','add_ons.name as module_name')
                            ->join('add_ons', 'video_hub_videos.module', '=', 'add_ons.name')
                            ->groupBy('video_hub_videos.id','video_hub_videos.module', 'add_ons.name')
                            ->where('video_hub_videos.created_by', $creatorId)
                            ->where('video_hub_videos.workspace', $getActiveWorkSpace)
                            ->where('video_hub_videos.module', '=', $filter_module)
                            ->where('video_hub_videos.item_id', '=', $request->item);
            } else {
                $videos = $model->select('video_hub_videos.*','add_ons.name as module_name')
                            ->join('add_ons', 'video_hub_videos.module', '=', 'add_ons.name')
                            ->groupBy('video_hub_videos.id','video_hub_videos.module', 'add_ons.name')
                            ->where('video_hub_videos.created_by', $creatorId)
                            ->where('video_hub_videos.workspace', $getActiveWorkSpace)
                            ->where('video_hub_videos.module', '=', $filter_module)
                            ->where('video_hub_videos.sub_module_id', '=', $request->sub_module)
                            ->where('video_hub_videos.item_id', '=', $request->item);
            }
        }
        return $videos;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $dataTable = $this->builder()
            ->setTableId('video-hub-table')
            ->columns($this->getColumns())
            ->ajax([
                'data' => 'function(d) {
                    var filter = $("select[name=filter]").val();
                    d.filter = filter

                    var sub_module = $("select[name=sub_module]").val();
                    d.sub_module = sub_module

                    var item = $("select[name=item]").val();
                    d.item = item
                }',
            ])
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
                $("body").on("click", "#applyfilter", function() {

                    if (!$("select[name=filter]").val()) {
                        toastrs("Error!", "Please select Atleast One Filter ", "error");
                        return;
                    }

                    $("#video-hub-table").DataTable().draw();
                });

                $("body").on("click", "#clearfilter", function() {
                    $("select[name=filter]").val("")
                    $("select[name=sub_module]").val("")
                    $("select[name=item]").val("")
                    $("#getsubfields").empty();
                    $(".sub_modules").empty();
                    $("#relatedsubfields").empty();
                    $("#video-hub-table").DataTable().draw();
                });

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
        $columns = [
            Column::make('id')->searchable(false)->visible(false)->exportable(false)->printable(false),
            Column::make('title')->title(__('Title')),
            Column::make('module')->title(__('Module'))->name('add_ons.name'),
            Column::make('description')->title(__('Description')),
        ];
        
        if (\Laratrust::hasPermission('video view') || 
            \Laratrust::hasPermission('video edit') || 
            \Laratrust::hasPermission('video delete')) {
            $columns[] = Column::computed('action')
                        ->title(__('Action'))
                        ->searchable(false)
                        ->orderable(false)
                        ->exportable(false)
                        ->printable(false)
                        ->width(60)
                        ->addClass('text-center')
                        ->searchable(false);
        }

        return $columns;
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Videos_' . date('YmdHis');
    }
}
