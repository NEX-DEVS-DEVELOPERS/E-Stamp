<?php

namespace Estamp\Models;

use Estamp\Database\Connection;
use PDO;
use Exception;

class StampIssuance
{
    private $db;

    public function __construct()
    {
        $this->db = Connection::getInstance();
    }

    /**
     * Save stamp issuance record
     */
    public function saveStampIssuance($data)
    {
        try {
            $this->db->beginTransaction();

            // Calculate total amount
            $totalAmount = 0;
            foreach ($data['stamps'] as $stamp) {
                $totalAmount += floatval($stamp['denomination']);
            }

            // Get current user ID
            $currentUser = getCurrentUser();
            if (!$currentUser) {
                throw new Exception('User not authenticated');
            }
            $userId = $currentUser['id'];

            // Prepare stamp issuance data
            $stampIssuanceData = [
                'user_id' => $userId,
                'applicant_through' => $data['applicantThrough'],
                'applicant_name' => $data['applicantName'],
                'applicant_contact' => $data['applicantContact'],
                'applicant_cnic' => $data['applicantCnic'],
                'applicant_email' => $data['applicantEmail'],
                'applicant_address' => $data['applicantAddress'],
                'applicant_relation' => $data['applicantRelation'] ?? null,
                'applicant_relation_name' => $data['applicantRelationName'] ?? null,
                'agent_name' => $data['agentName'] ?? null,
                'agent_contact' => $data['agentContact'] ?? null,
                'agent_cnic' => $data['agentCnic'] ?? null,
                'agent_email' => $data['agentEmail'] ?? null,
                'stamps_data' => json_encode($data['stamps']),
                'total_amount' => $totalAmount,
                'status' => 'pending'
            ];

            // Insert stamp issuance record
            $sql = "INSERT INTO stamp_issuances (
                user_id, applicant_through, applicant_name, applicant_contact, applicant_cnic, 
                applicant_email, applicant_address, applicant_relation, applicant_relation_name,
                agent_name, agent_contact, agent_cnic, agent_email,
                stamps_data, total_amount, status
            ) VALUES (
                :user_id, :applicant_through, :applicant_name, :applicant_contact, :applicant_cnic,
                :applicant_email, :applicant_address, :applicant_relation, :applicant_relation_name,
                :agent_name, :agent_contact, :agent_cnic, :agent_email,
                :stamps_data, :total_amount, :status
            )";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($stampIssuanceData);
            $stampIssuanceId = $this->db->lastInsertId();

            // Insert individual stamp details
            foreach ($data['stamps'] as $stamp) {
                $stampDetailData = [
                    'stamp_issuance_id' => $stampIssuanceId,
                    'serial_number' => $stamp['serialNumber'],
                    'denomination' => $stamp['denomination'],
                    'purpose' => $stamp['purpose'],
                    'reason' => $stamp['reason'] ?? 'No reason provided',
                    'status' => 'issued'
                ];

                $sql = "INSERT INTO stamp_details (
                    stamp_issuance_id, serial_number, denomination, purpose, reason, status
                ) VALUES (
                    :stamp_issuance_id, :serial_number, :denomination, :purpose, :reason, :status
                )";

                $stmt = $this->db->prepare($sql);
                $stmt->execute($stampDetailData);
            }

            $this->db->commit();
            return [
                'success' => true,
                'stamp_issuance_id' => $stampIssuanceId,
                'message' => 'Stamp issuance record saved successfully'
            ];

        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Error saving stamp issuance: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to save stamp issuance record'
            ];
        }
    }

    /**
     * Get stamp issuance by ID
     */
    public function getStampIssuanceById($id)
    {
        try {
            $sql = "SELECT * FROM stamp_issuances WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error getting stamp issuance: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get stamp details by issuance ID
     */
    public function getStampDetailsByIssuanceId($stampIssuanceId)
    {
        try {
            $sql = "SELECT * FROM stamp_details WHERE stamp_issuance_id = :stamp_issuance_id ORDER BY id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['stamp_issuance_id' => $stampIssuanceId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error getting stamp details: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all stamp issuances with pagination
     */
    public function getAllStampIssuances($limit = 20, $offset = 0)
    {
        try {
            $sql = "SELECT * FROM stamp_issuances ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error getting all stamp issuances: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update stamp issuance status
     */
    public function updateStatus($id, $status)
    {
        try {
            $sql = "UPDATE stamp_issuances SET status = :status WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id' => $id,
                'status' => $status
            ]);
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log("Error updating stamp issuance status: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if serial number is already used
     */
    public function isSerialNumberUsed($serialNumber)
    {
        try {
            $sql = "SELECT COUNT(*) FROM stamp_details WHERE serial_number = :serial_number";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['serial_number' => $serialNumber]);
            return $stmt->fetchColumn() > 0;
        } catch (Exception $e) {
            error_log("Error checking serial number: " . $e->getMessage());
            return true; // Assume used if error occurs
        }
    }

    /**
     * Search stamp issuance by serial number
     */
    public function searchBySerialNumber($serialNumber)
    {
        try {
            // Get current user
            $currentUser = getCurrentUser();
            if (!$currentUser) {
                return false;
            }
            
            $isAdmin = $currentUser['username'] === 'admin';
            
            // First, find the stamp detail with the serial number
            $sql = "SELECT sd.stamp_issuance_id FROM stamp_details sd 
                    INNER JOIN stamp_issuances si ON sd.stamp_issuance_id = si.id 
                    WHERE sd.serial_number = :serial_number";
            
            // Add user filter if not admin
            if (!$isAdmin) {
                $sql .= " AND si.user_id = :user_id";
            }
            
            $stmt = $this->db->prepare($sql);
            $params = ['serial_number' => $serialNumber];
            
            if (!$isAdmin) {
                $params['user_id'] = $currentUser['id'];
            }
            
            $stmt->execute($params);
            $stampIssuanceId = $stmt->fetchColumn();

            if (!$stampIssuanceId) {
                return false;
            }

            // Get the full stamp issuance record
            $stampIssuance = $this->getStampIssuanceById($stampIssuanceId);
            if (!$stampIssuance) {
                return false;
            }

            // Get all stamp details for this issuance
            $stampDetails = $this->getStampDetailsByIssuanceId($stampIssuanceId);

            // Parse the stamps data from JSON and merge with stamp details
            $stampsData = json_decode($stampIssuance['stamps_data'], true);
            
            // Add stamp details information to each stamp
            foreach ($stampsData as &$stamp) {
                // Find matching stamp detail
                foreach ($stampDetails as $detail) {
                    if ($detail['serial_number'] === $stamp['serialNumber']) {
                        $stamp['status'] = $detail['status'];
                        $stamp['issued_at'] = $detail['issued_at'];
                        break;
                    }
                }
            }

            // Add stamps array to the result
            $stampIssuance['stamps'] = $stampsData;

            return $stampIssuance;

        } catch (Exception $e) {
            error_log("Error searching by serial number: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Search stamp issuance by CNIC number
     */
    public function searchByCnic($cnic)
    {
        try {
            // Get current user
            $currentUser = getCurrentUser();
            if (!$currentUser) {
                return false;
            }
            
            $isAdmin = $currentUser['username'] === 'admin';
            
            // Normalize CNIC format (remove dashes if present)
            $normalizedCnic = preg_replace('/[^0-9]/', '', $cnic);
            
            // Search for stamp issuance by applicant CNIC (both formats)
            $sql = "SELECT * FROM stamp_issuances WHERE 
                    (applicant_cnic = :cnic_original OR REPLACE(applicant_cnic, '-', '') = :cnic_normalized)";
            
            // Add user filter if not admin
            if (!$isAdmin) {
                $sql .= " AND user_id = :user_id";
            }
            
            $sql .= " ORDER BY created_at DESC LIMIT 1";
            
            $stmt = $this->db->prepare($sql);
            $params = [
                'cnic_original' => $cnic,
                'cnic_normalized' => $normalizedCnic
            ];
            
            if (!$isAdmin) {
                $params['user_id'] = $currentUser['id'];
            }
            
            $stmt->execute($params);
            $stampIssuance = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$stampIssuance) {
                return false;
            }

            // Get all stamp details for this issuance
            $stampDetails = $this->getStampDetailsByIssuanceId($stampIssuance['id']);

            // Parse the stamps data from JSON and merge with stamp details
            $stampsData = json_decode($stampIssuance['stamps_data'], true);
            
            // Add stamp details information to each stamp
            foreach ($stampsData as &$stamp) {
                // Find matching stamp detail
                foreach ($stampDetails as $detail) {
                    if ($detail['serial_number'] === $stamp['serialNumber']) {
                        $stamp['status'] = $detail['status'];
                        $stamp['issued_at'] = $detail['issued_at'];
                        break;
                    }
                }
            }

            // Add stamps array to the result
            $stampIssuance['stamps'] = $stampsData;

            return $stampIssuance;

        } catch (Exception $e) {
            error_log("Error searching by CNIC: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get reports by date range
     */
    public function getReportsByDateRange($startDate, $endDate, $userId = null)
    {
        try {
            $currentUser = getCurrentUser();
            $isAdmin = $currentUser && $currentUser['username'] === 'admin';
            
            // If no userId provided, use current user's ID (unless admin)
            if ($userId === null) {
                $userId = $isAdmin ? null : $currentUser['id'];
            }
            
            $sql = "SELECT si.*, u.fullname as user_name FROM stamp_issuances si 
                    LEFT JOIN users u ON si.user_id = u.id
                    WHERE DATE(si.created_at) BETWEEN :start_date AND :end_date";
            
            $params = [
                'start_date' => $startDate,
                'end_date' => $endDate
            ];
            
            // Add user filter if not admin or specific user requested
            if (!$isAdmin && $userId !== null) {
                $sql .= " AND si.user_id = :user_id";
                $params['user_id'] = $userId;
            }
            
            $sql .= " ORDER BY si.created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error getting reports by date range: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get reports by CNIC
     */
    public function getReportsByCnic($cnic, $userId = null)
    {
        try {
            $currentUser = getCurrentUser();
            $isAdmin = $currentUser && $currentUser['username'] === 'admin';
            
            // If no userId provided, use current user's ID (unless admin)
            if ($userId === null) {
                $userId = $isAdmin ? null : $currentUser['id'];
            }
            
            // Normalize CNIC format (remove dashes if present)
            $normalizedCnic = preg_replace('/[^0-9]/', '', $cnic);
            
            $sql = "SELECT si.*, u.fullname as user_name FROM stamp_issuances si 
                    LEFT JOIN users u ON si.user_id = u.id
                    WHERE (si.applicant_cnic = :cnic_original OR REPLACE(si.applicant_cnic, '-', '') = :cnic_normalized)";
            
            $params = [
                'cnic_original' => $cnic,
                'cnic_normalized' => $normalizedCnic
            ];
            
            // Add user filter if not admin or specific user requested
            if (!$isAdmin && $userId !== null) {
                $sql .= " AND si.user_id = :user_id";
                $params['user_id'] = $userId;
            }
            
            $sql .= " ORDER BY si.created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error getting reports by CNIC: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get reports by serial number
     */
    public function getReportsBySerial($serialNumber, $userId = null)
    {
        try {
            $currentUser = getCurrentUser();
            $isAdmin = $currentUser && $currentUser['username'] === 'admin';
            
            // If no userId provided, use current user's ID (unless admin)
            if ($userId === null) {
                $userId = $isAdmin ? null : $currentUser['id'];
            }
            
            // First, find the stamp detail with the serial number
            $sql = "SELECT sd.stamp_issuance_id FROM stamp_details sd 
                    INNER JOIN stamp_issuances si ON sd.stamp_issuance_id = si.id
                    WHERE sd.serial_number = :serial_number";
            
            $params = ['serial_number' => $serialNumber];
            
            // Add user filter if not admin or specific user requested
            if (!$isAdmin && $userId !== null) {
                $sql .= " AND si.user_id = :user_id";
                $params['user_id'] = $userId;
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $stampIssuanceId = $stmt->fetchColumn();

            if (!$stampIssuanceId) {
                return [];
            }

            // Get the full stamp issuance record with user info
            $sql = "SELECT si.*, u.fullname as user_name FROM stamp_issuances si 
                    LEFT JOIN users u ON si.user_id = u.id
                    WHERE si.id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $stampIssuanceId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result ? [$result] : [];
        } catch (Exception $e) {
            error_log("Error getting reports by serial: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get stamp issuance by serial number for public verification
     */
    public function getStampIssuanceBySerialNumber($serialNumber)
    {
        try {
            // First, find the stamp detail with the serial number
            $sql = "SELECT sd.stamp_issuance_id FROM stamp_details sd 
                    WHERE sd.serial_number = :serial_number";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['serial_number' => $serialNumber]);
            $stampDetail = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$stampDetail) {
                return null;
            }
            
            // Get the full stamp issuance record
            $sql = "SELECT * FROM stamp_issuances WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $stampDetail['stamp_issuance_id']]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error getting stamp issuance by serial number: " . $e->getMessage());
            return null;
        }
    }
}
