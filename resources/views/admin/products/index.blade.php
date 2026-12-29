@extends('admin.layout')
@section('title', 'Products')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row gap-3 justify-between">
        <form class="flex flex-col sm:flex-row gap-3">
            <input name="search" value="{{ request('search') }}" placeholder="Search products" class="rounded-xl border-slate-300 px-4 py-2 text-sm">
            <select name="category" class="rounded-xl border-slate-300 px-4 py-2 text-sm">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="rounded-xl bg-primary px-4 py-2 text-center text-sm font-semibold text-white">Add Product</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr><th class="px-6 py-3 text-left">Product</th><th class="px-6 py-3 text-left">Category</th><th class="px-6 py-3 text-left">Price</th><th class="px-6 py-3 text-left">Status</th><th class="px-6 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $product)
                    <tr>
                        <td class="px-6 py-4 font-semibold">{{ $product->name }}</td>
                        <td class="px-6 py-4">{{ $product->category?->name }}</td>
                        <td class="px-6 py-4">Rs. {{ number_format($product->discount_price ?? $product->price) }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $product->status ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $product->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-blue-600">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline ml-3" onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="font-semibold text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5">{{ $products->links() }}</div>
</div>
@endsection
