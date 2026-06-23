<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    private function resolveImageUrl(?string $path): string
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

        if (File::exists(storage_path('app/public/' . $path))) {
            return asset('storage/' . $path);
        }

        return asset('storage/' . $path);
    }

    private function buildGallery(Product $product): Collection
    {
        $gallery = collect();

        if ($product->featured_image) {
            $gallery->push($this->resolveImageUrl($product->featured_image));
        }

        foreach ($product->images as $image) {
            if ($image->image) {
                $gallery->push($this->resolveImageUrl($image->image));
            }
        }

        if ($gallery->isEmpty()) {
            $gallery->push(asset('frontend/assets/images/no-image.png'));
        }

        return $gallery;
    }

    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'images'])
            ->whereIn('status', ['active', 'Active', 1]);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('brand')) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('max_price')) {
            $maxPrice = $request->max_price;
            $query->where(function ($q) use ($maxPrice) {
                $q->where(function ($q2) use ($maxPrice) {
                    $q2->where('is_sale', 0)
                       ->orWhereNull('is_sale')
                       ->where('price', '<=', $maxPrice);
                })->orWhere(function ($q2) use ($maxPrice) {
                    $q2->where('is_sale', 1)
                       ->where('sale_price', '<=', $maxPrice);
                });
            });
        }

        switch ($request->get('sort', 'latest')) {
            case 'price_low':
                $query->orderByRaw('CASE WHEN is_sale = 1 AND sale_price IS NOT NULL THEN sale_price ELSE price END ASC');
                break;
            case 'price_high':
                $query->orderByRaw('CASE WHEN is_sale = 1 AND sale_price IS NOT NULL THEN sale_price ELSE price END DESC');
                break;
            case 'name_az':
                $query->orderBy('title', 'asc');
                break;
            case 'name_za':
                $query->orderBy('title', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        foreach ($products as $product) {
            $image = $product->featured_image 
                  ?: $product->images->first()?->image;
            
            $product->image_url = $this->resolveImageUrl($image);
        }

        $categories = Category::whereIn('status', ['active', 'Active', 1])
            ->orderBy('name')
            ->get();

        $brands = Brand::where('status', 1)
            ->orderBy('title', 'asc')
            ->get();

        return view('user.products', compact('products', 'categories', 'brands'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'brand', 'images'])
            ->where('slug', $slug)
            ->whereIn('status', ['active', 'Active', 1])
            ->firstOrFail();

        $product->gallery = $this->buildGallery($product);

        $image = $product->featured_image 
              ?: $product->images->first()?->image;
        
        $product->image_url = $this->resolveImageUrl($image);

        $relatedProducts = Product::with(['category', 'brand', 'images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->whereIn('status', ['active', 'Active', 1])
            ->inRandomOrder()
            ->take(8)
            ->get();

        foreach ($relatedProducts as $related) {
            $image = $related->featured_image 
                  ?: $related->images->first()?->image;
            
            $related->image_url = $this->resolveImageUrl($image);
        }

        return view('user.product-detail', compact('product', 'relatedProducts'));
    }
public function searchAjax(Request $request)
{
    $query = $request->get('q', '');
    
    \Log::info('Search AJAX called with query: ' . $query); // Add this for debugging
    
    if (strlen($query) < 2) {
        return response()->json(['products' => []]);
    }
    
    $products = Product::with('category')
        ->whereIn('status', ['active', 'Active', 1])
        ->where(function($q) use ($query) {
            $q->where('title', 'LIKE', "%{$query}%")
              ->orWhere('description', 'LIKE', "%{$query}%")
              ->orWhereHas('category', function($cat) use ($query) {
                  $cat->where('name', 'LIKE', "%{$query}%");
              });
        })
        ->limit(8)
        ->get();

    \Log::info('Search found: ' . $products->count() . ' products'); // Debug

    return response()->json([
        'products' => $products->map(function($p) {
            return [
                'id'             => $p->id,
                'title'          => $p->title,
                'slug'           => $p->slug,
                'price'          => $p->price,
                'sale_price'     => $p->sale_price,
                'is_sale'        => (int) $p->is_sale,
                'featured_image' => $p->featured_image,
                'category'       => $p->category ? ['name' => $p->category->name] : null,
            ];
        })
    ]);
}
}