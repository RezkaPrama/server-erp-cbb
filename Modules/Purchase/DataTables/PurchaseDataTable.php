<?php

namespace Modules\Purchase\DataTables;

use Modules\Purchase\Entities\Purchase;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\DataTables;

class PurchaseDataTable extends DataTables
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($data) {
                return view('purchase::partials.actions', compact('data'));
            })
            ->editColumn('date', function ($data) {
                return TanggalID($data->date);
            })
            ->editColumn('status', function ($data) {
                return view('purchase::partials.status', compact('data'));
            })
            ->editColumn('payment_status', function ($data) {
                return view('purchase::partials.payment-status', compact('data'));
            })
            ->editColumn('total_amount', function ($data) {
                return moneyFormat($data->total_amount);
            })
            ->editColumn('paid_amount', function ($data) {
                return moneyFormat($data->paid_amount);
            })
            ->editColumn('due_amount', function ($data) {
                return moneyFormat($data->due_amount);
            })
            ->rawColumns(['action', 'status', 'payment_status']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function getQuery()
    {
        $model = new Purchase();
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('kt_datatable_example_1')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(1, 'desc')
            ->buttons(
                Button::make('copyHtml5')
                    ->text('Copy')
                    ->className('btn btn-light-primary'),
                Button::make('excelHtml5')
                    ->text('Excel')
                    ->className('btn btn-light-primary'),
                Button::make('csvHtml5')
                    ->text('CSV')
                    ->className('btn btn-light-primary'),
                Button::make('pdfHtml5')
                    ->text('PDF')
                    ->className('btn btn-light-primary')
            )
            ->parameters([
                'scrollX' => true,
                'drawCallback' => 'function() { KTMenu.createInstances(); }',
                'language' => [
                    'search' => '',
                    'searchPlaceholder' => "Search..."
                ],
                'initComplete' => "function() {
                    this.api().columns().every(function() {
                        var column = this;
                        var input = document.createElement(\"input\");
                        input.className = \"form-control form-control-solid\";
                        $(input).appendTo($(column.footer()).empty())
                        .on('change', function() {
                            column.search($(this).val(), false, false, true).draw();
                        });
                    });
                }",
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    protected function getColumns(): array
    {
        return [
            Column::make('date')->title('Date'),
            Column::make('reference')->title('Reference'),
            Column::make('supplier_name')->title('Supplier'),
            Column::make('status')->title('Status'),
            Column::make('payment_status')->title('Payment Status'),
            Column::make('total_amount')->title('Total Amount'),
            Column::make('paid_amount')->title('Paid Amount'),
            Column::make('due_amount')->title('Due Amount'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Purchase_' . date('YmdHis');
    }

    /**
     * Get query source of dataTable.
     */
    public function query($model)
    {
        return Purchase::query();
    }
}