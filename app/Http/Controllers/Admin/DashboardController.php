<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalCategories'    => Category::count(),
            'totalSubcategories' => Subcategory::count(),
            'totalBrands'        => Brand::count(),
            'totalProducts'      => Product::count(),
        ]);
    }
}