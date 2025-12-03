<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected $table = 'users';

    public function findByUsername($username)
    {
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = ?");
        $query->execute([$username]);
        return $query->fetch();
    }

    public function findByEmail($email)
    {
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $query->execute([$email]);
        return $query->fetch();
    }
}