@extends('employee.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">QR Code Scanner</h1>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-gray-600 mb-6">Use your camera to scan an asset's QR code to view its details.</p>
            
            <div id="reader" width="800" height="600" style="width:100%; max-width: 800px; height: 600px; margin: 0 auto; border: 2px solid #e5e7eb; border-radius: 8px;"></div>
            <div id="result" class="mt-4 text-center text-lg text-green-600 font-semibold" style="display: none;"></div>
            <div id="error" class="mt-4 text-center text-red-600" style="display: none;"></div>
            
            <div class="mt-6 text-center">
                <button id="startButton" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition">
                    Start Camera
                </button>
                <button id="stopButton" class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg ml-2 transition" style="display: none;">
                    Stop Camera
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Include the html5-qrcode library -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        const scanner = new Html5Qrcode("reader");
        const startButton = document.getElementById('startButton');
        const stopButton = document.getElementById('stopButton');
        const resultDiv = document.getElementById('result');
        const errorDiv = document.getElementById('error');
        let scanCompleted = false; // Flag to prevent multiple scans
        
        startButton.addEventListener('click', function () {
            if (scanner.getState() === Html5QrcodeScannerState.NOT_STARTED) {
                scanCompleted = false; // Reset the flag when starting a new scan session
                
                const config = {
                    fps: 10,
                    qrbox: { width: 400, height: 400 }
                };

                scanner.start(
                    { facingMode: "environment" }, // Prefer rear camera
                    config,
                    (decodedText, decodedResult) => {
                        // Success callback - only process if not already completed
                        if (!scanCompleted) {
                            scanCompleted = true; // Set flag to prevent further scans
                            
                            resultDiv.style.display = 'block';
                            resultDiv.textContent = 'Asset found! Redirecting...';
                            errorDiv.style.display = 'none';
                            
                            // Stop the scanner after successful scan
                            if (scanner.getState() !== Html5QrcodeScannerState.NOT_STARTED) {
                                scanner.stop().then(() => {
                                    console.log("Scanner stopped after successful scan");
                                }).catch((err) => {
                                    console.error("Failed to stop scanner: ", err);
                                });
                            }
                            
                            // Redirect to asset details page after a short delay
                            setTimeout(() => {
                                window.location.href = decodedText;
                            }, 1500);
                        }
                    },
                    (errorMessage) => {
                        // Error callback - typically used for debugging
                        console.log(errorMessage);
                    }
                ).catch((err) => {
                    errorDiv.style.display = 'block';
                    errorDiv.textContent = 'Could not start camera: ' + err;
                    console.error(err);
                });

                startButton.style.display = 'none';
                stopButton.style.display = 'inline-block';
            }
        });

        stopButton.addEventListener('click', function () {
            scanner.stop().then(() => {
                // Success, camera stopped
                startButton.style.display = 'inline-block';
                stopButton.style.display = 'none';
                resultDiv.style.display = 'none';
                errorDiv.style.display = 'none';
                scanCompleted = false; // Reset the flag to allow new scans
            }).catch((err) => {
                console.error('Failed to stop camera: ', err);
            });
        });
    });
</script>
@endsection