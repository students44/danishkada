<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::where('status', true)
            ->with(['category', 'images']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($category) => $category
                ->where('slug', $request->string('category')));
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->string('search') . '%');
        }
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }
        if ($request->boolean('popular')) {
            $query->where('is_popular', true);
        }

        $products = $query->orderBy('name')->paginate(
            min(max($request->integer('per_page', 20), 1), 100)
        )->withQueryString();

        return ProductResource::collection($products);
    }

    public function show(string $slug): ProductResource
    {
        $product = Product::where('status', true)
            ->where('slug', $slug)
            ->with(['category', 'images', 'options', 'addons', 'reviews'])
            ->firstOrFail();

        return new ProductResource($product);
    }
}
