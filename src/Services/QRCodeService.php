<?php

namespace Estamp\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class QRCodeService
{
    private $baseUrl;
    
    public function __construct()
    {
        // Get the base URL from the current request
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
        $this->baseUrl = $protocol . '://' . $host;
    }
    
    /**
     * Generate QR code for stamp verification
     */
    public function generateStampQRCode($serialNumber)
    {
        $verifyUrl = $this->baseUrl . '/Stamp_Receipt?id=' . urlencode($serialNumber);
        
        // Create QR code using Builder
        $result = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $verifyUrl,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 200,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );
        
        return $result->build()->getDataUri();
    }
    
    /**
     * Generate QR code as base64 string for embedding in HTML
     */
    public function generateStampQRCodeBase64($serialNumber)
    {
        $verifyUrl = $this->baseUrl . '/Stamp_Receipt?id=' . urlencode($serialNumber);
        
        // Create QR code using Builder
        $result = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $verifyUrl,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 120, // Smaller size for print
            margin: 5,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );
        
        return 'data:image/png;base64,' . base64_encode($result->build()->getString());
    }
    
    /**
     * Generate QR code and save to file
     */
    public function generateStampQRCodeFile($serialNumber, $filePath)
    {
        $verifyUrl = $this->baseUrl . '/Stamp_Receipt?id=' . urlencode($serialNumber);
        
        // Create QR code using Builder
        $result = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $verifyUrl,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 200,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );
        
        // Save to file
        file_put_contents($filePath, $result->build()->getString());
        
        return $filePath;
    }
}
