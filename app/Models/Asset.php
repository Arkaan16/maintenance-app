<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Asset extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'asset_tag',
        'serial_number',
        'purchase_date',
        'image_path',
        'qr_code_path',
        'model_id',
        'category_id',
        'location_id',
        'status_id',
        'assigned_to_user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'purchase_date' => 'date',
    ];

    /**
     * Boot the model and attach event listeners.
     */
    protected static function boot()
    {
        parent::boot();

        // Generate asset tag automatically if not provided
        static::creating(function ($asset) {
            if (empty($asset->asset_tag)) {
                $asset->asset_tag = static::generateUniqueAssetTag();
            }
        });
    }

    /**
     * Generate a unique asset tag
     */
    public static function generateUniqueAssetTag(): string
    {
        do {
            $assetTag = 'AST-' . strtoupper(Str::random(8));
        } while (static::where('asset_tag', $assetTag)->exists());

        return $assetTag;
    }

    /**
     * Generate and save QR code for this asset
     */
    public function generateQrCode(): void
    {
        $qrCodeContent = $this->getQrCodeContent();
        $qrCodePath = 'qrcodes/' . $this->id . '.svg';
        
        // Create QR code using SVG format to avoid imagick dependency
        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(300)
            ->generate($qrCodeContent);
        
        Storage::disk('public')->put($qrCodePath, $qrCode);
        
        $this->qr_code_path = $qrCodePath;
        $this->save();
    }

    /**
     * Get the model associated with the asset
     */
    public function model()
    {
        return $this->belongsTo(DeviceModel::class);
    }

    /**
     * Get the category associated with the asset
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the location associated with the asset
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get the status associated with the asset
     */
    public function status()
    {
        return $this->belongsTo(AssetStatus::class);
    }

    /**
     * Get the user assigned to this asset
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    /**
     * Scope to get assets by tag
     */
    public function scopeByTag($query, $tag)
    {
        return $query->where('asset_tag', 'like', "%{$tag}%");
    }

    /**
     * Scope to get assets by serial number
     */
    public function scopeBySerialNumber($query, $serialNumber)
    {
        return $query->where('serial_number', 'like', "%{$serialNumber}%");
    }

    /**
     * Generate QR code content for this asset
     */
    public function getQrCodeContent(): string
    {
        return route('employee.assets.show', $this->id);
    }
}
