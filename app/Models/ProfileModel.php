<?php namespace App\Models;

use CodeIgniter\Model;

class ProfileModel extends Model
{
    protected $table = 'profiles';
    protected $primaryKey = 'id';
    
    protected $allowedFields = [
        'user_id', 
        'nama_lengkap', 
        'alamat', 
        'tgl_lahir', 
        'jabatan', 
        'foto_profil', 
        'dusun', 
        'rt'
    ];
}