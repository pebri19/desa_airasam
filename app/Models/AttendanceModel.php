<?php namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table = 'attendance';
    protected $primaryKey = 'id';
    
    protected $allowedFields = [
        'user_id', 
        'tanggal', 
        'waktu_masuk', 
        'waktu_keluar', // <-- INI BARU
        'status', 
        'lokasi_lat', 
        'lokasi_long', 
        'tipe',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true; // Agar created_at/updated_at otomatis
}