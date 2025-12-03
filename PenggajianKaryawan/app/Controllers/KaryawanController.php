<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Karyawan;

class KaryawanController extends Controller
{
    public function __construct()
    {
        $this->karyawanModel = new Karyawan();
    }

    public function index()
    {
        \App\Core\Auth::check();
        
        $karyawans = $this->karyawanModel->findAll();
        
        $data = [
            'karyawans' => $karyawans,
            'title' => 'Daftar Karyawan'
        ];
        
        $this->view('karyawan/index', $data);
    }

    public function create()
    {
        \App\Core\Auth::check();
        
        $this->view('karyawan/create', ['title' => 'Tambah Karyawan']);
    }

    public function store()
    {
        \App\Core\Auth::check();
        
        $data = [
            'nama' => $_POST['nama'],
            'nip' => $_POST['nip'],
            'jabatan' => $_POST['jabatan'],
            'departemen' => $_POST['departemen'],
            'gaji_pokok' => $_POST['gaji_pokok'],
            'tanggal_masuk' => $_POST['tanggal_masuk']
        ];
        
        $this->karyawanModel->create($data);
        
        header('Location: /karyawan');
        exit();
    }

    public function edit($id)
    {
        \App\Core\Auth::check();
        
        $karyawan = $this->karyawanModel->findById($id);
        
        $data = [
            'karyawan' => $karyawan,
            'title' => 'Edit Karyawan'
        ];
        
        $this->view('karyawan/edit', $data);
    }

    public function update($id)
    {
        \App\Core\Auth::check();
        
        $data = [
            'nama' => $_POST['nama'],
            'nip' => $_POST['nip'],
            'jabatan' => $_POST['jabatan'],
            'departemen' => $_POST['departemen'],
            'gaji_pokok' => $_POST['gaji_pokok'],
            'tanggal_masuk' => $_POST['tanggal_masuk']
        ];
        
        $this->karyawanModel->update($id, $data);
        
        header('Location: /karyawan');
        exit();
    }

    public function delete($id)
    {
        \App\Core\Auth::check();
        
        $this->karyawanModel->delete($id);
        
        header('Location: /karyawan');
        exit();
    }
}