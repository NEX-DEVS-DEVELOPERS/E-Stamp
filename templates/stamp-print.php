<?php
// Print E-STAMP Document
$page_title = $page_title ?? 'Print E-STAMP';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-STAMP Document</title>
    <style>
        @page {
            size: A4;
            margin: 0.5in;
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: white;
            color: #000;
        }
        
        .print-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            background: white;
            position: relative;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 36px;
            font-weight: bold;
            margin: 0;
            color: #000;
            letter-spacing: 2px;
        }
        
        .document-content {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .left-section {
            width: 60%;
        }
        
        .right-section {
            width: 35%;
            text-align: center;
        }
        
        .barcode {
            margin-bottom: 20px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.2;
        }
        
        .id-section {
            margin-bottom: 20px;
        }
        
        .id-item {
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .id-label {
            font-weight: bold;
            display: inline-block;
            width: 60px;
        }
        
        .qr-section {
            margin-bottom: 20px;
        }
        
        .qr-code {
            width: 120px;
            height: 120px;
            border: 1px solid #000;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            text-align: center;
        }
        
        .qr-text {
            font-size: 10px;
            color: #666;
        }
        
        .details-section {
            margin-top: 30px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            font-size: 14px;
        }
        
        .detail-label {
            font-weight: bold;
            width: 140px;
            flex-shrink: 0;
        }
        
        .detail-value {
            flex: 1;
        }
        
        .urdu-note {
            margin-top: 40px;
            padding: 15px;
            border: 2px solid #000;
            background: #f9f9f9;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .urdu-text {
            direction: rtl;
            text-align: right;
            font-family: 'Arial Unicode MS', 'Tahoma', sans-serif;
        }
        
        .english-translation {
            margin-top: 10px;
            font-style: italic;
            color: #666;
        }
        
        .print-actions {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 1000;
        }
        
        .btn-print, .btn-close {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s ease;
        }
        
        .btn-print {
            background: #4caf50;
            color: white;
        }
        
        .btn-print:hover {
            background: #45a049;
        }
        
        .btn-close {
            background: #6c757d;
            color: white;
        }
        
        .btn-close:hover {
            background: #5a6268;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .print-container {
                max-width: none;
                width: 100%;
            }
            
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- Header -->
        <div class="header">
            <h1>E-STAMP</h1>
        </div>
        
        <!-- Document Content -->
        <div class="document-content">
            <!-- Left Section -->
            <div class="left-section">
                <!-- Barcode -->
                <div class="barcode">
                    ||| || || |||| || || |||| || || |||| || || |||| || || |||| ||
                </div>
                
                <!-- ID Information -->
                <div class="id-section">
                    <div class="id-item">
                        <span class="id-label">ID:</span>
                        <span id="stamp-id"><?php echo htmlspecialchars($stampData['serialNumber'] ?? ''); ?></span>
                    </div>
                    <div class="id-item">
                        <span class="id-label">Type:</span>
                        <span>Low Denomination</span>
                    </div>
                    <div class="id-item">
                        <span class="id-label">Amount:</span>
                        <span>Rs <?php echo number_format($stampData['denomination'] ?? 0, 0); ?>/-</span>
                    </div>
                </div>
            </div>
            
            <!-- Right Section -->
            <div class="right-section">
                <!-- QR Code -->
                <div class="qr-section">
                    <div class="qr-code" id="qr-code">
                        <!-- QR Code will be generated here -->
                        <div style="font-size: 8px;">
                            QR CODE<br>
                            <?php echo htmlspecialchars($stampData['serialNumber'] ?? ''); ?>
                        </div>
                    </div>
                    <div class="qr-text">Scan for online verification</div>
                </div>
            </div>
        </div>
        
        <!-- Details Section -->
        <div class="details-section">
            <div class="detail-row">
                <span class="detail-label">Description:</span>
                <span class="detail-value"><?php echo htmlspecialchars($stampData['purpose'] ?? ''); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Applicant:</span>
                <span class="detail-value"><?php echo htmlspecialchars($stampData['applicantName'] ?? ''); ?> [<?php echo htmlspecialchars($stampData['applicantCnic'] ?? ''); ?>]</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">S/O:</span>
                <span class="detail-value"><?php echo htmlspecialchars($stampData['applicantRelationName'] ?? ''); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Agent:</span>
                <span class="detail-value"><?php echo $stampData['applicantThrough'] === 'agent' ? htmlspecialchars($stampData['agentName'] ?? '') : 'Self'; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Address:</span>
                <span class="detail-value"><?php echo htmlspecialchars($stampData['applicantAddress'] ?? ''); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Issue Date:</span>
                <span class="detail-value"><?php echo htmlspecialchars($stampData['issueDate'] ?? ''); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Delisted On/Validity:</span>
                <span class="detail-value"><?php echo htmlspecialchars($stampData['validityDate'] ?? ''); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Amount in Words:</span>
                <span class="detail-value"><?php echo htmlspecialchars($stampData['amountInWords'] ?? ''); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Reason:</span>
                <span class="detail-value"><?php echo htmlspecialchars($stampData['reason'] ?? ''); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Vendor Information:</span>
                <span class="detail-value">
                    <?php 
                    $vendorInfo = [];
                    if (!empty($user['vendor_name'])) $vendorInfo[] = htmlspecialchars($user['vendor_name']);
                    if (!empty($user['vendor_code'])) $vendorInfo[] = htmlspecialchars($user['vendor_code']);
                    if (!empty($user['vendor_location'])) $vendorInfo[] = htmlspecialchars($user['vendor_location']);
                    
                    if (!empty($vendorInfo)) {
                        echo implode(' | ', $vendorInfo);
                    } else {
                        echo 'Vendor information not set';
                    }
                    ?>
                </span>
            </div>
        </div>
        
        <!-- Urdu Note -->
        <div class="urdu-note">
            <div class="urdu-text">
                نوٹ : یہ ٹرانزیکشن تاریخ اجرا سے سات دنوں تک کے لیے قابل استعمال ہے۔ ای اسٹامپ کی تصدیق بذریعہ ویب سائٹ کیوار کوڈ سے کی جا سکتی ہے۔
            </div>
            <div class="english-translation">
                Note: This transaction is valid for seven days from the issue date. The e-stamp can be verified through the website using the QR code.
            </div>
        </div>
        
        <!-- Print Buttons -->
        <div class="print-actions no-print">
            <button type="button" class="btn-print" onclick="window.print()">
                <i class="fas fa-print"></i>
                <span>PRINT DOCUMENT</span>
            </button>
            <button type="button" class="btn-close" onclick="window.close()">
                <i class="fas fa-times"></i>
                <span>CLOSE</span>
            </button>
        </div>
    </div>
    
    <script>
        // Generate QR code when page loads
        window.onload = function() {
            generateQRCode();
        };
        
        function generateQRCode() {
            // QR code is now generated server-side and embedded as base64
            const qrContainer = document.getElementById('qr-code');
            const serialNumber = '<?php echo htmlspecialchars($stampData['serialNumber'] ?? ''); ?>';
            const baseUrl = window.location.origin;
            
            // Display the QR code image
            qrContainer.innerHTML = `
                <div style="text-align: center;">
                    <img src="<?php echo $qrCodeDataUri; ?>" alt="QR Code for ${serialNumber}" style="max-width: 100%; height: auto;">
                    <div style="font-size: 6px; color: #666; margin-top: 5px;">
                        ${serialNumber}<br>
                        Verify: ${baseUrl}/Stamp_Receipt
                    </div>
                </div>
            `;
        }
        
        // Handle print events
        window.addEventListener('beforeprint', function() {
            // Ensure all content is ready for printing
            document.body.style.visibility = 'visible';
        });
    </script>
</body>
</html>
