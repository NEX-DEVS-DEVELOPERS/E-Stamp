<?php

namespace Estamp\Controllers;

/**
 * Home Controller
 * Handles the main page and dashboard
 */
class HomeController
{
    public function index()
    {
        $data = [
            'title' => 'E-Stamp Online - Digital Stamp Issuing System',
            'page_title' => 'Welcome to E-Stamp Online',
            'user' => getCurrentUser()
        ];
        
        $this->render('home', $data);
    }
    
    public function dashboard()
    {
        if (!isLoggedIn()) {
            redirect('/login');
            return;
        }
        
        $user = getCurrentUser();
        
        $data = [
            'title' => 'Dashboard - E-Stamp Online',
            'page_title' => 'Dashboard',
            'user' => $user
        ];
        
        $this->render('dashboard', $data);
    }
    
    public function profile()
    {
        if (!isLoggedIn()) {
            redirect('/login');
            return;
        }
        
        $user = getCurrentUser();
        
        $data = [
            'title' => 'Profile - E-Stamp Online',
            'page_title' => 'Profile',
            'user' => $user
        ];
        
        $this->render('profile', $data);
    }
    
    public function updateVendorInfo()
    {
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        try {
            $userId = $_SESSION['user_id'];
            $vendorName = sanitize($_POST['vendor_name'] ?? '');
            $vendorCode = sanitize($_POST['vendor_code'] ?? '');
            $vendorLocation = sanitize($_POST['vendor_location'] ?? '');
            $vendorPhone = sanitize($_POST['vendor_phone'] ?? '');
            
            // Update vendor information in database
            $db = \Estamp\Database\Connection::getInstance();
            $sql = "UPDATE users SET 
                    vendor_name = ?, 
                    vendor_code = ?, 
                    vendor_location = ?, 
                    vendor_phone = ? 
                    WHERE id = ?";
            
            $db->query($sql, [$vendorName, $vendorCode, $vendorLocation, $vendorPhone, $userId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Vendor information updated successfully'
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error updating vendor information: ' . $e->getMessage()
            ]);
        }
    }
    
    private function render($view, $data = [])
    {
        extract($data);
        include __DIR__ . "/../../templates/header.php";
        include __DIR__ . "/../../templates/{$view}.php";
        include __DIR__ . "/../../templates/footer.php";
    }
}
