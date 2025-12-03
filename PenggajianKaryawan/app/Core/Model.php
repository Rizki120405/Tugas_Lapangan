<?php

namespace App\Core;

use App\Config\Database;

abstract class Model
{
    protected $db;
    protected $table;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function findAll()
    {
        $query = $this->db->prepare("SELECT * FROM {$this->table}");
        $query->execute();
        return $query->fetchAll();
    }

    public function findById($id)
    {
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $query->execute([$id]);
        return $query->fetch();
    }

    public function create($data)
    {
        $columns = implode(',', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $query = $this->db->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        return $query->execute($data);
    }

    public function update($id, $data)
    {
        $setClause = [];
        foreach ($data as $key => $value) {
            $setClause[] = "{$key} = :{$key}";
        }
        $setClause = implode(', ', $setClause);
        
        $data['id'] = $id;
        $query = $this->db->prepare("UPDATE {$this->table} SET {$setClause} WHERE id = :id");
        return $query->execute($data);
    }

    public function delete($id)
    {
        $query = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $query->execute([$id]);
    }
}