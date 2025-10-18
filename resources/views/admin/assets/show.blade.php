@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Asset Details</h1>
            <div>
                <a href="{{ route('admin.assets.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg mr-2 transition">
                    Back to Assets
                </a>
                <a href="{{ route('admin.assets.edit', $asset) }}" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition">
                    Edit
                </a>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Asset Information</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-600">Asset Tag</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->asset_tag }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">Name</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->model->name ?? 'N/A' }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">Serial Number</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->serial_number ?? 'N/A' }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">Brand/Manufacturer</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->model->manufacturer->name ?? 'N/A' }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">Category</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->category->name ?? 'N/A' }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="text-lg font-medium text-gray-900">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($asset->status->name == 'Aktif') bg-green-100 text-green-800
                                    @elseif($asset->status->name == 'Dalam Perbaikan') bg-yellow-100 text-yellow-800
                                    @elseif($asset->status->name == 'Rusak') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $asset->status->name }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Additional Information</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-600">Location</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->location->name ?? 'N/A' }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">Assigned To</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->assignedUser->name ?? 'Not Assigned' }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">Purchase Date</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->purchase_date ? \Carbon\Carbon::parse($asset->purchase_date)->format('d M Y') : 'N/A' }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">Created At</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->created_at->format('d M Y H:i') }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">Updated At</p>
                            <p class="text-lg font-medium text-gray-900">{{ $asset->updated_at->format('d M Y H:i') }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600">QR Code</p>
                            <div class="mt-2">
                                @if($asset->qr_code_path && Storage::disk('public')->exists($asset->qr_code_path))
                                    @if(pathinfo($asset->qr_code_path, PATHINFO_EXTENSION) === 'svg')
                                        <div class="w-48 h-48 border rounded flex items-center justify-center">
                                            {!! Storage::disk('public')->get($asset->qr_code_path) !!}
                                        </div>
                                    @else
                                        <img src="{{ asset('storage/' . $asset->qr_code_path) }}" 
                                            alt="QR Code" 
                                            class="w-48 h-48 border rounded">
                                    @endif
                                @else
                                    <p class="text-red-500">QR Code not available</p>
                                @endif
                            </div>
                            
                            <!-- Download QR Code with Logo -->
                            <div class="mt-4">
                                <a href="{{ route('admin.assets.qrcode.download', $asset) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 mr-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    Download QR Code with Logo
                                </a>
                                
                                <!-- Download QR Code as PDF -->
                                <a href="{{ route('admin.assets.qrcode.pdf', $asset) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 active:bg-purple-900 focus:outline-none focus:border-purple-900 focus:ring ring-purple-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    Download QR Code PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            @if($asset->image_path)
                <div class="mt-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Asset Image</h2>
                    <img src="{{ asset('storage/' . $asset->image_path) }}" alt="Asset Image" class="max-w-md h-auto border rounded">
                </div>
            @endif
        </div>
    </div>
</div>
@endsection