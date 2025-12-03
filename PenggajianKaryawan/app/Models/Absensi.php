<?php

namespace App\Models;

use App\Core\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    public function getByKaryawanId($karyawanId)
    {
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE karyawan_id = ? ORDER BY tanggal DESC");
        $query->execute([$karyawanId]);
        return $query->fetchAll();
    }

    public function getByTanggal($tanggal)
    {
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE tanggal = ?");
        $query->execute([$tanggal]);
        return $query->fetchAll();
    }

    public function getRekapBulanan($karyawanId, $bulan, $tahun)
    {
        $query = $this->db->prepare("
            SELECT 
                COUNT(*) as total_hari,
                SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as jumlah_hadir,
                SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as jumlah_izin,
                SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as jumlah_sakit,
                SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as jumlah_alpha
            FROM {$this->table} 
            WHERE karyawan_id = ? 
            AND MONTH(tanggal) = ? 
            AND YEAR(tanggal) = ?
        ");
        $query->execute([$karyawanId, $bulan, $tahun]);
        return $query->fetch();
    }
}