<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Brand;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'brand', 'images'])->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form', [
            'categories'    => Category::all(),
            'subcategories' => Subcategory::all(),
            'brands'        => Brand::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'price'          => 'nullable|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0|lt:price',
            'category_id'    => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'brand_id'       => 'nullable|exists:brands,id',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
            'description'    => 'nullable|string',
            'status'         => 'nullable|boolean',
            'is_sale'        => 'nullable|boolean',
        ]);

        $uploadPath = public_path('uploads/products');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $featured = null;
        if ($request->hasFile('featured_image')) {
            $file     = $request->file('featured_image');
            $name     = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $name);
            $featured = 'uploads/products/' . $name;
        }

        $slug = $this->generateUniqueSlug($request->title);

        $product = Product::create([
            'title'          => $request->title,
            'slug'           => $slug,
            'featured_image' => $featured,
            'category_id'    => $request->category_id    ?? null,
            'subcategory_id' => $request->subcategory_id ?? null,
            'brand_id'       => $request->brand_id       ?? null,
            'price'          => $request->price          ?? 0,
            'sale_price'     => $request->sale_price     ?? null,
            'is_sale'        => $request->input('is_sale', 0),
            'description'    => $request->description    ?? null,
            'status'         => $request->input('status', 1),
        ]);

        $uploadedImages = $this->parseUploadedImages($request->uploaded_images);
        foreach ($uploadedImages as $img) {
            ProductImage::create([
                'product_id' => $product->id,
                'image'      => $img,
            ]);
        }

        return redirect('/admin/products')->with('success', 'Product created successfully.');
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'brand', 'subcategory', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('admin.products.show', compact('product'));
    }

    public function edit($slug)
    {
        $product = Product::with(['images', 'category', 'subcategory', 'brand'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('admin.products.form', [
            'product'       => $product,
            'categories'    => Category::all(),
            'subcategories' => Subcategory::all(),
            'brands'        => Brand::all()
        ]);
    }

    public function update(Request $request, $slug)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'price'          => 'nullable|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0|lt:price',
            'category_id'    => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'brand_id'       => 'nullable|exists:brands,id',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
            'description'    => 'nullable|string',
            'status'         => 'nullable|boolean',
            'is_sale'        => 'nullable|boolean',
        ]);

        $product = Product::where('slug', $slug)->firstOrFail();

        $uploadPath = public_path('uploads/products');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        if ($request->hasFile('featured_image')) {
            if ($product->featured_image && file_exists(public_path($product->featured_image))) {
                unlink(public_path($product->featured_image));
            }
            $file                    = $request->file('featured_image');
            $name                    = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $name);
            $product->featured_image = 'uploads/products/' . $name;
        }

        $newSlug = Str::slug($request->title);
        if ($newSlug !== $product->slug) {
            $newSlug = $this->generateUniqueSlug($request->title, $product->id);
        }

        $product->title          = $request->title;
        $product->slug           = $newSlug;
        $product->category_id    = $request->category_id    ?? null;
        $product->subcategory_id = $request->subcategory_id ?? null;
        $product->brand_id       = $request->brand_id       ?? null;
        $product->price          = $request->price          ?? 0;
        $product->sale_price     = $request->sale_price     ?? null;
        $product->is_sale        = $request->input('is_sale', 0);
        $product->description    = $request->description    ?? null;
        $product->status         = $request->input('status', 1);
        $product->save();

        $uploadedImages = $this->parseUploadedImages($request->uploaded_images);
        foreach ($uploadedImages as $img) {
            $alreadyExists = ProductImage::where('product_id', $product->id)
                ->where('image', $img)
                ->exists();

            if (!$alreadyExists) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $img,
                ]);
            }
        }

        return redirect('/admin/products')->with('success', 'Product updated successfully.');
    }

    public function deleteImage(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:product_images,id'
        ]);

        $img = ProductImage::findOrFail($request->id);

        if ($img->image && file_exists(public_path($img->image))) {
            unlink(public_path($img->image));
        }

        $img->delete();

        return response()->json(['status' => true]);
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:10000'
        ]);

        $uploadPath = public_path('uploads/products');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $file = $request->file('file');
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $name);
        $path = 'uploads/products/' . $name;

        return response()->json([
            'path' => $path,
            'url'  => asset($path),
        ]);
    }

    public function destroy($slug)
    {
        $product = Product::with('images')->where('slug', $slug)->firstOrFail();

        foreach ($product->images as $img) {
            if ($img->image && file_exists(public_path($img->image))) {
                unlink(public_path($img->image));
            }
            $img->delete();
        }

        if ($product->featured_image && file_exists(public_path($product->featured_image))) {
            unlink(public_path($product->featured_image));
        }

        $product->delete();

        return redirect('/admin/products')->with('success', 'Product deleted successfully.');
    }

    private function generateUniqueSlug(string $title, int $ignoreId = null): string
    {
        $slug  = Str::slug($title);
        $base  = $slug;
        $count = 1;

        while (true) {
            $query = Product::where('slug', $slug);

            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }

            if (!$query->exists()) {
                break;
            }

            $slug = $base . '-' . $count;
            $count++;
        }

        return $slug;
    }

    private function parseUploadedImages($raw): array
    {
        if (empty($raw)) {
            return [];
        }

        $decoded = json_decode($raw, true);

        if (!is_array($decoded)) {
            return [];
        }
        return array_filter($decoded, fn($v) => is_string($v) && trim($v) !== '');
    }
}