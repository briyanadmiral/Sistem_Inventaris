<?php

class AuthController extends Controller {
    public function index() {
        /**
         * SIMULASI SESSION DARI APLIKASI LOGIN FAKULTAS
         *
         * Di aplikasi sesungguhnya, Anda akan menerima session yang sudah ada.
         * Hapus atau beri komentar pada bagian simulasi ini nanti.
         * Ganti '$_SESSION['user_email_sso']' dengan nama session asli dari SSO.
         */
        
        // ---- AWAL SIMULASI ----

        // 1. SIMULASI ADMIN SISTEM INFORMASI
         $_SESSION['user_email_sso'] = 'admin.si@unika.ac.id';
         $_SESSION['user_nama_sso'] = 'Admin Lab SI';

        // 2. SIMULASI ADMIN TEKNIK INFORMATIKA
        //$_SESSION['user_email_sso'] = 'admin.ti@unika.ac.id';
        //$_SESSION['user_nama_sso'] = 'Admin Lab TI';

        // 3. SIMULASI DOSEN SISTEM INFORMASI (Role User)
        // $_SESSION['user_email_sso'] = 'dosen.si@unika.ac.id';
        // $_SESSION['user_nama_sso'] = 'Dosen SI Contoh';
        
        // 4. SIMULASI DOSEN TEKNIK INFORMATIKA (Role User)
        // $_SESSION['user_email_sso'] = 'dosen.ti@unika.ac.id';
        // $_SESSION['user_nama_sso'] = 'Dosen TI Contoh';

        // 5. SIMULASI MAHASISWA SISTEM INFORMASI (Role User)
        // $_SESSION['user_email_sso'] = '22.n1.0001@student.unika.ac.id';
        // $_SESSION['user_nama_sso'] = 'Mahasiswa SI Contoh';
        
        // 6. SIMULASI MAHASISWA TEKNIK INFORMATIKA (Role User)
        //$_SESSION['user_email_sso'] = '23.k1.0015@student.unika.ac.id';
        //$_SESSION['user_nama_sso'] = 'Mahasiswa TI Contoh';
        
        // ---- AKHIR SIMULASI ----


        // Cek apakah session dari SSO (Single Sign-On) ada
        if (!isset($_SESSION['user_email_sso'])) {
            // Jika tidak ada, idealnya redirect ke halaman login fakultas
            die('Akses Ditolak. Silakan login melalui sistem fakultas terlebih dahulu.');
        }

        $email = $_SESSION['user_email_sso'];
        $nama = $_SESSION['user_nama_sso'];

        // Cek apakah email terdaftar di tabel 'users' (Admin/Dosen/Tendik)
        $userModel = $this->model('User_model');
        $registeredUser = $userModel->getUserByEmail($email);

        if ($registeredUser) {
            // Jika ditemukan, berarti dia adalah Admin atau Dosen/Tendik
            $_SESSION['app_user'] = [
                'id_user' => $registeredUser['id_user'],
                'email' => $registeredUser['email'],
                'nama' => $registeredUser['nama'],
                'role' => $registeredUser['role'],
                'id_prodi' => $registeredUser['id_prodi'],
                'nama_prodi' => $registeredUser['nama_prodi']
            ];
        } else {
            // Jika tidak ditemukan, berarti dia adalah Mahasiswa
            $id_prodi = null;
            $nama_prodi = null;
            $nim_code = substr($email, 3, 2); // Ambil kode prodi dari email, misal 'n1'

            if (in_array($nim_code, ['n1', 'n2', 'g4', 'n4'])) {
                $id_prodi = 1; // Sistem Informasi
                $nama_prodi = 'Sistem Informasi';
            } elseif (in_array($nim_code, ['k1', 'k2', 'k3'])) {
                $id_prodi = 2; // Teknik Informatika
                $nama_prodi = 'Teknik Informatika';
            }

            if (is_null($id_prodi)) {
                die('Akses Ditolak. Program studi Anda tidak terdaftar dalam sistem inventaris ini.');
            }

            $_SESSION['app_user'] = [
                'email' => $email,
                'nama' => $nama,
                'role' => 'user', // Role default untuk mahasiswa
                'id_prodi' => $id_prodi,
                'nama_prodi' => $nama_prodi
            ];
        }

        // Arahkan (redirect) berdasarkan role
        if ($_SESSION['app_user']['role'] === 'admin') {
            header('Location: ' . BASE_URL . '/admin/index');
            exit;
        } else {
            header('Location: ' . BASE_URL . '/user/index');
            exit;
        }
    }
    
    public function logout() {
        session_destroy();
        // Idealnya redirect ke halaman login fakultas
        header('Location: ' . BASE_URL); 
        exit;
    }
}