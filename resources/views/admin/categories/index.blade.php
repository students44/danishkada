@extends('admin.layout')
@section('title', 'Categories')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-200 flex gap-3 justify-between">
        <form class="flex gap-3">
            <input name="search" value="{{ request('search') }}" placeholder="Search categories" class="rounded-xl border-slate-300 px-4 py-2 text-sm">
            <button class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Search</button>
        </form>
        <a href="{{ route('admin.categories.create') }}" class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white">Add Category</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr><th class="px-6 py-3 text-left">Name</th><th class="px-6 py-3 text-left">Slug</th><th class="px-6 py-3 text-left">Products</th><th class="px-6 py-3 text-left">Status</th><th class="px-6 py-3"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-6 py-4 font-semibold">{{ $category->name }}</td>
                        <td class="px-6 py-4">{{ $category->slug }}</td>
                        <td class="px-6 py-4">{{ $category->products_count }}</td>
                        <td class="px-6 py-4">{{ $category->status ? 'Active' : 'Inactive' }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="font-semibold text-blue-600">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline ml-3" onsubmit="return confirm('Delete this category?')">
                                @csrf @method('DELETE')<button class="font-semibold text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5">{{ $categories->links() }}</div>
</div>
@endsection
