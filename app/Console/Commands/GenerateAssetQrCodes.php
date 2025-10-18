<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Asset;
use Illuminate\Support\Facades\Storage;

class GenerateAssetQrCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'asset:generate-qr-codes {--regenerate : Regenerate QR codes for all assets}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate QR codes for assets that do not have them';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->option('regenerate')) {
            $assets = Asset::all();
            $this->info('Regenerating QR codes for ' . $assets->count() . ' assets...');
        } else {
            $assets = Asset::whereNull('qr_code_path')->orWhere('qr_code_path', '')->get();
            if ($assets->isEmpty()) {
                $this->info('All assets already have QR codes generated.');
                return;
            }
            $this->info('Generating QR codes for ' . $assets->count() . ' assets...');
        }
        
        foreach ($assets as $asset) {
            try {
                // Delete old QR code file if it exists
                if ($asset->qr_code_path && Storage::disk('public')->exists($asset->qr_code_path)) {
                    Storage::disk('public')->delete($asset->qr_code_path);
                }
                
                $asset->generateQrCode();
                $this->info("QR code generated for asset ID: {$asset->id} (Tag: {$asset->asset_tag}) - Path: {$asset->qr_code_path}");
            } catch (\Exception $e) {
                $this->error("Failed to generate QR code for asset ID: {$asset->id} - " . $e->getMessage());
            }
        }
        
        $this->info('QR code generation completed.');
    }
}