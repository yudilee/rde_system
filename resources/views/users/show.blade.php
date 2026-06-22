@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold text-gray-900">User Details</h1>
        <div class="flex gap-2">
            <a href="{{ route('users.edit', $user) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Edit</a>
            <a href="{{ route('users.index') }}" class="px-4 py-2 border rounded hover:bg-gray-50">Back</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <table class="w-full text-sm">
            <tr class="border-b"><td class="py-3 font-medium w-32">Name</td><td class="py-3">{{ $user->name }}</td></tr>
            <tr class="border-b"><td class="py-3 font-medium">Email</td><td class="py-3">{{ $user->email }}</td></tr>
            <tr class="border-b"><td class="py-3 font-medium">Role</td><td class="py-3"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : ($user->role === 'operator' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">{{ ucfirst($user->role) }}</span></td></tr>
            <tr><td class="py-3 font-medium">Created</td><td class="py-3">{{ $user->created_at->format('d M Y H:i') }}</td></tr>
        </table>
    </div>
</div>
@endsection
