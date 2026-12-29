@extends('admin.layout')
@section('title', 'Users')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <form class="flex gap-3">
            <input name="search" value="{{ request('search') }}" placeholder="Search users" class="rounded-xl border-slate-300 px-4 py-2 text-sm">
            <button class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Search</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr><th class="px-6 py-3 text-left">Name</th><th class="px-6 py-3 text-left">Email</th><th class="px-6 py-3 text-left">Orders</th><th class="px-6 py-3 text-left">Role</th><th class="px-6 py-3"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                    <tr>
                        <td class="px-6 py-4 font-semibold">{{ $user->name }}</td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4">{{ $user->orders_count }}</td>
                        <td class="px-6 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $user->is_admin ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-600' }}">{{ $user->is_admin ? 'Admin' : 'Customer' }}</span></td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.users.show', $user) }}" class="font-semibold text-primary">View</a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.admin', $user) }}" method="POST" class="inline ml-3">
                                    @csrf @method('PATCH')
                                    <button class="font-semibold text-blue-600">{{ $user->is_admin ? 'Remove Admin' : 'Make Admin' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5">{{ $users->links() }}</div>
</div>
@endsection
