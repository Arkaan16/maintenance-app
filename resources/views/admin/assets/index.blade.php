@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Manage Assets</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.assets.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition">
                Add New Asset
            </a>
            <form action="{{ route('admin.assets.qrcodes.pdf') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="asset_ids" value="">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-lg transition" id="download-all-qrcodes-btn">
                    Download All QR Codes PDF
                </button>
            </form>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Select</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset Tag</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($assets as $asset)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" name="selected_assets[]" value="{{ $asset->id }}" class="asset-checkbox">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $asset->asset_tag }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $asset->model->name ?? 'N/A' }}</div>
                            <div class="text-sm text-gray-500">{{ $asset->serial_number }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $asset->category->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $asset->location->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($asset->status->name == 'Aktif') bg-green-100 text-green-800
                                @elseif($asset->status->name == 'Dalam Perbaikan') bg-yellow-100 text-yellow-800
                                @elseif($asset->status->name == 'Rusak') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $asset->status->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.assets.show', $asset) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                            <a href="{{ route('admin.assets.edit', $asset) }}" class="text-green-600 hover:text-green-900 mr-2">Edit</a>
                            <a href="{{ route('admin.assets.qrcode.pdf', $asset) }}" class="text-purple-600 hover:text-purple-900 mr-2">QR PDF</a>
                            <form action="{{ route('admin.assets.destroy', $asset) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this asset?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Download selected assets QR codes PDF button -->
        <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 sm:px-6">
            <form action="{{ route('admin.assets.qrcodes.pdf') }}" method="POST" id="download-selected-form">
                @csrf
                <input type="hidden" name="asset_ids" id="selected-assets-input" value="">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-lg transition" id="download-selected-qrcodes-btn" disabled>
                    Download Selected QR Codes PDF
                </button>
            </form>
        </div>
        
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $assets->links() }}
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.asset-checkbox');
    const downloadSelectedBtn = document.getElementById('download-selected-qrcodes-btn');
    const downloadAllBtn = document.getElementById('download-all-qrcodes-btn');
    const selectedAssetsInput = document.getElementById('selected-assets-input');
    const downloadSelectedForm = document.getElementById('download-selected-form');
    
    // Track selected assets
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedAssets();
        });
    });
    
    function updateSelectedAssets() {
        const selected = Array.from(checkboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.value);
            
        if (selected.length > 0) {
            downloadSelectedBtn.disabled = false;
            selectedAssetsInput.value = selected.join(',');
        } else {
            downloadSelectedBtn.disabled = true;
            selectedAssetsInput.value = '';
        }
    }
    
    // Form submission handler for selected assets
    downloadSelectedForm.addEventListener('submit', function(e) {
        if (selectedAssetsInput.value === '') {
            e.preventDefault();
            alert('Please select at least one asset to download QR codes.');
        }
    });
    
    // Handle "Download All" button
    downloadAllBtn.addEventListener('click', function(e) {
        // Since we're downloading all, we don't need to set asset_ids
        // The controller will handle this case when asset_ids is empty
        e.preventDefault();
        
        // Confirm before downloading all
        if (confirm('Are you sure you want to download QR codes for all assets? This may take a while if you have many assets.')) {
            // Create a temporary form to submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('admin.assets.qrcodes.pdf') }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
});
</script>
@endsection