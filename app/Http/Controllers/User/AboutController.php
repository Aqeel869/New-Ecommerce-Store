<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Support\Facades\File;

class AboutController extends Controller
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

        return view('user.about', compact('brands'));
    }
}