<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function productReport()
    {
        $products = Product::with('category')->orderBy('name')->get();
        $categories = Category::all();
        
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalStock = Product::sum('stock');
        $totalValue = Product::sum(\DB::raw('price * stock'));
        
        $pdf = Pdf::loadView('admin.reports.product-report', compact(
            'products',
            'categories',
            'totalProducts',
            'totalCategories',
            'totalStock',
            'totalValue'
        ));
        
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('Laporan_Produk_' . date('Y-m-d_His') . '.pdf');
    }
    
    public function inventoryReport()
    {
        $categories = Category::with('products')->get();
        
        $categoryData = $categories->map(function($category) {
            return [
                'name' => $category->name,
                'total_products' => $category->products->count(),
                'total_stock' => $category->products->sum('stock'),
                'total_value' => $category->products->sum(function($product) {
                    return $product->price * $product->stock;
                })
            ];
        });
        
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $totalValue = Product::sum(\DB::raw('price * stock'));
        
        $pdf = Pdf::loadView('admin.reports.inventory-report', compact(
            'categoryData',
            'totalProducts',
            'totalStock',
            'totalValue'
        ));
        
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('Laporan_Inventori_' . date('Y-m-d_His') . '.pdf');
    }
}
