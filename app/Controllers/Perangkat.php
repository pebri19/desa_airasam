<?php namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AttendanceModel;
use App\Models\ProfileModel;
use App\Models\SettingsModel;

class Perangkat extends BaseController
{
    public function index() {
        $uid = session()->get('id'); $db = \Config\Database::connect();
        $u = $db->table('users')->select('users.id, profiles.nama_lengkap, profiles.jabatan, profiles.foto_profil')->join('profiles', 'profiles.user_id=users.id')->where('users.id',$uid)->get()->getRowArray();
        $att = new AttendanceModel();
        $cek = $att->where(['user_id'=>$uid, 'tanggal'=>date('Y-m-d')])->first();
        $riwayat = $att->where('user_id',$uid)->orderBy('id','DESC')->findAll(5);
        return view('perangkat/dashboard', ['user'=>$u, 'sudah_absen'=>$cek, 'riwayat'=>$riwayat]);
    }

    public function profil() { 
        $u = (new UserModel())->select('users.id, users.nip, users.email, profiles.*')->join('profiles', 'profiles.user_id=users.id')->where('users.id',session()->get('id'))->first(); 
        return view('perangkat/profil', ['user'=>$u]); 
    }

    public function simpanProfil() {
        $uid=session()->get('id'); $u=new UserModel(); $p=new ProfileModel();
        $f = $this->request->getFile('foto'); $nf = $this->request->getVar('foto_lama');
        if ($f && $f->isValid() && !$f->hasMoved()) { $nf = $f->getRandomName(); $f->move('uploads', $nf); }
        $u->update($uid, ['nip'=>$this->request->getVar('nip')]);
        $p->where('user_id',$uid)->set(['nama_lengkap'=>$this->request->getVar('nama'),'jabatan'=>$this->request->getVar('jabatan'),'alamat'=>$this->request->getVar('alamat'),'dusun'=>$this->request->getVar('dusun'),'rt'=>$this->request->getVar('rt'),'tgl_lahir'=>$this->request->getVar('tgl_lahir'),'foto_profil'=>$nf])->update();
        return redirect()->to('/perangkat/dashboard')->with('msg', 'Profil diperbarui!');
    }

    public function scan() { return view('perangkat/scan'); }

    // --- LOGIKA UTAMA: SUDAH SAYA BYPASS JARAKNYA ---
    public function processScan() {
        $req = service('request'); $att = new AttendanceModel(); $set = (new SettingsModel())->find(1); $uid = session()->get('id'); $json = $req->getJSON();

        if(($json->qr_code ?? '') != "presensi_".date('Y-m-d')) return $this->response->setJSON(['status'=>'error', 'message'=>'QR Salah']);
        
        // CEK JARAK (Sudah dimodifikasi agar tidak memblokir)
        $infoJarak = "";
        if($set) {
            $jarak = $this->hitungJarak($json->lat, $json->long, $set['kantor_lat'], $set['kantor_long']);
            $radiusMaksimal = $set['radius_meter'] + 100; // Toleransi 100m

            // JIKA MAU KERAS (Tetap blokir jika kejauhan), aktifkan kode di bawah ini:
            /*
            if ($jarak > $radiusMaksimal) {
                return $this->response->setJSON(['status'=>'error', 'message'=>'Kejauhan: '.round($jarak).'m']);
            }
            */
            
            // SEMENTARA: Kita cuma simpan info jaraknya saja biar tetap bisa absen
            $infoJarak = " (Jarak: ".round($jarak)."m)";
        }

        $cek = $att->where(['user_id'=>$uid, 'tanggal'=>date('Y-m-d')])->first();
        $now = date('H:i:s');
        $jamBatas = $set['jam_masuk'] ?? '08:00:00';
        $jamPulang = $set['jam_pulang'] ?? '16:00:00';

        if (!$cek) {
            // MASUK
            $status = ($now > $jamBatas) ? 'Terlambat' : 'Hadir';
            $att->save([
                'user_id'=>$uid, 
                'tanggal'=>date('Y-m-d'), 
                'waktu_masuk'=>$now, 
                'status'=>$status, 
                'tipe'=>'QR', 
                'lokasi_lat'=>$json->lat, 
                'lokasi_long'=>$json->long
            ]);
            return $this->response->setJSON(['status'=>'success', 'message'=>'Absen MASUK Berhasil'.$infoJarak]);
        } else {
            // PULANG
            if ($cek['waktu_keluar'] == null) {
                if ($now < $jamPulang) {
                    return $this->response->setJSON(['status'=>'error', 'message'=>'Belum jam pulang!']);
                }
                $att->update($cek['id'], ['waktu_keluar'=>$now]);
                return $this->response->setJSON(['status'=>'success', 'message'=>'Absen PULANG Berhasil'.$infoJarak]);
            }
            return $this->response->setJSON(['status'=>'error', 'message'=>'Sudah selesai hari ini']);
        }
    }

    private function hitungJarak($lat1, $lon1, $lat2, $lon2) {
        if ($lat1 == $lat2 && $lon1 == $lon2) return 0;
        $theta = $lon1 - $lon2; 
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = min(max($dist, -1.0), 1.0); 
        $dist = acos($dist); $dist = rad2deg($dist); 
        return ($dist * 60 * 1.1515 * 1609.344);
    }
}