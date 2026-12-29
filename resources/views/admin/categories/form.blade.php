@extends('admin.layout')
@section('title', isset($category) ? 'Edit Category' : 'Add Category')

@section('content')
<form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6">
    @csrf
    @if(isset($category)) @method('PUT') @endif
    <div class="space-y-5">
        <div>
            <label class="mb-2 block text-sm font-semibold">Name</label>
            <input name="name" value="{{ old('name', $category->name ?? '') }}" required class="w-full rounded-xl border-slate-300">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Slug</label>
            <input name="slug" value="{{ old('slug', $category->slug ?? '') }}" placeholder="Auto-generated" class="w-full rounded-xl border-slate-300">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Image</label>
            <input type="file" name="image" accept="image/*" class="w-full rounded-xl border-slate-300">
        </div>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="status" value="1" @checked(old('status', $category->status ?? true))> Active
        </label>
    </div>
    <div class="mt-6 flex gap-3">
        <button class="rounded-xl bg-primary px-5 py-2.5 font-semibold text-white">{{ isset($category) ? 'Update Category' : 'Create Category' }}</button>
        <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 font-semibold">Cancel</a>
    </div>
</form>
@endsection
