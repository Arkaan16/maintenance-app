@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Manufacturer</h1>
        
        <form action="{{ route('admin.manufacturers.update', $manufacturer) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Manufacturer Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $manufacturer->name) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.manufacturers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg transition">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition">
                        Update Manufacturer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection