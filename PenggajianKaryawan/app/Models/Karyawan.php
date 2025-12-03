<?php

namespace App\Models;

use App\Core\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    public function findByNip($nip)
    {
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE nip = ?");
        $query->execute([$nip]);
        return $query->fetch();
    }

    public function getWithAbsensi($karyawanId)
    {
        $query = $this->db->prepare("
            SELECT k.*, COUNT(a.id) as jumlah_absensi 
            FROM {$this->table} k 
            LEFT JOIN absensi a ON k.id = a.karyawan_id 
            WHERE k.id = ?
            GROUP BY k.id
        ");
        $query->execute([$karyawanId]);
        return $query->fetch();
    }
}