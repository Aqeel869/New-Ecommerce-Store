<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        return view('admin.categories.show', compact('category'));
    }

    public function create()
    {
        return view('admin.categories.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:percentage,fixed',
            'is_discount_active' => 'nullable|boolean',
            'status' => 'nullable|boolean',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/categories'), $filename);
            $imagePath = 'uploads/categories/' . $filename;
        }

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(5),
            'image' => $imagePath,
            'short_description' => $request->short_description,
            'status' => $request->input('status', 1),
            'discount_value' => $request->discount_value,
            'discount_type' => $request->discount_type,
            'is_discount_active' => $request->input('is_discount_active', 0),
        ]);

        return redirect('/admin/categories')->with('success', 'Category created successfully.');
    }

    public function edit($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, $slug)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:percentage,fixed',
            'is_discount_active' => 'nullable|boolean',
            'status' => 'nullable|boolean',
        ]);

        $category = Category::where('slug', $slug)->firstOrFail();

        if ($request->hasFile('image')) {
            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/categories'), $filename);

            $category->image = 'uploads/categories/' . $filename;
        }

        $category->name = $request->name;
        // Only regenerate slug if name changed, to avoid breaking existing links
        if ($category->getOriginal('name') !== $request->name) {
            $category->slug = Str::slug($request->name) . '-' . Str::random(5);
        }
        $category->short_description = $request->short_description;
        $category->status = $request->input('status', 1);
        $category->discount_value = $request->discount_value;
        $category->discount_type = $request->discount_type;
        $category->is_discount_active = $request->input('is_discount_active', 0);

        $category->save();

        return redirect('/admin/categories')->with('success', 'Category updated successfully.');
    }

    public function destroy($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        if ($category->image && file_exists(public_path($category->image))) {
            unlink(public_path($category->image));
        }

        $category->delete();

        return redirect('/admin/categories')->with('success', 'Category deleted successfully.');
    }
}