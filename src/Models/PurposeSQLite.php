<?php

namespace Estamp\Models;

use PDO;
use PDOException;

/**
 * Purpose Model for SQLite
 * Handles purpose-related database operations using SQLite
 */
class PurposeSQLite
{
    private $pdo;
    private $dbPath;
    
    public function __construct()
    {
        $this->dbPath = __DIR__ . "/../../data/purposes.db";
        $this->connect();
    }
    
    private function connect()
    {
        try {
            if (!file_exists($this->dbPath)) {
                // Create the database file if it doesn't exist
                $dbDir = dirname($this->dbPath);
                if (!is_dir($dbDir)) {
                    mkdir($dbDir, 0755, true);
                }
            }
            
            $this->pdo = new PDO("sqlite:{$this->dbPath}");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            throw new \Exception("SQLite connection failed: " . $e->getMessage());
        }
    }
    
    /**
     * Get all active purposes
     * @return array
     */
    public function getAllActive()
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, name, denomination, description 
                FROM purposes 
                WHERE is_active = 1 
                ORDER BY name ASC
            ");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error fetching purposes: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get purpose by ID
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, name, denomination, description 
                FROM purposes 
                WHERE id = ? AND is_active = 1
            ");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error fetching purpose by ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get purpose by name
     * @param string $name
     * @return array|null
     */
    public function getByName($name)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, name, denomination, description 
                FROM purposes 
                WHERE name = ? AND is_active = 1
            ");
            $stmt->execute([$name]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error fetching purpose by name: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Add new purpose
     * @param array $data
     * @return bool
     */
    public function create($data)
    {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO purposes (name, denomination, description) 
                VALUES (?, ?, ?)
            ");
            return $stmt->execute([
                $data['name'],
                $data['denomination'],
                $data['description'] ?? ''
            ]);
        } catch (PDOException $e) {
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
            $stmt = $this->pdo->prepare("
                UPDATE purposes 
                SET name = ?, denomination = ?, description = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            return $stmt->execute([
                $data['name'],
                $data['denomination'],
                $data['description'] ?? '',
                $id
            ]);
        } catch (PDOException $e) {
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
            $stmt = $this->pdo->prepare("
                UPDATE purposes 
                SET is_active = 0, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error deleting purpose: " . $e->getMessage());
            return false;
        }
    }
}
