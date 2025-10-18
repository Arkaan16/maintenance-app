<!DOCTYPE html>
<html>
<head>
    <title>Asset QR Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .qr-code {
            margin: 10px 0;
        }
        .logo {
            max-width: 100px;
            max-height: 100px;
            margin-bottom: 15px;
        }
        .asset-info {
            text-align: center;
            margin-top: 15px;
        }
        .asset-tag {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
        }
        .asset-id {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        @if($logoPath)
            <img src="file://{{ $logoPath }}" class="logo" alt="Company Logo">
        @endif
        
        <div class="qr-code">
            <img src="data:image/svg+xml;base64,{{ $qrCodeDataUri }}" alt="QR Code" style="width: 200px; height: 200px;">
        </div>
        
        <div class="asset-info">
            <div class="asset-tag">Asset Tag: {{ $asset->asset_tag }}</div>
            <div class="asset-id">Asset ID: {{ $asset->id }}</div>
        </div>
    </div>
</body>
</html>