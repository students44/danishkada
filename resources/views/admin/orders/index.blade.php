@extends('admin.layout')
@section('title', 'Orders')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <form class="flex flex-col sm:flex-row gap-3">
            <input name="search" value="{{ request('search') }}" placeholder="Order number or customer" class="rounded-xl border-slate-300 px-4 py-2 text-sm">
            <select name="status" class="rounded-xl border-slate-300 px-4 py-2 text-sm">
                <option value="">All statuses</option>
                @foreach(['pending','confirmed','preparing','ready','out_for_delivery','delivered','cancelled'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ str_replace('_',' ',ucfirst($status)) }}</option>
                @endforeach
            </select>
            <button class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr><th class="px-6 py-3 text-left">Order</th><th class="px-6 py-3 text-left">Customer</th><th class="px-6 py-3 text-left">Date</th><th class="px-6 py-3 text-left">Total</th><th class="px-6 py-3 text-left">Status</th><th class="px-6 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                    <tr>
                        <td class="px-6 py-4 font-semibold">{{ $order->order_number }}</td>
                        <td class="px-6 py-4">{{ $order->user?->name ?? $order->address?->full_name ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 font-semibold">Rs. {{ number_format($order->total) }}</td>
                        <td class="px-6 py-4 capitalize">{{ str_replace('_', ' ', $order->status) }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-primary">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-10 text-center text-slate-500">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5">{{ $orders->links() }}</div>
</div>
@endsection
