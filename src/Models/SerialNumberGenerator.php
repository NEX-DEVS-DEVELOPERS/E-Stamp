<?php

namespace Estamp\Models;

/**
 * Serial Number Generator
 * Generates unique serial numbers for stamps
 */
class SerialNumberGenerator
{
    private $usedSerialsFile;
    private $usedSerials = [];
    
    public function __construct()
    {
        $this->usedSerialsFile = __DIR__ . "/../../data/used_serials.json";
        $this->loadUsedSerials();
    }
    
    private function loadUsedSerials()
    {
        try {
            if (file_exists($this->usedSerialsFile)) {
                $jsonContent = file_get_contents($this->usedSerialsFile);
                $this->usedSerials = json_decode($jsonContent, true) ?: [];
            } else {
                $this->usedSerials = [];
            }
        } catch (\Exception $e) {
            error_log("Error loading used serials: " . $e->getMessage());
            $this->usedSerials = [];
        }
    }
    
    private function saveUsedSerials()
    {
        try {
            $jsonContent = json_encode($this->usedSerials, JSON_PRETTY_PRINT);
            return file_put_contents($this->usedSerialsFile, $jsonContent) !== false;
        } catch (\Exception $e) {
            error_log("Error saving used serials: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate a random hex string of specified length
     * @param int $length
     * @return string
     */
    private function generateRandomHexString($length = 16)
    {
        $hexChars = '0123456789ABCDEF';
        $result = '';
        
        for ($i = 0; $i < $length; $i++) {
            $result .= $hexChars[random_int(0, strlen($hexChars) - 1)];
        }
        
        return $result;
    }
    
    /**
     * Generate a complete serial number
     * @return string
     */
    public function generateSerialNumber()
    {
        do {
            $randomPart = $this->generateRandomHexString(16);
            $serialNumber = "PB-LHR-" . $randomPart;
        } while ($this->isSerialUsed($serialNumber));
        
        return $serialNumber;
    }
    
    /**
     * Check if a serial number is already used
     * @param string $serialNumber
     * @return bool
     */
    public function isSerialUsed($serialNumber)
    {
        return in_array($serialNumber, $this->usedSerials);
    }
    
    /**
     * Mark a serial number as used
     * @param string $serialNumber
     * @return bool
     */
    public function markSerialAsUsed($serialNumber)
    {
        if (!$this->isSerialUsed($serialNumber)) {
            $this->usedSerials[] = $serialNumber;
            return $this->saveUsedSerials();
        }
        return true;
    }
    
    /**
     * Generate multiple unique serial numbers
     * @param int $count
     * @return array
     */
    public function generateMultipleSerials($count = 4)
    {
        $serials = [];
        
        for ($i = 0; $i < $count; $i++) {
            $serials[] = $this->generateSerialNumber();
        }
        
        return $serials;
    }
    
    /**
     * Get available serial numbers (not yet used)
     * @param int $count
     * @return array
     */
    public function getAvailableSerials($count = 4)
    {
        return $this->generateMultipleSerials($count);
    }
    
    /**
     * Validate serial number format
     * @param string $serialNumber
     * @return bool
     */
    public function validateSerialFormat($serialNumber)
    {
        // Check if it matches pattern: PB-LHR- followed by 16 hex characters
        $pattern = '/^PB-LHR-[0-9A-F]{16}$/';
        return preg_match($pattern, $serialNumber);
    }
    
    /**
     * Get statistics about used serials
     * @return array
     */
    public function getStatistics()
    {
        return [
            'total_used' => count($this->usedSerials),
            'last_generated' => !empty($this->usedSerials) ? end($this->usedSerials) : null,
            'first_generated' => !empty($this->usedSerials) ? $this->usedSerials[0] : null
        ];
    }
}
