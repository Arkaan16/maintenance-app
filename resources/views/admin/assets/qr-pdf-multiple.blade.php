<!DOCTYPE html>
<html>
<head>
    <title>Assets QR Codes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            max-width: 100px;
            max-height: 100px;
            margin: 0 auto;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }
        .container {
            display: flex;
            flex-direction: column;
        }
        .page-break {
            page-break-before: always;
        }
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }
        .qr-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .qr-code {
            margin: 10px 0;
        }
        .asset-info {
            text-align: center;
            width: 100%;
        }
        .asset-tag {
            font-size: 16px;
            font-weight: bold;
            margin: 5px 0;
        }
        .asset-id {
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        @if($logoPath)
            <img src="file://{{ $logoPath }}" class="logo" alt="Company Logo">
        @endif
        <div class="title">Asset QR Codes</div>
    </div>
    
    <div class="container">
        <div class="qr-grid">
            @foreach($qrCodes as $index => $qrCode)
                @if($index % 4 === 0 && $index > 0)
                    </div>
                    <div class="qr-grid page-break">
                @endif
                <div class="qr-item">
                    <div class="qr-code">
                        <img src="data:image/svg+xml;base64,{{ $qrCode['qrCodeDataUri'] }}" alt="QR Code" style="width: 150px; height: 150px;">
                    </div>
                    <div class="asset-info">
                        <div class="asset-tag">Tag: {{ $qrCode['asset']->asset_tag }}</div>
                        <div class="asset-id">ID: {{ $qrCode['asset']->id }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>