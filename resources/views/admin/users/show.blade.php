@extends('admin.layout')
@section('title', 'User Details')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <div class="w-16 h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center text-2xl font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <h2 class="mt-4 text-xl font-bold">{{ $user->name }}</h2>
        <p class="text-sm text-slate-500">{{ $user->email }}</p>
        <p class="mt-3"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $user->is_admin ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-600' }}">{{ $user->is_admin ? 'Admin' : 'Customer' }}</span></p>
        @if($user->id !== auth()->id())
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="mt-6" onsubmit="return confirm('Delete this user?')">
                @csrf @method('DELETE')
                <button class="w-full rounded-xl border border-red-200 bg-red-50 py-2.5 font-semibold text-red-600">Delete User</button>
            </form>
        @endif
    </div>
    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200"><h2 class="font-bold">Orders</h2></div>
        <div class="divide-y divide-slate-100">
            @forelse($user->orders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" class="px-6 py-4 flex justify-between hover:bg-slate-50">
                    <div><p class="font-semibold">{{ $order->order_number }}</p><p class="text-sm text-slate-500">{{ $order->created_at->format('M d, Y') }}</p></div>
                    <div class="text-right"><p class="font-semibold">Rs. {{ number_format($order->total) }}</p><p class="text-sm capitalize">{{ str_replace('_',' ', $order->status) }}</p></div>
                </a>
            @empty
                <p class="px-6 py-10 text-center text-slate-500">No orders found.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
