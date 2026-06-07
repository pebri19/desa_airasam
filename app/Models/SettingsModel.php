<?php namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    
    // Daftarkan semua kolom setting agar bisa disimpan/diupdate
    protected $allowedFields = [
        'kantor_lat', 
        'kantor_long', 
        'radius_meter', 
        'jam_masuk', 
        'jam_pulang' 
    ];
}