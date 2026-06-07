<?php namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\ProfileModel;

class Auth extends Controller
{
    // Halaman Login
    public function index() { return view('auth/login'); }
    public function login() { return $this->index(); }

    // Proses Login
    public function process()
    {
        $session = session();
        $model = new UserModel();

        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        $roleDipilih = $this->request->getVar('role');

        $user = $model->where('email', $email)->first();

        if ($user) {
            // Verifikasi password asli dengan hash di database
            if (password_verify($password, $user['password'])) {
                if ($user['role'] == $roleDipilih) {
                    $session->set([
                        'id'         => $user['id'],
                        'email'      => $user['email'],
                        'role'       => $user['role'],
                        'isLoggedIn' => TRUE
                    ]);

                    return ($user['role'] == 'operator') 
                        ? redirect()->to('/operator/dashboard') 
                        : redirect()->to('/perangkat/dashboard');
                }
                return redirect()->back()->with('msg', 'Gagal! Peran (Role) tidak sesuai.');
            }
            return redirect()->back()->with('msg', 'Password salah.');
        }
        return redirect()->back()->with('msg', 'Email tidak ditemukan.');
    }

    // Halaman Registrasi
    public function register() { return view('auth/register'); }

    // Proses Simpan Data
    public function store()
    {
        $userModel = new UserModel();
        $profileModel = new ProfileModel();

        $email    = $this->request->getVar('email');
        $password = $this->request->getVar('password'); // Ambil password murni
        $jabatan  = $this->request->getVar('jabatan'); 
        $nip      = $this->request->getVar('nip');

        // 1. Tentukan Role
        $role = ($jabatan == 'Administrator' || $jabatan == 'Operator') ? 'operator' : 'perangkat';

        // 2. Validasi Kuota (Max 3 Operator/Admin)
        if ($role == 'operator') {
            $jumlahAdmin = $userModel->where('role', 'operator')->countAllResults();
            if ($jumlahAdmin >= 3) {
                return redirect()->back()->with('msg', 'KUOTA PENUH! Maksimal hanya 3 orang.');
            }
        }

        // 3. Validasi Email & NIP
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->with('msg', 'Email sudah terdaftar!');
        }
        if ($nip != '-' && !empty($nip)) {
            if ($userModel->where('nip', $nip)->first()) {
                return redirect()->back()->with('msg', 'NIP sudah terdaftar!');
            }
        }

        // 4. Validasi Jabatan Dobel (Kecuali Pengecualian)
        $kecuali = ['BPD', 'Kepala Dusun', 'RT', 'Operator', 'Staf'];
        if (!in_array($jabatan, $kecuali)) {
            if ($profileModel->where('jabatan', $jabatan)->first()) {
                return redirect()->back()->with('msg', "Jabatan '$jabatan' sudah ada yang menjabat!");
            }
        }

        // 5. SIMPAN KE USER (Tanpa password_hash di sini agar tidak double hash)
        $userModel->save([
            'email'    => $email,
            'password' => $password, // Biarkan UserModel.php yang meng-hash secara otomatis
            'nip'      => $nip,
            'role'     => $role
        ]);

        // 6. SIMPAN KE PROFILE
        $userId = $userModel->getInsertID();
        $profileModel->save([
            'user_id'      => $userId,
            'nama_lengkap' => $this->request->getVar('nama'),
            'jabatan'      => $jabatan,
            'alamat'       => $this->request->getVar('alamat'),
            'tgl_lahir'    => $this->request->getVar('tgl_lahir'),
            'dusun'        => $this->request->getVar('dusun'),
            'rt'           => $this->request->getVar('rt')
        ]);

        return redirect()->to('/login')->with('msg', 'Berhasil Daftar! Silakan Login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}