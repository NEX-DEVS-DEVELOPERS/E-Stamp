<?php

namespace Estamp\Models;

use Exception;

class StampIssuanceFile
{
    private $dataFile;
    private $usedSerialsFile;

    public function __construct()
    {
        $this->dataFile = __DIR__ . '/../../data/stamp_issuances.json';
        $this->usedSerialsFile = __DIR__ . '/../../data/used_serials.json';
        
        // Ensure data directory exists
        $dataDir = dirname($this->dataFile);
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }
        
        // Initialize files if they don't exist
        $this->initializeFiles();
    }

    private function initializeFiles()
    {
        if (!file_exists($this->dataFile)) {
            file_put_contents($this->dataFile, json_encode([]));
        }
        
        if (!file_exists($this->usedSerialsFile)) {
            file_put_contents($this->usedSerialsFile, json_encode([]));
        }
    }

    /**
     * Save stamp issuance record
     */
    public function saveStampIssuance($data)
    {
        try {
            // Get existing data
            $existingData = $this->loadData();
            $usedSerials = $this->loadUsedSerials();

            // Generate unique ID
            $stampIssuanceId = $this->generateUniqueId();
            
            // Calculate total amount
            $totalAmount = 0;
            foreach ($data['stamps'] as $stamp) {
                $totalAmount += floatval($stamp['denomination']);
                
                // Check if serial number is already used
                if (in_array($stamp['serialNumber'], $usedSerials)) {
                    return [
                        'success' => false,
                        'message' => 'Serial number ' . $stamp['serialNumber'] . ' is already used'
                    ];
                }
                
                // Add serial to used list
                $usedSerials[] = $stamp['serialNumber'];
            }

            // Prepare stamp issuance data
            $stampIssuanceData = [
                'id' => $stampIssuanceId,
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
                'stamps' => $data['stamps'],
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Add to existing data
            $existingData[] = $stampIssuanceData;

            // Save data
            if ($this->saveData($existingData) && $this->saveUsedSerials($usedSerials)) {
                return [
                    'success' => true,
                    'stamp_issuance_id' => $stampIssuanceId,
                    'message' => 'Stamp issuance record saved successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to save stamp issuance record'
                ];
            }

        } catch (Exception $e) {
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
            $data = $this->loadData();
            foreach ($data as $record) {
                if ($record['id'] == $id) {
                    return $record;
                }
            }
            return false;
        } catch (Exception $e) {
            error_log("Error getting stamp issuance: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all stamp issuances
     */
    public function getAllStampIssuances($limit = 20, $offset = 0)
    {
        try {
            $data = $this->loadData();
            
            // Sort by created_at descending
            usort($data, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            
            // Apply pagination
            return array_slice($data, $offset, $limit);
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
            $data = $this->loadData();
            $updated = false;
            
            for ($i = 0; $i < count($data); $i++) {
                if ($data[$i]['id'] == $id) {
                    $data[$i]['status'] = $status;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $updated = true;
                    break;
                }
            }
            
            if ($updated) {
                return $this->saveData($data);
            }
            
            return false;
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
            $usedSerials = $this->loadUsedSerials();
            return in_array($serialNumber, $usedSerials);
        } catch (Exception $e) {
            error_log("Error checking serial number: " . $e->getMessage());
            return true; // Assume used if error occurs
        }
    }

    /**
     * Load data from file
     */
    private function loadData()
    {
        $content = file_get_contents($this->dataFile);
        return json_decode($content, true) ?: [];
    }

    /**
     * Save data to file
     */
    private function saveData($data)
    {
        return file_put_contents($this->dataFile, json_encode($data, JSON_PRETTY_PRINT)) !== false;
    }

    /**
     * Load used serials from file
     */
    private function loadUsedSerials()
    {
        $content = file_get_contents($this->usedSerialsFile);
        return json_decode($content, true) ?: [];
    }

    /**
     * Save used serials to file
     */
    private function saveUsedSerials($serials)
    {
        return file_put_contents($this->usedSerialsFile, json_encode($serials, JSON_PRETTY_PRINT)) !== false;
    }

    /**
     * Generate unique ID
     */
    private function generateUniqueId()
    {
        return 'STAMP-' . date('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    }
}
