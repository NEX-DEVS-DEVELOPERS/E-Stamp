<?php

namespace Estamp\Controllers;

/**
 * Stamp Controller
 * Handles stamp issuance and management
 */
class StampController
{
    public function issuance()
    {
        if (!isLoggedIn()) {
            redirect('/login');
            return;
        }
        
        $user = getCurrentUser();
        
        // Load purposes from JSON file
        $purposes = [];
        try {
            $purposeModel = new \Estamp\Models\PurposeJSON();
            $purposes = $purposeModel->getAllActive();
            
            // If no purposes found, use fallback
            if (empty($purposes)) {
                $purposes = [
                    ['id' => 1, 'name' => 'Property Registration', 'denomination' => 200.00],
                    ['id' => 2, 'name' => 'Vehicle Registration', 'denomination' => 500.00],
                    ['id' => 3, 'name' => 'Business License', 'denomination' => 1000.00],
                    ['id' => 4, 'name' => 'Legal Document', 'denomination' => 150.00],
                    ['id' => 5, 'name' => 'Other', 'denomination' => 100.00]
                ];
            }
        } catch (Exception $e) {
            error_log("Error loading purposes: " . $e->getMessage());
            // Fallback to static purposes if file fails
            $purposes = [
                ['id' => 1, 'name' => 'Property Registration', 'denomination' => 200.00],
                ['id' => 2, 'name' => 'Vehicle Registration', 'denomination' => 500.00],
                ['id' => 3, 'name' => 'Business License', 'denomination' => 1000.00],
                ['id' => 4, 'name' => 'Legal Document', 'denomination' => 150.00],
                ['id' => 5, 'name' => 'Other', 'denomination' => 100.00]
            ];
        }
        
        // Generate unique serial numbers
        $serialNumbers = [];
        try {
            $serialGenerator = new \Estamp\Models\SerialNumberGenerator();
            $serialNumbers = $serialGenerator->getAvailableSerials(4);
        } catch (Exception $e) {
            error_log("Error generating serial numbers: " . $e->getMessage());
            // Fallback serial numbers
            $serialNumbers = [
                'PB-LHR-123456789ABCDEF0',
                'PB-LHR-ABCDEF0123456789',
                'PB-LHR-FEDCBA9876543210',
                'PB-LHR-9876543210ABCDEF'
            ];
        }
        
        $data = [
            'title' => 'Low Denomination Stamp Issuance - E-Stamp Online',
            'page_title' => 'Low Denomination Stamp Issuance',
            'user' => $user,
            'purposes' => $purposes,
            'serialNumbers' => $serialNumbers
        ];
        
        $this->render('stamp-issuance', $data);
    }
    
    /**
     * Generate new serial numbers via AJAX
     */
    public function generateSerials()
    {
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }
        
        try {
            $serialGenerator = new \Estamp\Models\SerialNumberGenerator();
            $serialNumbers = $serialGenerator->getAvailableSerials(4);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'serialNumbers' => $serialNumbers
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Failed to generate serial numbers'
            ]);
        }
    }
    
    public function verify()
    {
        if (!isLoggedIn()) {
            redirect('/login');
            return;
        }
        
        $user = getCurrentUser();
        
        $data = [
            'title' => 'Verify/Re-print Stamp - E-Stamp Online',
            'page_title' => 'Verify/Re-print Stamp',
            'user' => $user
        ];
        
        $this->render('stamp-verify', $data);
    }
    
    public function reports()
    {
        if (!isLoggedIn()) {
            redirect('/login');
            return;
        }
        
        $user = getCurrentUser();
        
        $data = [
            'title' => 'View Reports - E-Stamp Online',
            'page_title' => 'View Reports',
            'user' => $user
        ];
        
        $this->render('stamp-reports', $data);
    }
    
    public function confirmation()
    {
        if (!isLoggedIn()) {
            redirect('/login');
            return;
        }
        
        $user = getCurrentUser();
        
        $data = [
            'title' => 'Confirm Issue Stamps to Citizen - E-Stamp Online',
            'page_title' => 'Confirm Issue Stamps to Citizen',
            'user' => $user
        ];
        
        $this->render('stamp-confirmation', $data);
    }

    public function saveStampIssuance()
    {
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        // Get JSON input
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
            return;
        }

        try {
            // Validate required fields
            $requiredFields = ['applicantThrough', 'applicantName', 'applicantContact', 'applicantCnic', 'applicantEmail', 'applicantAddress', 'stamps'];
            foreach ($requiredFields as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => "Missing required field: {$field}"]);
                    return;
                }
            }

            // Check if stamps array is not empty
            if (!is_array($data['stamps']) || empty($data['stamps'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'At least one stamp is required']);
                return;
            }

            // Validate serial numbers are unique
            $serialNumbers = [];
            foreach ($data['stamps'] as $stamp) {
                if (isset($stamp['serialNumber'])) {
                    if (in_array($stamp['serialNumber'], $serialNumbers)) {
                        http_response_code(400);
                        echo json_encode(['success' => false, 'message' => 'Duplicate serial numbers found']);
                        return;
                    }
                    $serialNumbers[] = $stamp['serialNumber'];
                }
            }

            // Save to database
            $stampModel = new \Estamp\Models\StampIssuance();
            $result = $stampModel->saveStampIssuance($data);

            if ($result['success']) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Stamp issuance saved successfully',
                    'stamp_issuance_id' => $result['stamp_issuance_id']
                ]);
            } else {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => $result['message']
                ]);
            }

        } catch (Exception $e) {
            error_log("Error in saveStampIssuance: " . $e->getMessage());
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'An error occurred while saving the stamp issuance'
            ]);
        }
    }

    public function searchStamp()
    {
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        // Get JSON input
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (!$data || !isset($data['searchType']) || !isset($data['searchValue'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Search type and value are required']);
            return;
        }

        try {
            $stampModel = new \Estamp\Models\StampIssuance();
            
            if ($data['searchType'] === 'serialNumber') {
                $result = $stampModel->searchBySerialNumber($data['searchValue']);
                $notFoundMessage = 'No stamp found with this serial number';
                $successMessage = 'Stamp found successfully';
            } elseif ($data['searchType'] === 'cnic') {
                $result = $stampModel->searchByCnic($data['searchValue']);
                $notFoundMessage = 'No stamp found with this CNIC number';
                $successMessage = 'Stamp found successfully';
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid search type']);
                return;
            }

            if ($result) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => $successMessage,
                    'stampIssuance' => $result
                ]);
            } else {
                http_response_code(404);
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => $notFoundMessage
                ]);
            }

        } catch (Exception $e) {
            error_log("Error in searchStamp: " . $e->getMessage());
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'An error occurred while searching for the stamp'
            ]);
        }
    }

    public function printStamp($id = null)
    {
        if (!isLoggedIn()) {
            redirect('/login');
            return;
        }

        // Get ID from query parameter if not provided in URL
        if (!$id && isset($_GET['id'])) {
            $id = $_GET['id'];
        }

        if (!$id) {
            redirect('/stamp/verify');
            return;
        }

        try {
            $stampModel = new \Estamp\Models\StampIssuance();
            $stampIssuance = $stampModel->getStampIssuanceById($id);

            if (!$stampIssuance) {
                redirect('/stamp/verify');
                return;
            }

            // Get the first stamp from the stamps data
            $stampsData = json_decode($stampIssuance['stamps_data'], true);
            if (empty($stampsData)) {
                redirect('/stamp/verify');
                return;
            }

            $firstStamp = $stampsData[0];

            // Prepare data for printing
            $printData = [
                'serialNumber' => $firstStamp['serialNumber'],
                'denomination' => $firstStamp['denomination'],
                'purpose' => $firstStamp['purpose'],
                'reason' => $firstStamp['reason'] ?? 'No reason provided',
                'applicantName' => $stampIssuance['applicant_name'],
                'applicantCnic' => $stampIssuance['applicant_cnic'],
                'applicantRelationName' => $stampIssuance['applicant_relation_name'] ?? '',
                'applicantThrough' => $stampIssuance['applicant_through'],
                'agentName' => $stampIssuance['agent_name'] ?? '',
                'applicantAddress' => $stampIssuance['applicant_address'],
                'issueDate' => date('j-M-Y g:i:s A', strtotime($stampIssuance['created_at'])),
                'validityDate' => date('j-M-Y', strtotime($stampIssuance['created_at'] . ' +7 days')),
                'amountInWords' => $this->convertNumberToWords($firstStamp['denomination'])
            ];

            // Get current user data for vendor information
            $user = getCurrentUser();

            // Generate QR code for verification
            $qrCodeService = new \Estamp\Services\QRCodeService();
            $qrCodeDataUri = $qrCodeService->generateStampQRCodeBase64($printData['serialNumber']);

            $data = [
                'title' => 'Print E-STAMP Document',
                'page_title' => 'Print E-STAMP',
                'stampData' => $printData,
                'user' => $user,
                'qrCodeDataUri' => $qrCodeDataUri
            ];

            // Render print template without header/footer
            extract($data);
            include __DIR__ . "/../../templates/stamp-print.php";

        } catch (Exception $e) {
            error_log("Error in printStamp: " . $e->getMessage());
            redirect('/stamp/verify');
        }
    }

    public function publicVerify()
    {
        // Get stamp ID from query parameter
        $stampId = $_GET['id'] ?? '';
        
        if (empty($stampId)) {
            $data = [
                'title' => 'eStamp Online Verification',
                'page_title' => 'eStamp Online Verification',
                'stampData' => null,
                'user' => null
            ];
            
            extract($data);
            include __DIR__ . "/../../templates/stamp-public-verify.php";
            return;
        }

        try {
            $stampModel = new \Estamp\Models\StampIssuance();
            
            // Search for stamp by serial number
            $stampIssuance = $stampModel->getStampIssuanceBySerialNumber($stampId);

            if (!$stampIssuance) {
                $data = [
                    'title' => 'eStamp Online Verification',
                    'page_title' => 'eStamp Online Verification',
                    'stampData' => null,
                    'user' => null
                ];
                
                extract($data);
                include __DIR__ . "/../../templates/stamp-public-verify.php";
                return;
            }

            // Get the first stamp from the stamps data
            $stampsData = json_decode($stampIssuance['stamps_data'], true);
            if (empty($stampsData)) {
                $data = [
                    'title' => 'eStamp Online Verification',
                    'page_title' => 'eStamp Online Verification',
                    'stampData' => null,
                    'user' => null
                ];
                
                extract($data);
                include __DIR__ . "/../../templates/stamp-public-verify.php";
                return;
            }

            $firstStamp = $stampsData[0];

            // Get user data for vendor information
            $user = null;
            if ($stampIssuance['user_id']) {
                try {
                    $auth = new \Estamp\Auth\DatabaseAuth();
                    $user = $auth->getUserById($stampIssuance['user_id']);
                } catch (Exception $e) {
                    // User not found, continue without vendor info
                }
            }

            // Prepare data for verification
            $verifyData = [
                'serialNumber' => $firstStamp['serialNumber'],
                'type' => 'Low Denomination',
                'denomination' => $firstStamp['denomination'],
                'purpose' => $firstStamp['purpose'],
                'reason' => $firstStamp['reason'] ?? 'No reason provided',
                'applicantName' => $stampIssuance['applicant_name'],
                'applicantCnic' => $stampIssuance['applicant_cnic'],
                'applicantRelationName' => $stampIssuance['applicant_relation_name'] ?? '',
                'applicantAddress' => $stampIssuance['applicant_address'],
                'issueDate' => date('j-M-Y g:i:s A', strtotime($stampIssuance['created_at'])),
                'validityDate' => date('j-M-Y', strtotime($stampIssuance['created_at'] . ' +7 days')),
                'amountInWords' => $this->convertNumberToWords($firstStamp['denomination'])
            ];

            $data = [
                'title' => 'eStamp Online Verification',
                'page_title' => 'eStamp Online Verification',
                'stampData' => $verifyData,
                'user' => $user
            ];

            // Render public verification template
            extract($data);
            include __DIR__ . "/../../templates/stamp-public-verify.php";

        } catch (Exception $e) {
            error_log("Error in publicVerify: " . $e->getMessage());
            
            $data = [
                'title' => 'eStamp Online Verification',
                'page_title' => 'eStamp Online Verification',
                'stampData' => null,
                'user' => null
            ];
            
            extract($data);
            include __DIR__ . "/../../templates/stamp-public-verify.php";
        }
    }


    public function getReports()
    {
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        // Get JSON input
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (!$data || !isset($data['filter_type'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Filter type is required']);
            return;
        }

        try {
            $stampModel = new \Estamp\Models\StampIssuance();
            
            if ($data['filter_type'] === 'date_filter') {
                $result = $this->getDateFilterReports($stampModel, $data);
            } elseif ($data['filter_type'] === 'cnic_search') {
                $result = $this->getCnicSearchReports($stampModel, $data);
            } elseif ($data['filter_type'] === 'serial_search') {
                $result = $this->getSerialSearchReports($stampModel, $data);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid filter type']);
                return;
            }

            if ($result['success']) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Reports retrieved successfully',
                    'reports' => $result['reports']
                ]);
            } else {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => $result['message']
                ]);
            }

        } catch (Exception $e) {
            error_log("Error in getReports: " . $e->getMessage());
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'An error occurred while retrieving reports'
            ]);
        }
    }

    private function getDateFilterReports($stampModel, $data)
    {
        if (!isset($data['start_date']) || !isset($data['end_date'])) {
            return ['success' => false, 'message' => 'Start date and end date are required'];
        }

        // Validate date range (max 7 days)
        $startDate = new \DateTime($data['start_date']);
        $endDate = new \DateTime($data['end_date']);
        $interval = $startDate->diff($endDate);
        
        if ($interval->days > 7) {
            return ['success' => false, 'message' => 'Date range cannot be more than 7 days (1 week)'];
        }

        if ($startDate > $endDate) {
            return ['success' => false, 'message' => 'Start date cannot be greater than end date'];
        }

        $reports = $stampModel->getReportsByDateRange($data['start_date'], $data['end_date']);
        
        return [
            'success' => true,
            'reports' => $this->formatReportsData($reports)
        ];
    }

    private function getCnicSearchReports($stampModel, $data)
    {
        if (!isset($data['cnic']) || empty($data['cnic'])) {
            return ['success' => false, 'message' => 'CNIC is required'];
        }

        $reports = $stampModel->getReportsByCnic($data['cnic']);
        
        return [
            'success' => true,
            'reports' => $this->formatReportsData($reports)
        ];
    }

    private function getSerialSearchReports($stampModel, $data)
    {
        if (!isset($data['serial']) || empty($data['serial'])) {
            return ['success' => false, 'message' => 'Serial number is required'];
        }

        $reports = $stampModel->getReportsBySerial($data['serial']);
        
        return [
            'success' => true,
            'reports' => $this->formatReportsData($reports)
        ];
    }

    private function formatReportsData($reports)
    {
        $formattedReports = [];
        
        foreach ($reports as $report) {
            // Parse stamps data from JSON
            $stampsData = json_decode($report['stamps_data'], true);
            
            foreach ($stampsData as $stamp) {
                $formattedReports[] = [
                    'denomination' => $stamp['denomination'],
                    'serial_number' => $stamp['serialNumber'],
                    'purpose' => $stamp['purpose'],
                    'person_name' => $report['applicant_name'],
                    'person_cnic' => $report['applicant_cnic'],
                    'contact' => $report['applicant_contact'],
                    'user_name' => $report['user_name'] ?? 'Unknown',
                    'date_time' => $report['created_at']
                ];
            }
        }
        
        return $formattedReports;
    }

    private function convertNumberToWords($number)
    {
        $ones = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
            'Seventeen', 'Eighteen', 'Nineteen'
        ];
        
        $tens = [
            '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'
        ];
        
        $number = (int)$number;
        
        if ($number == 0) {
            return 'Zero';
        }
        
        if ($number < 20) {
            return $ones[$number];
        }
        
        if ($number < 100) {
            $tensDigit = floor($number / 10);
            $onesDigit = $number % 10;
            $result = $tens[$tensDigit];
            if ($onesDigit > 0) {
                $result .= ' ' . $ones[$onesDigit];
            }
            return $result;
        }
        
        if ($number < 1000) {
            $hundreds = floor($number / 100);
            $remainder = $number % 100;
            $result = $ones[$hundreds] . ' Hundred';
            if ($remainder > 0) {
                $result .= ' ' . $this->convertNumberToWords($remainder);
            }
            return $result;
        }
        
        // For amounts over 1000, we'll keep it simple
        return $number . ' Rupees Only';
    }
    
    private function render($view, $data = [])
    {
        extract($data);
        include __DIR__ . "/../../templates/header.php";
        include __DIR__ . "/../../templates/{$view}.php";
        include __DIR__ . "/../../templates/footer.php";
    }
}
