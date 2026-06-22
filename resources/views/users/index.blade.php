@extends('layouts.app')

@section('title', 'Users')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold text-gray-900">Users</h1>
        @can('admin')
        <a href="{{ route('users.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">+ New User</a>
        @endcan
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b flex items-center gap-4">
            <form method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search users..." class="rounded border-gray-300 text-sm">
                <button type="submit" class="px-3 py-1.5 bg-gray-100 text-sm rounded hover:bg-gray-200">Search</button>
            </form>
        </div>

        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-4 py-3 font-medium"><a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => ($sort === 'name' && $direction === 'asc') ? 'desc' : 'asc']) }}" class="hover:text-blue-600">Name</a></th>
                    <th class="px-4 py-3 font-medium"><a href="{{ request()->fullUrlWithQuery(['sort' => 'email', 'direction' => ($sort === 'email' && $direction === 'asc') ? 'desc' : 'asc']) }}" class="hover:text-blue-600">Email</a></th>
                    <th class="px-4 py-3 font-medium"><a href="{{ request()->fullUrlWithQuery(['sort' => 'role', 'direction' => ($sort === 'role' && $direction === 'asc') ? 'desc' : 'asc']) }}" class="hover:text-blue-600">Role</a></th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $user->name }}</td>
                    <td class="px-4 py-3">{{ $user->email }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : ($user->role === 'operator' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">{{ ucfirst($user->role) }}</span></td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{ route('users.show', $user) }}" class="text-blue-600 hover:underline">View</a>
                        <a href="{{ route('users.edit', $user) }}" class="text-green-600 hover:underline">Edit</a>
                        @can('admin')
                        @if($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                        @endif
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-4 border-t">{{ $users->appends(['search' => $search, 'sort' => $sort, 'direction' => $direction])->links() }}</div>
    </div>
</div>
@endsection
