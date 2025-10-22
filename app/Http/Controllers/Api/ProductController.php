<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Get all products with pagination
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $categoryId = $request->get('category_id');
        
        $query = Product::with('category')
            ->where('is_visible', true);
        
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        
        $products = $query->latest()->paginate($perPage);
        
        return response()->json($products);
    }

    /**
     * Get single product details
     */
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        
        return response()->json([
            'product' => $product
        ]);
    }

    /**
     * Get popular products
     */
    public function popular()
    {
        $products = Product::with('category')
            ->where('is_visible', true)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return response()->json([
            'products' => $products
        ]);
    }

    /**
     * Get special offer products
     */
    public function specialOffers()
    {
        // You can add a 'is_special_offer' column or discount logic
        $products = Product::with('category')
            ->where('is_visible', true)
            ->where('price', '<', 50) // Example: products under $50
            ->limit(10)
            ->get();
        
        return response()->json([
            'products' => $products
        ]);
    }

    /**
     * Get banners (featured products or promotional items)
     */
    public function banners()
    {
        // Return featured products as banners
        $banners = Product::with('category')
            ->where('is_visible', true)
            ->limit(5)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'title' => $product->name,
                    'image' => $product->image,
                    'description' => $product->description,
                    'link' => '/products/' . $product->id,
                ];
            });
        
        return response()->json([
            'banners' => $banners
        ]);
    }
}
