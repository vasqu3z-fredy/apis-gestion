<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;

class ReviewController extends Controller
{
    // Listar reviews de un producto
    public function index(Product $product)
    {
        $reviews = $product->reviews()->with('user:id,name')->latest()->paginate(10);
        return response()->json($reviews);
    }

    // Crear/actualizar review del usuario autenticado
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $review = Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $request->user()->id],
            $data
        );

        return response()->json($review->load('user:id,name'), 201);
    }

    // Eliminar review del usuario autenticado
    public function destroy(Request $request, Product $product)
    {
        $deleted = Review::where('product_id', $product->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json(['deleted' => (bool)$deleted]);
    }

    // Promedio por producto
    // GET /api/products/{product}/rating
    public function average(Product $product)
    {
        $avg = round($product->reviews()->avg('rating') ?? 0, 2);
        $count = $product->reviews()->count();

        return response()->json([
            'product_id' => $product->id,
            'avg_rating' => $avg,
            'reviews'    => $count,
        ]);
    }
}

