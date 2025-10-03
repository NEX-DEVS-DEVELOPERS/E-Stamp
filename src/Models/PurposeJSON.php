<?php

namespace Estamp\Models;

/**
 * Purpose Model for JSON file storage
 * Handles purpose-related operations using JSON file
 */
class PurposeJSON
{
    private $dataFile;
    private $purposes = [];
    
    public function __construct()
    {
        $this->dataFile = __DIR__ . "/../../data/purposes.json";
        $this->loadPurposes();
    }
    
    private function loadPurposes()
    {
        try {
            if (file_exists($this->dataFile)) {
                $jsonContent = file_get_contents($this->dataFile);
                $this->purposes = json_decode($jsonContent, true) ?: [];
            } else {
                $this->purposes = [];
            }
        } catch (\Exception $e) {
            error_log("Error loading purposes from JSON: " . $e->getMessage());
            $this->purposes = [];
        }
    }
    
    private function savePurposes()
    {
        try {
            $jsonContent = json_encode($this->purposes, JSON_PRETTY_PRINT);
            return file_put_contents($this->dataFile, $jsonContent) !== false;
        } catch (\Exception $e) {
            error_log("Error saving purposes to JSON: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all active purposes
     * @return array
     */
    public function getAllActive()
    {
        return array_filter($this->purposes, function($purpose) {
            return isset($purpose['is_active']) ? $purpose['is_active'] : true;
        });
    }
    
    /**
     * Get purpose by ID
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        foreach ($this->purposes as $purpose) {
            if ($purpose['id'] == $id && (isset($purpose['is_active']) ? $purpose['is_active'] : true)) {
                return $purpose;
            }
        }
        return null;
    }
    
    /**
     * Get purpose by name
     * @param string $name
     * @return array|null
     */
    public function getByName($name)
    {
        foreach ($this->purposes as $purpose) {
            if ($purpose['name'] === $name && (isset($purpose['is_active']) ? $purpose['is_active'] : true)) {
                return $purpose;
            }
        }
        return null;
    }
    
    /**
     * Add new purpose
     * @param array $data
     * @return bool
     */
    public function create($data)
    {
        try {
            $newId = 1;
            if (!empty($this->purposes)) {
                $newId = max(array_column($this->purposes, 'id')) + 1;
            }
            
            $purpose = [
                'id' => $newId,
                'name' => $data['name'],
                'denomination' => (float)$data['denomination'],
                'description' => $data['description'] ?? '',
                'is_active' => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->purposes[] = $purpose;
            return $this->savePurposes();
        } catch (\Exception $e) {
            error_log("Error creating purpose: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update purpose
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        try {
            foreach ($this->purposes as &$purpose) {
                if ($purpose['id'] == $id) {
                    $purpose['name'] = $data['name'];
                    $purpose['denomination'] = (float)$data['denomination'];
                    $purpose['description'] = $data['description'] ?? '';
                    $purpose['updated_at'] = date('Y-m-d H:i:s');
                    return $this->savePurposes();
                }
            }
            return false;
        } catch (\Exception $e) {
            error_log("Error updating purpose: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete purpose (soft delete)
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        try {
            foreach ($this->purposes as &$purpose) {
                if ($purpose['id'] == $id) {
                    $purpose['is_active'] = false;
                    $purpose['updated_at'] = date('Y-m-d H:i:s');
                    return $this->savePurposes();
                }
            }
            return false;
        } catch (\Exception $e) {
            error_log("Error deleting purpose: " . $e->getMessage());
            return false;
        }
    }
}
