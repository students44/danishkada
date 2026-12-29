@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['Orders', $orderCount, 'bg-blue-500'],
        ['Pending Orders', $pendingOrders, 'bg-yellow-500'],
        ['Paid Revenue', 'Rs. ' . number_format($revenue), 'bg-green-500'],
        ['Products', $productCount, 'bg-primary'],
    ] as [$label, $value, $color])
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <div class="w-10 h-1 {{ $color }} rounded-full mb-4"></div>
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="text-2xl font-bold mt-1">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-bold">Recent Orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-primary font-semibold">View all</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-6 py-3 text-left">Order</th>
                    <th class="px-6 py-3 text-left">Customer</th>
                    <th class="px-6 py-3 text-left">Total</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentOrders as $order)
                    <tr>
                        <td class="px-6 py-4 font-semibold">{{ $order->order_number }}</td>
                        <td class="px-6 py-4">{{ $order->user?->name ?? $order->address?->full_name ?? '-' }}</td>
                        <td class="px-6 py-4">Rs. {{ number_format($order->total) }}</td>
                        <td class="px-6 py-4 capitalize">{{ str_replace('_', ' ', $order->status) }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-primary font-semibold">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
