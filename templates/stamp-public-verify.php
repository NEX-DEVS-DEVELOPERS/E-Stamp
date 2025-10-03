<?php
$title = 'eStamp Online Verification';
$page_title = 'eStamp Online Verification';
$description = 'Verify eStamp authenticity';

// Generate QR code for this verification page if we have stamp data
$qrCodeDataUri = null;
if (isset($stampData) && $stampData) {
    $qrCodeService = new \Estamp\Services\QRCodeService();
    $currentUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . 
                  '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    $qrCodeDataUri = $qrCodeService->generateStampQRCodeBase64($stampData['serialNumber']);
}
?>

<?php include __DIR__ . '/header.php'; ?>

<style>
    .verification-container {
        background: white;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        max-width: 800px;
        margin: 0 auto;
    }
    
    .content-header {
        padding: 30px 30px 20px 30px;
        border-bottom: 1px solid #eee;
    }
    
    .content-header h2 {
        font-size: 20px;
        font-weight: normal;
        color: #333;
        margin: 0;
    }
    
    .stamp-details {
        padding: 0;
    }
    
    .details-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .details-table tr {
        border-bottom: 1px solid #eee;
    }
    
    .details-table tr:last-child {
        border-bottom: none;
    }
    
    .details-table td {
        padding: 15px 30px;
        vertical-align: top;
    }
    
    
    .detail-label {
        font-weight: bold;
        color: #333;
        width: 200px;
    }
    
    .detail-value {
        color: #555;
        word-break: break-word;
    }
    
    @media (max-width: 768px) {
        .details-table td {
            padding: 10px 15px;
            display: block;
        }
        
        .detail-label {
            width: 100%;
            margin-bottom: 5px;
        }
    }
</style>

<div class="verification-container">
    <div class="content-header">
        <h2>eStamp Online Verification</h2>
    </div>
    
    <?php if (isset($stampData) && $stampData && $qrCodeDataUri): ?>
    <div style="text-align: center; padding: 20px; border-bottom: 1px solid #eee;">
        <img src="<?php echo $qrCodeDataUri; ?>" alt="QR Code for <?php echo htmlspecialchars($stampData['serialNumber']); ?>" style="max-width: 150px; height: auto;">
        <div style="font-size: 12px; color: #666; margin-top: 10px;">
            Scan this QR code to verify this stamp
        </div>
    </div>
    <?php endif; ?>
    
    <div class="stamp-details">
        <?php if (isset($stampData) && $stampData): ?>
            <table class="details-table">
                <tr>
                    <td class="detail-label">eStamp ID:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['serialNumber'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td class="detail-label">Type:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['type'] ?? 'Low Denomination'); ?></td>
                </tr>
                <tr>
                    <td class="detail-label">Amount:</td>
                    <td class="detail-value">Rs <?php echo number_format($stampData['denomination'] ?? 0, 0); ?>/-</td>
                </tr>
                <tr>
                    <td class="detail-label">Description:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['purpose'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td class="detail-label">Applicant:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['applicantName'] ?? ''); ?> [<?php echo htmlspecialchars($stampData['applicantCnic'] ?? ''); ?>]</td>
                </tr>
                <tr>
                    <td class="detail-label">S/O:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['applicantRelationName'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td class="detail-label">Address:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['applicantAddress'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td class="detail-label">Issue Date:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['issueDate'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td class="detail-label">Delisted on/Validity:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['validityDate'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td class="detail-label">Amount in Words:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['amountInWords'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td class="detail-label">Reason:</td>
                    <td class="detail-value"><?php echo htmlspecialchars($stampData['reason'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td class="detail-label">Vendor Information:</td>
                    <td class="detail-value">
                        <?php 
                        $vendorInfo = [];
                        if (!empty($user['vendor_name'])) $vendorInfo[] = htmlspecialchars($user['vendor_name']);
                        if (!empty($user['vendor_code'])) $vendorInfo[] = htmlspecialchars($user['vendor_code']);
                        if (!empty($user['vendor_location'])) $vendorInfo[] = htmlspecialchars($user['vendor_location']);
                        
                        if (!empty($vendorInfo)) {
                            echo implode(' | ', $vendorInfo);
                        } else {
                            echo 'Vendor information not available';
                        }
                        ?>
                    </td>
                </tr>
            </table>
        <?php else: ?>
            <div style="padding: 30px; text-align: center; color: #666;">
                <p>The eStamp ID you provided could not be found or verified.</p>
                <p>Please check the eStamp ID and try again.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
