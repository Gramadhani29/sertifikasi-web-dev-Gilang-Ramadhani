<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalStock = Product::sum('stock');
        $totalValue = Product::sum(\DB::raw('price * stock'));
        
        $recentProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();
        
        // Data untuk grafik - Produk per kategori
        $categories = Category::withCount('products')->get();
        $categoryNames = $categories->pluck('name')->toArray();
        $categoryProductCounts = $categories->pluck('products_count')->toArray();
        
        // Data untuk grafik - Stok per kategori
        $categoryStocks = Category::with('products')->get()->map(function($category) {
            return [
                'name' => $category->name,
                'stock' => $category->products->sum('stock')
            ];
        });
        
        // Data untuk Bar Chart - Stok dan Total Harga per Kategori
        $categoryAnalysis = Category::with('products')->get()->map(function($category) {
            return [
                'name' => $category->name,
                'total_stock' => $category->products->sum('stock'),
                'total_value' => $category->products->sum(function($product) {
                    return $product->price * $product->stock;
                })
            ];
        });
        
        $categoryNamesChart = $categoryAnalysis->pluck('name')->toArray();
        $categoryStockData = $categoryAnalysis->pluck('total_stock')->toArray();
        $categoryValueData = $categoryAnalysis->pluck('total_value')->map(function($value) {
            return round($value / 1000000, 2); // Konversi ke jutaan
        })->toArray();
        
        // Data untuk Category Distribution (Donut Chart) - Real data dari database
        $categoryDistribution = Category::with('products')->get()->map(function($category) {
            return [
                'name' => $category->name,
                'count' => $category->products->count(),
                'percentage' => 0 
            ];
        });
        
        $totalProductsForChart = $categoryDistribution->sum('count');
        
        $categoryDistribution = $categoryDistribution->map(function($item) use ($totalProductsForChart) {
            $item['percentage'] = $totalProductsForChart > 0 
                ? round(($item['count'] / $totalProductsForChart) * 100, 1) 
                : 0;
            return $item;
        });
        
        return view('admin.dashboard', compact(
            'totalProducts', 
            'totalCategories', 
            'totalStock', 
            'totalValue',
            'recentProducts',
            'categoryNames',
            'categoryProductCounts',
            'categoryStocks',
            'categoryNamesChart',
            'categoryStockData',
            'categoryValueData',
            'categoryDistribution'
        ));
    }
}
