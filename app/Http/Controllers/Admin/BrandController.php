<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::latest()->get();
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'country' => 'nullable|string|max:100',
            'founded_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:10000',
            'status' => 'nullable|boolean',
        ]);

        $logoPath = null;

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/brands'), $filename);
            $logoPath = 'uploads/brands/' . $filename;
        }

        Brand::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'logo' => $logoPath,
            'website' => $request->website,
            'country' => $request->country,
            'founded_year' => $request->founded_year,
            'status' => $request->input('status', 1),
        ]);

        return redirect('/admin/brands')->with('success', 'Brand created successfully.');
    }

    public function show($slug)
    {
        $brand = Brand::where('slug', $slug)->firstOrFail();
        return view('admin.brands.show', compact('brand'));
    }

    public function edit($slug)
    {
        $brand = Brand::where('slug', $slug)->firstOrFail();
        return view('admin.brands.form', compact('brand'));
    }

    public function update(Request $request, $slug)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'country' => 'nullable|string|max:100',
            'founded_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:10000',
            'status' => 'nullable|boolean',
        ]);

        $brand = Brand::where('slug', $slug)->firstOrFail();

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($brand->logo && file_exists(public_path($brand->logo))) {
                unlink(public_path($brand->logo));
            }

            $file = $request->file('logo');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/brands'), $filename);
            $brand->logo = 'uploads/brands/' . $filename;
        }

        $brand->title = $request->title;
        
        // Only regenerate slug if title changed
        if ($brand->getOriginal('title') !== $request->title) {
            $brand->slug = Str::slug($request->title) . '-' . Str::random(5);
        }
        
        $brand->website = $request->website;
        $brand->country = $request->country;
        $brand->founded_year = $request->founded_year;
        $brand->status = $request->input('status', 1);
        $brand->save();

        return redirect('/admin/brands')->with('success', 'Brand updated successfully.');
    }

    public function destroy($slug)
    {
        $brand = Brand::where('slug', $slug)->firstOrFail();

        // Delete logo if exists
        if ($brand->logo && file_exists(public_path($brand->logo))) {
            unlink(public_path($brand->logo));
        }

        $brand->delete();

        return redirect('/admin/brands')->with('success', 'Brand deleted successfully.');
    }
}