<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\RevenueForecastSamira;
use Illuminate\Http\Request;

class InventoryPlanningController extends Controller
{
    public function index()
    {
        $forecasts = RevenueForecastSamira::orderBy('forecast_date')->get();

        $peakForecasts = $forecasts->filter(fn($f) => $this->isPeakSeason($f->forecast_date));
        $offPeakForecasts = $forecasts->filter(fn($f) => $this->isOffPeakSeason($f->forecast_date));

        $items = InventoryItem::orderBy('item_name')->get();

        $byCategoryType = $items->groupBy('category')->map(function ($group) {
            return [
                'total_items' => $group->count(),
                'total_quantity' => $group->sum('quantity'),
                'low_stock_count' => $group->filter(fn($item) => $item->quantity > 0 && $item->quantity <= $item->minimum_stock || $item->status === 'damaged')->count(),
            ];
        });

        $totalPeakRevenue = $peakForecasts->sum('predicted_revenue');
        $totalOffPeakRevenue = $offPeakForecasts->sum('predicted_revenue');

        $inventoryValue = $items->sum(function ($item) {
            return $item->quantity;
        });

        $recommendedStock = $this->calculateRecommendedStock($items, $forecasts);

        return response()->json([
            'peak_season' => [
                'label' => 'January – June',
                'forecast_count' => $peakForecasts->count(),
                'total_revenue' => (float) $totalPeakRevenue,
                'avg_revenue' => $peakForecasts->count() > 0 ? (float) ($totalPeakRevenue / $peakForecasts->count()) : 0,
            ],
            'off_peak_season' => [
                'label' => 'July – December',
                'forecast_count' => $offPeakForecasts->count(),
                'total_revenue' => (float) $totalOffPeakRevenue,
                'avg_revenue' => $offPeakForecasts->count() > 0 ? (float) ($totalOffPeakRevenue / $offPeakForecasts->count()) : 0,
            ],
            'inventory_summary' => [
                'total_items' => $items->count(),
                'total_quantity' => (int) $inventoryValue,
                'by_category_type' => $byCategoryType,
                'low_stock_items' => $items->filter(fn($item) => $item->quantity > 0 && $item->quantity <= $item->minimum_stock || $item->status === 'damaged')->count(),
            ],
            'recommended_stock' => $recommendedStock,
            'budget_guidance' => $this->generateBudgetGuidance($items, $forecasts),
        ]);
    }

    public function planningView()
    {
        $items = InventoryItem::orderBy('category')->orderBy('item_name')->get();
        $forecasts = RevenueForecastSamira::orderBy('forecast_date')->get();

        $lowStockItems = $items->filter(fn($item) => $item->quantity > 0 && $item->quantity <= $item->minimum_stock || $item->status === 'damaged');

        $forecastByMonth = [];
        foreach ($forecasts as $f) {
            $month = (int) $f->forecast_date->format('n');
            $forecastByMonth[$month] = [
                'date' => $f->forecast_date->format('Y-m'),
                'revenue' => (float) $f->predicted_revenue,
                'season' => $f->season,
            ];
        }

        return response()->json([
            'items' => $items,
            'forecasts' => $forecasts,
            'low_stock_items' => $lowStockItems,
            'forecast_by_month' => $forecastByMonth,
            'peak_months' => range(1, 6),
            'off_peak_months' => range(7, 12),
        ]);
    }

    private function isPeakSeason($date): bool
    {
        $month = (int) $date->format('n');

        return $month >= 1 && $month <= 6;
    }

    private function isOffPeakSeason($date): bool
    {
        $month = (int) $date->format('n');

        return $month >= 7 && $month <= 12;
    }

    private function calculateRecommendedStock($items, $forecasts): array
    {
        $recommended = [];
        $peakRevenue = $forecasts->filter(fn($f) => $this->isPeakSeason($f->forecast_date))->sum('predicted_revenue');
        $offPeakRevenue = $forecasts->filter(fn($f) => $this->isOffPeakSeason($f->forecast_date))->sum('predicted_revenue');
        $totalRevenue = $peakRevenue + $offPeakRevenue;

        $seasonMultiplier = $totalRevenue > 0 ? ($peakRevenue / $totalRevenue) : 0.5;

        foreach ($items as $item) {
            $baseMin = max(5, (int) ($item->quantity * 0.3));
            $seasonAdjustment = $item->category === 'Equipment' ? 1.5 : ($item->category === 'Materials' ? 1.2 : 1.0);
            $recommendedMin = (int) ($baseMin * $seasonAdjustment * (1 + $seasonMultiplier));
            $recommendedMin = max(5, min($recommendedMin, $item->quantity * 3));

            $reorderPoint = (int) ($recommendedMin * 1.2);
            $needsReorder = $item->quantity <= $reorderPoint;

            $estimatedMonthlyUsage = max(1, (int) ($recommendedMin / 1.5));

            $recommended[] = [
                'item_id' => $item->id,
                'item_name' => $item->item_name,
                'current_quantity' => $item->quantity,
                'category_type' => $item->category,
                'status' => $item->status,
                'recommended_min' => $item->minimum_stock,
                'reorder_point' => $reorderPoint,
                'needs_reorder' => $needsReorder,
                'estimated_monthly_usage' => $estimatedMonthlyUsage,
            ];
        }

        return $recommended;
    }

    private function generateBudgetGuidance($items, $forecasts): array
    {
        $peakRevenue = $forecasts->filter(fn($f) => $this->isPeakSeason($f->forecast_date))->sum('predicted_revenue');
        $offPeakRevenue = $forecasts->filter(fn($f) => $this->isOffPeakSeason($f->forecast_date))->sum('predicted_revenue');

        $equipmentTotal = $items->where('category', 'Equipment')->sum('quantity');
        $materialsTotal = $items->where('category', 'Materials')->sum('quantity');
        $suppliesTotal = $items->where('category', 'Supplies')->sum('quantity');

        return [
            'peak_budget_allocation' => [
                'equipment' => (int) ($peakRevenue * 0.4),
                'materials' => (int) ($peakRevenue * 0.35),
                'supplies' => (int) ($peakRevenue * 0.25),
            ],
            'off_peak_budget_allocation' => [
                'equipment' => (int) ($offPeakRevenue * 0.3),
                'materials' => (int) ($offPeakRevenue * 0.4),
                'supplies' => (int) ($offPeakRevenue * 0.3),
            ],
            'current_stock_levels' => [
                'equipment' => (int) $equipmentTotal,
                'materials' => (int) $materialsTotal,
                'supplies' => (int) $suppliesTotal,
            ],
            'peak_revenue' => (float) $peakRevenue,
            'off_peak_revenue' => (float) $offPeakRevenue,
        ];
    }

    public function updateMinimumStock(Request $request)
    {
        // , InventoryItem $item
        $request->validate([
            'id' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        // Search the table for the item by ID
        $item = InventoryItem::find($request->id);

        // Check if the item exists
        if (!$item) {
            return response()->json([
                'message' => 'Item not found',
            ], 404);
        }

        // Update and save if found
        $item->minimum_stock = $request->minimum_stock;
        $item->save();

        return response()->json([
            'message' => 'Minimum stock updated successfully',
            'item' => [
                'id' => $item->id,
                'item_name' => $item->item_name,
                'minimum_stock' => $item->minimum_stock,
            ],
        ]);
    }
}
