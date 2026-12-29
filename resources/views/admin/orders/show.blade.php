@extends('admin.layout')
@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="mb-5 text-lg font-bold">Order Items</h2>
            <div class="divide-y divide-slate-100">
                @foreach($order->items as $item)
                    <div class="py-4 flex justify-between gap-4">
                        <div>
                            <p class="font-semibold">{{ $item->product?->name ?? 'Deleted product' }}</p>
                            <p class="text-sm text-slate-500">Quantity: {{ $item->quantity }}</p>
                            @if($item->special_instructions)<p class="mt-1 text-sm text-slate-500">{{ $item->special_instructions }}</p>@endif
                        </div>
                        <p class="font-semibold">Rs. {{ number_format($item->price * $item->quantity) }}</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-5 border-t border-slate-200 pt-5 space-y-2 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>Rs. {{ number_format($order->subtotal) }}</span></div>
                <div class="flex justify-between"><span>Delivery Fee</span><span>Rs. {{ number_format($order->delivery_fee) }}</span></div>
                <div class="flex justify-between"><span>Tax</span><span>Rs. {{ number_format($order->tax) }}</span></div>
                <div class="flex justify-between text-lg font-bold"><span>Total</span><span>Rs. {{ number_format($order->total) }}</span></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="mb-4 text-lg font-bold">Customer & Delivery</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                <div><p class="text-slate-500">Customer</p><p class="font-semibold">{{ $order->address?->full_name ?? $order->user?->name }}</p></div>
                <div><p class="text-slate-500">Phone</p><p class="font-semibold">{{ $order->address?->phone ?? '-' }}</p></div>
                <div class="sm:col-span-2"><p class="text-slate-500">Address</p><p class="font-semibold">{{ $order->address?->address }}, {{ $order->address?->area }}, {{ $order->address?->city }}</p></div>
                <div><p class="text-slate-500">Payment Method</p><p class="font-semibold uppercase">{{ $order->payment_method }}</p></div>
                <div><p class="text-slate-500">Delivery Instructions</p><p class="font-semibold">{{ $order->delivery_instructions ?: '-' }}</p></div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="mb-4 text-lg font-bold">Order Status</h2>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-3">
                @csrf @method('PATCH')
                <select name="status" class="w-full rounded-xl border-slate-300">
                    @foreach(['pending','confirmed','preparing','ready','out_for_delivery','delivered','cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ str_replace('_',' ',ucfirst($status)) }}</option>
                    @endforeach
                </select>
                <button class="w-full rounded-xl bg-primary py-2.5 font-semibold text-white">Update Status</button>
            </form>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="mb-4 text-lg font-bold">Payment Status</h2>
            <form action="{{ route('admin.orders.payment', $order) }}" method="POST" class="space-y-3">
                @csrf @method('PATCH')
                <select name="payment_status" class="w-full rounded-xl border-slate-300">
                    @foreach(['pending','paid','failed'] as $status)
                        <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button class="w-full rounded-xl bg-slate-800 py-2.5 font-semibold text-white">Update Payment</button>
            </form>
        </div>
        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Delete this order permanently?')">
            @csrf @method('DELETE')
            <button class="w-full rounded-xl border border-red-200 bg-red-50 py-2.5 font-semibold text-red-600">Delete Order</button>
        </form>
    </div>
</div>
@endsection
