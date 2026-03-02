<?php

namespace App\Services\Mes;

use App\Models\Receiving;
use App\Models\Supplier;
use App\Models\Material;

class ReceivingService
{
    public function getFilteredData(array $params): mixed
    {
        $query = Receiving::query()
            ->where('is_active', true)
            ->with(['supplier', 'material']);

        // Search
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('lot_no', 'like', "%{$search}%")
                    ->orWhere('vehicle_number', 'like', "%{$search}%")
                    ->orWhereHas('supplier', fn($s) => $s->where('supplier_name', 'like', "%{$search}%"))
                    ->orWhereHas('material', fn($m) => $m->where('material_name', 'like', "%{$search}%"));
            });
        }

        // Filters
        $filters = $params['filters'] ?? [];

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['supplier_id'])) {
            $query->where('supplier_id', $filters['supplier_id']);
        }

        if (!empty($filters['receipt_date'])) {
            if (!empty($filters['receipt_date']['from'])) {
                $query->whereDate('receipt_date', '>=', $filters['receipt_date']['from']);
            }
            if (!empty($filters['receipt_date']['to'])) {
                $query->whereDate('receipt_date', '<=', $filters['receipt_date']['to']);
            }
        }

        $query->orderBy('id', 'desc');

        if ($params['paginate'] ?? true) {
            return $query->paginate($params['per_page'] ?? 25)->withQueryString();
        }

        return $query->get();
    }

    public function find(int $id, array $with = []): ?Receiving
    {
        return Receiving::with($with)->where('is_active', true)->find($id);
    }

    public function createReceiving(array $data): Receiving
    {
        $data['status'] = 'draft';
        $data['is_active'] = true;
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        return Receiving::create($data);
    }

    public function updateReceiving(int $id, array $data): ?Receiving
    {
        $receiving = Receiving::find($id);

        if (!$receiving)
            return null;

        $data['updated_by'] = auth()->id();
        $receiving->update($data);

        return $receiving->fresh();
    }

    public function submit(int $id): void
    {
        Receiving::where('id', $id)->update([
            'status' => 'submitted',
            'updated_by' => auth()->id(),
            'updated_at' => now(),
        ]);
    }

    public function deactivate(int $id): void
    {
        Receiving::where('id', $id)->update([
            'is_active' => false,
            'updated_by' => auth()->id(),
            'updated_at' => now(),
        ]);
    }

    public function getSuppliersForFilter(): \Illuminate\Database\Eloquent\Collection
    {
        return Supplier::where('is_active', true)
            ->orderBy('supplier_name')
            ->get(['id', 'supplier_name']);
    }

    public function getMaterialsForFilter(): \Illuminate\Database\Eloquent\Collection
    {
        return Material::where('is_active', true)
            ->orderBy('material_name')
            ->get(['id', 'material_name']);
    }

    public function getFilterConfig(): array
    {
        return [];
    }
    public function getSearchConfig(): array
    {
        return [];
    }
}