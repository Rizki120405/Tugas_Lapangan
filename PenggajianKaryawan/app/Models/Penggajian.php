<?php

namespace App\Models;

use App\Core\Model;

class Penggajian extends Model
{
    protected $table = 'penggajian';

    public function getByKaryawanId($karyawanId)
    {
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE karyawan_id = ? ORDER BY tahun DESC, bulan DESC");
        $query->execute([$karyawanId]);
        return $query->fetchAll();
    }

    public function getByBulanTahun($bulan, $tahun)
    {
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE bulan = ? AND tahun = ?");
        $query->execute([$bulan, $tahun]);
        return $query->fetchAll();
    }

    public function getTotalGajiByKaryawan($karyawanId, $bulan, $tahun)
    {
        $query = $this->db->prepare("
            SELECT SUM(total_gaji) as total 
            FROM {$this->table} 
            WHERE karyawan_id = ? AND bulan = ? AND tahun = ?
        ");
        $query->execute([$karyawanId, $bulan, $tahun]);
        return $query->fetch();
    }

    public function getStatusPembayaran($karyawanId, $bulan, $tahun)
    {
        $query = $this->db->prepare("
            SELECT status_pembayaran 
            FROM {$this->table} 
            WHERE karyawan_id = ? AND bulan = ? AND tahun = ?
        ");
        $query->execute([$karyawanId, $bulan, $tahun]);
        return $query->fetch();
    }
}