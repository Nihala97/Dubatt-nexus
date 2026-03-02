<?php

namespace App\Http\Controllers\Admin\Mes;

use App\Http\Controllers\Admin\AdminBaseController;
use App\Services\Mes\ReceivingService;
use Illuminate\Http\Request;

class ReceivingController extends AdminBaseController
{
    public function __construct(
        protected ReceivingService $service
    ) {
        parent::__construct();
    }

    public function index(Request $request)
    {
        $filters = [
            'status'      => $request->get('status'),
            'supplier_id' => $request->get('supplier_id'),
        ];

        $dateFrom = $request->get('date_from');
        $dateTo   = $request->get('date_to');
        if ($dateFrom || $dateTo) {
            $filters['receipt_date'] = [
                'from' => $dateFrom,
                'to'   => $dateTo,
            ];
        }

        $filters = array_filter($filters, fn($v) => !is_null($v) && $v !== '');

        $params = [
            'search'   => $request->get('search'),
            'filters'  => $filters,
            'paginate' => true,
            'per_page' => 25,
        ];

        $listItems = $this->service->getFilteredData($params);

        return view('admin.mes.receiving.index', [
            'page_title'   => 'Receiving',
            'list_items'   => $listItems,
            'filterConfig' => $this->service->getFilterConfig(),
            'searchConfig' => $this->service->getSearchConfig(),
            'suppliers'    => $this->service->getSuppliersForFilter(),
            'filters_raw'  => $filters,
        ]);
    }

    public function create()
    {
        return view('admin.mes.receiving.form', [
            'page_title' => 'Add Receiving',
            'mode'       => 'create',
            'suppliers'  => $this->service->getSuppliersForFilter(),
            'materials'  => $this->service->getMaterialsForFilter(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'receipt_date'   => ['required', 'date'],
            'supplier_id'    => ['required', 'integer'],
            'material_id'    => ['required', 'integer'],
            'invoice_qty'    => ['required', 'numeric'],
            'received_qty'   => ['required', 'numeric'],
            'unit'           => ['required', 'string'],
            'vehicle_number' => ['required', 'string'],
            'lot_no'         => ['required', 'string', 'unique:receiving,lot_no'],
            'remarks'        => ['nullable', 'string'],
        ]);

        $receiving = $this->service->createReceiving($data);

        return redirect()
            ->route('admin.mes.receiving.edit', $receiving->id)
            ->with('success', 'Receiving saved as draft.');
    }

    public function edit(int $id)
    {
        $receiving = $this->service->find($id, ['supplier', 'material']);

        if (!$receiving) {
            abort(404);
        }

        return view('admin.mes.receiving.form', [
            'page_title' => 'Edit Receiving',
            'mode'       => 'edit',
            'item'       => $receiving,
            'suppliers'  => $this->service->getSuppliersForFilter(),
            'materials'  => $this->service->getMaterialsForFilter(),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'receipt_date'   => ['required', 'date'],
            'supplier_id'    => ['required', 'integer'],
            'material_id'    => ['required', 'integer'],
            'invoice_qty'    => ['required', 'numeric'],
            'received_qty'   => ['required', 'numeric'],
            'unit'           => ['required', 'string'],
            'vehicle_number' => ['required', 'string'],
            'lot_no'         => ['required', 'string', 'unique:receiving,lot_no,' . $id],
            'remarks'        => ['nullable', 'string'],
        ]);

        $this->service->updateReceiving($id, $data);

        return redirect()
            ->route('admin.mes.receiving.edit', $id)
            ->with('success', 'Receiving updated.');
    }

    public function autosave(Request $request, int $id)
    {
        try {
            $data = $request->only([
                'receipt_date', 'supplier_id', 'material_id',
                'invoice_qty', 'received_qty', 'unit',
                'vehicle_number', 'lot_no', 'remarks',
            ]);

            $receiving = $this->service->updateReceiving(
                $id,
                array_filter($data, fn($v) => $v !== null)
            );

            return response()->json([
                'status'  => 'success',
                'message' => 'Autosaved.',
                'id'      => $receiving?->id,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function submit(int $id)
    {
        $this->service->submit($id);

        return redirect()
            ->route('admin.mes.receiving.index')
            ->with('success', 'Receiving submitted and locked.');
    }

    /**
     * Soft delete — sets is_active = false only.
     * Data is never removed from the database.
     */
    public function destroy(int $id)
    {
        $receiving = $this->service->find($id);

        if (!$receiving) {
            abort(404);
        }

        if ($receiving->status === 'submitted') {
            return redirect()
                ->route('admin.mes.receiving.index')
                ->with('error', 'Submitted records cannot be deleted.');
        }

        $this->service->deactivate($id);

        return redirect()
            ->route('admin.mes.receiving.index')
            ->with('success', 'Receiving record removed successfully.');
    }

    public function export(Request $request)
    {
        $params = $this->buildParams($request, paginate: false);
        $rows   = $this->service->getFilteredData($params);

        $filename = 'receiving_export_' . now()->format('Ymd_His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'Lot No', 'Supplier', 'Material', 'Invoice Qty', 'Received Qty', 'Unit', 'Vehicle No', 'Status']);
            foreach ($rows as $item) {
                fputcsv($handle, [
                    optional($item->receipt_date)->format('Y-m-d'),
                    $item->lot_no,
                    $item->supplier->supplier_name ?? '',
                    $item->material->material_name ?? '',
                    $item->invoice_qty,
                    $item->received_qty,
                    $item->unit,
                    $item->vehicle_number,
                    $item->status,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function print(Request $request)
    {
        $params = $this->buildParams($request, paginate: false);
        $rows   = $this->service->getFilteredData($params);

        return view('admin.mes.receiving.print', [
            'items'   => $rows,
            'filters' => $request->all(),
        ]);
    }

    // ── Private helper ──────────────────────────────────────────
    private function buildParams(Request $request, bool $paginate = true): array
    {
        $filters = [
            'status'      => $request->get('status'),
            'supplier_id' => $request->get('supplier_id'),
        ];

        $dateFrom = $request->get('date_from');
        $dateTo   = $request->get('date_to');
        if ($dateFrom || $dateTo) {
            $filters['receipt_date'] = ['from' => $dateFrom, 'to' => $dateTo];
        }

        return [
            'search'   => $request->get('search'),
            'filters'  => array_filter($filters, fn($v) => !is_null($v) && $v !== ''),
            'paginate' => $paginate,
            'per_page' => 25,
        ];
    }
}