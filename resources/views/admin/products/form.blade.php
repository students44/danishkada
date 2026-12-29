@extends('admin.layout')
@section('title', isset($product) ? 'Edit Product' : 'Add Product')

@section('content')
<form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl rounded-2xl border border-slate-200 bg-white p-6">
    @csrf
    @if(isset($product)) @method('PUT') @endif
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="mb-2 block text-sm font-semibold">Name</label>
            <input name="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full rounded-xl border-slate-300">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Slug</label>
            <input name="slug" value="{{ old('slug', $product->slug ?? '') }}" placeholder="Auto-generated" class="w-full rounded-xl border-slate-300">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Category</label>
            <select name="category_id" required class="w-full rounded-xl border-slate-300">
                <option value="">Select category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">SKU</label>
            <input name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="w-full rounded-xl border-slate-300">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Price</label>
            <input type="number" min="0" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}" required class="w-full rounded-xl border-slate-300">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Discount Price</label>
            <input type="number" min="0" step="0.01" name="discount_price" value="{{ old('discount_price', $product->discount_price ?? '') }}" class="w-full rounded-xl border-slate-300">
        </div>
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-semibold">Description</label>
            <textarea name="description" rows="4" class="w-full rounded-xl border-slate-300">{{ old('description', $product->description ?? '') }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-semibold">Ingredients</label>
            <textarea name="ingredients" rows="3" class="w-full rounded-xl border-slate-300">{{ old('ingredients', $product->ingredients ?? '') }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-semibold">Image</label>
            <input type="file" name="image" accept="image/*" class="w-full rounded-xl border-slate-300">
        </div>
        <div class="md:col-span-2 flex flex-wrap gap-6">
            <label class="flex items-center gap-2"><input type="checkbox" name="status" value="1" @checked(old('status', $product->status ?? true))> Active</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))> Featured</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $product->is_popular ?? false))> Popular</label>
        </div>
    </div>
    <div class="mt-6 flex gap-3">
        <button class="rounded-xl bg-primary px-5 py-2.5 font-semibold text-white">{{ isset($product) ? 'Update Product' : 'Create Product' }}</button>
        <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 font-semibold">Cancel</a>
    </div>
</form>
@endsection
