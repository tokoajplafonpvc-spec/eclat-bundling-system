<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Recommendation;
use App\Models\AssociationRule;
use App\Models\AlgorithmResult;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $thisYear = Carbon::now()->startOfYear();

        // Statistik Penjualan
        $salesStats = [
            'today' => Transaction::where('status', 'completed')
                ->whereDate('transaction_date', $today)
                ->sum('final_amount'),
            'month' => Transaction::where('status', 'completed')
                ->where('transaction_date', '>=', $thisMonth)
                ->sum('final_amount'),
            'year' => Transaction::where('status', 'completed')
                ->where('transaction_date', '>=', $thisYear)
                ->sum('final_amount'),
        ];

        // Statistik Produk
        $productStats = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'low_stock' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
        ];

        // Statistik Transaksi
        $transactionStats = [
            'today' => Transaction::whereDate('transaction_date', $today)->count(),
            'month' => Transaction::where('transaction_date', '>=', $thisMonth)->count(),
        ];

        // Statistik Bundling
        $bundlingStats = [
            'total_bundles' => Recommendation::count(),
            'active_bundles' => Recommendation::where('is_active', true)->count(),
            'high_confidence' => Recommendation::where('confidence_score', '>=', 0.7)->count(),
        ];

        // Statistik Algoritma
        $algorithmStats = [
            'total_runs' => AlgorithmResult::count(),
            'successful_runs' => AlgorithmResult::where('status', 'success')->count(),
            'last_run' => AlgorithmResult::latest('completed_at')->first(),
        ];

        // Top Products
        $topProducts = Product::withCount('transactionDetails')
            ->orderBy('transaction_details_count', 'desc')
            ->take(10)
            ->get();

        // Recent Transactions
        $recentTransactions = Transaction::with('details')
            ->latest('transaction_date')
            ->take(5)
            ->get();

        // Top Recommendations
        $topRecommendations = Recommendation::with('product')
            ->orderBy('usage_count', 'desc')
            ->take(5)
            ->get();

        // Chart Data - Monthly Sales
        $monthlySales = $this->getMonthlySalesData();

        // Chart Data - Top Categories
        $topCategories = $this->getTopCategoriesData();

        return view('dashboard', compact(
            'salesStats',
            'productStats',
            'transactionStats',
            'bundlingStats',
            'algorithmStats',
            'topProducts',
            'recentTransactions',
            'topRecommendations',
            'monthlySales',
            'topCategories'
        ));
    }

    protected function getMonthlySalesData()
    {
        $months = [];
        $sales = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $total = Transaction::where('status', 'completed')
                ->whereYear('transaction_date', $date->year)
                ->whereMonth('transaction_date', $date->month)
                ->sum('final_amount');
            
            $sales[] = intval($total);
        }

        return [
            'labels' => $months,
            'data' => $sales,
        ];
    }

    protected function getTopCategoriesData()
    {
        $categories = \App\Models\Category::with(['products' => function ($query) {
            $query->withCount('transactionDetails');
        }])->get();

        $labels = [];
        $data = [];
        $colors = [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
            '#FF9F40', '#FF6384', '#C9CBCF', '#4BC0C0', '#FF6384'
        ];

        foreach ($categories as $idx => $category) {
            $labels[] = $category->name;
            $count = $category->products->sum('transaction_details_count');
            $data[] = [
                'value' => $count,
                'color' => $colors[$idx % count($colors)],
            ];
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}
