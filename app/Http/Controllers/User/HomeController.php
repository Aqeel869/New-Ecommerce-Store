<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    private function imageUrl($path)
    {
        if (empty($path)) {
            return asset('frontend/assets/images/no-image.png');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (File::exists(public_path($path))) {
            return asset($path);
        }

        $storagePath = 'app/public/' . $path;
        if (File::exists(storage_path($storagePath))) {
            return asset('storage/' . $path);
        }

        return asset($path);
    }

    public function index()
    {
        $heroSlides = Product::with(['category', 'brand', 'images'])
            ->whereIn('status', ['active', 'Active', 1])
            ->where(function ($query) {
                $query->whereNotNull('featured_image')
                      ->where('featured_image', '!=', '')
                      ->orWhereHas('images');
            })
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($product) {
                $image = $product->featured_image 
                      ?: $product->images->first()?->image;

                return [
                    'image'        => $this->imageUrl($image),
                    'title'        => $product->title,
                    'subtitle'     => $product->category?->name ?? 'New Collection',
                    'button_text'  => 'Shop Now',
                    'button_link'  => route('products.show', $product->slug),
                ];
            });

        if ($heroSlides->isEmpty()) {
            $heroSlides = collect([
                [
                    'image'       => asset('frontend/assets/images/banner/banner1.jpg'),
                    'title'       => 'Premium Hat Collection',
                    'subtitle'    => 'New Arrivals',
                    'button_text' => 'Shop Now',
                    'button_link' => route('products.index'),
                ],
                [
                    'image'       => asset('frontend/assets/images/banner/banner2.jpg'),
                    'title'       => 'Stylish Beanies',
                    'subtitle'    => 'Winter Special',
                    'button_text' => 'Explore',
                    'button_link' => route('products.index'),
                ],
            ]);
        }

        $categories = Category::whereIn('status', ['active', 'Active', 1])
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($category) {
                $category->image_url = $this->imageUrl($category->image);
                return $category;
            });

        // ✅ Load category relationship for discount calculation
        $newArrivals = Product::with(['category', 'brand', 'images'])
            ->whereIn('status', ['active', 'Active', 1])
            ->latest()
            ->take(8)
            ->get()
            ->map(function ($product) {
                $image = $product->featured_image 
                      ?: $product->images->first()?->image;
                
                $product->image_url = $this->imageUrl($image);
                return $product;
            });

        $customerFavorites = Product::with(['category', 'brand', 'images'])
            ->whereIn('status', ['active', 'Active', 1])
            ->inRandomOrder()
            ->take(8)
            ->get()
            ->map(function ($product) {
                $image = $product->featured_image 
                      ?: $product->images->first()?->image;
                
                $product->image_url = $this->imageUrl($image);
                return $product;
            });

        $brands = Brand::whereIn('status', ['active', 'Active', 1])
            ->whereNotNull('logo')
            ->where('logo', '!=', '')
            ->latest()
            ->take(7)
            ->get()
            ->map(function ($brand) {
                $brand->logo_url = $this->imageUrl($brand->logo);
                return $brand;
            });

        return view('user.index', compact(
            'heroSlides',
            'categories',
            'newArrivals',
            'customerFavorites',
            'brands'
        ));
    }
}