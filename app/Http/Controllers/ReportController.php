<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $failed = false;

        try {
            $sales = $this->sales($filters);
            $categories = Category::orderBy('name')->get();
            $products = Product::with('category')
                ->when($filters['category'], fn ($q, $id) => $q->where('category_id', $id))
                ->orderBy('stock_qty')->get();
        } catch (QueryException $e) {
            report($e); // details go to storage/logs/laravel.log
            $failed = true;
            $sales = $categories = $products = collect();
        }

        $orders = $sales->unique('order_id');
        // With a category filter, count only that category's lines (before VAT)
        $sum = fn ($rows) => (float) ($filters['category'] ? $rows->sum('line_total') : $rows->unique('order_id')->sum('total'));

        // One entry per day, including days with no sales
        $byDay = $sales->groupBy(fn ($r) => substr($r->created_at, 0, 10));
        $daily = [];
        for ($day = $filters['from']->copy(); $day->lte($filters['to']); $day->addDay()) {
            $daily[$day->format('Y-m-d')] = $sum($byDay->get($day->format('Y-m-d'), collect()));
        }

        $top = $sales->groupBy('product_id')->map(fn ($rows) => [
            'name'   => $rows->first()->product_name,
            'units'  => $rows->sum('qty'),
            'amount' => $rows->sum('line_total'),
        ])->sortByDesc('units')->take(5);

        return view('reports.index', [
            'filters'    => $filters,
            'failed'     => $failed,
            'categories' => $categories,
            'revenue'    => $sum($sales),
            'orderCount' => $orders->count(),
            'units'      => $sales->sum('qty'),
            'daily'      => $daily,
            'top'        => $top,
            'watchlist'  => $products->filter(fn ($p) => $p->stock_qty <= $p->min_stock),
            // Retail value: selling price x stock (there is no cost price column)
            'valuation'  => $products->groupBy(fn ($p) => $p->category?->name ?? 'Uncategorised')->map(fn ($rows) => [
                'units' => $rows->sum('stock_qty'),
                'value' => $rows->sum(fn ($p) => $p->stock_qty * $p->unit_price),
            ]),
        ]);
    }

    public function export(Request $request)
    {
        $sales = $this->sales($this->filters($request));

        return response()->streamDownload(function () use ($sales) {
            $out = fopen('php://output', 'w');
            // Stop spreadsheet programs from treating text as a formula
            $safe = fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v;

            fputcsv($out, ['Order', 'Date', 'Product', 'Qty', 'Amount before VAT'], ',', '"', '');
            foreach ($sales as $r) {
                fputcsv($out, [$r->order_number, $r->created_at, $safe($r->product_name), $r->qty, $r->line_total], ',', '"', '');
            }
            fclose($out);
        }, 'sales-report.csv', ['Content-Type' => 'text/csv']);
    }

    private function filters(Request $request): array
    {
        $data = $request->validate([
            'preset'   => 'nullable|in:today,7,30,custom',
            'from'     => 'nullable|date',
            'to'       => 'nullable|date',
            'category' => 'nullable|integer',
        ]);

        $preset = $data['preset'] ?? '7';
        $to = today();
        $from = today()->subDays(['today' => 0, '30' => 29][$preset] ?? 6);

        if ($preset === 'custom') {
            $from = Carbon::parse($data['from'] ?? $from)->startOfDay();
            $to = Carbon::parse($data['to'] ?? $to)->startOfDay();
            if ($from->gt($to)) {
                [$from, $to] = [$to, $from];
            }
            if ($from->lt($to->copy()->subDays(365))) {
                $from = $to->copy()->subDays(365); // keep the chart readable
            }
        }

        return ['preset' => $preset, 'from' => $from, 'to' => $to, 'category' => $data['category'] ?? null];
    }

    // One row per sold line
    private function sales(array $f)
    {
        return DB::table('order_items as i')
            ->join('orders as o', 'o.id', '=', 'i.order_id')
            ->join('products as p', 'p.id', '=', 'i.product_id')
            ->whereBetween('o.created_at', [$f['from'], $f['to']->copy()->endOfDay()])
            ->when($f['category'], fn ($q, $id) => $q->where('p.category_id', $id))
            ->orderBy('o.created_at')
            ->get(['o.id as order_id', 'o.order_number', 'o.total', 'o.created_at',
                   'i.product_id', 'i.product_name', 'i.qty', 'i.line_total']);
    }
}
