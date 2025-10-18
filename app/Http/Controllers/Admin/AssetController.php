<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\DeviceModel;
use App\Models\Category;
use App\Models\Location;
use App\Models\AssetStatus;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assets = Asset::with(['model', 'category', 'location', 'status', 'assignedUser'])->paginate(10);
        return view('admin.assets.index', compact('assets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $models = DeviceModel::with('manufacturer')->get();
        $categories = Category::all();
        $locations = Location::all();
        $statuses = AssetStatus::all();
        $users = User::all();
        return view('admin.assets.create', compact('models', 'categories', 'locations', 'statuses', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'asset_tag' => 'required|unique:assets,asset_tag',
            'serial_number' => 'nullable',
            'purchase_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'model_id' => 'required|exists:device_models,id',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'status_id' => 'required|exists:asset_statuses,id',
            'assigned_to_user_id' => 'nullable|exists:users,id'
        ]);

        $assetData = $request->except(['image']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('assets', 'public');
            $assetData['image_path'] = $imagePath;
        }

        $asset = Asset::create($assetData);

        // Generate QR code using the Asset model method to ensure consistency
        $asset->generateQrCode();

        return redirect()->route('admin.assets.index')->with('success', 'Asset created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Asset $asset)
    {
        $asset->load(['model', 'category', 'location', 'status', 'assignedUser']);
        return view('admin.assets.show', compact('asset'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Asset $asset)
    {
        $models = DeviceModel::with('manufacturer')->get();
        $categories = Category::all();
        $locations = Location::all();
        $statuses = AssetStatus::all();
        $users = User::all();
        return view('admin.assets.edit', compact('asset', 'models', 'categories', 'locations', 'statuses', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'asset_tag' => 'required|unique:assets,asset_tag,' . $asset->id,
            'serial_number' => 'nullable',
            'purchase_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'model_id' => 'required|exists:device_models,id',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'status_id' => 'required|exists:asset_statuses,id',
            'assigned_to_user_id' => 'nullable|exists:users,id'
        ]);

        $assetData = $request->except(['image']);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($asset->image_path) {
                Storage::disk('public')->delete($asset->image_path);
            }
            
            $imagePath = $request->file('image')->store('assets', 'public');
            $assetData['image_path'] = $imagePath;
        }

        $asset->update($assetData);

        return redirect()->route('admin.assets.index')->with('success', 'Asset updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asset $asset)
    {
        // Delete associated image if exists
        if ($asset->image_path) {
            Storage::disk('public')->delete($asset->image_path);
        }
        
        $asset->delete();
        return redirect()->route('admin.assets.index')->with('success', 'Asset deleted successfully.');
    }
    
    /**
     * Generate QR code for an asset
     */
    public function generateQrCode(Asset $asset)
    {
        $qrCodeContent = route('employee.assets.show', $asset->id);
        
        // Generate QR code using SVG format to avoid imagick dependency
        $qrCode = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($qrCodeContent);

        // Return as image response
        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml');
    }
    
    /**
     * Download QR code with company logo for an asset
     */
    public function downloadQrCode(Asset $asset)
    {
        // Generate the QR code as SVG first, then convert to PNG with layout
        $qrCodeContent = route('employee.assets.show', $asset->id);
        
        // Generate QR code using SVG format
        $qrCodeSvg = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($qrCodeContent);

        // Save temporary QR code SVG file
        $tempQrPath = storage_path('app/temp/qrcode_' . $asset->id . '.svg');
        file_put_contents($tempQrPath, $qrCodeSvg);

        // Create ImageManager instance first
        $manager = new \Intervention\Image\ImageManager(\Intervention\Image\Drivers\Gd\Driver::class);
        
        // Check if Imagick is available, otherwise use GD
        if (extension_loaded('imagick')) {
            // Use Imagick for better SVG handling
            $image = \Intervention\Image\ImageManager::imagick()->read($tempQrPath);
            $qrCodeImage = $image->toPng();
            
            // Create the final image canvas
            $finalWidth = 500; // Increased width to accommodate asset tag beside QR code
            $finalHeight = 450; // QR code (300px) + logo (100px) + spacing (50px)
            $finalImage = $manager->create($finalWidth, $finalHeight)
                ->fill('#ffffff');
        } else {
            // Fallback: convert SVG to PNG manually or use a different approach
            // For now, we'll use the SVG content directly by rendering it as a base64 image
            $qrCodeImage = null; // We can't process the SVG without Imagick

            // Create a canvas for the final image (QR code + logo + asset tag)
            $finalWidth = 500; // Increased width to accommodate asset tag beside QR code
            $finalHeight = 450; // QR code (300px) + logo (100px) + spacing (50px)
            
            $finalImage = $manager->create($finalWidth, $finalHeight)
                ->fill('#ffffff');
            
            // Since we can't directly insert SVG, we'll create an empty space for it and add other elements
            // This is a simplified version without the actual QR code image if Imagick is not available
            $finalImage->drawRectangle(100, 20, 400, 320, function ($draw) {
                $draw->background('#000000');
            });
        }

        // Load company logo
        $logoPath = public_path('images/company-logo.svg');
        
        if (file_exists($logoPath)) {
            // Try to load the logo with Imagick first, fallback to canvas if not available
            if (extension_loaded('imagick')) {
                $logoImage = \Intervention\Image\ImageManager::imagick()->read($logoPath);
                $logoImage = $logoImage->resize(100, 100)->toPng();
            } else {
                $logoImage = $manager->create(100, 100)
                    ->fill('#007bff')
                    ->text('LOGO', 50, 55, function($font) {
                        $font->size(20);
                        $font->color('#ffffff');
                        $font->align('center');
                        $font->valign('middle');
                    })
                    ->toPng();
            }
        } else {
            $logoImage = $manager->create(100, 100)
                ->fill('#007bff')
                ->text('LOGO', 50, 55, function($font) {
                    $font->size(20);
                    $font->color('#ffffff');
                    $font->align('center');
                    $font->valign('middle');
                })
                ->toPng();
        }

        // Paste the QR code in the center at the top
        if (extension_loaded('imagick') && isset($qrCodeImage)) {
            $finalImage->place($qrCodeImage, 'top-left', 100, 20); // Place QR code at left side
        } else {
            // If Imagick isn't available, draw a representation (already done earlier)
            // The rectangle was already drawn when $finalImage was initialized in the else branch
        }

        // Paste the logo below the QR code
        $finalImage->place($logoImage, 'top-left', 200, 340);

        // Add asset tag text to the right of the QR code
        $finalImage->text('Asset Tag: ' . $asset->asset_tag, 350, 170, function($font) {
            $font->size(16);
            $font->color('#000000');
        });

        // Add "Asset ID" text below the logo
        $finalImage->text('Asset ID: ' . $asset->id, 200, 420, function($font) {
            $font->size(14);
            $font->color('#666666');
            $font->align('center');
        });

        // Clean up temporary file
        unlink($tempQrPath);

        // Return the PNG as downloadable file
        return response($finalImage->toPng())
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="asset_' . $asset->id . '_qrcode.png"');
    }
    
    /**
     * Generate QR code PDF for a single asset with company logo and asset tag
     */
    public function downloadQrCodePdf(Asset $asset)
    {
        $qrCodeContent = route('employee.assets.show', $asset->id);
        $qrCodeDataUri = QrCode::size(200)
            ->errorCorrection('H')
            ->generate($qrCodeContent);
        
        // Find the logo path - try different formats
        $logoPath = null;
        $logoExtensions = ['svg', 'png', 'jpg', 'jpeg', 'gif'];
        
        foreach ($logoExtensions as $ext) {
            $path = public_path("images/company-logo.{$ext}");
            if (file_exists($path)) {
                $logoPath = $path;
                break;
            }
        }
        
        $data = [
            'asset' => $asset,
            'qrCodeDataUri' => base64_encode($qrCodeDataUri),
            'logoPath' => $logoPath,
        ];

        $pdf = Pdf::loadView('admin.assets.qr-pdf-single', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('asset_' . $asset->asset_tag . '_qr_code.pdf');
    }
    
    /**
     * Download multiple QR codes in PDF format (2 columns layout)
     */
    public function downloadMultipleQrCodesPdf(Request $request)
    {
        // Get selected assets or all assets if none selected
        $assetIds = $request->input('asset_ids', []);
        
        if (!empty($assetIds)) {
            $assets = Asset::whereIn('id', $assetIds)->get();
        } else {
            $assets = Asset::all();
        }
        
        $qrCodes = [];
        
        foreach ($assets as $asset) {
            $qrCodeContent = route('employee.assets.show', $asset->id);
            $qrCodeDataUri = QrCode::size(200)
                ->errorCorrection('H')
                ->generate($qrCodeContent);
                
            $qrCodes[] = [
                'asset' => $asset,
                'qrCodeDataUri' => base64_encode($qrCodeDataUri),
            ];
        }
        
        // Find the logo path - try different formats
        $logoPath = null;
        $logoExtensions = ['svg', 'png', 'jpg', 'jpeg', 'gif'];
        
        foreach ($logoExtensions as $ext) {
            $path = public_path("images/company-logo.{$ext}");
            if (file_exists($path)) {
                $logoPath = $path;
                break;
            }
        }
        
        $data = [
            'qrCodes' => $qrCodes,
            'logoPath' => $logoPath,
        ];

        $pdf = Pdf::loadView('admin.assets.qr-pdf-multiple', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('assets_qr_codes.pdf');
    }
}
