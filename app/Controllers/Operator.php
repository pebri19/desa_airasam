<?php namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AttendanceModel;
use App\Models\SettingsModel;
use App\Models\ProfileModel;

class Operator extends BaseController
{
    // 1. DASHBOARD HOME
    public function index()
    {
        $userModel = new UserModel();
        $attendanceModel = new AttendanceModel();
        $hari_ini = date('Y-m-d');

        $totalPegawai = $userModel->whereIn('role', ['perangkat', 'operator'])->countAllResults();
        $hadirHariIni = $attendanceModel->where('tanggal', $hari_ini)->whereIn('status', ['Hadir', 'Terlambat'])->countAllResults();
        $tidakHadir = $attendanceModel->where('tanggal', $hari_ini)->whereIn('status', ['Izin', 'Sakit', 'Alpha'])->countAllResults();

        $riwayat = $attendanceModel->select('attendance.*, profiles.nama_lengkap, profiles.jabatan')
                                    ->join('profiles', 'profiles.user_id = attendance.user_id')
                                    ->where('attendance.tanggal', $hari_ini)
                                    ->orderBy('attendance.updated_at', 'DESC')
                                    ->findAll();

        $data = [
            'total_pegawai'  => $totalPegawai,
            'hadir_hari_ini' => $hadirHariIni,
            'tidakHadir'     => $tidakHadir,
            'riwayat'        => $riwayat
        ];

        return view('operator/dashboard', $data);
    }

    // 2. DATA PERANGKAT
    public function dataPerangkat()
    {
        $userModel = new UserModel();
        $dataPerangkat = $userModel->select('users.id, users.nip, users.email, profiles.nama_lengkap, profiles.jabatan, profiles.alamat, profiles.tgl_lahir, profiles.foto_profil, profiles.dusun, profiles.rt')
                                    ->join('profiles', 'profiles.user_id = users.id')
                                    ->where('users.role', 'perangkat')
                                    ->findAll();

        $dataOperator = $userModel->select('users.id, users.nip, users.email, profiles.nama_lengkap')
                                   ->join('profiles', 'profiles.user_id = users.id')
                                   ->where('users.role', 'operator')
                                   ->findAll();

        return view('operator/data_perangkat', ['title'=>'Data Perangkat', 'perangkat'=>$dataPerangkat, 'list_operator'=>$dataOperator, 'id_saya'=>session()->get('id')]);
    }

    public function hapusOperator($id)
    {
        if ($id == session()->get('id')) return redirect()->back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        (new UserModel())->delete($id);
        return redirect()->to('/operator/data_perangkat')->with('msg', 'Operator berhasil dihapus.');
    }

    // 3. PRESENSI MANUAL
    public function manual() {
        $userModel = new UserModel();
        $settingsModel = new SettingsModel();
        
        $setting = $settingsModel->find(1);
        
        $pegawai = $userModel->select('users.id, users.nip, users.role, profiles.nama_lengkap, profiles.jabatan, profiles.alamat')
                             ->join('profiles', 'profiles.user_id = users.id')
                             ->whereIn('users.role', ['perangkat', 'operator']) 
                             ->orderBy('profiles.nama_lengkap', 'ASC')
                             ->findAll();

        return view('operator/presensi_manual', [
            'title' => 'Input Presensi', 
            'pegawai' => $pegawai, 
            'tanggal_hari_ini' => date('Y-m-d'),
            'jam_masuk'  => $setting['jam_masuk'] ?? '08:00:00',
            'jam_pulang' => $setting['jam_pulang'] ?? '16:00:00'
        ]); 
    }

    public function simpanManual() {
        $attendanceModel = new AttendanceModel();
        $settingsModel = new SettingsModel();
        
        $tanggal = date('Y-m-d');
        $waktu   = date('H:i:s');
        $presensi = $this->request->getVar('presensi');
        
        $setting = $settingsModel->find(1);
        $jamMasukAturan = $setting['jam_masuk'] ?? '08:00:00';
        $jamPulangAturan = $setting['jam_pulang'] ?? '16:00:00';

        if($presensi) {
            foreach($presensi as $user_id => $statusInput) {
                if(!empty($statusInput)) {
                    
                    $cekData = $attendanceModel->where(['user_id' => $user_id, 'tanggal' => $tanggal])->first();

                    if($statusInput == 'Pulang') {
                        if($waktu < $jamPulangAturan) return redirect()->back()->with('error', 'DITOLAK! Belum saatnya pulang (Aturan Pulang: ' . $jamPulangAturan . ')');
                        if(!$cekData) return redirect()->back()->with('error', 'DITOLAK! Pegawai belum absen masuk hari ini.');
                    }

                    $dataSimpan = [
                        'user_id'     => $user_id,
                        'tanggal'     => $tanggal,
                        'tipe'        => 'Manual'
                    ];

                    if($statusInput == 'Pulang') {
                        $dataSimpan['waktu_keluar'] = $waktu;
                    } else {
                        $statusFinal = ($statusInput == 'Hadir' && $waktu > $jamMasukAturan) ? 'Terlambat' : $statusInput;
                        $dataSimpan['waktu_masuk'] = $waktu;
                        $dataSimpan['status']      = $statusFinal;
                        $dataSimpan['lokasi_lat']  = '-';
                        $dataSimpan['lokasi_long'] = '-';
                    }

                    if($cekData) $dataSimpan['id'] = $cekData['id'];
                    $attendanceModel->save($dataSimpan);
                }
            }
            return redirect()->to('/operator/presensi_manual')->with('msg', 'Presensi Berhasil Disimpan!');
        }
        return redirect()->back()->with('error', 'Tidak ada data dipilih.');
    }

    // 4. QR CODE
    public function qrcode() { return view('operator/qrcode', ['title' => 'Scan QR Code', 'tanggal' => date('d F Y')]); }

    // 5. EDIT & HAPUS
    public function hapus($id) { (new UserModel())->delete($id); return redirect()->to('/operator/data_perangkat')->with('msg', 'Data dihapus.'); }

    public function edit($id) {
        $userModel = new UserModel();
        $dataUser = $userModel->select('users.id, users.nip, users.email, users.password, profiles.nama_lengkap, profiles.jabatan, profiles.alamat')
                              ->join('profiles', 'profiles.user_id = users.id')
                              ->where('users.id', $id)->first();
        if (!$dataUser) return redirect()->to('/operator/data_perangkat');
        return view('operator/edit_perangkat', ['title' => 'Edit', 'user' => $dataUser]);
    }

    public function update($id) {
        $userModel = new UserModel();
        $profileModel = new ProfileModel();
        
        $nama = $this->request->getVar('nama');
        $nip = $this->request->getVar('nip');
        $email = $this->request->getVar('email');
        $jabatan = $this->request->getVar('jabatan');
        $alamat = $this->request->getVar('alamat');
        $password = $this->request->getVar('password');
        $dusun = $this->request->getVar('dusun');
        $rt = $this->request->getVar('rt');

        // --- VALIDASI SAAT UPDATE ---
        if ($userModel->where('email', $email)->where('id !=', $id)->first()) {
            return redirect()->back()->with('error', 'GAGAL! Username/Email sudah dipakai pegawai lain!');
        }
        if ($nip != '-' && !empty($nip)) {
            if ($userModel->where('nip', $nip)->where('id !=', $id)->first()) {
                return redirect()->back()->with('error', 'GAGAL! NIP sudah terdaftar pada pegawai lain!');
            }
        }

        // 1. Validasi Jabatan Tunggal
        $jabatanTunggal = ['Administrator', 'Kepala Desa', 'Sekretaris Desa', 'Kaur Umum'];
        if (in_array($jabatan, $jabatanTunggal)) {
            if ($profileModel->where('jabatan', $jabatan)->where('user_id !=', $id)->first()) {
                return redirect()->back()->with('error', "GAGAL! Jabatan '$jabatan' hanya boleh diisi oleh 1 orang!");
            }
        }

        // 2. Validasi Kepala Dusun (Unik per wilayah)
        if ($jabatan == 'Kepala Dusun') {
            if ($profileModel->where(['jabatan' => 'Kepala Dusun', 'dusun' => $dusun, 'user_id !=' => $id])->first()) {
                return redirect()->back()->with('error', "GAGAL! Posisi Kepala $dusun sudah terisi oleh orang lain!");
            }
        }

        // 3. Validasi Ketua RT (Unik per wilayah)
        if ($jabatan == 'RT') {
            if ($profileModel->where(['jabatan' => 'RT', 'dusun' => $dusun, 'rt' => $rt, 'user_id !=' => $id])->first()) {
                return redirect()->back()->with('error', "GAGAL! Posisi Ketua RT $rt di $dusun sudah terisi!");
            }
        }
        // ----------------------------

        $userData = ['email' => $email, 'nip' => $nip];
        if (!empty($password)) $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
        $userModel->update($id, $userData);
        
        $profileData = ['nama_lengkap' => $nama, 'jabatan' => $jabatan, 'alamat' => $alamat, 'dusun' => $dusun, 'rt' => $rt];
        $profileModel->where('user_id', $id)->set($profileData)->update();

        return redirect()->to('/operator/data_perangkat')->with('msg', 'Data berhasil diperbarui!');
    }

    // 6. SCAN ABSEN MANDIRI
    public function scanSaya() { return view('operator/scan_saya', ['title' => 'Scan Absen Saya']); }

    public function processScanSaya() {
        $request = service('request');
        $attendanceModel = new AttendanceModel();
        $settingsModel = new SettingsModel();
        $userId = session()->get('id');
        $json = $request->getJSON();

        $qrCode = $json->qr_code ?? ''; 
        $lat    = $json->lat ?? '-';
        $long   = $json->long ?? '-';

        if($qrCode != "presensi_" . date('Y-m-d')) return $this->response->setJSON(['status' => 'error', 'message' => 'QR Code Salah!']);

        $cek = $attendanceModel->where(['user_id' => $userId, 'tanggal' => date('Y-m-d')])->first();
        
        $set = $settingsModel->find(1);
        $jamBatas = $set['jam_masuk'] ?? '08:00:00';
        $jamPulang = $set['jam_pulang'] ?? '16:00:00';
        $waktuSekarang = date('H:i:s');

        if(!$cek) {
            $status = ($waktuSekarang > $jamBatas) ? 'Terlambat' : 'Hadir';
            $attendanceModel->save([
                'user_id'     => $userId,
                'tanggal'     => date('Y-m-d'),
                'waktu_masuk' => $waktuSekarang,
                'status'      => $status,
                'tipe'        => 'QR',
                'lokasi_lat'  => $lat,
                'lokasi_long' => $long
            ]);
            return $this->response->setJSON(['status' => 'success', 'message' => 'Absen MASUK Berhasil!']);
        } else {
            if($cek['waktu_keluar'] == null || $cek['waktu_keluar'] == '00:00:00') {
                if ($waktuSekarang < $jamPulang) {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Belum waktunya pulang! Tunggu pukul ' . $jamPulang]);
                }
                $attendanceModel->update($cek['id'], ['waktu_keluar' => $waktuSekarang]);
                return $this->response->setJSON(['status' => 'success', 'message' => 'Absen PULANG Berhasil!']);
            }
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda sudah selesai hari ini!']);
        }
    }

    // 7. SETTING LOKASI
    public function settingLokasi() {
        $settingsModel = new SettingsModel();
        $dataSetting = $settingsModel->find(1);
        if(!$dataSetting) { 
            $settingsModel->insert(['id'=>1, 'kantor_lat'=>'-6.2', 'kantor_long'=>'106.8', 'radius_meter'=>100, 'jam_masuk'=>'08:00:00', 'jam_pulang'=>'16:00:00']); 
            $dataSetting = $settingsModel->find(1); 
        }
        return view('operator/setting_lokasi', ['title' => 'Setting Lokasi', 'setting' => $dataSetting]);
    }

    public function simpanLokasi() {
        $settingsModel = new SettingsModel();
        $settingsModel->update(1, [
            'kantor_lat' => $this->request->getVar('lat'),
            'kantor_long' => $this->request->getVar('long'),
            'radius_meter' => $this->request->getVar('radius'),
            'jam_masuk' => $this->request->getVar('jam_masuk'),
            'jam_pulang' => $this->request->getVar('jam_pulang')
        ]);
        return redirect()->to('/operator/setting_lokasi')->with('msg', 'Pengaturan Disimpan!');
    }

    // 8. LAPORAN
    public function halamanLaporan() { return view('operator/laporan_filter', ['title' => 'Laporan']); }

    public function cetakLaporan() {
        $att = new AttendanceModel();
        $bulan = $this->request->getVar('bulan'); $tahun = $this->request->getVar('tahun');
        $laporan = $att->select('attendance.*, profiles.nama_lengkap, profiles.jabatan, users.nip')
                       ->join('profiles', 'profiles.user_id = attendance.user_id')
                       ->join('users', 'users.id = attendance.user_id')
                       ->where('MONTH(attendance.tanggal)', $bulan)
                       ->where('YEAR(attendance.tanggal)', $tahun)
                       ->orderBy('attendance.tanggal', 'ASC')
                       ->orderBy('profiles.nama_lengkap', 'ASC')
                       ->findAll();
        return view('operator/cetak_laporan', ['laporan'=>$laporan, 'bulan'=>$bulan, 'tahun'=>$tahun]);
    }

    // 9. HALAMAN TAMBAH PERANGKAT
    public function tambah_perangkat()
    {
        return view('operator/tambah_perangkat', ['title' => 'Tambah Data Pegawai']);
    }

    // 10. FUNGSI SIMPAN KHUSUS ADMIN
    public function simpan_perangkat()
    {
        $userModel = new UserModel();
        $profileModel = new ProfileModel();

        $nama = $this->request->getVar('nama');
        $nip = $this->request->getVar('nip');
        $email = $this->request->getVar('email');
        $jabatan = $this->request->getVar('jabatan');
        $password = $this->request->getVar('password');
        $dusun = $this->request->getVar('dusun');
        $rt = $this->request->getVar('rt');
        
        $role = ($jabatan == 'Administrator') ? 'operator' : 'perangkat';

        // --- SATPAM VALIDASI DATA BARU ---
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->with('error', 'GAGAL! Username/Email sudah terdaftar!');
        }

        if ($nip != '-' && !empty($nip)) {
            if ($userModel->where('nip', $nip)->first()) {
                return redirect()->back()->with('error', 'GAGAL! NIP sudah terdaftar!');
            }
        }

        // 1. Validasi Jabatan Tunggal
        $jabatanTunggal = ['Administrator', 'Kepala Desa', 'Sekretaris Desa', 'Kaur Umum'];
        if (in_array($jabatan, $jabatanTunggal)) {
            if ($profileModel->where('jabatan', $jabatan)->first()) {
                return redirect()->back()->with('error', "GAGAL! Jabatan '$jabatan' sudah ada. Tidak boleh dobel!");
            }
        }

        // 2. Validasi Kepala Dusun (Unik per wilayah)
        if ($jabatan == 'Kepala Dusun') {
            if ($profileModel->where(['jabatan' => 'Kepala Dusun', 'dusun' => $dusun])->first()) {
                return redirect()->back()->with('error', "GAGAL! Posisi Kepala $dusun sudah terisi!");
            }
        }

        // 3. Validasi Ketua RT (Unik per wilayah)
        if ($jabatan == 'RT') {
            if ($profileModel->where(['jabatan' => 'RT', 'dusun' => $dusun, 'rt' => $rt])->first()) {
                return redirect()->back()->with('error', "GAGAL! Posisi Ketua RT $rt di $dusun sudah terisi!");
            }
        }
        // ---------------------------------

        // Simpan Data User (Login)
        $userModel->insert([
            'email' => $email,
            'nip' => $nip,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role
        ]);
        
        $user_id = $userModel->getInsertID();

        // Simpan Data Profil
        $profileModel->insert([
            'user_id' => $user_id,
            'nama_lengkap' => $nama,
            'jabatan' => $jabatan,
            'dusun' => $dusun,
            'rt' => $rt,
            'alamat' => '-' // default alamat kosong
        ]);

        return redirect()->to('/operator/data_perangkat')->with('msg', 'Berhasil! Data Pegawai Baru telah ditambahkan.');
    }
}