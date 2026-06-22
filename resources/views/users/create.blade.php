@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold text-gray-900">Create User</h1>
    </div>

    <form action="{{ route('users.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-4">
        @csrf
        @include('users.form')
        <div class="flex justify-end gap-2 pt-4 border-t">
            <a href="{{ route('users.index') }}" class="px-4 py-2 border rounded hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
        </div>
    </form>
</div>
@endsection
