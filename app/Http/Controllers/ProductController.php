<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        if ($request->filled('brand')) {
            $query->where('brand_id', $request->input('brand'));
        }

        $products = $query->with(['category','brand'])->paginate(12)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return Inertia::render('Home', [
            'canRegister' => Features::enabled(Features::registration()),
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'filters' => $request->only(['search','category','brand']),
        ]);
    }

    public function show(Product $product)
    {
        return Inertia::render('Products/Show', [
            'canRegister' => Features::enabled(Features::registration()),
            'product' => $product,
        ]);
    }

    public function search(Request $request)
    {
        $term = $request->input('term');
        $query = Product::query();
        if ($term) {
            $query->where('name', 'like', "%{$term}%");
        }

        $results = $query->limit(10)->get(['id','name','image']);

        return response()->json($results);
    }
}
