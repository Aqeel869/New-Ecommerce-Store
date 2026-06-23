<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Support\Str;

class SubcategoryController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::with('category')->latest()->get();
        return view('admin.subcategories.index', compact('subcategories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.subcategories.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
            'status' => 'nullable|boolean',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/subcategories'), $filename);
            $imagePath = 'uploads/subcategories/' . $filename;
        }

        Subcategory::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'image' => $imagePath,
            'description' => $request->description,
            'status' => $request->input('status', 1),
        ]);

        return redirect('/admin/subcategories')->with('success', 'Subcategory created successfully.');
    }

    public function edit($slug)
    {
        $subcategory = Subcategory::where('slug', $slug)->firstOrFail();
        $categories = Category::all();

        return view('admin.subcategories.form', compact('subcategory', 'categories'));
    }

    public function update(Request $request, $slug)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
            'status' => 'nullable|boolean',
        ]);

        $subcategory = Subcategory::where('slug', $slug)->firstOrFail();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($subcategory->image && file_exists(public_path($subcategory->image))) {
                unlink(public_path($subcategory->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/subcategories'), $filename);
            $subcategory->image = 'uploads/subcategories/' . $filename;
        }

        $subcategory->category_id = $request->category_id;
        $subcategory->title = $request->title;
        
        // Only regenerate slug if title changed
        if ($subcategory->getOriginal('title') !== $request->title) {
            $subcategory->slug = Str::slug($request->title) . '-' . Str::random(5);
        }
        
        $subcategory->description = $request->description;
        $subcategory->status = $request->input('status', 1);
        $subcategory->save();

        return redirect('/admin/subcategories')->with('success', 'Subcategory updated successfully.');
    }

    public function destroy($slug)
    {
        $subcategory = Subcategory::where('slug', $slug)->firstOrFail();

        // Delete image if exists
        if ($subcategory->image && file_exists(public_path($subcategory->image))) {
            unlink(public_path($subcategory->image));
        }

        $subcategory->delete();

        return redirect('/admin/subcategories')->with('success', 'Subcategory deleted successfully.');
    }

    public function show($slug)
    {
        $subcategory = Subcategory::with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('admin.subcategories.show', compact('subcategory'));
    }
}