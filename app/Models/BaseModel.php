<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class BaseModel {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Run prepared statement
    public function query($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Select multiple rows
    public function selectAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll();
    }

    // Select single row
    public function selectOne($sql, $params = []) {
        return $this->query($sql, $params)->fetch();
    }

    // Generic Insert
    public function insert($table, $data) {
        $fields = array_keys($data);
        $placeholders = implode(', ', array_map(fn($f) => ":$f", $fields));
        $fieldsStr = implode(', ', $fields);
        
        $sql = "INSERT INTO {$table} ({$fieldsStr}) VALUES ({$placeholders})";
        $this->query($sql, $data);
        
        return $this->db->lastInsertId();
    }

    // Generic Update
    public function update($table, $data, $where, $whereParams = []) {
        $setParts = [];
        foreach (array_keys($data) as $field) {
            $setParts[] = "{$field} = :{$field}";
        }
        $setStr = implode(', ', $setParts);
        
        $sql = "UPDATE {$table} SET {$setStr} WHERE {$where}";
        
        // Merge parameters for SET and WHERE clauses
        $params = array_merge($data, $whereParams);
        $this->query($sql, $params);
        
        return true;
    }

    // Generic Delete
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        $this->query($sql, $params);
        return true;
    }
}
